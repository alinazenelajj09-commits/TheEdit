
# Module DeSCRIPTR – Personalization & Recommendations

**Project:** THE EDIT

**Responsible Team Member:** Meneta Zenelaj

**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Description

The Personalization & Recommendations module is responsible for adapting the content of THE EDIT to the individual interests and preferences of each reader.

The module addresses the problem of information overload by evaluating published articles according to reader preferences, including interests, skin type, and budget range.

The Recommendation Engine coordinates recommendation generation and delegates relevance scoring to interchangeable recommendation strategies through the Strategy design pattern.

In addition to personalized recommendations, the module enables readers to organize and save articles in personal collections.

The module retrieves published article information from the Content Management & Discovery module through the IPublishedContent interface.

This interface supports both recommendation generation and saved article eligibility verification.

## 2. States

The following states describe the recommendation generation process.

| State | Description |
|---|---|
| Idle | The module is waiting for a reader request. |
| Loading Preferences | The reader's stored preferences are retrieved. |
| Loading Content | Published articles are retrieved from the content management module. |
| Processing | Articles are evaluated using the selected recommendation strategy and ranked according to their relevance. |
| Saving Recommendations | Generated recommendations are stored. |
| Completed | Ranked recommendations are available to the reader. |
| Failed | The recommendation process cannot be completed successfully. |

These states describe an individual recommendation request rather than the entire module.

They represent logical processing states and do not necessarily require persistent database status values.

## 3. Collaborations

The module collaborates with internal components and the Content Management & Discovery module.

| Component | Collaboration |
|---|---|
| Preference Settings UI | Supports the retrieval and modification of reader preferences. |
| Recommendations UI | Submits recommendation requests and displays results. |
| Personal Collections UI | Supports personal collection creation and saved article operations. |
| Preference Management Service | Manages and validates reader preferences. |
| Recommendation Engine | Coordinates recommendation generation, strategy selection, relevance scoring, and ranking. |
| Collection Management Service | Manages personal collections, verifies ownership, and checks article eligibility. |
| Preference Repository | Retrieves and stores reader preferences. |
| Article Repository | Provides published articles through IPublishedContent. |
| Recommendation Repository | Stores and retrieves generated recommendations. |
| Collection Repository | Manages persistent collection data. |
| Saved Article Repository | Manages saved article records and supports duplicate verification. |

### 3.1 Internal Recommendation Collaboration

The Recommendation Engine uses the Strategy design pattern to separate recommendation coordination from relevance scoring algorithms.

| Detailed Design Component | Responsibility |
|---|---|
| RecommendationStrategy | Defines the common contract for relevance score calculation. |
| PreferenceBasedStrategy | Calculates relevance according to interests, skin type, and budget range. |
| InterestBasedStrategy | Calculates relevance according to reader interests and article categories. |

The Recommendation Engine delegates score calculation to the selected strategy.

The engine remains responsible for retrieving preferences and published articles, generating recommendations, ranking results, and coordinating persistence.

The strategy classes represent an internal refinement of the Recommendation Engine within the Business Logic Layer.

They do not introduce an additional architectural layer or independent functional module.

### 3.2 Collection Management Collaboration

The Collection Management Service communicates with the Collection Repository and Saved Article Repository to manage personal collections.

It also consumes IPublishedContent to verify that an article is currently published before allowing it to be saved.

This collaboration ensures that saved article operations respect the publication rules established by the Content Management & Discovery module.

## 4. Responsibilities

The main responsibilities of the module are:

- Managing and validating individual reader preferences.
- Retrieving published articles through the defined cross-module interface.
- Matching article characteristics with reader preferences.
- Calculating article relevance through the selected recommendation strategy.
- Supporting interchangeable recommendation algorithms.
- Ranking personalized recommendations.
- Storing generated recommendations.
- Supporting the creation and retrieval of personal collections.
- Allowing readers to save and remove articles from their collections.
- Verifying article publication status before saving.
- Preventing duplicate saved article records within the same collection.
- Verifying collection ownership.
- Ensuring that readers can access only their authorized personal data.

