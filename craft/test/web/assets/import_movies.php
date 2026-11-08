<?php
$servername = "10.80.0.11:3306";
$database = "tiktok";
$username = "root";
$password = "cr4ftd4t4b4s3";
$charset = "utf8mb4";

try {
    $dsn = "mysql:host=$servername;dbname=$database;charset=$charset";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Path to your JSON file (adjust if necessary)
    $jsonPath = '/assets/movies.json';

    if (!file_exists($jsonPath)) {
        throw new Exception("JSON file not found at: $jsonPath");
    }

    $jsonData = file_get_contents($jsonPath);
    $movies = json_decode($jsonData, true);

    if (!is_array($movies)) {
        throw new Exception("Invalid JSON format or empty file.");
    }

    // Prepare the SQL INSERT statement
    $sql = "INSERT INTO movie (title, original_title, description, release_year, genres, rating, vote_count, image_filename)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    $count = 0;
    foreach ($movies as $movie) {
        // Convert the genres array into a JSON string for the MySQL JSON column
        $genresJson = json_encode($movie['genres'] ?? []);

        $stmt->execute([
            $movie['title'] ?? '',
            $movie['original_title'] ?? '',
            $movie['description'] ?? '',
            $movie['release_year'] ?? null,
            $genresJson,
            $movie['rating'] ?? 0.0,
            $movie['vote_count'] ?? 0,
            $movie['image_filename'] ?? ''
        ]);
        $count++;
    }

    echo "Successfully imported $count movies into the database!";

} catch (Exception $e) {
    echo "Import failed: " . $e->getMessage();
}
