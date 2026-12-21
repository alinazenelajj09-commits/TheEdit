
# Detailed Design – Personalization & Recommendations

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Responsible Team Member:** Meneta Zenelaj  
**Document:** Detailed Design Document (DDD)  
**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Description

The Personalization & Recommendations module is responsible for adapting lifestyle content to individual reader preferences and supporting the organization of saved articles.

The module transforms the architectural components defined in the SAD into concrete classes, attributes, operations, interfaces and relationships.

Its main functionalities include:

- Managing reader preferences.
- Retrieving published articles.
- Matching articles with reader preferences.
- Calculating relevance scores.
- Generating and ranking personalized recommendations.
- Creating and managing personal collections.
- Saving and removing articles.

The detailed design follows object-oriented principles and separates presentation, business logic and data access responsibilities.

## 2. Detailed Class Diagram

![Personalization Class Diagram](/03-DDD/Personalization-Class-Diagram.png)

[View Editable UML Class Diagram](/03-DDD/Personalization-Class-Diagram.drawio)

The diagram presents the classes and interfaces required for the implementation of the module.

The classes are organized into three architectural layers and a separate visual group containing domain classes. Domain classes represent business concepts and do not constitute an additional architectural layer.

## 3. States (S)

The recommendation generation process contains the following states:

| State | Description |
|---|---|
| Idle | The module is ready to receive a request. |
| Loading Preferences | Reader preferences are retrieved. |
| Loading Content | Published articles are retrieved from the Content Management module. |
| Processing | Articles are evaluated and ranked using the selected recommendation strategy. |
| Saving Recommendations | Generated recommendations are stored. |
| Completed | Recommendations are available for presentation to the reader. |
| Failed | An error prevents successful completion of the operation. |

These states describe an individual recommendation request rather than the permanent state of the entire module.

Preference updates and collection operations are handled independently.

## 4. Collaborations (C)

### 4.1 Presentation Layer

| Class | Collaboration | Purpose |
|---|---|---|
| PreferenceSettingsUI | PreferenceManagementService | Retrieves and updates reader preferences. |
| RecommendationsUI | RecommendationEngine | Requests and displays personalized recommendations. |
| PersonalCollectionsUI | CollectionManagementService | Supports collection and saved article operations. |

### 4.2 Business Logic Layer

| Class | Collaboration | Purpose |
|---|---|---|
| PreferenceManagementService | PreferenceRepository | Retrieves and stores preferences. |
| RecommendationEngine | PreferenceRepository | Obtains reader preferences. |
| RecommendationEngine | IPublishedContent | Retrieves published articles. |
| RecommendationEngine | RecommendationRepository | Stores generated recommendations. |
| RecommendationEngine | RecommendationStrategy | Delegates relevance score calculation. |
| CollectionManagementService | CollectionRepository | Retrieves and stores collections. |
| CollectionManagementService | SavedArticleRepository | Manages saved article records. |
| CollectionManagementService | IPublishedContent | Checks whether an article is eligible to be saved. |

### 4.3 Recommendation Generation

The recommendation generation process is performed through the following collaboration:

1. RecommendationsUI requests personalized recommendations.
2. RecommendationEngine retrieves reader preferences from PreferenceRepository.
3. Published articles are obtained through IPublishedContent.
4. RecommendationEngine delegates score calculation to RecommendationStrategy.
5. Articles are ranked according to their relevance scores.
6. RecommendationRepository stores the generated recommendations.
7. RecommendationsUI displays the ranked results.

This collaboration connects the Personalization & Recommendations module with the Content Management & Discovery module.

## 5. Responsibilities (R)

### 5.1 Presentation Classes

| Class | Responsibilities |
|---|---|
| PreferenceSettingsUI | Displays reader preferences and submits preference updates. |
| RecommendationsUI | Requests recommendations and presents ranked results. |
| PersonalCollectionsUI | Displays collections and submits collection-related requests. |

Presentation classes delegate business operations to the corresponding services instead of accessing repositories directly.

### 5.2 Business Logic Classes

