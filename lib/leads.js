'use strict';

const crypto = require('crypto');
const {
  LEADS_COOKIE,
  parseCookies,
  verifyToken,
  setSessionCookie,
  clearSessionCookie,
} = require('./auth');
const { getDatabaseConnection, fetchLeads } = require('./db');

function isLeadsAuthed(req, cfg) {
  const cookies = parseCookies(req);
  const payload = verifyToken(cookies[LEADS_COOKIE], cfg.sessionSecret);
  return Boolean(payload && payload.leads === true);
}

function csvCell(val) {
  const s = String(val ?? '');
  return `"${s.replace(/"/g, '""')}"`;
}

function createLeadsRouter(express, cfg) {
  const router = express.Router();

  router.get('/', async (req, res) => {
    const authed = isLeadsAuthed(req, cfg);
    if (!authed) {
      return res.json({ authenticated: false, dbConnected: false, leads: [] });
    }
    const { conn, error } = await getDatabaseConnection(cfg.db);
    if (!conn) {
      return res.json({
        authenticated: true,
        dbConnected: false,
        dbError: error || 'Database not configured.',
        leads: [],
      });
    }
    try {
      const leads = await fetchLeads(conn, cfg.db.tableLeads, 100);
      await conn.end().catch(() => {});
      return res.json({ authenticated: true, dbConnected: true, leads });
    } catch (err) {
      await conn.end().catch(() => {});
      return res.status(500).json({
        authenticated: true,
        dbConnected: false,
        dbError: err.message,
        leads: [],
      });
    }
  });

  router.post('/', (req, res) => {
    const body = req.body || {};
    if (body.action === 'logout') {
      clearSessionCookie(res, LEADS_COOKIE);
      return res.json({ success: true });
    }

    const pass = String(body.passcode || '');
    const expected = Buffer.from(String(cfg.leadsViewerPass));
    const given = Buffer.from(pass);
    if (expected.length === given.length && crypto.timingSafeEqual(expected, given)) {
      setSessionCookie(
        res,
        LEADS_COOKIE,
        { leads: true, exp: Date.now() + 12 * 60 * 60 * 1000 },
        cfg.sessionSecret
      );
      return res.json({ success: true });
    }
    return res.status(401).json({ success: false, message: 'Invalid passcode. Please try again.' });
  });

  router.get('/export.csv', async (req, res) => {
    if (!isLeadsAuthed(req, cfg)) {
      return res.status(401).send('Unauthorized');
    }
    const { conn } = await getDatabaseConnection(cfg.db);
    if (!conn) {
      return res.status(503).send('Database not configured.');
    }
    try {
      const rows = await fetchLeads(conn, cfg.db.tableLeads, 1000);
      await conn.end().catch(() => {});
      const headers = ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Company', 'Message', 'Mail Status', 'IP Address', 'Created At'];
      const lines = [headers.map(csvCell).join(',')];
      for (const r of rows) {
        lines.push(
          [
            r.id,
            r.first_name,
            r.last_name,
            r.email,
            r.phone,
            r.company,
            r.message,
            r.mail_status,
            r.ip_address,
            r.created_at,
          ]
            .map(csvCell)
            .join(',')
        );
      }
      const dateStr = new Date().toISOString().slice(0, 10);
      res.setHeader('Content-Type', 'text/csv; charset=utf-8');
      res.setHeader('Content-Disposition', `attachment; filename=sysarc_leads_${dateStr}.csv`);
      return res.send(lines.join('\r\n'));
    } catch (err) {
      await conn.end().catch(() => {});
      return res.status(500).send(err.message);
    }
  });

  return router;
}

module.exports = { createLeadsRouter };
