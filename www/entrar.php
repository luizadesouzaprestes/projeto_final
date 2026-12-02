<?php
    require_once 'includes/autentica.php';
    redirecionarSeLogado();
    require_once 'includes/conexao.php';

    $erro = '';
    $email = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($email === '' || $senha === '') {
            $erro = 'Preencha email e senha.';
        } else {
            $stmt = $pdo->prepare("SELECT id, nome, email, senha, tipo_conta FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['tipo_conta'] = $usuario['tipo_conta'];

                header('Location: index.php');
                exit;
            } else {
                $erro = 'Email ou senha incorretos.';
            }
        }
    }
    ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main class="conteudo_principal">
    <section class="caixa_formulario">
        <h2 class="titulo_formulario">Login</h2>

        <?php if ($erro !== ''): ?>
            <div class="mensagem_erro" id="mensagem_erro_login">
                <?php echo htmlspecialchars($erro); ?>
            </div>
        <?php endif; ?>
        
        <form class="formulario" action="entrar.php" method="POST">
            <div class="grupo_campo">
                <label for="email_login" class="rotulo_campo">Email:</label>
                <input type="email" id="email_login" name="email" value="<?php echo htmlspecialchars($email); ?>" class="campo_input" placeholder="seuemail@exemplo.com" required>
            </div>

            <div class="grupo_campo">
                <label for="senha_login" class="rotulo_campo">Senha:</label>
                <input type="password" id="senha_login" name="senha" class="campo_input" placeholder="••••••••" required>
            </div>


            <div class="acoes_formulario">
                <a href="cadastro_usuario.php" class="botao_pesquisa btn_secundario">Não possuo conta / fazer cadastro</a>
                <button type="submit" class="botao_padrao">Entrar</button>
            </div>
        </form>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
    
</body>
</html>