| Class or Interface | Responsibilities |
|---|---|
| PreferenceManagementService | Retrieves, validates and updates reader preferences. |
| RecommendationEngine | Coordinates article retrieval, scoring, ranking and recommendation storage. |
| CollectionManagementService | Creates collections, validates ownership and manages saved articles. |
| RecommendationStrategy | Defines the contract for calculating article relevance scores. |
| PreferenceBasedStrategy | Evaluates articles using interests, skin type and budget preferences. |
| InterestBasedStrategy | Evaluates articles according to reader interests. |

The Strategy design pattern separates recommendation algorithms from the RecommendationEngine.

### 5.3 Data Access Classes

| Class or Interface | Responsibilities |
|---|---|
| PreferenceRepository | Retrieves and stores reader preferences. |
| RecommendationRepository | Stores and retrieves recommendations. |
| CollectionRepository | Stores and retrieves personal collections. |
| SavedArticleRepository | Stores, retrieves and removes saved article records and checks for duplicates. |
| IPublishedContent | Provides access to published articles through an inter-module interface. |

IPublishedContent belongs to the Content Management & Discovery module and is consumed by the Personalization & Recommendations module.

### 5.4 Domain Classes

| Class | Responsibilities |
|---|---|
| User | Represents common user information and identity. |
| Reader | Represents a registered reader and inherits common user attributes. |
| Preference | Represents reader interests, skin type and budget preferences. |
| Recommendation | Represents a recommended article and its relevance score. |
| Collection | Represents a personal collection created by a reader. |
| SavedArticle | Represents an article saved within a collection. |
| Article | Represents lifestyle content provided by the Content Management module. |
| Category | Represents the classification of articles and reader interests. |

User is a shared domain class. Article and Category originate from the Content Management & Discovery module.

## 6. Interfaces (I)

### 6.1 Provided Operations

| Class | Operation | Purpose |
|---|---|---|
| PreferenceManagementService | `getPreferences(readerId)` | Retrieves reader preferences. |
| PreferenceManagementService | `updatePreferences(readerId, preferences)` | Updates validated preferences. |
| RecommendationEngine | `generateRecommendations(readerId)` | Generates and ranks recommendations. |
| RecommendationEngine | `setStrategy(strategy)` | Configures the recommendation algorithm. |
| CollectionManagementService | `createCollection(readerId, name)` | Creates a personal collection. |
| CollectionManagementService | `getCollections(readerId)` | Retrieves collections belonging to the reader. |
| CollectionManagementService | `saveArticle(readerId, collectionId, articleId)` | Saves an eligible article. |
| CollectionManagementService | `removeSavedArticle(readerId, collectionId, articleId)` | Removes a saved article record. |

### 6.2 Operation Contracts

| Operation | Precondition | Postcondition |
|---|---|---|
| getPreferences | The reader is authenticated and authorized. | Only the reader's preferences are returned. |
| updatePreferences | The reader is authorized and preference values are valid. | Updated preferences are stored. |
| generateRecommendations | The reader is authenticated, preferences are available and required repositories are accessible. | Ranked recommendations are generated, stored and returned on success. |
| setStrategy | A valid RecommendationStrategy implementation is provided. | The engine uses the selected strategy for subsequent calculations. |
| createCollection | The reader is authenticated and the collection name is valid. | A collection associated with the reader is created. |
| getCollections | The reader is authenticated and authorized. | Only collections belonging to the reader are returned. |
| saveArticle | The reader owns the collection and the article is published and eligible. | The article is saved without creating a duplicate entry. |
| removeSavedArticle | The reader owns the collection and the saved article record exists. | The saved record is removed without deleting the original article. |

Reader identity must be obtained from the authenticated session rather than relying on an unverified identifier submitted by the client.

### 6.3 Required Interface

**Interface:** `IPublishedContent`

**Provider:** Content Management & Discovery

**Consumers:**

- RecommendationEngine
- CollectionManagementService

**Operation:** `getPublishedArticles(): List<Article>`

**Precondition:** The content provider is accessible.

**Postcondition:** Only published articles are returned, and the original article data remains unchanged.

### 6.4 Strategy Interface

**Interface:** `RecommendationStrategy`

**Operation:** `calculateScore(article: Article, preferences: List<Preference>): Double`

**Precondition:** A valid article and a valid preference list are provided.

