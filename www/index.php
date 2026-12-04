<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

// 8 obras mais curtidas (em caso de empate, as mais recentes primeiro)
$stmt = $pdo->prepare(
    "SELECT o.id, o.titulo, o.imagem_url, o.artista_id, u.nome AS nome_artista,
            (SELECT COUNT(*) FROM interacoes i
              WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida') AS total_curtidas,
            EXISTS (SELECT 1 FROM interacoes i
                     WHERE i.obra_id = o.id AND i.tipo_interacao = 'curtida'
                       AND i.usuario_id = :usuario) AS curtiu
       FROM obras o
       JOIN usuarios u ON u.id = o.artista_id
      ORDER BY total_curtidas DESC, o.data_criacao DESC
      LIMIT 8"
);
// id de quem está logado (0 = ninguém), para saber se ele já curtiu cada obra
$stmt->execute([':usuario' => $_SESSION['usuario_id'] ?? 0]);
$destaques = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo Totem</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body>

<?php include 'includes/header.php'; ?>

<main class="conteudo_principal pagina_inicial">

    <!-- TOPO DIVIDIDO: obra na renda | frase | título gigante por baixo -->
    <section class="hero">
        <div class="hero_obra">
            <span class="etiqueta hero_legenda">Obra conceitual</span>
            <!-- a imagem desta obra é trocada no style.css (variável --imagem-hero) -->
            <div class="quadro_renda" role="img" aria-label="Obra em destaque emoldurada em renda"></div>
        </div>

        <div class="hero_chamada fundo_nevoa">
            <p class="hero_frase">Arte independente com <em>história</em> e ponto de vista.</p>
            <a href="#destaques" class="link_sublinhado">explorar o acervo</a>
        </div>

        <h1 class="hero_titulo">Acervo Totem</h1>
    </section>

    <!-- OBRAS EM DESTAQUE -->
    <section class="destaques secao_home" id="destaques">
        <div class="cabecalho_secao">
            <div>
                <span class="etiqueta">01 — Em exposição</span>
                <h2 class="titulo_destaques">Obras em destaque</h2>
                <p class="texto_mono">As obras mais queridas do acervo neste momento. Não sabe por onde começar? Comece por aqui.</p>
            </div>
        </div>

        <?php if (empty($destaques)): ?>
            <div class="estado_vazio">
                <p class="titulo_estado">As paredes ainda estão vazias</p>
                <p>As primeiras obras chegam em breve. É artista e tem um convite?
                    <a href="cadastro_usuario.php" class="link_artista">Monte sua galeria</a>.</p>
            </div>
        <?php else: ?>
            <div class="grid_galeria">
                <?php
                $mostrarArtista = true;
                foreach ($destaques as $obra) {
                    include 'includes/card_obra.php';
                }
                ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- SLIDE DE APRESENTAÇÃO: texto escuro + imagem conceitual -->
    <section class="slide_conceito">
        <div class="slide_texto">
            <span class="slide_manuscrito">Acervo Totem</span>
            <h2 class="slide_titulo">Um museu para o que os algoritmos esquecem</h2>
            <p>
                Artistas independentes sofrem com a falta de espaços para expor e com redes sociais
                que enterram seus trabalhos. Aqui, o navegador vira uma sala de exposição: cada obra
                ganha moldura, pedestal e o tempo de ser olhada com calma.
            </p>
            <a href="cadastro_usuario.php" class="btn_secundario btn_claro">Quero expor</a>
        </div>
        <!-- a imagem é trocada no style.css (variável --imagem-slide) -->
        <div class="slide_imagem" role="img" aria-label="Obra conceitual em tons de cinza"></div>
    </section>

    <!-- COMO FUNCIONA: os 3 papéis do sistema -->
    <section class="como_funciona secao_home">
        <div class="cabecalho_secao">
            <div>
                <span class="etiqueta">02 — Como funciona</span>
                <h2 class="titulo_destaques">Três formas de participar</h2>
            </div>
        </div>

        <div class="grid_papeis">
            <article class="card_papel">
                <span class="numero_papel">i.</span>
                <h3>Visitante</h3>
                <span class="etiqueta">Sem cadastro</span>
                <p>Passeie pelas galerias, veja as obras ambientadas e conheça a história de cada artista.</p>
            </article>

            <article class="card_papel">
                <span class="numero_papel">ii.</span>
                <h3>Apreciador</h3>
                <span class="etiqueta">Conta de visitante</span>
                <p>Curta suas obras favoritas, guarde tudo em "Minhas Interações" e fale direto com o artista pelo Instagram ou e-mail.</p>
            </article>

            <article class="card_papel">
                <span class="numero_papel">iii.</span>
                <h3>Expositor</h3>
                <span class="etiqueta">Conta de artista · por convite</span>
                <p>Monte sua galeria e escolha como cada obra será exposta: na moldura de renda, na de madeira, numa vitrine ou num pedestal.</p>
            </article>
        </div>
    </section>

    <!-- MANIFESTO -->
    <section class="manifesto fundo_nevoa">
        <p class="manifesto_texto">
            Toda obra merece uma parede, um pedestal e alguém que pare para olhar.
            <em>Aqui, a arte não precisa disputar com o algoritmo.</em>
        </p>
        <span class="etiqueta">Curadoria por convite · ONGs e coletivos culturais</span>
    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>
