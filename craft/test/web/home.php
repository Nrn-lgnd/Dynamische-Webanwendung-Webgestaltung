<?php

// load libraries
require '../vendor/autoload.php';
require '../model/post_data.php';

// twig stuff
use Twig\Environment;
use Twig\Loader\FilesystemLoader;
$loader = new FilesystemLoader('../templates');
$twig = new Environment($loader);

$route = $_GET['route'] ?? '';
$segments = explode('/', trim($route, '/'));

switch ($segments[0] ?? ''){
        case 'social':
                echo $twig->render('social_feed.html.twig',
                                   [
                                           'title' => 'Social Media',
                                   ]
                );
                break;

        case 'home':
                echo $twig->render('home.html.twig',
                                   [
                                        'movies' => $movies,
                                   'title' => 'Test'
                                   ]
                );
                break;
        case 'movies':
                $subAction = $segments[1] ?? null;
                if (is_numeric($subAction)) {
                        $movieID = (int) $subAction;

                        $movie = $movies[$movieID];

                        echo $twig->render('movie_focus.html.twig', [
                                'movie' => $movie,
                                #'title'   => "Movie Details #{$movie}",
                        ]);
                        break;
                }

                echo $twig->render('list.html.twig',
                                   [
                                           'movies' => $movies,
                                   'title' => 'Movies',
                                   ]
                );
                break;
        default:
                echo $twig->render('home.html.twig',
                                   [
                                           'movies' => $movies,
                                   'title' => 'Test'
                                   ]
                );
                break;
}



