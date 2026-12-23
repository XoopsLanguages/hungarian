<?php
/**
 * @copyright    2000-2026 XOOPS Project https://xoops.org/
 * @license      GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author       XOOPS Development Team
 * _LANGCODE    en
 * _CHARSET     UTF-8
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//2.7.0

// Navigation
define('_AM_SYSTEM_MENUS_NAV_MAIN', 'Menükezelő');
define('_AM_SYSTEM_MENUS_NAV_BACK', 'Vissza a menülistához');
define('_AM_SYSTEM_MENUS_NAV_CATEGORY', 'Kategórianézet');
define('_AM_SYSTEM_MENUS_NAV_TIPS', '<strong>Tippek:</strong><ul><li>Használjon nyelvi konstansokat (pl. MENUS_HOME) címként, hogy lefordíthatók legyenek.</li><li>Hozzon létre egy egyéni menus.php fájlt a nyelvi mappájában a konstansok értékeinek felülírásához.</li><li>Az elemek sorrendje húzással módosítható. A beágyazás legfeljebb 3 szint mélységig támogatott.</li></ul>');

// Common
define('_AM_SYSTEM_MENUS_ACTIVE', 'Aktív');
define('_AM_SYSTEM_MENUS_ACTIVE_YES', 'Engedélyezve');
define('_AM_SYSTEM_MENUS_ACTIVE_NO', 'Letiltva');
define('_AM_SYSTEM_MENUS_SAVED', 'Sikeresen elmentve');
define('_AM_SYSTEM_MENUS_DELETED', 'Sikeresen törölve');
define('_AM_SYSTEM_MENUS_ORDER_SAVED', 'A sorrend elmentve');
define('_AM_SYSTEM_MENUS_LISTCAT', 'Kategóriák listázása');
define('_AM_SYSTEM_MENUS_LISTITEM', 'Elemek listázása');

// Category
define('_AM_SYSTEM_MENUS_ADDCAT', 'Kategória hozzáadása');
define('_AM_SYSTEM_MENUS_EDITCAT', 'Kategória szerkesztése');
define('_AM_SYSTEM_MENUS_DELCAT', 'Kategória törlése');
define('_AM_SYSTEM_MENUS_CATTITLE', 'Kategória címe');
define('_AM_SYSTEM_MENUS_CATTITLE_DESC', 'Itt megadható egy nyelvi konstans neve (pl. MENUS_HOME), hogy a felirat fordítható legyen.');
define('_AM_SYSTEM_MENUS_CATPREFIX', 'Előtag (HTML)');
define('_AM_SYSTEM_MENUS_CATPREFIX_DESC', 'Opcionális jelölés, amely a kategória címe előtt jelenik meg, például egy Font Awesome ikon.');
define('_AM_SYSTEM_MENUS_CATSUFFIX', 'Utótag (HTML)');
define('_AM_SYSTEM_MENUS_CATSUFFIX_DESC', 'Opcionális jelölés, amely a kategória címe után jelenik meg.');
define('_AM_SYSTEM_MENUS_CATURL', 'URL');
define('_AM_SYSTEM_MENUS_CATURL_DESC', 'Maga a kategória hivatkozása, például „index.php” vagy abszolút URL.');
define('_AM_SYSTEM_MENUS_CATTARGET', 'Hivatkozás célja');
define('_AM_SYSTEM_MENUS_CATPOSITION', 'Pozíció');
define('_AM_SYSTEM_MENUS_DELCAT_CONFIRM', 'Biztosan törli a(z) „%s” kategóriát és az összes elemét?');

// Item
define('_AM_SYSTEM_MENUS_ADDITEM', 'Elem hozzáadása');
define('_AM_SYSTEM_MENUS_EDITITEM', 'Elem szerkesztése');
define('_AM_SYSTEM_MENUS_DELITEM', 'Elem törlése');
define('_AM_SYSTEM_MENUS_ITEMTITLE', 'Elem címe');
define('_AM_SYSTEM_MENUS_ITEMTITLE_DESC', 'Itt megadható egy nyelvi konstans neve, hogy a felirat fordítható legyen.');
define('_AM_SYSTEM_MENUS_ITEMPREFIX', 'Előtag (HTML)');
define('_AM_SYSTEM_MENUS_ITEMPREFIX_DESC', 'Opcionális jelölés, amely az elem címe előtt jelenik meg, például egy Font Awesome ikon.');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX', 'Utótag (HTML)');
define('_AM_SYSTEM_MENUS_ITEMSUFFIX_DESC', 'Opcionális jelölés, amely az elem címe után jelenik meg. Támogatja a <{xoInboxCount}> helyőrzőt.');
define('_AM_SYSTEM_MENUS_ITEMURL', 'URL');
define('_AM_SYSTEM_MENUS_ITEMTARGET', 'Hivatkozás célja');
define('_AM_SYSTEM_MENUS_ITEMPOSITION', 'Pozíció');
define('_AM_SYSTEM_MENUS_ITEMPARENT', 'Szülőelem');
define('_AM_SYSTEM_MENUS_ITEMCATEGORY', 'Kategória');
define('_AM_SYSTEM_MENUS_DELITEM_CONFIRM', 'Biztosan törli a(z) „%s” elemet és az alelemeit?');

// Target options
define('_AM_SYSTEM_MENUS_TARGET_SELF', 'Ugyanabban az ablakban');
define('_AM_SYSTEM_MENUS_TARGET_BLANK', 'Új ablakban');

// Permissions
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY', 'Ezt a kategóriát látó csoportok');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_CATEGORY_DESC', 'A felhasználóknak hozzáféréssel kell rendelkezniük a kategóriához, mielőtt annak bármelyik eleme láthatóvá válna.');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM', 'Ezt az elemet látó csoportok');
define('_AM_SYSTEM_MENUS_PERMISSION_VIEW_ITEM_DESC', 'Az elemek jogosultságait a szülőkategória jogosultsága után ellenőrzi a rendszer.');

// Errors
define('_AM_SYSTEM_MENUS_ERROR_PERMISSIONS', 'A menüváltoztatások el lettek mentve, de a csoportjogosultságokat nem sikerült elmenteni. Ellenőrizze, mely csoportok férhetnek hozzá.');
define('_AM_SYSTEM_MENUS_ERROR_CATNOTFOUND', 'A kategória nem található');
define('_AM_SYSTEM_MENUS_ERROR_CATPROTECTED', 'Védett kategória nem törölhető');
define('_AM_SYSTEM_MENUS_ERROR_CATINACTIVE', 'Nem aktiválható: a kategória inaktív');
define('_AM_SYSTEM_MENUS_ERROR_ITEMNOTFOUND', 'Az elem nem található');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPROTECTED', 'Védett elem nem törölhető');
define('_AM_SYSTEM_MENUS_ERROR_ITEMPARENT', 'Érvénytelen szülőelem lett kiválasztva');
define('_AM_SYSTEM_MENUS_ERROR_ITEMCYCLE', 'A szülő nem állítható be: körkörös hivatkozást hozna létre');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDEPTH', 'A maximális beágyazási mélység (3 szint) túllépve');
define('_AM_SYSTEM_MENUS_ERROR_PARENTINACTIVE', 'Nem aktiválható: a szülőelem inaktív');
define('_AM_SYSTEM_MENUS_ERROR_NOITEMS', 'Ebben a kategóriában nincsenek almenüelemek.');
define('_AM_SYSTEM_MENUS_ERROR_ITEMEDIT', 'Szerkesztés előtt engedélyezze ezt az elemet');
define('_AM_SYSTEM_MENUS_ERROR_ITEMDISABLE', 'Törlés előtt engedélyezze ezt az elemet');
// The front-end MENUS_* labels live in language/<lang>/menus/menus.php.
