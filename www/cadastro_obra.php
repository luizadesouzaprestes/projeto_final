<?php
require_once 'includes/autentica.php';
exigirArtista();
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$estilosExposicao = estilosExposicao();

$tamanhoMaximo = 10 * 1024 * 1024; // 10 MB

$erro = '';
$titulo = '';
$descricao = '';
$estilo = 'borda-branca';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // cada formulário só pode ser enviado uma vez (evita obra duplicada no clique duplo)
    $tokenEnviado = $_POST['token_formulario'] ?? '';
    $tokenValido = isset($_SESSION['token_cadastro_obra']) && hash_equals($_SESSION['token_cadastro_obra'], $tokenEnviado);
    unset($_SESSION['token_cadastro_obra']);

    if (!$tokenValido) {
        header('Location: galeria.php');
        exit;
    }

    $titulo = trim($_POST['titulo'] ?? '');

    $descricao = trim($_POST['descricao'] ?? '');
    $estilo = $_POST['estilo_exposicao'] ?? 'borda-branca';
    $arquivo = $_FILES['arquivo_obra'] ?? null;

    if ($titulo === '') {
        $erro = 'Informe o nome da obra.';

    } elseif (mb_strlen($titulo) > 150) {

        $erro = 'O nome da obra pode ter no máximo 150 caracteres.';
    } elseif (!array_key_exists($estilo, $estilosExposicao)) {
        $erro = 'Forma de exposição inválida.';
    } elseif (!$arquivo || $arquivo['error'] !== UPLOAD_ERR_OK) {
        $erro = 'Erro ao enviar a imagem. Verifique se ela tem até 10 MB.';
    } elseif ($arquivo['size'] > $tamanhoMaximo) {

        $erro = 'A imagem deve ter no máximo 10 MB.';
    } elseif (mime_content_type($arquivo['tmp_name']) !== 'image/png') {

        $erro = 'A imagem precisa estar no formato PNG.';

    }

    if ($erro === '') {

        $pastaDestino = __DIR__ . '/uploads/obras/';
        if (!is_dir($pastaDestino)) {
            mkdir($pastaDestino, 0775, true);

        }




        $nomeArquivo = 'obra_' . $_SESSION['usuario_id'] . '_' . bin2hex(random_bytes(8)) . '.png';

        if (move_uploaded_file($arquivo['tmp_name'], $pastaDestino . $nomeArquivo)) {
            $stmt = $pdo->prepare(
                "INSERT INTO obras (artista_id, titulo, descricao, imagem_url, estilo_exposicao)
                 VALUES (:artista, :titulo, :descricao, :imagem, :estilo)"
            );
            $stmt->execute([
                ':artista'   => $_SESSION['usuario_id'],
                ':titulo'    => $titulo,
                ':descricao' => $descricao !== '' ? $descricao : null,
                ':imagem'    => 'uploads/obras/' . $nomeArquivo,
                ':estilo'    => $estilo,
            ]);

            header('Location: detalhes_obra.php?id=' . $pdo->lastInsertId());
            exit;
        } else {
            $erro = 'Não foi possível salvar a imagem. Tente novamente.';
        }
    }
}


// novo código para o próximo envio do formulário
$_SESSION['token_cadastro_obra'] = bin2hex(random_bytes(16));

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Obra</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>

</head>
<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal">
    <section class="caixa_formulario">

                <h3 class="titulo_formulario">Adicionar Nova Obra</h3>

        <?php if ($erro !== ''): ?>
            <p class="mensagem_erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endif; ?>

        <form class="formulario" action="cadastro_obra.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="token_formulario" value="<?php echo $_SESSION['token_cadastro_obra']; ?>">
    <div class="grupo_campo">
        <label for="titulo_obra" class="rotulo_campo">Nome da Obra</label>
        <input type="text" id="titulo_obra" name="titulo" class="campo_input" placeholder="Ex: Estudo de Formas" maxlength="150" value="<?php echo htmlspecialchars($titulo); ?>" required>
    </div>

    <div class="grupo_campo">
        <label for="imagem_obra_input" class="rotulo_campo">Selecione a Imagem (PNG, até 10 MB)</label>
        <input type="file" id="imagem_obra_input" name="arquivo_obra" accept="image/png" class="campo_input_file" required>
    </div>

    <div class="grupo_campo">
        <label for="descricao_obra" class="rotulo_campo">Descrição da Obra</label>
        <textarea id="descricao_obra" name="descricao" class="campo_textarea" rows="4" placeholder="Descreva o conceito, técnica ou contexto."><?php echo htmlspecialchars($descricao); ?></textarea>
    </div>

    <div class="grupo_campo">
        <span class="rotulo_campo">Forma de Exposição</span>
        <div class="opcoes_tipo_conta opcoes_exposicao">
            <?php foreach ($estilosExposicao as $valor => $texto): ?>
                <label class="opcao_card">
                    <input type="radio" name="estilo_exposicao" value="<?php echo $valor; ?>" <?php echo $valor === $estilo ? 'checked' : ''; ?>>
                    
                    <span class="conteudo_card"><?php echo $texto; ?></span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="submit" class="botao_padrao">Publicar Obra</button>
</form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>