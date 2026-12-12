<?php
$ch = curl_init('https://jsonplaceholder.typicode.com/users');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$users = [];
if ($status === 200) {
    $users = json_decode($body, true);
    if (!is_array($users)) $users = [];
}
?>
<!DOCTYPE html>
<html>
<head><title>User Directory</title></head>
<body>
<h1>User Directory</h1>

<?php if ($status !== 200): ?>
    <!-- Part 3: friendly error (404 wrong URL, 0 = no internet) -->
    <p style="color: red;">Sorry, could not load users (status <?= $status ?>).
    Please try again later. <a href="users.php">Retry</a></p>
<?php else: ?>
    <p><?= count($users) ?> users loaded.</p>
    <p><a href="newpost.php">Create a new post</a></p>

    <table border="1" cellpadding="5">
        <tr><th>Name</th><th>Email</th><th>City</th><th>Company</th></tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><a href="posts.php?userId=<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['name']) ?></a></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['address']['city']) ?></td>
            <td><?= htmlspecialchars($u['company']['name']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>