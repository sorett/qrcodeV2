<?php
    $contentType = $_SERVER["CONTENT_TYPE"] ?? '';
    $json = [];
    if (stripos($contentType, 'application/json') !== false) {
        $rawData = file_get_contents("php://input");
        $json = json_decode($rawData, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            exit("Invalid JSON payload");
        }
    }

	$datas = [
				'name' => '科3山',
				'time' => date("H:i"),
				'code' => json_encode($json)
				];


    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datas);



?>