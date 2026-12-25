# Dy Design Patterns

## 1. Facade (Alina Zenelaj)

**Problemi.** Publikimi i një artikulli ka shumë hapa: leja, gjetja, gjendja, validimi, publikimi, data dhe ruajtja. Nëse ndërfaqja do t'i bënte vetë, do të varej nga shumë klasa dhe mund të harronte një hap.

**Zgjidhja.** `ArticleManagementUI` thërret vetëm një klasë: `ContentManagementFacade`.

| Roli në pattern | Klasa |
|---|---|
| Client | `theedit\content\presentation\ArticleManagementUI` |
| Facade | `theedit\content\business\ContentManagementFacade` |
| Subsystem | `ArticleManagementService`, `ContentValidationService`, `PublicationService` |

Hapat e `publishArticle(int $articleId)`:

```mermaid
sequenceDiagram
    participant UI as ArticleManagementUI
    participant F as ContentManagementFacade
    participant P as PublicationService
    participant V as ContentValidationService
    participant R as ArticleRepository
    UI->>F: publishArticle(id)
    F->>F: leja dhe pronësia (getArticle)
    Note over F,R: fillon transaksioni
    F->>P: startValidation(id)
    P->>R: findForUpdate, update (under_validation)
    F->>V: findErrors(article)
    F->>P: confirmValidation(id)
    P->>R: update (validated)
    F->>P: publishArticle(id)
    P->>R: update (published + data)
    Note over F,R: commit; çdo gabim bën rollback
```

Kur validimi dështon, rollback e kthen artikullin në gjendjen e mëparshme (Draft ose Unpublished).

**Dobia.** UI është e thjeshtë, rregullat zbatohen gjithmonë me të njëjtin rend dhe shërbimet mund të ndryshojnë pa ndryshuar UI-në.

**Provat:** `tests/Integration/ContentManagementTest.php`.

## 2. Strategy (Meneta Zenelaj)

**Problemi.** Mënyra e pikëzimit mund të ndryshojë, por ngarkimi, renditja dhe ruajtja mbeten të njëjta.

**Zgjidhja.** Algoritmi është pas ndërfaqes `RecommendationStrategy`, me një operacion: `calculateScore(Article $article, array $preferences): float`.

| Roli në pattern | Klasa |
|---|---|
| Context | `theedit\personalization\business\RecommendationEngine` |
| Strategy | `RecommendationStrategy` (interface) |
| ConcreteStrategy | `PreferenceBasedStrategy`, `InterestBasedStrategy` |
| Client/Configurator | `ComponentFactory` lexon `RECOMMENDATION_STRATEGY` dhe thërret `setStrategy()` |

`PreferenceBasedStrategy`:

```text
rezultati = 100 × (pesha që përputhet) / (pesha që vlen)
interesi 50 · lloji i lëkurës 30 · buxheti 20
```

Një kriter vlen vetëm kur e ka artikulli **dhe** e ka treguar lexuesja.

| Rasti | Llogaritja | Rezultati |
|---|---|---|
| Interesi, lëkura dhe buxheti përputhen | 100 / 100 | 100 |
| Buxheti nuk përputhet | 80 / 100 | 80 |
| Artikull mode pa lloj lëkure, buxhet i ndryshëm | 50 / 70 | 71,43 |
| Artikull mode pa lloj lëkure, buxhet i njëjtë | 70 / 70 | 100 |

`InterestBasedStrategy`: 100 kur përputhet interesi, përndryshe 0.

**Si shtohet një algoritëm i ri:** një klasë që zbaton `RecommendationStrategy` dhe një rresht te `ComponentFactory::findStrategy()`. Moduli i Alinës nuk preket.

**Provat:** `tests/Unit/Personalization/PreferenceBasedStrategyTest.php` dhe `RecommendationEngineTest.php`.

## Pse janë pattern të vërteta

- Facade nuk është thjesht emër: është e vetmja klasë e modulit që thërret UI-ja editoriale për punën me artikuj, dhe koordinon tri shërbime.
- Strategy nuk është `if/else`: `RecommendationEngine` nuk e di cilin algoritëm përdor. Testi `testAnotherStrategyChangesTheScoresAndNothingElse` e ndërron gjatë punës.
