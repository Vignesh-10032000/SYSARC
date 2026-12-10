'use strict';

const mysql = require('mysql2/promise');

function sanitizeTableName(name) {
  const cleaned = String(name || 'contact_leads').replace(/[^a-zA-Z0-9_]/g, '');
  return cleaned || 'contact_leads';
}

async function getDatabaseConnection(dbCfg) {
  if (!dbCfg || !dbCfg.name || !dbCfg.user) {
    return { conn: null, error: null };
  }
  try {
    const conn = await mysql.createConnection({
      host: dbCfg.host || 'localhost',
      port: Number(dbCfg.port || 3306),
      database: dbCfg.name,
      user: dbCfg.user,
      password: dbCfg.pass || '',
      connectTimeout: 5000,
    });
    return { conn, error: null };
  } catch (err) {
    return { conn: null, error: err.message };
  }
}

async function ensureContactLeadsTable(conn, tableName) {
  const tbl = sanitizeTableName(tableName);
  const sql = `CREATE TABLE IF NOT EXISTS \`${tbl}\` (
    \`id\` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    \`first_name\` VARCHAR(100) NOT NULL,
    \`last_name\` VARCHAR(100) DEFAULT NULL,
    \`email\` VARCHAR(191) NOT NULL,
    \`phone\` VARCHAR(50) NOT NULL,
    \`company\` VARCHAR(191) NOT NULL,
    \`message\` TEXT NOT NULL,
    \`ip_address\` VARCHAR(45) DEFAULT NULL,
    \`user_agent\` VARCHAR(255) DEFAULT NULL,
    \`mail_status\` ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    \`mail_error\` TEXT DEFAULT NULL,
    \`created_at\` DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX \`idx_email\` (\`email\`),
    INDEX \`idx_created_at\` (\`created_at\`)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;`;
  await conn.execute(sql);
  return true;
}

async function saveLead(conn, tableName, data, reqMeta = {}) {
  const tbl = sanitizeTableName(tableName);
  await ensureContactLeadsTable(conn, tbl);
  const sql = `INSERT INTO \`${tbl}\`
    (\`first_name\`, \`last_name\`, \`email\`, \`phone\`, \`company\`, \`message\`, \`ip_address\`, \`user_agent\`, \`mail_status\`)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)`;
  const [result] = await conn.execute(sql, [
    String(data.first_name || '').slice(0, 100),
    String(data.last_name || '').slice(0, 100),
    String(data.email || '').slice(0, 191),
    String(data.phone || '').slice(0, 50),
    String(data.company || '').slice(0, 191),
    String(data.message || ''),
    String(reqMeta.ip || '').slice(0, 45),
    String(reqMeta.userAgent || '').slice(0, 255),
    'pending',
  ]);
  return result.insertId || null;
}

async function updateLeadMailStatus(conn, tableName, leadId, status, errorMsg = null) {
  const tbl = sanitizeTableName(tableName);
  const sql = `UPDATE \`${tbl}\` SET \`mail_status\` = ?, \`mail_error\` = ? WHERE \`id\` = ?`;
  await conn.execute(sql, [
    status,
    errorMsg ? String(errorMsg).slice(0, 1000) : null,
    leadId,
  ]);
}

async function fetchLeads(conn, tableName, limit = 100) {
  const tbl = sanitizeTableName(tableName);
  await ensureContactLeadsTable(conn, tbl);
  const safeLimit = Math.max(1, Math.min(1000, Number(limit) || 100));
  const [rows] = await conn.execute(
    `SELECT id, first_name, last_name, email, phone, company, message, mail_status, mail_error, ip_address, created_at
     FROM \`${tbl}\` ORDER BY id DESC LIMIT ${safeLimit}`
  );
  return rows;
}

module.exports = {
  getDatabaseConnection,
  ensureContactLeadsTable,
  saveLead,
  updateLeadMailStatus,
  fetchLeads,
};
