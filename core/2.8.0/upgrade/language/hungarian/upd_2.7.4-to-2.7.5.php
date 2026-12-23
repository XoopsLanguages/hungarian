<?php
/**
 * Messages logged by the 2.7.4 to 2.7.5 upgrade patch (upd_2.7.4-to-2.7.5/index.php).
 *
 * @copyright (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 */

// Task: datahtaccess; %s is the file, e.g. xoops_data/.htaccess
defined('_XOOPS_UPGRADE_275_HTACCESS_UPDATED') || define('_XOOPS_UPGRADE_275_HTACCESS_UPDATED', 'A(z) %s frissítve lett, hogy az Apache 2.4 megtagadja a hozzáférést, ahogyan az Apache 2.2 is teszi');
defined('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN') || define('_XOOPS_UPGRADE_275_HTACCESS_NOT_WRITTEN', 'A(z) %s nem írható. Továbbra is Apache 2.2 szintaxist használ, amelyre az Apache 2.4 a hozzáférés megtagadása helyett kiszolgálóhibával válaszol. Cserélje le a kiadás xoops_data/.htaccess fájljára.');
defined('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED') || define('_XOOPS_UPGRADE_275_ASSET_NOT_REMOVED', 'A(z) %s elavult erőforrást nem sikerült eltávolítani. Távolítsa el kézzel, vagy javítsa a könyvtár jogosultságait, majd próbálja újra.');
defined('_XOOPS_UPGRADE_275_ASSET_UNREADABLE') || define('_XOOPS_UPGRADE_275_ASSET_UNREADABLE', 'A(z) %s nem vizsgálható. Ellenőrizze a fájl- és könyvtárjogosultságokat, majd próbálja újra.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON') || define('_XOOPS_UPGRADE_275_ARCHIVE_BUTTON', 'A témák nem használt Bootstrap fájljainak archiválása');
defined('_XOOPS_UPGRADE_275_ARCHIVE_HINT') || define('_XOOPS_UPGRADE_275_ARCHIVE_HINT', 'Választható takarítás az xBootstrap5 és xSwatch5 témákhoz. Csak akkor válassza, ha a sablonjai és egyedi oldalai már nem a téma mappáiból töltik be a Bootstrapet. A felismert alapértelmezett fájlok az xoops_data alatti helyreállítási mappába kerülnek. A folytatás a helyükön hagyja őket.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION') || define('_XOOPS_UPGRADE_275_ARCHIVE_LOCATION', 'Helyreállítási mappa: %s. Archivált fájl visszaállításához másolja vissza a megfelelő témaútvonalra.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE') || define('_XOOPS_UPGRADE_275_ARCHIVE_UNAVAILABLE', 'A(z) %s nem archiválható biztonságosan. Ellenőrizze, hogy az xoops_data és a témakönyvtár írható, és ugyanazon a fájlrendszeren támogatja a hardlinkeket.');
defined('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER') || define('_XOOPS_UPGRADE_275_ARCHIVE_RECOVER', 'A(z) %s takarítása nem fejezhető be. Tekintse át a megőrzött bejegyzést itt: %s, mielőtt kézzel visszaállítja.');
// Task: tokensscopeindex; %1$s is the table, %2$s the statement that adds the index
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_UNREADABLE', 'A(z) %1$s indexeit nem sikerült beolvasni az information_schema-ból, ezért a lejárt bejelentkezési tokenek eltávolításához szükséges indexet nem lehetett ellenőrizni vagy hozzáadni. Ellenőrizze az adatbázis hibanaplóját és azt, hogy az adatbázis-felhasználónak van jogosultsága a táblához, majd próbálja újra; a frissítés nem fejezhető be, amíg az indexek nem olvashatók, akkor sem, ha az indexet Ön adja hozzá (%2$s).');
defined('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED') || define('_XOOPS_UPGRADE_275_TOKENS_INDEX_NOT_ADDED', 'A lejárt bejelentkezési tokenek eltávolításához szükséges indexet nem sikerült hozzáadni a(z) %1$s táblához. Adja hozzá saját kezűleg, majd próbálja újra: %2$s');
