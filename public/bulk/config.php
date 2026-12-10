<?php
/**
 * MidnightPlay - Bulk Tools Configuration
 * ------------------------------------------------------------------
 * এই ফাইলটি public/bulk ফোল্ডারের সব টুল (TMDb Dump, Import, File
 * Manager) এর জন্য ডেটাবেস ও প্যানেল সেটিংস ধারণ করে।
 *
 * নিরাপত্তা নোট (Security note):
 *   বাল্ক প্যানেলের লগইন ইউজারনেম/পাসওয়ার্ড Laravel প্রজেক্টের মূল
 *   .env ফাইল থেকে পড়া হয় (BULK_ADMIN_USER / BULK_ADMIN_PASS)।
 *   প্রোডাকশনে যাওয়ার আগে .env ফাইলে এই দুটি ভ্যালু অবশ্যই শক্তিশালী
 *   ইউনিক ভ্যালু দিয়ে পরিবর্তন করুন। ডিফল্ট ভ্যালু ব্যবহার করলে
 *   প্যানেলে সতর্কবার্তা দেখানো হবে।
 */

// ------------------------------------------------------------------
// Database connection settings — আপনার ডেটাবেস তথ্য দিয়ে পরিবর্তন করুন
// ------------------------------------------------------------------
$host     = 'localhost';
$dbname   = 'your_database';
$username = 'your_database_user';
$password = 'your_database_password';

// TMDb API key — আপনার ব্যক্তিগত কী (https://www.themoviedb.org/settings/api) ব্যবহার করুন
$api_key = '1bfdbff05c2698dc917dd28c08d41096';

// ------------------------------------------------------------------
// Bulk panel credentials — Laravel মূল .env থেকে লোড হয়
// ------------------------------------------------------------------
$bulk_admin_user = 'admin';
$bulk_admin_pass = 'admin123';
$bulk_using_default_credentials = true; // ডিফল্ট ক্রেডেনশিয়াল চিহ্নিত করার জন্য

$env_path = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
if (is_readable($env_path)) {
    $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($line, 0, $pos));
        $val = trim(substr($line, $pos + 1));
        $val = trim($val, "\"'");
        if ($key === 'BULK_ADMIN_USER' && $val !== '') {
            $bulk_admin_user = $val;
            $bulk_using_default_credentials = false;
        } elseif ($key === 'BULK_ADMIN_PASS' && $val !== '') {
            $bulk_admin_pass = $val;
            $bulk_using_default_credentials = false;
        }
    }
}

// ------------------------------------------------------------------
// Database connection — শুধু যে স্ক্রিপ্ট দরকার (import tools) সেগুলোই
// bulk_db_connect() কল করবে। লগইন/ফাইল ম্যানেজার DB ছাড়াই চলে।
// ------------------------------------------------------------------
function bulk_db_connect()
{
    global $host, $dbname, $username, $password;

    static $conn = null;
    if ($conn instanceof PDO) {
        return $conn;
    }

    try {
        $conn = new PDO(
            "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
            $username,
            $password
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        // বিস্তারিত এরর শুধু লগে যাবে — ব্রাউজারে জেনেরিক বার্তা (info-disclosure fix)
        error_log('[bulk] Database connection failed: ' . $e->getMessage());
        die('Database connection failed. অনুগ্রহ করে config.php ফাইলের ডেটাবেস সেটিংস যাচাই করুন।');
    }
}
