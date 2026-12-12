<?php
/**
 * view-leads.php
 * Secure Lead Viewer & CSV Exporter for Sysarc Infomatix
 */

session_start();
require_once __DIR__ . '/db_handler.php';

// Access Passcode (change this passcode as desired)
$adminPasscode = defined('LEADS_VIEWER_PASS') ? LEADS_VIEWER_PASS : (getenv('LEADS_VIEWER_PASS') ?: 'Sysarc@2026');

// Logout action
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION['leads_authenticated'] = false;
    session_destroy();
    header('Location: view-leads.php');
    exit;
}

// Authentication Check
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['passcode'])) {
    if (hash_equals($adminPasscode, $_POST['passcode'])) {
        $_SESSION['leads_authenticated'] = true;
    } else {
        $loginError = 'Invalid passcode. Please try again.';
    }
}

$isAuthenticated = !empty($_SESSION['leads_authenticated']);

// If authenticated and CSV export is requested
if ($isAuthenticated && isset($_GET['export']) && $_GET['export'] === 'csv') {
    $errorRef = null;
    $pdo = getDatabaseConnection($errorRef);
    if ($pdo) {
        $tableName = defined('DB_TABLE_LEADS') ? DB_TABLE_LEADS : 'contact_leads';
        $stmt = $pdo->query("SELECT id, first_name, last_name, email, phone, company, message, mail_status, ip_address, created_at FROM `{$tableName}` ORDER BY id DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=sysarc_leads_' . date('Y-m-d') . '.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Company', 'Message', 'Mail Status', 'IP Address', 'Created At']);
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }
}

// Get DB connection and fetch leads if authenticated
$leads = [];
$dbError = null;
$dbConnected = false;

if ($isAuthenticated) {
    $pdo = getDatabaseConnection($dbError);
    if ($pdo) {
        $dbConnected = true;
        ensureContactLeadsTable($pdo);
        $tableName = defined('DB_TABLE_LEADS') ? DB_TABLE_LEADS : 'contact_leads';
        $stmt = $pdo->query("SELECT * FROM `{$tableName}` ORDER BY id DESC LIMIT 100");
        $leads = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sysarc Infomatix — Contact Leads Live Viewer</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #c3272b;
            --primary-dark: #a11f23;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1e293b;
            --muted: #64748b;
            --border: #e2e8f0;
            --success: #16a34a;
            --danger: #dc2626;
            --warning: #d97706;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); padding: 30px 15px; }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { background: var(--card); border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid var(--border); padding: 30px; margin-bottom: 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 15px; }
        .header h1 { font-size: 24px; color: var(--text); display: flex; align-items: center; gap: 10px; }
        .header h1 span { color: var(--primary); }
        .btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; border: none; transition: all 0.2s; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--muted); }
        .btn-outline:hover { background: #f1f5f9; color: var(--text); }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .badge-success { background: #dcfce7; color: var(--success); }
        .badge-danger { background: #fee2e2; color: var(--danger); }
        .badge-warning { background: #fef3c7; color: var(--warning); }
        .status-banner { padding: 14px 18px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
        .status-banner.connected { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
        .status-banner.unconfigured { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; padding: 12px 14px; background: #f8fafc; color: var(--muted); font-weight: 600; border-bottom: 1px solid var(--border); white-space: nowrap; }
        td { padding: 14px; border-bottom: 1px solid var(--border); vertical-align: top; }
        tr:hover td { background: #f8fafc; }
        .table-responsive { overflow-x: auto; }
        .empty-state { text-align: center; padding: 40px 20px; color: var(--muted); }
        .login-box { max-width: 420px; margin: 80px auto; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 12px 16px; border: 1px solid var(--border); border-radius: 8px; font-size: 15px; }
        .form-control:focus { outline: none; border-color: var(--primary); }
        .alert-danger { background: #fee2e2; color: var(--danger); padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-size: 13px; color: #0f172a; }
    </style>
</head>
<body>

<div class="container">

<?php if (!$isAuthenticated): ?>
    <div class="card login-box">
        <h2 style="font-size:20px; margin-bottom:8px;">Live Lead Viewer</h2>
        <p style="font-size:14px; color:var(--muted); margin-bottom:20px;">Enter the passcode to view live contact leads.</p>
        
        <?php if ($loginError): ?>
            <div class="alert-danger"><?= htmlspecialchars($loginError) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="passcode">Passcode</label>
                <input type="password" id="passcode" name="passcode" class="form-control" placeholder="Enter admin passcode" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Unlock Leads</button>
        </form>
        <p style="font-size:12px; color:var(--muted); margin-top:16px; text-align:center;">Default Passcode: <code>Sysarc@2026</code></p>
    </div>

<?php else: ?>

    <div class="header">
        <h1><span>Sysarc</span> Live Contact Leads</h1>
        <div style="display:flex; gap:10px;">
            <?php if ($dbConnected && count($leads) > 0): ?>
                <a href="?export=csv" class="btn btn-primary">⬇ Export CSV</a>
            <?php endif; ?>
            <a href="?action=logout" class="btn btn-outline">Lock / Logout</a>
        </div>
    </div>

    <?php if ($dbConnected): ?>
        <div class="status-banner connected">
            <span>● <strong>MySQL Database Connected:</strong> Table <code>contact_leads</code> is active on Hostinger.</span>
            <span>Total Leads Loaded: <strong><?= count($leads) ?></strong></span>
        </div>
    <?php else: ?>
        <div class="status-banner unconfigured">
            <div>
                <strong>Database Setup Notice:</strong> 
                <?php if ($dbError): ?>
                    Connection attempt: <?= htmlspecialchars($dbError) ?>
                <?php else: ?>
                    MySQL credentials are not yet entered in <code>db_config.php</code> on Hostinger.
                <?php endif; ?>
                <br><span style="font-size:13px; color:var(--muted); margin-top:4px; display:inline-block;">In Hostinger hPanel, create a database and set credentials in <code>db_config.php</code>. Forms will automatically store leads here.</span>
            </div>
        </div>
    <?php endif; ?>

    <div class="card" style="padding:0; overflow:hidden;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Message</th>
                        <th>Mail Status</th>
                        <th>Submission Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($leads)): ?>
                    <tr>
                        <td colspan="8" class="empty-state">
                            <?php if ($dbConnected): ?>
                                No submissions yet. Test submitting the form on <a href="contact-us.html" target="_blank" style="color:var(--primary);">contact-us.html</a>!
                            <?php else: ?>
                                Connect your Hostinger database to view live stored leads here.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($leads as $l): ?>
                        <tr>
                            <td><strong>#<?= htmlspecialchars((string)$l['id']) ?></strong></td>
                            <td><?= htmlspecialchars($l['first_name'] . ' ' . ($l['last_name'] ?? '')) ?></td>
                            <td><a href="mailto:<?= htmlspecialchars($l['email']) ?>" style="color:var(--primary);"><?= htmlspecialchars($l['email']) ?></a></td>
                            <td><?= htmlspecialchars($l['phone']) ?></td>
                            <td><?= htmlspecialchars($l['company']) ?></td>
                            <td style="max-width:320px; white-space:pre-wrap;"><?= htmlspecialchars($l['message']) ?></td>
                            <td>
                                <?php if ($l['mail_status'] === 'sent'): ?>
                                    <span class="badge badge-success">Delivered</span>
                                <?php elseif ($l['mail_status'] === 'failed'): ?>
                                    <span class="badge badge-danger" title="<?= htmlspecialchars($l['mail_error'] ?? '') ?>">Failed</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space:nowrap; color:var(--muted);"><?= htmlspecialchars((string)$l['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>

</div>

</body>
</html>
