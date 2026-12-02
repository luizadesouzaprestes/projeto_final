<?php
// botão de curtir, precisa de $obra com: id, total_curtidas
?>



<?php if (tipoConta() === 'visitante'): ?>

    <!-- visitante logado: botão que curte/descurte -->
    <form action="interagir.php" method="POST" class="form_interacao">
        <input type="hidden" name="obra_id" value="<?= $obra['id'] ?>">
        <input type="hidden" name="tipo" value="curtida">
        <input type="hidden" name="voltar" value="<?= e(paginaAtual()) ?>">
        <button type="submit" class="btn_curtir <?= $obra['curtiu'] ? 'curtido' : '' ?>"
                title="<?= $obra['curtiu'] ? 'Descurtir' : 'Curtir' ?>">
            <img src="icones/icon_coracao.svg" alt="Curtir" class="icone_curtir">
            <span class="contador_curtidas"><?= $obra['total_curtidas'] ?></span>
        </button>
    </form>

<?php elseif (!usuarioLogado()): ?>

    <!-- anônimo: leva para o login -->
    <a href="entrar.php" class="btn_curtir" title="Entre para curtir">
        <img src="icones/icon_coracao.svg" alt="Curtir" class="icone_curtir">
        <span class="contador_curtidas"><?= $obra['total_curtidas'] ?></span>
    </a>

<?php else: ?>

    <!-- artista: só vê a quantidade -->
    <span class="btn_curtir" title="Curtidas">
        <img src="icones/icon_coracao.svg" alt="Curtidas" class="icone_curtir">
        <span class="contador_curtidas"><?= $obra['total_curtidas'] ?></span>
    </span>

<?php endif; ?>