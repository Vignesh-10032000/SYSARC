<?php
/*
Plugin Name: Sysarc Smart Incident Log
Description: Logs only slow, heavy, fatal, and suspicious WordPress requests.
Version: 2.0
*/

if (!defined('ABSPATH')) {
    exit;
}

// ── CONFIG ────────────────────────────────────────────────────────────────────
define('SYSARC_LOG_FILE',     WP_CONTENT_DIR . '/sysarc-logs/sysarc.log');        // General slow/suspicious log
define('SYSARC_DOWN_FILE',    WP_CONTENT_DIR . '/sysarc-logs/sysarc-down.log');   // Server down/fatal log
define('SYSARC_SLOW_SEC',     1.5);    // 1.5 sec+ = slow
define('SYSARC_HIGH_MEM_MB',  128);    // Peak memory threshold (MB)
define('SYSARC_HIGH_QUERY',   200);    // High DB query threshold
define('SYSARC_MAX_LOG_MB',   20);     // Rotate log after 20MB
// ─────────────────────────────────────────────────────────────────────────────

$GLOBALS['sysarc_start_time'] = microtime(true);

// Create log directory if not exists
$sysarc_log_dir = WP_CONTENT_DIR . '/sysarc-logs';
if (!file_exists($sysarc_log_dir)) {
    mkdir($sysarc_log_dir, 0755, true);
    file_put_contents($sysarc_log_dir . '/.htaccess', "Deny from all\n");
    file_put_contents($sysarc_log_dir . '/index.php', '<?php // silence');
}

// ── LOG WRITER WITH ROTATION ──────────────────────────────────────────────────
if (!function_exists('sysarc_write_log')) {
    function sysarc_write_log($file, $data) {
        // Rotate if file exceeds max size
        if (file_exists($file) && filesize($file) > (SYSARC_MAX_LOG_MB * 1024 * 1024)) {
            rename($file, $file . '.' . date('Ymd-His') . '.bak');
        }
        $line = '[' . date('Y-m-d H:i:s') . '] ' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . PHP_EOL;
        file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }
}

