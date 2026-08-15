<?php

use Illuminate\Support\Str;

if (! function_exists('svg_main')) {
    function svg_main(string $cote): string
    {
        $doigtsDroite = [
            ['nom' => 'pouce', 'hauteur' => 60, 'decalageY' => 40],
            ['nom' => 'index', 'hauteur' => 85, 'decalageY' => 0],
            ['nom' => 'majeur', 'hauteur' => 95, 'decalageY' => -8],
            ['nom' => 'annulaire', 'hauteur' => 88, 'decalageY' => -2],
            ['nom' => 'auriculaire', 'hauteur' => 68, 'decalageY' => 14],
        ];
        $doigtsGauche = array_reverse($doigtsDroite);

        $doigts = $cote === 'gauche' ? $doigtsGauche : $doigtsDroite;

        $largeurDoigt = 22;
        $espacement = 8;
        $largeurTotale = count($doigts) * $largeurDoigt + (count($doigts) - 1) * $espacement;
        $xDepart = (160 - $largeurTotale) / 2;

        $svgDoigts = '';
        $x = $xDepart;
        foreach ($doigts as $doigt) {
            $yPalmeTop = 90;
            $y = $yPalmeTop - $doigt['hauteur'] + $doigt['decalageY'];
            $svgDoigts .= sprintf(
                '<rect class="doigt-svg" data-main="%s" data-doigt="%s" x="%.1f" y="%.1f" width="%d" height="%d" rx="10" fill="#cbd5e1" />',
                $cote, $doigt['nom'], $x, $y, $largeurDoigt, $doigt['hauteur']
            );
            $x += $largeurDoigt + $espacement;
        }

        $idPaume = 'paume-'.$cote.'-'.Str::random(4);

        return <<<SVG
        <svg width="160" height="200" viewBox="0 0 160 200" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="88" width="120" height="90" rx="26" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="2" id="{$idPaume}" />
            {$svgDoigts}
        </svg>
        SVG;
    }
}
