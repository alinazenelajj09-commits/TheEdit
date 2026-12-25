# THE EDIT

### A Curated Lifestyle Platform for Women

## 1. Project Information

- **University:** UBT
- **Course:** Software System Design
- **Project:** THE EDIT – A Curated Lifestyle Platform for Women
- **Architecture:** Three-Layer Architecture with Functional Modularization
- **Implementation:** PHP 8.2+, MySQL/MariaDB, HTML, CSS and JavaScript

## 2. Team Members and Responsibilities

| Team Member | Responsible Module | Main Responsibilities |
|---|---|---|
| Alina Zenelaj | Content Management & Discovery | Article management, content validation, publication, categorization, content discovery and Facade pattern. |
| Meneta Zenelaj | Personalization & Recommendations | Reader preferences, recommendation generation, relevance ranking, personal collections, saved articles and Strategy pattern. |

Each team member is responsible for the design and implementation of their assigned functional module.

Both team members contribute to the conceptual model, architectural foundation, shared components, authentication, system configuration and integration.

### 2.1 Package Responsibilities

| Team Member | Packages |
|---|---|
| Alina Zenelaj | `theedit.content.presentation`, `theedit.content.business`, `theedit.content.data`, `theedit.content.domain` |
| Meneta Zenelaj | `theedit.personalization.presentation`, `theedit.personalization.business`, `theedit.personalization.data`, `theedit.personalization.domain` |
| Shared | `theedit.shared.presentation`, `theedit.shared.business`, `theedit.shared.data`, `theedit.shared.domain`, `theedit.shared.configuration` |

The domain package organization is reflected in the PHP implementation under `04-Implementation/src/theedit/`. Implementation-specific additions are documented in the requirements mapping.

### 2.2 Class Responsibilities

#### Alina Zenelaj – Content Management & Discovery

| Architectural Responsibility | Classes and Interfaces |
|---|---|
| Presentation | ArticleManagementUI, ContentDiscoveryUI |
| Business Logic | ContentManagementFacade, ArticleManagementService, ContentValidationService, PublicationService, ContentDiscoveryService |
| Data Access | ArticleRepository, CategoryRepository, IPublishedContent |
| Domain Model | Editor, Article, Category |

#### Meneta Zenelaj – Personalization & Recommendations

| Architectural Responsibility | Classes and Interfaces |
|---|---|
| Presentation | PreferenceSettingsUI, RecommendationsUI, PersonalCollectionsUI |
| Business Logic | PreferenceManagementService, RecommendationEngine, CollectionManagementService |
| Strategy Participants | RecommendationStrategy, PreferenceBasedStrategy, InterestBasedStrategy |
| Data Access | PreferenceRepository, RecommendationRepository, CollectionRepository, SavedArticleRepository |
| Domain Model | Reader, Preference, Recommendation, Collection, SavedArticle |

The Personalization & Recommendations module also consumes the IPublishedContent interface provided by the Content Management & Discovery module.

#### Shared Components

Both team members contribute to:

- User domain class.
- Authentication and authorization components.
- User persistence.
- System configuration.
- Database coordination.
- Inter-module integration.
- Model consistency and system verification.

The shared implementation includes UserRepository, AuthenticationService, AuthorizationService, AuthenticationUI, Database, ComponentFactory and Application.

## 3. Project Overview

THE EDIT is a digital lifestyle platform designed for women, bringing together beauty, skincare, fashion, wellness and lifestyle content in one organized and user-friendly environment.

The platform combines curated content discovery with personalized recommendations based on individual reader preferences.

It provides editorial functionality for managing lifestyle articles and reader functionality for discovering, personalizing and organizing relevant content.

## 4. Problem Statement

Lifestyle content related to beauty, skincare, fashion and wellness is spread across different online platforms.

This makes it difficult for users to find information that matches their personal interests, preferences and needs.

Users may spend considerable time searching through large amounts of information without finding content that is relevant to them.

The main problem addressed by THE EDIT is information overload and the lack of personalized lifestyle content.

