# Gjurmueshmëria e kërkesave

Kërkesat vijnë nga `02-SAD/System-Requirements.md` dhe `03-DDD`. Shtigjet janë brenda `src/theedit/`. Testet janë brenda `tests/`; emri tregon metodën.

- **CMT** = `Integration/ContentManagementTest`
- **PT** = `Integration/PersonalizationTest`
- **AT** = `Integration/AuthenticationTest`
- **JT** = `Integration/PublishingToReadingJourneyTest`
- **APP** = `Feature/ApplicationTest`

## 1. Kërkesat e detyrueshme funksionale

| Kërkesa | Përgjegjës | Klasat dhe operacionet | Testi | Gjendja |
|---|---|---|---|---|
| FR01 Article Management | Alina | `ArticleManagementUI`, `ContentManagementFacade::createArticle/updateArticle/deleteArticle`, `ArticleManagementService`, `ArticleRepository` | CMT `testCreatingAValidArticle…`, `testUpdatingChanges…`, `testAPublishedArticleMust…` | E realizuar |
| FR02 Content Categorization | Alina | `Category`, `CategoryRepository`, `Article::getCategory` | CMT `testAnUnknownCategoryIsReported`, `testDiscoverySearch…` | E realizuar |
| FR03 Content Validation | Alina | `ContentValidationService::validateArticle/findErrors/check` | `Unit/Content/ContentValidationServiceTest`, CMT `testAnInvalidArticle…` | E realizuar |
| FR04 Content Publication | Alina | `ContentManagementFacade::publishArticle/unpublishArticle`, `PublicationService`, `ArticleStatus` | CMT `testPublishing…`, `testAnArticleCannotBePublishedTwice`, `testFailedValidation…`; `Unit/Content/ArticleStatusTest` | E realizuar |
| FR05 Content Discovery | Alina | `ContentDiscoveryUI`, `ContentDiscoveryService::searchArticles/filterByCategory/discover/getArticleDetails` | CMT `testDiscoverySearch…`, `testResultsAreDividedIntoPages` | E realizuar |
| FR06 Content Provision | Alina | `IPublishedContent::getPublishedArticles`, `ArticleRepository` | JT, PT `testDraftsAndUnpublished…` | E realizuar |
| FR07 Preference Management | Meneta | `PreferenceSettingsUI`, `PreferenceManagementService::getPreferences/updatePreferences`, `PreferenceRepository` | PT `testPreferencesAreStored…`, `testAnEmptyPreferenceSet…` | E realizuar |
| FR08 Preference Matching | Meneta | `PreferenceBasedStrategy::calculateScore` | `Unit/Personalization/PreferenceBasedStrategyTest` | E realizuar |
| FR09 Recommendation Generation | Meneta | `RecommendationsUI`, `RecommendationEngine::generateRecommendations`, `RecommendationRepository` | PT `testRecommendationsAreScored…`; `RecommendationEngineTest` | E realizuar |
| FR10 Relevance Ranking | Meneta | `RecommendationEngine::matchAndRankArticles` | `RecommendationEngineTest::testResultsAreRanked…`, `testEqualScores…` | E realizuar |
| FR11 Personal Collections | Meneta | `PersonalCollectionsUI`, `CollectionManagementService`, `CollectionRepository` | PT `testAnotherReadersCollection…`, `testACollectionName…` | E realizuar |
| FR12 Saved Articles | Meneta | `CollectionManagementService::saveArticle/removeSavedArticle/getSavedArticles`, `SavedArticleRepository` | PT `testAnArticleIsSavedOnce…`, `testRemovingASavedArticle…` | E realizuar |
| FR13 User Registration | Të dyja | `AuthenticationUI`, `AuthenticationService::register`, `UserRepository` | AT `testRegistration…`, `testAnEmailAddress…` | E realizuar |
| FR14 Authentication | Të dyja | `AuthenticationService::login/logout`, `PhpSessionStore` | AT `testLogin…`, `testWrongPassword…`, `testLogout…` | E realizuar |
| FR15 Authorization | Të dyja | `AuthorizationService::requireEditor/requireReader`, kontrolli i pronësisë në facade dhe koleksione | AT `testAReaderCannot…`, `testOwnership…`; APP `testReadersAndEditors…` | E realizuar |

## 2. Kërkesat jofunksionale

