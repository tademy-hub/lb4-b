<?php
$path = __DIR__ . '/votes.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = $_POST['language'] ?? '';

    if (!in_array($language, ['C++', 'PHP', 'Java'], true)) {
        header('Location: index.php', true, 303);
        exit;
    }

    $saved = file_put_contents($path, $language . PHP_EOL, FILE_APPEND | LOCK_EX);
    if ($saved === false) {
        exit('Не вдалося зберегти голос.');
    }

    header('Location: results.php', true, 303);
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторна робота №4 - Варіант 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <form method="post" lang="ru" aria-labelledby="question">
            <div id="question">Ваша улюблена мова програмування</div>
            <label><input type="radio" name="language" value="C++" required>C++</label>
            <label><input type="radio" name="language" value="PHP">PHP</label>
            <label><input type="radio" name="language" value="Java">Java</label>
            <button type="submit" lang="en">Vote!</button>
        </form>
    </main>
</body>
</html>
