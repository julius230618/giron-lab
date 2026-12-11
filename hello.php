<?php

header("content-type: application/json");

$response = [
    "message" => "Hello API",
    "status" => "ok"
];

echo json_encode($response);
