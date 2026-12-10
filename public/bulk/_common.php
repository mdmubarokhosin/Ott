<?php
/**
 * MidnightPlay - Bulk Tools Common Bootstrap
 * ------------------------------------------------------------------
 * সব বাল্ক টুল পেজের জন্য কমন: সেশন গেট, CSRF টোকেন ও
 * প্রফেশনাল/রেসপন্সিভ হেডার-ফুটার UI।
 */

if (!defined('BULK_COMMON')) {
    define('BULK_COMMON', true);

    session_start();

    /** লগইন না থাকলে login.php তে পাঠিয়ে রান বন্ধ করুন */
    function bulk_require_login()
    {
        if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
            header('Location: login.php');
            exit;
        }
    }

    /** CSRF টোকেন না থাকলে তৈরি করুন এবং রিটার্ন করুন */
    function bulk_csrf_token()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** POST রিকোয়েস্টের CSRF টোকেন যাচাই করুন — ব্যর্থ হলে বন্ধ */
    function bulk_verify_csrf()
    {
        $posted = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
        if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $posted)) {
            http_response_code(419);
            die('Invalid CSRF token. Please go back and try again.');
        }
    }

    /** প্যানেল হেডার (নেভিগেশন সহ) রেন্ডার করুন */
    function bulk_header($title, $active = '')
    {
        $links = array(
            'index'        => array('index.php', 'Dashboard'),
            'movie'        => array('movie.php', 'Movie'),
            'show'         => array('show.php', 'Show'),
            'file_manager' => array('file_manager.php', 'File Manager'),
        );
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> - MidnightPlay Bulk Tools</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="page-shell">
    <header class="topbar">
        <a class="brand" href="index.php">
            <span class="brand-badge">MP</span>
            <span class="brand-name">Bulk Tools</span>
        </a>
        <nav class="nav-links">
            <?php foreach ($links as $key => $link): ?>
                <a class="nav-link<?php echo $active === $key ? ' active' : ''; ?>"
                   href="<?php echo $link[0]; ?>"><?php echo $link[1]; ?></a>
            <?php endforeach; ?>
            <button type="button" id="theme-toggle" class="theme-toggle" title="Toggle dark / light theme">&#127769;</button>
            <a class="nav-link nav-logout" href="logout.php">Logout</a>
        </nav>
    </header>
        <?php
    }

    /** প্যানেল ফুটার রেন্ডার করুন */
    function bulk_footer()
    {
        ?>
    <p class="page-footer">MidnightPlay &middot; Bulk Tools</p>
</div>
<script src="theme.js"></script>
</body>
</html>
        <?php
    }
}
