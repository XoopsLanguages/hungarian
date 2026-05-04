<?php
/**
 * DebugBar Module - Module Info Language Constants
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author              Richard Griffith <richard@geekwright.com>
 */
// _LANGCODE: hu

define('_MI_DEBUGBAR_NAME', 'DebugBar');
define('_MI_DEBUGBAR_DSC', 'Hibajelentés és teljesítményelemzés PHP DebugBar használatával');

define('_MI_DEBUGBAR_ENABLE', 'DebugBar megjelenítése');
define('_MI_DEBUGBAR_SMARTYDEBUG', 'Smarty Debug engedélyezése');
define('_MI_DEBUGBAR_FILESDEBUG', 'Beágyazott fájlok lap engedélyezése');
define('_MI_DEBUGBAR_FILESDEBUG_DSC', 'Mutassa az összes PHP fájlt, amely a kérés során betöltődött');
define('_MI_DEBUGBAR_SLOWQUERY', 'Lassú lekérdezés küszöbe (másodpercek)');
define('_MI_DEBUGBAR_SLOWQUERY_DSC', 'Az ennél lassabb lekérdezések pirossal kiemelve jelennek meg (pl. 0.05 = 50ms)');

define('_MI_DEBUGBAR_QUERYMODE',      'Lekérdezés-naplózás');
define('_MI_DEBUGBAR_QUERYMODE_DSC',  'Minden lekérdezés vagy csak a lassú és hibás');
define('_MI_DEBUGBAR_QUERYMODE_ALL',  'Minden lekérdezés');
define('_MI_DEBUGBAR_QUERYMODE_SLOW', 'Csak lassú és hibás');

define('_MI_DEBUGBAR_RAY_ENABLE', 'Ray integráció engedélyezése');
define('_MI_DEBUGBAR_RAY_ENABLE_DSC', 'Debug adatok küldése a Ray alkalmazásba');

define('_MI_DEBUGBAR_ADMENU1', 'Főoldal');
define('_MI_DEBUGBAR_MENU_ABOUT', 'Névjegy');

//Help
\define('_MI_DEBUGBAR_DIRNAME', basename(dirname(__DIR__, 2)));
\define('_MI_DEBUGBAR_HELP_HEADER', __DIR__ . '/help/helpheader.tpl');
\define('_MI_DEBUGBAR_BACK_2_ADMIN', 'Vissza az adminisztrációhoz ');
\define('_MI_DEBUGBAR_OVERVIEW', 'Áttekintés');

//help multipage
\define('_MI_DEBUGBAR_DISCLAIMER', 'Jogi nyilatkozat');
\define('_MI_DEBUGBAR_LICENSE', 'Licenc');
\define('_MI_DEBUGBAR_SUPPORT', 'Támogatás');
