
# Detailed Design Document (DDD) – THE EDIT

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Team Members:** Alina Zenelaj and Meneta Zenelaj  
**Architecture:** Three-Layer Architecture with Functional Modularization

---

## 1. Introduction

The Detailed Design Document describes the internal structure and technical design of THE EDIT, a curated lifestyle platform that provides relevant and personalized content.

This phase builds upon the Conceptual Model and the Software Architecture Design (SAD), refining architectural components into packages, classes, interfaces, methods and their relationships.

The detailed design establishes the technical foundation for the object-oriented implementation of both functional modules.

It includes UML class diagrams, detailed DeSCRIPTR specifications, operation contracts, design patterns, model mappings, design rationale and system terminology.

## 2. Design Objectives

The main objectives of the detailed design are:

- Maintain consistency with the conceptual and architectural models.
- Define clear class responsibilities and interactions.
- Apply object-oriented design principles.
- Maintain separation between functional modules and architectural layers.
- Apply suitable design patterns.
- Define consistent inter-module interface contracts.
- Specify operation preconditions and postconditions.
- Establish traceability between requirements and detailed design elements.
- Support maintainability, modifiability and testability.
- Establish a structured foundation for implementation and testing.

## 3. Team Members and Responsibilities

| Team Member | Responsible Module | Main Responsibilities |
|---|---|---|
| Alina Zenelaj | Content Management & Discovery | Article management, content validation, publication, categorization, content discovery and Facade pattern. |
| Meneta Zenelaj | Personalization & Recommendations | Reader preferences, recommendation generation, relevance ranking, personal collections, saved articles and Strategy pattern. |

Each team member is responsible for the detailed design and implementation of their assigned functional module.

Both team members contribute to the shared package structure, authentication, system configuration, integration and consistency between design models.

### 3.1 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

The module manages editorial workflows and provides access to published lifestyle content.

Its detailed design includes:

- Article creation, modification and deletion.
- Content validation.
- Article publication and unpublication.
- Content categorization.
- Published article searching and filtering.
- Published content provision through IPublishedContent.
- Facade design pattern.

### 3.2 Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

The module manages reader-specific information and personalized content interaction.

Its detailed design includes:

- Reader preference management.
- Preference matching.
- Recommendation generation.
- Relevance scoring and ranking.
- Personal collection management.
- Saved article management.
- Strategy design pattern.

### 3.3 Shared Responsibilities

The shared responsibilities include:

- Common domain entities.
- System package organization.
- Authentication and authorization.
- System configuration.
- Inter-module interface consistency.
- Database and persistence coordination.
- System integration.
- Final model verification.

Shared components support both functional modules and do not constitute an additional functional module.

## 4. Architectural Foundation

The detailed design follows the Three-Layer Architecture with Functional Modularization established during the SAD phase.

### 4.1 Architectural Layers

| Architectural Layer | Responsibility |
|---|---|
| Presentation Layer | User interaction, request handling and result presentation. |
| Business Logic Layer | Business rules, validation, workflow coordination and recommendation processing. |
| Data Access Layer | Persistent data retrieval, storage and repository operations. |

Dependencies follow the downward structure between architectural layers.

Presentation components communicate with business components, while business components access persistent information through repositories and defined data access interfaces.

Presentation components must not directly access repositories or the database.

### 4.2 Detailed Design Refinements

The detailed design introduces two design patterns within the Business Logic Layer.

| Functional Module | Design Pattern | Main Design Element |
|---|---|---|
| Content Management & Discovery | Facade | ContentManagementFacade |
| Personalization & Recommendations | Strategy | RecommendationEngine and RecommendationStrategy |

ContentManagementFacade coordinates specialized editorial services.

RecommendationEngine delegates relevance scoring to interchangeable strategy implementations.

These patterns refine internal business behavior without introducing additional functional modules or architectural layers.

The refined SAD documentation incorporates these design decisions.

The compatibility of internal same-layer collaborations with the project-specific architectural dependency constraints must be confirmed before implementation.

### 4.3 Domain Model Organization

Domain classes preserve the business entities and relationships established in the Conceptual Model.

The proposed domain package organization is:

| Package | Domain Classes |
|---|---|
| theedit.shared.domain | User |
| theedit.content.domain | Editor, Article, Category |
| theedit.personalization.domain | Reader, Preference, Recommendation, Collection, SavedArticle |

