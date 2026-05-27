<?php

include 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['left'], $data['top'])) {
    throw new Exception("Некорректные данные");
}

$left = (int)$data['left'];
$top = (int)$data['top'];

$query = "UPDATE coordinates SET left_coord= '$left' , top_coord='$top' WHERE id = 1;";


if (!$connection) {
    die(json_encode(['error' => 'Не удалось подключиться к базе данных: ' . mysqli_connect_error()]));
}

if (!isset($data['left'], $data['top'])) {
    die(json_encode(['error' => 'Данные не получены или некорректны', 'data' => $data]));
}

mysqli_query($connection, $query);

echo json_encode(['message' => 'Coordinates saved', 'left' => $left, 'top' => $top]);

?>