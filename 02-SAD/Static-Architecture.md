
# Static Architecture Model

## 1. Introduction

The static architecture model of THE EDIT describes the structural organization of the system, its main software components, their responsibilities and dependencies.

The system follows a Three-Layer Architecture combined with functional modularization. This approach separates the user interface, business logic and data access responsibilities while maintaining two distinct functional modules.

The static architecture model incorporates the architectural refinements introduced during the detailed design phase.

## 2. Component Diagram

![Static Architecture Model](Static-Architecture.png)

*Figure 1: Static architecture component diagram of THE EDIT.*

[Editable Draw.io diagram](Static-Architecture.drawio)

## 3. Architectural Layers

### 3.1 Presentation Layer

The Presentation Layer provides the interfaces through which readers and editors interact with the platform. It forwards user requests to the corresponding business logic components.

Editorial operations are delegated to the Content Management Facade, while content discovery and personalization requests are forwarded to their corresponding business services.

### 3.2 Business Logic Layer

The Business Logic Layer contains the functional rules and processing logic of the platform, including content management, validation, publication, personalization and recommendation generation.

This layer also contains the internal coordination mechanisms required to support the Facade and Strategy design patterns.

### 3.3 Data Access Layer

The Data Access Layer manages communication between the business logic components and the database through dedicated repositories.

Repositories encapsulate persistence operations and provide controlled access to stored information.

This separation prevents presentation components from accessing the database directly.

## 4. Functional Modules

### 4.1 Content Management & Discovery

Responsible team member: Alina Zenelaj

This module manages editorial content and enables readers to discover published articles.

| Layer | Component | Responsibility |
|---|---|---|
| Presentation | Article Management UI | Provides an interface for managing articles. |
| Presentation | Content Discovery UI | Enables article browsing, searching and filtering. |
| Business Logic | Content Management Facade | Provides a unified entry point for editorial operations and coordinates internal business services. |
| Business Logic | Article Management Service | Manages article creation, modification, deletion and retrieval. |
| Business Logic | Content Validation Service | Validates article information and mandatory content requirements. |
| Business Logic | Publication Service | Controls article publication and publication status. |
| Business Logic | Content Discovery Service | Processes published article retrieval, search and filtering requests. |
| Data Access | Article Repository | Manages article persistence and retrieval and implements IPublishedContent. |
| Data Access | Category Repository | Provides category retrieval and existence verification. |

#### Facade Design Pattern

The Content Management Facade simplifies communication between the Article Management UI and the internal editorial services.

The facade coordinates the following components:

- Article Management Service
- Content Validation Service
- Publication Service

The Article Management UI communicates with the facade instead of accessing these services directly.

The Content Discovery UI continues to communicate independently with the Content Discovery Service.

The facade represents an internal refinement of the Business Logic Layer and does not introduce an additional architectural layer.

### 4.2 Personalization & Recommendations

Responsible team member: Meneta Zenelaj

This module personalizes the reader experience based on individual preferences and supports personal article collections.

| Layer | Component | Responsibility |
|---|---|---|
| Presentation | Preference Settings UI | Enables readers to manage their preferences. |
| Presentation | Recommendations UI | Displays personalized article recommendations. |
| Presentation | Personal Collections UI | Enables readers to organize saved articles. |
| Business Logic | Preference Management Service | Processes and validates reader preference information. |
| Business Logic | Recommendation Engine | Matches and ranks published articles according to reader preferences. |
| Business Logic | Collection Management Service | Manages personal collections, saved articles and article eligibility verification. |
| Data Access | Preference Repository | Stores and retrieves reader preferences. |
| Data Access | Recommendation Repository | Manages recommendation data. |
| Data Access | Collection Repository | Manages personal collection data. |
| Data Access | Saved Article Repository | Manages saved article records. |

#### Strategy Design Pattern

The relevance scoring logic is treated as an internal responsibility of the Recommendation Engine rather than an independent architectural component.

During detailed design, this responsibility is refined through the Strategy design pattern.

The Recommendation Engine delegates scoring operations to the RecommendationStrategy interface, which supports different recommendation algorithms through concrete strategy implementations:

- PreferenceBasedStrategy
- InterestBasedStrategy

This approach allows recommendation algorithms to evolve without modifying the Content Management & Discovery module or the published content interface.

The individual strategy classes are represented in the detailed class diagram rather than as separate components in the static architecture model.

## 5. Shared Components

Both functional modules use shared authentication and authorization functionality.

| Component | Layer | Responsibility |
|---|---|---|
| Authentication UI | Presentation | Provides registration and login interfaces. |
| Authentication & Authorization Service | Business Logic | Manages user authentication and access permissions. |
| User Repository | Data Access | Stores and retrieves user account information. |

These components support both modules and do not constitute an additional functional module.

Authentication and authorization requirements must be enforced during the implementation of protected editorial and personalization operations.

## 6. Module Interfaces and Collaboration

The interaction between the two functional modules is supported through the IPublishedContent interface.

