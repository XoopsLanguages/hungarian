<?php
/**
 * Messages logged by the 2.7.3 to 2.7.4 upgrade patch (upd_2.7.3-to-2.7.4/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: user2fatable
define('_XOOPS_UPGRADE_274_2FA_TABLE_CHECK', 'Nem sikerült beolvasni az information_schema-t a user_2fa tábla ellenőrzéséhez');
define('_XOOPS_UPGRADE_274_2FA_TABLE_NOT_CREATED', 'Nem sikerült beolvasni az information_schema-t; a user_2fa tábla nem lett létrehozva');

// Task: twofactormode
define('_XOOPS_UPGRADE_274_MODE_CHECK', 'Nem sikerült beolvasni a config táblát a twofactor_mode beállítás ellenőrzéséhez');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_CHECK', 'Nem sikerült beolvasni a configoption táblát a twofactor_mode beállítás lehetőségeinek ellenőrzéséhez');
define('_XOOPS_UPGRADE_274_MODE_NOT_INSERTED', 'Nem sikerült beolvasni a config táblát; a twofactor_mode beállítás nem lett beszúrva');
define('_XOOPS_UPGRADE_274_MODE_NOT_FOUND', 'A twofactor_mode beállítás sora nem található a beszúrás után');
define('_XOOPS_UPGRADE_274_MODE_OPTIONS_NOT_INSERTED', 'Nem sikerült beolvasni a configoption táblát; a twofactor_mode lehetőségei nem lettek beszúrva');

// Task: emoticons
define('_XOOPS_UPGRADE_274_EMOTICONS_CHECK', 'Nem sikerült beolvasni a smiles táblát az SCEditor hangulatjeleinek ellenőrzéséhez');

// Task: editorprefs
define('_XOOPS_UPGRADE_274_EDITORS_CHECK', 'A Szerkesztők beállításait nem sikerült ellenőrizni');
define('_XOOPS_UPGRADE_274_EDITORS_NOT_INSERTED', 'A Szerkesztők beállításai nem lettek beszúrva');
// %s is the preference name
define('_XOOPS_UPGRADE_274_EDITORS_OPTION_PARENT', 'A(z) %s beállítás nem található a lehetőségeihez');
// %d is the preference category ID
define('_XOOPS_UPGRADE_274_EDITORS_CATEGORY_TAKEN', 'A(z) %d beállításkategóriát már egy másik kategória használja; a Szerkesztők beállításainak erre az azonosítóra van szükségük');

// Migration locks; %s is the task being locked (twofactor_mode, emoticons, editorprefs)
define('_XOOPS_UPGRADE_274_LOCK_ACQUIRE', 'Nem sikerült megszerezni a(z) %s migrációs zárat; próbálja újra a frissítést');
define('_XOOPS_UPGRADE_274_LOCK_RELEASE', 'Nem sikerült feloldani a(z) %s migrációs zárat');
