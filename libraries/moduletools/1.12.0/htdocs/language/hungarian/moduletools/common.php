<?php declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.
*/

/**
 * @copyright 2000-2026 XOOPS Project (https://xoops.org)
 * @license   GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author    XOOPS Development Team
 */

$define = static function (string $name, mixed $value): void {
    if (!\defined($name)) {
        \define($name, $value);
    }
};

$define('_CO_MTOOLS_GDLIBSTATUS', 'GD könyvtár támogatása: ');
$define('_CO_MTOOLS_GDLIBVERSION', 'GD könyvtár verziója: ');
$define('_CO_MTOOLS_GDOFF', '<span style=\'font-weight: bold;\'>Letiltva</span> (Nincsenek elérhető bélyegképek)');
$define('_CO_MTOOLS_GDON', '<span style=\'font-weight: bold;\'>Engedélyezve</span> (Elérhetők a bélyegképek)');
$define('_CO_MTOOLS_IMAGEINFO', 'Kiszolgáló állapota');
$define('_CO_MTOOLS_MAXPOSTSIZE', 'Engedélyezett legnagyobb post méret (a php.ini post_max_size direktívája): ');
$define('_CO_MTOOLS_MAXUPLOADSIZE', 'Engedélyezett legnagyobb feltöltési méret (a php.ini upload_max_filesize direktívája): ');
$define('_CO_MTOOLS_MEMORYLIMIT', 'Memóriakorlát (a php.ini memory_limit direktívája): ');
$define('_CO_MTOOLS_METAVERSION', '<span style=\'font-weight: bold;\'>Letöltések meta verziója:</span> ');
$define('_CO_MTOOLS_OFF', '<span style=\'font-weight: bold;\'>KI</span>');
$define('_CO_MTOOLS_ON', '<span style=\'font-weight: bold;\'>BE</span>');
$define('_CO_MTOOLS_SERVERPATH', 'A XOOPS gyökerének elérési útja a kiszolgálón: ');
$define('_CO_MTOOLS_SERVERUPLOADSTATUS', 'Kiszolgálóra történő feltöltés állapota: ');
$define('_CO_MTOOLS_SPHPINI', '<span style=\'font-weight: bold;\'>A PHP ini fájlból vett információk:</span>');
$define('_CO_MTOOLS_UPLOADPATHDSC', 'Megjegyzés. A feltöltési útvonalnak *KÖTELEZŐEN* tartalmaznia kell a feltöltési mappa teljes kiszolgálói útvonalát.');

$define('_CO_MTOOLS_PRINT', '<span style=\'font-weight: bold;\'>Nyomtatás</span>');
$define('_CO_MTOOLS_PDF', '<span style=\'font-weight: bold;\'>PDF készítése</span>');

$define('_CO_MTOOLS_UPGRADEFAILED0', 'A frissítés sikertelen - nem sikerült átnevezni a(z) \'%s\' mezőt');
$define('_CO_MTOOLS_UPGRADEFAILED1', 'A frissítés sikertelen - nem sikerült új mezőket hozzáadni');
$define('_CO_MTOOLS_UPGRADEFAILED2', 'A frissítés sikertelen - nem sikerült átnevezni a(z) \'%s\' táblát');
$define('_CO_MTOOLS_ERROR_COLUMN', 'Nem sikerült oszlopot létrehozni az adatbázisban : %s');
$define('_CO_MTOOLS_ERROR_BAD_XOOPS', 'Ehhez a modulhoz XOOPS %s+ szükséges (telepítve: %s)');
$define('_CO_MTOOLS_ERROR_BAD_PHP', 'Ehhez a modulhoz PHP %s+ verzió szükséges (telepítve: %s)');
$define('_CO_MTOOLS_ERROR_TAG_REMOVAL', 'Nem sikerült eltávolítani a címkéket a Tag modulból');

$define('_CO_MTOOLS_' . 'FOLDERS_DELETED_OK', 'A feltöltési mappák törölve lettek');