These responsibilities correspond to functional requirements FR07–FR12 defined in the System Requirements document.

Authentication and authorization are supported by the shared system components.

## 5. Interfaces

### 5.1 Provided Operations

The following operations represent the functional services provided by the module.

#### Preference Management Service

| Operation | Responsibility |
|---|---|
| `getPreferences(readerId: Integer): List<Preference>` | Retrieves the reader's stored preferences. |
| `updatePreferences(readerId: Integer, preferences: List<Preference>): void` | Validates and updates reader preferences. |

#### Recommendation Engine

| Operation | Responsibility |
|---|---|
| `generateRecommendations(readerId: Integer): List<Recommendation>` | Generates, ranks, and stores personalized recommendations. |
| `setStrategy(strategy: RecommendationStrategy): void` | Configures the recommendation strategy used by the engine. |

Strategy configuration is an internal design operation and does not represent an additional reader-facing functional requirement.

#### Collection Management Service

| Operation | Responsibility |
|---|---|
| `createCollection(readerId: Integer, name: String): Collection` | Creates a personal collection for the reader. |
| `saveArticle(readerId: Integer, collectionId: Integer, articleId: Integer): void` | Saves an eligible published article to an authorized collection. |
| `removeSavedArticle(readerId: Integer, collectionId: Integer, articleId: Integer): void` | Removes a saved article from an authorized collection. |
| `getCollections(readerId: Integer): List<Collection>` | Retrieves the reader's personal collections. |

Reader identifiers must be validated against the authenticated user context.

Identifiers supplied by presentation components must not be treated as sufficient proof of authorization.

### 5.2 Required Interface

**Interface Name:** IPublishedContent

**Provider:** Article Repository

**Providing Module:** Content Management & Discovery

**Consumers:**

- Recommendation Engine
- Collection Management Service

**Consuming Module:** Personalization & Recommendations

**Operation:** `getPublishedArticles(): List<Article>`

**Input Parameters:** None.

**Return Value:** A list of published Article objects.

**Purpose:** Provides published articles for preference matching, recommendation generation, and saved article eligibility verification.

**Preconditions:**

- The interface provider is accessible.
- Required persistence resources are available.

**Postconditions:**

- Only articles with Published status are returned.
- Stored article information remains unchanged.
- An empty list is returned when no published articles are available.

The Recommendation Engine uses the returned articles as input for recommendation processing.

The Collection Management Service uses the returned articles to verify whether a selected article is eligible to be saved.

Neither consumer is permitted to modify article information or publication status through this interface.

### 5.3 Internal Strategy Interface

**Interface Name:** RecommendationStrategy

**Consumer:** Recommendation Engine

**Implementations:**

- PreferenceBasedStrategy
- InterestBasedStrategy

**Operation:** `calculateScore(article: Article, preferences: List<Preference>): Double`

**Purpose:** Calculates the relevance of an article according to the selected recommendation algorithm.

**Preconditions:**

- The article object is valid.
- Reader preference information is available and valid.
- A valid recommendation strategy has been configured.

**Postconditions:**

- A relevance score is returned according to the selected strategy.
- The score remains within the proposed range from 0 to 100.
- Article and preference information remain unchanged.

The detailed scoring rules are defined in the Personalization Design Pattern document.

### 5.4 Operation Contracts

| Operation | Preconditions | Postconditions |
|---|---|---|
| getPreferences | The reader is authenticated and authorized to access the requested preferences. | Only the authorized reader's preferences are returned. |
| updatePreferences | The reader is authenticated and authorized, and preference values are valid. | Updated preferences are stored successfully. |
| generateRecommendations | The reader is authenticated and authorized, stored preferences are available, a valid strategy is configured, and required data are accessible. | Recommendations are generated, ranked, and stored successfully. Original article and preference information remain unchanged. |
| setStrategy | A valid, non-null implementation of RecommendationStrategy is supplied through an authorized internal configuration mechanism. | The engine uses the selected strategy for subsequent recommendation generation. |
| createCollection | The reader is authenticated and authorized, and the collection name is valid. | A new collection associated with the reader is created and stored. |
| saveArticle | The reader is authenticated, owns the collection, the article is currently published, and the article is not already saved in the collection. | A new saved article record is associated with the collection without creating a duplicate entry. |
| removeSavedArticle | The reader is authenticated, owns the collection, and the saved article record exists. | The saved association is removed without deleting the original article. |
| getCollections | The reader is authenticated and authorized. | Only the reader's own collections are returned. |
| getPublishedArticles | The interface provider and required persistence resources are available. | Only published articles are returned without modifying stored article information. |

