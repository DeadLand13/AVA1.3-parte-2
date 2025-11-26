<?php
include("conexao.php");

// Consulta incluindo o campo curtidas e a data automática
$result = $mysqli->query("SELECT id, title, excerpt, author_name, published_at, thumbnail_url, curtidas FROM blog ORDER BY published_at DESC");

if (!$result) {
  die("Erro na consulta: " . $mysqli->error);
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Blog</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light" style="font-family: Arial, sans-serif; background-image:url('../imagens/background.jpg'); background-size:cover; background-position:center; background-repeat:no-repeat;">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="../index.html">
        <img src="../logo/logomarca para empre.png" alt="Mascarello Fotografia" width="50" height="50" class="d-inline-block align-text-top">
        Mascarello Fotografia
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMascarello" aria-controls="navbarMascarello" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarMascarello">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="../index.html#Inicio">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="../index.html#Empresa">Sobre a empresa</a></li>
          <li class="nav-item"><a class="nav-link" href="../index.html#sobre-mim">Sobre mim</a></li>
          <li class="nav-item"><a class="nav-link" href="../index.html#servicos">Serviços</a></li>
         <li class="nav-item"><a class="nav-link" href="../index.html#depoimentos">Inserir Depoimento</a></li>
         <li class="nav-item"><a class="nav-link" href="../index.html#blog">Inserir Blog</a></li>
           <li class="nav-item"><a class="nav-link" href="../index.html#Contato">Contato</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container py-5" style="padding-top:80px;">
    <h2 class="text-center mb-4">Posts do Blog</h2>
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="card bg-secondary text-light mb-3 shadow">
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
            <p class="card-text"><?php echo htmlspecialchars($row['excerpt']); ?></p>
            <small>
              Publicado em <?php echo date("d/m/Y H:i", strtotime($row['published_at'])); ?> 
              por <?php echo htmlspecialchars($row['author_name']); ?>
            </small>
            <?php if (!empty($row['thumbnail_url'])): ?>
              <br><a href="<?php echo htmlspecialchars($row['thumbnail_url']); ?>" target="_blank" class="btn btn-primary btn-sm mt-2">Ver mais</a>
            <?php endif; ?>

            <!-- Mostrar curtidas -->
            <p class="mt-2">Curtidas: <?php echo $row['curtidas']; ?></p>

            <!-- Botão curtir -->
            <form method="POST" action="curtir_blog.php" class="d-inline">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <button type="submit" class="btn btn-success btn-sm">Curtir</button>
            </form>

            <!-- Botão remover curtida -->
            <form method="POST" action="remover_curtida_blog.php" class="d-inline">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <button type="submit" class="btn btn-warning btn-sm">Remover curtida</button>
            </form>

            <!-- Botão excluir -->
            <form method="POST" action="excluir_blog.php" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este post?');">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
            </form>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-center">Nenhum post encontrado.</p>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>