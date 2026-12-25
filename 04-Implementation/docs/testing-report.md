# Raporti i testimit – THE EDIT

**Projekti:** THE EDIT – A Curated Lifestyle Platform for Women  
**Anëtaret e ekipit:** Alina Zenelaj dhe Meneta Zenelaj  
**Datat e testimit:** 22 dhe 25 dhjetor 2026  
**Statusi i testeve automatike:** PASS

## 1. Qëllimi i testimit

Qëllimi i testimit është të verifikohet funksionimi i sistemit THE EDIT, përputhshmëria me kërkesat funksionale dhe jofunksionale, integrimi ndërmjet moduleve dhe zbatimi i rregullave të biznesit.

Testimi mbulon dy modulet kryesore:

- Content Management & Discovery – Alina Zenelaj.
- Personalization & Recommendations – Meneta Zenelaj.

Gjithashtu, testohen funksionalitetet e përbashkëta të autentikimit, autorizimit dhe komunikimit ndërmjet moduleve.

## 2. Mjedisi i testimit

Testimi është realizuar në dy mjedise të ndryshme.

| Komponenti | Testimi fillestar – 22.12.2026 | Testimi përfundimtar – 25.12.2026 |
|---|---|---|
| Sistemi operativ | Linux x86_64 | Windows |
| PHP | 8.3.6 | 8.6.1 |
| Databaza | MariaDB 10.11.14 | MySQL/MariaDB përmes XAMPP |
| Serveri web | Apache 2.4.58 dhe PHP built-in server | Apache përmes XAMPP |
| PHPUnit | 11.5.58 | 11.5.58 |
| Composer | — | 2.11.4 |
| Browser | Chromium | Google Chrome |
| Mjedisi i zhvillimit | Linux | Visual Studio Code |

## 3. Testet automatike

Testimi automatik është organizuar në tri kategori:

- Unit Testing
- Integration Testing
- Feature Testing

Testet ekzekutohen nga direktoria `04-Implementation` me komandën:

```bash
php vendor/phpunit/phpunit/phpunit
```

### 3.1. Rezultatet e testimit

| Treguesi | 22.12.2026 | 25.12.2026 |
|---|---:|---:|
| Numri i testeve | 136 | 136 |
| Assertions | 256 | 256 |
| Teste të kaluara | 136 | 136 |
| Teste të dështuara | 0 | 0 |
| Përqindja e suksesit | 100% | 100% |
| Koha e ekzekutimit | Rreth 2 sekonda | 14.581 sekonda |

Rezultati i ekzekutimit përfundimtar:

```text
OK (136 tests, 256 assertions)
Time: 00:14.581
Memory: 12.00 MB
```

### 3.2. Shpërndarja e testeve

| Suita | Klasa | Teste |
|---|---|---:|
| Unit | ArticleStatusTest | 36 |
| Unit | ContentValidationServiceTest | 13 |
| Unit | ArticleContentRendererTest | 2 |
| Unit | PreferenceBasedStrategyTest | 11 |
| Unit | RecommendationEngineTest | 7 |
| Unit | TestDatabaseTest | 4 |
| Integration | ContentManagementTest | 15 |
| Integration | PersonalizationTest | 13 |
| Integration | AuthenticationTest | 11 |
| Integration | PublishingToReadingJourneyTest | 1 |
| Feature | ApplicationTest | 23 |
| **Gjithsej** | | **136** |

### 3.3. Përmbledhja sipas kategorive

| Kategoria | Numri i testeve | Rezultati |
|---|---:|---|
| Unit Testing | 73 | PASS |
| Integration Testing | 40 | PASS |
| Feature Testing | 23 | PASS |
| **Gjithsej** | **136** | **PASS** |

Unit Tests janë ekzekutuar gjithashtu veçmas në mjedisin Windows, me rezultatin:

```text
OK (73 tests, 95 assertions)
Time: 00:00.154
Memory: 10.00 MB
```

### 3.4. Izolimi i databazës së testimit

Testet Integration dhe Feature përdorin një databazë të dedikuar për testim, emri i së cilës duhet të përfundojë me `_test`.

Klasa `TestDatabase` refuzon emrat e databazave që nuk përmbushin këtë kusht, duke mbrojtur databazën kryesore nga operacionet e pastrimit gjatë testimit.

Ky mekanizëm verifikohet nga klasa `TestDatabaseTest`.

### 3.5. Kontrolli i efektivitetit të testeve

Gjatë testimit fillestar, në një kopje të dedikuar për prova, janë aplikuar qëllimisht ndryshime të pasakta në kod për të kontrolluar aftësinë e testeve për identifikimin e gabimeve.