// ── MAIN SHUTDOWN HOOK ────────────────────────────────────────────────────────
register_shutdown_function(function () {
    global $wpdb;

    $start    = isset($GLOBALS['sysarc_start_time']) ? $GLOBALS['sysarc_start_time'] : microtime(true);
    $duration = round(microtime(true) - $start, 0004);

    $uri     = isset($_SERVER['REQUEST_URI'])      ? $_SERVER['REQUEST_URI']      : '';
    $method  = isset($_SERVER['REQUEST_METHOD'])   ? $_SERVER['REQUEST_METHOD']   : '';
    $host    = isset($_SERVER['HTTP_HOST'])         ? $_SERVER['HTTP_HOST']        : '';
    $referer = isset($_SERVER['HTTP_REFERER'])      ? $_SERVER['HTTP_REFERER']     : '';
    $ua      = isset($_SERVER['HTTP_USER_AGENT'])   ? $_SERVER['HTTP_USER_AGENT']  : '';
    $code    = function_exists('http_response_code') ? http_response_code() : 200;

    // Real IP — Cloudflare + proxy aware
    $ip = 'UNKNOWN';
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $candidate = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                $ip = $candidate;
                break;
            }
        }
    }

    // Memory
    $memory_peak_mb = function_exists('memory_get_peak_usage')
        ? round(memory_get_peak_usage(true) / 1048576, 2)
        : 0;

    // DB queries
    $query_count = 0;
    $query_time  = null;
    if (defined('SAVEQUERIES') && SAVEQUERIES && isset($wpdb->queries) && is_array($wpdb->queries)) {
        $query_count = count($wpdb->queries);
        $qt = 0;
        foreach ($wpdb->queries as $q) {
            if (isset($q[1])) $qt += (float)$q[1];
        }
        $query_time = round($qt, 4);
    } elseif (isset($wpdb->num_queries)) {
        $query_count = (int)$wpdb->num_queries;
    }

    // Request type flags
    $is_ajax   = function_exists('wp_doing_ajax') && wp_doing_ajax();
    $is_cron   = function_exists('wp_doing_cron') && wp_doing_cron();
    $is_rest   = defined('REST_REQUEST') && REST_REQUEST;
    $is_admin  = function_exists('is_admin') && is_admin();
    $is_login  = strpos($uri, 'wp-login.php') !== false;
    $is_xmlrpc = strpos($uri, 'xmlrpc.php') !== false;

    // Fatal error check
    $fatal = null;
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        $fatal = [
            'type'    => $error['type'],
            'message' => $error['message'],
            'file'    => str_replace(ABSPATH, '', $error['file']),
            'line'    => $error['line'],
        ];
    }

    // Skip static files
    $skip_ext = ['.css','.js','.jpg','.jpeg','.png','.gif','.svg','.webp','.ico','.woff','.woff2','.ttf','.map'];
    foreach ($skip_ext as $ext) {
        if ($uri && stripos($uri, $ext) !== false) return;
    }

    // ── BUILD REASONS ─────────────────────────────────────────────────────────
    $reasons       = [];
    $is_down_event = false;

    if ($duration >= SYSARC_SLOW_SEC)          $reasons[] = 'slow_request';
    if ($memory_peak_mb >= SYSARC_HIGH_MEM_MB) $reasons[] = 'high_memory';
    if ($query_count >= SYSARC_HIGH_QUERY)     $reasons[] = 'high_query_count';
    if ($is_login)                             $reasons[] = 'login';
    if ($is_xmlrpc)                            $reasons[] = 'xmlrpc';
    if ($is_ajax)                              $reasons[] = 'ajax';
    if ($is_cron)                              $reasons[] = 'cron';

    // Down event reasons — these ALWAYS get written to down log
    if (!empty($fatal)) {
        $reasons[]     = 'fatal_error';
        $is_down_event = true;
    }
    if (in_array((int)$code, [500, 502, 503, 504], true)) {
        $reasons[]     = 'server_error_' . $code;
        $is_down_event = true;
    }
    if ($duration >= 10) {
        $reasons[]     = 'timeout_risk';  // 10 sec+ = PHP likely timed out
        $is_down_event = true;
    }

    // Nothing suspicious — skip
    if (empty($reasons)) return;

    // ── BUILD LOG DATA ────────────────────────────────────────────────────────
    $data = [
        'reasons'           => $reasons,
        'method'            => $method,
        'host'              => $host,
        'uri'               => $uri,
        'response_code'     => $code,
        'duration_sec'      => $duration,
        'memory_peak_mb'    => $memory_peak_mb,
        'db_query_count'    => $query_count,
        'db_query_time_sec' => $query_time,
        'is_admin'          => $is_admin  ? 1 : 0,
        'is_ajax'           => $is_ajax   ? 1 : 0,
        'is_cron'           => $is_cron   ? 1 : 0,
        'is_rest'           => $is_rest   ? 1 : 0,
        'is_login'          => $is_login  ? 1 : 0,
        'is_xmlrpc'         => $is_xmlrpc ? 1 : 0,
        'ip'                => $ip,
        'referer'           => $referer,
        'user_agent'        => substr($ua, 0, 200),
        'queried_object_id' => function_exists('get_queried_object_id') ? get_queried_object_id() : 0,
        'template'          => function_exists('get_page_template') ? str_replace(ABSPATH, '', get_page_template()) : '',
        'fatal'             => $fatal,
    ];

    // ── WRITE LOGS ────────────────────────────────────────────────────────────

    // Always write to general log
    sysarc_write_log(SYSARC_LOG_FILE, $data);

    // Additionally write to down log if it's a serious event
    if ($is_down_event) {
        sysarc_write_log(SYSARC_DOWN_FILE, $data);
    }
});