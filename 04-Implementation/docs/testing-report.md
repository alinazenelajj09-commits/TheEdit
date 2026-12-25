# Raporti i testimit

Data: 22 dhjetor 2026. Të gjitha rezultatet më poshtë vijnë nga ekzekutime reale të këtij versioni.

## Mjedisi

| | |
|---|---|
| Sistemi | Linux x86_64, 4 bërthama Intel Xeon |
| PHP | 8.3.6 |
| Databaza | MariaDB 10.11.14 |
| Serveri web | Apache 2.4.58 në nëndosjen `/the-edit`, dhe serveri i integruar i PHP |
| PHPUnit | 11.5.58 |
| Browser | Chromium |

## 1. Testet automatike

```text
OK (136 tests, 256 assertions)     rreth 2 sekonda
```

| Suita | Klasa | Teste |
|---|---|---:|
| Unit | `ArticleStatusTest` (të 36 kombinimet e gjendjeve) | 36 |
| Unit | `ContentValidationServiceTest` | 13 |
| Unit | `ArticleContentRendererTest` | 2 |
| Unit | `PreferenceBasedStrategyTest` | 11 |
| Unit | `RecommendationEngineTest` | 7 |
| Unit | `TestDatabaseTest` | 4 |
| Integration | `ContentManagementTest` | 15 |
| Integration | `PersonalizationTest` | 13 |
| Integration | `AuthenticationTest` | 11 |
| Integration | `PublishingToReadingJourneyTest` | 1 |
| Feature | `ApplicationTest` | 23 |

Testet Integration dhe Feature përdorin vetëm një databazë me `_test` në fund të emrit. `TestDatabase` refuzon çdo emër tjetër para se të fshijë diçka, dhe `TestDatabaseTest` e provon këtë.

### A i kapin testet gabimet?

Në një kopje prove, kodi u prish qëllimisht gjashtë herë. Çdo herë të paktën një test dështoi:

| Ndryshimi i gabuar | Teste që dështuan |
|---|---:|
| Pesha e interesit 60 në vend të 50 | 8 |
| Një artikull i publikuar mund të fshihet ose ripublikohet | 4 |
| Kontrolli i pronësisë së koleksionit i hequr | 1 |
| Kontrolli i pronësisë së artikullit i hequr | 1 |
| Kontrolli CSRF i hequr | 1 |
| Kontrolli i fjalëkalimit i hequr | 1 |

### Skenarët e kërkuar

| Fusha | Ku provohen |
|---|---|
| Krijim, titull/përmbajtje/kategori/burim i pavlefshëm, përditësim, pronësi, publikim, publikim i dyfishtë, gjendja pas dështimit, unpublish, fshirje, kërkim, filtrim | `ContentManagementTest`, `ContentValidationServiceTest`, `ArticleStatusTest` |
| Preferencat, rezultatet 100 dhe 80, normalizimi, mungesa e preferencave, lista bosh, renditja, ndërrimi i strategjisë, ruajtja e dyfishtë, koleksioni i huaj, heqja e ruajtjes, artikujt unpublished | `PersonalizationTest`, `PreferenceBasedStrategyTest`, `RecommendationEngineTest` |
| Regjistrim, email i dyfishtë, login, fjalëkalim i gabuar, logout, role, pronësi | `AuthenticationTest` |
| Rruga e plotë nga editorja te lexuesja dhe prapa | `PublishingToReadingJourneyTest` |

## 2. Performanca (NFR01, QS01, QS03)

Komanda: `php tests/Performance/measure.php`. Të dhënat: **1.000 artikuj të publikuar** me nga 400 fjalë. **20 kërkesa** për çdo skenar. Kufiri: 2.000 ms.

| Skenari | Mediana | Mesatarja | Më e ngadalta |
|---|---:|---:|---:|
| Kërkim me fjalë, faqe HTML | 25,3 ms | 25,9 ms | 30,1 ms |
| Sugjerimet e kërkimit, JSON | 23,6 ms | 24,3 ms | 29,8 ms |
| Filtrim sipas kategorisë, faqe HTML | 3,9 ms | 4,1 ms | 5,0 ms |
| Gjenerim, renditje dhe ruajtje e rekomandimeve | 40,2 ms | 41,8 ms | 67,6 ms |
| Faqja *For You* me rezultate të ruajtura | 47,9 ms | 47,9 ms | 68,9 ms |

**Kufijtë e matjes:** një përdorues në të njëjtën kohë, databaza në të njëjtin kompjuter, pa rrjetin dhe pa kohën që i duhet browser-it për vizatim. Në kompjuterin tuaj numrat do të jenë të tjerë; ekzekutoni komandën dhe shkruani rezultatet tuaja.

## 3. Kontrolli në browser

| Kontrolli | Rezultati |
|---|---|
| Të gjitha lidhjet, si vizitore (98 faqe), Reader (100) dhe Editor (142), me Apache në nëndosje | Asnjë lidhje e prishur, asnjë paralajmërim PHP, asnjë gabim JavaScript, asnjë foto e prishur. Një lidhje te *Privacy* çonte editoren te një faqe e ndaluar; u hoq |
| 30 adresa në 9 gjerësi: 320, 375, 390, 430, 768, 1024, 1280, 1440, 1920 px | Asnjë lëvizje horizontale e padëshiruar |
| Instalimi me një klik, databazë e re | Funksionon |
| Draft, ngarkim fotoje, publikim, faqe publike, unpublish, fshirje | Funksionon; `<script>` në tekst shfaqet si tekst |
| Regjistrim, tri pyetjet, rekomandimet, në madhësi telefoni | Funksionon |
| Hapja e `.env`, `src/`, `database/schema.sql`, `composer.json` nga browser-i | 404 |
| axe-core, 21 faqe në 1280 dhe 375 px | Asnjë problem serioz ose kritik; dy vërejtje të moderuara për landmarks u rregulluan |

## 4. Çfarë nuk është verifikuar

- **Windows me XAMPP**: nuk kishte qasje në një kompjuter të tillë.
- MySQL 8 dhe MariaDB 10.4 (versioni i XAMPP): skema përdor vetëm mundësi që ekzistojnë edhe aty, por u ekzekutua vetëm në MariaDB 10.11.
- PHP 8.2: kodi dhe paketat e lejojnë, por testet u ekzekutuan në PHP 8.3.
- Safari, Firefox dhe telefona realë.
- Shumë përdorues njëkohësisht dhe testim me përdoruese reale.
