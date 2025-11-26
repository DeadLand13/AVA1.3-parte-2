<?php
class MascarelloFotografia {
    private $mysqli;

    // Construtor: conecta ao banco
    public function __construct() {
        $this->mysqli = new mysqli("localhost", "root", "", "mascarello_fotografia");

        if ($this->mysqli->connect_error) {
            die("Erro na conexão: " . $this->mysqli->connect_error);
        }
    }

    // -------------------------------
    // MÉTODOS PARA DEPOIMENTOS
    // -------------------------------

    // Inserir depoimento
    public function inserirDepoimento($author_name, $content, $date, $visible = 1) {
        $stmt = $this->mysqli->prepare("INSERT INTO depoimentos (author_name, content, date, visible) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $author_name, $content, $date, $visible);
        return $stmt->execute();
    }

    // Listar depoimentos
    public function listarDepoimentos() {
        $result = $this->mysqli->query("SELECT * FROM depoimentos WHERE visible = 1 ORDER BY date DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // -------------------------------
    // MÉTODOS PARA BLOG
    // -------------------------------

    // Inserir post no blog
    public function inserirBlog($title, $excerpt, $content, $slug, $author_name, $thumbnail_url, $published_at, $is_published = 1) {
        $stmt = $this->mysqli->prepare("INSERT INTO blog (title, excerpt, content, slug, author_name, thumbnail_url, published_at, is_published) 
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $title, $excerpt, $content, $slug, $author_name, $thumbnail_url, $published_at, $is_published);
        return $stmt->execute();
    }

    // Listar posts do blog
    public function listarBlog() {
        $result = $this->mysqli->query("SELECT * FROM blog WHERE is_published = 1 ORDER BY published_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Buscar post por slug
    public function buscarPost($slug) {
        $stmt = $this->mysqli->prepare("SELECT * FROM blog WHERE slug = ? AND is_published = 1 LIMIT 1");
        $stmt->bind_param("s", $slug);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>