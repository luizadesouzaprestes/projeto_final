<?php
// exclui uma obra do artista logado
require_once 'includes/autentica.php';
exigirArtista();
require_once 'includes/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: galeria.php');
    exit;
}

$obraId = (int) ($_POST['obra_id'] ?? 0);

// só encontra a obra se ela for do artista logado
$stmt = $pdo->prepare("SELECT imagem_url FROM obras WHERE id = :id AND artista_id = :artista");
$stmt->execute([':id' => $obraId, ':artista' => $_SESSION['usuario_id']]);
$obra = $stmt->fetch();

if ($obra) {
    // as curtidas dessa obra são apagadas junto (ON DELETE CASCADE no banco)
    $stmt = $pdo->prepare("DELETE FROM obras WHERE id = :id");
    $stmt->execute([':id' => $obraId]);

    // apaga o arquivo da imagem do servidor
    $arquivo = __DIR__ . '/' . $obra['imagem_url'];
    if (is_file($arquivo)) {
        unlink($arquivo);
    }
}

header('Location: galeria.php');
exit;