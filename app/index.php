<?php
require __DIR__ . '/db.php';
if (!empty($_POST['name'])) {
    $pdo->prepare("INSERT INTO user(name) VALUES (?)")->execute([$_POST['name']]);
}
?>
<h1>Nguyen Thi My Quynh - DH52301652</h1>
<form method="post">
    <input name="name" required placeholder="Name">
    <button>Add user</button>
</form>
<?php
foreach ($pdo->query("SELECT * FROM user") as $u) {
    echo $u['id']." - ".htmlspecialchars($u['name'])."<br>";
}
?>
