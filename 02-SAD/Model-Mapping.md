
# Model Mapping – THE EDIT

**Project:** THE EDIT

**Team Members:** Alina Zenelaj, Meneta Zenelaj

**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Introduction

Model mapping establishes traceability between the conceptual model, system requirements, and architectural design of THE EDIT.

The purpose of this document is to demonstrate how domain concepts and functional requirements are represented within the selected Three-Layer Architecture with Functional Modularization.

The mapping clarifies the distribution of responsibilities between the two functional modules, their architectural components, and their interactions.

It also establishes a connection between the Software Architecture Design and the refined Detailed Design Document.

## 2. Module Responsibility Mapping

| Team Member | Functional Module | Main Responsibility |
|---|---|---|
| Alina Zenelaj | Content Management & Discovery | Article management, content validation, publication, categorization, search, and filtering. |
| Meneta Zenelaj | Personalization & Recommendations | Reader preferences, personalized recommendations, relevance ranking, personal collections, and saved articles. |

Authentication, authorization, system configuration, and the architectural foundation are shared responsibilities.

### 2.1 Design Pattern Responsibility Mapping

| Team Member | Design Pattern | Architectural Component | Purpose |
|---|---|---|---|
| Alina Zenelaj | Facade | Content Management Facade | Provides a unified entry point for editorial operations and coordinates internal business services. |
| Meneta Zenelaj | Strategy | Recommendation Engine | Separates recommendation coordination from interchangeable relevance scoring algorithms. |

Both design patterns support the selected architecture and remain within the Business Logic Layer.

They do not constitute additional functional modules.

## 3. Conceptual Model to Architectural Model

### 3.1 Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

The conceptual entities associated with the Personalization & Recommendations module are mapped to architectural components according to their responsibilities.

| Conceptual Entity | Business Logic Component | Data Access Component | Architectural Responsibility |
|---|---|---|---|
| Reader | Authentication & Authorization Service (shared) | User Repository (shared) | Identification and authorized access to reader-specific functionality. |
| Preference | Preference Management Service, Recommendation Engine | Preference Repository | Management and retrieval of reader preferences for personalization. |
| Recommendation | Recommendation Engine | Recommendation Repository | Generation, relevance scoring, ranking, and persistence of personalized recommendations. |
| Collection | Collection Management Service | Collection Repository | Creation, management, and retrieval of personal collections. |
| SavedArticle | Collection Management Service | Saved Article Repository | Management of saved article records, ownership verification, and duplicate prevention. |

The Article and Category entities belong to the Content Management & Discovery module but also support personalization through their conceptual relationships.

Published article information is accessed through IPublishedContent rather than through direct access to the database.

The Recommendation Engine uses the Strategy design pattern to evaluate article characteristics according to reader preferences.

The strategy implementations represent internal detailed design elements rather than independent architectural components.

The Collection Management Service also consumes IPublishedContent to verify article eligibility before saving an article.

### 3.2 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

The conceptual entities associated with the Content Management & Discovery module are mapped to architectural components according to their functional responsibilities.

| Conceptual Entity | Business Logic Component | Data Access Component | Architectural Responsibility |
|---|---|---|---|
| Editor | Authentication & Authorization Service (shared) | User Repository (shared) | Identification and authorized access to content management functionality. |
| Article | Content Management Facade, Article Management Service, Content Validation Service, Publication Service, Content Discovery Service | Article Repository | Creation, modification, deletion, validation, publication, retrieval, and discovery of lifestyle articles. |
| Category | Article Management Service, Content Validation Service, Content Discovery Service | Category Repository | Article categorization, category validation, and category-based content discovery. |

The Content Management Facade coordinates editorial operations while preserving the individual responsibilities of the internal business services.

The Article entity also supports the Personalization & Recommendations module through the IPublishedContent interface.

The Category entity establishes a conceptual connection between content organization and reader preferences.

### 3.3 Shared Conceptual Entity

| Conceptual Entity | Business Logic Component | Data Access Component | Architectural Responsibility |
|---|---|---|---|
| User | Authentication & Authorization Service | User Repository | Common user identification, registration, authentication, and authorization. |

The User entity represents the shared conceptual foundation for both Editor and Reader.

The inheritance relationships between User, Editor, and Reader are preserved in the detailed domain class design.

Conceptual entities represent domain information and do not correspond directly to individual architectural layers.

## 4. Functional Requirements to Architectural Components

### 4.1 Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

