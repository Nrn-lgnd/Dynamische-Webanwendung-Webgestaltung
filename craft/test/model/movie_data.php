<?php
$jsonFilePath = '../web/assets/movies.json';

if (file_exists($jsonFilePath)) {
    // 1. Read JSON file content
    $jsonString = file_get_contents($jsonFilePath);

    // 2. Decode into a multidimensional PHP array
    $movies = json_decode($jsonString, true);

    // 3. Loop through your movie list
    // foreach ($movies as $movie) {
    //     echo "Title: " . $movie['title'] . "\n";
    //     echo "Year: " . $movie['release_year'] . "\n";
    //     echo "Poster Image: " . $movie['image_filename'] . "\n";
    //     echo "Genres: " . implode(", ", $movie['genres']) . "\n";
    //     echo "-----------------------------------\n";
    // }
} else {
    echo "Error: File 'movies.json' not found.";
}
?>
