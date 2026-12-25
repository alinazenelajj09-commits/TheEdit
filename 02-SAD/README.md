# Software Architecture Design (SAD) – THE EDIT

## 1. Introduction

This document provides an overview of the software architecture of THE EDIT, a curated lifestyle platform designed to address information overload and improve access to relevant and personalized content.

The Software Architecture Design establishes the system structure, functional modules, component responsibilities, interactions, and architectural decisions that guide the detailed design and implementation phases.

The architecture documentation incorporates refinements introduced during the detailed design phase to maintain consistency between architectural components, classes, interfaces, and design patterns.

## 2. Team Members and Modules

| Team Member | Responsible Module | Main Responsibilities |
|---|---|---|
| Alina Zenelaj | Content Management & Discovery | Article management, validation, publication, categorization, search, and filtering. |
| Meneta Zenelaj | Personalization & Recommendations | Reader preferences, personalized recommendations, relevance ranking, personal collections, and saved articles. |

Both team members contribute to the shared architectural structure, system integration, authentication, authorization, configuration, and consistency between the architectural models.

## 3. Selected Architectural Style

THE EDIT adopts a Three-Layer Architecture with Functional Modularization.

### 3.1 Architectural Layers

| Layer | Responsibility |
|---|---|
| Presentation Layer | Handles user interaction, input, and presentation of system information. |
| Business Logic Layer | Implements business rules, validation, recommendation logic, and coordination of module operations. |
| Data Access Layer | Encapsulates data retrieval, persistence, and database access. |

Both functional modules are represented across these layers while maintaining clearly defined responsibilities and controlled dependencies.

Communication between architectural layers follows a downward dependency structure.

Presentation components communicate with business logic components rather than accessing repositories or the database directly.

Business logic components access persistent information through data access components.

Collaboration between functional modules is established through defined interfaces.

Domain classes represent business information and do not constitute an additional architectural service layer.

### 3.2 Architectural Design Refinements

The detailed design introduces two design patterns within the Business Logic Layer.

| Design Pattern | Module | Main Component | Purpose |
|---|---|---|---|
| Facade | Content Management & Discovery | Content Management Facade | Provides a unified entry point for editorial operations and coordinates article management, validation, and publication services. |
| Strategy | Personalization & Recommendations | Recommendation Engine | Separates recommendation coordination from interchangeable relevance scoring algorithms. |

The Facade pattern simplifies interaction between the Article Management UI and internal editorial services.

The Strategy pattern allows recommendation scoring algorithms to be modified or replaced without changing the overall recommendation generation workflow.

These patterns represent internal business logic refinements and do not introduce additional functional modules or architectural layers.

Their internal collaborations are intended to preserve the downward dependency structure between architectural layers.

The implemented Facade and Strategy patterns coordinate behavior within the Business Logic Layer; they do not introduce an additional architectural layer. The dependency rules and documented implementation deviations are described in the [Requirements Mapping](../04-Implementation/docs/requirements-mapping.md).

### 3.3 Architectural Benefits

The selected architecture is intended to support:

- Separation of concerns.
- Clear functional responsibilities.
- Controlled inter-module dependencies.
- Maintainability and modifiability.
- Independent testing of business logic.
- Consistency between architectural design and object-oriented implementation.

## 4. Architecture Documentation

| Document | Description |
|---|---|
| [Product Overview](Product-Overview.md) | Product vision, objectives, stakeholders, target market, and system scope. |
| [System Requirements](System-Requirements.md) | Functional requirements, non-functional requirements, and system constraints. |
| [Architectural Evaluation](Architectural-Evaluation.md) | Evaluation of architectural alternatives, selection criteria, and architectural rationale. |
| [Static Architecture Model](Static-Architecture.md) | System components, architectural layers, dependencies, Facade refinement, and module interfaces. |
| [Dynamic Architecture Model](Dynamic-Architecture.md) | Runtime interaction between architectural components during personalized recommendation generation. |
| [Content Management DeSCRIPTR](Content-Management-DeSCRIPTR.md) | Architectural specification of the Content Management & Discovery module. |
| [Personalization DeSCRIPTR](Personalization-DeSCRIPTR.md) | Architectural specification of the Personalization & Recommendations module. |
| [Utility Tree](Utility-Tree.md) | Prioritized quality attributes and measurable architectural scenarios for both modules. |
| [Model Mapping](Model-Mapping.md) | Traceability between conceptual entities, requirements, architectural components, quality scenarios, and detailed design. |

