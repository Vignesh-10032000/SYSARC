<?php
/**
 * db_handler.php
 * Handles MySQL database connection and lead storage for Sysarc Infomatix contact forms.
 */

// Load local database configuration if present
if (file_exists(__DIR__ . '/db_config.php')) {
    require_once __DIR__ . '/db_config.php';
}

/**
 * Returns a PDO database connection if configured, or null if unconfigured/failed.
 *
 * @param string|null $errorRef Will contain error message if connection fails
 * @return PDO|null
 */
function getDatabaseConnection(&$errorRef = null)
{
    $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: 'localhost');
    $port = defined('DB_PORT') ? DB_PORT : (getenv('DB_PORT') ?: '3306');
    $name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: '');
    $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: '');
    $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');

    // If database name or user is not configured, return null gracefully
    if (empty($name) || empty($user)) {
        return null;
    }

    try {
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 5
        ];

        $pdo = new PDO($dsn, $user, $pass, $options);
        return $pdo;
    } catch (PDOException $e) {
        $errorRef = $e->getMessage();
        return null;
    }
}

/**
 * Ensures the contact_leads table exists in the database.
 *
 * @param PDO $pdo
 * @return bool
 */
function ensureContactLeadsTable(PDO $pdo)
{
    $tableName = defined('DB_TABLE_LEADS') ? DB_TABLE_LEADS : 'contact_leads';

    $sql = "CREATE TABLE IF NOT EXISTS `{$tableName}` (
        `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `first_name` VARCHAR(100) NOT NULL,
        `last_name` VARCHAR(100) DEFAULT NULL,
        `email` VARCHAR(191) NOT NULL,
        `phone` VARCHAR(50) NOT NULL,
        `company` VARCHAR(191) NOT NULL,
        `message` TEXT NOT NULL,
        `ip_address` VARCHAR(45) DEFAULT NULL,
        `user_agent` VARCHAR(255) DEFAULT NULL,
        `mail_status` ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
        `mail_error` TEXT DEFAULT NULL,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        INDEX `idx_email` (`email`),
        INDEX `idx_created_at` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

    try {
        $pdo->exec($sql);
        return true;
    } catch (PDOException $e) {
        error_log("Failed to create table {$tableName}: " . $e->getMessage());
        return false;
    }
}

/**
 * Saves a contact form submission to the database.
 *
 * @param PDO $pdo
 * @param array $data Form data array
 * @return int|null Insert ID on success, null on failure
 */
function saveLead(PDO $pdo, array $data)
{
    $tableName = defined('DB_TABLE_LEADS') ? DB_TABLE_LEADS : 'contact_leads';

    // Ensure table exists
    ensureContactLeadsTable($pdo);

    $sql = "INSERT INTO `{$tableName}` 
        (`first_name`, `last_name`, `email`, `phone`, `company`, `message`, `ip_address`, `user_agent`, `mail_status`)
        VALUES 
        (:first_name, :last_name, :email, :phone, :company, :message, :ip_address, :user_agent, :mail_status)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':first_name'  => $data['first_name'] ?? '',
            ':last_name'   => $data['last_name'] ?? '',
            ':email'       => $data['email'] ?? '',
            ':phone'       => $data['phone'] ?? '',
            ':company'     => $data['company'] ?? '',
            ':message'     => $data['message'] ?? '',
            ':ip_address'  => substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45),
            ':user_agent'  => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ':mail_status' => 'pending'
        ]);

        return (int) $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log("Failed to save lead: " . $e->getMessage());
        return null;
    }
}

/**
 * Directory used for the file-based lead backup. Override with LEADS_BACKUP_DIR (ideally a path
 * outside the web root).
 *
 * @return string
 */
function getLeadBackupDirectory()
{
    $configured = defined('LEADS_BACKUP_DIR') ? LEADS_BACKUP_DIR : getenv('LEADS_BACKUP_DIR');
    return $configured ? rtrim((string) $configured, '/\\') : __DIR__ . '/lead-backups';
}

/**
 * Last-resort lead storage for when the database is not configured or unreachable.
 *
 * Without this, a submission is lost whenever SMTP also fails and the visitor sees "could not be
 * sent". Leads are appended as JSON lines to a monthly file. The file is a .php file that exits on
 * its first line and the directory is denied by .htaccess, so the contents are never served.
 *
 * @param array $data Form data array
 * @return string|null File name the lead was written to, or null if it could not be stored
 */
function saveLeadToFile(array $data)
{
    $dir = getLeadBackupDirectory();

    if (!is_dir($dir) && !@mkdir($dir, 0750, true) && !is_dir($dir)) {
        error_log("Failed to create lead backup directory: {$dir}");
        return null;
    }

    $htaccess = $dir . '/.htaccess';
    if (!is_file($htaccess)) {
        @file_put_contents($htaccess, "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
    }

    $file = $dir . '/leads-' . date('Y-m') . '.php';
    $prefix = is_file($file) ? '' : "<?php http_response_code(404); exit; ?>\n";

    $record = [
        'created_at'  => date('c'),
        'first_name'  => $data['first_name'] ?? '',
        'last_name'   => $data['last_name'] ?? '',
        'email'       => $data['email'] ?? '',
        'phone'       => $data['phone'] ?? '',
        'company'     => $data['company'] ?? '',
        'message'     => $data['message'] ?? '',
        'ip_address'  => substr($_SERVER['REMOTE_ADDR'] ?? '', 0, 45),
        'user_agent'  => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        'mail_status' => 'pending',
    ];

    $line = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
    if ($line === false || @file_put_contents($file, $prefix . $line . "\n", FILE_APPEND | LOCK_EX) === false) {
        error_log("Failed to write lead backup: {$file}");
        return null;
    }

    return basename($file);
}

/**
 * Updates the mail delivery status for a lead in the database.
 *
 * @param PDO $pdo
 * @param int $leadId
 * @param string $status 'sent' or 'failed'
 * @param string|null $error
 * @return bool
 */
function updateLeadMailStatus(PDO $pdo, int $leadId, string $status, $error = null)
{
    $tableName = defined('DB_TABLE_LEADS') ? DB_TABLE_LEADS : 'contact_leads';

    $sql = "UPDATE `{$tableName}` 
            SET `mail_status` = :status, `mail_error` = :error 
            WHERE `id` = :id";

    try {
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':error'  => $error ? substr($error, 0, 1000) : null,
            ':id'     => $leadId
        ]);
    } catch (PDOException $e) {
        error_log("Failed to update mail status for lead #{$leadId}: " . $e->getMessage());
        return false;
    }
}
