<?php
/**
 * Combined entry point for:
 * 1. Custom App -> /dywe/...
 * 2. Craft CMS  -> Root (/) and /dyweba/...
 */

// Get the clean request path from REQUEST_URI
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// If your app lives in a subdirectory (e.g., /test/web/), strip it out:
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
if ($scriptDir !== '/' && $scriptDir !== '\\') {
        if (strpos($requestUri, $scriptDir) === 0) {
                $requestUri = substr($requestUri, strlen($scriptDir));
        }
}

$route = trim($requestUri, '/');
$segments = explode('/', $route);
$prefix = $segments[0] ?? '';

// ==========================================
// 1. CUSTOM APP LOGIC (Intercepts ONLY /dywe)
// ==========================================
if ($prefix === 'dyweba') {
        // Remove 'dywe' from segments so internal routing works
        array_shift($segments);
        $action = $segments[0] ?? '';

        // Load libraries for your custom app
        require dirname(__DIR__) . '/vendor/autoload.php';
        require dirname(__DIR__) . '/model/post_data.php';

        // Database query for movies
        $stmt = $conn->prepare("SELECT * FROM movie");
        $stmt->execute();
        $movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Standalone Twig setup for your custom app
        $loader = new \Twig\Loader\FilesystemLoader(dirname(__DIR__) . '/templates');
        $twig = new \Twig\Environment($loader);

        switch ($action) {
                case 'social':
                        $stmt = $conn->prepare($sql ?? '');
                        $stmt->execute($params ?? []);
                        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        echo $twig->render('social_feed.html.twig', [
                                'title' => 'Social Media',
                                'posts' => $posts ?? []
                        ]);
                        break;

                case 'movies':

                        $subAction = $segments[1] ?? null;


                        // Check if a numeric movie ID was passed in the URL (e.g., /movies/5)

                        if (is_numeric($subAction)) {

                                $movieID = (int) $subAction;

                                $stmt = $conn->prepare("SELECT * FROM movie WHERE id = :id");

                                $stmt->execute(['id' => $movieID]);

                                $movie = $stmt->fetch(PDO::FETCH_ASSOC);


                                // Make sure the movie actually exists before rendering

                                if ($movie) {

                                        $title = $movie['title'];


                                        // Fixed typo: using $stmtTag consistently & using SELECT 1 for efficiency

                                        $stmtTag = $conn->prepare("SELECT 1 FROM tag WHERE name = ? LIMIT 1");

                                        $stmtTag->execute([$title]);

                                        $exists = $stmtTag->fetchColumn();


                                        if ($exists) {

                                                $sql = "SELECT p.*, u.username, u.user_realname, u.user_image,

                                                GROUP_CONCAT(t.name) AS tags

                                                FROM post p

                                                JOIN user u ON p.fk_user = u.id

                                                LEFT JOIN post_tag pt ON p.id = pt.fk_post

                                                LEFT JOIN tag t ON pt.fk_tag = t.id

                                                WHERE p.id IN (

                                                        SELECT pt2.fk_post

                                                        FROM post_tag pt2

                                                        JOIN tag t2 ON pt2.fk_tag = t2.id

                                                        WHERE t2.name = ?

                                                        )

                                                        GROUP BY p.id";

                                                $stmt = $conn->prepare($sql);

                                                $stmt->execute([$title]);

                                                $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);


                                                echo $twig->render('movie_focus.html.twig', [

                                                        'movie' => $movie,

                                                        'tag' => $title,

                                                        'posts' => $posts

                                                ]);

                                        } else {

                                                echo $twig->render('movie_focus.html.twig', [

                                                        'movie' => $movie

                                                ]);

                                        }

                                } else {

                                        echo "Movie not found.";

                                }

                        } else {

                                // No ID provided (e.g., /movies), show the full list

                                echo $twig->render('list.html.twig', [

                                        'movies' => $movies,

                                        'title' => 'Movies',

                                ]);

                        }

                        break;


                case 'home':
                case '':
                default:
                        echo $twig->render('home.html.twig', [
                                'movies' => $movies,
                                'title' => 'Home Page'
                        ]);
                        break;
        }
        exit;
}


require dirname(__DIR__) . '/bootstrap.php';

/** @var craft\web\Application $app */
$app = require CRAFT_VENDOR_PATH . '/craftcms/cms/bootstrap/web.php';
$app->run();
