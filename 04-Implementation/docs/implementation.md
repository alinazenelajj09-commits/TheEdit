# 4. Implementimi i sistemit (Software Implementation)

Ky kapitull përshkruan realizimin e THE EDIT sipas modelit konceptual, SAD dhe DDD. Kodi gjendet te dosja `04-Implementation`. Shtigjet më poshtë janë brenda saj.

## 4.1 Teknologjitë dhe mjedisi i zhvillimit

| Teknologjia | Përdorimi | Arsyeja |
|---|---|---|
| PHP 8.2+ | Logjika e aplikacionit | Klasa, ndërfaqe, `enum`, `readonly` dhe tipa; punon në XAMPP |
| MySQL / MariaDB | Ruajtja e të dhënave | Lidhje, çelësa unikë dhe transaksione |
| PDO | Qasja në databazë | Prepared statements |
| HTML, CSS, JavaScript | Ndërfaqja | Pa framework, që çdo pjesë të mund të shpjegohet |
| Composer dhe PHPUnit 11 | Testet | Standardi i PHP |
| Apache (XAMPP) | Serveri lokal | `.htaccess` i dërgon kërkesat te `public/index.php` |

Nuk është përdorur framework, që shtresat, Facade, Strategy dhe dependency injection të shihen drejtpërdrejt në kod. Udhëzimet e instalimit janë te [installation.md](installation.md).

## 4.2 Struktura e projektit dhe realizimi i arkitekturës

Arkitektura është **Three-Layer Architecture with Functional Modularization**.

| Shtresa | Paketat | Përgjegjësia |
|---|---|---|
| Presentation | `content.presentation`, `personalization.presentation`, `shared.presentation` dhe `views/` | Lexon kërkesën, thërret biznesin, shfaq faqen |
| Business Logic | `content.business`, `personalization.business`, `shared.business` | Rregullat, lejet dhe rendi i hapave |
| Data Access | `content.data`, `personalization.data`, `shared.data` | SQL dhe kthimi i rreshtave në objekte |

Paketat `domain` mbajnë klasat e domenit që përdoren nga shtresat.

```text
src/theedit/
├── content/            Alina: presentation, business, data, domain
├── personalization/    Meneta: presentation, business, data, domain
└── shared/             presentation, business, data, domain, configuration
```

**Rruga e një kërkese:** `public/index.php` krijon `Request`; `Application` gjen rrugën dhe kontrollon CSRF; klasa UI thërret shërbimin; shërbimi përdor repository; `View` kthen HTML.

**Dependency injection:** klasat i marrin varësitë në konstruktor. `shared/configuration/ComponentFactory.php` është vendi i vetëm ku zgjidhen klasat konkrete.

**Modeli i domenit:** `User` është klasë abstrakte; `Editor` dhe `Reader` e trashëgojnë. `Article`, `Category`, `Preference`, `Recommendation`, `Collection` dhe `SavedArticle` plotësojnë nëntë klasat e dokumentuara. Vetitë janë `private` dhe ndryshojnë vetëm përmes metodave. Për shembull, `Article` ndryshon gjendje vetëm me `transitionTo()`.

## 4.3 Implementimi – Content Management & Discovery

*Përgjegjëse: Alina Zenelaj*

| Shtresa | Klasat |
|---|---|
| Presentation | `ArticleManagementUI`, `ContentDiscoveryUI` |
| Business Logic | `ContentManagementFacade`, `ArticleManagementService`, `ContentValidationService`, `PublicationService`, `ContentDiscoveryService`, `CoverImageService` |
| Data Access | `ArticleRepository`, `CategoryRepository`, `IPublishedContent`, `CoverImageStorage` |
| Domain | `Editor`, `Article`, `Category`, `ArticleStatus` |

**Cikli i artikullit** (`content/domain/ArticleStatus.php`):

| Nga | Lejohet te |
|---|---|
| Draft | Under Validation, Deleted |
| Under Validation | Validated, ose kthim te Draft / Unpublished |
| Validated | Published, ose kthim te Draft / Unpublished |
| Published | Unpublished |
| Unpublished | Under Validation, Deleted |