The platform also addresses the difficulty of organizing and revisiting previously discovered articles.

## 5. Proposed Solution

THE EDIT provides a centralized platform where readers can explore curated lifestyle articles, search for relevant information, filter content by category and receive recommendations based on their personal preferences.

The platform allows readers to create personal collections and save relevant articles for later access.

Editors are responsible for creating, validating, categorizing and publishing lifestyle content.

The recommendation functionality uses rule-based preference matching to evaluate and rank published articles according to their relevance to individual readers.

## 6. Project Aim

The aim of this project is to design and develop a modular, maintainable and personalized software system that simplifies access to relevant lifestyle content through content organization, personalized recommendations and personal collections.

## 7. Project Objectives

The main objectives of THE EDIT are:

- Centralize curated lifestyle content within one platform.
- Simplify content discovery through searching and category filtering.
- Provide personalized recommendations based on reader preferences.
- Allow readers to save and organize relevant articles.
- Support controlled editorial content management.
- Protect private reader information and editorial functionality.
- Apply object-oriented software design principles.
- Establish a consistent and maintainable software architecture.
- Apply appropriate software design patterns.
- Maintain traceability between requirements, design models and implementation.

## 8. Target Audience and Stakeholders

### 8.1 Target Audience

THE EDIT is designed primarily for women interested in:

- Beauty and skincare.
- Fashion.
- Wellness.
- Lifestyle content.
- Personalized recommendations.

### 8.2 Stakeholders

| Stakeholder | Interest and Responsibility |
|---|---|
| Readers | Discover relevant content, manage preferences and organize personal collections. |
| Editors | Create, validate, categorize and publish lifestyle articles. |
| Platform Administrators | Support platform operation and configuration. |
| Development Team | Design, implement, integrate and test the software system. |

Platform administration represents an operational stakeholder responsibility rather than an additional functional module.

## 9. Functional Modules

THE EDIT consists of two functional modules.

### 9.1 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

This module manages editorial content and provides access to published lifestyle articles.

Its main functionality includes:

- Article creation.
- Article modification.
- Article deletion.
- Content validation.
- Content categorization.
- Article publication and unpublication.
- Published article searching.
- Category-based filtering.
- Published article details.
- Published content provision to the personalization module.

### 9.2 Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

This module manages reader preferences, personalized recommendations and personal content organization.

Its main functionality includes:

- Reader preference management.
- Preference matching.
- Personalized recommendation generation.
- Relevance scoring and ranking.
- Personal collection creation and management.
- Saving published articles.
- Removing saved articles.
- Accessing personal collections.

### 9.3 Shared Functionality

Shared functionality supports both functional modules and includes:

- User registration.
- Authentication.
- Authorization.
- Common domain entities.
- User persistence.
- System configuration.
- Application integration.

Shared functionality does not constitute a third functional module.

## 10. Functional Requirements

| Requirement ID | Functional Requirement | Responsibility |
|---|---|---|
| FR01 | Article Management | Alina Zenelaj |
| FR02 | Content Categorization | Alina Zenelaj |
| FR03 | Content Validation | Alina Zenelaj |
| FR04 | Content Publication | Alina Zenelaj |
| FR05 | Content Discovery | Alina Zenelaj |
| FR06 | Content Provision | Alina Zenelaj |
| FR07 | Preference Management | Meneta Zenelaj |
| FR08 | Preference Matching | Meneta Zenelaj |
| FR09 | Recommendation Generation | Meneta Zenelaj |
| FR10 | Relevance Ranking | Meneta Zenelaj |
| FR11 | Personal Collections | Meneta Zenelaj |
| FR12 | Saved Articles | Meneta Zenelaj |
| FR13 | User Registration | Shared |
| FR14 | Authentication | Shared |
| FR15 | Authorization | Shared |

Detailed functional requirements are available in the [System Requirements](02-SAD/System-Requirements.md) document.

## 11. Non-Functional Requirements

