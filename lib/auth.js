'use strict';

const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

const ADMIN_COOKIE = 'sysarc_admin_session';
const LEADS_COOKIE = 'sysarc_leads_session';

function parseCookies(req) {
  const raw = req.headers.cookie || '';
  const out = {};
  for (const part of raw.split(';')) {
    const idx = part.indexOf('=');
    if (idx > 0) {
      const k = part.slice(0, idx).trim();
      const v = part.slice(idx + 1).trim();
      try {
        out[k] = decodeURIComponent(v);
      } catch (_) {
        out[k] = v;
      }
    }
  }
  return out;
}

function signToken(payloadObj, secret) {
  const json = JSON.stringify(payloadObj);
  const b64 = Buffer.from(json, 'utf8').toString('base64url');
  const sig = crypto.createHmac('sha256', secret).update(b64).digest('base64url');
  return `${b64}.${sig}`;
}

function verifyToken(token, secret) {
  if (!token || typeof token !== 'string') return null;
  const parts = token.split('.');
  if (parts.length !== 2) return null;
  const [b64, sig] = parts;
  const expected = crypto.createHmac('sha256', secret).update(b64).digest('base64url');
  const sigBuf = Buffer.from(sig);
  const expBuf = Buffer.from(expected);
  if (sigBuf.length !== expBuf.length || !crypto.timingSafeEqual(sigBuf, expBuf)) {
    return null;
  }
  try {
    const parsed = JSON.parse(Buffer.from(b64, 'base64url').toString('utf8'));
    if (parsed && (!parsed.exp || parsed.exp > Date.now())) {
      return parsed;
    }
  } catch (_) {
    return null;
  }
  return null;
}

function hashPassword(password) {
  const salt = crypto.randomBytes(16).toString('hex');
  const derived = crypto.scryptSync(String(password), salt, 64).toString('hex');
  return `scrypt$${salt}$${derived}`;
}

function verifyPassword(password, storedHash) {
  if (!storedHash || typeof storedHash !== 'string') return false;
  if (!storedHash.startsWith('scrypt$')) return false;
  const parts = storedHash.split('$');
  if (parts.length !== 3) return false;
  const [, salt, hexHash] = parts;
  const derived = crypto.scryptSync(String(password), salt, 64);
  const target = Buffer.from(hexHash, 'hex');
  if (derived.length !== target.length) return false;
  return crypto.timingSafeEqual(derived, target);
}

function getUsersFile(rootDir) {
  return path.join(rootDir, 'data', 'admin-users.json');
}

function loadAdminUsers(rootDir) {
  const usersFile = getUsersFile(rootDir);
  if (!fs.existsSync(usersFile)) {
    fs.mkdirSync(path.dirname(usersFile), { recursive: true });
    const defaults = [
      {
        username: 'seo@sysarcinfomatix.com',
        password_hash: hashPassword('Sysarc@2026'),
        role: 'admin',
      },
      {
        username: 'admin@sysarcinfomatix.com',
        password_hash: hashPassword('Sysarc@2026'),
        role: 'admin',
      },
    ];
    fs.writeFileSync(usersFile, JSON.stringify(defaults, null, 2), 'utf8');
    return defaults;
  }
  try {
    const parsed = JSON.parse(fs.readFileSync(usersFile, 'utf8'));
    if (!Array.isArray(parsed)) return [];
    // Upgrade legacy PHP bcrypt hashes seamlessly if default users exist without scrypt
    let upgraded = false;
    for (const u of parsed) {
      if (u && typeof u.password_hash === 'string' && u.password_hash.startsWith('$2')) {
        // Cannot verify PHP bcrypt in pure Node without external native pkg; only keep scrypt hashes or re-seed defaults
        if (
          ['seo@sysarcinfomatix.com', 'admin@sysarcinfomatix.com'].includes(
            String(u.username || '').toLowerCase()
          )
        ) {
          u.password_hash = hashPassword('Sysarc@2026');
          upgraded = true;
        }
      }
    }
    if (upgraded) {
      fs.writeFileSync(usersFile, JSON.stringify(parsed, null, 2), 'utf8');
    }
    return parsed;
  } catch (_) {
    return [];
  }
}

