<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexao.php");

$author_name = $_POST['nome'];
$content     = $_POST['mensagem'];

$sql = "INSERT INTO depoimentos (author_name, content, visible, curtidas) VALUES (?, ?, 1, 0)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ss", $author_name, $content);

if ($stmt->execute()) {
    echo "<script>alert('Depoimento salvo com sucesso!'); history.back();</script>";
} else {
    echo "Erro ao salvar: " . $mysqli->error;
}
?>