// Error Msgs
$define('_CO_MTOOLS_' . 'ERROR_BAD_DEL_PATH', 'Nem sikerült törölni a(z) %s könyvtárat');
$define('_CO_MTOOLS_' . 'ERROR_BAD_REMOVE', 'Nem sikerült törölni: %s');
$define('_CO_MTOOLS_' . 'ERROR_NO_PLUGIN', 'Nem sikerült betölteni a bővítményt');

//Help
$define('_CO_MTOOLS_' . 'DIRNAME', 'mtools');
$define('_CO_MTOOLS_' . 'HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
$define('_CO_MTOOLS_' . 'BACK_2_ADMIN', 'Vissza az adminisztrációhoz: ');
$define('_CO_MTOOLS_' . 'OVERVIEW', 'Áttekintés');

//\define('_CO_MTOOLS_HELP_DIR', __DIR__);

//help multipage
$define('_CO_MTOOLS_' . 'DISCLAIMER', 'Jogi nyilatkozat');
$define('_CO_MTOOLS_' . 'LICENSE', 'Licenc');
$define('_CO_MTOOLS_' . 'SUPPORT', 'Támogatás');

//Sample Data
$define('_CO_MTOOLS_' . 'GENERATE_DATA', 'Tesztadatok előállítása');
$define('_CO_MTOOLS_' . 'GENERATE_COUNT', 'Rekordok száma');
$define('_CO_MTOOLS_' . 'GENERATE_LANGUAGE', 'Nyelv');
$define('_CO_MTOOLS_' . 'GENERATE_SEED', 'Véletlenszám-mag (nem kötelező)');
$define('_CO_MTOOLS_' . 'GENERATE_ADD', 'Hozzáadás');
$define('_CO_MTOOLS_' . 'GENERATE_REPLACE', 'Csere');
$define('_CO_MTOOLS_' . 'GENERATE_NO_TEXT', 'ehhez a nyelvhez nincs szöveggenerátor');
$define('_CO_MTOOLS_' . 'GENERATE_INVALID', 'Érvénytelen előállítási beállítások.');
$define('_CO_MTOOLS_' . 'GENERATE_EXPIRED', 'Érvénytelen vagy lejárt űrlap. Nyissa meg újra az űrlapot.');
$define('_CO_MTOOLS_' . 'GENERATE_DELETE', 'A csere törli a táblák összes meglévő sorát.');
$define('_CO_MTOOLS_' . 'GENERATE_NO_ROLLBACK', 'Ezek az írási műveletek nem vonhatók vissza.');
$define('_CO_MTOOLS_' . 'GENERATE_CONFIRM', 'Csere megerősítése');
$define('_CO_MTOOLS_' . 'GENERATE_SUCCESS', '%d sor előállítva %d maggal.');
$define('_CO_MTOOLS_IMPORT_UPLOAD_FAILED', 'Egy sor sem változott. Nem sikerült a mintafeltöltéseket ide másolni: %s.');
$define('_CO_MTOOLS_IMPORT_FILE_RECOVERY', 'Vesse össze ezeket a befejezett fájlírásokat az importálás előtti biztonsági mentéssel, és szükség esetén állítsa vissza őket: %s');
$define('_CO_MTOOLS_' . 'DATASET_SET', 'Adatkészlet');
$define('_CO_MTOOLS_' . 'DATASET_ROWS', 'sor');
$define('_CO_MTOOLS_' . 'DATASET_IMPORT', 'Mintaadatok importálása');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT', 'Táblák exportálása YAML formátumba');
$define('_CO_MTOOLS_' . 'DATASET_EXPORT_NOTE', 'Az exportok a modul nyilvános mappájába kerülnek, és csak mintaadatokat tartalmazhatnak.');
$define('_CO_MTOOLS_' . 'DATASET_LABEL', 'Export címkéje (nem kötelező)');
$define('_CO_MTOOLS_' . 'DATASET_DELETE', 'Adatkészlet törlése');
$define('_CO_MTOOLS_' . 'DATASET_EXPIRED', 'Érvénytelen vagy lejárt űrlap. Nyissa meg újra az űrlapot.');
$define('_CO_MTOOLS_' . 'DATASET_PROTECTED', 'Csak helyi export törölhető.');
$define('_CO_MTOOLS_' . 'DATASET_REMOVE', 'Törli a következőt és saját feltöltéseit: %s?');
$define('_CO_MTOOLS_' . 'DATASET_REPLACE', 'Importálja a következőt: %s? Ez törli a modul ÖSSZES jelenlegi adatát. A MyISAM módosítások nem vonhatók vissza.');
$define('_CO_MTOOLS_' . 'DATASET_MISMATCH', 'A minta a modul %s verzióját használja. A telepített verzió: %s.');
$define('_CO_MTOOLS_' . 'DATASET_NO_FILES', 'Ebben a készletben nincsenek feltöltések. A hivatkozott fájlok hiányozhatnak.');
$define('_CO_MTOOLS_' . 'DATASET_CONFIRM', 'Megerősítés');
$define('_CO_MTOOLS_' . 'DATASET_DELETED', 'Az adatkészlet eltávolítva.');
$define('_CO_MTOOLS_' . 'DATASET_RETRY', 'Törlés újrapróbálása:');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA', 'Mintaadatok importálása (az ÖSSZES jelenlegi adat törlődik)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_CONFIRM', 'Biztosan importálja a mintaadatokat? (Az ÖSSZES jelenlegi adat törlődik)');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_SUCCESS', 'A mintaadatok importálása sikeres');
$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_COPYFAIL', 'A mintaadatok sorai importálva lettek, de ezeket a mappákat nem sikerült átmásolni (a fájlok másolásához webmester szükséges): %s');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA', 'Táblák exportálása YAML formátumba');
$define('_CO_MTOOLS_' . 'SAVE_SAMPLEDATA_SUCCESS', 'A táblák exportálása YAML formátumba sikeres');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA', 'Mintaadatok törlése');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_OK', 'A mintaadatok törölve lettek');
$define('_CO_MTOOLS_' . 'CLEAR_SAMPLEDATA_CONFIRM', 'Biztosan törli a mintaadatokat? (Az ÖSSZES jelenlegi adat törlődik)');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA', 'Adatbázisséma exportálása YAML formátumba');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_SUCCESS', 'Az adatbázisséma exportálása YAML formátumba sikeres volt');
$define('_CO_MTOOLS_' . 'EXPORT_SCHEMA_ERROR', 'HIBA: Az adatbázisséma exportálása YAML formátumba nem sikerült');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON', 'Megjelenjen a mintagomb?');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLE_BUTTON_DESC', 'Ha igen, a "Mintaadatok hozzáadása" gomb látható lesz az adminisztrátor számára. Első telepítéskor az alapértelmezés Igen.');
$define('_CO_MTOOLS_' . 'HIDE_SAMPLEDATA_BUTTONS', 'Importálás gombok elrejtése');
$define('_CO_MTOOLS_' . 'SHOW_SAMPLEDATA_BUTTONS', 'Importálás gombok megjelenítése');

