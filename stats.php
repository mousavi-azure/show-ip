<?php
declare(strict_types=1);
/**
 * Private visitor statistics. Set STATS_PASSWORD (12+ characters) in .env;
 * without it this page does not exist.
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/ipdata.php';
require_once __DIR__ . '/includes/tools-lib.php';
require_once __DIR__ . '/includes/stats-lib.php';

$password = (string)(getenv('STATS_PASSWORD') ?: '');
if (strlen($password) < 12) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');

session_name('stats');
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Strict',
    'cookie_secure' => ($_SERVER['HTTP_HOST'] ?? '') === 'show-ip.ir',
    'use_strict_mode' => true,
]);

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (isset($_POST['logout'])) {
        $_SESSION = [];
        session_destroy();
        header('Location: /stats.php', true, 303);
        exit;
    }
    if (!visitorWithinLimit('stats-login', getClientIp(), 5, 900)) {
        $error = 'Too many attempts. Wait 15 minutes.';
    } elseif (hash_equals($password, (string)($_POST['password'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['stats'] = hash('sha256', $password);
        header('Location: /stats.php', true, 303);
        exit;
    } else {
        $error = 'Wrong password.';
    }
}
$loggedIn = hash_equals(hash('sha256', $password), (string)($_SESSION['stats'] ?? ''));
$n = static fn(int $v): string => number_format($v);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Visitor statistics</title>
<link rel="stylesheet" href="/assets/css/site.css">
<?php include __DIR__ . '/includes/partials/theme-init.php'; ?>
<style>
    .st { max-width: 920px; margin: 0 auto; padding: 24px 16px 60px; }
    .st h1 { font-weight: 900; font-size: 1.5rem; }
    .st-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
    .st-tiles { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 12px; }
    .st-box { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; padding: 16px; margin-bottom: 14px; }
    .st-tiles .st-box { margin: 0 0 14px; }
    .st-box h2 { font-size: 1rem; font-weight: 800; margin-bottom: 12px; }
    .st-box small { color: var(--text-muted); display: block; }
    .st-num { font-size: 1.9rem; font-weight: 900; line-height: 1.3; }
    .st-chart { display: flex; align-items: flex-end; gap: 2px; height: 180px; border-bottom: 1px solid var(--border-strong); }
    .st-col { flex: 1; height: 100%; display: flex; align-items: flex-end; justify-content: center; position: relative; }
    .st-bar { width: 100%; max-width: 24px; background: var(--accent); border-radius: 4px 4px 0 0; }
    .st-col:hover, .st-col:focus { background: var(--accent-soft); outline: none; }
    .st-tip { display: none; position: absolute; top: 0; z-index: 2; white-space: nowrap; padding: 6px 10px; border-radius: 8px; font-size: .8rem; background: var(--surface); border: 1px solid var(--border-strong); box-shadow: var(--shadow-md); }
    .st-col:hover .st-tip, .st-col:focus .st-tip { display: block; }
    .st-col:nth-child(-n+5) .st-tip { left: 0; }
    .st-col:nth-last-child(-n+5) .st-tip { right: 0; }
    .st-axis { display: flex; justify-content: space-between; color: var(--text-muted); font-size: .75rem; margin-top: 4px; }
    .st table { width: 100%; border-collapse: collapse; font-size: .9rem; }
    .st th, .st td { padding: 7px 6px; border-bottom: 1px solid var(--border); text-align: left; overflow-wrap: anywhere; }
    .st td:not(:first-child), .st th:not(:first-child) { text-align: right; font-variant-numeric: tabular-nums; }
    .st-login { max-width: 360px; margin: 12vh auto; }
</style>
</head>
<body>
<main class="st">
<?php if (!$loggedIn): ?>
    <form method="post" class="st-box st-login">
        <h1>Visitor statistics</h1>
        <?php if ($error !== ''): ?><p class="alert alert-warning" role="alert"><?= e($error) ?></p><?php endif; ?>
        <label class="form-label" for="pw">Password</label>
        <input class="form-control" type="password" name="password" id="pw" autocomplete="current-password" required>
        <p><button class="btn btn-primary" type="submit">Sign in</button></p>
    </form>
<?php else:
    $s = statsSummary();
    $now = statsNow();
    $series = [];
    for ($i = 29; $i >= 0; $i--) {
        $d = $now->modify("-$i days")->format('Y-m-d');
        $series[$d] = $s['days'][$d] ?? ['visitors' => 0, 'views' => 0];
    }
    $max = max(1, ...array_column($series, 'visitors'));
    $today = $series[$now->format('Y-m-d')];
    $yesterday = $series[$now->modify('-1 day')->format('Y-m-d')];
    $month = $s['months'][$now->format('Y-m')] ?? ['visitors' => 0, 'views' => 0, 'mobile' => 0];
?>
    <div class="st-head">
        <h1>Visitor statistics</h1>
        <form method="post"><button class="btn" name="logout" value="1">Sign out</button></form>
    </div>
    <div class="st-tiles">
        <div class="st-box"><small>Visitors today</small><div class="st-num"><?= $n($today['visitors']) ?></div><small><?= $n($today['views']) ?> page views</small></div>
        <div class="st-box"><small>Visitors yesterday</small><div class="st-num"><?= $n($yesterday['visitors']) ?></div><small><?= $n($yesterday['views']) ?> page views</small></div>
        <div class="st-box"><small>Visitors this month</small><div class="st-num"><?= $n($month['visitors']) ?></div><small><?= $n($month['views']) ?> page views</small></div>
        <div class="st-box"><small>On mobile this month</small><div class="st-num"><?= $month['visitors'] > 0 ? (int)round($month['mobile'] * 100 / $month['visitors']) . '%' : '—' ?></div><small>of visitors</small></div>
    </div>

    <section class="st-box">
        <h2>Daily visitors, last 30 days (peak <?= $n(max(array_column($series, 'visitors'))) ?>)</h2>
        <div class="st-chart">
            <?php foreach ($series as $d => $v): ?>
            <div class="st-col" tabindex="0" aria-label="<?= e("$d: {$v['visitors']} visitors, {$v['views']} page views") ?>">
                <span class="st-tip"><?= e($d) ?> · <b><?= $n($v['visitors']) ?></b> visitors · <?= $n($v['views']) ?> views</span>
                <div class="st-bar" style="height: <?= round($v['visitors'] * 100 / $max, 1) ?>%"></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="st-axis"><span><?= e((string)array_key_first($series)) ?></span><span><?= e((string)array_key_last($series)) ?></span></div>
        <details>
            <summary>Show as table</summary>
            <table><tr><th>Day</th><th>Visitors</th><th>Page views</th></tr>
                <?php foreach (array_reverse($series) as $d => $v): ?><tr><td><?= e($d) ?></td><td><?= $n($v['visitors']) ?></td><td><?= $n($v['views']) ?></td></tr><?php endforeach; ?>
            </table>
        </details>
    </section>

    <section class="st-box">
        <h2>By month</h2>
        <table><tr><th>Month</th><th>Visitors</th><th>Page views</th></tr>
            <?php foreach (array_reverse($s['months']) as $m => $v): ?><tr><td><?= e((string)$m) ?></td><td><?= $n($v['visitors']) ?></td><td><?= $n($v['views']) ?></td></tr><?php endforeach; ?>
        </table>
    </section>

    <?php foreach ([['Top pages, last 30 days', 'Page', 'Views', $s['pages']], ['Where visitors came from, last 30 days', 'Site', 'Visits', $s['refs']]] as [$title, $col, $unit, $rows]): ?>
    <section class="st-box">
        <h2><?= e($title) ?></h2>
        <?php if ($rows === []): ?><small>No data yet.</small><?php else: ?>
        <table><tr><th><?= e($col) ?></th><th><?= e($unit) ?></th></tr>
            <?php foreach (array_slice($rows, 0, 15, true) as $name => $count): ?><tr><td><?= e((string)$name) ?></td><td><?= $n($count) ?></td></tr><?php endforeach; ?>
        </table>
        <?php endif; ?>
    </section>
    <?php endforeach; ?>
<?php endif; ?>
</main>
</body>
</html>