User provides the common domain foundation for Editor and Reader.

Article and Category remain under the responsibility of the Content Management & Discovery module while being referenced by the Personalization & Recommendations module.

Domain classes represent business information rather than an additional architectural service layer.

The proposed domain package organization must be confirmed jointly before implementation.

## 5. Detailed Design Documentation Structure

The Detailed Design Document consists of shared system documentation and individual module documentation.

### 5.1 Shared System Documentation

| Document | Description |
|---|---|
| [Package Structure](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Package-Structure.md) | Defines system packages, class organization, dependencies and architectural responsibilities. |
| [Design Rationale](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Design-Rationale.md) | Documents design decisions, alternatives, constraints, rationale and trade-offs. |
| [Glossary](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Glossary.md) | Defines business concepts, architectural terminology, UML notation and technical terms. |

### 5.2 Content Management & Discovery Documentation

**Responsible Team Member:** Alina Zenelaj

| Document | Description |
|---|---|
| [Content Management Detailed Design](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Content-Management-Detailed-Design.md) | Defines detailed classes, responsibilities, DeSCRIPTR specifications and UML relationships. |
| [Content Management Class Diagram](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Content-Management-Class-Diagram.png) | Presents the detailed UML class structure of the module. |
| [Editable Content Management Class Diagram](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Content-Management-Class-Diagram.drawio) | Provides the editable source of the UML class diagram. |
| [Content Management Operation Specifications](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Content-Management-Operation-Specifications.md) | Defines selected facade operations, preconditions, postconditions and exceptional situations. |
| [Content Management Design Pattern](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Content-Management-Design-Pattern.md) | Explains the Facade pattern, participants, collaborations and design rationale. |
| [Content Management Model Mapping](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Content-Management-Model-Mapping.md) | Establishes traceability between conceptual entities, architectural components, detailed classes and requirements. |

### 5.3 Personalization & Recommendations Documentation

**Responsible Team Member:** Meneta Zenelaj

| Document | Description |
|---|---|
| [Personalization Detailed Design](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Personalization-Detailed-Design.md) | Defines detailed classes, responsibilities, DeSCRIPTR specifications and UML relationships. |
| [Personalization Class Diagram](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Personalization-Class-Diagram.png) | Presents the detailed UML class structure of the module. |
| [Editable Personalization Class Diagram](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Personalization-Class-Diagram.drawio) | Provides the editable source of the UML class diagram. |
| [Personalization Operation Specifications](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Personalization-Operation-Specifications.md) | Defines selected RecommendationEngine operations, preconditions, postconditions and exceptional situations. |
| [Personalization Design Pattern](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Personalization-Design-Pattern.md) | Explains the Strategy pattern, participants, scoring approaches and design rationale. |
| [Personalization Model Mapping](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Personalization-Model-Mapping.md) | Establishes traceability between conceptual entities, architectural components, detailed classes and requirements. |

## 6. Detailed Class Diagrams

The UML class diagrams represent the internal structure of both functional modules.

They define:

- Classes and interfaces.
- Attributes and operations.
- Visibility modifiers.
- Associations and multiplicities.
- Dependencies.
- Generalization relationships.
- Interface realizations.
- Design pattern participants.

### 6.1 Content Management & Discovery

[View Content Management Class Diagram](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Content-Management-Class-Diagram.png)

| Architectural Responsibility | Classes and Interfaces |
|---|---|
| Presentation | ArticleManagementUI, ContentDiscoveryUI |
| Business Logic | ContentManagementFacade, ArticleManagementService, ContentValidationService, PublicationService, ContentDiscoveryService |
| Data Access | ArticleRepository, CategoryRepository, IPublishedContent |
| Domain Model | User, Editor, Article, Category |

The diagram represents editorial service coordination, content validation, publication, discovery and the provision of published content.

### 6.2 Personalization & Recommendations

[View Personalization Class Diagram](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/03-DDD/Personalization-Class-Diagram.png)

| Architectural Responsibility | Classes and Interfaces |
|---|---|
| Presentation | PreferenceSettingsUI, RecommendationsUI, PersonalCollectionsUI |
| Business Logic | PreferenceManagementService, RecommendationEngine, CollectionManagementService |
| Strategy Participants | RecommendationStrategy, PreferenceBasedStrategy, InterestBasedStrategy |
| Data Access | PreferenceRepository, RecommendationRepository, CollectionRepository, SavedArticleRepository |
| External Interface | IPublishedContent |
| Domain Model | User, Reader, Preference, Recommendation, Collection, SavedArticle, Article, Category |

