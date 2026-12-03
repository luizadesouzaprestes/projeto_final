<?php
require_once 'includes/autentica.php';
exigirArtista();
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$usuarioId = $_SESSION['usuario_id'];
$erro = '';

// dados atuais (para preencher o formulário)
$stmt = $pdo->prepare(
    "SELECT u.nome, p.descricao, p.redes_sociais, p.email_contato, p.foto_perfil
       FROM usuarios u
       LEFT JOIN perfil_artista p ON p.usuario_id = u.id
      WHERE u.id = :id"
);
$stmt->execute([':id' => $usuarioId]);
$perfil = $stmt->fetch();

$nome         = $perfil['nome'];
$descricao    = $perfil['descricao'] ?? '';
$instagram    = $perfil['redes_sociais'] ?? '';
$emailContato = $perfil['email_contato'] ?? '';
$fotoAtual    = $perfil['foto_perfil'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome         = trim($_POST['nome'] ?? '');
    $descricao    = trim($_POST['descricao'] ?? '');
    $instagram    = trim($_POST['instagram'] ?? '');
    $emailContato = trim($_POST['email_contato'] ?? '');
    $foto         = $_FILES['foto_perfil'] ?? null;



    // aceita "@usuario", "usuario" ou o link do perfil guarda só "usuario"

    $instagram = preg_replace('#^(https?://)?(www\.)?instagram\.com/#i', '', $instagram);
    $instagram = trim($instagram, '@/ ');

    if ($nome === '') {
        $erro = 'Informe seu nome de exibição.';
    } elseif (mb_strlen($nome) > 100) {
        $erro = 'O nome pode ter no máximo 100 caracteres.';
    } elseif ($instagram !== '' && !preg_match('/^[A-Za-z0-9._]{1,30}$/', $instagram)) {
        $erro = 'Usuário do Instagram inválido. Use só letras, números, ponto e _.';
    } elseif ($emailContato !== '' && !filter_var($emailContato, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail de contato inválido.';
    }


    // foto é opcional: só valida se a pessoa escolheu um arquivo

    $novaFoto = null;
    if ($erro === '' && $foto && $foto['error'] !== UPLOAD_ERR_NO_FILE) {
        $tiposFoto = ['image/png' => 'png', 'image/jpeg' => 'jpg'];

        if ($foto['error'] !== UPLOAD_ERR_OK || $foto['size'] > 5 * 1024 * 1024) {
            $erro = 'Erro ao enviar a foto. Ela deve ter até 5 MB.';
        } else {
            $tipoReal = mime_content_type($foto['tmp_name']);

            if (!isset($tiposFoto[$tipoReal])) {
                $erro = 'A foto precisa ser PNG ou JPG.';
            } else {
                $pasta = __DIR__ . '/uploads/perfis/';
                if (!is_dir($pasta)) {
                    mkdir($pasta, 0775, true);
                }
                $nomeArquivo = 'perfil_' . $usuarioId . '_' . bin2hex(random_bytes(8)) . '.' . $tiposFoto[$tipoReal];

                if (move_uploaded_file($foto['tmp_name'], $pasta . $nomeArquivo)) {
                    $novaFoto = 'uploads/perfis/' . $nomeArquivo;
                } else {
                    $erro = 'Não foi possível salvar a foto. Tente novamente.';
                }
            }
        }
    }

    if ($erro === '') {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE usuarios SET nome = :nome WHERE id = :id");
        $stmt->execute([':nome' => $nome, ':id' => $usuarioId]);

        
        $stmt = $pdo->prepare(
            "INSERT INTO perfil_artista (usuario_id, descricao, redes_sociais, email_contato, foto_perfil)
             VALUES (:usuario, :descricao, :instagram, :email, :foto)
             ON DUPLICATE KEY UPDATE
                descricao     = VALUES(descricao),
                redes_sociais = VALUES(redes_sociais),
                email_contato = VALUES(email_contato),
                foto_perfil   = VALUES(foto_perfil)"
        );
        $stmt->execute([
            ':usuario'   => $usuarioId,
            ':descricao' => $descricao !== '' ? $descricao : null,
            ':instagram' => $instagram !== '' ? $instagram : null,
            ':email'     => $emailContato !== '' ? $emailContato : null,
            ':foto'      => $novaFoto ?? $fotoAtual,
        ]);

        $pdo->commit();

        // apaga a foto antiga do servidor, se foi trocada
        if ($novaFoto && $fotoAtual && is_file(__DIR__ . '/' . $fotoAtual)) {
            unlink(__DIR__ . '/' . $fotoAtual);
        }

        $_SESSION['usuario_nome'] = $nome;

        header('Location: galeria.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="conteudo_principal">
        <section class="caixa_formulario">
            <h2 class="titulo_formulario">Editar Perfil de Artista</h2>

            <?php if ($erro !== ''): ?>
                <p class="mensagem_erro"><?= e($erro) ?></p>
            <?php endif; ?>

            <form class="formulario" action="editperfil.php" method="POST" enctype="multipart/form-data">
                <div class="grupo_campo">
                    <label for="nome_artista" class="rotulo_campo">Nome de Exibição / Artístico</label>
                    <input type="text" id="nome_artista" name="nome" class="campo_input" maxlength="100" value="<?= e($nome) ?>" required>
                </div>

                <div class="grupo_campo">
                    <label for="foto_perfil" class="rotulo_campo">Alterar Foto de Perfil (PNG ou JPG, até 5 MB)</label>
                    <?php if ($fotoAtual): ?>
                        <img src="<?= e($fotoAtual) ?>" alt="Foto atual" class="foto_perfil_preview">
                    <?php endif; ?>
                    <input type="file" id="foto_perfil" name="foto_perfil" accept="image/png, image/jpeg" class="campo_input_file">
                </div>

                <div class="grupo_campo">
                    <label for="bio_artista" class="rotulo_campo">Sobre Você</label>
                    <textarea id="bio_artista" name="descricao" class="campo_textarea" rows="4" placeholder="Descreva sua trajetória ou estilo"><?= e($descricao) ?></textarea>
                </div>

                <div class="grupo_campo">
                    <label for="instagram" class="rotulo_campo">Instagram</label>
                    <input type="text" id="instagram" name="instagram" class="campo_input" placeholder="@seuusuario" value="<?= $instagram !== '' ? '@' . e($instagram) : '' ?>">
                </div>

                <div class="grupo_campo">
                    <label for="email_contato" class="rotulo_campo">E-mail para contato</label>
                    <input type="email" id="email_contato" name="email_contato" class="campo_input" placeholder="contato@exemplo.com" value="<?= e($emailContato) ?>">
                </div>

                <div class="botoes_formulario">
                    <a href="galeria.php" class="btn_secundario">Cancelar</a>
                    <button type="submit" class="botao_padrao">Salvar Alterações</button>
                </div>
            </form>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>