| Ndryshimi i gabuar | Teste të dështuara |
|---|---:|
| Pesha e interesit 60 në vend të 50 | 8 |
| Lejimi i fshirjes ose ripublikimit të artikullit të publikuar | 4 |
| Heqja e kontrollit të pronësisë së koleksionit | 1 |
| Heqja e kontrollit të pronësisë së artikullit | 1 |
| Heqja e kontrollit CSRF | 1 |
| Heqja e kontrollit të fjalëkalimit | 1 |

Këto rezultate tregojnë se testet identifikojnë regresione në logjikën e biznesit, autorizim dhe siguri për skenarët e kontrolluar.

## 4. Mbulimi i kërkesave funksionale

| Fusha funksionale | Klasat përkatëse të testimit |
|---|---|
| Krijimi, përditësimi, validimi, publikimi dhe fshirja e artikujve | ContentManagementTest, ContentValidationServiceTest, ArticleStatusTest |
| Kërkimi dhe filtrimi i përmbajtjes | ContentManagementTest |
| Menaxhimi i preferencave | PersonalizationTest |
| Gjenerimi dhe renditja e rekomandimeve | PreferenceBasedStrategyTest, RecommendationEngineTest |
| Ndërrimi i strategjisë së rekomandimeve | RecommendationEngineTest |
| Ruajtja dhe largimi i artikujve nga koleksionet | PersonalizationTest |
| Kontrolli i pronësisë dhe autorizimit | ContentManagementTest, PersonalizationTest, AuthenticationTest |
| Regjistrimi, autentikimi dhe menaxhimi i roleve | AuthenticationTest |
| Integrimi ndërmjet editorit dhe lexuesit | PublishingToReadingJourneyTest |
| Sjellja e aplikacionit në nivel funksional | ApplicationTest |

## 5. Testimi manual në Windows me XAMPP

Më 25 dhjetor 2026, aplikacioni është ekzekutuar lokalisht në Windows përmes XAMPP dhe është kontrolluar në adresën:

`http://localhost/the-edit/`

Testimi manual ka përfshirë funksionalitetet kryesore të të dy moduleve.

### 5.1. Content Management & Discovery – Alina Zenelaj

| Skenari | Rezultati i vëzhguar | Statusi |
|---|---|---|
| Hapja e aplikacionit | Faqja kryesore ngarkohet | PASS |
| Kërkimi i artikujve | Kërkimi skincare kthen 6 artikuj | PASS |
| Filtrimi i përmbajtjes | Sistemi shfaq rezultate me filtrat e aplikuar | PASS |
| Autentikimi si editor | Hapet paneli i editorit | PASS |
| Shfaqja e artikujve | Paraqiten artikujt dhe statuset e tyre | PASS |
| Validimi i artikullit | Artikulli Notes on Pearls plotëson gjashtë rregullat e validimit | PASS |
| Publikimi i artikullit | Statusi ndryshon nga Draft në Published | PASS |

### 5.2. Personalization & Recommendations – Meneta Zenelaj

| Skenari | Rezultati i vëzhguar | Statusi |
|---|---|---|
| Autentikimi si lexuese | Hapet llogaria e lexueses Amelia | PASS |
| Gjenerimi i rekomandimeve | Shfaqen rekomandimet e personalizuara | PASS |
| Shfaqja e përputhshmërisë | Paraqiten përqindjet e përputhjes | PASS |
| Shpjegimi i rekomandimeve | Paraqiten arsyet e rekomandimit të artikujve | PASS |
| Ndryshimi i interesave | Artikujt Fashion marrin përparësi pas përditësimit | PASS |
| Ndryshimi i llojit të lëkurës | Preferenca e re Oily skin shfaqet në profilin e rekomandimeve | PASS |
| Ndryshimi i buxhetit | Përditësimi u konfirmua gjatë testimit manual | PASS |
| Krijimi i koleksionit | Krijohet një koleksion personal | PASS |
| Ruajtja e artikullit | Artikulli The 2026 Capsule Wardrobe ruhet në koleksion | PASS |
| Shfaqja e koleksionit | Shfaqet artikulli dhe data e ruajtjes | PASS |
| Largimi i artikullit | Koleksioni shfaq 0 artikuj dhe gjendjen bosh | PASS |

## 6. Testimi i performancës

Testimi fillestar i performancës është realizuar më 22 dhjetor 2026 për kërkesën NFR01 dhe skenarët QS01 dhe QS03.

Komanda:

```bash
php tests/Performance/measure.php
```

Parametrat e testimit:

