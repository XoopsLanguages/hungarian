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
A varázsló minden lépést a webhely jelenlegi állapotához képest ellenőriz, ezért egy korábbi verzió lépésének is lehet még elvégzendő munkája.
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

// ---- scaffolded for [hungarian] from english/upgrade/language/english/welcome.php ----
define('_XOOPS_UPGRADE_BACKUP_CONFIRM', 'Van naprakész biztonsági mentésem az adatbázisról, a mainfile.php fájlról és az xoops_data mappáról, és tudom, hogyan kell visszaállítani.');
define('_XOOPS_UPGRADE_BACKUP_REQUIRED', 'A javítások helyben módosítják az adatbázist és a fájlokat, és innen nem vonhatók vissza. Először készítsen biztonsági mentést, majd a folytatáshoz jelölje be az alábbi négyzetet.');
