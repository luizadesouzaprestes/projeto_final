<?php
// card das obras pra reutitlizarr
<div class="card_obra">
    <a href="detalhes_obra.php?id=<?= $obra['id'] ?>" class="link_obra">
        <img src="<?= e($obra['imagem_url']) ?>" alt="<?= e($obra['titulo']) ?>" class="imagem_obra">
    </a>
    <div class="rodape_card">
        <div>
            <h2 class="nome_obra">
                <a href="detalhes_obra.php?id=<?= $obra['id'] ?>"><?= e($obra['titulo']) ?></a>
            </h2>
            <?php if (!empty($mostrarArtista)): ?>
                <a href="galeria.php?id=<?= $obra['artista_id'] ?>" class="link_artista"><?= e($obra['nome_artista']) ?></a>
            <?php endif; ?>
        </div>

        <span class="btn_curtir" title="Curtidas">
            <img src="icones/icon_coracao.svg" alt="Curtidas" class="icone_curtir">
            <span class="contador_curtidas"><?= $obra['total_curtidas'] ?></span>
        </span>
    </div>
</div>