| Requirement ID | Quality Attribute |
|---|---|
| NFR01 | Performance |
| NFR02 | Modifiability |
| NFR03 | Security |
| NFR04 | Maintainability |
| NFR05 | Usability |
| NFR06 | Reliability |
| NFR07 | Scalability |
| NFR08 | Testability |

The architecture and detailed design establish the foundation for addressing these quality requirements.

Evaluation evidence and remaining limitations are documented in the [Requirements Mapping](04-Implementation/docs/requirements-mapping.md) and [Testing Report](04-Implementation/docs/testing-report.md).

## 12. Software Architecture

THE EDIT follows a Three-Layer Architecture with Functional Modularization.

The selected architecture separates user interaction, business processing and persistent data management.

### 12.1 Architectural Layers

| Layer | Responsibility |
|---|---|
| Presentation Layer | User interaction, request handling and result presentation. |
| Business Logic Layer | Business rules, validation, workflow coordination and recommendation processing. |
| Data Access Layer | Repository operations, persistent data retrieval and storage. |

Both functional modules contain components belonging to these three architectural layers.

Dependencies follow the downward structure between architectural layers.

Presentation components must not directly access repositories or the database.

The Facade and Strategy patterns introduce internal collaborations within the Business Logic Layer. These internal collaborations preserve the separation of presentation, business and data access responsibilities. The implementation documentation describes the dependency rules and their verification.

### 12.2 Architecture Diagrams

- [Static Architecture Diagram](02-SAD/Static-Architecture.png)
- [Dynamic Architecture Diagram](02-SAD/Dynamic-Architecture.png)
- [Static Architecture Documentation](02-SAD/Static-Architecture.md)
- [Dynamic Architecture Documentation](02-SAD/Dynamic-Architecture.md)

The static architecture represents system components, architectural layers and dependencies.

The dynamic architecture illustrates collaboration between both functional modules during personalized recommendation generation.

## 13. Conceptual Model

The conceptual model defines the main business entities and relationships of THE EDIT.

The system contains nine conceptual entities.

| Entity | Responsibility | Ownership |
|---|---|---|
| User | Represents common user information. | Shared |
| Editor | Represents a user responsible for editorial content. | Content Management |
| Article | Represents curated lifestyle content. | Content Management |
| Category | Organizes articles and supports content classification. | Content Management |
| Reader | Represents a user who discovers and personalizes content. | Personalization |
| Preference | Represents individual reader interests and preferences. | Personalization |
| Recommendation | Represents a personalized article recommendation. | Personalization |
| Collection | Represents a reader's personal content collection. | Personalization |
| SavedArticle | Represents an article saved within a personal collection. | Personalization |

Editor and Reader inherit common information from User.

Article and Category are managed by the Content Management & Discovery module and referenced by the Personalization & Recommendations module.

The conceptual entities are preserved throughout the architectural and detailed design phases and are represented in the implemented domain classes and relational database schema.

### Conceptual Model Documentation

- [Conceptual Model Overview](01-Conceptual-Model/README.md)
- [Conceptual Model Diagram](01-Conceptual-Model/Conceptual-Model.png)
- [Editable Conceptual Model](01-Conceptual-Model/Conceptual-Model.drawio)

## 14. Design Patterns

Two object-oriented design patterns are incorporated into the detailed design of THE EDIT.

### 14.1 Facade Pattern

**Responsible Team Member:** Alina Zenelaj

**Pattern Type:** Structural Design Pattern

The Facade pattern simplifies editorial workflow coordination.

ContentManagementFacade provides a unified entry point for editorial operations and coordinates:

- ArticleManagementService.
- ContentValidationService.
- PublicationService.

This approach separates presentation responsibilities from internal editorial workflow coordination.

[Facade Design Pattern Documentation](03-DDD/Content-Management-Design-Pattern.md)

### 14.2 Strategy Pattern

**Responsible Team Member:** Meneta Zenelaj

**Pattern Type:** Behavioral Design Pattern

The Strategy pattern supports interchangeable recommendation scoring algorithms.

