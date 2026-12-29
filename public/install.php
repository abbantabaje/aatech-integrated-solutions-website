<?php
declare(strict_types=1);

/**
 * AATech Integrated Solutions Ltd - secure one-time installer.
 *
 * Creates the .env configuration, imports the database schema and sample
 * data, and creates the FIRST administrator account using a password you
 * choose. No default credentials are ever written to the source code.
 *
 * IMPORTANT: Delete this file (or rename it) immediately after installation.
 */

define('BASE_PATH', dirname(__DIR__));
define('ENV_FILE', BASE_PATH . '/.env');
define('LOCK_FILE', BASE_PATH . '/install.lock');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* -------------------------------------------------------------------------
 | Guard: already installed
 * ---------------------------------------------------------------------- */
$alreadyInstalled = is_file(LOCK_FILE) && is_file(ENV_FILE);

/* -------------------------------------------------------------------------
 | Helpers
 * ---------------------------------------------------------------------- */
function h(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Split a SQL file into individual statements, respecting quotes/comments. */
function split_sql(string $sql): array
{
    $statements = [];
    $current    = '';
    $len        = strlen($sql);
    $inSingle = $inDouble = $inBacktick = false;
    $inLineComment = $inBlockComment = false;

    for ($i = 0; $i < $len; $i++) {
        $ch   = $sql[$i];
        $next = $i + 1 < $len ? $sql[$i + 1] : '';

        if ($inLineComment) {
            if ($ch === "\n") { $inLineComment = false; $current .= "\n"; }
            continue;
        }
        if ($inBlockComment) {
            if ($ch === '*' && $next === '/') { $inBlockComment = false; $i++; }
            continue;
        }
        if (!$inSingle && !$inDouble && !$inBacktick) {
            if ($ch === '-' && $next === '-') { $inLineComment = true; $i++; continue; }
            if ($ch === '#') { $inLineComment = true; continue; }
            if ($ch === '/' && $next === '*') { $inBlockComment = true; $i++; continue; }
        }
        if ($ch === '\\' && ($inSingle || $inDouble)) {
            $current .= $ch . $next;
            $i++;
            continue;
        }
        if ($ch === "'" && !$inDouble && !$inBacktick) {
            $inSingle = !$inSingle;
        } elseif ($ch === '"' && !$inSingle && !$inBacktick) {
            $inDouble = !$inDouble;
        } elseif ($ch === '`' && !$inSingle && !$inDouble) {
            $inBacktick = !$inBacktick;
        } elseif ($ch === ';' && !$inSingle && !$inDouble && !$inBacktick) {
            $trimmed = trim($current);
            if ($trimmed !== '') { $statements[] = $trimmed; }
            $current = '';
            continue;
        }
        $current .= $ch;
    }
    $trimmed = trim($current);
    if ($trimmed !== '') { $statements[] = $trimmed; }

    return $statements;
}

function run_sql(PDO $pdo, string $file): int
{
    $sql = file_get_contents($file);
    if ($sql === false) {
        throw new RuntimeException('Unable to read SQL file: ' . basename($file));
    }
    $count = 0;
    foreach (split_sql($sql) as $statement) {
        $pdo->exec($statement);
        $count++;
    }
    return $count;
}

function env_value(string $value): string
{
    if ($value === '' || preg_match('/[\s#"\'=]/', $value)) {
        return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $value) . '"';
    }
    return $value;
}

$errors  = [];
$notice  = '';

/* -------------------------------------------------------------------------
 | Requirements
 * ---------------------------------------------------------------------- */
$requirements = [
    'PHP 8.0 or newer'          => version_compare(PHP_VERSION, '8.0.0', '>='),
    'PDO MySQL extension'       => extension_loaded('pdo_mysql'),
    'mbstring extension'        => extension_loaded('mbstring'),
    'fileinfo extension'        => extension_loaded('fileinfo'),
    'JSON extension'            => extension_loaded('json'),
    'OpenSSL extension'         => extension_loaded('openssl'),
    'GD extension (recommended)' => extension_loaded('gd'),
    'Root folder writable'      => is_writable(BASE_PATH),
    'public/uploads writable'   => is_dir(BASE_PATH . '/public/uploads') ? is_writable(BASE_PATH . '/public/uploads') : is_writable(BASE_PATH . '/public'),
    'storage/logs writable'     => is_dir(BASE_PATH . '/storage/logs') ? is_writable(BASE_PATH . '/storage/logs') : is_writable(BASE_PATH . '/storage') || @mkdir(BASE_PATH . '/storage/logs', 0775, true),
];
$requirementsOk = !in_array(false, $requirements, true);

