
# Module DeSCRIPTR – Personalization & Recommendations

**Project:** THE EDIT

**Responsible Team Member:** Meneta Zenelaj

**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Description

The Personalization & Recommendations module is responsible for adapting the content of THE EDIT to the individual interests and preferences of each reader.

The module addresses the problem of information overload by evaluating published articles according to reader preferences, including interests, skin type, and budget range.

The Recommendation Engine delegates relevance scoring to interchangeable algorithms through the Strategy design pattern.

In addition to personalized recommendations, the module enables readers to organize and save articles in personal collections.

The Recommendation Engine and Collection Management Service both consume IPublishedContent for recommendation generation and saved article eligibility verification.

## 2. States

The following states describe the proposed recommendation generation process.

| State | Description |
|---|---|
| Idle | The module is waiting for a reader request. |
| Loading Preferences | The reader's stored preferences are retrieved. |
| Loading Content | Published articles are retrieved from the content management module. |
| Processing | Articles are evaluated and ranked according to their relevance. |
| Saving Recommendations | Generated recommendations are stored. |
| Completed | Ranked recommendations are available to the reader. |
| Failed | The recommendation process cannot be completed successfully. |

These states describe an individual recommendation request rather than the entire module.

## 3. Collaborations

The module collaborates with internal components and the Content Management & Discovery module.

| Component | Collaboration |
|---|---|
| Preference Settings UI | Supports retrieval and modification of reader preferences. |
| Personal Collections UI | Supports collection creation and saved article operations. |
| Recommendations UI | Submits recommendation requests and displays results. |
| Preference Management Service | Manages reader preferences. |
| Recommendation Engine | Coordinates recommendation generation and ranking. |
| Collection Management Service | Manages personal collections and saved articles. |
| Preference Repository | Retrieves and stores reader preferences. |
| Article Repository | Provides published articles through IPublishedContent. |
| Recommendation Repository | Stores generated recommendations. |
| Collection Repository | Manages persistent collection data. |
| Saved Article Repository | Manages saved article records. |

### 3.1 Internal Strategy Collaboration

The RecommendationEngine delegates score calculation to RecommendationStrategy. PreferenceBasedStrategy evaluates interests, skin type and budget range, while InterestBasedStrategy evaluates interests and article categories. The engine coordinates retrieval, ranking and persistence. These classes remain internal to the Business Logic Layer.

### 3.2 Collection Collaboration

The Collection Management Service uses IPublishedContent to verify publication status before saving an article. It verifies collection ownership and prevents duplicate saved article records.

## 4. Responsibilities

The main responsibilities of the module are:

- Managing individual reader preferences.
- Retrieving published articles through the defined cross-module interface.
- Matching article characteristics with reader preferences.
- Calculating article relevance through interchangeable recommendation strategies.
- Verifying publication status, collection ownership and duplicate saved article records.
- Ranking personalized recommendations.
- Storing generated recommendations.
- Supporting the creation and management of personal collections.
- Allowing readers to save and remove articles from their collections.
- Ensuring that readers can access only their authorized personal data.

These responsibilities correspond to the functional requirements FR07–FR12 defined in the System Requirements document.

## 5. Interfaces

### 5.1 Provided Operations

| Component | Operation |
|---|---|
| Preference Management Service | `getPreferences(readerId: Integer): List<Preference>` |
| Preference Management Service | `updatePreferences(readerId: Integer, preferences: List<Preference>): void` |
| Recommendation Engine | `generateRecommendations(readerId: Integer): List<Recommendation>` |
| Recommendation Engine | `setStrategy(strategy: RecommendationStrategy): void` |
| Collection Management Service | `createCollection(readerId: Integer, name: String): Collection` |
| Collection Management Service | `saveArticle(readerId: Integer, collectionId: Integer, articleId: Integer): void` |
| Collection Management Service | `removeSavedArticle(readerId: Integer, collectionId: Integer, articleId: Integer): void` |
| Collection Management Service | `getCollections(readerId: Integer): List<Collection>` |

