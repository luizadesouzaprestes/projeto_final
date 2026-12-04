<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$logado = isset($_SESSION['usuario_id']);
$tipoConta = $_SESSION['tipo_conta'] ?? '';
?>

<header>
    <!-- nome do acervo (troque por uma <img> quando tiver o logo) -->
    <div class="logo">
        <a href="index.php" class="logo_texto">Acervo <span>Totem</span></a>
    </div>

    <!-- campo de pesquisa -->
    <form class="pesquisa" action="pesquisa.php" method="GET">
        <input type="search" name="q" placeholder="Pesquisar arte/artista" class="campo_pesquisa"
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
        <button type="submit" class="botao_padrao">Pesquisar</button>
    </form>

    <!-- menuzinho lateral -->
    <div class="menu">
        <button type="button" class="botao_menu">
            <img src="icones/botao_menu.svg" alt="Menu" class="icone_menu">
        </button>

        <ul class="lista_menu" id="lista_menu">
            <?php if (!$logado): ?>
                <li class="opcao_menu">
                    <a class="link_menu" href="entrar.php">
                        <img src="icones/icone_menu_entrar.svg" class="icone_opcao_menu" alt="">Entrar
                    </a>
                </li>
            <?php elseif ($tipoConta === 'artista'): ?>
                <li class="opcao_menu">
                    <a class="link_menu" href="galeria.php">
                        <img src="icones/icone_menu_galeria.svg" class="icone_opcao_menu" alt="">Minha Galeria
                    </a>
                </li>
                <li class="opcao_menu">
                    <a class="link_menu" href="cadastro_obra.php">
                        Cadastrar Obra
                    </a>
                </li>
            <?php else: ?>
                <li class="opcao_menu">
                    <a class="link_menu" href="minhas_interacoes.php">
                        <img src="icones/icon_coracao.svg" class="icone_opcao_menu" alt="">Minhas Interações
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($logado): ?>
                <li class="opcao_menu">
                    <a class="link_menu" href="sair.php">
                        <img src="icones/icone_menu_sair.svg" class="icone_opcao_menu" alt="">Sair
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</header>