| Requirement ID | Functional Requirement | Architectural Components |
|---|---|---|
| FR07 | Preference Management | Preference Settings UI, Preference Management Service, Preference Repository |
| FR08 | Preference Matching | Recommendation Engine, Preference Repository, IPublishedContent |
| FR09 | Recommendation Generation | Recommendations UI, Recommendation Engine, Preference Repository, IPublishedContent, Recommendation Repository |
| FR10 | Relevance Ranking | Recommendation Engine |
| FR11 | Personal Collections | Personal Collections UI, Collection Management Service, Collection Repository |
| FR12 | Saved Articles | Personal Collections UI, Collection Management Service, Collection Repository, Saved Article Repository, IPublishedContent |

The Recommendation Engine coordinates preference matching, relevance scoring, recommendation generation, and ranking.

Within the detailed design, relevance scoring is delegated to RecommendationStrategy and its concrete implementations.

The Collection Management Service coordinates personal collection operations, verifies collection ownership, and checks whether an article is currently published before allowing it to be saved.

### 4.2 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

| Requirement ID | Functional Requirement | Architectural Components |
|---|---|---|
| FR01 | Article Management | Article Management UI, Content Management Facade, Article Management Service, Article Repository |
| FR02 | Content Categorization | Article Management UI, Content Management Facade, Article Management Service, Category Repository |
| FR03 | Content Validation | Article Management UI, Content Management Facade, Content Validation Service, Category Repository |
| FR04 | Content Publication | Article Management UI, Content Management Facade, Article Management Service, Content Validation Service, Publication Service, Article Repository |
| FR05 | Content Discovery | Content Discovery UI, Content Discovery Service, Article Repository, Category Repository |
| FR06 | Content Provision | Article Repository, IPublishedContent |

The Article Management UI delegates editorial requests to the Content Management Facade.

The facade coordinates article management, validation, and publication operations.

The Article Management Service performs article creation, modification, deletion, retrieval, and categorization.

The Content Validation Service evaluates article information against defined validation rules.

The Publication Service controls article publication status.

The Content Discovery Service supports the retrieval, search, and filtering of published articles.

The IPublishedContent interface enables the Personalization & Recommendations module to retrieve published content without directly accessing editorial persistence operations or the database.

### 4.3 Shared Functional Requirements

| Requirement ID | Functional Requirement | Architectural Components |
|---|---|---|
| FR13 | User Registration | Authentication UI, Authentication & Authorization Service, User Repository |
| FR14 | Authentication | Authentication UI, Authentication & Authorization Service, User Repository |
| FR15 | Authorization | Authentication & Authorization Service and protected business components |

These components provide shared functionality and do not constitute an independent functional module.

Protected business operations must verify the authenticated user context and applicable permissions.

### 4.4 Functional Requirement Coverage

| Functional Area | Requirement Range | Responsible Team Member |
|---|---|---|
| Content Management & Discovery | FR01–FR06 | Alina Zenelaj |
| Personalization & Recommendations | FR07–FR12 | Meneta Zenelaj |
| Shared System Functionality | FR13–FR15 | Alina Zenelaj and Meneta Zenelaj |

All fifteen functional requirements are mapped to architectural responsibilities.

This mapping establishes design traceability and does not represent completed implementation or verified functional coverage.

## 5. Static to Dynamic Architecture Mapping

The dynamic architecture model demonstrates how components defined in the static architecture collaborate during personalized recommendation generation.

### 5.1 Participating Components

| Static Architecture Component | Dynamic Architecture Responsibility |
|---|---|
| Recommendations UI | Receives the reader's request and displays ranked recommendations. |
| Recommendation Engine | Coordinates recommendation generation, preference matching, relevance scoring, and ranking. |
| Preference Repository | Retrieves the stored preferences of the reader. |
| Article Repository | Provides published articles through IPublishedContent. |
| Recommendation Repository | Stores the generated recommendations. |

The Reader participates as an external actor interacting with the Recommendations UI.

### 5.2 Interaction Mapping

| Interaction | Source | Target | Architectural Purpose |
|---|---|---|---|
| requestRecommendations() | Reader | Recommendations UI | Initiates personalized recommendation generation. |
| generateRecommendations(readerId) | Recommendations UI | Recommendation Engine | Delegates recommendation generation to the Business Logic Layer. |
| getPreferences(readerId) | Recommendation Engine | Preference Repository | Retrieves stored reader preferences. |
| getPublishedArticles() | Recommendation Engine | Article Repository through IPublishedContent | Retrieves published content from the content module. |
| matchAndRankArticles() | Recommendation Engine | Recommendation Engine | Represents internal article evaluation and recommendation ranking. |
| saveRecommendations(readerId, recommendations) | Recommendation Engine | Recommendation Repository | Stores generated recommendations. |
| rankedRecommendations | Recommendation Engine | Recommendations UI | Returns the ranked recommendation results. |
| displayRecommendations() | Recommendations UI | Reader | Presents personalized recommendations. |

