/**
 * Sample local configuration for SysArc Infomatix Node.js backend.
 * Copy to `config.local.js` (gitignored) or provide via environment variables.
 */
module.exports = {
  port: process.env.PORT || 8000,
  sessionSecret: process.env.SESSION_SECRET || '',
  leadsViewerPass: process.env.LEADS_VIEWER_PASS || '',
  smtp: {
    host: process.env.SMTP_HOST || 'smtp.office365.com',
    port: Number(process.env.SMTP_PORT || 587),
    user: process.env.SMTP_USER || '',
    pass: process.env.SMTP_PASS || '',
    recipientEmail: process.env.CONTACT_RECIPIENT_EMAIL || '',
    careersRecipientEmail: process.env.CAREERS_RECIPIENT_EMAIL || 'hr@sysarcinfomatix.com',
  },
  db: {
    host: process.env.DB_HOST || 'localhost',
    port: Number(process.env.DB_PORT || 3306),
    name: process.env.DB_NAME || '',
    user: process.env.DB_USER || '',
    pass: process.env.DB_PASS || '',
    tableLeads: process.env.DB_TABLE_LEADS || 'contact_leads',
  },
};
