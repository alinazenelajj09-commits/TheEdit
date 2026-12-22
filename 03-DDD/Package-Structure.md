
# Package Structure – THE EDIT

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Team Members:** Alina Zenelaj and Meneta Zenelaj  
**Design Phase:** Detailed Design Document (DDD)  

---

## 1. Introduction

The package structure defines the organization of software components within THE EDIT. It follows the architectural decisions established during the Software Architecture Design phase and incorporates the refinements introduced during detailed design.

The system is organized into two functional modules supported by shared technical components and domain entities.

The package structure combines functional modularization with Three-Layer Architecture.

## 2. Package Organization

The proposed package structure is:

```text
theedit/
├── content/
│   ├── presentation/
│   ├── business/
│   ├── data/
│   └── domain/
│
├── personalization/
│   ├── presentation/
│   ├── business/
│   ├── data/
│   └── domain/
│
└── shared/
    ├── presentation/
    ├── business/
    ├── data/
    ├── domain/
    └── configuration/
```

The package structure is independent of a specific implementation framework.

The domain packages contain business entities and their relationships. They do not represent an additional architectural service layer.

## 3. Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

### 3.1 Package Responsibilities

| Package | Responsibility |
|---|---|
| content.presentation | Article management and content discovery interfaces. |
| content.business | Article management, validation, publication, editorial coordination, search and filtering. |
| content.data | Article and category persistence and published content provision. |
| content.domain | Domain entities related to editorial content and categorization. |

### 3.2 Presentation Package

**Package:** `theedit.content.presentation`

| Class | Responsibility |
|---|---|
| ArticleManagementUI | Provides editorial article management interactions. |
| ContentDiscoveryUI | Provides browsing, searching, filtering and article viewing interactions. |

### 3.3 Business Package

**Package:** `theedit.content.business`

| Class | Responsibility |
|---|---|
| ContentManagementFacade | Coordinates editorial workflows through the Facade pattern. |
| ArticleManagementService | Manages article creation, modification, deletion and retrieval. |
| ContentValidationService | Validates article information and category validity. |
| PublicationService | Controls article publication and unpublication. |
| ContentDiscoveryService | Provides published article discovery functionality. |

ContentManagementFacade acts as the unified entry point for editorial operations.

### 3.4 Data Package

**Package:** `theedit.content.data`

| Class or Interface | Responsibility |
|---|---|
| ArticleRepository | Provides article persistence and retrieval operations. |
| CategoryRepository | Provides category retrieval and existence checks. |
| IPublishedContent | Defines the contract for retrieving published articles. |

ArticleRepository implements the IPublishedContent interface.

### 3.5 Domain Package

**Package:** `theedit.content.domain`

| Class | Responsibility |
|---|---|
| Editor | Represents an authorized content editor. |
| Article | Represents curated lifestyle content. |
| Category | Represents content classification. |

Editor inherits common user attributes from the shared User class.

Article and Category are also referenced by the Personalization & Recommendations module.

## 4. Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

### 4.1 Package Responsibilities

| Package | Responsibility |
|---|---|
| personalization.presentation | Preference settings, recommendations and personal collection interfaces. |
| personalization.business | Preference management, recommendation generation, relevance ranking and collection management. |
| personalization.data | Persistence of preferences, recommendations, collections and saved articles. |
| personalization.domain | Domain entities related to readers and personalized content. |

### 4.2 Presentation Package

**Package:** `theedit.personalization.presentation`

| Class | Responsibility |
|---|---|
| PreferenceSettingsUI | Provides reader preference management interactions. |
| RecommendationsUI | Provides recommendation request and display functionality. |
| PersonalCollectionsUI | Provides personal collection and saved article interactions. |

### 4.3 Business Package

**Package:** `theedit.personalization.business`

