<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexao.php");

if (isset($_POST['id'])) {
    $id = intval($_POST['id']); // garante que seja número

    // Prepara a query de exclusão
    $sql = "DELETE FROM depoimentos WHERE id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redireciona de volta para a lista
        header("Location: depoimentos.php");
        exit;
    } else {
        echo "Erro ao excluir: " . $mysqli->error;
    }
} else {
    echo "ID inválido.";
}
?>