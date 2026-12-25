# Instalimi në Windows me XAMPP

Adresa e aplikacionit pas instalimit: **http://localhost/the-edit/**

## Rruga e shkurtër (5 hapa)

1. Instalo **XAMPP me PHP 8.2 ose më të ri** nga [apachefriends.org](https://www.apachefriends.org/).
2. Kopjo dosjen `04-Implementation` te `C:\xampp\htdocs\` dhe riemërtoje **`the-edit`**. Brenda `C:\xampp\htdocs\the-edit` duhet të shihen menjëherë dosjet `public`, `src` dhe `database`.
3. Hap **XAMPP Control Panel** dhe kliko **Start** te **Apache** dhe te **MySQL**. Të dyja duhet të bëhen të gjelbra.
4. Hap në browser **http://localhost/the-edit/**.
5. Kliko butonin **Set up the database**. Aplikacioni krijon databazën `the_edit`, tabelat dhe përmbajtjen demonstruese, pastaj hap faqen kryesore.

Nuk duhet `.env`, nuk duhet Composer dhe nuk duhet asnjë skedar `.bat`.

## Llogaritë demonstruese

Këto llogari janë vetëm për përdorim lokal. Fjalëkalimet ruhen në databazë si hash.

| Roli | Email | Fjalëkalimi | Çfarë tregon |
|---|---|---|---|
| Editor | `editor@theedit.test` | `Editor2026!` | Artikujt e beauty, skincare dhe fashion |
| Editor | `editor2@theedit.test` | `Editor2026!` | Artikujt e wellness dhe lifestyle; provon ownership |
| Reader | `amelia@theedit.test` | `Reader2026!` | Beauty + skincare, lëkurë e thatë, buxhet mesatar |
| Reader | `nora@theedit.test` | `Reader2026!` | Fashion + lifestyle, lëkurë e yndyrshme, buxhet premium |

## Të 14 pikat, të shpjeguara

**1. Ku vendoset projekti.** `C:\xampp\htdocs\the-edit`. Emri i dosjes mund të jetë tjetër; atëherë ndryshon edhe adresa, p.sh. `http://localhost/emri-tjeter/`. Aplikacioni e gjen vetë adresën.

**2. Si niset Apache.** XAMPP Control Panel, rreshti Apache, butoni **Start**.

**3. Si niset MySQL.** I njëjti panel, rreshti MySQL, butoni **Start**. XAMPP në fakt përdor MariaDB, që punon me të njëjtat komanda.

**4. Si krijohet databaza.** Me butonin **Set up the database**. Me dorë: hap http://localhost/phpmyadmin, kliko **New**, shkruaj `the_edit`, zgjidh `utf8mb4_unicode_ci` dhe kliko **Create**.

**5. Si importohet `schema.sql`.** Vetëm nëse e bën me dorë: në phpMyAdmin kliko databazën `the_edit`, pastaj **Import**, zgjidh `database/schema.sql` dhe kliko **Import**.

**6. Si importohet `seed.sql`.** Njësoj si më lart, pas `schema.sql`, me skedarin `database/seed.sql`. Databaza duhet të jetë bosh.

**7. Konfigurimi.** Vlerat fillestare janë ato të XAMPP: host `127.0.0.1`, porti `3306`, përdoruesi `root`, pa fjalëkalim. Nëse i ke ndryshe, kopjo `.env.example` me emrin `.env` dhe ndrysho vlerat. `.env` nuk dërgohet kurrë në GitHub (është në `.gitignore`).

| Variabla | Kuptimi |
|---|---|
| `APP_ENV` | `local` lejon butonin e instalimit në këtë kompjuter; çdo vlerë tjetër e fsheh |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` | Lidhja me databazën |
| `DB_TEST_NAME` | Opsionale: emri i databazës së testeve, gjithmonë me `_test` në fund |
| `RECOMMENDATION_STRATEGY` | `preference` (50/30/20) ose `interest` (vetëm interesi) |

**8. Composer.** Aplikacioni punon pa të, sepse `src/bootstrap.php` ka ngarkues të vetin të klasave. Composer duhet vetëm për testet. Në arkivin ZIP dosja `vendor` është e përfshirë. Kur projekti merret nga GitHub, `vendor` mungon: instalo [Composer](https://getcomposer.org/) dhe shkruaj `composer install` brenda dosjes.

**9. Document root.** Në nëndosje nuk ndryshohet asgjë: `.htaccess` i dërgon të gjitha kërkesat te `public/`, prandaj kodi, `.env` dhe SQL nuk hapen nga browser-i. Për virtual host, shto te `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName theedit.local
    DocumentRoot "C:/xampp/htdocs/the-edit/public"
    <Directory "C:/xampp/htdocs/the-edit/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Pastaj shto `127.0.0.1 theedit.local` te `C:\Windows\System32\drivers\etc\hosts` (Notepad me *Run as administrator*) dhe rinise Apache.

**10. Hapja në browser.** http://localhost/the-edit/

**11. Pjesa e Reader.** Kliko **Sign in** dhe hyr me `amelia@theedit.test`, ose kliko **Create your account**. Llogaria e re hap tri pyetjet dhe pastaj rekomandimet. Adresat: `/for-you`, `/collections`, `/profile`, `/preferences`.

**12. Paneli i Editor.** Hyr me `editor@theedit.test`. Paneli hapet te http://localhost/the-edit/editor. Llogaritë Editor nuk krijohen nga regjistrimi publik.

**13. Testet.** Në File Explorer hap `C:\xampp\htdocs\the-edit`, kliko me të djathtën në hapësirë boshe, **Open in Terminal**, dhe shkruaj:

```powershell
C:\xampp\php\php.exe vendor\bin\phpunit
C:\xampp\php\php.exe tests\Performance\measure.php
```

MySQL duhet të jetë i ndezur. Testet krijojnë vetë `the_edit_test` dhe refuzojnë çdo databazë që nuk mbaron me `_test`, prandaj `the_edit` nuk preket.

**14. Problemet e zakonshme.**

| Problemi | Zgjidhja |
|---|---|
| Apache nuk niset | Porti 80 është i zënë (shpesh nga IIS ose një program tjetër). XAMPP: **Config** te Apache, `httpd.conf`, ndrysho `Listen 80` në `Listen 8080`, pastaj hap http://localhost:8080/the-edit/ |
| MySQL nuk niset ose përdor port tjetër | Shiko portin te kolona **Port(s)** në XAMPP dhe shkruaje te `DB_PORT` në `.env` |
| Faqja thotë *One last step* edhe pas butonit | MySQL nuk është ndezur, ose `root` ka fjalëkalim. Ndize MySQL ose shkruaj fjalëkalimin te `.env` |
| *already contains data* | Databaza ekziston. Instaluesi nuk fshin kurrë të dhëna. Për fillim nga e para: në phpMyAdmin fshi vetë `the_edit`, pastaj hap përsëri faqen |
| 404 nga Apache te çdo faqe e brendshme | `mod_rewrite` ose `AllowOverride All` mungon te `httpd.conf`; në XAMPP të dyja janë aktive që nga instalimi |
| Faqe pa stil | Hap `http://localhost/the-edit/`, jo skedarin me dy klikime |
| Mesazhi *Something went wrong* | Shkaku teknik është te `storage/logs/application.log` |
| Ngarkimi i fotos refuzohet | Vetëm JPG, PNG ose WebP nën 5 MB. PHP e XAMPP mund të ketë kufi më të vogël: `upload_max_filesize` te `php.ini` |
| `php` nuk njihet në Terminal | Përdor rrugën e plotë `C:\xampp\php\php.exe` |

## Pa Apache

Nga dosja e projektit: `C:\xampp\php\php.exe -S localhost:8000 -t public public\index.php`, pastaj http://localhost:8000. MySQL duhet të jetë i ndezur.

## Çfarë është provuar

Instalimi me buton, puna në nëndosjen `/the-edit` dhe mbrojtja e skedarëve u provuan me Apache 2.4 dhe MariaDB 10.11 në Linux. **Në Windows me XAMPP nuk është provuar ende.** Bëjeni një herë hap pas hapi para mbrojtjes.