RecommendationEngine acts as the context and delegates relevance score calculation through RecommendationStrategy.

The detailed design includes two concrete strategies:

- PreferenceBasedStrategy.
- InterestBasedStrategy.

PreferenceBasedStrategy evaluates multiple reader preference criteria, while InterestBasedStrategy focuses on interests and article categories.

This approach supports changes to recommendation scoring rules without restructuring the main recommendation generation workflow.

[Strategy Design Pattern Documentation](03-DDD/Personalization-Design-Pattern.md)

Both patterns are implemented in PHP: [ContentManagementFacade](04-Implementation/src/theedit/content/business/ContentManagementFacade.php) coordinates editorial services, and [RecommendationEngine](04-Implementation/src/theedit/personalization/business/RecommendationEngine.php) delegates scoring to interchangeable implementations of RecommendationStrategy.

## 15. Inter-Module Collaboration

The Content Management & Discovery and Personalization & Recommendations modules collaborate through the IPublishedContent interface.

| Interface Element | Specification |
|---|---|
| Interface | IPublishedContent |
| Package | `theedit.content.data` |
| Provider | ArticleRepository |
| Consumers | RecommendationEngine, CollectionManagementService |
| Operation | `getPublishedArticles(): List<Article>` |
| Input Parameters | None |
| Return Value | List of published Article objects |

The interface returns only published articles and does not modify stored article information.

An empty list is returned when no published articles are available.

RecommendationEngine uses the interface to retrieve articles for personalized recommendation generation.

CollectionManagementService uses the interface to verify whether an article is eligible to be saved.

The personalization module must not directly modify editorial content through this interface.

The implementation uses soft deletion for articles. Unpublished or deleted articles are excluded from published content, displayed recommendations and displayed saved articles. Existing saved references are retained in storage, preserving relational integrity. The detailed behavior and deviations from the original design are documented in the [Requirements Mapping](04-Implementation/docs/requirements-mapping.md).

## 16. Recommendation Approach

THE EDIT uses a rule-based recommendation approach rather than a machine learning-based recommendation system.

The implemented recommendation criteria include:

- Reader interests.
- Article categories.
- Skin type preferences.
- Budget preferences.

The implemented scoring configuration for PreferenceBasedStrategy is:

| Criterion | Weight |
|---|---|
| Interest and category matching | 50% |
| Skin type matching | 30% |
| Budget matching | 20% |

Relevance scores are represented within a range of 0 to 100.

When a criterion is not applicable, the applicable criteria are normalized according to the documented scoring rules.

PreferenceBasedStrategy is the default strategy, while InterestBasedStrategy provides an alternative scoring approach.

The scoring configuration is implemented in [PreferenceBasedStrategy.php](04-Implementation/src/theedit/personalization/business/PreferenceBasedStrategy.php) and covered by unit tests. Strategy switching and stored recommendation freshness remain relevant final verification cases.

## 17. Project Scope

### 17.1 Included Functionality

The initial project scope includes:

- User registration and authentication.
- Role-based authorization.
- Editorial article management.
- Content validation and publication.
- Category-based content organization.
- Published content discovery.
- Reader preference management.
- Rule-based personalized recommendations.
- Personal collections and saved articles.
- Persistent data management.
- Integration between both functional modules.

### 17.2 Excluded Functionality

The initial project scope does not include:

- E-commerce and product purchasing.
- Online payment processing.
- Social networking functionality.
- Advanced machine learning-based recommendation systems.
- External commercial marketplace integration.

These features may be considered as future extensions but are not part of the initial academic project scope.

## 18. Project Documentation

The project documentation is organized according to the software design and development phases.

### 18.1 Conceptual Model

**Directory:** `01-Conceptual-Model`

This phase defines the business entities, attributes and relationships of the system.

[Open Conceptual Model Documentation](01-Conceptual-Model/README.md)

### 18.2 Software Architecture Design (SAD)

**Directory:** `02-SAD`

