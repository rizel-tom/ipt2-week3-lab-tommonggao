<?php

$userId = (int) ($_GET['userId'] ?? 0);

function getJson(string $url, int $timeout = 10): array {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$status, $body];
}

function decode(array $result): array {
    [$status, $body] = $result;
    if ($status !== 200) return [false, $status, null];
    $data = json_decode($body, true);
    return [$data !== null, $status, $data];
}
?>
<!DOCTYPE html>
<html>
<head><title>Posts</title></head>
<body>
<p><a href="users.php">&larr; Back to users</a></p>

<?php

if ($userId <= 0) {
    echo '<p>No user selected. <a href="users.php">Go back and pick a user</a>.</p>';
    exit;
}


[,$userBody] = getJson("https://jsonplaceholder.typicode.com/users/$userId");
$user = json_decode($userBody, true);
if (is_array($user) && isset($user['name'])) {
    echo '<h1>Posts by ' . htmlspecialchars($user['name']) . '</h1>';
} else {
    echo '<h1>Posts</h1>';
}


$result = decode(getJson("https://jsonplaceholder.typicode.com/posts?userId=$userId"));
[$ok, $status, $posts] = $result;

if (!$ok) {
    echo '<p style="color: red;">Sorry, could not load posts (status ' . $status . '). '
       . '<a href="posts.php?userId=' . $userId . '">Retry</a></p>';
    exit;
}

if (empty($posts)) {
    echo '<p>This user has no posts.</p>';
    exit;
}

foreach ($posts as $p) {
    echo '<h2>' . htmlspecialchars($p['title']) . '</h2>';
    echo '<p>' . nl2br(htmlspecialchars($p['body'])) . '</p><hr>';
}
?>
</body>
</html>