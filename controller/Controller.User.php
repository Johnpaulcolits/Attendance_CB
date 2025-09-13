<?php

include_once "../auth/db.php";
include_once "../model/Model.User.php";
require "../vendor/autoload.php";
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

use Ulid\Ulid;

session_start();

$secret_key = "supersecretkey";

header("Content-Type: application/json; charset=UTF-8");

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $id = Ulid::generate(true);
    $



}




?>