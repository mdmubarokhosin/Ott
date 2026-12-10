<?php
/**
 * MidnightPlay - TV Show Import (shows.json)
 * ------------------------------------------------------------------
 * generated_files/shows.json এর TMDb ID ব্যবহার করে টিভি শো, সিজন,
 * এপিসোড, জনরা ও কাস্ট ডেটাবেসে ইমপোর্ট করে। প্রতি ব্যাচ (৫০টি) শেষে
 * shows.json আপডেট হয়, তাই মাঝপথে বন্ধ হলে বাকি ID থেকে যায়।
 *
 * পরিবর্তন (আগের অবফাস্কেটেড সংস্করণের তুলনায়):
 *   - সম্পূর্ণ পাঠযোগ্য কোড (eval/base64 নেই)
 *   - তৃতীয় পক্ষের লাইসেন্স ফোন-হোম সম্পূর্ণ বাদ (নিরাপত্তা ফিক্স)
 *   - বাগ ফিক্স: কাস্ট আনতে ভুল করে /movie/{id}/credits এন্ডপয়েন্ট
 *     ব্যবহার হচ্ছিল → এখন সঠিক /tv/{id}/credits ব্যবহার হয়
 *   - বাগ ফিক্স: $imported_count ভ্যারিয়েবল ইনিশিয়ালাইজ করা হয়নি
 */

require_once __DIR__ . '/_common.php';
bulk_require_login();
require_once __DIR__ . '/config.php';
$conn = bulk_db_connect();

$json_file_path = __DIR__ . '/generated_files/shows.json';

