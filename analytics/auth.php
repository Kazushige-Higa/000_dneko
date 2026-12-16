<?php
// 集計APIにはサイト直下の visitor_tracker.php も含む。
session_name('dneko_analytics');
session_start([
    'use_strict_mode' => true,
    'use_only_cookies' => true,
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax',
    'cookie_path' => '/',
]);
header('Cache-Control: private, no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');

function analyticsAuthorized(): bool {
    return ($_SESSION['analytics_until'] ?? 0) > time();
}

function requireAnalyticsApi(): void {
    $allowed = analyticsAuthorized();
    session_write_close(); // 外部APIの応答待ちで他の集計を止めない
    if (!$allowed) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'ログインが必要です']);
        exit;
    }
}

function analyticsLogin(string $password): string {
    // セッションを作り直しても同じ送信元の連続試行を制限する。
    $key = hash('sha256', __DIR__ . ':' . $_SERVER['REMOTE_ADDR']);
    $file = fopen(sys_get_temp_dir() . '/analytics-' . $key, 'c+');
    if (!$file || !flock($file, LOCK_EX)) {
        return 'ログインできません。しばらくしてからお試しください。';
    }
    try {
        [$count, $until] = json_decode(stream_get_contents($file), true) ?: [0, 0];
        if ($until <= time()) {
            $count = 0;
            $until = time() + 300;
        }
        if ($count >= 5) {
            return '試行回数の上限に達しました。5分後にお試しください。';
        }
        $valid = strlen($password) === 4 && password_verify($password, '$2y$12$OyCilzlzU8Ud2onnpVify.R41SG20FVI9rvfodkuM0hV6qRICof7a');
        rewind($file);
        ftruncate($file, 0);
        if (!$valid) {
            fwrite($file, json_encode([$count + 1, $until]));
            return 'パスワードが違います。';
        }
        session_regenerate_id(true);
        $_SESSION['analytics_until'] = time() + 1800;
        return '';
    } finally {
        fclose($file);
    }
}

function requireAnalyticsPage(): void {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['logout'])) {
            $_SESSION = [];
            session_destroy();
        } else {
            $error = analyticsLogin(is_string($_POST['password'] ?? null) ? $_POST['password'] : '');
        }
        if ($error === '') {
            header('Location: ./', true, 303);
            exit;
        }
    }
    $allowed = analyticsAuthorized();
    session_write_close();
    if ($allowed) return;
    ?>
<!doctype html>
<html lang="ja">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>アクセス解析へのログイン | デザネコ</title>
<style>
* { box-sizing:border-box }
body { margin:0; min-height:100vh; display:grid; place-items:center; color:#172541; background:#f1f5f9; font:14px/1.6 "Hiragino Sans",sans-serif }
main { width:min(380px,92%); background:white; border:1px solid #dbe3ef; border-radius:16px; padding:32px; box-shadow:0 12px 36px #152a5010 }
img { height:32px }
h1 { font-size:20px; margin:20px 0 }
input,button { display:block; width:100%; font:inherit; font-size:16px; padding:10px; border:1px solid #bac6d6; border-radius:8px; margin-top:6px }
button { margin-top:18px; background:#4338ca; color:white; border:none; cursor:pointer }
p { color:#b42318 }
</style>
<main>
<img src="../images/logo.png" alt="デザネコ">
<h1>アクセス解析にログイン</h1>
<form method="post">
<label>パスワード<input type="password" name="password" autocomplete="current-password" inputmode="numeric" required autofocus></label>
<?php if ($error): ?><p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif ?>
<button>ログイン</button>
</form>
</main>
</html>
    <?php
    exit;
}