If no published articles are available, recommendation generation returns an empty result rather than treating the absence of content as a persistence failure.

Invalid requests, unauthorized operations, and persistence failures must be handled without creating inconsistent or partially stored records.

The detailed processing logic of selected Recommendation Engine operations is specified in the Personalization Operation Specifications document.

## 6. Properties

The following properties characterize the architectural design of the module.

| Property | Description |
|---|---|
| Modularity | Personalization logic is separated from content management responsibilities. |
| Modifiability | Recommendation algorithms can be modified or extended without changing article publication logic. |
| Encapsulation | Recommendation coordination is encapsulated within the Recommendation Engine, while scoring algorithms are encapsulated within strategy implementations. |
| Security | Access to preferences, recommendations, and personal collections is restricted to authorized readers. |
| Persistence | Preferences, recommendations, collections, and saved articles are stored through repositories. |
| Reliability | Stored preferences and personal collections remain consistent and accessible to authorized readers. |
| Maintainability | Preference management, recommendation generation, and collection management are assigned to distinct components. |
| Testability | Recommendation strategies and collection management rules can be tested independently of the user interface. |
| Extensibility | Additional preference criteria and recommendation strategies can be introduced in future versions. |
| Interoperability | Published article information is retrieved through the defined IPublishedContent interface. |
| Performance | Recommendation generation should satisfy the performance target defined in NFR01. |

These properties represent architectural objectives that must be evaluated during implementation and testing.

## 7. Transitions

State transitions describe how an individual recommendation request progresses during execution.

| Current State | Event or Condition | Next State |
|---|---|---|
| Idle | An authenticated and authorized reader requests personalized recommendations. | Loading Preferences |
| Loading Preferences | Stored preferences are retrieved successfully. | Loading Content |
| Loading Content | Published article retrieval is completed successfully. | Processing |
| Processing | The selected strategy evaluates articles and the engine completes recommendation ranking. | Saving Recommendations |
| Saving Recommendations | Recommendation persistence is completed successfully. | Completed |
| Completed | Results are delivered to the reader. | Idle |
| Loading Preferences | Required preferences are missing or retrieval fails. | Failed |
| Loading Content | The content provider is inaccessible or retrieval fails. | Failed |
| Processing | Strategy evaluation or recommendation processing fails. | Failed |
| Saving Recommendations | Storage operation fails. | Failed |
| Failed | Error handling is completed. | Idle |

The successful transitions correspond to the interaction flow presented in the Dynamic Architecture Model.

The internal strategy evaluation is represented as part of the recommendation processing activity.

An empty published article list is a valid retrieval result. In this situation, the recommendation process produces an empty recommendation list.

Failure transitions describe alternative behavior that is not explicitly represented in the current sequence diagram.

## 8. Relationships

### 8.1 Conceptual Relationships

The module is associated with the following domain concepts defined in the conceptual model.

| Relationship | Description |
|---|---|
| User – Reader | Reader inherits common user characteristics from User. |
| Reader – Preference | A reader may define multiple preferences. |
| Category – Preference | Each preference is associated with a content category. |
| Reader – Recommendation | A reader may receive multiple recommendations. |
| Article – Recommendation | Each recommendation refers to an article. |
| Reader – Collection | A reader may create multiple personal collections. |
| Collection – SavedArticle | A collection may contain multiple saved article records. |
| Article – SavedArticle | Each saved article record refers to an existing article. |
| Category – Article | Each article is associated with a category used during content classification and preference matching. |

