<?php
require_once 'includes/autentica.php';
exigirArtista();
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$estilosExposicao = estilosExposicao();
$obraId = (int) ($_GET['id'] ?? 0);

// busca a obra só se ela for do artista logado
$stmt = $pdo->prepare("SELECT * FROM obras WHERE id = :id AND artista_id = :artista");
$stmt->execute([':id' => $obraId, ':artista' => $_SESSION['usuario_id']]);
$obra = $stmt->fetch();

// obra não existe ou é de outro artista
if (!$obra) {
    header('Location: galeria.php');
    exit;
}

$erro = '';
$titulo = $obra['titulo'];
$descricao = $obra['descricao'] ?? '';
$estilo = $obra['estilo_exposicao'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $estilo = $_POST['estilo_exposicao'] ?? '';

    if ($titulo === '') {
        $erro = 'Informe o nome da obra.';
    } elseif (mb_strlen($titulo) > 150) {
        $erro = 'O nome da obra pode ter no máximo 150 caracteres.';
    } elseif (!array_key_exists($estilo, $estilosExposicao)) {
        $erro = 'Forma de exposição inválida.';
    }

    if ($erro === '') {
        $stmt = $pdo->prepare(
            "UPDATE obras
                SET titulo = :titulo, descricao = :descricao, estilo_exposicao = :estilo
              WHERE id = :id AND artista_id = :artista"
        );
        $stmt->execute([
            ':titulo'    => $titulo,
            ':descricao' => $descricao !== '' ? $descricao : null,
            ':estilo'    => $estilo,
            ':id'        => $obraId,
            ':artista'   => $_SESSION['usuario_id'],
        ]);

        header('Location: detalhes_obra.php?id=' . $obraId);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Obra</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal">
    <section class="caixa_formulario">
        <h3 class="titulo_formulario">Editar Obra</h3>

        <?php if ($erro !== ''): ?>
            <p class="mensagem_erro"><?= e($erro) ?></p>
        <?php endif; ?>

        <img src="<?= e($obra['imagem_url']) ?>" alt="<?= e($obra['titulo']) ?>" class="preview_obra">

        <form class="formulario" action="editar_obra.php?id=<?= $obraId ?>" method="POST">
            <div class="grupo_campo">

                <label for="titulo_obra" class="rotulo_campo">Nome da Obra </label>

                <input type="text" id="titulo_obra" name="titulo" class="campo_input" maxlength="150" value="<?= e($titulo) ?>" required>
            </div>

            <div class="grupo_campo">
                <label for="descricao_obra" class="rotulo_campo">Descrição da Obra</label>
                <textarea id="descricao_obra" name="descricao" class="campo_textarea" rows="4"><?= e($descricao) ?></textarea>
            </div>

            <div class="grupo_campo">
                <span class="rotulo_campo">Forma de Exposição</span>
                <div class="opcoes_tipo_conta opcoes_exposicao">
                    <?php foreach ($estilosExposicao as $valor => $texto): ?>
                        <label class="opcao_card">

                            <input type="radio" name="estilo_exposicao" value="<?= $valor ?>" <?= $valor === $estilo ? 'checked' : '' ?>>
                            <span class="conteudo_card"><?= $texto ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="botoes_formulario">
                <a href="detalhes_obra.php?id=<?= $obraId ?>" class="btn_secundario">Cancelar</a>
                <button type="submit" class="botao_padrao">Salvar Alterações</button>
            </div>
        </form>

        <!-- formulário separado para excluir (pede confirmação antes de enviar) -->
        <form action="excluir_obra.php" method="POST" class="form_excluir"
        
              onsubmit="return confirm('Tem certeza que deseja excluir esta obra? Essa ação não pode ser desfeita.');">
            <input type="hidden" name="obra_id" value="<?= $obraId ?>">
            <button type="submit" class="btn_excluir">Excluir obra</button>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>