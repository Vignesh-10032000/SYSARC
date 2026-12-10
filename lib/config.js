'use strict';

const fs = require('fs');
const path = require('path');
const crypto = require('crypto');

function loadConfig(rootDir = path.resolve(__dirname, '..')) {
  let local = {};
  const localPath = path.join(rootDir, 'config.local.js');
  if (fs.existsSync(localPath)) {
    // eslint-disable-next-line global-require, import/no-dynamic-require
    local = require(localPath) || {};
  }

  const smtpLocal = local.smtp || {};
  const dbLocal = local.db || {};

  // Generate an ephemeral runtime secret if none is provided via env/local config
  const runtimeSecret =
    process.env.SESSION_SECRET ||
    local.sessionSecret ||
    crypto.randomBytes(32).toString('hex');

  return {
    rootDir,
    port: Number(process.env.PORT || local.port || 8000),
    previewMode:
      process.argv.includes('--preview') ||
      process.env.SYSARC_PREVIEW_MODE === '1' ||
      process.env.SYSARC_PREVIEW_MODE === 'true',
    sessionSecret: runtimeSecret,
    leadsViewerPass:
      process.env.LEADS_VIEWER_PASS ||
      local.leadsViewerPass ||
      'Sysarc@2026',
    smtp: {
      host: process.env.SMTP_HOST || smtpLocal.host || 'smtp.office365.com',
      port: Number(process.env.SMTP_PORT || smtpLocal.port || 587),
      user:
        process.env.SMTP_USER ||
        smtpLocal.user ||
        'vinothkumar.baskar@sysarcinfomatix.com',
      pass: process.env.SMTP_PASS || smtpLocal.pass || '',
      recipientEmail:
        process.env.CONTACT_RECIPIENT_EMAIL ||
        smtpLocal.recipientEmail ||
        'vinothkumar.baskar@sysarcinfomatix.com',
      careersRecipientEmail:
        process.env.CAREERS_RECIPIENT_EMAIL ||
        smtpLocal.careersRecipientEmail ||
        'hr@sysarcinfomatix.com',
    },
    db: {
      host: process.env.DB_HOST || dbLocal.host || 'localhost',
      port: Number(process.env.DB_PORT || dbLocal.port || 3306),
      name: process.env.DB_NAME || dbLocal.name || '',
      user: process.env.DB_USER || dbLocal.user || '',
      pass: process.env.DB_PASS || dbLocal.pass || '',
      tableLeads:
        process.env.DB_TABLE_LEADS || dbLocal.tableLeads || 'contact_leads',
    },
  };
}

module.exports = { loadConfig };
