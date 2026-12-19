<?php
/**
 * Second-factor challenge strings.
 *
 * A file of their own, apart from user.php: xoops_loadLanguage() falls back
 * to English for a missing file but never fills gaps in a present one, so
 * a language pack that predates the challenge renders it in English rather
 * than failing on an undefined constant.
 *
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright       (c) 2000-2026 XOOPS Project (https://xoops.org)
 * @license             GNU GPL 2 (https://www.gnu.org/licenses/gpl-2.0.html)
 * @package             core
 * @since               2.7.4
 */

// XOOPS 2.7.4: two-factor challenge
define('_US_2FA_TITLE', 'Második lépés');
define('_US_2FA_PROMPT', 'Adja meg a hitelesítő alkalmazásából származó kódot');
define('_US_2FA_CODE', 'Hitelesítő kód');
define('_US_2FA_PROMPT_EMAIL', 'Hatjegyű kódot küldtünk a következő címre: %s. Adja meg alább.');
define('_US_2FA_CODE_EMAIL', 'Az e-mailben kapott kód');
define('_US_2FA_SEND', 'Új kód küldése');
define('_US_2FA_SENT', 'Új kódot küldtünk erre a címre: %s. Tíz percig érvényes.');
define('_US_2FA_SEND_WAIT', 'Kevesebb mint egy perce küldtünk kódot. Ellenőrizze a bejövő és a levélszemét mappát, mielőtt újat kérne.');
define('_US_2FA_SEND_FAILED', 'A kódot most nem sikerült elküldeni. Próbálja újra egy kicsit később, vagy használjon helyreállítási kódot.');
define('_US_2FA_EMAIL_SUBJECT', '%s: bejelentkezési kódja');
define('_US_2FA_EMAIL_BODY', 'A(z) %s bejelentkezési kódja:

%s

Ez %d percig érvényes, és egyszer használható. Ha nem Ön kérte, hagyja figyelmen kívül ezt az üzenetet, és fontolja meg a jelszó módosítását.');
define('_US_2FA_RECOVERY', 'Helyreállítási kód használata helyette');
define('_US_2FA_RECOVERY_HINT', 'Minden helyreállítási kód egyszer használható. Egy kód használata e-mailt küld Önnek.');
define('_US_2FA_SUBMIT', 'Folytatás');
define('_US_2FA_STARTAGAIN', 'Ez a bejelentkezés lejárt vagy megszakadt. Kezdje újra.');
define('_US_2FA_BACKTOLOGIN', 'Vissza a bejelentkezési űrlaphoz');
define('_US_2FA_BADCODE', 'Ezt a kódot nem fogadtuk el.');
define('_US_2FA_LOCKED', 'Túl sok próbálkozás. A második lépés tizenöt percre zárolva van; helyreállítási kód még mindig működik.');
define('_US_2FA_UNAVAILABLE', 'A második lépés jelenleg nem érhető el. Helyreállítási kód még mindig működik, vagy lépjen kapcsolatba az oldal adminisztrátorával.');
define('_US_2FA_REQUIRED', 'Ehhez a fiókhoz kétlépcsős hitelesítés van engedélyezve. Kérjük, jelentkezzen be az oldal bejelentkezési oldalán keresztül.');
define('_US_2FA_HTTP_LOGIN', 'Ez a felugró ablak HTTP-n keresztül nem tudja befejezni a kétlépcsős bejelentkezést, mert a jelszó titkosítás nélkül kerülne elküldésre. Használja az oldal bejelentkezését, vagy kérje meg az adminisztrátort, hogy engedélyezze a HTTPS-t az oldalhoz.');
define('_US_2FA_LOCKED_MAIL_SUBJECT', '%s: második lépés zárolva');
define('_US_2FA_LOCKED_MAIL_BODY', 'Öt hibás második lépéses kódot adtak meg a(z) %s fiókjához innen: %s. A második lépés tizenöt percre zárolva van. Ha nem Ön volt, változtassa meg a jelszavát.');
define('_US_2FA_RECOVERY_MAIL_SUBJECT', '%s: helyreállítási kódot használtak');
define('_US_2FA_RECOVERY_MAIL_BODY', 'Helyreállítási kódot használtak a fiókjába való bejelentkezéshez itt: %s, innen: %s. Ez a kód már nem működik. Ha nem Ön volt, változtassa meg a jelszavát, és állítsa vissza a helyreállítási kódjait.');