$define('_CO_MTOOLS_' . 'LOAD_SAMPLEDATA_FAILURE', 'A mintaadatok importálása nem sikerült');

$define('_CO_MTOOLS_' . 'CONFIRM', 'Megerősítés');

//letter choice
$define('_CO_MTOOLS_' . 'BROWSETOTOPIC', '<span style=\'font-weight: bold;\'>Elemek böngészése ábécérendben</span>');
$define('_CO_MTOOLS_' . 'OTHER', 'Egyéb');
$define('_CO_MTOOLS_' . 'ALL', 'Mind');

// block defines
$define('_CO_MTOOLS_' . 'ACCESSRIGHTS', 'Hozzáférési jogok');
$define('_CO_MTOOLS_' . 'ACTION', 'Művelet');
$define('_CO_MTOOLS_' . 'ACTIVERIGHTS', 'Aktív jogok');
$define('_CO_MTOOLS_' . 'BADMIN', 'Blokkok adminisztrációja');
$define('_CO_MTOOLS_' . 'BLKDESC', 'Leírás');
$define('_CO_MTOOLS_' . 'CBCENTER', 'Középen középső');
$define('_CO_MTOOLS_' . 'CBLEFT', 'Középen bal');
$define('_CO_MTOOLS_' . 'CBRIGHT', 'Középen jobb');
$define('_CO_MTOOLS_' . 'SBLEFT', 'Bal');
$define('_CO_MTOOLS_' . 'SBRIGHT', 'Jobb');
$define('_CO_MTOOLS_' . 'SIDE', 'Igazítás');
$define('_CO_MTOOLS_' . 'TITLE', 'Cím');
$define('_CO_MTOOLS_' . 'VISIBLE', 'Látható');
$define('_CO_MTOOLS_' . 'VISIBLEIN', 'Itt látható');
$define('_CO_MTOOLS_' . 'WEIGHT', 'Súly');

