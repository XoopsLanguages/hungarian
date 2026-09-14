<?php
/**
 * Two-factor management strings.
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

define('_US_2FAM_TITLE', 'Kétlépcsős hitelesítés');
define('_US_2FAM_PASSWORD', 'Jelenlegi jelszava');
define('_US_2FAM_ENABLE', 'Hitelesítő beállítása');
define('_US_2FAM_CONFIRM', 'Hitelesítő megerősítése');
define('_US_2FAM_CHOOSE', 'Válassza ki, hogyan szeretné megkapni a második lépést: hitelesítő alkalmazással vagy e-mailben küldött kóddal.');
define('_US_2FAM_ENABLE_EMAIL', 'E-mail kódok használata');
define('_US_2FAM_EMAIL_HELP', 'E-mail kódok: minden bejelentkezéskor egy hatjegyű kódot küldünk erre a címre: %s. Kevésbé biztonságos, mint egy hitelesítő alkalmazás, mert bárki, aki hozzáfér az e-mailjéhez, teljesítheti ezt a lépést.');
define('_US_2FAM_EMAIL_STEP', 'Hatjegyű kódot küldtünk a következő címre: %s. Adja meg alább a megerősítéshez. Tíz percig érvényes.');
define('_US_2FAM_CONFIRM_EMAIL', 'E-mail kódok megerősítése');
define('_US_2FAM_CODE_HELP_EMAIL', 'Az imént küldött e-mailben található hatjegyű kód.');
define('_US_2FAM_ENABLED_EMAIL', 'Az e-mail kódok be vannak állítva. A módosításhoz adja meg jelenlegi jelszavát és az e-mailben küldött kódot, vagy egy helyreállítási kódot. A kód kéréséhez használja az alábbi gombot.');
define('_US_2FAM_SEND', 'Küldjön kódot');
define('_US_2FAM_MANUAL', 'Kézi beállítási kulcs');
define('_US_2FAM_SCAN', 'QR-kód a hitelesítő alkalmazáshoz');
define('_US_2FAM_STEP_APP', 'Szüksége van egy hitelesítőre: bármely alkalmazás vagy jelszókezelő, amely időalapú egyszeri kódokat (TOTP) generál, megfelel, telefonon vagy számítógépen. Ha még nincs ilyen, először telepítsen egyet választása szerint (pl. Google Authenticator, Microsoft Authenticator, Aegis vagy FreeOTP).');
define('_US_2FAM_STEP_ADD', 'Az alkalmazásban adjon hozzá egy fiókot: olvassa be ezt a QR-kódot, vagy válassza a kézi bevitelt, és írja be az alább látható beállítási kulcsot.');
define('_US_2FAM_STEP_CODE', 'Az alkalmazás most egy hatjegyű kódot mutat, amely 30 másodpercenként változik. Írja be az éppen megjelenő kódot az alábbi mezőbe, és erősítse meg.');
define('_US_2FAM_CODE_HELP', 'A hatjegyű kód, amelyet a hitelesítő alkalmazása éppen mutat.');
define('_US_2FAM_HTTP', 'Ez a kapcsolat egyszerű HTTP-t használ. A jelszava, munkamenete, hitelesítő beállítási kulcsa és helyreállítási kódjai elfoghatók. Amikor lehetséges, használjon HTTPS-t.');
define('_US_2FAM_CODES', 'Mentse el most ezeket a helyreállítási kódokat');
define('_US_2FAM_CODES_HELP', 'Minden kód egyszer használható. Ezek a kódok többé nem jelennek meg. Tárolja őket biztonságos helyen, a fióktól elkülönítve.');
define('_US_2FAM_DISABLE', 'Kétlépcsős hitelesítés letiltása');
define('_US_2FAM_REGENERATE', 'Helyreállítási kódok cseréje');
define('_US_2FAM_ENABLED', 'Egy hitelesítő be van állítva. A módosításhoz adja meg jelenlegi jelszavát, valamint egy hitelesítő vagy helyreállítási kódot.');
define('_US_2FAM_DISABLED', 'A kétlépcsős hitelesítés le van tiltva.');
define('_US_2FAM_PAUSED', 'Az oldal szüneteltette a kétlépcsős kihívásokat. A tényezője megmarad, és az „emlékezz rám” funkció továbbra sem érhető el a beállított fiókok esetén.');
define('_US_2FAM_UNAVAILABLE', 'A kétlépcsős beállítás vagy kezelés nem érhető el. Kérjük, lépjen kapcsolatba az oldal adminisztrátorával.');
define('_US_2FAM_STARTAGAIN', 'A beállítás lejárt, vagy a fiók megváltozott. Adja meg jelszavát a beállítás újrakezdéséhez.');
define('_US_2FAM_BADPASSWORD', 'Jelenlegi jelszavát nem fogadtuk el.');
define('_US_2FAM_RESET', 'Ezen felhasználó kétlépcsős hitelesítésének visszaállítása');
define('_US_2FAM_STATUS_NONE', 'Nincs beállítva');
define('_US_2FAM_STATUS_TOTP', 'Hitelesítő alkalmazás beállítva');
define('_US_2FAM_STATUS_EMAIL', 'E-mail kódok beállítva');
define('_US_2FAM_STATUS_UNAVAILABLE', 'Állapot nem érhető el');
define('_US_2FAM_RESET_HELP', 'Ez letiltja a felhasználó második tényezőjét, bármelyik módszert is állította be, és visszavonja a helyreállítási kódjait és az „emlékezz rám” sütiket. A már bejelentkezett munkamenetek aktívak maradnak. A megerősítéshez adja meg saját adminisztrátori jelszavát.');
define('_US_2FAM_RESET_DONE', 'A felhasználó kétlépcsős hitelesítése vissza lett állítva.');
define('_US_2FAM_BACK', 'Vissza a fiókhoz');
define('_US_2FAM_DONE', 'A kétlépcsős hitelesítés engedélyezve van.');
define('_US_2FAM_REPLACED', 'A korábbi helyreállítási kódokat visszavontuk.');
define('_US_2FAM_NOTICE_SUBJECT', '%s: a kétlépcsős hitelesítés megváltozott');
define('_US_2FAM_NOTICE_BODY', 'A(z) %s fiókjának kétlépcsős hitelesítését vagy helyreállítási kódjait módosították innen: %s. Ha nem Ön volt, lépjen kapcsolatba az oldal adminisztrátorával.');
define('_US_2FAM_RESET_SUBJECT', '%s: egy adminisztrátor visszaállította a kétlépcsős hitelesítését');
define('_US_2FAM_RESET_BODY', 'Egy adminisztrátor letiltotta a második tényezőjét, és visszavonta annak helyreállítási kódjait itt: %s, innen: %s. A már bejelentkezett munkamenetek aktívak maradnak. Jelentkezzen be, és állítsa be újra a kétlépcsős hitelesítést. Lépjen kapcsolatba az oldal adminisztrátorával, ha ez váratlan volt.');