function saveAdminUsers(rootDir, users) {
  const usersFile = getUsersFile(rootDir);
  fs.mkdirSync(path.dirname(usersFile), { recursive: true });
  fs.writeFileSync(usersFile, JSON.stringify(users, null, 2), 'utf8');
}

function getSessionUser(req, cfg) {
  const cookies = parseCookies(req);
  const payload = verifyToken(cookies[ADMIN_COOKIE], cfg.sessionSecret);
  return payload && typeof payload.username === 'string' ? payload.username : null;
}

function setSessionCookie(res, name, payload, secret) {
  const token = signToken(payload, secret);
  res.cookie(name, token, {
    httpOnly: true,
    sameSite: 'lax',
    path: '/',
  });
}

function clearSessionCookie(res, name) {
  res.clearCookie(name, {
    httpOnly: true,
    sameSite: 'lax',
    path: '/',
  });
}

function createAuthRouter(express, cfg) {
  const router = express.Router();

  router.get('/', (req, res) => {
    const username = getSessionUser(req, cfg);
    res.json({
      authenticated: Boolean(username),
      username,
    });
  });

  router.post('/', (req, res) => {
    const body = req.body || {};
    const action = String(body.action || 'login');

    if (action === 'logout') {
      clearSessionCookie(res, ADMIN_COOKIE);
      return res.json({ success: true });
    }

    if (action === 'change_password') {
      const currentUser = getSessionUser(req, cfg);
      if (!currentUser) {
        return res.status(401).json({ success: false, message: 'Authentication required.' });
      }
      const currentPw = String(body.current_password || '');
      const newPw = String(body.new_password || '');
      if (newPw.length < 6) {
        return res.status(422).json({
          success: false,
          message: 'New password must be at least 6 characters.',
        });
      }
      const users = loadAdminUsers(cfg.rootDir);
      const userObj = users.find(
        (u) => String(u.username || '').toLowerCase() === currentUser.toLowerCase()
      );
      if (!userObj) {
        return res.status(404).json({ success: false, message: 'User account not found.' });
      }
      if (!verifyPassword(currentPw, userObj.password_hash)) {
        return res.status(403).json({ success: false, message: 'Current password is incorrect.' });
      }
      userObj.password_hash = hashPassword(newPw);
      saveAdminUsers(cfg.rootDir, users);
      return res.json({ success: true, message: 'Password updated successfully.' });
    }

    const username = String(body.username || '').trim();
    const password = String(body.password || '');
    if (!username || !password) {
      return res.status(422).json({
        success: false,
        message: 'Please enter both Username and Password.',
      });
    }

    const users = loadAdminUsers(cfg.rootDir);
    const match = users.find(
      (u) =>
        String(u.username || '').toLowerCase() === username.toLowerCase() &&
        verifyPassword(password, u.password_hash)
    );
    if (!match) {
      return res.status(401).json({
        success: false,
        message: 'Invalid username or password.',
      });
    }

    setSessionCookie(
      res,
      ADMIN_COOKIE,
      { username: match.username, exp: Date.now() + 24 * 60 * 60 * 1000 },
      cfg.sessionSecret
    );
    return res.json({ success: true, username: match.username });
  });

  router.all('/', (_req, res) => {
    res.status(405).json({ success: false, message: 'Method not allowed.' });
  });

  return router;
}

module.exports = {
  ADMIN_COOKIE,
  LEADS_COOKIE,
  parseCookies,
  signToken,
  verifyToken,
  hashPassword,
  verifyPassword,
  getSessionUser,
  setSessionCookie,
  clearSessionCookie,
  createAuthRouter,
};