### 4.1 Related Design Phases

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Detailed Design Document](../03-DDD/README.md)
- [System Package Structure](../03-DDD/Package-Structure.md)
- [Content Management Detailed Design](../03-DDD/Content-Management-Detailed-Design.md)
- [Personalization Detailed Design](../03-DDD/Personalization-Detailed-Design.md)
- [Content Management Facade Design Pattern](../03-DDD/Content-Management-Design-Pattern.md)
- [Personalization Strategy Design Pattern](../03-DDD/Personalization-Design-Pattern.md)
- [Software Implementation](../04-Implementation/README.md)
- [Requirements Mapping and Implementation Deviations](../04-Implementation/docs/requirements-mapping.md)
- [Testing Report](../04-Implementation/docs/testing-report.md)

## 5. Architecture Diagrams

### 5.1 Static Architecture

![Static Architecture Model](Static-Architecture.png)

[Editable Static Architecture Diagram](Static-Architecture.drawio)

The static architecture model represents the two functional modules, their architectural layers, shared components, and dependencies.

The Content Management Facade coordinates internal editorial services.

The Recommendation Engine and Collection Management Service consume the IPublishedContent interface provided by the Article Repository.

The Strategy implementations are represented as internal detailed design elements of the Recommendation Engine.

### 5.2 Dynamic Architecture

![Dynamic Architecture Model](Dynamic-Architecture.png)

[Editable Dynamic Architecture Diagram](Dynamic-Architecture.drawio)

The dynamic architecture model illustrates the interaction between architectural components during personalized recommendation generation.

The Recommendation Engine retrieves reader preferences and published articles, coordinates relevance scoring and ranking, stores generated recommendations, and returns the results to the Recommendations UI.

The internal scoring behavior is refined through the Strategy design pattern in the Detailed Design Document.

The diagram represents the main successful recommendation generation scenario.

Alternative behavior and additional module operations are described in the corresponding DeSCRIPTR and detailed design specifications.

## 6. Inter-Module Collaboration

The Content Management & Discovery module is responsible for managing, validating, publishing, categorizing, and retrieving lifestyle articles.

The Personalization & Recommendations module manages reader preferences, personalized recommendations, relevance ranking, personal collections, and saved articles.

The modules collaborate through the IPublishedContent interface.

### 6.1 Interface Specification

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

### 6.2 Interface Contract

**Preconditions:**

- The interface provider is accessible.
- Required persistence resources are available.

**Postconditions:**

- Only articles with Published status are returned.
- Stored article information remains unchanged.
- An empty list is returned when no published articles are available.

### 6.3 Consumer Responsibilities

| Consumer Component | Purpose |
|---|---|
| Recommendation Engine | Retrieves published articles for preference matching, relevance scoring, and recommendation generation. |
| Collection Management Service | Verifies whether an article is published and eligible to be saved in a personal collection. |

The Collection Management Service also verifies collection ownership and prevents duplicate saved article records.

Neither consumer directly accesses the database or modifies article information through IPublishedContent.

This interaction supports personalized content delivery while preserving the separation of responsibilities between the two functional modules.

The implementation uses soft deletion for articles. Unpublished and deleted articles are excluded from published content and are not displayed in recommendation or saved-article results. Existing saved references are retained in storage to preserve relational integrity. The implementation also filters previously stored recommendations against IPublishedContent before displaying them. The [Requirements Mapping](../04-Implementation/docs/requirements-mapping.md) documents the relevant design refinements.

## 7. Architectural Quality Objectives

The architectural design addresses the following quality objectives:

| Quality Attribute | Architectural Support |
|---|---|
| Performance | Defined content discovery and recommendation services supported by repository-based data retrieval. |
| Modifiability | Strategy pattern and separation of recommendation logic from content publication. |
| Security | Shared authentication, authorization, and reader-specific access checks. |
| Maintainability | Functional modularization, Facade coordination, and defined component responsibilities. |
| Usability | Dedicated presentation components for editorial and reader functionality. |
| Reliability | Repository-based persistence of system information. |
| Scalability | Modular responsibilities and support for additional content and categories. |
| Testability | Separation of business rules from presentation and persistence responsibilities. |