This phase defines the architectural style, system requirements, components, interfaces, module interactions and quality attribute scenarios.

| Document | Description |
|---|---|
| [SAD Overview](02-SAD/README.md) | Overview of the software architecture documentation. |
| [Product Overview](02-SAD/Product-Overview.md) | Product vision, objectives, stakeholders and target audience. |
| [System Requirements](02-SAD/System-Requirements.md) | Functional and non-functional requirements. |
| [Architectural Evaluation](02-SAD/Architectural-Evaluation.md) | Evaluation of architectural alternatives and selection rationale. |
| [Static Architecture](02-SAD/Static-Architecture.md) | System components, layers and architectural dependencies. |
| [Dynamic Architecture](02-SAD/Dynamic-Architecture.md) | Dynamic interaction between both functional modules. |
| [Content Management DeSCRIPTR](02-SAD/Content-Management-DeSCRIPTR.md) | Architectural specification of the content management module. |
| [Personalization DeSCRIPTR](02-SAD/Personalization-DeSCRIPTR.md) | Architectural specification of the personalization module. |
| [Utility Tree](02-SAD/Utility-Tree.md) | Quality attribute scenarios and evaluation targets. |
| [Model Mapping](02-SAD/Model-Mapping.md) | Traceability between conceptual and architectural models. |

### 18.3 Detailed Design Document (DDD)

**Directory:** `03-DDD`

This phase refines the architectural components into detailed packages, classes, interfaces, operations and object-oriented design patterns.

[Open Detailed Design Documentation](03-DDD/README.md)

#### Shared Detailed Design Documentation

| Document | Description |
|---|---|
| [Package Structure](03-DDD/Package-Structure.md) | System package organization, dependencies and responsibilities. |
| [Design Rationale](03-DDD/Design-Rationale.md) | Detailed design decisions, alternatives, constraints and trade-offs. |
| [Glossary](03-DDD/Glossary.md) | Business, architectural and technical terminology. |

#### Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

- [Detailed Class Diagram](03-DDD/Content-Management-Class-Diagram.png)
- [Editable Class Diagram](03-DDD/Content-Management-Class-Diagram.drawio)
- [Detailed Design and DeSCRIPTR](03-DDD/Content-Management-Detailed-Design.md)
- [Operation Specifications](03-DDD/Content-Management-Operation-Specifications.md)
- [Facade Design Pattern](03-DDD/Content-Management-Design-Pattern.md)
- [Model Mapping](03-DDD/Content-Management-Model-Mapping.md)

#### Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

- [Detailed Class Diagram](03-DDD/Personalization-Class-Diagram.png)
- [Editable Class Diagram](03-DDD/Personalization-Class-Diagram.drawio)
- [Detailed Design and DeSCRIPTR](03-DDD/Personalization-Detailed-Design.md)
- [Operation Specifications](03-DDD/Personalization-Operation-Specifications.md)
- [Strategy Design Pattern](03-DDD/Personalization-Design-Pattern.md)
- [Model Mapping](03-DDD/Personalization-Model-Mapping.md)

### 18.4 Software Implementation

**Directory:** `04-Implementation`

The implementation phase transforms the conceptual, architectural and detailed design models into an object-oriented web application using PHP 8.2+, MySQL/MariaDB, HTML, CSS and JavaScript, without a framework.

The implementation includes:

- Application package structure.
- Domain classes.
- Presentation components.
- Business services.
- Repository implementations.
- Database configuration.
- Authentication and authorization.
- Facade and Strategy implementations.
- Inter-module interface implementation.
- System integration.
- Functional and quality attribute testing.

