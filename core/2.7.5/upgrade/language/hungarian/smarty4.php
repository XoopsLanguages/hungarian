<?php

// _LANGCODE: hu
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY4_MIGRATION', 'XOOPS Smarty4 migráció');

define('_XOOPS_SMARTY4_SCANNER_RESULTS', 'Szkenner eredmények');
define('_XOOPS_SMARTY4_SCANNER_RUN', 'Futtassa a keresést');
define('_XOOPS_SMARTY4_SCANNER_END', 'Lépjen ki a szkennerből');
define('_XOOPS_SMARTY4_SCANNER_RULE', 'Szabály');
define('_XOOPS_SMARTY4_SCANNER_MATCH', 'Egyezés');
define('_XOOPS_SMARTY4_SCANNER_FILE', 'Fájl');
define('_XOOPS_SMARTY4_SCANNER_FIXED', 'Fix Count');
define('_XOOPS_SMARTY4_SCANNER_MANUAL_REVIEW', 'Kézi ellenőrzés szükséges');
define('_XOOPS_SMARTY4_SCANNER_AUTOFIX', 'Automatikusan javítható: a foreach elemváltozó átnevezésre kerül a "_item" hozzáfűzésével (például a "foo" "foo_item" lesz).');
define('_XOOPS_SMARTY4_SCANNER_NOT_WRITABLE', 'Nem írható');

define('_XOOPS_SMARTY4_RESCAN_OPTIONS', 'Újrakeresési beállítások');

define('_XOOPS_SMARTY4_FIX_BUTTON', 'Kattintson az alábbi "Igen" jelölőnégyzetre, majd kattintson a Vizsgálat futtatása gombra, hogy megpróbálja automatikusan kijavítani a talált problémákat.');
define('_XOOPS_SMARTY4_SCANNER_MARK_COMPLETE', 'Jelölje meg befejezettnek');

define('_XOOPS_SMARTY4_TEMPLATE_DIR', 'Sablonkönyvtár (opcionális)');
define('_XOOPS_SMARTY4_TEMPLATE_EXT', 'Sablonkiterjesztés (opcionális)');


define(
    '_XOOPS_SMARTY4_SCANNER_OFFER',
    <<<'EOT'
<h3>A XOOPS 2.7.0 jelentős változást vezet be: Smarty 4</h3>

<p>Sajnos ez a változás megzavarhat néhány régebbi témát. Ezért, mielőtt folytatná a frissítést, kérjük, kövesse az alábbi lépéseket:

<li>Futtassa a preflight.php programot az elavult témák vagy modulsablonok ellenőrzéséhez.</li>
<li>Ha bármilyen problémát észlel, olvassa el ezt a dokumentumot, hogy megértse a szükséges módosításokat, mielőtt folytatná a frissítést.</li>
<li>A szükséges módosítások elvégzése után futtassa újra a preflight.php programot.</li>
<li>Ha nincs több probléma, megkezdheti a frissítési folyamatot.</li>
</p>
EOT,
);
