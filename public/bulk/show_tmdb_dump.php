<?php
/**
 * MidnightPlay - TMDb TV Show ID Dump (Processor)
 * ------------------------------------------------------------------
 * TMDb discover API থেকে নির্বাচিত সময়সীমা ও ইন্ডাস্ট্রির টিভি শো ID
 * বের করে generated_files/shows.json এ সেভ করে।
 * (ডেটাবেস লাগে না — আগের মতোই)
 */

require_once __DIR__ . '/_common.php';
bulk_require_login();

define('API_KEY', '1bfdbff05c2698dc917dd28c08d41096'); // TMDb API key — config.php এর মতোই
define('BASE_URL', 'https://api.themoviedb.org/3/discover/tv');
define('FILE_DIR', __DIR__ . '/generated_files/');

if (!file_exists(FILE_DIR)) {
    mkdir(FILE_DIR, 0755, true);
}

/** নির্দিষ্ট মাসের সব টিভি শো আনুন (সব পেজ পেজিনেশন সহ) */
function fetchAllTVShowsForMonth($year, $month, $languages)
{
    $startDate = sprintf('%04d-%02d-01', $year, $month);
    $endDate = date('Y-m-t', strtotime($startDate));
    $allTVShows = array();
    $page = 1;
    do {
        $params = array(
            'api_key'                 => API_KEY,
            'first_air_date.gte'      => $startDate,
            'first_air_date.lte'      => $endDate,
            'with_original_language'  => implode(',', $languages),
            'page'                    => $page,
        );
        $url = BASE_URL . '?' . http_build_query($params);
        $response = file_get_contents($url);
        if ($response === FALSE) {
            echo "Error fetching data for {$year}-{$month} on page {$page}\n";
            break;
        }
        $data = json_decode($response, true);
        if (isset($data['results'])) {
            $allTVShows = array_merge($allTVShows, $data['results']);
            $page++;
        } else {
            break;
        }
    } while ($page <= $data['total_pages']);
    return $allTVShows;
}

/** সময়সীমার সব মাসের টিভি শো আনুন */
function fetchAllTVShowsForDuration($startYear, $startMonth, $endYear, $endMonth, $languages)
{
    $allTVShows = array();
    for ($year = $startYear; $year <= $endYear; $year++) {
        $monthStart = ($year == $startYear) ? $startMonth : 1;
        $monthEnd   = ($year == $endYear) ? $endMonth : 12;
        for ($month = $monthStart; $month <= $monthEnd; $month++) {
            echo "Fetching TV shows for {$year}-{$month}...\n";
            $tvShows = fetchAllTVShowsForMonth($year, $month, $languages);
            $allTVShows = array_merge($allTVShows, $tvShows);
        }
    }
    return $allTVShows;
}

/** টিভি শো ID গুলো JSON ফাইলে লিখুন */
function dumpTVShowIdsToFile($tvShows, $filename)
{
    $file = fopen($filename, 'w');
    if (!$file) {
        echo "Error opening file {$filename}\n";
        return false;
    }
    $ids = array();
    foreach ($tvShows as $tvShow) {
        if (isset($tvShow['id'])) {
            $ids[] = strval($tvShow['id']);
        } else {
            echo "Error: Missing ID for a TV show\n";
        }
    }
    fwrite($file, json_encode($ids, JSON_PRETTY_PRINT));
    fclose($file);
    return true;
}

ob_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    bulk_verify_csrf();

    $startYear  = intval($_POST['start_year']);
    $startMonth = intval($_POST['start_month']);
    $endYear    = intval($_POST['end_year']);
    $endMonth   = intval($_POST['end_month']);
    $industries = isset($_POST['industries']) && is_array($_POST['industries']) ? $_POST['industries'] : array();

    if ($startYear > $endYear || ($startYear == $endYear && $startMonth > $endMonth)) {
        echo 'Invalid date range. Please ensure that the end date is after the start date.';
        exit;
    }

    $industryToLanguages = array(
        'hollywood'       => array('en'),
        'bollywood'       => array('hi'),
        'south-telugu'    => array('te'),
        'south-tamil'     => array('ta'),
        'south-kannada'   => array('kn'),
        'south-malayalam' => array('ml'),
    );

    $selectedLanguages = array();
    $selectedIndustries = array();
    foreach ($industries as $industry) {
        if (isset($industryToLanguages[$industry])) {
            $selectedLanguages = array_merge($selectedLanguages, $industryToLanguages[$industry]);
            $selectedIndustries[] = $industry;
        }
    }
    $selectedLanguages = array_unique($selectedLanguages);
    $selectedIndustriesString = implode('-', $selectedIndustries);

    $tvShows = fetchAllTVShowsForDuration($startYear, $startMonth, $endYear, $endMonth, $selectedLanguages);
    $filename = FILE_DIR . 'shows.json';
    $success = dumpTVShowIdsToFile($tvShows, $filename);

    if ($success) {
        header('Location: show.php?success=1&filename=' . urlencode('generated_files/shows.json'));
        exit;
    } else {
        echo 'Error occurred while dumping TV show IDs.';
        exit;
    }
}

header('Location: show.php');
exit;
