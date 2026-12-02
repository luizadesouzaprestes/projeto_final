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