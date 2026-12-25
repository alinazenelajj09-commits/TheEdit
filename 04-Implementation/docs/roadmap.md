# Plani i punës dhe propozime për commit

Profesori kërkon kontribut të vazhdueshëm dhe të barabartë nga të dyja studentet. Ky dokument propozon **si të ndahet puna**. Ai nuk është histori commit-esh.

## Rregullat

- Secila bën commit **vetëm nga llogaria e vet** në GitHub dhe vetëm pjesën që e ka lexuar, kuptuar dhe provuar.
- Datat nuk ndryshohen dhe commit-et nuk krijohen në emër të tjetrës.
- Para çdo commit: ekzekuto testet e pjesës sate, hap faqen dhe shpjego kodin me fjalët e tua. Çdo ndryshim ose përmirësim yti është pjesë e punës.
- Mos bëj një commit të vetëm me gjithçka. Ndaje sipas hapave më poshtë, në ditë të ndryshme kur ka kohë.
- `.env` dhe `vendor/` nuk dërgohen (janë te `.gitignore`).

## Rendi

| Hapi | Kush | Çfarë përfshin | Mesazhi i propozuar |
|---:|---|---|---|
| 1 | Alina | `composer.json`, `.gitignore`, `.htaccess`, `public/index.php`, `src/bootstrap.php`, `shared/configuration` | `chore(shared): set up project structure and configuration` |
| 2 | Meneta | `database/schema.sql`, `shared/data`, `shared/domain` | `feat(shared): add database schema and user persistence` |
| 3 | Alina | `content/domain`, `content/data` | `feat(content): implement article domain model and repository` |
| 4 | Meneta | `personalization/domain`, `personalization/data` | `feat(personalization): implement domain model and repositories` |
| 5 | Meneta | `shared/business`, `AuthenticationUI`, `views/authentication` | `feat(shared): add registration, login and authorization` |
| 6 | Alina | `ContentValidationService`, `ValidationCheck`, `PublicationService` | `feat(content): add article validation and publication workflow` |
| 7 | Meneta | `PreferenceManagementService`, `PreferenceSettingsUI`, `views/personalization/onboarding.php`, `preferences.php`, `choices.php` | `feat(personalization): implement reader preference management` |
| 8 | Alina | `ContentManagementFacade`, `ArticleManagementService` | `feat(content): implement content management facade` |
| 9 | Meneta | `RecommendationStrategy`, `PreferenceBasedStrategy`, `InterestBasedStrategy` | `feat(personalization): implement recommendation strategies` |
| 10 | Alina | `ContentDiscoveryService`, `ContentDiscoveryUI`, `views/content` | `feat(content): add search, filtering and article pages` |
| 11 | Meneta | `RecommendationEngine`, `RecommendationsUI`, `views/personalization/for-you.php` | `feat(personalization): generate and rank recommendations` |
| 12 | Alina | `ArticleManagementUI`, `views/editor`, `dashboard.css`, `dashboard.js` | `feat(content): add editorial dashboard` |
| 13 | Meneta | `CollectionManagementService`, `PersonalCollectionsUI`, `collections.css`, `collections.js` | `feat(personalization): add personal collections and saved articles` |
| 14 | Alina | `variables.css`, `typography.css`, `homepage.css`, `HomeUI` | `feat(shared): add visual design system and homepage` |
| 15 | Meneta | `components.css`, `responsive.css`, `animations.css`, `navigation.js` | `feat(shared): add responsive layout and interactions` |
| 16 | Alina | `tests/Unit/Content`, `ContentManagementTest` | `test(content): verify validation and publication transitions` |
| 17 | Meneta | `tests/Unit/Personalization`, `PersonalizationTest` | `test(personalization): verify scoring and collection ownership` |
| 18 | Të dyja, veç e veç | `AuthenticationTest` (Meneta), `ApplicationTest` (Alina) | `test(shared): verify authentication` / `test(shared): verify complete requests` |
| 19 | Të dyja, veç e veç | Secila shkruan seksionin e vet të Kapitullit 4 | `docs(content): describe implementation` / `docs(personalization): describe implementation` |

Aplikacioni hapet plotësisht pasi të jenë shtuar të gjitha pjesët, sepse `Application` i lidh të dy modulet.
