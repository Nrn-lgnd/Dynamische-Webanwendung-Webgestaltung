<?php

require '../model/db.php';

$filterUser = $_GET['user'] ?? null;
$filterTag = $_GET['tag'] ?? null;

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

// $stmt = $conn->prepare($sql);
// $stmt->execute($params);
// $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