The diagram represents reader preference management, recommendation processing, relevance scoring and personal collection management.

Article, Category and User are referenced domain classes rather than duplicated implementations.

## 7. Detailed DeSCRIPTR Specifications

Both functional modules include detailed DeSCRIPTR specifications within their respective detailed design documents.

The specifications refine the architectural module descriptions into detailed class responsibilities and interactions.

| DeSCRIPTR Element | Detailed Design Purpose |
|---|---|
| Description | Defines the purpose and scope of the module. |
| States | Identifies relevant business and processing states. |
| Collaborations | Defines interactions between classes and interfaces. |
| Responsibilities | Specifies the responsibilities of detailed design elements. |
| Interfaces | Defines provided and required operations and contracts. |
| Properties | Identifies relevant attributes, rules and constraints. |
| Transitions | Describes changes between business or processing states. |
| Relationships | Defines associations, dependencies, generalizations and realizations. |

### 7.1 Content Management States

The article lifecycle includes:

- Draft.
- Under Validation.
- Validated.
- Published.
- Unpublished.
- Deleted.

Under Validation and Validated may represent temporary processing states rather than independently persisted article statuses.

### 7.2 Personalization States

The recommendation generation workflow includes:

- Idle.
- Loading Preferences.
- Loading Content.
- Processing.
- Saving Recommendations.
- Completed.
- Failed.

These states describe an individual recommendation generation request rather than the persistent state of the entire personalization module.

## 8. Operation Specifications

Operation specifications define the expected behavior of selected business classes before implementation.

Each specification includes:

- Operation signature.
- Input parameters.
- Return value.
- Preconditions.
- Postconditions.
- Processing logic.
- Exceptional situations.
- Proposed test cases.

### 8.1 Content Management Operations

**Selected Class:** ContentManagementFacade

| Operation | Purpose |
|---|---|
| `createArticle(article: Article): Article` | Coordinates article validation and creation. |
| `updateArticle(article: Article): Article` | Coordinates validation and modification of an existing article. |
| `publishArticle(articleId: Integer): void` | Coordinates article validation and controlled publication. |

The selected operations establish expected editorial behavior, authorization requirements and data consistency rules.

### 8.2 Personalization Operations

**Selected Class:** RecommendationEngine

| Operation | Purpose |
|---|---|
| `generateRecommendations(readerId: Integer): List<Recommendation>` | Coordinates personalized recommendation generation. |
| `setStrategy(strategy: RecommendationStrategy): void` | Configures the active recommendation scoring strategy. |
| `matchAndRankArticles(articles: List<Article>, preferences: List<Preference>): List<Recommendation>` | Evaluates articles and coordinates relevance ranking. |

The selected operations establish the expected recommendation workflow, strategy configuration and ranking behavior.

The proposed test cases describe planned verification rather than completed testing.

## 9. Design Patterns

Two object-oriented design patterns are incorporated into the detailed design of THE EDIT.

### 9.1 Facade Pattern

**Responsible Team Member:** Alina Zenelaj

**Pattern Type:** Structural Design Pattern

**Purpose:** Simplify editorial workflow coordination.

| Pattern Role | Class |
|---|---|
| Client | ArticleManagementUI |
| Facade | ContentManagementFacade |
| Subsystem Component | ArticleManagementService |
| Subsystem Component | ContentValidationService |
| Subsystem Component | PublicationService |

ContentManagementFacade provides a unified entry point for editorial operations.

It coordinates the specialized services without transferring all their responsibilities into a single business class.

The pattern reduces the need for presentation components to coordinate internal editorial workflows.

### 9.2 Strategy Pattern

**Responsible Team Member:** Meneta Zenelaj

**Pattern Type:** Behavioral Design Pattern

**Purpose:** Support interchangeable recommendation scoring algorithms.

| Pattern Role | Class or Interface |
|---|---|
| Context | RecommendationEngine |
| Strategy | RecommendationStrategy |
| Concrete Strategy | PreferenceBasedStrategy |
| Concrete Strategy | InterestBasedStrategy |

RecommendationEngine delegates relevance score calculation to the selected strategy.

PreferenceBasedStrategy evaluates multiple preference criteria, while InterestBasedStrategy focuses on reader interests and article categories.