### 7.1 Quality Attribute Scenarios

| Scenario ID | Quality Attribute | Responsible Team Member | Focus |
|---|---|---|---|
| QS01 | Performance | Meneta Zenelaj | Personalized recommendation generation. |
| QS02 | Modifiability | Meneta Zenelaj | Modification of recommendation scoring rules. |
| QS03 | Performance | Alina Zenelaj | Published article search and filtering. |
| QS04 | Maintainability | Alina Zenelaj | Modification of article validation rules. |

The Utility Tree defines prioritized scenarios and measurable objectives for evaluating selected quality attributes.

These objectives represent design targets rather than measured implementation results.

The [Testing Report](../04-Implementation/docs/testing-report.md) records local application-side performance measurements using 1,000 published articles and 20 requests per scenario. The reported maximum response times are approximately 69 ms for recommendations and 30 ms for search. These measurements exclude network and browser rendering time. The complete evaluation of QS01 and QS03 requires end-to-end timing, while QS02 requires a documented rule-change regression test and QS04 requires a timed validation-rule exercise.

## 8. Development Status

The Software Architecture Design documents have been prepared and refined to incorporate decisions introduced during the detailed design phase.

| Development Phase | Status |
|---|---|
| Conceptual Model | Documented |
| Software Architecture Design | Documented and refined |
| Detailed Design Document | Documented; final consistency review pending |
| Object-Oriented Implementation | Implemented in PHP |
| System Integration | Implemented; integration tests documented |
| Functional and Quality Attribute Testing | Results documented; final environment and quality-scenario verification pending |

### 8.1 Architecture and Detailed Design Consistency

The architecture documentation incorporates the following refinements:

- Content Management Facade within the Business Logic Layer.
- Strategy pattern within the Recommendation Engine.
- Both consumers of the IPublishedContent interface.
- Updated module responsibilities and operation contracts.
- Mapping of both functional modules across the architectural layers.
- Traceability between functional requirements and architectural components.
- Mapping of quality attribute scenarios for both team members.
- Connections between architectural components and detailed design packages.

### 8.2 Implementation Decisions and Remaining Verification

The system is implemented using PHP 8.2+, MySQL/MariaDB, HTML, CSS and JavaScript without a framework. The two functional modules and shared components are organized under `src/theedit/`, following the documented architecture. Shared services support authentication, authorization, persistence and application configuration. The published content interface is implemented by ArticleRepository and consumed by RecommendationEngine and CollectionManagementService.

The implementation documentation records additional technical classes and attributes, soft deletion, publication transactions and the strategy configuration. See the [Implementation Documentation](../04-Implementation/docs/implementation.md), [Database Documentation](../04-Implementation/docs/database.md) and [Requirements Mapping](../04-Implementation/docs/requirements-mapping.md).

Before final academic submission, the team should:

- Review consistency between architectural diagrams, detailed class diagrams and the implementation.
- Confirm architectural dependencies and inter-module contracts against the final source code.
- Repeat automated tests and verify the local Windows/XAMPP installation.
- Complete the outstanding quality-scenario acceptance checks and recommendation refresh verification.

The architectural documentation establishes the foundation for the implemented object-oriented application. Remaining verification activities do not change the selected architectural style or functional module responsibilities.

## 9. Conclusion

The Software Architecture Design establishes a structured foundation for the development of THE EDIT.

The selected Three-Layer Architecture with Functional Modularization separates functional responsibilities, defines component interactions, and supports the quality objectives of the system.

The Content Management Facade coordinates editorial operations, while the Strategy design pattern supports interchangeable recommendation scoring algorithms.

The IPublishedContent interface enables controlled collaboration between the Content Management & Discovery and Personalization & Recommendations modules.

The architectural models, module specifications, quality scenarios, and model mappings establish traceability between the conceptual model, detailed design, and implemented application.

The final consistency review and remaining verification activities support preparation for academic submission.