| Class or Interface | Responsibility |
|---|---|
| PreferenceManagementService | Retrieves, validates and updates reader preferences. |
| RecommendationEngine | Coordinates recommendation generation, scoring and ranking. |
| CollectionManagementService | Manages personal collections, saved articles and ownership validation. |
| RecommendationStrategy | Defines the common recommendation scoring contract. |
| PreferenceBasedStrategy | Implements preference-based recommendation scoring. |
| InterestBasedStrategy | Implements interest-based recommendation scoring. |

RecommendationEngine acts as the context of the Strategy pattern.

PreferenceBasedStrategy and InterestBasedStrategy implement the RecommendationStrategy interface.

### 4.4 Data Package

**Package:** `theedit.personalization.data`

| Class | Responsibility |
|---|---|
| PreferenceRepository | Provides reader preference persistence and retrieval. |
| RecommendationRepository | Provides recommendation persistence and retrieval. |
| CollectionRepository | Provides personal collection persistence and retrieval. |
| SavedArticleRepository | Provides saved article persistence and retrieval. |

### 4.5 Domain Package

**Package:** `theedit.personalization.domain`

| Class | Responsibility |
|---|---|
| Reader | Represents a user receiving personalized content. |
| Preference | Represents individual reader preferences. |
| Recommendation | Represents a recommended article and its relevance score. |
| Collection | Represents a personal collection of articles. |
| SavedArticle | Represents an article saved within a personal collection. |

Reader inherits common user attributes from the shared User class.

Recommendation and SavedArticle reference the Article class provided by the Content Management & Discovery module.

Preference references the Category class.

## 5. Shared Packages

Shared packages support both functional modules and do not constitute an additional functional module.

| Package | Responsibility |
|---|---|
| shared.presentation | Shared authentication interface. |
| shared.business | Authentication and authorization logic. |
| shared.data | User persistence. |
| shared.domain | Common user domain information. |
| shared.configuration | Common application configuration and component initialization. |

### 5.1 Shared Components

| Component or Class | Package |
|---|---|
| Authentication UI | shared.presentation |
| Authentication and Authorization Service | shared.business |
| UserRepository | shared.data |
| User | shared.domain |
| Application Configuration | shared.configuration |

The shared User class provides common identity and profile attributes inherited by Editor and Reader.

The detailed implementation of authentication, authorization and configuration must be coordinated between both team members.

## 6. Domain Class Organization

The nine entities established during conceptual modeling are preserved in the detailed package structure.

| Domain Class | Package | Responsible Team Member |
|---|---|---|
| User | shared.domain | Shared |
| Editor | content.domain | Alina Zenelaj |
| Article | content.domain | Alina Zenelaj |
| Category | content.domain | Alina Zenelaj |
| Reader | personalization.domain | Meneta Zenelaj |
| Preference | personalization.domain | Meneta Zenelaj |
| Recommendation | personalization.domain | Meneta Zenelaj |
| Collection | personalization.domain | Meneta Zenelaj |
| SavedArticle | personalization.domain | Meneta Zenelaj |

Each domain entity must have one consistent definition within the implementation.

Domain classes may be referenced by presentation, business and data access components as required.

These references represent the exchange and organization of business information rather than service calls between architectural layers.

Domain classes must not depend on presentation components, business services or repositories.

## 7. Package Dependencies

The package structure follows the downward dependency principle established in the architectural model.

The main architectural communication direction is:

```text
Presentation Layer
        |
        v
Business Logic Layer
        |
        v
Data Access Layer
        |
        v
Database
```

### 7.1 Architectural Dependency Rules

- Presentation packages depend on the corresponding business packages.
- Business packages depend on the required data access packages.
- Data access packages communicate with the persistence infrastructure.
- Presentation packages do not directly access repositories or the database.
- Data access packages do not depend on presentation or business packages.
- Internal collaboration between business components is permitted.
- Domain classes do not initiate calls to application services or repositories.
- Shared configuration initializes and connects application components without introducing reverse service dependencies.

### 7.2 Main Package Dependencies