| Document | Description |
|---|---|
| [Implementation Overview](04-Implementation/README.md) | Implementation structure, installation and team responsibilities. |
| [Implementation Documentation](04-Implementation/docs/implementation.md) | Technical realization of the design. |
| [Requirements Mapping](04-Implementation/docs/requirements-mapping.md) | Traceability from requirements and design to code and tests. |
| [Design Patterns](04-Implementation/docs/design-patterns.md) | Implemented Facade and Strategy patterns. |
| [Database Documentation](04-Implementation/docs/database.md) | Relational schema and persistence. |
| [Installation Guide](04-Implementation/docs/installation.md) | Local setup instructions. |
| [Testing Report](04-Implementation/docs/testing-report.md) | Reported test results, performance measurements and limitations. |
| [Presentation Guide](04-Implementation/docs/presentation-guide.md) | Application demonstration. |
| [Roadmap](04-Implementation/docs/roadmap.md) | Work organization and development roadmap. |
| [Image Sources](04-Implementation/docs/image-sources.md) | Visual asset sources and licensing information. |

### 18.5 Running the Application

For the documented XAMPP setup, copy the contents of `04-Implementation` into `C:\xampp\htdocs\the-edit`, start Apache and MySQL, then open `http://localhost/the-edit/` and follow the database setup instructions. See the [Installation Guide](04-Implementation/docs/installation.md) for prerequisites and configuration.

From the implementation directory, install the development dependencies with `composer install` and run `vendor/bin/phpunit` (or `vendor\bin\phpunit.bat` on Windows). Configure a separate test database before running integration, feature or performance tests. The performance script is `php tests/Performance/measure.php`. Windows/XAMPP compatibility remains to be verified on the final local environment.

## 19. Repository Structure

The repository is organized into the following design and implementation directories:

```text
TheEdit/
│
├── README.md
│
├── 01-Conceptual-Model/
│   ├── README.md
│   ├── Conceptual-Model.drawio
│   ├── Conceptual-Model.png
│   ├── Content-Management-Module.md
│   └── Personalization-Module.md
│
├── 02-SAD/
│   ├── README.md
│   ├── Product-Overview.md
│   ├── System-Requirements.md
│   ├── Architectural-Evaluation.md
│   ├── Static-Architecture.md
│   ├── Static-Architecture.drawio
│   ├── Static-Architecture.png
│   ├── Dynamic-Architecture.md
│   ├── Dynamic-Architecture.drawio
│   ├── Dynamic-Architecture.png
│   ├── Content-Management-DeSCRIPTR.md
│   ├── Personalization-DeSCRIPTR.md
│   ├── Utility-Tree.md
│   └── Model-Mapping.md
│
├── 03-DDD/
│   ├── README.md
│   ├── Package-Structure.md
│   ├── Design-Rationale.md
│   ├── Glossary.md
│   ├── Content-Management-Class-Diagram.drawio
│   ├── Content-Management-Class-Diagram.png
│   ├── Content-Management-Detailed-Design.md
│   ├── Content-Management-Operation-Specifications.md
│   ├── Content-Management-Design-Pattern.md
│   ├── Content-Management-Model-Mapping.md
│   ├── Personalization-Class-Diagram.drawio
│   ├── Personalization-Class-Diagram.png
│   ├── Personalization-Detailed-Design.md
│   ├── Personalization-Operation-Specifications.md
│   ├── Personalization-Design-Pattern.md
│   └── Personalization-Model-Mapping.md
│
└── 04-Implementation/
    ├── README.md
    ├── database/
    ├── docs/
    ├── public/
    ├── src/
    ├── storage/
    ├── tests/
    ├── views/
    ├── .env.example
    ├── .gitignore
    ├── .htaccess
    ├── composer.json
    ├── composer.lock
    └── phpunit.xml
```

The implementation directory contains application source code, configuration, database scripts, documentation, visual resources and automated tests. See the implementation overview for further details.

## 20. Quality Attribute Scenarios

The architecture and detailed design address four main quality attribute scenarios.

| Scenario | Quality Attribute | Responsible Team Member | Evaluation Target |
|---|---|---|---|
| QS01 | Performance | Meneta Zenelaj | Generate and display personalized recommendations within two seconds under agreed prototype conditions. |
| QS02 | Modifiability | Meneta Zenelaj | Modify recommendation scoring rules without changing the content management module or published content contract when existing article attributes are sufficient. |
| QS03 | Performance | Alina Zenelaj | Search and filter published articles within two seconds under defined prototype conditions. |
| QS04 | Maintainability | Alina Zenelaj | Introduce a validation rule using existing article information within four working hours without modifying presentation or recommendation components. |