The pattern allows scoring rules to evolve independently of the main recommendation generation workflow.

### 9.3 Pattern Implementation Requirements

Both patterns must be represented through actual class relationships and collaborations in the source code.

Their presence in the detailed design documentation alone does not establish successful implementation.

The final implementation must preserve the responsibilities and interfaces of the documented pattern participants.

## 10. Inter-Module Collaboration

The two functional modules collaborate through the IPublishedContent interface.

The Content Management & Discovery module provides published lifestyle content.

The Personalization & Recommendations module consumes this content for recommendation generation and saved article eligibility verification.

### 10.1 Interface Participants

| Element | Responsibility |
|---|---|
| ArticleRepository | Implements IPublishedContent. |
| RecommendationEngine | Retrieves published articles for recommendation generation. |
| CollectionManagementService | Verifies whether an article is eligible to be saved. |

### 10.2 Interface Contract

| Interface Element | Specification |
|---|---|
| Interface | IPublishedContent |
| Package | theedit.content.data |
| Providing Module | Content Management & Discovery |
| Provider | ArticleRepository |
| Consuming Module | Personalization & Recommendations |
| Consumers | RecommendationEngine, CollectionManagementService |
| Operation | `getPublishedArticles(): List<Article>` |
| Input Parameters | None |
| Return Value | List of published Article objects |

**Preconditions:**

- The interface provider is accessible.
- Required persistence resources are available.

**Postconditions:**

- Only articles with Published status are returned.
- Stored article information remains unchanged.
- An empty list is returned when no published articles are available.

### 10.3 Collaboration Constraints

The Personalization & Recommendations module must not directly access the content management database or modify editorial information through IPublishedContent.

CollectionManagementService remains responsible for collection ownership verification and duplicate prevention.

Only published articles may be included in new recommendations or added as new saved articles.

The treatment of existing saved article and recommendation references after article unpublication or deletion remains subject to a joint design decision.

## 11. System Package Organization

The system package structure combines functional modularization with architectural layer separation.

### 11.1 Content Management Packages

| Package | Responsibility |
|---|---|
| theedit.content.presentation | Editorial and content discovery interfaces. |
| theedit.content.business | Editorial workflows, validation, publication, discovery and Facade pattern. |
| theedit.content.data | Article and category repositories and IPublishedContent. |
| theedit.content.domain | Editor, Article and Category domain classes. |

### 11.2 Personalization Packages

| Package | Responsibility |
|---|---|
| theedit.personalization.presentation | Preference, recommendation and collection interfaces. |
| theedit.personalization.business | Preference management, recommendation processing, collection management and Strategy pattern. |
| theedit.personalization.data | Preference, recommendation, collection and saved article repositories. |
| theedit.personalization.domain | Reader, Preference, Recommendation, Collection and SavedArticle domain classes. |

### 11.3 Shared Packages

| Package | Responsibility |
|---|---|
| theedit.shared.presentation | Shared user interaction and authentication components. |
| theedit.shared.business | Shared authentication and authorization responsibilities. |
| theedit.shared.data | Shared user persistence responsibilities. |
| theedit.shared.domain | Common User domain class. |
| theedit.shared.configuration | System configuration and component integration. |

The detailed shared security and configuration classes will be confirmed according to the selected implementation technology.

The complete proposed package organization is documented in the System Package Structure document.

## 12. Requirements Traceability

The detailed design preserves traceability between system requirements and their supporting design elements.

### 12.1 Functional Requirements

| Requirement | Description | Responsible Module |
|---|---|---|
| FR01 | Article Management | Content Management & Discovery |
| FR02 | Content Categorization | Content Management & Discovery |
| FR03 | Content Validation | Content Management & Discovery |
| FR04 | Content Publication | Content Management & Discovery |
| FR05 | Content Discovery | Content Management & Discovery |
| FR06 | Content Provision | Content Management & Discovery |
| FR07 | Preference Management | Personalization & Recommendations |
| FR08 | Preference Matching | Personalization & Recommendations |
| FR09 | Recommendation Generation | Personalization & Recommendations |
| FR10 | Relevance Ranking | Personalization & Recommendations |
| FR11 | Personal Collections | Personalization & Recommendations |
| FR12 | Saved Articles | Personalization & Recommendations |
| FR13 | User Registration | Shared |
| FR14 | Authentication | Shared |
| FR15 | Authorization | Shared |

