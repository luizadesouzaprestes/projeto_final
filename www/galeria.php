<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';


$artistaId = (int) ($_GET['id'] ?? 0);

if ($artistaId === 0) {
    if (usuarioLogado() && tipoConta() === 'artista') {
        $artistaId = (int) $_SESSION['usuario_id'];
    } else {
        header('Location: index.php');
        exit;
    }
}


$stmt = $pdo->prepare(
    "SELECT u.id, u.nome, p.descricao, p.redes_sociais, p.email_contato, p.foto_perfil
       FROM usuarios u
       LEFT JOIN perfil_artista p ON p.usuario_id = u.id
      WHERE u.id = :id AND u.tipo_conta = 'artista'"
);
$stmt->execute([':id' => $artistaId]);
$artista = $stmt->fetch();


$ehDono = usuarioLogado() && (int) $_SESSION['usuario_id'] === $artistaId;

$obras = [];
if ($artista) {
    $stmt = $pdo->prepare(
        "SELECT o.id, o.titulo, o.imagem_url, o.estilo_exposicao, o.artista_id,
                (SELECT COUNT(*) FROM interacoes i
                    WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida') AS total_curtidas,
            EXISTS (SELECT 1 FROM interacoes i
                    WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida'
                    AND i.usuario_id = :usuario) AS curtiu
           FROM obras o
          WHERE o.artista_id = :id
          ORDER BY o.data_criacao DESC"
    );
        $stmt->execute([
        ':id'      => $artistaId,
        ':usuario' => $_SESSION['usuario_id'] ?? 0,
    ]);
        $obras = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $artista ? 'Galeria de ' . e($artista['nome']) : 'Galeria não encontrada' ?></title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal">

<?php if (!$artista): ?>

    <section class="caixa_sobre">
        <h2 class="titulo_destaques">Galeria não encontrada</h2>
        <p class="texto_sobre">Este artista não existe. <a href="index.php" class="link_artista">Voltar ao início</a></p>
    </section>

<?php else: ?>

    <section class="cabecalho_galeria">
        <div class="info_artista">
            <?php if (!empty($artista['foto_perfil'])): ?>
                <img src="<?= e($artista['foto_perfil']) ?>" alt="Foto de <?= e($artista['nome']) ?>" class="foto_perfil_galeria">
            <?php endif; ?>

            <h1 class="titulo_galeria"><?= e($artista['nome']) ?></h1>

            <?php if ($ehDono): ?>
                <a href="editperfil.php" class="btn_editar_perfil" title="Editar perfil">
                    <img src="icones/icon_editar.svg" alt="Editar perfil" class="icone_perfil">
                </a>
            <?php endif; ?>
        </div>

        <?php if ($ehDono): ?>

            <a href="cadastro_obra.php" class="btn_adicionar_obra" title="Adicionar obra">
                <img src="icones/icon_adicionar.svg" alt="Adicionar" class="icone_adicionar">
            </a>
        <?php endif; ?>
    </section>

    <?php if (!empty($artista['descricao'])): ?>

        <p class="texto_sobre"><?= nl2br(e($artista['descricao'])) ?></p>
    <?php endif; ?>

    
    <?php if (!empty($artista['redes_sociais']) || !empty($artista['email_contato'])): ?>
        <div class="contatos_artista">
            <?php if (!empty($artista['redes_sociais'])): ?>
                <a href="https://instagram.com/<?= e($artista['redes_sociais']) ?>" target="_blank" rel="noopener" class="link_contato">
                    <img src="icones/icon_instagram.svg" alt="">@<?= e($artista['redes_sociais']) ?>
                </a>
            <?php endif; ?>

            <?php if (!empty($artista['email_contato'])): ?>
                <a href="mailto:<?= e($artista['email_contato']) ?>" class="link_contato">
                    <img src="icones/icon_email.svg" alt="">Entrar em contato
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>



    <?php if (empty($obras)): ?>
        <p class="texto_sobre">


            <?= $ehDono ? 'Você ainda não publicou nenhuma obra. Clique no + para adicionar a primeira!' : 'Este artista ainda não publicou obras.' ?>
        </p>
    <?php else: ?>
        <section class="grid_galeria">
            <?php
            $mostrarArtista = false;
            $mostrarEditar = $ehDono;
            foreach ($obras as $obra) {
                include 'includes/card_obra.php';
            }
            ?>


        </section>

    <?php endif; ?>


<?php endif; ?>


</main>



<?php include 'includes/footer.php'; ?>

</body>
</html>