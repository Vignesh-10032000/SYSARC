<?php
/**
 * Database Configuration Template
 * 
 * Instructions:
 * 1. Copy this file to 'db_config.php' on your Hostinger server (or define these in your environment variables).
 * 2. Fill in your Hostinger MySQL database details (created in Hostinger hPanel -> Databases).
 * 3. 'db_config.php' is git-ignored and will NOT be overwritten by future Git pulls.
 */

// Hostinger MySQL Host (usually 'localhost')
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');

// Hostinger MySQL Port (usually 3306)
define('DB_PORT', getenv('DB_PORT') ?: '3306');

// Database Name (e.g., u123456789_sysarc)
define('DB_NAME', getenv('DB_NAME') ?: '');

// Database Username (e.g., u123456789_admin)
define('DB_USER', getenv('DB_USER') ?: '');

// Database Password
define('DB_PASS', getenv('DB_PASS') ?: '');

// Table name for contact form leads
define('DB_TABLE_LEADS', 'contact_leads');
