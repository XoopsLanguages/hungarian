<?php
/**
 * DebugBar Module - Main Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              trabis <lusopoemas@gmail.com>
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: hu

define('_MD_DEBUGBAR_DEBUG', 'Hibakeresés');
define('_MD_DEBUGBAR_INCLUDED_FILES', 'Beágyazott fájlok');
define('_MD_DEBUGBAR_PHP_VERSION', 'PHP verzió');
define('_MD_DEBUGBAR_NONE', 'Nincs');
define('_MD_DEBUGBAR_ERRORS', 'Hibák');
define('_MD_DEBUGBAR_DEPRECATED', 'Elavult');
define('_MD_DEBUGBAR_QUERIES', 'Lekérdezések');
define('_MD_DEBUGBAR_BLOCKS', 'Blokkok');
define('_MD_DEBUGBAR_EXTRA', 'Külön');
define('_MD_DEBUGBAR_TIMERS', 'Időzítők');
define('_MD_DEBUGBAR_TIMETOLOAD', '%s %s másodpercig töltött.');
define('_MD_DEBUGBAR_TOTAL', 'Összesen');
define('_MD_DEBUGBAR_NOT_CACHED', 'Nincs gyorsítótárban');
define('_MD_DEBUGBAR_CACHED', 'Gyorsítótárban (minden %s másodpercben újragenerál)');

// Value display labels (Smarty/DebugBar panels)
define('_MD_DEBUGBAR_EMPTY_STRING', '(üres karakterlánc)');
define('_MD_DEBUGBAR_NULL', 'NULL');
define('_MD_DEBUGBAR_BOOL_TRUE', 'bool IGAZ');
define('_MD_DEBUGBAR_BOOL_FALSE', 'bool HAMIS');

// Extra panel labels
define('_MD_DEBUGBAR_DATABASE_QUERIES', 'Adatbázis-lekérdezések');
define('_MD_DEBUGBAR_MEMORY_USAGE', 'Memóriahasználat');
define('_MD_DEBUGBAR_QUERY_SUMMARY', '%d lekérdezések');
define('_MD_DEBUGBAR_QUERY_DUPLICATES', '(%d ismétlődés)');
define('_MD_DEBUGBAR_BYTES', '%s bájt');
define('_MD_DEBUGBAR_DB_VERSION', '%s verzió');

// Query error formatting
define('_MD_DEBUGBAR_QUERY_ERROR', '-- Hibaszám: %s Hibaüzenet: %s');
define('_MD_DEBUGBAR_QUERY_ERROR_RAY', "
-- Hiba #%s: %s");

// Ray labels
define('_MD_DEBUGBAR_RAY_EXCEPTION', 'Kivétel');
define('_MD_DEBUGBAR_RAY_QUERY', '#%d lekérdezés');
define('_MD_DEBUGBAR_RAY_DUP', '[DUP x%d]');
define('_MD_DEBUGBAR_RAY_SLOW', 'LASSÚ');
define('_MD_DEBUGBAR_RAY_BLOCK_CACHED', 'Blokkolás (gyorsítótárazott %ds)');
define('_MD_DEBUGBAR_RAY_BLOCK_NOT_CACHED', 'Blokkolás (nincs gyorsítótárban)');
define('_MD_DEBUGBAR_RAY_DUMP', 'Mentés');
define('_MD_DEBUGBAR_RAY_TEMPLATE_CONTEXT', 'Sablon kontextus');
define('_MD_DEBUGBAR_RAY_NO_VARS', '(nincsenek sablon változók)');
define('_MD_DEBUGBAR_RAY_VARS_COUNT', '%s (%d vars)');

// Install error messages
define('_MD_DEBUGBAR_ERR_DIR_CREATE', 'A "modules/debugbar/%s" könyvtár nem jött létre');
define('_MD_DEBUGBAR_ERR_DIR_COPY', 'Nem sikerült létrehozni a "%s" könyvtárat az eszköz másolása közben');
