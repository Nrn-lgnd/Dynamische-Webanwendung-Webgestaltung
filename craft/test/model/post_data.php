<?php

// $posts = [
//     [
//         'username' => 'HannibalL',
//         'user_realname' => 'Hannibal Lecter',
//         'user_image' => '0_hanniball.jpeg',
//         'post_text' => 'Hallo Clarice... Haben die Lämmer aufgehört zu schreien? 🍷',
//         'post_video_file' => '0_hanniball.mp4',
//         'post_tags' => ['schweigenderlaemmer', 'hannibal', 'thriller']
//     ],
//     [
//         'username' => 'CaptainKork',
//         'user_realname' => 'Captain Kork',
//         'user_image' => '0_captainkork.jpeg',
//         'post_text' => 'Unser Raumschiff hat eine Delle! 🚀✨',
//         'post_video_file' => '0_captainkork.mp4',
//         'post_tags' => ['traumschiff', 'surprise', 'comedy']
//     ],
//     [
//         'username' => 'Neo_Official',
//         'user_realname' => 'Neo',
//         'user_image' => '0_neo_official.jpeg',
//         'post_text' => 'Wenn in der Matrix plötzlich alles schiefgeht... 🕶️💊',
//         'post_video_file' => '0_neo_official.mp4',
//         'post_tags' => ['matrix', 'fail', 'humor']
//     ],
//     [
//         'username' => 'Michi1',
//         'user_realname' => 'Michael',
//         'user_image' => '0_michi1.jpeg',
//         'post_text' => 'Möge die Macht mit euch sein! ⚔️🌌',
//         'post_video_file' => '0_michi1.mp4',
//         'post_tags' => ['starwars', 'jedi', 'maytheforce']
//     ],
//     [
//         'username' => 'TheJoker',
//         'user_realname' => 'The Joker',
//         'user_image' => '0_thejoker.jpeg',
//         'post_text' => 'Why so serious? Gotham gehört heute Nacht uns! 🃏🦇',
//         'post_video_file' => '0_thejoker.mp4',
//         'post_tags' => ['darkknight', 'joker', 'batman']
//     ]
// ];

/********** CONNECT TO DATABASE ***********/
$servername = "10.80.0.11:3306";
$database = "tiktok";
$username = "root";
$password = "cr4ftd4t4b4s3";
$charset = "utf8mb4";

try {
    $dsn = "mysql:host=$servername;dbname=$database;charset=$charset";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    return;
}

$filterUser = $_GET['user'] ?? null;
$filterTag = $_GET['tag'] ?? null;

// SQL updated with correct foreign key & column names
$sql = "SELECT p.*, u.username, u.user_realname, u.user_image,
GROUP_CONCAT(t.name) AS tags
FROM post p
JOIN user u ON p.fk_user = u.id
LEFT JOIN post_tag pt ON p.id = pt.fk_post
LEFT JOIN tag t ON pt.fk_tag = t.id";

$params = [];

if ($filterUser) {
    $sql .= " WHERE u.username = ?";
    $params[] = $filterUser;
} elseif ($filterTag) {
    $sql .= " WHERE t.name = ?";
    $params[] = $filterTag;
}

$sql .= " GROUP BY p.id ORDER BY p.id DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
