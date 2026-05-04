<?php

// _LANGCODE: hu
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define(
    '_XOOPS_UPGRADE_WELCOME',
    <<<'EOT'
<h2>XOOPS Frissítő</h2>

<p>
<em>Frissítés</em> megvizsgálja ezt a XOOPS telepítést, és alkalmazza a szükséges javításokat, hogy kompatibilis legyen 
az új XOOPS kóddal. A javítások tartalmazhatnak adatbázis-módosításokat, új alapértelmezett beállítások hozzáadását
konfigurációs elemek, fájl- és adatfrissítések stb.
<p>
Minden javítás után a frissítő jelenti az állapotot, és várja a bevitel folytatását. A
a frissítés végén a vezérlés a rendszermodul frissítési funkciójára száll át.

<div class="alert alert-warning">
A frissítés befejezése után ne felejtse el:
<ul class="fa-ul">
 <li><span class="fa-li fa-solid fa-folder-open"></span> törölje a frissítési mappát</li>
 <li><span class="fa-li fa-solid fa-arrows-rotate"></span> frissítse a megváltozott modulokat</li>
</div>

EOT,
);