The scenarios define evaluation targets. The testing report documents local measurements with 1,000 published articles and 20 requests per scenario, including maximum reported response times of approximately 69 ms for recommendations and 30 ms for search. These are application-side measurements, excluding network and browser rendering. The documented strategy-switching and validation-rule demonstrations provide partial evidence for QS02 and QS04; a rule-change regression run and timed validation-rule exercise are needed to verify the full acceptance criteria.

Detailed scenario specifications are available in the [Utility Tree](02-SAD/Utility-Tree.md).

## 21. Development Process

The development of THE EDIT follows a structured software design and implementation process.

| Phase | Main Deliverables | Status |
|---|---|---|
| Conceptual Model | Domain entities, attributes, relationships and module responsibilities. | Documented |
| Software Architecture Design | Architecture evaluation, requirements, static and dynamic models, DeSCRIPTR and quality scenarios. | Documented and refined |
| Detailed Design Document | Class diagrams, packages, operation specifications, design patterns, mappings, rationale and glossary. | Documented; final consistency review pending |
| Software Implementation | Object-oriented source code and application functionality. | Implemented |
| System Integration | Integration of both functional modules and shared components. | Implemented; integration tests documented |
| Testing and Evaluation | Functional verification, integration testing and quality attribute evaluation. | Test results documented; final environment and quality-scenario verification pending |

The project maintains traceability between the conceptual model, software architecture, detailed design and implementation through the documented model mappings and requirements mapping.

## 22. Team Collaboration and Version Control

Git and GitHub are used to manage project documentation, source code and development contributions.

Each team member is responsible for identifiable contributions to their assigned functional module.

The development process follows these principles:

- Individual contributions through personal GitHub accounts.
- Meaningful and descriptive commit messages.
- Continuous documentation and implementation updates.
- Coordination of shared components.
- Consistent inter-module interface contracts.
- Review of architectural and detailed design changes.
- Integration and testing of both functional modules.

Shared decisions must be coordinated between Alina Zenelaj and Meneta Zenelaj to maintain system consistency.

## 23. Current Project Status

The conceptual model, software architecture and detailed design documents have been prepared. The PHP web application is implemented in `04-Implementation`, including both functional modules, shared authentication and authorization, relational persistence and the Facade and Strategy patterns.

The [Testing Report](04-Implementation/docs/testing-report.md) records 136 tests and 256 assertions with successful results in its documented environment on 22 December 2026. These are reported results, not a new execution of the final repository revision.

### 23.1 Remaining Verification

- Re-run the automated tests on the final submitted version and record the environment and results.
- Verify local installation and the principal reader and editor workflows in Windows/XAMPP.
- Complete the end-to-end performance and rule-change verification for QS01–QS04, including the stated measurement limitations.
- Verify recommendation refresh after changing the configured scoring strategy.
- Review final consistency between the design documents, diagrams and implementation.

### 23.2 Final Academic Submission

The remaining stage is final verification, documentation alignment and preparation for the project demonstration. Implementation deviations and test evidence are documented in the implementation directory.

## 24. Conclusion

THE EDIT addresses information overload and the lack of personalized lifestyle content through a centralized, organized and reader-oriented software platform.

The selected Three-Layer Architecture provides a structured foundation for separating presentation, business logic and data access responsibilities.

The Content Management & Discovery module supports controlled editorial workflows, while the Personalization & Recommendations module provides preference-based recommendations and personal content organization.

The Facade and Strategy patterns support maintainability, separation of responsibilities and flexibility.

The conceptual model, software architecture and detailed design provide the foundation for the object-oriented PHP implementation.

The implementation and documented tests provide evidence of the functional requirements and design decisions. Final verification should address the remaining environment-specific and quality-attribute limitations before academic submission.
