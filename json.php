<?php
header("Content-Type: application/json; charset=UTF-8");

$filePath = "results.txt";
$surveys = [];

if (file_exists($filePath)) {
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $parts = explode(" | ", $line);
        
        $item = [
            "date" => trim($parts[0] ?? ""),
            "name" => "",
            "email" => "",
            "language" => "",
            "comment" => ""
        ];

        foreach ($parts as $part) {
            if (strpos($part, "Ім'я:") === 0) {
                $item["name"] = trim(str_replace("Ім'я:", "", $part));
            } elseif (strpos($part, "Email:") === 0) {
                $item["email"] = trim(str_replace("Email:", "", $part));
            } elseif (strpos($part, "Мова:") === 0) {
                $item["language"] = trim(str_replace("Мова:", "", $part));
            } elseif (strpos($part, "Коментар:") === 0) {
                $item["comment"] = trim(str_replace("Коментар:", "", $part));
            }
        }

        $surveys[] = $item;
    }
} else {
    $surveys[] = [
        "date" => date("Y-m-d H:i:s"),
        "name" => "Віктор",
        "email" => "semmiblood@gmail.com",
        "language" => "Python",
        "comment" => "Тестова відповідь анкети"
    ];
}

echo json_encode($surveys, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