| Source Package | Target Package | Purpose |
|---|---|---|
| content.presentation | content.business | Editorial and content discovery operations. |
| content.business | content.data | Article and category persistence operations. |
| personalization.presentation | personalization.business | Preference, recommendation and collection operations. |
| personalization.business | personalization.data | Personalization-related persistence operations. |
| personalization.business | content.data | Published content retrieval through IPublishedContent. |
| shared.presentation | shared.business | Authentication interactions. |
| shared.business | shared.data | User persistence and retrieval. |

### 7.3 Domain Dependencies

| Source Package | Target Package | Purpose |
|---|---|---|
| content.domain | shared.domain | Editor inherits User. |
| personalization.domain | shared.domain | Reader inherits User. |
| personalization.domain | content.domain | References to Article and Category. |

Application components may reference the domain types required by their operation signatures and responsibilities.

The domain package dependencies do not introduce reverse dependencies between architectural service layers.

## 8. Inter-Module Communication

Communication between the two functional modules is supported by the IPublishedContent interface.

The interface belongs to the `theedit.content.data` package and is implemented by ArticleRepository.

### 8.1 Interface Contract

```text
IPublishedContent
+ getPublishedArticles(): List<Article>
```

| Element | Specification |
|---|---|
| Interface | IPublishedContent |
| Provider | ArticleRepository |
| Consumers | RecommendationEngine, CollectionManagementService |
| Input | No input parameters |
| Output | List of published Article objects |
| Precondition | The published content provider is available. |
| Postcondition | Only published articles are returned and stored article information remains unchanged. |

### 8.2 Recommendation Generation

RecommendationEngine uses IPublishedContent to retrieve published articles for preference matching, relevance scoring and recommendation generation.

### 8.3 Collection Management

CollectionManagementService uses IPublishedContent to verify whether an article is eligible to be saved into a personal collection.

### 8.4 Architectural Consistency

The interface allows the personalization module to retrieve published content without directly accessing the database or editorial services.

The contract does not expose operations for creating, modifying or deleting articles.

This dependency preserves the architectural communication direction from the business logic layer to the data access layer.

## 9. Mapping Between SAD and DDD

| Architectural Component | Detailed Design Class or Interface | Design Package |
|---|---|---|
| Article Management UI | ArticleManagementUI | content.presentation |
| Content Discovery UI | ContentDiscoveryUI | content.presentation |
| Editorial Service Coordination | ContentManagementFacade | content.business |
| Article Management Service | ArticleManagementService | content.business |
| Content Validation Service | ContentValidationService | content.business |
| Publication Service | PublicationService | content.business |
| Content Discovery Service | ContentDiscoveryService | content.business |
| Article Repository | ArticleRepository | content.data |
| Category Repository | CategoryRepository | content.data |
| Published Content Interface | IPublishedContent | content.data |
| Preference Settings UI | PreferenceSettingsUI | personalization.presentation |
| Recommendations UI | RecommendationsUI | personalization.presentation |
| Personal Collections UI | PersonalCollectionsUI | personalization.presentation |
| Preference Management Service | PreferenceManagementService | personalization.business |
| Recommendation Engine | RecommendationEngine | personalization.business |
| Recommendation Engine Scoring Refinement | RecommendationStrategy | personalization.business |
| Recommendation Engine Scoring Refinement | PreferenceBasedStrategy | personalization.business |
| Recommendation Engine Scoring Refinement | InterestBasedStrategy | personalization.business |
| Collection Management Service | CollectionManagementService | personalization.business |
| Preference Repository | PreferenceRepository | personalization.data |
| Recommendation Repository | RecommendationRepository | personalization.data |
| Collection Repository | CollectionRepository | personalization.data |
| Saved Article Repository | SavedArticleRepository | personalization.data |
| Authentication UI | Authentication UI | shared.presentation |
| Authentication and Authorization Service | Authentication and Authorization Service | shared.business |
| User Repository | UserRepository | shared.data |

The Facade and Strategy participants represent refinements introduced during detailed design.

