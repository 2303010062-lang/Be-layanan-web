<?php

class Response
{
    public static function success($message, $data = [])
    {
        header("Content-Type: application/json");

        echo json_encode([
            "status" => true,
            "message" => $message,
            "data" => $data
        ]);

        exit;
    }

    public static function error($message)
    {
        header("Content-Type: application/json");

        echo json_encode([
            "status" => false,
            "message" => $message
        ]);

        exit;
    }
}