Detailed mappings between requirements, classes and operations are provided in the corresponding module model mapping documents.

### 12.2 Non-Functional Requirements

| Requirement | Quality Attribute | Detailed Design Contribution |
|---|---|---|
| NFR01 | Performance | Focused business processing and repository-based data retrieval. |
| NFR02 | Modifiability | Separation of business responsibilities and interchangeable recommendation strategies. |
| NFR03 | Security | Shared authentication, authorization and ownership validation. |
| NFR04 | Maintainability | Layered organization, functional modularization and defined interfaces. |
| NFR05 | Usability | Dedicated presentation components for editorial and reader functionality. |
| NFR06 | Reliability | Controlled operations, validation and persistent data management. |
| NFR07 | Scalability | Separation of content retrieval, persistence and recommendation processing. |
| NFR08 | Testability | Independently testable business operations and design pattern participants. |

These contributions represent expected design benefits rather than verified implementation results.

### 12.3 Quality Attribute Scenarios

| Scenario | Quality Attribute | Responsible Team Member | Design Target |
|---|---|---|---|
| QS01 | Performance | Meneta Zenelaj | Generate and display recommendations within two seconds under agreed prototype conditions. |
| QS02 | Modifiability | Meneta Zenelaj | Modify recommendation scoring rules without changing the content management module or published content contract when existing article attributes are sufficient. |
| QS03 | Performance | Alina Zenelaj | Search and filter published articles within two seconds under defined prototype conditions. |
| QS04 | Maintainability | Alina Zenelaj | Introduce a validation rule using existing article information within four working hours without modifying presentation or recommendation components. |

The quality scenarios must be evaluated during implementation and testing.

Performance results and successful regression testing have not yet been established.

## 13. Design Rationale and Terminology

### 13.1 Design Rationale

The Design Rationale document explains the main design decisions of THE EDIT.

| Decision ID | Design Decision |
|---|---|
| DD01 | Three-Layer Architecture |
| DD02 | Functional Modularization |
| DD03 | Facade Pattern |
| DD04 | Strategy Pattern |
| DD05 | Inter-Module Communication |
| DD06 | Repository-Based Data Access |
| DD07 | Domain Model Organization |
| DD08 | Rule-Based Recommendations |
| DD09 | Authentication and Authorization |
| DD10 | Controlled Article Lifecycle |
| DD11 | Personal Collections |
| DD12 | Error Handling and Data Consistency |

Each decision documents the problem, alternatives, selected solution, rationale and relevant trade-offs.

The document also identifies outstanding design decisions and expected quality attribute contributions.

### 13.2 Technical Glossary

The Glossary establishes consistent terminology across the project documentation.

It defines:

- Business and domain concepts.
- Architectural terminology.
- Object-oriented design concepts.
- UML notation and relationships.
- Design pattern terminology.
- Module components.
- Security concepts.
- Functional and quality requirements.
- Implementation and testing terminology.

Consistent terminology supports communication between both team members and reduces ambiguity between design models.

## 14. Consistency Between Design Models

The detailed design establishes a connection between the Conceptual Model, SAD and planned implementation.

| Design Phase | Main Representation |
|---|---|
| Conceptual Model | Business entities, attributes and domain relationships. |
| Software Architecture Design | Architectural components, layers, interfaces and module interactions. |
| Detailed Design Document | Packages, classes, interfaces, operations and design patterns. |
| Implementation | Object-oriented source code, persistence mechanisms and application functionality. |
| Testing | Functional verification, integration testing and quality attribute evaluation. |

### 14.1 Documented Architectural Refinements

The detailed design introduced the following refinements:

- Integration of ContentManagementFacade into the editorial architecture.
- Internal refinement of RecommendationEngine through the Strategy pattern.
- Identification of CollectionManagementService as an additional IPublishedContent consumer.
- Consistent published content interface contracts.
- Proposed domain package locations and ownership.
- Detailed functional requirement mappings.
- Detailed quality requirement and scenario mappings.
- Operation contracts with preconditions and postconditions.

These refinements are reflected in the updated SAD and DDD documentation.

### 14.2 Model Consistency Checklist