- 1.000 artikuj të publikuar.
- Rreth 400 fjalë për artikull.
- 20 kërkesa për secilin skenar.
- Kufiri i përcaktuar: 2.000 ms.

| Skenari | Mediana | Mesatarja | Maksimumi |
|---|---:|---:|---:|
| Kërkimi me fjalë kyçe | 25.3 ms | 25.9 ms | 30.1 ms |
| Sugjerimet e kërkimit në JSON | 23.6 ms | 24.3 ms | 29.8 ms |
| Filtrimi sipas kategorisë | 3.9 ms | 4.1 ms | 5.0 ms |
| Gjenerimi, renditja dhe ruajtja e rekomandimeve | 40.2 ms | 41.8 ms | 67.6 ms |
| Faqja For You me rekomandime të ruajtura | 47.9 ms | 47.9 ms | 68.9 ms |

Të gjitha matjet e realizuara në këtë mjedis janë nën kufirin e përcaktuar prej 2.000 ms.

Megjithatë, matjet përfaqësojnë përpunimin lokal me një përdorues, pa përfshirë vonesën e rrjetit dhe kohën e renderimit në browser.

Matjet e performancës nuk janë përsëritur gjatë testimit përfundimtar në Windows. Prandaj, rezultatet nuk duhet të interpretohen si garanci për performancën në një mjedis prodhimi.

## 7. Testimi i ndërfaqes dhe sigurisë

Kontrollet e mëposhtme janë dokumentuar gjatë testimit fillestar më 22 dhjetor 2026.

| Kontrolli | Rezultati i raportuar |
|---|---|
| Navigimi si vizitore, lexuese dhe editore | Nuk janë identifikuar lidhje të prishura pas korrigjimit |
| Responsive Design | Nuk është identifikuar lëvizje horizontale e padëshiruar në gjerësitë e testuara |
| Instalimi me databazë të re | Funksionon |
| Draft, ngarkimi i fotografisë, publikimi, unpublish dhe fshirja | Funksionojnë |
| Regjistrimi dhe konfigurimi i preferencave | Funksionojnë |
| Mbrojtja e skedarëve të brendshëm | Kërkesat për skedarët e testuar kthejnë HTTP 404 |
| Kontrolli i përmbajtjes HTML | Përmbajtja e testuar me script shfaqet si tekst |
| Accessibility Testing me axe-core | Nuk janë raportuar probleme serioze ose kritike pas korrigjimeve |

## 8. Kufizimet e testimit

Megjithëse të gjitha testet automatike kanë kaluar me sukses, mbeten disa kufizime:

- PHP 8.2 nuk është testuar drejtpërdrejt.
- Versioni specifik i databazës së instaluar përmes XAMPP nuk është verifikuar gjatë testimit përfundimtar.
- Safari dhe Firefox nuk janë testuar drejtpërdrejt.
- Nuk është realizuar testim me një numër të madh përdoruesish njëkohësisht.
- Nuk është realizuar testim formal me përdoruese reale.
- Performanca nuk është matur në një mjedis prodhimi me vonesë rrjeti.
- Nuk është matur veçmas ndikimi i ndryshimit të çdo rregulli të validimit në mirëmbajtjen e sistemit.
- Kalimi i testeve të strategjisë së rekomandimeve nuk provon automatikisht çdo skenar të ndryshimit të strategjisë dhe rifreskimit të rekomandimeve të ruajtura.

Këto kufizime përfaqësojnë mundësi për testim dhe përmirësim të mëtejshëm.

## 9. Përfundimi

Testimi i realizuar në dy mjedise të ndryshme konfirmon funksionimin e skenarëve të mbuluar nga testet automatike të sistemit THE EDIT.

Në ekzekutimin përfundimtar janë kaluar me sukses të gjitha 136 testet, me 256 assertions dhe pa asnjë test të dështuar.

Testimi manual ka demonstruar funksionimin e proceseve kryesore të menaxhimit dhe publikimit të përmbajtjes, personalizimit të rekomandimeve dhe organizimit të artikujve në koleksione personale.

Rezultatet mbështesin përputhshmërinë e implementimit me kërkesat funksionale të mbuluara nga testimi dhe ofrojnë evidencë për integrimin ndërmjet moduleve të zhvilluara nga Alina Zenelaj dhe Meneta Zenelaj.

Në bazë të rezultateve të dokumentuara, sistemi konsiderohet funksional për skenarët e testuar dhe i gatshëm për demonstrim akademik, duke marrë parasysh kufizimet e identifikuara.

**Rezultati përfundimtar: PASS – 136/136 automated tests.**
