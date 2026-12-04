<?php

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}

function classesExposicao(string $estilo): string
{
    if (str_starts_with($estilo, 'moldura')) {
        return 'moldura-classica ' . $estilo;
    }
    if (str_starts_with($estilo, 'totem')) {
        return 'totem-exposicao ' . $estilo;
    }
    return 'borda-branca';
}



function paginaAtual(): string
{
    $pagina = ltrim($_SERVER['REQUEST_URI'] ?? '', '/');
    return $pagina !== '' ? $pagina : 'index.php';
}


// formas de exposição que o artista pode escolher (valor salvo no banco => texto do card)
function estilosExposicao(): array
{
    return [
        'borda-branca' => 'Sem Moldura',
        'moldura-1'    => 'Moldura de Renda',
        'moldura-2'    => 'Moldura de Madeira',
        'totem-1'      => 'Vitrine de Vidro',
        'totem-2'      => 'Pedestal de Madeira',
    ];
}