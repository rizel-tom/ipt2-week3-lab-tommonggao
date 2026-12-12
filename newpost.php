<?php

$users = [];
$ch = curl_init('https://jsonplaceholder.typicode.com/users');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
if ($status === 200) {
    $users = json_decode($body, true) ?: [];
}

$sent = false;
$response = '';
$postStatus = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $postBody = trim($_POST['body'] ?? '');
    $userId = (int) ($_POST['userId'] ?? 0);   // must be a number

    $data = ['title' => $title, 'body' => $postBody, 'userId' => $userId];

    $ch = curl_init('https://jsonplaceholder.typicode.com/posts');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    $response = curl_exec($ch);
    $postStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $sent = true;
}
?>
<!DOCTYPE html>
<html>
<head><title>New Post</title></head>
<body>
<p><a href="users.php">&larr; Back to users</a></p>
<h1>Create a New Post</h1>

<?php if ($sent): ?>
    <?php if ($postStatus === 201): ?>
        <p style="color: green;"><strong>201 Created</strong> — your post was accepted!</p>
        <pre><?php
            $decoded = json_decode($response, true);
            echo htmlspecialchars(json_encode($decoded, JSON_PRETTY_PRINT));
        ?></pre>
    <?php else: ?>
        <p style="color: red;">Sorry, the post could not be created (status <?= $postStatus ?>). Please try again.</p>
    <?php endif; ?>
<?php endif; ?>

<form method="post" action="newpost.php">
    <label>Title:<br>
        <input type="text" name="title" required>
    </label><br><br>
    <label>Body:<br>
        <textarea name="body" rows="5" cols="40" required></textarea>
    </label><br><br>
    <label>User:
        <select name="userId">
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <option value="<?= $i ?>">User <?= $i ?></option>
            <?php endfor; ?>
        </select>
    </label><br><br>
    <button type="submit">Submit Post</button>
</form>
</body>
</html>