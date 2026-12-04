<?php
require_once 'includes/autentica.php';
exigirVisitante();
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

// obras que o visitante logado curtiu (as curtidas mais recentes primeiro)
$stmt = $pdo->prepare(
    "SELECT o.id, o.titulo, o.imagem_url, o.estilo_exposicao, o.artista_id, u.nome AS nome_artista,
            (SELECT COUNT(*) FROM interacoes i
              WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida') AS total_curtidas,
            1 AS curtiu
       FROM interacoes minha
       JOIN obras o    ON o.id = minha.obra_id
       JOIN usuarios u ON u.id = o.artista_id
      WHERE minha.usuario_id = :usuario
        AND minha.tipo_interacao = 'curtida'
      ORDER BY minha.data_interacao DESC"
);
$stmt->execute([':usuario' => $_SESSION['usuario_id']]);
$curtidas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Interações</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal">

    <section class="cabecalho_galeria">
        <h1 class="titulo_galeria">Minhas Interações</h1>
    </section>

    <?php if (empty($curtidas)): ?>
        <p class="texto_sobre">
            Você ainda não curtiu nenhuma obra.
            <a href="index.php" class="link_artista">Explore as obras em destaque</a> e clique no coração das que você gostar!
        </p>
    <?php else: ?>
        <section class="grid_galeria">
            <?php
            $mostrarArtista = true;
            foreach ($curtidas as $obra) {
                include 'includes/card_obra.php';
            }
            ?>
        </section>
    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>