Article and Category are domain concepts owned by the Content Management & Discovery module and referenced by the personalization module.

User represents a shared domain concept.

### 8.2 Architectural Relationships

The module maintains relationships across the three architectural layers.

| Source Component | Target Component or Interface | Relationship |
|---|---|---|
| Preference Settings UI | Preference Management Service | Preference management requests. |
| Recommendations UI | Recommendation Engine | Personalized recommendation requests. |
| Personal Collections UI | Collection Management Service | Personal collection and saved article requests. |
| Preference Management Service | Preference Repository | Preference retrieval and persistence. |
| Recommendation Engine | Preference Repository | Retrieval of reader preferences. |
| Recommendation Engine | Recommendation Repository | Recommendation persistence. |
| Recommendation Engine | IPublishedContent | Published article retrieval for recommendation generation. |
| Collection Management Service | Collection Repository | Personal collection retrieval and persistence. |
| Collection Management Service | Saved Article Repository | Saved article persistence, retrieval, and duplicate verification. |
| Collection Management Service | IPublishedContent | Published article retrieval for eligibility verification. |

The dependencies follow the selected layered architecture, where presentation components communicate with business logic components, and business logic components communicate with data access components.

Cross-module content retrieval is performed through IPublishedContent rather than direct access to editorial persistence operations or the database.

### 8.3 Internal Design Pattern Relationships

| Source Class | Target Class or Interface | Relationship |
|---|---|---|
| RecommendationEngine | RecommendationStrategy | Association with the selected recommendation strategy. |
| PreferenceBasedStrategy | RecommendationStrategy | Interface realization. |
| InterestBasedStrategy | RecommendationStrategy | Interface realization. |

These relationships represent the internal detailed design of the Recommendation Engine.

The Strategy pattern remains within the Business Logic Layer and does not introduce reverse dependencies between architectural layers.

The strategy classes are represented in the detailed class diagram rather than as independent components in the static architecture model.

### 8.4 Inter-Module Relationship

The Personalization & Recommendations module depends on the Content Management & Discovery module for published content.

This relationship is established through the IPublishedContent interface implemented by the Article Repository.

The Recommendation Engine retrieves published articles for recommendation generation.

The Collection Management Service retrieves published articles to verify whether a selected article is eligible to be saved.

The Content Management & Discovery module remains responsible for article creation, validation, publication, and content availability.

The Personalization & Recommendations module remains responsible for preference management, relevance scoring, recommendation ranking, and personal collections.

Neither personalization component modifies editorial content through IPublishedContent.

The treatment of existing saved article and recommendation references when an article is unpublished or deleted must be coordinated between both modules before implementation.

### 8.5 Related Design Documentation

- [Static Architecture Model](Static-Architecture.md)
- [Dynamic Architecture Model](Dynamic-Architecture.md)
- [System Requirements](System-Requirements.md)
- [Content Management DeSCRIPTR](Content-Management-DeSCRIPTR.md)
- [Personalization Detailed Design](../03-DDD/Personalization-Detailed-Design.md)
- [Personalization Operation Specifications](../03-DDD/Personalization-Operation-Specifications.md)
- [Personalization Strategy Design Pattern](../03-DDD/Personalization-Design-Pattern.md)
- [System Package Structure](../03-DDD/Package-Structure.md)

## 9. Conclusion

The DeSCRIPTR specification defines the behavior, responsibilities, states, interfaces, properties, transitions, and relationships of the Personalization & Recommendations module.

The Strategy design pattern separates recommendation coordination from relevance scoring algorithms, supporting maintainability, modifiability, and extensibility.

The IPublishedContent interface enables controlled collaboration with the Content Management & Discovery module for recommendation generation and saved article eligibility verification.

The refined specification connects the conceptual model with the static architecture, dynamic architecture, and detailed class design.

It establishes a consistent foundation for the subsequent object-oriented implementation and verification of the Personalization & Recommendations module.