Strategy configuration is internal and does not represent an additional reader-facing requirement. Reader identifiers must be checked against the authenticated user context.

### 5.2 Required Interface

**Interface:** IPublishedContent

**Provider:** Article Repository, Content Management & Discovery module

**Consumers:** Recommendation Engine and Collection Management Service

**Operation:** `getPublishedArticles(): List<Article>`

**Input:** No input parameters.

**Preconditions:** The interface provider and required persistence resources are available.

**Postconditions:** Only published articles are returned. Stored article information remains unchanged. If no published articles are available, an empty list is returned.

### 5.3 Internal Strategy Interface

**Interface:** RecommendationStrategy

**Implementations:** PreferenceBasedStrategy and InterestBasedStrategy

**Operation:** `calculateScore(article: Article, preferences: List<Preference>): Double`

**Preconditions:** Valid article and preference information are available and a valid strategy is configured.

**Postconditions:** A relevance score within the proposed range of 0–100 is returned. Article and preference information remain unchanged.

### 5.4 Operation Contracts

| Operation | Preconditions | Postconditions |
|---|---|---|
| getPreferences | Reader is authenticated and authorized. | Only the authorized reader's preferences are returned. |
| updatePreferences | Reader is authenticated and authorized; preference values are valid. | Updated preferences are stored. |
| generateRecommendations | Reader is authenticated and authorized; stored preferences, a valid strategy and required resources are available. | Recommendations are generated, ranked and stored; original articles and preferences remain unchanged. |
| setStrategy | A valid non-null strategy is supplied through internal configuration. | Subsequent recommendation generation uses the selected strategy. |
| createCollection | Reader is authenticated and authorized; collection name is valid. | A new collection is stored for the reader. |
| saveArticle | Reader is authenticated, owns the collection, the article is published and no duplicate exists. | A saved article record is created without duplication. |
| removeSavedArticle | Reader is authenticated, owns the collection and the saved record exists. | The saved association is removed without deleting the original article. |
| getCollections | Reader is authenticated and authorized. | Only the reader's own collections are returned. |
| getPublishedArticles | Provider and required persistence resources are available. | Only published articles are returned without modifying stored information. |

An empty published article list produces an empty recommendation result. Invalid requests, unauthorized operations and persistence failures must not create inconsistent or partially stored records.

## 6. Properties

The following properties characterize the architectural design of the module.

| Property | Description |
|---|---|
| Modularity | Personalization logic is separated from content management responsibilities. |
| Modifiability | Recommendation rules can be modified without changing article publication logic. |
| Encapsulation | Recommendation coordination is encapsulated within the Recommendation Engine and scoring algorithms within strategy implementations. |
| Security | Access to preferences and personal collections is restricted to authorized readers. |
| Persistence | Preferences, recommendations, collections, and saved articles are stored through repositories. |
| Testability | Recommendation rules can be tested independently of the user interface. |
| Extensibility | Additional preference criteria and recommendation strategies can be introduced in future versions. |
| Performance | Recommendation generation should satisfy the performance target defined in NFR01. |

These properties represent architectural objectives that must be evaluated during implementation and testing.

## 7. Transitions

State transitions describe how an individual recommendation request progresses during execution.

| Current State | Event or Condition | Next State |
|---|---|---|
| Idle | Reader requests personalized recommendations. | Loading Preferences |
| Loading Preferences | Stored preferences are retrieved successfully. | Loading Content |
| Loading Content | Published articles are retrieved successfully. | Processing |
| Processing | Strategy evaluation and recommendation ranking are completed. | Saving Recommendations |
| Saving Recommendations | Recommendations are stored successfully. | Completed |
| Completed | Results are delivered to the reader. | Idle |
| Loading Preferences | Preferences are missing or retrieval fails. | Failed |
| Loading Content | The content provider is inaccessible or retrieval fails. | Failed |
| Processing | Recommendation processing fails. | Failed |
| Saving Recommendations | Storage operation fails. | Failed |
| Failed | Error handling is completed. | Idle |