$define('_CO_MTOOLS_' . 'PERMISSIONS', 'Jogosultságok');
$define('_CO_MTOOLS_' . 'BLOCKS', 'Blokkok kezelése');
$define('_CO_MTOOLS_' . 'BLOCKS_DESC', 'Blokkok/csoportok kezelése');

$define('_CO_MTOOLS_' . 'BLOCKS_MANAGMENT', 'Kezelés');
$define('_CO_MTOOLS_' . 'BLOCKS_ADDBLOCK', 'Új blokk hozzáadása');
$define('_CO_MTOOLS_' . 'BLOCKS_EDITBLOCK', 'Blokk szerkesztése');
$define('_CO_MTOOLS_' . 'BLOCKS_CLONEBLOCK', 'Blokk klónozása');

//myblocksadmin
$define('_CO_MTOOLS_' . 'AGDS', 'Admin csoportok');
$define('_CO_MTOOLS_' . 'BCACHETIME', 'Gyorsítótárazás ideje');
$define('_CO_MTOOLS_' . 'BLOCKS_ADMIN', 'Blokkok kezelése');
$define('_CO_MTOOLS_' . 'UPDATE_SUCCESS', 'Sikeres frissítés');

//Template Admin
$define('_CO_MTOOLS_' . 'TPLSETS', 'Sablonkezelés');
$define('_CO_MTOOLS_' . 'GENERATE', 'Előállítás');
$define('_CO_MTOOLS_' . 'FILENAME', 'Fájlnév');

//Menu
$define('_CO_MTOOLS_' . 'ADMENU_MIGRATE', 'Migrálás');
$define('_CO_MTOOLS_' . 'FOLDER_YES', 'A(z) "%s" mappa létezik');
$define('_CO_MTOOLS_' . 'FOLDER_NO', 'A(z) "%s" mappa nem létezik. Hozza létre a megadott mappát CHMOD 777 jogosultsággal.');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS', 'Megjelenjen a fejlesztői eszközök gombja?');
$define('_CO_MTOOLS_' . 'SHOW_DEV_TOOLS_DESC', 'Ha igen, a "Migrálás" fül és a többi fejlesztői eszköz látható lesz az adminisztrátor számára.');
$define('_CO_MTOOLS_' . 'ADMENU_FEEDBACK', 'Visszajelzés');
$define('_CO_MTOOLS_' . 'MIGRATE_OK', 'Az adatbázis átállt a jelenlegi sémára.');
$define('_CO_MTOOLS_' . 'MIGRATE_WARNING', 'Figyelem! Ez csak fejlesztőknek szól. Erősítse meg a sémafájl kiírását a jelenlegi adatbázisból.');
$define('_CO_MTOOLS_' . 'MIGRATE_SCHEMA_OK', 'A jelenlegi sémafájl kiírva');

//Latest Version Check
$define('_CO_MTOOLS_' . 'NEW_VERSION', 'Új verzió: ');