$tmdb_ids = json_decode(file_get_contents($json_file_path), true);
if (!$tmdb_ids) {
    die('Failed to read shows.json or JSON is invalid');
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

$batch_size = 50;
$total_shows = count($tmdb_ids);
$batches = ceil($total_shows / $batch_size);
$imported_count = 0;

for ($batch = 0; $batch < $batches; $batch++) {
    $start_index = $batch * $batch_size;
    $batch_tmdb_ids = array_slice($tmdb_ids, $start_index, $batch_size);
    echo 'Processing batch ' . ($batch + 1) . " of {$batches}...\n";

    foreach ($batch_tmdb_ids as $tmdb_id) {
        // আগে থেকে থাকলে স্কিপ করুন
        $stmt = $conn->prepare('SELECT id FROM posts WHERE tmdb_id = :tmdb_id');
        $stmt->execute(array('tmdb_id' => $tmdb_id));
        $post_id = $stmt->fetchColumn();
        if ($post_id) {
            echo "TV Show with TMDB ID {$tmdb_id} already exists, skipping import...\n";
            continue;
        }

        // TMDb থেকে শো ডেটা আনুন
        $url = "https://api.themoviedb.org/3/tv/{$tmdb_id}?api_key={$api_key}";
        $response = file_get_contents($url);
        if (!$response) {
            echo "Failed to fetch data for TMDB ID {$tmdb_id}.\n";
            continue;
        }
        $tv_show_data = json_decode($response, true);

        if ($tv_show_data && isset($tv_show_data['id'])) {
            // ট্রেইলার খুঁজুন
            $trailer_url = "https://api.themoviedb.org/3/tv/{$tmdb_id}/videos?api_key={$api_key}";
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

            $title       = $tv_show_data['name'] ?? '';
            $slug        = createSlug($title, $conn);
            $title_sub   = $tv_show_data['original_name'] ?? '';
            $overview    = $tv_show_data['overview'] ?? '';
            $first_air_date = $tv_show_data['first_air_date'] ?? null;
            $vote_average = $tv_show_data['vote_average'] ?? '';
            $runtime     = !empty($tv_show_data['episode_run_time']) && is_array($tv_show_data['episode_run_time']) && count($tv_show_data['episode_run_time']) > 0
                ? $tv_show_data['episode_run_time'][0] . ' min' : 'N/A';
            $tmdb_id     = $tv_show_data['id'];
            $tmdb_image  = isset($tv_show_data['poster_path']) ? $tv_show_data['poster_path'] : null;
            $created_at  = $updated_at = date('Y-m-d H:i:s');

            // IMDb ID — external_ids এন্ডপয়েন্ট থেকে
            $external_ids_url = "https://api.themoviedb.org/3/tv/{$tmdb_id}/external_ids?api_key={$api_key}";
            $external_ids_response = file_get_contents($external_ids_url);
            $external_ids_data = json_decode($external_ids_response, true);
            $imdb_id = $external_ids_data['imdb_id'] ?? '';

            // দেশ লিঙ্ক করুন
            $country_code = !empty($tv_show_data['origin_country']) ? $tv_show_data['origin_country'][0] : null;
            $stmt = $conn->prepare('SELECT id FROM countries WHERE code = :code');
            $stmt->execute(array('code' => $country_code));
            $country_id = $stmt->fetchColumn();

            // শো রেকর্ড ইনসার্ট করুন
            $stmt = $conn->prepare(
                'INSERT INTO posts (
                    type, title, slug, title_sub, tagline, overview, image, cover, slide, story, tmdb_image,
                    collection, platform_id, release_date, runtime, vote_average, country_id,
                    trailer, quality, arguments, meta_title, meta_description, imdb_id, tmdb_id,
                    view, featured, slider, member, comment, status, created_at, updated_at
                ) VALUES (
                    \'tv\', :title, :slug, :title_sub, \'\', :overview, \'\', \'\', \'\', \'\', :tmdb_image,
                    \'\', NULL, :first_air_date, :runtime,
                    :vote_average, :country_id, :trailer, \'\', NULL, NULL, \'\', :imdb_id, :tmdb_id,
                    0, \'disable\', \'disable\', \'disable\', \'disable\', \'publish\', :created_at, :updated_at
                )'
            );
            $stmt->execute(array(
                'title'           => $title,
                'slug'            => $slug,
                'title_sub'       => $title_sub,
                'overview'        => $overview,
                'tmdb_image'      => $tmdb_image,
                'first_air_date'  => $first_air_date,
                'runtime'         => $runtime,
                'vote_average'    => $vote_average,
                'country_id'      => $country_id,
                'trailer'         => $trailer,
                'imdb_id'         => $imdb_id,
                'tmdb_id'         => $tmdb_id,
                'created_at'      => $created_at,
                'updated_at'      => $updated_at,
            ));
            $post_id = $conn->lastInsertId();

            // জনরা লিঙ্ক করুন
            if (isset($tv_show_data['genres']) && is_array($tv_show_data['genres'])) {
                foreach ($tv_show_data['genres'] as $genre) {
                    $genre_name = $genre['name'];
                    $stmt = $conn->prepare('SELECT id FROM genres WHERE title = :title');
                    $stmt->execute(array('title' => $genre_name));
                    $genre_id = $stmt->fetchColumn();
                    if ($genre_id) {
                        $stmt = $conn->prepare('INSERT INTO post_genres (post_id, genre_id) VALUES (:post_id, :genre_id)');
                        $stmt->execute(array('post_id' => $post_id, 'genre_id' => $genre_id));
                        echo "Genre '{$genre_name}' (ID: {$genre_id}) added to the TV show with TMDB ID {$tmdb_id}.\n";
                    } else {
                        echo "Genre '{$genre_name}' not found in the genres table.\n";
                    }
                }
            }

            // কাস্ট ইমপোর্ট করুন (বাগ ফিক্স: /tv/{id}/credits)
            $cast_url = "https://api.themoviedb.org/3/tv/{$tmdb_id}/credits?api_key={$api_key}";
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
            echo "TV Show with TMDB ID {$tmdb_id}, genres, and cast members have been imported.\n";
            $imported_count++;

            // সিজন ও এপিসোড ইমপোর্ট করুন
            if (isset($tv_show_data['seasons']) && is_array($tv_show_data['seasons'])) {
                foreach ($tv_show_data['seasons'] as $season) {
                    $season_number  = $season['season_number'];
                    $season_name    = $season['name'];
                    $season_tmdb_id = $season['id'];

                    $stmt = $conn->prepare(
                        'INSERT INTO post_seasons (post_id, season_number, name, tmdb_id)
                         VALUES (:post_id, :season_number, :name, :tmdb_id)'
                    );
                    $stmt->execute(array(
                        'post_id'       => $post_id,
                        'season_number' => $season_number,
                        'name'          => $season_name,
                        'tmdb_id'       => $season_tmdb_id,
                    ));
                    $season_id = $conn->lastInsertId();

                    $episodes_url = "https://api.themoviedb.org/3/tv/{$tmdb_id}/season/{$season_number}?api_key={$api_key}";
                    $episodes_response = file_get_contents($episodes_url);
                    $episodes_data = json_decode($episodes_response, true);
                    if ($episodes_data && isset($episodes_data['episodes'])) {
                        foreach ($episodes_data['episodes'] as $episode) {
                            $episode_name     = $episode['name'];
                            $episode_number   = $episode['episode_number'];
                            $episode_overview = $episode['overview'];
                            $episode_runtime  = $episode['runtime'] ?? null;
                            $episode_tmdb_id  = $episode['id'];
                            $episode_image    = isset($episode['still_path']) ? $episode['still_path'] : '';
                            $tmdb_image       = isset($episode['still_path']) ? $episode['still_path'] : '';
                            $created_at = $updated_at = date('Y-m-d H:i:s');

                            $stmt = $conn->prepare(
                                'INSERT INTO post_episodes (post_id, post_season_id, season_number, name, episode_number,
                                    overview, image, runtime, quality, meta_title, meta_description, tmdb_id, tmdb_image, status, created_at, updated_at)
                                 VALUES (:post_id, :season_id, :season_number, :episode_name, :episode_number, :episode_overview,
                                    :episode_image, :episode_runtime, \'\', NULL, \'\', :episode_tmdb_id, :tmdb_image, \'publish\', :created_at, :updated_at)'
                            );
                            $stmt->execute(array(
                                'post_id'           => $post_id,
                                'season_id'         => $season_id,
                                'season_number'     => $season_number,
                                'episode_name'      => $episode_name,
                                'episode_number'    => $episode_number,
                                'episode_overview'  => $episode_overview,
                                'episode_image'     => $episode_image,
                                'episode_runtime'   => $episode_runtime,
                                'episode_tmdb_id'   => $episode_tmdb_id,
                                'tmdb_image'        => $tmdb_image,
                                'created_at'        => $created_at,
                                'updated_at'        => $updated_at,
                            ));
                        }
                    }
                    echo "Season '{$season_name}' (TMDB ID: {$season_tmdb_id}) and its episodes added to the TV show with TMDB ID {$tmdb_id}.\n";
                }
            }
            echo "TV Show with TMDB ID {$tmdb_id}, its genres, seasons, and episodes have been imported.\n";
        } else {
            echo "Failed to fetch valid data for TMDB ID {$tmdb_id}.\n";
        }
    }

    // প্রসেস করা ব্যাচ তালিকা থেকে বাদ দিয়ে shows.json আপডেট করুন
    $tmdb_ids = array_diff($tmdb_ids, $batch_tmdb_ids);
    file_put_contents($json_file_path, json_encode(array_values($tmdb_ids), JSON_PRETTY_PRINT));
    echo "Processed batch {$batch}. Updated shows.json file.\n";
}
