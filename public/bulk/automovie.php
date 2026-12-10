<?php
/**
 * MidnightPlay - Movie Import (movies.json)
 * ------------------------------------------------------------------
 * generated_files/movies.json এর TMDb ID ব্যবহার করে মুভি, জনরা ও
 * কাস্ট ডেটাবেসে ইমপোর্ট করে। প্রতি ১০০ সফল ইমপোর্টে JSON ফাইল আপডেট
 * হয়, তাই মাঝপথে বন্ধ হলে বাকি ID থেকে যায়।
 *
 * পরিবর্তন (আগের অবফাস্কেটেড সংস্করণের তুলনায়):
 *   - সম্পূর্ণ পাঠযোগ্য কোড (eval/base64 নেই)
 *   - তৃতীয় পক্ষের লাইসেন্স ফোন-হোম (লাইসেন্স কী + ডোমেইন বাইরে
 *     পাঠানো) সম্পূর্ণ বাদ দেওয়া হয়েছে — বিস্তারিত AUDIT_REPORT.md দেখুন।
 */

require_once __DIR__ . '/_common.php';
bulk_require_login();
require_once __DIR__ . '/config.php';
$conn = bulk_db_connect();

$json_file_path = __DIR__ . '/generated_files/movies.json';
if (!file_exists(dirname($json_file_path))) {
    mkdir(dirname($json_file_path), 0755, true);
}

$tmdb_ids = json_decode(file_get_contents($json_file_path), true);
if (!$tmdb_ids) {
    die('Failed to read movies.json or JSON is invalid');
}

/** শিরোনাম থেকে ইউনিক স্লাগ তৈরি করুন */
function createSlug($title, $conn)
{
    $slug = strtolower($title);
    $slug = str_replace(' ', '-', $slug);
    $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    $stmt = $conn->prepare('SELECT COUNT(*) FROM posts WHERE slug = :slug');
    $stmt->execute(array('slug' => $slug));
    $count = $stmt->fetchColumn();
    if ($count > 0) {
        $i = 1;
        while ($count > 0) {
            $new_slug = $slug . '-' . $i;
            $stmt->execute(array('slug' => $new_slug));
            $count = $stmt->fetchColumn();
            $i++;
        }
        $slug = $new_slug;
    }
    return $slug;
}

$batch_size = 100;
$imported_count = 0;