//DirectoryChecker
$define('_CO_MTOOLS_' . 'AVAILABLE', '<span style=\'color: green;\'>Elérhető</span>');
$define('_CO_MTOOLS_' . 'NOTAVAILABLE', '<span style=\'color: red;\'>Nem elérhető</span>');
$define('_CO_MTOOLS_' . 'NOTWRITABLE', '<span style=\'color: red;\'>A szükséges jogosultság ( %d ), de a jelenlegi ( %d )</span>');
$define('_CO_MTOOLS_' . 'CREATETHEDIR', 'Mappa létrehozása');
$define('_CO_MTOOLS_' . 'SETMPERM', 'Jogosultság beállítása');
$define('_CO_MTOOLS_' . 'DIRCREATED', 'A könyvtár létrejött');
$define('_CO_MTOOLS_' . 'DIRNOTCREATED', 'A könyvtár nem hozható létre');
$define('_CO_MTOOLS_' . 'PERMSET', 'A jogosultság beállítva');
$define('_CO_MTOOLS_' . 'PERMNOTSET', 'A jogosultság nem állítható be');

//FileChecker
//\define('_CO_MTOOLS_AVAILABLE', "<span style='color: green;'>Available</span>");
//\define('_CO_MTOOLS_NOTAVAILABLE', "<span style='color: red;'>Not available</span>");
//\define('_CO_MTOOLS_NOTWRITABLE', "<span style='color: red;'>Should have permission ( %d ), but it has ( %d )</span>");
//\define('_CO_MTOOLS_COPYTHEFILE', 'Copy it');
//\define('_CO_MTOOLS_CREATETHEFILE', 'Create it');
//\define('_CO_MTOOLS_SETMPERM', 'Set the permission');

$define('_CO_MTOOLS_FILECOPIED', 'A fájl átmásolva');
$define('_CO_MTOOLS_FILENOTCOPIED', 'A fájl nem másolható');

//\define('_CO_MTOOLS_PERMSET', 'The permission has been set');
//\define('_CO_MTOOLS_PERMNOTSET', 'The permission cannot be set');

//image config
$define('_CO_MTOOLS_CONFIG_EXT_IMAGE', 'KÜLSŐ képbeállítások');

