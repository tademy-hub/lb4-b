<?php
$path = __DIR__ . '/votes.txt';
$languages = ['C++', 'PHP', 'Java'];

$votes = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if ($votes === false) {
    exit('Не вдалося прочитати результати.');
}

$counts = array_count_values($votes);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Результати голосування - Лабораторна робота №4 - Варіант 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Результати голосування</h1>
        <table>
            <thead>
                <tr>
                    <th scope="col">Мова</th>
                    <th scope="col">Голоси</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($languages as $language): ?>
                    <tr>
                        <td><?= $language ?></td>
                        <td><?= $counts[$language] ?? 0 ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p>Усього голосів - <?= count($votes) ?></p>
        <a href="index.php">Повернутися до голосування</a>
    </main>
</body>
</html>
