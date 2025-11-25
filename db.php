<?php
$host = "127.0.0.1";
$user = "root";
$pass = ""; 
$db   = "chapeco_reparos";

$con = new mysqli($host, $user, $pass, $db);
if ($con->connect_error) {
    die("Conexão falhou: " . $con->connect_error);
}
$con->set_charset("utf8mb4");