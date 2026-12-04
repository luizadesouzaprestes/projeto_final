<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$obraId = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare(
    "SELECT o.*, u.nome AS nome_artista,
            (SELECT COUNT(*) FROM interacoes i
                                  WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida') AS total_curtidas,
            EXISTS (SELECT 1 FROM interacoes i
                     WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida'
                       AND i.usuario_id = :usuario_curtiu) AS curtiu
       FROM obras o
       FROM obras o
       JOIN usuarios u ON u.id = o.artista_id
      WHERE o.id = :id"
);
$usuarioId = $_SESSION['usuario_id'] ?? 0;
$stmt->execute([
    ':id'             => $obraId,
    ':usuario_curtiu' => $usuarioId,
]);

$obra = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $obra ? e($obra['titulo']) : 'Obra não encontrada' ?></title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal">

<?php if (!$obra): ?>

    <section class="caixa_sobre">
        <h2 class="titulo_destaques">Obra não encontrada</h2>
        <p class="texto_sobre">Esta obra não existe ou foi removida. <a href="index.php" class="link_artista">Voltar ao início</a></p>
    </section>

<?php else: ?>

    <article class="painel_detalhe_obra">

        <!-- a classe muda conforme o estilo escolhido pelo artista -->
        <div class="palco_obra expositor_obra <?= classesExposicao($obra['estilo_exposicao']) ?>">
            <img src="<?= e($obra['imagem_url']) ?>" alt="<?= e($obra['titulo']) ?>" class="imagem_obra_principal">
            <div class="camada_expositor"></div>
        </div>

        <div class="ficha_obra">
            <div class="topo_ficha">
                <div class="identificacao_obra">
                    <h1 class="titulo_obra_destaque"><?= e($obra['titulo']) ?></h1>
                    <p class="autor_obra_destaque">
                        Por: <a href="galeria.php?id=<?= $obra['artista_id'] ?>" class="link_artista"><?= e($obra['nome_artista']) ?></a>
                    </p>
                </div>

                <?php include 'includes/botao_curtir.php'; ?>
            </div>

            <div class="bloco_descricao">
                <span class="rotulo_campo">Descrição da Obra</span>
                <p class="texto_sobre">
                    <?= $obra['descricao'] ? nl2br(e($obra['descricao'])) : 'O artista não adicionou uma descrição.' ?>
                </p>
            </div>

                        <div class="rodape_ficha">
                        <?php if (usuarioLogado() && (int) $_SESSION['usuario_id'] === (int) $obra['artista_id']): ?>
                            <a href="editar_obra.php?id=<?= $obra['id'] ?>" class="btn_secundario">Editar obra</a>
                        <?php endif; ?>    
                <a href="galeria.php?id=<?= $obra['artista_id'] ?>" class="btn_secundario">Ver galeria do artista</a>

                
            </div>
        </div>

    </article>

<?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>