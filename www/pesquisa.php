<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

// o que é digitado no campo de pesquisa do cabeçalho
$termo = trim($_GET['q'] ?? '');

$artistas = [];
$obras = [];

if (mb_strlen($termo) >= 2) {

    $busca = '%' . addcslashes($termo, '%_\\') . '%';

    // artistas pelo nome

    $stmt = $pdo->prepare(
        "SELECT u.id, u.nome, p.foto_perfil
           FROM usuarios u
           LEFT JOIN perfil_artista p ON p.usuario_id = u.id
          WHERE u.tipo_conta = 'artista' AND u.nome LIKE :busca
          ORDER BY u.nome
          LIMIT 12"
    );
    $stmt->execute([':busca' => $busca]);
    $artistas = $stmt->fetchAll();

    // obras pelo título ou pela descrição
    $stmt = $pdo->prepare(
        "SELECT o.id, o.titulo, o.imagem_url, o.estilo_exposicao, o.artista_id, u.nome AS nome_artista,
                (SELECT COUNT(*) FROM interacoes i
                  WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida') AS total_curtidas,
                EXISTS (SELECT 1 FROM interacoes i
                         WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida'
                           AND i.usuario_id = :usuario) AS curtiu
           FROM obras o
           JOIN usuarios u ON u.id = o.artista_id
          WHERE o.titulo LIKE :busca_titulo OR o.descricao LIKE :busca_descricao
          ORDER BY o.data_criacao DESC
          LIMIT 40"
    );
    $stmt->execute([
        ':usuario'         => $_SESSION['usuario_id'] ?? 0,
        ':busca_titulo'    => $busca,
        ':busca_descricao' => $busca,
    ]);
    $obras = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesquisa<?= $termo !== '' ? ': ' . e($termo) : '' ?></title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal">

    <?php if (mb_strlen($termo) < 2): ?>

        <section class="caixa_sobre">

            <h2 class="titulo_destaques">Pesquisa</h2>

            <p class="texto_sobre">Digite pelo menos 2 letras para pesquisar uma obra ou um artista.</p>
        </section>

    <?php else: ?>

        <h2 class="titulo_destaques">Resultados para "<?= e($termo) ?>"</h2>

        <?php if (empty($artistas) && empty($obras)): ?>
            <p class="texto_sobre">
                Nenhuma obra ou artista encontrado. Tente outra palavra ou
                <a href="index.php" class="link_artista">veja as obras em destaque</a>.
            </p>
        <?php endif; ?>

        <?php if (!empty($artistas)): ?>
            <section class="resultado_pesquisa">
                <h3 class="subtitulo_pesquisa">Artistas</h3>
                <div class="lista_artistas">
                    <?php foreach ($artistas as $artista): ?>
                        <a href="galeria.php?id=<?= $artista['id'] ?>" class="card_artista">
                            <?php if (!empty($artista['foto_perfil'])): ?>
                                <img src="<?= e($artista['foto_perfil']) ?>" alt="" class="foto_perfil_galeria">
                            <?php else: ?>
                                <img src="icones/icon_perfil.svg" alt="" class="foto_perfil_galeria">
                            <?php endif; ?>
                            <span><?= e($artista['nome']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($obras)): ?>
            <section class="resultado_pesquisa">
                <h3 class="subtitulo_pesquisa">Obras</h3>
                <div class="grid_galeria">
                    <?php
                    $mostrarArtista = true;
                    foreach ($obras as $obra) {
                        include 'includes/card_obra.php';
                    }
                    ?>
                </div>
            </section>
        <?php endif; ?>

    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>