The final class names of the shared authentication components will be established during their detailed implementation design.

## 10. Design Pattern Organization

### 10.1 Facade Pattern

| Pattern Participant | Class | Package |
|---|---|---|
| Client | ArticleManagementUI | content.presentation |
| Facade | ContentManagementFacade | content.business |
| Subsystem Component | ArticleManagementService | content.business |
| Subsystem Component | ContentValidationService | content.business |
| Subsystem Component | PublicationService | content.business |

The Facade pattern simplifies editorial coordination without introducing an additional architectural layer.

### 10.2 Strategy Pattern

| Pattern Participant | Class or Interface | Package |
|---|---|---|
| Context | RecommendationEngine | personalization.business |
| Strategy | RecommendationStrategy | personalization.business |
| Concrete Strategy | PreferenceBasedStrategy | personalization.business |
| Concrete Strategy | InterestBasedStrategy | personalization.business |

The Strategy pattern separates recommendation scoring algorithms from the main recommendation generation workflow.

Both patterns must be represented in the final source code.

## 11. Design Rationale

The selected package organization combines functional modularization with layered architecture.

Organizing packages by functional responsibility allows each team member to develop and maintain their assigned module while preserving common architectural principles.

The separation of presentation, business logic and data access supports maintainability, testability and controlled dependencies.

Dedicated domain packages preserve the conceptual model without duplicating shared entities.

The IPublishedContent interface supports controlled collaboration between both functional modules.

The Facade and Strategy patterns remain within their corresponding business packages because they support business workflow coordination and algorithm selection.

## 12. Architectural Refinements

The following refinements have been introduced during detailed design:

| Refinement | Required Architectural Alignment |
|---|---|
| ContentManagementFacade | Update the static architecture to represent editorial workflow coordination. |
| RecommendationStrategy | Document scoring strategies as internal refinements of RecommendationEngine. |
| CollectionManagementService | Include its dependency on IPublishedContent. |
| Domain Packages | Reflect the selected domain class organization in both module mappings. |
| Shared Components | Coordinate authentication, authorization and configuration responsibilities. |

The relevant SAD documents must be updated to reflect these refinements.

The selected package organization must be confirmed jointly by both team members before implementation.

## 13. Implementation Considerations

The implementation must preserve the defined package responsibilities and architectural dependency rules.

The following aspects must be addressed during development:

- Create one implementation for each domain entity.
- Implement the defined repository operations.
- Implement Facade and Strategy through actual class collaborations.
- Maintain a consistent IPublishedContent contract.
- Enforce authentication and authorization requirements.
- Preserve domain relationships and data integrity.
- Prevent direct presentation-to-database communication.
- Verify package dependencies through code review and testing.

The final programming language, framework and database technology must be selected according to the project requirements.

## 14. Related Documentation

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Software Architecture Design](../02-SAD/README.md)
- [Static Architecture](../02-SAD/Static-Architecture.md)
- [Dynamic Architecture](../02-SAD/Dynamic-Architecture.md)
- [Content Management Detailed Design](Content-Management-Detailed-Design.md)
- [Personalization Detailed Design](Personalization-Detailed-Design.md)
- [Content Management Model Mapping](Content-Management-Model-Mapping.md)
- [Personalization Model Mapping](Personalization-Model-Mapping.md)
- [Content Management Design Pattern](Content-Management-Design-Pattern.md)
- [Personalization Design Pattern](Personalization-Design-Pattern.md)
- [Design Rationale](Design-Rationale.md)
- [Glossary](Glossary.md)

## 15. Conclusion

The package structure establishes a consistent foundation for the implementation of THE EDIT.

It preserves the selected Three-Layer Architecture while organizing application components according to their functional responsibilities.

The integration of domain packages, detailed classes, design patterns and inter-module interfaces ensures traceability between conceptual modeling, software architecture and detailed design.

The proposed structure must remain consistent with the final source code throughout the implementation process.