**Validimi** (`ContentValidationService::check()`): titulli 5–160 karaktere, hyrja 20–320, teksti së paku 200, burimi me emër ose adresë e vlefshme, kategori ekzistuese dhe përshkrim për foton.

**Publikimi me Facade:** `ContentManagementFacade::publishArticle()` kontrollon rolin dhe pronësinë, kalon artikullin në Under Validation, e validon, e kalon në Validated dhe Published, dhe vendos datën. Të gjitha ndodhin në një transaksion. Kur një hap dështon, artikulli kthehet në gjendjen e mëparshme. Diagrami është te [design-patterns.md](design-patterns.md).

**Zbulimi:** `ContentDiscoveryService` kërkon me fjalë dhe filtron sipas kategorisë, llojit të lëkurës dhe buxhetit. Çdo query kufizohet te `published`.

![Validimi i një drafti të paplotë](screenshots/13-editor-validation.jpg)

## 4.4 Implementimi – Personalization & Recommendations

*Përgjegjëse: Meneta Zenelaj*

| Shtresa | Klasat |
|---|---|
| Presentation | `PreferenceSettingsUI`, `RecommendationsUI`, `PersonalCollectionsUI` |
| Business Logic | `PreferenceManagementService`, `RecommendationEngine`, `RecommendationStrategy`, `PreferenceBasedStrategy`, `InterestBasedStrategy`, `CollectionManagementService`, `RecommendationExplainer` |
| Data Access | `PreferenceRepository`, `RecommendationRepository`, `CollectionRepository`, `SavedArticleRepository` |
| Domain | `Reader`, `Preference`, `Recommendation`, `Collection`, `SavedArticle` |

**Preferencat:** çdo interes ruhet si një `Preference`, bashkë me llojin e lëkurës dhe buxhetin. Lista e re zëvendëson të vjetrën në një transaksion.

**Rekomandimet** (`RecommendationEngine::generateRecommendations()`): kontrollon lexuesen, ngarkon preferencat, merr artikujt nga `IPublishedContent`, llogarit rezultatin me strategjinë e zgjedhur, rendit, ruan dhe kthen listën. Gjendjet ndjekin DDD: Idle, Loading Preferences, Loading Content, Processing, Saving Recommendations, Completed ose Failed, Idle.

**Rezultati** (`PreferenceBasedStrategy`): interesi 50, lloji i lëkurës 30, buxheti 20, të normalizuara vetëm me kriteret që vlejnë:

```text
rezultati = 100 × pesha që përputhet / pesha që vlen
```

Për rezultate të barabarta, artikulli më i ri del i pari, pastaj ai me `articleId` më të madh. Kështu renditja është gjithmonë e njëjtë. Faqja shfaq vetëm rezultatet mbi zero.

**Koleksionet:** `CollectionManagementService` kontrollon pronësinë para çdo veprimi. I njëjti artikull ruhet një herë për koleksion: e kontrollon shërbimi, dhe e garanton çelësi unik në databazë.

![Rekomandimet personale](screenshots/07-for-you.jpg)

## 4.5 Integrimi, autentikimi dhe ruajtja e të dhënave

**Lidhja e moduleve.** `IPublishedContent` ka një operacion, `getPublishedArticles()`. E zbaton `ArticleRepository` dhe e përdorin `RecommendationEngine` dhe `CollectionManagementService`. Kështu personalizimi nuk sheh draftet dhe nuk mund të ndryshojë artikuj.

```mermaid
flowchart LR
    AR[ArticleRepository] -. zbaton .-> I([IPublishedContent])
    RE[RecommendationEngine] --> I
    CS[CollectionManagementService] --> I
```

**Autentikimi** është funksion i përbashkët, jo modul i tretë. Regjistrimi publik krijon vetëm `Reader`. Fjalëkalimet ruhen me `password_hash`. Pas hyrjes, identifikuesi i sesionit ndryshon.

**Autorizimi:** `AuthorizationService::requireEditor()` dhe `requireReader($readerId)` e marrin identitetin nga sesioni, jo nga forma. Pronësia e artikujve kontrollohet te facade, e koleksioneve te shërbimi i tyre.

