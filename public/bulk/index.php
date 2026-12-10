<?php
/**
 * MidnightPlay - Bulk Tools Dashboard
 * ------------------------------------------------------------------
 * সব টুলের হাব পেজ। লগইন ছাড়া টুল লিঙ্ক দেখা যাবে না।
 */

require_once __DIR__ . '/_common.php';
bulk_require_login();

require_once __DIR__ . '/config.php';
$using_defaults = !empty($bulk_using_default_credentials);

bulk_header('Dashboard', 'index');
?>
<div class="container">
    <div class="page-title-row">
        <h1>Dashboard</h1>
        <span class="badge">Signed in as <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>

    <?php if ($using_defaults): ?>
        <p class="warning">
            ডিফল্ট অ্যাডমিন ক্রেডেনশিয়াল সক্রিয় আছে। প্রোডাকশনের আগে মূল
            <strong>.env</strong> ফাইলে <strong>BULK_ADMIN_USER</strong> ও
            <strong>BULK_ADMIN_PASS</strong> পরিবর্তন করুন।
        </p>
    <?php endif; ?>

    <div class="card-grid">
        <div class="tool-card">
            <h2>Movie ID Dump</h2>
            <p>TMDb discover API থেকে নির্বাচিত সময়সীমা ও ইন্ডাস্ট্রির মুভি ID তালিকা তৈরি করে <code>generated_files/movies.json</code> ফাইলে সেভ করে।</p>
            <a class="button" href="movie.php">Open Movie Dump</a>
        </div>
        <div class="tool-card">
            <h2>Show ID Dump</h2>
            <p>TMDb discover API থেকে টিভি শো ID তালিকা তৈরি করে <code>generated_files/shows.json</code> ফাইলে সেভ করে।</p>
            <a class="button" href="show.php">Open Show Dump</a>
        </div>
        <div class="tool-card">
            <h2>Import Movies</h2>
            <p><code>movies.json</code> বা <code>moviesflicky.json</code> ফাইলের ID ব্যবহার করে মুভি, জনরা ও কাস্ট ইমপোর্ট করে।</p>
            <a class="button" href="automovie.php">Import Movies</a>
            <a class="button button-ghost" href="automovie-mass.php">Mass Import</a>
        </div>
        <div class="tool-card">
            <h2>Import Shows</h2>
            <p><code>shows.json</code> বা <code>showsflicky.json</code> ফাইলের ID ব্যবহার করে টিভি শো, সিজন, এপিসোড ও কাস্ট ইমপোর্ট করে।</p>
            <a class="button" href="autoshow.php">Import Shows</a>
            <a class="button button-ghost" href="autoshow-mass.php">Mass Import</a>
        </div>
        <div class="tool-card">
            <h2>File Manager</h2>
            <p><code>generated_files/</code> ফোল্ডারের ফাইল ভিউ, এডিট, ডাউনলোড ও ডিলিট করার সরঞ্জাম।</p>
            <a class="button" href="file_manager.php">Open File Manager</a>
        </div>
    </div>
</div>
<?php bulk_footer();
