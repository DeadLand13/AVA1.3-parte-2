<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("conexao.php");

$title   = $_POST['titulo'];
$content = $_POST['conteudo'];
$link    = $_POST['link'];

$excerpt       = substr($content, 0, 150);
$slug          = strtolower(str_replace(" ", "-", $title));
$author_name   = "Henrique Mascarello";
$thumbnail_url = $link;

$sql = "INSERT INTO blog (title, excerpt, content, slug, author_name, thumbnail_url, curtidas, is_published) 
        VALUES (?, ?, ?, ?, ?, ?, 0, 1)";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ssssss", $title, $excerpt, $content, $slug, $author_name, $thumbnail_url);

if ($stmt->execute()) {
    echo "<script>alert('Post salvo com sucesso!'); history.back();</script>";
} else {
    echo "Erro ao salvar: " . $mysqli->error;
}
?>