The interaction begins when an authenticated reader requests personalized recommendations.

The Recommendation Engine retrieves the reader's preferences and obtains published articles through IPublishedContent.

The articles are evaluated and ranked according to their relevance to the reader's preferences.

The generated recommendations are stored and returned to the Recommendations UI.

### 5.3 Detailed Design Refinement

The internal recommendation processing activity is refined in the Detailed Design Document through the Strategy design pattern.

The Recommendation Engine delegates score calculation to RecommendationStrategy while maintaining responsibility for recommendation coordination and ranking.

The strategy implementations are internal to the Recommendation Engine at the architectural level.

The existing dynamic architecture diagram represents the main recommendation generation scenario.

Editorial workflows and saved article operations are specified separately in the module DeSCRIPTR and detailed design documentation.

They are not represented as additional interactions in the existing recommendation sequence diagram.

## 6. Architectural Layer Mapping

### 6.1 Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

| Architectural Layer | Components | Responsibility |
|---|---|---|
| Presentation Layer | Preference Settings UI, Recommendations UI, Personal Collections UI | User interaction and presentation of personalization functionality. |
| Business Logic Layer | Preference Management Service, Recommendation Engine, Collection Management Service | Execution of personalization rules, recommendation generation, and personal collection management. |
| Data Access Layer | Preference Repository, Recommendation Repository, Collection Repository, Saved Article Repository | Retrieval and persistence of personalization-related data. |

The RecommendationStrategy interface and its concrete implementations refine the internal structure of the Recommendation Engine within the Business Logic Layer.

The Presentation Layer does not communicate directly with repositories or the database.

### 6.2 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

| Architectural Layer | Components | Responsibility |
|---|---|---|
| Presentation Layer | Article Management UI, Content Discovery UI | Editorial interaction, article presentation, search, and filtering. |
| Business Logic Layer | Content Management Facade, Article Management Service, Content Validation Service, Publication Service, Content Discovery Service | Coordination and execution of content management, validation, publication, and discovery operations. |
| Data Access Layer | Article Repository, Category Repository, IPublishedContent | Article and category retrieval, persistence, and provision of published content. |

The Content Management Facade coordinates the internal editorial services within the Business Logic Layer.

The Article Management UI communicates with the facade rather than directly coordinating the individual editorial services.

The Content Discovery UI communicates with the Content Discovery Service.

The Article Repository implements IPublishedContent and provides published article information to authorized architectural consumers.

### 6.3 Shared Architectural Components

| Architectural Layer | Shared Component | Responsibility |
|---|---|---|
| Presentation Layer | Authentication UI | Supports registration and authentication interactions. |
| Business Logic Layer | Authentication & Authorization Service | Coordinates authentication and authorization rules. |
| Data Access Layer | User Repository | Retrieves and stores user information. |

System configuration supports the initialization and coordination of the shared architectural foundation.

The database provides persistent storage accessed through repository components.

### 6.4 Architectural Dependency Rules

The architectural design establishes the following dependency principles:

- Presentation components communicate with Business Logic components.
- Business Logic components access persistent information through Data Access components.
- Presentation components do not access repositories or the database directly.
- Repository components encapsulate database access.
- Cross-module content retrieval is performed through IPublishedContent.
- Internal Facade and Strategy collaborations remain within the Business Logic Layer.
- Internal design refinements do not introduce reverse dependencies between architectural layers.

Domain classes represent shared or module-specific business information and do not constitute an additional service layer.

The detailed organization of domain classes and architectural packages is defined in the System Package Structure document.

## 7. Inter-Module Relationship Mapping

### 7.1 Conceptual Relationship Mapping

The conceptual model establishes relationships between personalization entities and content-related entities.

| Conceptual Relationship | Architectural Representation |
|---|---|
| Article – Recommendation | The Recommendation Engine evaluates published articles obtained through IPublishedContent. |
| Category – Preference | Reader preferences refer to content categories that support preference matching. |
| Article – SavedArticle | The Collection Management Service verifies published article eligibility through IPublishedContent before creating saved article records. |

The following relationships support internal personalization responsibilities.

| Conceptual Relationship | Architectural Representation |
|---|---|
| Reader – Preference | The Preference Management Service manages preferences associated with a reader. |
| Reader – Recommendation | The Recommendation Engine generates recommendations associated with the corresponding reader. |
| Reader – Collection | The Collection Management Service associates personal collections with their respective owners. |
| Collection – SavedArticle | The Collection Management Service manages saved article records within collections. |

