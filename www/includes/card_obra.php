<?php
// card de uma obra, para reutilizar
?>
<div class="card_obra">
    <a href="detalhes_obra.php?id=<?= $obra['id'] ?>" class="link_obra estilo-<?= e($obra['estilo_exposicao']) ?>">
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
        
        <div class="acoes_card">
            <?php if (!empty($mostrarEditar)): ?>
                <a href="editar_obra.php?id=<?= $obra['id'] ?>" class="btn_editar_obra" title="Editar obra">
                    <img src="icones/icon_editar.svg" alt="Editar obra">
                </a>
            <?php endif; ?>

            <?php include 'includes/botao_curtir.php'; ?>
        </div>
    </div>
</div>