# 04 – Implementation: THE EDIT

Aplikacioni web i projektit **THE EDIT – A Curated Lifestyle Platform for Women**: PHP 8.2+, MySQL/MariaDB, HTML, CSS dhe JavaScript, pa framework.

![Faqja For You](docs/screenshots/07-for-you.jpg)

## Nisja në XAMPP

1. Kopjo këtë dosje te `C:\xampp\htdocs\the-edit`.
2. Në XAMPP kliko **Start** te Apache dhe MySQL.
3. Hap http://localhost/the-edit/ dhe kliko **Set up the database**.

Hyrja si Editor: `editor@theedit.test` / `Editor2026!`. Hyrja si Reader: `amelia@theedit.test` / `Reader2026!` (vetëm për përdorim lokal). Hollësitë dhe problemet e zakonshme: [docs/installation.md](docs/installation.md).

## Përgjegjësitë

| Studentja | Moduli | Paketat | Klasat | Përgjegjësitë kryesore |
|---|---|---|---|---|
| Alina Zenelaj | Content Management & Discovery | `theedit.content.presentation`, `.business`, `.data`, `.domain` | `ArticleManagementUI`, `ContentDiscoveryUI`, `ContentManagementFacade`, `ArticleManagementService`, `ContentValidationService`, `PublicationService`, `ContentDiscoveryService`, `CoverImageService`, `ArticleRepository`, `CategoryRepository`, `IPublishedContent`, `Editor`, `Article`, `Category`, `ArticleStatus` | Artikujt, validimi, publikimi, kategoritë, kërkimi, **Facade** |
| Meneta Zenelaj | Personalization & Recommendations | `theedit.personalization.presentation`, `.business`, `.data`, `.domain` | `PreferenceSettingsUI`, `RecommendationsUI`, `PersonalCollectionsUI`, `PreferenceManagementService`, `RecommendationEngine`, `RecommendationStrategy`, `PreferenceBasedStrategy`, `InterestBasedStrategy`, `CollectionManagementService`, `PreferenceRepository`, `RecommendationRepository`, `CollectionRepository`, `SavedArticleRepository`, `Reader`, `Preference`, `Recommendation`, `Collection`, `SavedArticle` | Preferencat, rekomandimet, renditja, koleksionet, **Strategy** |
| Të dyja | Pjesa e përbashkët (jo modul i tretë) | `theedit.shared.*` | `User`, `UserRepository`, `Database`, `AuthenticationService`, `AuthorizationService`, `AuthenticationUI`, `ComponentFactory`, `Application` | Autentikimi, autorizimi, databaza, integrimi |

## Dosjet

```text
the-edit/
├── public/          e vetmja dosje që hapet nga browser-i: index.php, CSS, JS, foto, fonte
├── src/theedit/     kodi: content, personalization, shared
├── views/           shabllonet HTML
├── database/        schema.sql, seed.sql, install.php
├── tests/           Unit, Integration, Feature, Performance
├── docs/            dokumentimi
└── storage/         fotot e ngarkuara dhe regjistri i gabimeve
```

## Testet

`composer install`, pastaj `vendor/bin/phpunit`. Testet përdorin vetëm databazën `the_edit_test`. Rezultatet reale: [docs/testing-report.md](docs/testing-report.md).

## Dokumentimi

| Dokumenti | Përmbajtja |
|---|---|
| [implementation.md](docs/implementation.md) | Kapitulli 4 |
| [requirements-mapping.md](docs/requirements-mapping.md) | FR, NFR dhe QS: klasat dhe testet |
| [design-patterns.md](docs/design-patterns.md) | Facade dhe Strategy |
| [database.md](docs/database.md) | Tabelat dhe lidhjet |
| [testing-report.md](docs/testing-report.md) | Rezultatet e testeve dhe matjet |
| [installation.md](docs/installation.md) | Instalimi në Windows |
| [presentation-guide.md](docs/presentation-guide.md) | Përgatitja për mbrojtje |
| [roadmap.md](docs/roadmap.md) | Ndarja e punës dhe commit-et |
| [image-sources.md](docs/image-sources.md) | Burimet e fotove, fonteve dhe ikonave |
