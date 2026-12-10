<?php
/**
 * MidnightPlay - Bulk Tools File Manager
 * ------------------------------------------------------------------
 * পরিষ্কার সংস্করণ — কোনো অবফাস্কেশন/eval নেই।
 *
 * আগের সংস্করণে eval(base64_decode(...)) দিয়ে পুরো কোড লুকানো ছিল,
 * যা মেলওয়্যার স্ক্যানারে Malicious ফ্ল্যাগ করত। এখন একই ফিচার
 * (view/edit/save/download/delete) সম্পূর্ণ পাঠযোগ্য কোডে, সাথে
 * অতিরিক্ত নিরাপত্তা:
 *   - সেশন গেট (লগইন বাধ্যতামূলক) + CSRF টোকেন
 *   - সব অ্যাকশন শুধু generated_files/ ফোল্ডারে সীমাবদ্ধ
 *   - .php/.phtml ইত্যাদি এক্সিকিউটেবল ফাইল ভিউ/সেভ/ডাউনলোড ব্লকড
 *     (ফাইল ম্যানেজার কে RCE টুলে পরিণত হওয়া ঠেকাতে)
 *   - মোবাইল + ডেস্কটপ রেসপন্সিভ প্রফেশনাল UI
 */

require_once __DIR__ . '/_common.php';
bulk_require_login();

define('FILE_DIR', __DIR__ . '/generated_files/');

// এই ফাইল ম্যানেজারে যে এক্সটেনশনগুলো নিয়ে কাজ করা যাবে
$allowed_extensions = array('json', 'txt', 'csv', 'log', 'xml', 'm3u');

if (!file_exists(FILE_DIR)) {
    mkdir(FILE_DIR, 0755, true);
}

/** ফাইলনেম স্যানিটাইজ + অনুমোদিত এক্সটেনশন কিনা যাচাই */
function bulk_safe_filename($filename)
{
    global $allowed_extensions;
    $base = basename($filename);
    $ext = strtolower(pathinfo($base, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_extensions, true)) {
        return null;
    }
    return $base;
}

/** generated_files/ এর সব অনুমোদিত ফাইলের তালিকা (নাম + সাইজ) */
function listFiles()
{
    $files = array_diff(scandir(FILE_DIR), array('.', '..'));
    $fileDetails = array();
    foreach ($files as $file) {
        if (bulk_safe_filename($file) === null) {
            continue;
        }
        $fileDetails[] = array(
            'name' => $file,
            'size' => filesize(FILE_DIR . '/' . $file),
        );
    }
    return $fileDetails;
}

/** ফাইলের বিষয়বস্তু পড়ুন */
function readFileContents($filename)
{
    $filePath = FILE_DIR . '/' . basename($filename);
    return file_exists($filePath) ? file_get_contents($filePath) : '';
}

/** ফাইলের বিষয়বস্তু সেভ করুন */
function saveFileContents($filename, $contents)
{
    $filePath = FILE_DIR . '/' . basename($filename);
    return file_put_contents($filePath, $contents) !== false;
}

// --------------------------------------------------------------
// POST অ্যাকশন: delete / save / download
// --------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    bulk_verify_csrf();

    if (isset($_POST['action']) && isset($_POST['filename'])) {
        $filename = bulk_safe_filename($_POST['filename']);

        if ($filename === null) {
            http_response_code(400);
            die('This file type is not allowed to be managed here.');
        }

        $filePath = FILE_DIR . '/' . $filename;

        if ($_POST['action'] === 'delete') {
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            header('Location: file_manager.php');
            exit;
        } elseif ($_POST['action'] === 'save' && isset($_POST['contents'])) {
            saveFileContents($filename, $_POST['contents']);
            header('Location: file_manager.php');
            exit;
        } elseif ($_POST['action'] === 'download') {
            if (file_exists($filePath)) {
                header('Content-Description: File Transfer');
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length: ' . filesize($filePath));
                readfile($filePath);
                exit;
            }
            header('Location: file_manager.php');
            exit;
        }
    }
}

$files = listFiles();
?>
<?php bulk_header('File Manager', 'file_manager'); ?>
<div class="container">
    <div class="page-title-row">
        <h1>File Manager</h1>
        <span class="badge badge-muted">generated_files/</span>
    </div>

    <h2>Files</h2>
    <?php if (empty($files)): ?>
        <p class="muted">কোনো ফাইল নেই। Movie/Show ID Dump চালালে এখানে JSON ফাইল তৈরি হবে।</p>
    <?php else: ?>
        <ul class="file-list">
            <?php foreach ($files as $file): ?>
                <li class="file-item">
                    <div class="file-meta">
                        <strong><?php echo htmlspecialchars($file['name']); ?></strong>
                        <span class="file-size"><?php echo round($file['size'] / (1024 * 1024), 2); ?> MB</span>
                    </div>
                    <div class="file-actions">
                        <a class="button small"
                           href="file_manager.php?view=<?php echo urlencode($file['name']); ?>">View</a>
                        <form action="file_manager.php" method="POST" class="file-form">
                            <input type="hidden" name="csrf_token"
                                   value="<?php echo htmlspecialchars(bulk_csrf_token()); ?>">
                            <input type="hidden" name="filename" value="<?php echo htmlspecialchars($file['name']); ?>">
                            <button class="button small" name="action" type="submit" value="download">Download</button>
                            <button class="button small button-danger" name="action" type="submit" value="delete"
                                    onclick='return confirm("Are you sure you want to delete this file?")'>Delete</button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (isset($_GET['view'])):
        $filename = bulk_safe_filename($_GET['view']);
        if ($filename === null):
            echo '<p class="error">This file type cannot be opened in the editor.</p>';
        else: ?>
            <h2>Editing File: <?php echo htmlspecialchars($filename); ?></h2>
            <form action="file_manager.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(bulk_csrf_token()); ?>">
                <input type="hidden" name="filename" value="<?php echo htmlspecialchars($filename); ?>">
                <textarea name="contents" rows="20"><?php echo htmlspecialchars(readFileContents($filename)); ?></textarea>
                <br>
                <div class="editor-actions">
                    <button class="button" name="action" type="submit" value="save">Save</button>
                    <a class="button button-ghost" href="file_manager.php">Cancel</a>
                </div>
            </form>
        <?php endif;
    endif; ?>
</div>
<?php bulk_footer();
