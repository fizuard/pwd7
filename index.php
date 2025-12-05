<?php
require 'database.php';

$db = new Database();
$films = $db->getAllFilms();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Film</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Daftar Film</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Judul Film</th>
        <th>Genre</th>
        <th>Tahun Rilis</th>
    </tr>

    <?php foreach ($films as $film): ?>
    <tr>
        <td><?= $film['id'] ?></td>
        <td><?= htmlspecialchars($film['judul']) ?></td>
        <td><?= htmlspecialchars($film['genre']) ?></td>
        <td><?= $film['tahun'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
