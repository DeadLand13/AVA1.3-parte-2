<?php
include("conexao.php");

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    // Evita valores negativos
    $sql = "UPDATE depoimentos SET curtidas = GREATEST(curtidas - 1, 0) WHERE id = $id";
    if ($mysqli->query($sql)) {
        header("Location: depoimentos.php");
        exit;
    } else {
        echo "Erro ao remover curtida: " . $mysqli->error;
    }
} else {
    echo "ID inválido.";
}
?>