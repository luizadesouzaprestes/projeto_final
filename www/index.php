<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

// obras mais curtidas em destaque
$stmt = $pdo->prepare(
    "SELECT o.id, o.titulo, o.imagem_url, o.artista_id, u.nome AS nome_artista,
            (SELECT COUNT(*) FROM interacoes i
                    WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida') AS total_curtidas,
            EXISTS (SELECT 1 FROM interacoes i
                    WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida'
                    AND i.usuario_id = :usuario) AS curtiu
       FROM obras o
       JOIN usuarios u ON u.id = o.artista_id
      ORDER BY total_curtidas DESC, o.data_criacao DESC
      LIMIT 8"
);
// id de quem está logado (0 = ninguém), para saber se ele já curtiu cada obra
$stmt->execute([':usuario' => $_SESSION['usuario_id'] ?? 0]);

$destaques = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo Totem</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal">
    <section class="destaques">
        <h3 class="titulo_destaques">Obras em Destaque</h3>

        <?php if (empty($destaques)): ?>
            <p class="texto_sobre">Ainda não há obras expostas. Volte em breve!</p>
        <?php else: ?>
            <div class="grid_galeria">
                <?php
                $mostrarArtista = true;
                foreach ($destaques as $obra) {
                    include 'includes/card_obra.php';
                }
                ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>