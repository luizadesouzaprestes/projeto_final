<?php
// controle de acesso

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuarioLogado(): bool
{
    return isset($_SESSION['usuario_id']);
}

function tipoConta(): string
{
    return $_SESSION['tipo_conta'] ?? '';
}

// qualquer usuário logado (artista ou visitante)
function exigirLogin(): void
{
    if (!usuarioLogado()) {
        header('Location: entrar.php');
        exit;
    }
}

// somente artistas (expositores)
function exigirArtista(): void
{
    exigirLogin();
    if (tipoConta() !== 'artista') {
        header('Location: index.php');
        exit;
    }
}

// somente visitantes (apreciadores)
function exigirVisitante(): void
{
    exigirLogin();
    if (tipoConta() !== 'visitante') {
        header('Location: index.php');
        exit;
    }
}

// para login e cadastro: quem já está logado não precisa ver essas telas
function redirecionarSeLogado(): void
{
    if (usuarioLogado()) {
        header('Location: index.php');
        exit;
    }
}