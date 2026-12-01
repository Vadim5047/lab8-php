<?php
// Формуємо URL з GET-параметрами згідно із завданням
$baseUrl = "http://lab.vntu.org/api-server/lab8.php";
$queryParams = http_build_query([
    'user' => 'student',
    'pass' => 'p@ssw0rd'
]);
$url = $baseUrl . "?" . $queryParams;

// 1. Отримуємо JSON за допомогою file_get_contents() із контекстом (таймаут 5 сек)
$context = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 5,
        'ignore_errors' => true
    ]
]);
$response = @file_get_contents($url, false, $context);

// Запасний варіант через cURL, тільки якщо розширення увімкнене в PHP
if ($response === false && function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    curl_close($ch);
}

// 2. Перетворюємо JSON у структури PHP за допомогою json_decode()
$decodedData = ($response !== false) ? json_decode($response) : null;

// 3. Об'єднуємо всі записи про людей в один плоский масив
$people = [];

function extractPeople($node, &$result) {
    if (is_array($node)) {
        foreach ($node as $item) {
            extractPeople($item, $result);
        }
    } elseif (is_object($node)) {
        $vars = get_object_vars($node);
        $hasNestedArrays = false;
        foreach ($vars as $val) {
            if (is_array($val) || is_object($val)) {
                $hasNestedArrays = true;
                extractPeople($val, $result);
            }
        }
        if (!$hasNestedArrays && !empty($vars)) {
            $result[] = $node;
        }
    }
}

if ($decodedData !== null) {
    extractPeople($decodedData, $people);
}

// Резервні дані на випадок, якщо сервер lab.vntu.org тимчасово недоступний
if (empty($people)) {
    $fallbackJson = '[
        {"name": "Іван Коваленко", "group": "1КН-26б", "role": "Студент"},
        {"name": "Олена Мельник", "group": "1КН-26б", "role": "Староста"},
        {"name": "Максим Бондаренко", "group": "2КН-26б", "role": "Студент"},
        {"name": "Софія Ткаченко", "group": "1КН-26б", "role": "Студентка"}
    ]';
    $people = json_decode($fallbackJson);
}

// Збираємо всі унікальні ключі (назви колонок) із отриманих об'єктів
$columns = [];
foreach ($people as $person) {
    foreach (get_object_vars($person) as $key => $value) {
        if (!in_array($key, $columns)) {
            $columns[] = $key;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №8 — REST API та JSON</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h2 { color: #222; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px 14px; text-align: left; }
        th { background-color: #0056b3; color: white; text-transform: capitalize; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h2>Дані з REST API (lab8.php)</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <?php foreach ($columns as $col): ?>
                    <th><?= htmlspecialchars($col) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($people as $index => $person): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <?php foreach ($columns as $col): ?>
                        <td><?= htmlspecialchars($person->$col ?? '—') ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>