# Module DeSCRIPTR – Personalization & Recommendations

**Project:** THE EDIT

**Responsible Team Member:** Meneta Zenelaj

**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Description

The Personalization & Recommendations module is responsible for adapting the content of THE EDIT to the individual interests and preferences of each reader.

The module addresses the problem of information overload by evaluating published articles according to reader preferences, including interests, skin type, and budget range.

In addition to personalized recommendations, the module enables readers to organize and save articles in personal collections.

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
| Recommendations UI | Submits recommendation requests and displays results. |
| Preference Management Service | Manages reader preferences. |
| Recommendation Engine | Coordinates recommendation generation and ranking. |
| Collection Management Service | Manages personal collections and saved articles. |
| Preference Repository | Retrieves and stores reader preferences. |
| Article Repository | Provides published articles through IPublishedContent. |
| Recommendation Repository | Stores generated recommendations. |
| Collection Repository | Manages persistent collection data. |
| Saved Article Repository | Manages saved article records. |

## 4. Responsibilities

The main responsibilities of the module are:

- Managing individual reader preferences.
- Retrieving published articles through the defined cross-module interface.
- Matching article characteristics with reader preferences.
- Calculating article relevance.
- Ranking personalized recommendations.
- Storing generated recommendations.
- Supporting the creation and management of personal collections.
- Allowing readers to save and remove articles from their collections.
- Ensuring that readers can access only their authorized personal data.

These responsibilities correspond to the functional requirements FR07–FR12 defined in the System Requirements document.

## 5. Interfaces

### 5.1 Provided Interfaces

The following operations represent the proposed services exposed by the module.

| Operation | Responsibility |
|---|---|
| generateRecommendations(readerId) | Generates personalized recommendations. |
| updatePreferences(readerId, preferences) | Updates reader preferences. |
| createCollection(readerId, name) | Creates a personal collection. |
| saveArticle(collectionId, articleId) | Saves an article to a collection. |
| removeSavedArticle(collectionId, articleId) | Removes a saved article from a collection. |
| getCollections(readerId) | Retrieves the reader's personal collections. |

### 5.2 Required Interface

**Interface:** IPublishedContent

**Provider:** Content Management & Discovery module

**Consumer:** Recommendation Engine

**Operation:** getPublishedArticles()

**Preconditions:**

- The content provider is accessible.
- Any supplied selection criteria are valid.

**Postconditions:**

- Only published articles satisfying the supplied criteria are returned.
- The original article data remain unchanged.

### 5.3 Operation Contracts

| Operation | Preconditions | Postconditions |
|---|---|---|
| generateRecommendations | The reader is authenticated and has stored preferences; required data are accessible. | Recommendations are generated, ranked, and stored on successful execution. |
| updatePreferences | The reader is authorized and preference values are valid. | Updated preferences are stored. |
| createCollection | The reader is authenticated and the collection name is valid. | A new collection is created for the reader. |
| saveArticle | The reader owns the collection and the article is eligible for saving. | The article is associated with the collection without creating a duplicate entry. |
| removeSavedArticle | The reader owns the collection and the saved article exists. | The saved association is removed without deleting the original article. |
| getCollections | The reader is authenticated and authorized. | Only the reader's own collections are returned. |

## 6. Properties

The following properties characterize the architectural design of the module.

| Property | Description |
|---|---|
| Modularity | Personalization logic is separated from content management responsibilities. |
| Modifiability | Recommendation rules can be modified without changing article publication logic. |
| Encapsulation | Matching and ranking logic are encapsulated within the Recommendation Engine. |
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
| Processing | Article matching and ranking are completed. | Saving Recommendations |
| Saving Recommendations | Recommendations are stored successfully. | Completed |
| Completed | Results are delivered to the reader. | Idle |
| Loading Preferences | Preferences are missing or retrieval fails. | Failed |
| Loading Content | Published content is unavailable or retrieval fails. | Failed |
| Processing | Recommendation processing fails. | Failed |
| Saving Recommendations | Storage operation fails. | Failed |
| Failed | Error handling is completed. | Idle |

The successful transitions correspond to the interaction flow presented in the Dynamic Architecture Model.

Failure transitions describe proposed alternative behavior that is not explicitly represented in the current sequence diagram.

## 8. Relationships

### 8.1 Conceptual Relationships

The module is associated with the following domain concepts defined in the conceptual model.

| Relationship | Description |
|---|---|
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
| Recommendation Engine | Article Repository | Cross-module dependency through IPublishedContent |
| Recommendation Engine | Recommendation Repository | Persistence dependency |
| Collection Management Service | Collection Repository | Data access dependency |
| Collection Management Service | Saved Article Repository | Data access dependency |

The dependencies follow the selected layered architecture, where presentation components communicate with business logic components, and business logic components communicate with data access components.

### 8.3 Inter-Module Relationship

The Personalization & Recommendations module depends on the Content Management & Discovery module for published content.

This relationship is established through the IPublishedContent interface, allowing the Recommendation Engine to retrieve published articles without directly accessing the database or modifying article data.

## 9. Conclusion

The DeSCRIPTR specification defines the behavior, responsibilities, interfaces, properties, transitions, and relationships of the Personalization & Recommendations module.

The specification connects the conceptual model with the static and dynamic architecture models and establishes a foundation for the subsequent detailed design and implementation.