The following relationships support content management and shared responsibilities.

| Conceptual Relationship | Architectural Representation |
|---|---|
| Editor – Article | Editorial business components manage articles associated with authorized editors. |
| Category – Article | Content management components assign and validate article categories. |
| User – Editor | Shared user functionality supports editor identification and authorization. |
| User – Reader | Shared user functionality supports reader identification and authorization. |

Conceptual associations do not necessarily require direct dependencies between the corresponding architectural components.

### 7.2 Inter-Module Interface Mapping

| Interface Element | Specification |
|---|---|
| Interface Name | IPublishedContent |
| Providing Module | Content Management & Discovery |
| Provider Component | Article Repository |
| Consuming Module | Personalization & Recommendations |
| Consumer Components | Recommendation Engine, Collection Management Service |
| Operation | `getPublishedArticles(): List<Article>` |
| Input Parameters | None |
| Return Value | List of published Article objects |

### 7.3 Interface Contract

**Preconditions:**

- The interface provider is accessible.
- Required persistence resources are available.

**Postconditions:**

- Only articles with Published status are returned.
- Stored article information remains unchanged.
- An empty list is returned when no published articles are available.

The Recommendation Engine uses the interface to obtain content for preference matching and recommendation generation.

The Collection Management Service uses the interface to verify whether an article is eligible to be saved.

Neither consumer modifies article information or publication status through IPublishedContent.

### 7.4 Inter-Module Responsibility Separation

| Responsibility | Responsible Module |
|---|---|
| Article creation and modification | Content Management & Discovery |
| Article validation | Content Management & Discovery |
| Publication status management | Content Management & Discovery |
| Published content provision | Content Management & Discovery |
| Reader preference management | Personalization & Recommendations |
| Recommendation generation and relevance scoring | Personalization & Recommendations |
| Personal collection management | Personalization & Recommendations |
| Saved article eligibility verification | Personalization & Recommendations, using IPublishedContent |

The separation of responsibilities reduces unnecessary coupling between the two functional modules.

The treatment of existing recommendation and saved article references after article unpublication or deletion must be coordinated between both modules before implementation.

## 8. Quality Attribute Mapping

### 8.1 Utility Tree Scenario Mapping

| Scenario ID | Quality Attribute | Responsible Team Member | Supporting Architectural Components |
|---|---|---|---|
| QS01 | Performance | Meneta Zenelaj | Recommendations UI, Recommendation Engine, Preference Repository, Article Repository, Recommendation Repository |
| QS02 | Modifiability | Meneta Zenelaj | Recommendation Engine, IPublishedContent |
| QS03 | Performance | Alina Zenelaj | Content Discovery UI, Content Discovery Service, Article Repository, Category Repository |
| QS04 | Maintainability | Alina Zenelaj | Content Management Facade, Content Validation Service |

### 8.2 Architectural Support for Quality Scenarios

#### QS01 – Recommendation Performance

The Recommendation Engine coordinates preference retrieval, published content retrieval, recommendation processing, and persistence.

The defined performance target is intended to be evaluated under the agreed prototype test conditions.

#### QS02 – Recommendation Modifiability

The Strategy design pattern separates relevance scoring algorithms from recommendation coordination.

Recommendation rules using existing domain information can be modified without directly changing article publication logic or the IPublishedContent contract.

#### QS03 – Content Discovery Performance

The Content Discovery Service coordinates search and filtering operations through the Article Repository and Category Repository.

The separation of discovery logic from persistence responsibilities supports independent performance evaluation and optimization.

#### QS04 – Content Validation Maintainability

The Content Validation Service encapsulates article validation rules.

The Content Management Facade coordinates validation without transferring individual validation responsibilities to presentation components.

Changes to validation rules using existing domain information are intended to remain localized within the content management module.

### 8.3 Non-Functional Requirement Mapping

| Requirement ID | Quality Attribute | Architectural Support |
|---|---|---|
| NFR01 | Performance | Defined discovery and recommendation services with repository-based data retrieval. |
| NFR02 | Modifiability | Strategy pattern and separation of recommendation logic from content publication. |
| NFR03 | Security | Shared authentication and authorization, reader-specific access checks, and collection ownership verification. |
| NFR04 | Maintainability | Functional modularization, Facade coordination, Strategy implementations, and defined interfaces. |
| NFR05 | Usability | Dedicated presentation components for editorial, discovery, preference, recommendation, and collection functionality. |
| NFR06 | Reliability | Repository-based persistence of reader preferences, personal collections, and saved articles. |
| NFR07 | Scalability | Modular component responsibilities and support for additional articles and categories. |
| NFR08 | Testability | Separation of business rules from presentation and persistence responsibilities. |

