<?php
// recebe os cliques as curtidas
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';

// só aceita envio por formulário
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// não logado vai para o login; artista volta para a home
exigirVisitante();

$obraId  = (int) ($_POST['obra_id'] ?? 0);
$tipo    = $_POST['tipo'] ?? '';
$voltar  = $_POST['voltar'] ?? 'index.php';

// só aceita páginas do próprio site
if (!preg_match('/^[a-z_]+\.php(\?[a-zA-Z0-9_=&]*)?$/', $voltar)) {
    $voltar = 'index.php';
}

$tiposPermitidos = ['curtida', 'favorito'];

// confere se a obra existe
$stmt = $pdo->prepare("SELECT id FROM obras WHERE id = :id");
$stmt->execute([':id' => $obraId]);

if (in_array($tipo, $tiposPermitidos, true) && $stmt->fetch()) {
    $dados = [
        ':usuario' => $_SESSION['usuario_id'],
        ':obra'    => $obraId,
        ':tipo'    => $tipo,
    ];

    $stmt = $pdo->prepare(
        "SELECT id FROM interacoes
          WHERE usuario_id = :usuario AND obra_id = :obra AND tipo_interacao = :tipo"
    );
    $stmt->execute($dados);
    $existente = $stmt->fetch();

    if ($existente) {
        // já tinha curtido/favoritado, remove
        $stmt = $pdo->prepare("DELETE FROM interacoes WHERE id = :id");
        $stmt->execute([':id' => $existente['id']]);
    } else {
        // ainda não tinha, adicciona
        $stmt = $pdo->prepare(
            "INSERT INTO interacoes (usuario_id, obra_id, tipo_interacao)
             VALUES (:usuario, :obra, :tipo)"
        );
        $stmt->execute($dados);
    }
}

header('Location: ' . $voltar);
exit;