$step = (int) ($_GET['step'] ?? 1);

/* -------------------------------------------------------------------------
 | Step 1 -> test database connection and store credentials
 * ---------------------------------------------------------------------- */
if (!$alreadyInstalled && $step === 2 && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $db = [
        'host' => trim((string) ($_POST['db_host'] ?? '127.0.0.1')),
        'port' => trim((string) ($_POST['db_port'] ?? '3306')),
        'name' => trim((string) ($_POST['db_name'] ?? 'aatech_website')),
        'user' => trim((string) ($_POST['db_user'] ?? '')),
        'pass' => (string) ($_POST['db_pass'] ?? ''),
    ];
    if ($db['host'] === '' || $db['name'] === '' || $db['user'] === '') {
        $errors[] = 'Host, database name and user are all required.';
    }
    if (!$errors) {
        try {
            $dsn = "mysql:host={$db['host']};port={$db['port']};charset=utf8mb4";
            $pdo = new PDO($dsn, $db['user'], $db['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $safe = str_replace('`', '', $db['name']);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$safe` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $_SESSION['install']['db'] = $db;
            header('Location: install.php?step=3');
            exit;
        } catch (Throwable $e) {
            $errors[] = 'Could not connect: ' . $e->getMessage();
        }
    }
}

/* -------------------------------------------------------------------------
 | Step 3 -> finalise installation
 * ---------------------------------------------------------------------- */
if (!$alreadyInstalled && $step === 3 && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $db = $_SESSION['install']['db'] ?? null;
    if (!$db) {
        $errors[] = 'Database details were lost. Please start again.';
        $step = 1;
    } else {
        $site = [
            'url'  => rtrim(trim((string) ($_POST['app_url'] ?? '')), '/'),
            'name' => trim((string) ($_POST['app_name'] ?? 'AATech Integrated Solutions Ltd')),
            'env'  => in_array(($_POST['app_env'] ?? 'production'), ['production', 'local'], true) ? $_POST['app_env'] : 'production',
        ];
        $admin = [
            'name'  => trim((string) ($_POST['admin_name'] ?? '')),
            'email' => trim((string) ($_POST['admin_email'] ?? '')),
            'pass'  => (string) ($_POST['admin_password'] ?? ''),
            'pass2' => (string) ($_POST['admin_password_confirm'] ?? ''),
        ];

        if ($site['url'] === '' || !filter_var($site['url'], FILTER_VALIDATE_URL)) {
            $errors[] = 'Please provide a valid website URL (e.g. https://yourdomain.com).';
        }
        if ($admin['name'] === '') {
            $errors[] = 'Administrator name is required.';
        }
        if (!filter_var($admin['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'A valid administrator email is required.';
        }
        if (strlen($admin['pass']) < 8) {
            $errors[] = 'The administrator password must be at least 8 characters.';
        }
        if ($admin['pass'] !== $admin['pass2']) {
            $errors[] = 'The two passwords do not match.';
        }

        if (!$errors) {
            try {
                /* --- connect and create schema --- */
                $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['name']};charset=utf8mb4";
                $pdo = new PDO($dsn, $db['user'], $db['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                run_sql($pdo, BASE_PATH . '/database/schema.sql');

                $seed = BASE_PATH . '/database/seed.sql';
                if (is_file($seed) && !empty($_POST['import_seed'])) {
                    run_sql($pdo, $seed);
                }

                /* --- write .env --- */
                $appKey = bin2hex(random_bytes(32));
                $env = "# AATech Integrated Solutions Ltd - generated by the installer.\n"
                    . "# Keep this file private. Never commit it to version control.\n\n"
                    . "APP_NAME=" . env_value($site['name']) . "\n"
                    . "APP_ENV={$site['env']}\n"
                    . "APP_DEBUG=" . ($site['env'] === 'local' ? 'true' : 'false') . "\n"
                    . "APP_URL=" . env_value($site['url']) . "\n"
                    . "APP_TIMEZONE=Africa/Lagos\n"
                    . "APP_KEY=$appKey\n\n"
                    . "DB_HOST=" . env_value($db['host']) . "\n"
                    . "DB_PORT=" . env_value($db['port']) . "\n"
                    . "DB_NAME=" . env_value($db['name']) . "\n"
                    . "DB_USER=" . env_value($db['user']) . "\n"
                    . "DB_PASS=" . env_value($db['pass']) . "\n\n"
                    . "SESSION_NAME=aatech_sess\n"
                    . "SESSION_LIFETIME=0\n\n"
                    . "MAIL_FROM=no-reply@" . parse_url($site['url'], PHP_URL_HOST) . "\n"
                    . "MAIL_FROM_NAME=" . env_value($site['name']) . "\n"
                    . "MAIL_TRANSPORT=mail\n"
                    . "SMTP_HOST=\nSMTP_PORT=587\nSMTP_USER=\nSMTP_PASS=\nSMTP_SECURE=tls\n\n"
                    . "UPLOAD_MAX_MB=8\n";

                if (@file_put_contents(ENV_FILE, $env) === false) {
                    throw new RuntimeException('Could not write the .env file. Check folder permissions.');
                }
                @chmod(ENV_FILE, 0600);

                /* --- create the first administrator --- */
                $stmt = $pdo->prepare(
                    'INSERT INTO users (name, email, password_hash, role, is_active)
                     VALUES (:name, :email, :hash, "admin", 1)'
                );
                $stmt->execute([
                    'name'  => $admin['name'],
                    'email' => $admin['email'],
                    'hash'  => password_hash($admin['pass'], PASSWORD_DEFAULT),
                ]);

                /* --- lock --- */
                @file_put_contents(LOCK_FILE, 'Installed on ' . date('c') . "\n");
                unset($_SESSION['install']);

                header('Location: install.php?step=4');
                exit;
            } catch (Throwable $e) {
                $errors[] = $e->getMessage();
            }
        }
    }
}

$db = $_SESSION['install']['db'] ?? ['host' => '127.0.0.1', 'port' => '3306', 'name' => 'aatech_website', 'user' => '', 'pass' => ''];
$guessUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
    . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>AATech - Installation</title>
<meta name="robots" content="noindex, nofollow">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    :root { --navy:#0a1f44; --blue:#1263ff; }
    body { background:#f4f6fb; font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif; }
    .install-head { background:linear-gradient(135deg,var(--navy),var(--blue)); color:#fff; padding:2.5rem 0; }
    .install-card { background:#fff; border-radius:1rem; box-shadow:0 10px 40px rgba(10,31,68,.08); }
    .step-pill { display:inline-block; padding:.35rem .9rem; border-radius:999px; background:rgba(255,255,255,.15); font-size:.85rem; }
    .brand-dot { color:#8fb3ff; }
</style>
</head>
<body>
<header class="install-head">
    <div class="container">
        <h1 class="h4 mb-1">AATech Integrated Solutions Ltd</h1>
        <p class="mb-0 opacity-75">Corporate Website &amp; Admin System &mdash; Installer</p>
    </div>
</header>

<main class="container py-4" style="max-width:860px">

<?php if ($alreadyInstalled): ?>
    <div class="install-card p-4 p-md-5 text-center">
        <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
        <h2 class="h4 mt-3">Already installed</h2>
        <p class="text-muted">The application is already configured (<code>.env</code> exists and <code>install.lock</code> is present).</p>
        <div class="alert alert-warning text-start small mb-4">
            For security, please <strong>delete or rename <code>public/install.php</code></strong> so no one can re-run the installer.
        </div>
        <a href="./" class="btn btn-primary">Go to website</a>
        <a href="admin/login" class="btn btn-outline-secondary">Admin login</a>
    </div>
<?php else: ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-2 small">
                <?php foreach ($errors as $err): ?><li><?= h($err) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- STEP 1 -->
    <?php if ($step <= 1): ?>
        <div class="install-card p-4 p-md-5">
            <span class="step-pill text-white bg-secondary mb-3">Step 1 of 3</span>
            <h2 class="h4 mb-3">Server requirements</h2>
            <ul class="list-group list-group-flush mb-4">
                <?php foreach ($requirements as $label => $ok): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span><?= h($label) ?></span>
                        <?php if ($ok): ?>
                            <span class="text-success"><i class="bi bi-check-circle-fill"></i> OK</span>
                        <?php else: ?>
                            <span class="text-danger"><i class="bi bi-x-circle-fill"></i> Missing</span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if (!$requirementsOk): ?>
                <div class="alert alert-warning">Some requirements are not met. Contact your host or enable the missing extensions before continuing.</div>
            <?php endif; ?>

            <h3 class="h5 mt-4 mb-3">Database connection</h3>
            <form method="post" action="install.php?step=2">
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">MySQL host</label><input name="db_host" class="form-control" value="<?= h($db['host']) ?>" required></div>
                    <div class="col-md-4"><label class="form-label">Port</label><input name="db_port" class="form-control" value="<?= h($db['port']) ?>" required></div>
                    <div class="col-12"><label class="form-label">Database name</label><input name="db_name" class="form-control" value="<?= h($db['name']) ?>" required><div class="form-text">Created automatically if it does not exist (where permitted).</div></div>
                    <div class="col-md-6"><label class="form-label">Database user</label><input name="db_user" class="form-control" value="<?= h($db['user']) ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Database password</label><input type="password" name="db_pass" class="form-control" value="<?= h($db['pass']) ?>"></div>
                </div>
                <button class="btn btn-primary mt-4"><i class="bi bi-plug me-1"></i>Test connection &amp; continue</button>
            </form>
        </div>
    <?php endif; ?>

    <!-- STEP 2 (finalise) -->
    <?php if ($step === 3): ?>
        <div class="install-card p-4 p-md-5">
            <span class="step-pill text-white bg-secondary mb-3">Step 3 of 3</span>
            <h2 class="h4 mb-3">Website &amp; administrator</h2>
            <form method="post" action="install.php?step=3">
                <h3 class="h6 text-uppercase text-muted mt-2 mb-3">Website</h3>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label">Website URL</label><input name="app_url" class="form-control" value="<?= h($guessUrl) ?>" required><div class="form-text">No trailing slash, e.g. <code>https://aatech.com.ng</code></div></div>
                    <div class="col-md-4"><label class="form-label">Environment</label>
                        <select name="app_env" class="form-select"><option value="production">Production</option><option value="local">Local (debug on)</option></select>
                    </div>
                    <div class="col-12"><label class="form-label">Company / site name</label><input name="app_name" class="form-control" value="AATech Integrated Solutions Ltd"></div>
                </div>

                <h3 class="h6 text-uppercase text-muted mt-4 mb-3">First administrator</h3>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Full name</label><input name="admin_name" class="form-control" value="Abba Abubakar" required></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="admin_email" class="form-control" placeholder="you@example.com" required></div>
                    <div class="col-md-6"><label class="form-label">Password</label><input type="password" name="admin_password" class="form-control" required><div class="form-text">Minimum 8 characters. Choose a strong, unique password.</div></div>
                    <div class="col-md-6"><label class="form-label">Confirm password</label><input type="password" name="admin_password_confirm" class="form-control" required></div>
                </div>

                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" name="import_seed" id="import_seed" value="1" checked>
                    <label class="form-check-label" for="import_seed">
                        Import sample content (services, categories, demonstration projects and pages).
                        <span class="text-muted d-block small">Demonstration items are clearly labelled. Uncheck for a completely empty website.</span>
                    </label>
                </div>

                <button class="btn btn-primary mt-4"><i class="bi bi-shield-lock me-1"></i>Complete installation</button>
            </form>
        </div>
    <?php endif; ?>

    <!-- STEP 3 (done) -->
    <?php if ($step === 4): ?>
        <div class="install-card p-4 p-md-5">
            <div class="text-center mb-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size:3rem"></i>
                <h2 class="h4 mt-3">Installation complete</h2>
                <p class="text-muted mb-0">Your website and administrator account are ready.</p>
            </div>
            <div class="alert alert-danger">
                <strong>Do this now:</strong> delete or rename <code>public/install.php</code> to prevent anyone re-running the installer.
            </div>
            <div class="d-grid gap-2 d-sm-flex">
                <a href="./" class="btn btn-primary"><i class="bi bi-globe me-1"></i>Open website</a>
                <a href="admin/login" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-in-right me-1"></i>Admin login</a>
            </div>
        </div>
    <?php endif; ?>

<?php endif; ?>

    <p class="text-center text-muted small mt-4 mb-0">
        AATech Integrated Solutions Ltd &middot; <span class="brand-dot">Technology. Innovation. Reliable Solutions.</span>
    </p>
</main>
</body>
</html>
