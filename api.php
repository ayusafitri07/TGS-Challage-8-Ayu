<?php
header('Content-Type: application/json');


$data_api = [
    "status" => "success",
    "message" => "Hello! Ini adalah respons JSON dari server",
    "server_time" => date("Y-m-d H:i:s"),
    "author" => "Tugas Challenge Ayu Safitri"
];

echo json_encode($data_api);
?>