The successful transitions correspond to the interaction flow presented in the Dynamic Architecture Model.

An empty published article list is a valid retrieval result and produces an empty recommendation list.

Failure transitions describe proposed alternative behavior that is not explicitly represented in the current sequence diagram.

## 8. Relationships

### 8.1 Conceptual Relationships

The module is associated with the following domain concepts defined in the conceptual model.

| Relationship | Description |
|---|---|
| User – Reader | Reader inherits common user characteristics from User. |
| Category – Article | Each article belongs to a category. |
| Reader – Preference | A reader may define multiple preferences. |
| Category – Preference | Each preference is associated with a content category. |
| Reader – Recommendation | A reader may receive multiple recommendations. |
| Article – Recommendation | Each recommendation refers to an article. |
| Reader – Collection | A reader may create multiple personal collections. |
| Collection – SavedArticle | A collection may contain multiple saved article records. |
| Article – SavedArticle | Each saved article record refers to an existing article. |

### 8.2 Architectural Relationships

The module maintains relationships across the three architectural layers.

| Source Component | Target Component | Relationship |
|---|---|---|
| Preference Settings UI | Preference Management Service | Service dependency |
| Recommendations UI | Recommendation Engine | Service dependency |
| Personal Collections UI | Collection Management Service | Service dependency |
| Preference Management Service | Preference Repository | Data access dependency |
| Recommendation Engine | Preference Repository | Data retrieval dependency |
| Recommendation Engine | IPublishedContent | Published article retrieval for recommendation generation. |
| Collection Management Service | IPublishedContent | Published article retrieval for eligibility verification. |
| Recommendation Engine | Recommendation Repository | Persistence dependency |
| Collection Management Service | Collection Repository | Data access dependency |
| Collection Management Service | Saved Article Repository | Data access dependency |

The dependencies follow the selected layered architecture, where presentation components communicate with business logic components, and business logic components communicate with data access components.

### 8.3 Internal Design Pattern Relationships

| Source Class | Target Interface | Relationship |
|---|---|---|
| RecommendationEngine | RecommendationStrategy | Association with selected strategy. |
| PreferenceBasedStrategy | RecommendationStrategy | Interface realization. |
| InterestBasedStrategy | RecommendationStrategy | Interface realization. |

These relationships remain within the Business Logic Layer and are represented in the detailed class diagram.

### 8.4 Inter-Module Relationship

The Personalization & Recommendations module depends on the Content Management & Discovery module for published content.

This relationship is established through the IPublishedContent interface, allowing both the Recommendation Engine and Collection Management Service to retrieve published articles without directly accessing the database or modifying article data. The former generates recommendations; the latter verifies saved article eligibility.

The treatment of existing saved article and recommendation references after unpublication or deletion must be agreed by both modules before implementation.

### 8.5 Related Design Documentation

- [Static Architecture Model](Static-Architecture.md)
- [Dynamic Architecture Model](Dynamic-Architecture.md)
- [System Requirements](System-Requirements.md)
- [Personalization Detailed Design](../03-DDD/Personalization-Detailed-Design.md)
- [Personalization Operation Specifications](../03-DDD/Personalization-Operation-Specifications.md)
- [Personalization Strategy Design Pattern](../03-DDD/Personalization-Design-Pattern.md)
- [System Package Structure](../03-DDD/Package-Structure.md)

## 9. Conclusion

The DeSCRIPTR specification defines the behavior, responsibilities, interfaces, properties, transitions, and relationships of the Personalization & Recommendations module.

The Strategy pattern separates recommendation coordination from relevance scoring. IPublishedContent supports recommendation generation and saved article eligibility verification.

The specification connects the conceptual model with the static and dynamic architecture models and establishes a foundation for the subsequent detailed design and implementation.