$define('_CO_MTOOLS_CONFIG_STYLING_START', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">:: ');
$define('_CO_MTOOLS_CONFIG_STYLING_END', ' ::</span> ');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_START', '<span style="color: #FF0000; font-size: Small;">');
$define('_CO_MTOOLS_CONFIG_STYLING_DESC_END', '</span> ');

$define('_CO_MTOOLS_PREFERENCE_BREAK_CONFIG_IMAGE', constant('_CO_MTOOLS_CONFIG_STYLING_START') . constant('_CO_MTOOLS_CONFIG_EXT_IMAGE') . constant('_CO_MTOOLS_CONFIG_STYLING_END'));
$define('_CO_MTOOLS_IMAGE_WIDTH', 'Kép megjelenítési szélessége');
$define('_CO_MTOOLS_IMAGE_WIDTH_DSC', 'A kép megjelenítési szélessége');
$define('_CO_MTOOLS_IMAGE_HEIGHT', 'Kép megjelenítési magassága');
$define('_CO_MTOOLS_IMAGE_HEIGHT_DSC', 'A kép megjelenítési magassága');
$define('_CO_MTOOLS_IMAGE_CONFIG', '<span style="color: #FF0000; font-size: Small;  font-weight: bold;">--- KÜLSŐ képbeállítások ---</span> ');
$define('_CO_MTOOLS_IMAGE_CONFIG_DSC', '');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH', 'Képfeltöltési útvonal');
$define('_CO_MTOOLS_IMAGE_UPLOAD_PATH_DSC', 'Útvonal a képek feltöltéséhez');

$define('_CO_MTOOLS_IMAGE_FILE_SIZE', 'Képfájl mérete (bájtban)');
$define('_CO_MTOOLS_IMAGE_FILE_SIZE_DSC','A képfájl legnagyobb mérete (bájtban)');

//Module Stats
$define('_CO_MTOOLS_STATS_SUMMARY', 'Modulstatisztika');
$define('_CO_MTOOLS_TOTAL_CATEGORIES', 'Kategóriák:');
$define('_CO_MTOOLS_TOTAL_ITEMS', 'Elemek');
$define('_CO_MTOOLS_TOTAL_OFFLINE', 'Nem közzétett');
$define('_CO_MTOOLS_TOTAL_PUBLISHED', 'Közzétett');
$define('_CO_MTOOLS_TOTAL_REJECTED', 'Elutasított');
$define('_CO_MTOOLS_TOTAL_SUBMITTED', 'Beküldött');

$define('_CO_MTOOLS_ERROR403', 'Nincs jogosultsága megtekinteni ezt az oldalt!');

//Preferences
$define('_CO_MTOOLS_TRUNCATE_LENGTH', 'Ennyi karakterre rövidüljön a hosszú szövegmező');
$define('_CO_MTOOLS_TRUNCATE_LENGTH_DESC', 'Adja meg, legfeljebb hány karakterre rövidüljenek a hosszú szövegmezők');

$define('_CO_MTOOLS_DELETE_BLOCK_CONFIRM', 'Biztosan törli ezt a blokkot?');

//Cloning
$define('_CO_MTOOLS_CLONE', 'Klónozás');
$define('_CO_MTOOLS_CLONE_DSC', 'Modult klónozni még sosem volt ilyen egyszerű! Csak írja be a kívánt nevet, és kattintson a küldés gombra!');
$define('_CO_MTOOLS_CLONE_TITLE', '%s klónozása');
$define('_CO_MTOOLS_CLONE_NAME', 'Válasszon nevet az új modulnak');
$define('_CO_MTOOLS_CLONE_NAME_DSC', 'Ne használjon különleges karaktereket! <br>Ne válasszon már létező modulkönyvtár-nevet vagy adatbázistábla-nevet!');
$define('_CO_MTOOLS_CLONE_INVALIDNAME', 'HIBA: Érvénytelen modulnév, próbáljon meg egy másikat!');
$define('_CO_MTOOLS_CLONE_EXISTS', 'HIBA: A modulnév már foglalt, próbáljon meg egy másikat!');
$define('_CO_MTOOLS_CLONE_CONGRAT', 'Gratulálunk! A(z) %s sikeresen létrejött!<br>Érdemes lehet módosítani a nyelvi fájlokat.');
$define('_CO_MTOOLS_CLONE_IMAGEFAIL', 'Figyelem, nem sikerült létrehozni az új modul logóját. Kérjük, módosítsa kézzel az assets/images/logo_module.png fájlt!');
$define('_CO_MTOOLS_CLONE_FAIL', 'Sajnáljuk, nem sikerült létrehozni az új klónt. Lehet, hogy ideiglenesen írási jogot (CHMOD 777) kell adnia a \'modules\' mappára, majd próbálja újra.');

//JSON-LD generation of www.schema.org
$define('_CO_MTOOLS_GENERATE_JSONLD', 'Schema jelölés előállítása JSON LD segítségével');
$define('_CO_MTOOLS_GENERATE_JSONLD_DESC', 'Lássa el modulját strukturált adatokkal, hogy a keresőmotorok jobban megértsék weboldala tartalmát');

//Repository not found
$define('_CO_MTOOLS_REPO_NOT_FOUND', 'A tároló nem található: ');
//Release not found
$define('_CO_MTOOLS_NO_REL_FOUND', 'A kiadott verzió nem található: ');
//rename upload folder on uninstall
$define('_CO_MTOOLS_ERROR_FOLDER_RENAME_FAILED', 'Nem sikerült átnevezni a feltöltési mappát, nevezze át kézzel');

//TCPDF
$define('_CO_MTOOLS_ERROR_NO_PDF', 'A XOOPS-hoz való TCPDF nincs telepítve a /class/libraries/vendor/tecnickcom/tcpdf/ mappába <br> Olvassa el a /docs/readme.txt fájlt, vagy kattintson a Súgó fülre, hogy megtudja, hogyan szerezheti be!');

// 1.8.0
$define('_CO_MTOOLS_SAVE_SAMPLEDATA_FAILURE', 'Az exportálás nem sikerült, semmi sem lett exportálva: %s');
$define('_CO_MTOOLS_EXPORT_SCHEMA_UNAVAILABLE', 'Az adatbázisséma exportálása nem érhető el.');
$define('_CO_MTOOLS_PERMISSION_RESTORE_FAILED', 'A blokkjogosultságokat nem sikerült menteni, és a korábbi jogosultságokat sem sikerült visszaállítani. Ellenőrizze a blokkjogosultságokat.');
$define('_CO_MTOOLS_PERMISSION_SAVE_FAILED', 'A blokkjogosultságokat nem sikerült menteni; a korábbi jogosultságok megmaradtak.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_RECOVERY', 'Véglegesített táblák: %s. Befejezett fájlírások: %s. Próbálja újra átmásolni a sikertelen mappákat, vagy állítsa vissza a felsorolt adatokat és fájlokat az importálás előtti biztonsági mentésből. Távolítsa el az újonnan létrehozott fájlokat.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_NO_PERMISSIONS', 'A modulnak nincs jogosultsági mintafájlja; a jogosultságai változatlanok maradtak.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_SKIPPED_PERMISSIONS', 'Kihagyott érvénytelen jogosultsági sorok: %d.');
$define('_CO_MTOOLS_SAMPLEDATA_NO_TRANSACTION', 'A táblák tranzakció nélkül módosultak, mert %s: hiba esetén nem lehetett volna visszavonni.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_MIXED_PERMISSIONS', 'A jogosultsági mintafájl több modul engedélyeit tartalmazza, ezért kimaradt; a modul jogosultságai változatlanok maradtak.');
$define('_CO_MTOOLS_SAMPLEDATA_FOREIGN_KEYS_UNVERIFIED', 'A(z) %s táblára hivatkozó idegen kulcsokat nem sikerült teljesen beolvasni. Ellenőrizze, hogy a sorok törlése érintett-e más táblákat.');
$define('_CO_MTOOLS_LOAD_SAMPLEDATA_EMPTY_PERMISSIONS', 'A jogosultsági mintafájl nem tartalmaz érvényes engedélyt, ezért kimaradt; a modul jogosultságai változatlanok maradtak.');
$define('_CO_MTOOLS_PERMISSION_SAVE_PARTIAL', 'Egyes blokkjogosultságok mentése sikerült, másoké nem; azok a blokkok megtartották korábbi jogosultságaikat. Ellenőrizze a blokkjogosultságokat.');
$define('_CO_MTOOLS_PERMISSION_DELETE_FAILED', 'A blokk törölve lett, de a jogosultságait nem sikerült eltávolítani. Ellenőrizze a blokkjogosultságokat.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_WEBMASTER', 'A hivatkozott %s fájlt webmesternek kell exportálnia.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_INVALID', 'A fájlnév vagy a kiterjesztés nem engedélyezett itt: %s. Az exportálás előtt javítsa a hivatkozást.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_MISSING', 'Hiányzó fájl itt: %s. Helyezze oda a fájlt, vagy törölje a rá hivatkozó rekordot, majd exportáljon újra.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_OUTSIDE', 'A(z) %s fájl a modul feltöltési mappáján kívülre mutat. Helyezze a mappán belülre.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_LINK', 'A(z) %s fájlja vagy feltöltési mappája hivatkozás (link). Használjon valódi fájlt és mappát.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_TARGET', 'A(z) %s exportálási célja nem biztonságos. Ellenőrizze a mintakönyvtárat és annak hivatkozásait.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_FOLDER', 'Nem hozható létre az exportmappa ehhez: %s. Ellenőrizze a könyvtárjogosultságokat és a szabad helyet.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_COPY', 'Nem olvasható vagy nem másolható: %s. Ellenőrizze a fájljogosultságokat és a szabad helyet.');
$define('_CO_MTOOLS_EXPORT_UPLOAD_CHANGED', 'A(z) %s ellenőrzőösszege megváltozott az exportálás közben. Várja meg a fájlfrissítések befejezését, majd próbálja újra.');
