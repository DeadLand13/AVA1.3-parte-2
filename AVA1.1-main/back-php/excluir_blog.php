<?php
include("conexao.php");

if (isset($_POST['id'])) {
    $id = intval($_POST['id']); // garante que seja número inteiro
    $sql = "DELETE FROM blog WHERE id = $id";

    if ($mysqli->query($sql)) {
        // volta para a lista de posts
        header("Location: blog.php");
        exit;
    } else {
        echo "Erro ao excluir: " . $mysqli->error;
    }
} else {
    echo "ID inválido.";
}
?>