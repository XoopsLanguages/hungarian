<?php
// _LANGCODE: hu
// _CHARSET : UTF-8
// Translator: XOOPS Translation Team

define('LEGEND_XOOPS_PATHS', 'XOOPS fizikai elérési utak');
define('LEGEND_DATABASE', 'Adatbázis karakterkészlet');

define('XOOPS_LIB_PATH_LABEL', 'XOOPS könyvtárkönyvtár');
define('XOOPS_LIB_PATH_HELP', 'Physical path to the XOOPS library directory WITHOUT trailing slash, for forward compatibility. Locate the folder out of ' . XOOPS_ROOT_PATH . ' to make it secure.');
define('XOOPS_DATA_PATH_LABEL', 'XOOPS adatfájlok könyvtára');
define('XOOPS_DATA_PATH_HELP', 'Physical path to the XOOPS datafiles (writable) directory WITHOUT trailing slash, for forward compatibility. Locate the folder out of ' . XOOPS_ROOT_PATH . ' to make it secure.');

define('DB_COLLATION_LABEL', 'Adatbázis karakterkészlet és leválogatás');
define('DB_COLLATION_HELP', 'A 4.12-től a MySQL támogatja az egyéni karakterkészletet és a leválogatást. Ez azonban a vártnál összetettebb, ezért NE hajtson végre semmilyen változtatást, hacsak nem biztos a választásában.');
define('DB_COLLATION_NOCHANGE', 'Ne változtasd');

define('XOOPS_PATH_FOUND', 'Elérési út található.');
define('ERR_COULD_NOT_ACCESS', 'Nem sikerült elérni a megadott mappát. Kérjük, ellenőrizze, hogy létezik-e, és olvasható-e a szerver számára.');
define('CHECKING_PERMISSIONS', 'Fájl- és könyvtárengedélyek ellenőrzése...');
define('ERR_NEED_WRITE_ACCESS', 'A szervernek írási hozzáférést kell adni a következő fájlokhoz és mappákhoz<br>(azaz <em>chmod 777 directory_name</em> UNIX/LINUX szerveren)');
define('IS_NOT_WRITABLE', '%s NEM írható.');
define('IS_WRITABLE', '%s írható.');
define('ERR_COULD_NOT_WRITE_MAINFILE', 'Hiba a tartalom mainfile.php fájlba írásakor, írja be a tartalmat manuálisan a mainfile.php fájlba.');
