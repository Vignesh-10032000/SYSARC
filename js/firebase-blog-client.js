/**
 * Shared Firebase Auth & Firestore Blog Client (100% Browser JS, zero PHP, zero Node.js).
 * Falls back cleanly to local /api/* endpoints when SYSARC_FIREBASE_CONFIG.enabled is false.
 */
(function (global) {
  const SDK_VERSION = '11.0.2';
  let initPromise = null;

  function isFirebaseEnabled() {
    const cfg = global.SYSARC_FIREBASE_CONFIG;
    return Boolean(cfg && cfg.enabled && cfg.apiKey && cfg.projectId && cfg.appId);
  }

  async function ensureFirebase() {
    if (!isFirebaseEnabled()) return null;
    if (initPromise) return initPromise;

    initPromise = (async () => {
      const base = `https://www.gstatic.com/firebasejs/${SDK_VERSION}`;
      const [appMod, authMod, fsMod] = await Promise.all([
        import(`${base}/firebase-app.js`),
        import(`${base}/firebase-auth.js`),
        import(`${base}/firebase-firestore.js`),
      ]);

      const cfg = global.SYSARC_FIREBASE_CONFIG;
      const app = appMod.getApps().length ? appMod.getApp() : appMod.initializeApp(cfg);
      const auth = authMod.getAuth(app);
      const db = fsMod.getFirestore(app);

      return { app, auth, db, authMod, fsMod };
    })();

    return initPromise;
  }

  async function waitForAuthUser(fb) {
    return new Promise((resolve) => {
      const unsub = fb.authMod.onAuthStateChanged(fb.auth, (user) => {
        unsub();
        resolve(user || null);
      });
    });
  }

  function compressImageToDataUrl(dataUrl, maxWidth = 1200, quality = 0.82) {
    return new Promise((resolve) => {
      if (!dataUrl || !dataUrl.startsWith('data:image/')) {
        resolve(dataUrl);
        return;
      }
      const img = new Image();
      img.onload = function () {
        let w = img.width;
        let h = img.height;
        if (w > maxWidth) {
          h = Math.round((h * maxWidth) / w);
          w = maxWidth;
        }
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, w, h);
        try {
          resolve(canvas.toDataURL('image/jpeg', quality));
        } catch (_) {
          resolve(dataUrl);
        }
      };
      img.onerror = function () {
        resolve(dataUrl);
      };
      img.src = dataUrl;
    });
  }

  global.SysarcBlogClient = {
    isFirebaseEnabled,

    async getAuthState() {
      const fb = await ensureFirebase();
      if (!fb) {
        const res = await fetch('/SYSARC/api/admin-auth', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Auth server unavailable');
        return res.json();
      }
      const user = fb.auth.currentUser || (await waitForAuthUser(fb));
      return {
        authenticated: Boolean(user),
        username: user ? user.email : null,
      };
    },

    async login(username, password) {
      const fb = await ensureFirebase();
      if (!fb) {
        const res = await fetch('/SYSARC/api/admin-auth', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'login', username, password }),
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
          throw new Error(data.message || 'Invalid username or password.');
        }
        return data;
      }
      const cred = await fb.authMod.signInWithEmailAndPassword(fb.auth, username, password);
      return { success: true, username: cred.user.email };
    },

    async logout() {
      const fb = await ensureFirebase();
      if (!fb) {
        await fetch('/SYSARC/api/admin-auth', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'logout' }),
        });
        return;
      }
      await fb.authMod.signOut(fb.auth);
    },

    async changePassword(currentPassword, newPassword) {
      const fb = await ensureFirebase();
      if (!fb) {
        const res = await fetch('/SYSARC/api/admin-auth', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'change_password',
            current_password: currentPassword,
            new_password: newPassword,
          }),
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
          throw new Error(data.message || 'Unable to update password.');
        }
        return data;
      }
      const user = fb.auth.currentUser || (await waitForAuthUser(fb));
      if (!user) throw new Error('Authentication required.');
      const cred = fb.authMod.EmailAuthProvider.credential(user.email, currentPassword);
      await fb.authMod.reauthenticateWithCredential(user, cred);
      await fb.authMod.updatePassword(user, newPassword);
      return { success: true, message: 'Password updated successfully.' };
    },

    async listAdminBlogs() {
      const fb = await ensureFirebase();
      if (!fb) {
        const res = await fetch('/SYSARC/api/admin-blogs', { credentials: 'same-origin' });
        if (!res.ok) throw new Error('Blog API unavailable');
        const data = await res.json();
        return Array.isArray(data.blogs) ? data.blogs : [];
      }
      const { collection, getDocs, orderBy, query } = fb.fsMod;
      const q = query(collection(fb.db, 'blogs'), orderBy('updatedAt', 'desc'));
      const snap = await getDocs(q);
      return snap.docs.map((d) => ({ id: d.id, ...d.data() }));
    },

    async saveAdminBlog(blogObj) {
      const fb = await ensureFirebase();
      if (!fb) {
        const res = await fetch('/SYSARC/api/admin-blogs', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(blogObj),
        });
        const data = await res.json();
        if (!res.ok || !data.success) {
          throw new Error(data.message || 'Unable to save blog.');
        }
        return data;
      }
      const user = fb.auth.currentUser || (await waitForAuthUser(fb));
      if (!user) throw new Error('Authentication required. Please log in again.');

      const { doc, setDoc } = fb.fsMod;
      const compressedCover = await compressImageToDataUrl(blogObj.coverImageData || '');
      const slug =
        (blogObj.slug || blogObj.blogHeading || '')
          .toLowerCase()
          .trim()
          .replace(/[^a-z0-9\s-]/g, '')
          .replace(/[\s-]+/g, '-')
          .replace(/^-+|-+$/g, '') || `post-${Date.now()}`;

      const payload = {
        ...blogObj,
        slug,
        coverImageData: compressedCover,
        coverImageUrl: compressedCover,
        author: 'SysArc Infomatix',
        authorUid: user.uid,
        updatedAt: new Date().toISOString(),
        liveUrl: `/SYSARC/blog-article.html?slug=${encodeURIComponent(slug)}`,
      };

      await setDoc(doc(fb.db, 'blogs', payload.id), payload, { merge: true });
      const blogs = await this.listAdminBlogs();
      return { success: true, blog: payload, blogs };
    },

    async deleteAdminBlog(id) {
      const fb = await ensureFirebase();
      if (!fb) {
        const res = await fetch('/SYSARC/api/admin-blogs?id=' + encodeURIComponent(id), {
          method: 'DELETE',
          credentials: 'same-origin',
        });
        const data = await res.json();
        if (!res.ok || !data.success) throw new Error(data.message || 'Delete failed.');
        return data.blogs || [];
      }
      const { doc, deleteDoc } = fb.fsMod;
      await deleteDoc(doc(fb.db, 'blogs', id));
      return this.listAdminBlogs();
    },

    async listPublishedFirestoreBlogs() {
      const fb = await ensureFirebase();
      if (!fb) return [];
      const { collection, getDocs, query, where } = fb.fsMod;
      const q = query(collection(fb.db, 'blogs'), where('status', '==', 'published'));
      const snap = await getDocs(q);
      const list = snap.docs.map((d) => ({ id: d.id, ...d.data() }));
      list.sort((a, b) => String(b.updatedAt || '').localeCompare(String(a.updatedAt || '')));
      return list;
    },

    async getPublishedFirestoreBlogBySlug(slug) {
      const fb = await ensureFirebase();
      if (!fb) return null;
      const { collection, getDocs, query, where, limit } = fb.fsMod;
      const q = query(
        collection(fb.db, 'blogs'),
        where('status', '==', 'published'),
        where('slug', '==', slug),
        limit(1)
      );
      const snap = await getDocs(q);
      if (snap.empty) return null;
      const d = snap.docs[0];
      return { id: d.id, ...d.data() };
    },
  };
})(window);