| Verification Criterion | Status |
|---|---|
| Conceptual entities represented in detailed class models | Documented |
| Domain attributes and relationships preserved | Documented |
| SAD components mapped to detailed classes | Documented |
| System package structure defined | Documented |
| Domain package organization proposed | Documented |
| Detailed DeSCRIPTR specifications provided | Documented |
| Operation specifications provided for both modules | Documented |
| Facade pattern represented in detailed design | Documented |
| Strategy pattern represented in detailed design | Documented |
| Inter-module interface contract defined | Documented |
| Both IPublishedContent consumers identified | Documented |
| Functional requirements mapped | Documented |
| Quality requirements and scenarios mapped | Documented |
| Design rationale and glossary provided | Documented |
| Final architectural consistency verification | Pending |
| Repository links and diagram availability | Pending verification |
| Implementation consistency | Pending implementation |
| Functional and quality attribute verification | Pending testing |

The status Documented indicates that the corresponding design element is represented in the project documentation.

It does not indicate completed implementation, successful testing or final approval.

## 15. Related Documentation

### 15.1 Conceptual Model

- [Conceptual Model Overview](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/01-Conceptual-Model/README.md)
- [Conceptual Model Diagram](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/01-Conceptual-Model/Conceptual-Model.png)

### 15.2 Software Architecture Design

- [Software Architecture Design Overview](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/README.md)
- [Product Overview](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/Product-Overview.md)
- [System Requirements](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/System-Requirements.md)
- [Architectural Evaluation](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/Architectural-Evaluation.md)
- [Static Architecture](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/Static-Architecture.md)
- [Dynamic Architecture](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/Dynamic-Architecture.md)
- [Utility Tree](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/Utility-Tree.md)
- [SAD Model Mapping](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/02-SAD/Model-Mapping.md)

### 15.3 Project Overview

- [THE EDIT – Main Project README](https://github.com/alinazenelajj09-commits/TheEdit/blob/main/README.md)

## 16. Development Status

| Project Phase | Status |
|---|---|
| Conceptual Model | Documented |
| Software Architecture Design | Documented and refined |
| Detailed Design Document | Documented – final review pending |
| Object-Oriented Implementation | Planned |
| System Integration | Planned |
| Functional Testing | Planned |
| Quality Attribute Evaluation | Planned |

The detailed design documentation has been prepared for both functional modules.

The next stage consists of final model verification, confirmation of outstanding design decisions and preparation for implementation.

### 16.1 Outstanding Design Decisions

| Topic | Required Action |
|---|---|
| Domain package organization | Jointly confirm proposed package locations and dependencies. |
| Architectural dependency constraints | Confirm internal Facade and Strategy collaborations against the project-specific layered architecture rule. |
| Article deletion and unpublication policy | Define the treatment of existing recommendation and saved article references. |
| Recommendation configuration | Confirm scoring criteria, weights, normalization rules and default strategy. |
| Implementation technologies | Select the programming language, framework and database. |
| Shared security components | Define detailed authentication and authorization mechanisms. |
| Persistence consistency | Establish database relationships, integrity constraints and transaction boundaries. |
| Performance evaluation | Confirm datasets, workloads and testing conditions. |
| Final documentation verification | Verify repository links, diagrams and consistency between design models. |

These decisions must be coordinated between both team members before the corresponding functionality is implemented.

### 16.2 Implementation Preparation

The implementation phase must preserve:

- The selected Three-Layer Architecture.
- The responsibilities of both functional modules.
- The agreed system package structure.
- The conceptual domain entities and relationships.
- The detailed class responsibilities and operation contracts.
- The Facade and Strategy design patterns.
- The IPublishedContent interface contract.
- Shared authentication and authorization requirements.
- Functional and non-functional requirements.

Each team member must contribute to the implementation of their assigned functional module through identifiable Git commits.

Shared functionality and integration activities must be coordinated between both team members.

## 17. Conclusion

The Detailed Design Document establishes the connection between software architecture and implementation.

It defines the internal structure of THE EDIT through detailed classes, interfaces, packages, operations and object-oriented design patterns.

The Content Management & Discovery module uses the Facade pattern to coordinate editorial workflows, while the Personalization & Recommendations module uses the Strategy pattern to support flexible recommendation scoring.

The IPublishedContent interface enables controlled collaboration between both functional modules.

The documented operation specifications, model mappings, design rationale and quality attribute scenarios provide a structured foundation for implementation and testing.

Following final consistency verification and confirmation of the outstanding design decisions, the project can proceed to object-oriented implementation.

The achievement of functional and quality requirements will be evaluated through subsequent implementation, integration and testing.