| Interface | Provider | Consumer |
|---|---|---|
| IPublishedContent | Article Repository | Recommendation Engine |
| IPublishedContent | Article Repository | Collection Management Service |

The Article Repository provides access to published article information through this interface.

The Recommendation Engine requires published articles to generate personalized recommendations based on reader preferences.

The Collection Management Service requires published article information to verify whether an article is eligible to be saved in a personal collection.

Both consumers use the same interface provided by the Content Management & Discovery module.

This interface establishes an explicit contract between the modules without requiring personalization components to access editorial repositories or the database directly.

### 6.1 Interface Specification

- Interface name: IPublishedContent
- Provider: Article Repository
- Consumers: Recommendation Engine and Collection Management Service
- Purpose: Provide published articles for recommendation processing and saved article eligibility verification.
- Operation: getPublishedArticles()
- Input: No input parameters.
- Output: List of Article objects.
- Precondition: The interface provider and its required persistence resources must be available.
- Postcondition: Only articles with Published status are returned. Stored article information remains unchanged.

If no published articles are available, the operation returns an empty list.

### 6.2 Recommendation Generation

The Recommendation Engine retrieves published articles through IPublishedContent and combines them with reader preferences.

The selected recommendation strategy evaluates the articles and calculates their relevance scores. The resulting recommendations are ranked and stored through the Recommendation Repository.

### 6.3 Saved Article Eligibility

The Collection Management Service uses IPublishedContent to verify that an article is currently published before allowing it to be saved.

Collection ownership and duplicate saved article records must also be verified before persistence.

The Collection Management Service does not modify article information or publication status.

## 7. Architectural Dependencies

The architecture follows a downward dependency structure between architectural layers:

- Presentation Layer depends on the Business Logic Layer.
- Business Logic Layer depends on the Data Access Layer.
- Data Access Layer communicates with the database.
- Presentation components do not access repositories or the database directly.
- Cross-module business collaboration is performed through defined interfaces.
- Internal collaborations within the Business Logic Layer support the coordination of related business responsibilities.

### 7.1 Content Management Dependencies

| Source Component | Target Component |
|---|---|
| Article Management UI | Content Management Facade |
| Content Discovery UI | Content Discovery Service |
| Content Management Facade | Article Management Service |
| Content Management Facade | Content Validation Service |
| Content Management Facade | Publication Service |
| Article Management Service | Article Repository |
| Article Management Service | Category Repository |
| Content Validation Service | Category Repository |
| Publication Service | Article Repository |
| Content Discovery Service | Article Repository |
| Content Discovery Service | Category Repository |

### 7.2 Personalization Dependencies

| Source Component | Target Component or Interface |
|---|---|
| Preference Settings UI | Preference Management Service |
| Recommendations UI | Recommendation Engine |
| Personal Collections UI | Collection Management Service |
| Preference Management Service | Preference Repository |
| Recommendation Engine | Preference Repository |
| Recommendation Engine | Recommendation Repository |
| Recommendation Engine | IPublishedContent |
| Collection Management Service | Collection Repository |
| Collection Management Service | Saved Article Repository |
| Collection Management Service | IPublishedContent |

### 7.3 Shared Component Dependencies

| Source Component | Target Component |
|---|---|
| Authentication UI | Authentication & Authorization Service |
| Authentication & Authorization Service | User Repository |

All repositories communicate with the shared database.

### 7.4 UML Representation

Dashed arrows represent dependencies between components.

The provided and required interface notation represents the contract used for cross-module collaboration.

The Article Repository provides IPublishedContent, while the Recommendation Engine and Collection Management Service consume this interface.

The internal collaborations introduced by the Facade and Strategy patterns remain within the Business Logic Layer and do not introduce reverse dependencies between architectural layers.

## 8. Database

THE EDIT uses a shared database for persistent storage of articles, categories, user accounts, preferences, recommendations, collections and saved articles.

Each repository is responsible for accessing its corresponding data.

Business logic components access persistent information through repositories and defined interfaces rather than communicating directly with the database.

The database represents the persistence infrastructure rather than an additional functional module.

## 9. Architectural Benefits

The proposed architecture supports:

- Separation of concerns.
- Clear distribution of module responsibilities.
- Independent development of functional components.
- Simplified editorial service coordination through the Facade pattern.
- Flexible recommendation algorithms through the Strategy pattern.
- Maintainability and testability of business logic.
- Controlled collaboration between modules.
- Reduced dependencies between presentation and internal business services.
- Consistent access to published content.
- Future extension of content and personalization functionality.

These benefits represent architectural objectives that must be evaluated during implementation and testing.

## 10. Conclusion

The static architecture model establishes the structural foundation of THE EDIT by defining its layers, functional modules, components and interfaces.

The integration of the Content Management Facade improves editorial service coordination, while the internal Strategy design supports flexible recommendation algorithms.

The IPublishedContent interface enables controlled collaboration between both functional modules by supporting recommendation generation and saved article eligibility verification.

The refined architecture provides a consistent reference for the Dynamic Architecture Model, detailed class design, package structure and subsequent implementation of the system.