**Postcondition:** A relevance score is returned without modifying the article or reader preferences.

The interface is implemented by PreferenceBasedStrategy and InterestBasedStrategy.

## 7. Properties (P)

The detailed design supports the following quality objectives:

| Property | Design Approach |
|---|---|
| Modularity | Responsibilities are distributed among presentation classes, business services and repositories. |
| Modifiability | Recommendation algorithms can be changed through the Strategy interface. |
| Maintainability | Each class has clearly defined responsibilities. |
| Encapsulation | Internal data and validation operations are protected through access modifiers. |
| Security | Personal data and collection operations require authentication and authorization. |
| Reliability | Repository operations support persistent storage and prevent duplicate saved article records. |
| Testability | Recommendation strategies and business operations can be tested independently of the user interface. |
| Performance | Recommendation generation targets the response time defined in the Utility Tree. |
| Extensibility | Additional recommendation strategies can be introduced without changing the scoring interface. |

These properties represent design objectives that must be evaluated during implementation and testing.

## 8. Transitions (T)

The following transitions describe the recommendation generation process:

| Current State | Event | Next State |
|---|---|---|
| Idle | Recommendation request received | Loading Preferences |
| Loading Preferences | Preferences retrieved successfully | Loading Content |
| Loading Content | Published articles retrieved | Processing |
| Processing | Scoring and ranking completed | Saving Recommendations |
| Saving Recommendations | Recommendations stored successfully | Completed |
| Completed | Results delivered | Idle |
| Loading Preferences | Required preferences unavailable or retrieval fails | Failed |
| Loading Content | Content retrieval fails | Failed |
| Processing | Recommendation calculation fails | Failed |
| Saving Recommendations | Storage operation fails | Failed |
| Failed | Error handling completed | Idle |

An empty list of published articles may produce an empty recommendation result rather than a processing error.

## 9. Relationships (R)

### 9.1 Domain Relationships

| Source Class | Target Class | Relationship |
|---|---|---|
| Reader | User | Generalization |
| Reader | Preference | Association (1 to 0..*) |
| Category | Preference | Association (1 to 0..*) |
| Reader | Recommendation | Association (1 to 0..*) |
| Article | Recommendation | Association (1 to 0..*) |
| Reader | Collection | Association (1 to 0..*) |
| Collection | SavedArticle | Association (1 to 0..*) |
| Article | SavedArticle | Association (1 to 0..*) |
| Category | Article | Association (1 to 0..*) |

These relationships preserve the domain structure established in the conceptual model.

### 9.2 Architectural Relationships

Presentation classes depend on their corresponding business services.

Business services use repositories and required interfaces to access persistent information.

Repositories depend on the domain classes that represent the information being stored or retrieved.

The module does not access the database directly from the presentation layer.

### 9.3 Strategy Relationships

| Source | Target | Relationship |
|---|---|---|
| RecommendationEngine | RecommendationStrategy | Association |
| PreferenceBasedStrategy | RecommendationStrategy | Realization |
| InterestBasedStrategy | RecommendationStrategy | Realization |

RecommendationEngine acts as the Context of the Strategy design pattern, while the two concrete strategies provide interchangeable scoring algorithms.

### 9.4 Inter-Module Relationships

RecommendationEngine and CollectionManagementService depend on IPublishedContent to obtain published articles.

This interface establishes a defined connection between the two functional modules without requiring the personalization services to access the database directly.

## 10. Architectural Consistency

The detailed design maintains the three-layer architecture selected in the SAD.

The presentation layer delegates requests to business services, while the business logic layer accesses repositories and required data access interfaces.

The Strategy pattern represents an internal business logic collaboration and does not introduce an additional architectural layer.

Domain classes represent shared business data types rather than independent functional modules.

The detailed design remains independent of a specific programming framework.

## 11. Conclusion

The detailed design of the Personalization & Recommendations module establishes the class structure, responsibilities, interfaces, collaborations and relationships required for implementation.

The separation of responsibilities supports maintainability, testability and modularity, while the Strategy design pattern provides flexibility in recommendation scoring.

The design provides a foundation for operation specifications, implementation and subsequent system testing.