foreach ($tmdb_ids as $tmdb_id) {
    // আগে থেকে থাকলে স্কিপ করুন
    $stmt = $conn->prepare('SELECT id FROM posts WHERE tmdb_id = :tmdb_id');
    $stmt->execute(array('tmdb_id' => $tmdb_id));
    $post_id = $stmt->fetchColumn();
    if ($post_id) {
        echo "Movie with TMDB ID {$tmdb_id} already exists, skipping import...\n";
        continue;
    }

    // TMDb থেকে মুভি ডেটা আনুন
    $url = "https://api.themoviedb.org/3/movie/{$tmdb_id}?api_key={$api_key}";
    $response = file_get_contents($url);
    if (!$response) {
        echo "Failed to fetch data for TMDB ID {$tmdb_id}.\n";
        continue;
    }
    $movie_data = json_decode($response, true);

    if ($movie_data && isset($movie_data['id'])) {
        // ট্রেইলার খুঁজুন (YouTube Trailer প্রথমটি)
        $trailer_url = "https://api.themoviedb.org/3/movie/{$tmdb_id}/videos?api_key={$api_key}";
        $trailer_response = file_get_contents($trailer_url);
        $trailer_data = json_decode($trailer_response, true);
        $trailer = '';
        if (isset($trailer_data['results']) && count($trailer_data['results']) > 0) {
            foreach ($trailer_data['results'] as $video) {
                if ($video['type'] === 'Trailer' && $video['site'] === 'YouTube') {
                    $trailer = 'https://www.youtube.com/embed/' . $video['key'];
                    break;
                }
            }
        }

        $title       = $movie_data['title'] ?? '';
        $slug        = createSlug($title, $conn);
        $title_sub   = $movie_data['original_title'] ?? '';
        $overview    = $movie_data['overview'] ?? '';
        $release_date = $movie_data['release_date'] ?? null;
        $vote_average = $movie_data['vote_average'] ?? '';
        $runtime     = isset($movie_data['runtime']) ? $movie_data['runtime'] . ' min' : '';
        $imdb_id     = $movie_data['imdb_id'] ?? '';
        $tmdb_id     = $movie_data['id'];
        $tmdb_image  = isset($movie_data['poster_path']) ? $movie_data['poster_path'] : null;
        $created_at  = $updated_at = date('Y-m-d H:i:s');

        // মুভি রেকর্ড ইনসার্ট করুন
        $stmt = $conn->prepare(
            'INSERT INTO posts (
                type, title, slug, title_sub, tagline, overview, image, cover, slide, story, tmdb_image,
                collection, platform_id, release_date, runtime, vote_average, country_id,
                trailer, quality, arguments, meta_title, meta_description, imdb_id, tmdb_id,
                view, featured, slider, member, comment, status, created_at, updated_at
            ) VALUES (
                \'movie\', :title, :slug, :title_sub, \'\', :overview, \'\', \'\', \'\', \'\', :tmdb_image,
                \'\', NULL, :release_date, :runtime,
                :vote_average, NULL, :trailer, \'\', NULL, NULL, \'\', :imdb_id, :tmdb_id,
                0, \'disable\', \'disable\', \'disable\', \'disable\', \'publish\', :created_at, :updated_at
            )'
        );
        $stmt->execute(array(
            'title'        => $title,
            'slug'         => $slug,
            'title_sub'    => $title_sub,
            'overview'     => $overview,
            'tmdb_image'   => $tmdb_image,
            'release_date' => $release_date,
            'runtime'      => $runtime,
            'vote_average' => $vote_average,
            'trailer'      => $trailer,
            'imdb_id'      => $imdb_id,
            'tmdb_id'      => $tmdb_id,
            'created_at'   => $created_at,
            'updated_at'   => $updated_at,
        ));
        $post_id = $conn->lastInsertId();

        // জনরা লিঙ্ক করুন
        if (isset($movie_data['genres']) && is_array($movie_data['genres'])) {
            foreach ($movie_data['genres'] as $genre) {
                $genre_name = $genre['name'];
                $stmt = $conn->prepare('SELECT id FROM genres WHERE title = :title');
                $stmt->execute(array('title' => $genre_name));
                $genre_id = $stmt->fetchColumn();
                if ($genre_id) {
                    $stmt = $conn->prepare('INSERT INTO post_genres (post_id, genre_id) VALUES (:post_id, :genre_id)');
                    $stmt->execute(array('post_id' => $post_id, 'genre_id' => $genre_id));
                    echo "Genre '{$genre_name}' (ID: {$genre_id}) added to the movie with TMDB ID {$tmdb_id}.\n";
                } else {
                    echo "Genre '{$genre_name}' not found in the genres table.\n";
                }
            }
        }
        echo "Movie with TMDB ID {$tmdb_id} and its genres have been imported.\n";

        // কাস্ট ইমপোর্ট করুন
        $cast_url = "https://api.themoviedb.org/3/movie/{$tmdb_id}/credits?api_key={$api_key}";
        $cast_response = file_get_contents($cast_url);
        $cast_data = json_decode($cast_response, true);
        if (isset($cast_data['cast']) && is_array($cast_data['cast'])) {
            foreach ($cast_data['cast'] as $cast) {
                $cast_id = $cast['id'];
                $cast_name = $cast['name'];
                $cast_details_url = "https://api.themoviedb.org/3/person/{$cast_id}?api_key={$api_key}";
                $cast_details_response = file_get_contents($cast_details_url);
                $cast_details_data = json_decode($cast_details_response, true);
                if ($cast_details_data) {
                    $slug = createSlug($cast_name, $conn);
                    $gender   = $cast_details_data['gender'] ?? null;
                    $birthday = $cast_details_data['birthday'] ?? null;
                    $bio      = $cast_details_data['biography'] ?? null;
                    $tmdb_image = $cast_details_data['profile_path'] ?? null;

                    $stmt = $conn->prepare('SELECT id FROM peoples WHERE tmdb_id = :tmdb_id');
                    $stmt->execute(array('tmdb_id' => $cast_id));
                    $people_id = $stmt->fetchColumn();
                    if (!$people_id) {
                        $stmt = $conn->prepare(
                            'INSERT INTO peoples (name, slug, gender, birthday, bio, imdb_id, tmdb_id, tmdb_image, created_at, updated_at)
                             VALUES (:name, :slug, :gender, :birthday, :bio, :imdb_id, :tmdb_id, :tmdb_image, :created_at, :updated_at)'
                        );
                        $stmt->execute(array(
                            'name'       => $cast_name,
                            'slug'       => $slug,
                            'gender'     => $gender,
                            'birthday'   => $birthday,
                            'bio'        => $bio,
                            'imdb_id'    => $cast_details_data['imdb_id'] ?? '',
                            'tmdb_id'    => $cast_id,
                            'tmdb_image' => $tmdb_image,
                            'created_at' => $created_at,
                            'updated_at' => $updated_at,
                        ));
                        $people_id = $conn->lastInsertId();
                    }
                    $stmt = $conn->prepare('INSERT INTO post_peoples (post_id, people_id) VALUES (:post_id, :people_id)');
                    $stmt->execute(array('post_id' => $post_id, 'people_id' => $people_id));
                }
            }
        }
        echo "Movie with TMDB ID {$tmdb_id}, genres, and cast members have been imported.\n";

        $imported_count++;
        if ($imported_count % $batch_size == 0) {
            echo "Updating movies.json and continuing...\n";
            file_put_contents($json_file_path, json_encode(array_slice($tmdb_ids, $imported_count), JSON_PRETTY_PRINT));
        }
    } else {
        echo "Failed to fetch valid data for TMDB ID {$tmdb_id}.\n";
    }
}

file_put_contents($json_file_path, json_encode(array_slice($tmdb_ids, $imported_count), JSON_PRETTY_PRINT));
echo "Import completed. movies.json has been updated.\n";
