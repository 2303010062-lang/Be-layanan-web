<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../../controllers/MataKuliahController.php";

$controller = new MataKuliahController();

$controller->update();