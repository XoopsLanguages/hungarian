xoopseditor a XOOPS szerkesztőinek együttesét kínálja

használati útmutató:

1 ellenőrizze a xoops_version.php fájlokat a /xoopseditor/ alatt, hogy megbizonyosodjon arról, hogy újabbak, mint a jelenlegiek

2 feltöltés /xoopseditor/ ide: /XOOPS/class/ => /XOOPS/class/xoopseditor/:
  XOOPS/class/xoopseditor/dhtmlext
  XOOPS/class/xoopseditor/dhtmltextarea
  XOOPS/class/xoopseditor/fckeditor
  XOOPS/class/xoopseditor/koivi
  XOOPS/class/xoopseditor/textarea
  XOOPS/class/xoopseditor/tinymce

3 adott esetben konfigurálja a beállításokat
3.1 ./dhtmlext(összes szerkesztő)/language/: készítse el a helyi nyelvű fájlt az english.php alapján
3.3 ./dhtmlext(összes szerkesztő)/editor_registry.php: állítsa be a szerkesztő konfigurációit: sorrend - megjelenítési sorrend szerkesztőválasztás esetén, 0 letiltott esetén; nohtml - nem html szintaxishoz működik
3.3 ./FCKeditor/module/: másolja a fájlokat a modulok mappáiba, ha modulspecifikus feltöltési engedélyekre, tárolási és szerkesztői beállításokra van szükség
3.3.1 ./FCKeditor/module/fckeditor.config.js: a szerkesztő beállításokhoz általában nem kell módosítani
3.3.2 ./FCKeditor/module/fckeditor.connector.php: a fájlböngészés (és a tárhely feltöltése) mappájának megadásához => XOOPS/uploads/XOOPS_FCK_FOLDER/, a mappát manuálisan kell létrehozni
3.3.3 ./FCKeditor/module/fckeditor.upload.php: adja meg a feltöltési engedélyt és a feltöltési tárhelyet
3.4 XOOPS/uploads/fckeditor/: a mappa létrehozása, ha az FCKeditor engedélyezett
3.5 ./tinymce/tinymce/jscripts/: töltse le helyi nyelvi fájljait a http://tinymce.moxiecode.com/language.php webhelyről

4 ellenőrizze a fájlneveket: a fájlnevek kis- és nagybetűket megkülönböztető rendszere esetén győződjön meg arról, hogy a fájlnevek szó szerint helyesek, azaz az "FCKeditor" nem azonos az "fckeditor"-val.

5 ellenőrizze a /xoopseditor/sampleform.inc.php címet a fejlesztési útmutatóért
