<?php

// _LANGCODE: en
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('_XOOPS_SMARTY5_MIGRATION', 'XOOPS Smarty 5 felkészültség');
define('_XOOPS_SMARTY5_BADTOKEN', 'A biztonsági token nem egyezik — a kérés figyelmen kívül lett hagyva. Kérjük, olvassa be újra, és próbálja újra.');
define('_XOOPS_SMARTY5_SCAN_SKIPPED', 'Egyetlen sablon sem lett beolvasva — a könyvtár vagy a kiterjesztés érvénytelen volt. Semmi sem lett rögzítve; javítsa, és olvassa be újra.');

// --- Scanner report (Smarty5ScannerOutput) ---
define('_XOOPS_SMARTY5_SCANNER_RESULTS', 'Smarty 5 felkészültség — beolvasási eredmények');
define('_XOOPS_SMARTY5_SCANNER_RULE', 'Szabály');
define('_XOOPS_SMARTY5_SCANNER_TIER', 'Szint');
define('_XOOPS_SMARTY5_SCANNER_MATCH', 'Találat');
define('_XOOPS_SMARTY5_SCANNER_FILE', 'Fájl');
define('_XOOPS_SMARTY5_SCANNER_FIXED', 'Javítások száma');
define('_XOOPS_SMARTY5_SCANNER_NOT_WRITABLE', 'Nem írható — az automatikus javításhoz állítsa be a fájl jogosultságait.');

// Per-issue notes
define('_XOOPS_SMARTY5_NOTE_AUTOFIX', 'Előre kompatibilis — automatikusan javítható (érvényes Smarty 4 és 5 alatt is).');
define('_XOOPS_SMARTY5_NOTE_BLOCKER', 'Smarty 4 akadály — nem fordítható le. Helyezze a PHP-logikát a modul vezérlőjébe, és az eredményt adja át assign() segítségével, vagy regisztráljon egy bővítményt.');
define('_XOOPS_SMARTY5_NOTE_WARN', 'Lehetséges szó szerinti jelölés (pl. beágyazott JS/ASP) — ellenőrizze; nem javítja automatikusan.');
define('_XOOPS_SMARTY5_NOTE_MANUAL', 'A Smarty 5 előtt kézi átdolgozás szükséges — nem javítja automatikusan.');

// Readiness summary
define('_XOOPS_SMARTY5_SUMMARY', 'Smarty 5 felkészültségi összegzés');
define('_XOOPS_SMARTY5_SUMMARY_CHECKED', 'Ellenőrzött fájlok');
define('_XOOPS_SMARTY5_SUMMARY_BLOCKERS', 'Smarty 4 akadályok (javítandó)');
define('_XOOPS_SMARTY5_SUMMARY_AUTOFIX', 'Előre kompatibilis (automatikusan javítható)');
define('_XOOPS_SMARTY5_SUMMARY_MANUAL', 'Kézi átdolgozás (tervezze meg a Smarty 5-höz)');

// --- Repair report (Smarty5RepairOutput) ---
define('_XOOPS_SMARTY5_REPAIR_RESULTS', 'Smarty 5 felkészültség — elvégzett javítások');
define('_XOOPS_SMARTY5_REPAIR_BACKUP', 'Biztonsági mentés');

// --- Preflight form / scan modes ---
define('_XOOPS_SMARTY5_RESCAN_OPTIONS', 'Újraolvasási beállítások');
define('_XOOPS_SMARTY5_SCANNER_RUN', 'Beolvasás indítása');
define('_XOOPS_SMARTY5_SCANNER_END', 'Beolvasás befejezése / tovább');
define('_XOOPS_SMARTY5_SCAN_MODE', 'Beolvasási mód');
define('_XOOPS_SMARTY5_MODE_S4', 'Smarty 4 (3→4 előfeltételek)');
define('_XOOPS_SMARTY5_MODE_S5', 'Smarty 5 felkészültség');
define('_XOOPS_SMARTY5_MODE_BOTH', 'Mindkettő (ajánlott)');
define('_XOOPS_SMARTY5_FIX_BUTTON', 'Jelölje be az „Igen” lehetőséget, és indítsa a beolvasást az előre kompatibilis automatikus javítások (blokköröklés és date_format) alkalmazásához. A felhasználó által testreszabott sablonokról előbb biztonsági másolat készül *.preflight-bak néven.');

// --- Blocker gate ---
define('_XOOPS_SMARTY5_GATE_RUN_SCAN_FIRST', 'A frissítés folytatása előtt futtassa le a Smarty 5 felkészültségi beolvasást.');
define('_XOOPS_SMARTY5_GATE_BLOCKED', 'A frissítés nem indítható, amíg a sablonok olyan Smarty 4-gyel nem kompatibilis címkéket tartalmaznak, amelyek nem fognak megjelenni.');
define('_XOOPS_SMARTY5_GATE_BLOCKER_INTRO', 'A következő sablonok a Smarty 4-ben eltávolított &lt;{php}&gt; / &lt;{include_php}&gt; címkéket tartalmazzák:');
define('_XOOPS_SMARTY5_GATE_GUIDANCE', 'Helyezze a PHP-logikát a modul vezérlőjébe, és az eredményt adja át a sablonnak assign() segítségével, vagy regisztráljon egy Smarty-bővítményt. Ezután olvassa be újra.');
define('_XOOPS_SMARTY5_GATE_RESCAN', 'Újraolvasás');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_LABEL', 'Tudomásul veszem, hogy a fent felsorolt sablonok olyan Smarty 4-gyel nem kompatibilis címkéket tartalmaznak, amelyek nem fognak megjelenni, és mégis a folytatást választom.');
define('_XOOPS_SMARTY5_GATE_OVERRIDE_BUTTON', 'Folytatás az akadályok ellenére');
define('_XOOPS_SMARTY5_GATE_PROCEED', 'Nem található akadály — folytathatja a frissítést.');

// --- Scanner offer (welcome panel) ---
define(
    '_XOOPS_SMARTY5_SCANNER_OFFER',
    <<<'EOT'
<h3>Sablonok felkészítése a Smarty 5-re</h3>

<p>A XOOPS 2.7.x <strong>Smarty 4</strong> alatt fut. Ez a felkészültségi vizsgálat ma is működőképesen tartja webhelyét Smarty 4 alatt, miközben felkészíti egy jövőbeli Smarty 5 motorra, későbbi meglepetések nélkül:</p>
<ul>
<li>Az <strong>akadályok</strong> (<code>&lt;{php}&gt;</code>, <code>&lt;{include_php}&gt;</code>) pirossal jelennek meg — a frissítés megkezdése előtt el kell távolítani őket.</li>
<li>Az <strong>előre kompatibilis</strong> elemek (blokköröklés, <code>date_format</code>) kérésre automatikusan javíthatók — előbb biztonsági mentés készül, és a kimenet Smarty 4 alatt azonos marad.</li>
<li>A <strong>kézi átdolgozást</strong> igénylő elemek (<code>{insert}</code>, <code>{make_nocache}</code>, területi dátumformátumok, natív módosítók) jelentésként jelennek meg, hogy megtervezhesse őket — soha nem íródnak át csendben.</li>
</ul>
EOT,
);
