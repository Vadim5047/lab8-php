<?php
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
$dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$apiUrl = "{$protocol}://{$host}{$dir}/json.php";

// Ставимо короткий таймаут (2 сек), щоб однопотоковий php -S не зависав на 30 сек
$context = stream_context_create([
    'http' => [
        'timeout' => 2
    ]
]);

$jsonResponse = @file_get_contents($apiUrl, false, $context);

// Якщо вбудований сервер заблокував HTTP-запит сам до себе — отримуємо вивід json.php напряму
if ($jsonResponse === false && file_exists(__DIR__ . '/json.php')) {
    ob_start();
    include __DIR__ . '/json.php';
    $jsonResponse = ob_get_clean();
    // Повертаємо заголовок HTML, оскільки json.php встановлює application/json
    header("Content-Type: text/html; charset=UTF-8");
}

$records = json_decode($jsonResponse);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Бонусне завдання — Перегляд анкет (preview.php)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; max-width: 850px; margin-top: 20px; }
        th, td { border: 1px solid #dee2e6; padding: 10px; text-align: left; }
        th { background-color: #28a745; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Результати анкетування (отримано через JSON API)</h2>
    <p>Джерело даних: <a href="json.php" target="_blank">json.php</a></p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Дата заповнення</th>
                <th>Ім'я респондента</th>
                <th>Email</th>
                <th>Улюблена мова</th>
                <th>Коментар</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($records) && is_array($records)): ?>
                <?php foreach ($records as $index => $row): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($row->date ?? '—') ?></td>
                        <td><?= htmlspecialchars($row->name ?? '—') ?></td>
                        <td><?= htmlspecialchars($row->email ?? '—') ?></td>
                        <td><?= htmlspecialchars($row->language ?? '—') ?></td>
                        <td><?= htmlspecialchars($row->comment ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6">Дані анкет відсутні.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>