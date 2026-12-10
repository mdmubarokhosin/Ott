<?php
/**
 * MidnightPlay - TMDb Movie ID Dump (UI)
 * ------------------------------------------------------------------
 * মুভি ID ডাম্প ফর্ম। সাবমিট হয় movie_tmdb_dump.php তে (CSRF সহ)।
 */

require_once __DIR__ . '/_common.php';
bulk_require_login();
$csrf = bulk_csrf_token();
?>
<?php bulk_header('TMDb Movie ID Dump', 'movie'); ?>
<div class="container">
    <div class="page-title-row">
        <h1>TMDb Movie ID Dump</h1>
    </div>

    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
        <p class="success">ID dump successful! File created: <?php echo htmlspecialchars($_GET['filename']); ?></p>
    <?php endif; ?>

    <form action="movie_tmdb_dump.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf); ?>">
        <div class="form-row">
            <div class="form-group">
                <label for="start_year">Start Year</label>
                <input type="number" id="start_year" name="start_year" max="2099" min="1900" required>
            </div>
            <div class="form-group">
                <label for="start_month">Start Month</label>
                <input type="number" id="start_month" name="start_month" max="12" min="1" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="end_year">End Year</label>
                <input type="number" id="end_year" name="end_year" max="2099" min="1900" required>
            </div>
            <div class="form-group">
                <label for="end_month">End Month</label>
                <input type="number" id="end_month" name="end_month" max="12" min="1" required>
            </div>
        </div>
        <div class="form-group">
            <label>Select Industries</label>
            <div class="input-group">
                <label class="checkbox-label"><input type="checkbox" name="industries[]" value="hollywood"> Hollywood</label>
                <label class="checkbox-label"><input type="checkbox" name="industries[]" value="bollywood"> Bollywood</label>
                <label class="checkbox-label"><input type="checkbox" name="industries[]" value="south-telugu"> South Telugu</label>
                <label class="checkbox-label"><input type="checkbox" name="industries[]" value="south-tamil"> South Tamil</label>
                <label class="checkbox-label"><input type="checkbox" name="industries[]" value="south-kannada"> South Kannada</label>
                <label class="checkbox-label"><input type="checkbox" name="industries[]" value="south-malayalam"> South Malayalam</label>
            </div>
        </div>
        <input type="submit" value="Generate File" class="button">
    </form>

    <div class="quick-links">
        <a class="button" href="automovie.php">Import Movies</a>
        <a class="button button-ghost" href="file_manager.php">File Manager</a>
    </div>
</div>
<?php bulk_footer();