These mappings describe the intended architectural contribution to the non-functional requirements.

The achievement of quality objectives must be evaluated through implementation, functional verification, and appropriate quality attribute tests.

No measured performance or completed verification results are claimed at this design stage.

## 9. Architectural Traceability

### 9.1 Traceability Between Design Models

| Design Model | Mapped Element | Target Model |
|---|---|---|
| Conceptual Model | Domain entities and relationships | Architectural components and detailed domain classes |
| System Requirements | Functional requirements | Architectural component responsibilities |
| System Requirements | Non-functional requirements | Architectural decisions and quality attribute scenarios |
| Static Architecture Model | Components and dependencies | Dynamic interactions and detailed classes |
| Dynamic Architecture Model | Recommendation generation interactions | Detailed operations and business behavior |
| Module DeSCRIPTR | States, responsibilities, interfaces, and contracts | Detailed class and operation specifications |
| Utility Tree | Quality attribute scenarios | Architectural decisions and proposed verification activities |
| Detailed Design Document | Classes, operations, patterns, and packages | Planned object-oriented implementation |

### 9.2 Design Pattern Traceability

| Architectural Component | Detailed Design Elements | Design Pattern |
|---|---|---|
| Content Management Facade | ContentManagementFacade, ArticleManagementService, ContentValidationService, PublicationService | Facade |
| Recommendation Engine | RecommendationEngine, RecommendationStrategy, PreferenceBasedStrategy, InterestBasedStrategy | Strategy |

The Facade pattern refines the coordination of editorial operations.

The Strategy pattern refines the internal recommendation scoring behavior.

Both patterns must remain identifiable in the detailed design and subsequent implementation.

### 9.3 Detailed Design Documentation

The detailed mapping of architectural components to classes, packages, operations, and design patterns is provided in the Detailed Design Document.

- [Content Management Model Mapping](../03-DDD/Content-Management-Model-Mapping.md)
- [Personalization Model Mapping](../03-DDD/Personalization-Model-Mapping.md)
- [System Package Structure](../03-DDD/Package-Structure.md)
- [Content Management Detailed Design](../03-DDD/Content-Management-Detailed-Design.md)
- [Personalization Detailed Design](../03-DDD/Personalization-Detailed-Design.md)
- [Content Management Facade Design Pattern](../03-DDD/Content-Management-Design-Pattern.md)
- [Personalization Strategy Design Pattern](../03-DDD/Personalization-Design-Pattern.md)

### 9.4 Related Architecture Documentation

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [System Requirements](System-Requirements.md)
- [Architectural Evaluation](Architectural-Evaluation.md)
- [Static Architecture Model](Static-Architecture.md)
- [Dynamic Architecture Model](Dynamic-Architecture.md)
- [Content Management DeSCRIPTR](Content-Management-DeSCRIPTR.md)
- [Personalization DeSCRIPTR](Personalization-DeSCRIPTR.md)
- [Utility Tree](Utility-Tree.md)

### 9.5 Consistency Review

The refined model mapping addresses the following design elements:

- Both functional modules and their responsibilities.
- All nine conceptual domain entities.
- Functional requirements FR01–FR15.
- Non-functional requirements NFR01–NFR08.
- All three architectural layers.
- Shared authentication and authorization components.
- Static and dynamic architecture relationships.
- The Content Management Facade.
- The Recommendation Engine Strategy refinement.
- Both consumers of IPublishedContent.
- Quality attribute scenarios QS01–QS04.
- Traceability between architectural and detailed design models.

The final joint review must confirm consistency between the diagrams, documentation, operation contracts, and planned implementation.

## 10. Conclusion

The model mapping demonstrates how the conceptual structure and system requirements of THE EDIT are represented within the selected Three-Layer Architecture with Functional Modularization.

Both functional modules are mapped across the Presentation, Business Logic, and Data Access layers, with defined responsibilities and controlled inter-module communication.

The Content Management Facade coordinates editorial operations, while the Strategy design pattern supports interchangeable recommendation scoring algorithms.

The IPublishedContent interface establishes collaboration between the Content Management & Discovery and Personalization & Recommendations modules for recommendation generation and saved article eligibility verification.

The mapping connects the conceptual model, system requirements, static architecture, dynamic architecture, quality attribute scenarios, and detailed design.

It provides a foundation for consistent object-oriented implementation, independent module development, integration, and subsequent system verification.
