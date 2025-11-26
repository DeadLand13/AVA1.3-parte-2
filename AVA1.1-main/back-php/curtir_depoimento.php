<?php
include("conexao.php");

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $sql = "UPDATE depoimentos SET curtidas = curtidas + 1 WHERE id = $id";
    if ($mysqli->query($sql)) {
        header("Location: depoimentos.php");
        exit;
    } else {
        echo "Erro ao curtir: " . $mysqli->error;
    }
} else {
    echo "ID inválido.";
}
?>