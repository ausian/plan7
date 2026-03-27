<?php

header('Content-Type: application/json; charset=UTF-8');

function createConnection(): ?mysqli
{
    mysqli_report(MYSQLI_REPORT_OFF);

    $connection = @new mysqli('server.mysql', 'user_mysql', '12345', 'some_db');

    if ($connection->connect_errno) {
        return null;
    }

    $connection->set_charset('utf8mb4');

    return $connection;
}

function fetchTableRows(?mysqli $connection): array
{
    if (!$connection) {
        return [];
    }

    $sql = 'SELECT `id`, `name`, `date` FROM `table` ORDER BY `date` DESC';
    $result = $connection->query($sql);

    if (!$result instanceof mysqli_result) {
        return [];
    }

    return $result->fetch_all(MYSQLI_ASSOC);
}

if (!isset($_POST['get'])) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Данные не переданы'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    exit;
}

$json = is_array($_POST['arr'] ?? null) ? $_POST['arr'] : [];
$connection = createConnection();
$tableRows = fetchTableRows($connection);

if ($connection instanceof mysqli) {
    $connection->close();
}

if (!$tableRows) {
    $tableRows = [
        [
            'id' => 1,
            'name' => 'new',
            'date' => '2022.05.16'
        ]
    ];
}

$json['success'] = true;
$json['table'] = $tableRows;
$json['imgs'] = [
    'https://omycod.ru/page/test/img/2.jpg',
    'https://omycod.ru/page/test/img/3.jpg',
    'https://omycod.ru/page/test/img/4.jpg'
];

echo json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
