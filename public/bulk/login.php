<?php
/**
 * MidnightPlay - Bulk Tools Login
 * ------------------------------------------------------------------
 * পরিষ্কার সংস্করণ: অবফাস্কেটেড, CSRF সুরক্ষিত, ব্রুট-ফোর্স থ্রটল সহ।
 * ক্রেডেনশিয়াল config.php এর মাধ্যমে Laravel .env (BULK_ADMIN_USER /
 * BULK_ADMIN_PASS) থেকে লোড হয় — কোডে কোনো হার্ডকোড পাসওয়ার্ড নেই।
 */

session_start();

// ইতিমধ্যে লগইন করা থাকলে index.php তে পাঠান
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/config.php';

// CSRF টোকেন তৈরি
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// সহজ ব্রুট-ফোর্স থ্রটল: ৫ বার ভুল চেষ্টার পর ৫ মিনিট অপেক্ষা
$lockout_key = 'bulk_fail_until';
$fail_count_key = 'bulk_fail_count';
if (isset($_SESSION[$lockout_key]) && time() < $_SESSION[$lockout_key]) {
    $remaining = ceil(($_SESSION[$lockout_key] - time()) / 60);
    $error_message = "Too many failed attempts. Try again in {$remaining} minute(s).";
} else {
    if (isset($_SESSION[$fail_count_key]) && $_SESSION[$fail_count_key] >= 5) {
        $_SESSION[$lockout_key] = time() + 300;
        $_SESSION[$fail_count_key] = 0;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $posted_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!hash_equals($_SESSION['csrf_token'], $posted_token)) {
            $error_message = 'Invalid session token. Please try again.';
        } else {
            $username = isset($_POST['username']) ? trim($_POST['username']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            if (hash_equals($bulk_admin_user, $username) && hash_equals($bulk_admin_pass, $password)) {
                session_regenerate_id(true);
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $username;
                unset($_SESSION[$fail_count_key], $_SESSION[$lockout_key]);
                header('Location: index.php');
                exit;
            }

            $_SESSION[$fail_count_key] = isset($_SESSION[$fail_count_key]) ? $_SESSION[$fail_count_key] + 1 : 1;
            usleep(500000); // ব্রুট-ফোর্স স্লো করতে সামান্য বিলম্ব
            $error_message = 'Invalid username or password.';
        }
    }
}

$using_defaults = !empty($bulk_using_default_credentials);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MidnightPlay Bulk Tools</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="page-shell">
        <div class="container auth-card">
            <div class="auth-topbar">
                <div class="brand">
                    <span class="brand-badge">MP</span>
                    <div>
                        <h1>Bulk Tools</h1>
                        <p class="brand-sub">MidnightPlay Import &amp; File Manager Panel</p>
                    </div>
                </div>
                <button type="button" id="theme-toggle" class="theme-toggle" title="Toggle dark / light theme">&#127769;</button>
            </div>

            <?php if ($using_defaults): ?>
                <p class="warning">
                    আপনি ডিফল্ট অ্যাডমিন ক্রেডেনশিয়াল ব্যবহার করছেন। প্রোডাকশনে যাওয়ার আগে
                    মূল <strong>.env</strong> ফাইলে <strong>BULK_ADMIN_USER</strong> ও
                    <strong>BULK_ADMIN_PASS</strong> পরিবর্তন করুন।
                </p>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <p class="error"><?php echo htmlspecialchars($error_message); ?></p>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" autocomplete="off">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <input type="submit" value="Login" class="button button-block">
            </form>
        </div>
        <p class="page-footer">MidnightPlay &middot; Bulk Tools</p>
    </div>
    <script src="theme.js"></script>
</body>
</html>
