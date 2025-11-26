<?php
$mysqli = new mysqli("localhost", "root", "", "mascarello_fotografia");

if ($mysqli->connect_error) {
    die("Erro na conexão: " . $mysqli->connect_error);
}
?>