**Mbrojtje të tjera:** token CSRF në çdo POST, prepared statements, escaping i HTML, Content Security Policy, kontroll i tipit real të fotos dhe mesazhe gabimi pa detaje teknike.

**Databaza** ka nëntë tabela. Diagrami dhe rregullat janë te [database.md](database.md).

## 4.6 Ndërfaqja e përdoruesit dhe demonstrimi

Ndërfaqja ka pamjen e një reviste: Bodoni Moda për tituj, Manrope për tekst, sfond pearl, rozë e lehtë dhe burgundy. Të gjitha vlerat janë te `public/assets/css/variables.css`. Faqet përshtaten nga 320 deri në 1920 px dhe respektojnë `prefers-reduced-motion`. Pa JavaScript, format dhe kërkimi punojnë si faqe të zakonshme.

![Faqja kryesore](screenshots/01-home.jpg)

| Pamja | Skedari |
|---|---|
| Kategoria | [02-category.jpg](screenshots/02-category.jpg) |
| Artikulli | [03-article.jpg](screenshots/03-article.jpg) |
| Kërkimi | [04-search.jpg](screenshots/04-search.jpg) |
| Tri pyetjet | [06-onboarding.jpg](screenshots/06-onboarding.jpg) |
| Ruajtja në koleksion | [08-save-dialog.jpg](screenshots/08-save-dialog.jpg) |
| Koleksionet | [09-collections.jpg](screenshots/09-collections.jpg) |
| Paneli i editores | [11-editor-dashboard.jpg](screenshots/11-editor-dashboard.jpg) |
| Forma e artikullit | [12-editor-form.jpg](screenshots/12-editor-form.jpg) |
| Telefoni | [15-mobile-home.jpg](screenshots/15-mobile-home.jpg), [16-mobile-menu.jpg](screenshots/16-mobile-menu.jpg), [17-mobile-for-you.jpg](screenshots/17-mobile-for-you.jpg) |

Skenari i demonstrimit, hap pas hapi, është te [presentation-guide.md](presentation-guide.md).

## 4.7 Testimi dhe verifikimi

U ekzekutuan 136 teste automatike me 256 kontrolle; të gjitha kaluan. 73 janë teste të njësisë pa databazë, 40 teste integrimi dhe 23 teste të kërkesave të plota. Me 1.000 artikuj, kërkimi më i ngadaltë zgjati 30 ms dhe gjenerimi më i ngadaltë i rekomandimeve 68 ms, kundrejt kufirit prej 2.000 ms. Mjedisi, tabelat dhe kufijtë e matjes janë te [testing-report.md](testing-report.md). Lidhja e çdo FR, NFR dhe QS me klasat dhe testet është te [requirements-mapping.md](requirements-mapping.md).

**Kufizimet e njohura:**

- Nuk ka kufi për përpjekjet e gabuara të hyrjes, rikthim fjalëkalimi me email ose verifikim të email-it.
- Kërkimi përdor `LIKE`; për dhjetëra mijëra artikuj do të duhej indeks full-text.
- Kategoritë menaxhohen në databazë; paneli vetëm i shfaq, sepse DDD nuk ka operacione për ndryshimin e tyre.
- Ndërfaqja është në anglisht.
- Instalimi në Windows me XAMPP duhet provuar para dorëzimit.

## 4.8 Kontributet dhe versionimi

| | Alina Zenelaj | Meneta Zenelaj |
|---|---|---|
| Moduli | Content Management & Discovery | Personalization & Recommendations |
| Kërkesat | FR01–FR06 | FR07–FR12 |
| Pattern | Facade | Strategy |
| Testet | `tests/Unit/Content`, `ContentManagementTest` | `tests/Unit/Personalization`, `PersonalizationTest` |
| Të përbashkëta | FR13–FR15, databaza, integrimi | FR13–FR15, databaza, integrimi |

Repozitori i projektit: https://github.com/alinazenelajj09-commits/TheEdit. Secila studente bën commit pjesën e vet nga llogaria e vet; rendi i propozuar është te [roadmap.md](roadmap.md).

Ky seksion plotësohet me lidhjet e commit-eve reale pasi ato të jenë bërë. Deri atëherë, këtu nuk deklarohet asnjë historik kontributesh.