| Kërkesa | Si plotësohet | Prova |
|---|---|---|
| NFR01 Performance | Indekse, faqosje, kërkim në databazë | Matje me 1.000 artikuj: çdo kërkesë nën 0,1 s, shih [testing-report.md](testing-report.md) |
| NFR02 Modifiability | `RecommendationStrategy` ndërrohet te `.env` pa ndryshuar publikimin | `testAnotherStrategyChanges…`; prova QS02 |
| NFR03 Security | Hash i fjalëkalimit, CSRF, prepared statements, escaping, CSP, role dhe pronësi | AT, APP, `testAnotherReadersCollection…`, `ArticleContentRendererTest` |
| NFR04 Maintainability | Tri shtresa, dy module, një përgjegjësi për klasë | Kontrolli i varësive në seksionin 5 |
| NFR05 Usability | Navigim i qartë, mesazhe te fusha, responsive, përdorim me tastierë | Kontroll në browser dhe axe-core; **pa test me përdoruese reale** |
| NFR06 Reliability | Të dhënat ruhen në databazë me FK dhe transaksione | JT: koleksioni dhe preferencat gjenden pas logout dhe login |
| NFR07 Scalability | Kategoritë vijnë nga databaza; listat janë me faqe | U provua me 1.000 artikuj; jo me shumë përdorues njëkohësisht |
| NFR08 Testability | Constructor injection, ndërfaqe, `SessionStore` në memorie | 73 teste të njësisë pa databazë dhe pa web |

## 3. Skenarët e Utility Tree

| Skenari | Si u verifikua | Rezultati |
|---|---|---|
| QS01 Rekomandimet nën 2 s | `tests/Performance/measure.php`, 20 kërkesa, 1.000 artikuj | Më e ngadalta 69 ms |
| QS02 Ndryshimi i rregullave të rekomandimit | `RECOMMENDATION_STRATEGY=interest`: rezultatet e Amelias ndryshuan, asnjë skedar kodi nuk u prek | Plotësohet |
| QS03 Kërkimi dhe filtrimi nën 2 s | E njëjta matje | Më e ngadalta 30 ms |
| QS04 Rregull i ri validimi | Në një kopje prove u shtua një `ValidationCheck` te `ContentValidationService`; u shfaq te faqja e validimit pa ndryshuar UI ose modulin tjetër | Plotësohet: një skedar i ndryshuar. Koha e një studenti nuk është matur |

## 4. Design Patterns dhe ndërfaqja mes moduleve

| Elementi | Kodi | Dokumentimi |
|---|---|---|
| Facade | `content/business/ContentManagementFacade.php` | [design-patterns.md](design-patterns.md) |
| Strategy | `personalization/business/RecommendationStrategy.php` dhe dy zbatimet | [design-patterns.md](design-patterns.md) |
| `IPublishedContent` | `content/data/IPublishedContent.php`, zbatohet nga `ArticleRepository`, përdoret nga `RecommendationEngine` dhe `CollectionManagementService` | [implementation.md](implementation.md) |

## 5. Rregullat e arkitekturës, të kontrolluara në kod

- Klasat e prezantimit nuk importojnë asnjë paketë `data`.
- Paketat `domain` nuk importojnë `business`, `data` ose `presentation`.
- SQL gjendet vetëm te paketat `data`, plus `DatabaseInstaller` për instalimin.
- `theedit.content` nuk importon asgjë nga `theedit.personalization`.
- Shtresa biznesore e Menetës lexon artikuj vetëm përmes `IPublishedContent`. UI-ja e saj përdor `ContentDiscoveryService` vetëm për listën e kategorive.

## 6. Devijimet e dokumentuara nga DDD

Operacionet e DDD janë ruajtur. Këto janë shtesat:

| Shtesa | Arsyeja |
|---|---|
| `AuthorizationService` si parametër i facade, engine dhe shërbimeve të personalizimit | DDD kërkon kontroll lejesh, por nuk e emërton klasën |
| `slug`, `excerpt`, `coverImage`, `imageAlt`, `featured`, `createdAt`, `updatedAt` te `Article` | Nevojiten për faqet web |
| Fshirja është gjendja `Deleted`, jo `DELETE` në SQL | Ruan lidhjet dhe përputhet me diagramin e gjendjeve |
| `UnderValidation` dhe `Validated` ekzistojnë vetëm brenda transaksionit | Publikimi është një veprim i vetëm për editoren |
| `getCurrentRecommendations` | Rishfaq rezultatin e ruajtur sa kohë është i vlefshëm |
| Riemërtimi dhe fshirja e koleksionit | FR11 thotë "create and manage" |
| `HomeUI` te `shared.presentation` | Faqja kryesore bashkon të dy modulet |
| `CoverImageService`, `CoverImageStorage` | Ngarkimi i sigurt i fotos së artikullit |

## 7. Shtesat vizuale, jo kërkesa akademike

Hero me tri fotografi, brezi *On Our Radar*, paneli i kërkimit me sugjerime, dritarja për ruajtje, animacionet, faqet *About* dhe *Privacy*, dhe pamja e kolazhit te koleksionet.
