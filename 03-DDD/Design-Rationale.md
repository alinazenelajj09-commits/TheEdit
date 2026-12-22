
# Design Rationale – THE EDIT

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Team Members:** Alina Zenelaj and Meneta Zenelaj  
**Design Phase:** Detailed Design Document (DDD)  
**Academic Year:** 2026/2027  

---

## 1. Introduction

This document presents the rationale behind the main design decisions of THE EDIT.

It explains the problems addressed by the selected solutions, the alternatives considered, the relevant constraints and the reasons for selecting particular design approaches.

The purpose is to establish a clear connection between system requirements, architectural decisions, detailed design and planned implementation.

## 2. Design Objectives

The detailed design of THE EDIT is guided by the following objectives:

- Maintain a clear separation of responsibilities.
- Preserve consistency between the conceptual model, SAD and DDD.
- Support independent development of both functional modules.
- Reduce unnecessary dependencies between components.
- Support maintainability and future modifications.
- Protect user information and editorial functionality.
- Enable independent testing of business logic.
- Establish a feasible foundation for object-oriented implementation.

## 3. Design Constraints

The following constraints influence the design of THE EDIT:

| Constraint | Design Implication |
|---|---|
| Two team members | The system is divided into two functional modules with clearly assigned responsibilities. |
| Object-oriented implementation | Business entities and application functionality are represented through classes and interfaces. |
| Layered architecture | Presentation, business logic and data access responsibilities remain separated. |
| Design pattern requirement | Facade and Strategy are incorporated into the detailed design. |
| Academic project scope | Functionality must remain feasible within the available development period. |
| Model consistency | Implementation must correspond to the approved conceptual and architectural models. |
| Individual contributions | Each team member is responsible for identifiable design and implementation activities. |

The final implementation technologies must be selected according to the academic project requirements.

## 4. Design Decision Overview

| Decision ID | Design Decision | Selected Solution |
|---|---|---|
| DD01 | Architectural organization | Three-Layer Architecture |
| DD02 | Functional decomposition | Two independent functional modules |
| DD03 | Editorial service coordination | Facade Pattern |
| DD04 | Recommendation flexibility | Strategy Pattern |
| DD05 | Inter-module communication | IPublishedContent interface |
| DD06 | Persistence organization | Repository-based data access |
| DD07 | Domain model organization | Shared and module-owned domain entities |
| DD08 | Recommendation generation | Rule-based preference matching |
| DD09 | Security organization | Shared authentication and authorization |
| DD10 | Article lifecycle | Controlled validation and publication |
| DD11 | Personal content organization | Collections and saved article associations |
| DD12 | Error handling and consistency | Validation and controlled operation failures |

## 5. DD01 – Three-Layer Architecture

### Problem

The system contains user interfaces, business rules and persistent information that require different responsibilities.

Combining these responsibilities would increase coupling and make the system more difficult to maintain.

### Alternatives

- Three-Layer Architecture.
- Pipe-and-Filter Architecture.
- Shared-Data Architecture.
- Event-Driven Architecture.

### Selected Solution

Three-Layer Architecture with Functional Modularization.

The system is organized into:

- Presentation Layer.
- Business Logic Layer.
- Data Access Layer.

### Rationale

The selected architecture provides a clear separation between user interaction, business behavior and persistence.

It is suitable for the functional requirements and the expected complexity of THE EDIT.

The architectural evaluation performed during SAD provides the basis for this selection.

### Trade-offs

Layered organization introduces additional communication between components.

However, the expected maintainability and testability benefits justify this separation within the project scope.

## 6. DD02 – Functional Modularization

### Problem

THE EDIT contains editorial functionality and personalized reader functionality that require different business responsibilities.

### Alternatives

- A single application module.
- Modules organized only by technical layers.
- Modules organized according to functional responsibilities.

### Selected Solution

Two functional modules:

| Module | Responsible Team Member |
|---|---|
| Content Management & Discovery | Alina Zenelaj |
| Personalization & Recommendations | Meneta Zenelaj |

### Rationale

Functional modularization allows each team member to develop a meaningful business subsystem.

Both modules contain presentation, business logic and data access components.

The modules collaborate through defined interfaces rather than sharing all internal responsibilities.

### Trade-offs

Independent modules require coordination of interfaces and shared domain entities.

This coordination is necessary to preserve system integration and consistent behavior.

## 7. DD03 – Facade Pattern

### Problem

Editorial operations require collaboration between article management, content validation and publication services.

Direct coordination by the presentation layer would expose internal business workflows.

### Alternatives

- Direct communication with individual services.
- A single service containing all editorial responsibilities.
- Facade Pattern.

### Selected Solution

ContentManagementFacade.

The facade coordinates:

- ArticleManagementService.
- ContentValidationService.
- PublicationService.

### Rationale

Facade provides a unified entry point for editorial operations while preserving the specialized responsibilities of individual services.

The presentation layer does not need to manage the internal execution order of validation, management and publication operations.

### Trade-offs

The facade introduces an additional coordination class.

Its responsibilities must remain limited to orchestration to prevent it from becoming an excessively complex business component.

### Responsible Team Member

Alina Zenelaj.

## 8. DD04 – Strategy Pattern

### Problem

Recommendation scoring rules may change as the platform introduces different personalization approaches.

Embedding all scoring logic directly within RecommendationEngine would make modifications more difficult.

### Alternatives

- A fixed recommendation algorithm.
- Conditional scoring logic within RecommendationEngine.
- Strategy Pattern.

### Selected Solution

RecommendationStrategy with two concrete implementations:

- PreferenceBasedStrategy.
- InterestBasedStrategy.

RecommendationEngine acts as the context of the Strategy pattern.

### Rationale

Strategy separates recommendation scoring algorithms from the main recommendation generation workflow.

Different scoring approaches can be selected without restructuring RecommendationEngine or modifying the content management module.

### Trade-offs

The pattern introduces additional classes and requires a consistent scoring contract.

The selection and configuration of strategies must be controlled to ensure predictable recommendation behavior.

### Responsible Team Member

Meneta Zenelaj.

## 9. DD05 – Inter-Module Communication

### Problem

The personalization module requires access to published articles managed by the content management module.

Direct access to editorial services or the database would expose unnecessary implementation details.

### Alternatives

- Direct database access.
- Direct dependency on the complete ArticleRepository implementation.
- Communication through a dedicated interface.

### Selected Solution

IPublishedContent.

| Element | Responsibility |
|---|---|
| ArticleRepository | Implements the published content interface. |
| RecommendationEngine | Retrieves published articles for recommendation generation. |
| CollectionManagementService | Verifies article eligibility for personal collections. |

### Rationale

The interface exposes only the operation required for published content retrieval.

It reduces coupling between the functional modules and prevents the personalization module from modifying editorial content through this contract.

The interface also supports the downward communication direction from business logic to data access.

### Trade-offs

Both modules must maintain a consistent interface contract.

Returning the complete collection of published articles may become inefficient for larger datasets. Additional query operations can be considered if required by future performance measurements.

## 10. DD06 – Repository-Based Data Access

### Problem

Business services require access to persistent information without depending directly on database-specific operations.

### Alternatives

- Database operations inside presentation components.
- Database operations directly inside business services.
- Dedicated repository classes.

### Selected Solution

Repository-based data access.

The main repositories include:

| Module | Repositories |
|---|---|
| Content Management & Discovery | ArticleRepository, CategoryRepository |
| Personalization & Recommendations | PreferenceRepository, RecommendationRepository, CollectionRepository, SavedArticleRepository |
| Shared Components | UserRepository |

### Rationale

Repositories encapsulate persistence responsibilities and provide clearly defined data access operations.

This organization reduces the exposure of database implementation details to business services.

### Trade-offs

Repository classes introduce additional application components and require explicit persistence contracts.

Transaction management and data integrity must be addressed during implementation.

## 11. DD07 – Domain Model Organization

### Problem

Both functional modules require access to certain common business entities.

Duplicating these entities could introduce inconsistent attributes and relationships.

### Alternatives

- Duplicate domain classes in both modules.
- Place all domain entities inside one functional module.
- Maintain a consistent domain model with shared and module-owned entities.

### Selected Solution

A consistent domain model preserving the conceptual entities and their ownership.

| Domain Class | Responsibility Ownership |
|---|---|
| User | Shared |
| Editor | Content Management & Discovery |
| Article | Content Management & Discovery |
| Category | Content Management & Discovery |
| Reader | Personalization & Recommendations |
| Preference | Personalization & Recommendations |
| Recommendation | Personalization & Recommendations |
| Collection | Personalization & Recommendations |
| SavedArticle | Personalization & Recommendations |

### Rationale

Each business entity has one consistent definition.

Shared access to domain entities supports collaboration without requiring duplicated implementations.

The domain classes represent business information and relationships rather than an additional application service layer.

### Trade-offs

Shared domain types require coordination between both team members.

Their final package locations must be established in the updated Package Structure document before implementation.

## 12. DD08 – Rule-Based Recommendations

### Problem

Readers require relevant lifestyle content based on their individual preferences.

### Alternatives

- Random article selection.
- Rule-based recommendation scoring.
- Machine learning-based recommendations.

### Selected Solution

Rule-based preference matching and relevance scoring.

The recommendation process considers:

- Reader interests.
- Article categories.
- Skin type preferences.
- Budget preferences.

### Rationale

Rule-based recommendations are suitable for the available article attributes and the academic project scope.

They provide transparent scoring behavior that can be explained, modified and tested.

Machine learning would require additional data, training procedures and evaluation resources that are outside the initial project scope.

### Trade-offs

Rule-based recommendations depend on the quality of article information and explicitly defined matching criteria.

They may provide less adaptive personalization than advanced recommendation systems.

The proposed scoring weights must be evaluated during testing.

## 13. DD09 – Authentication and Authorization

### Problem

The system must protect editorial operations and private reader information.

### Alternatives

- No access restrictions.
- Independent authentication mechanisms in each module.
- Shared authentication and authorization components.

### Selected Solution

Shared authentication and authorization.

### Rationale

A shared mechanism provides consistent identity management across the application.

Editors must be authorized before performing editorial operations.

Readers must only access their own private preferences, recommendations and collections.

User identifiers supplied by presentation components must not be treated as sufficient proof of authorization.

### Trade-offs

Both modules depend on the shared security mechanism.

Authorization checks must be enforced consistently at the appropriate application boundaries.

Password storage, session management and other security mechanisms must be specified according to the selected implementation technology.

## 14. DD10 – Controlled Article Lifecycle

### Problem

Incomplete or invalid articles must not become publicly available.

### Alternatives

- Immediate publication after article creation.
- Manual publication without validation.
- Controlled publication with validation.

### Selected Solution

Controlled article creation, validation, publication and unpublication.

New articles are initially stored as drafts.

Only articles that satisfy the required validation rules may become published.

### Rationale

The selected approach separates editorial preparation from public content availability.

ContentManagementFacade coordinates validation and publication services.

ContentDiscoveryService and IPublishedContent provide access only to published articles.

### Trade-offs

Validation and publication introduce additional processing steps.

However, these steps reduce the risk of exposing incomplete or invalid content.

The implementation must ensure that the validated article version is the version that becomes published.

## 15. DD11 – Personal Collections

### Problem

Readers need to organize and revisit previously discovered lifestyle articles.

### Alternatives

- No saved content functionality.
- A single list of saved articles.
- Multiple personal collections.

### Selected Solution

Collection and SavedArticle domain entities.

### Rationale

Collections allow readers to organize saved content according to their individual interests.

SavedArticle represents the relationship between an existing article and a personal collection without duplicating the article content.

CollectionManagementService verifies ownership and article eligibility before saving content.

### Trade-offs

The selected solution requires additional persistence relationships and ownership checks.

Duplicate saved article associations must be prevented.

The treatment of previously saved articles that are subsequently unpublished or deleted must be defined consistently before implementation.

## 16. DD12 – Error Handling and Data Consistency

### Problem

Invalid inputs, unauthorized requests and persistence failures may interrupt application workflows.

### Alternatives

- Ignore unsuccessful operations.
- Handle errors only in presentation components.
- Define controlled failure behavior within application operations.

### Selected Solution

Explicit preconditions, postconditions, validation rules and exceptional situations.

### Rationale

Operation specifications define the expected behavior of business methods before implementation.

Failed operations must not leave incomplete or inconsistent stored information.

The presentation layer must receive appropriate error information without exposing unnecessary internal details.

### Trade-offs

Controlled error handling increases implementation and testing effort.

Nevertheless, it is necessary to support reliable application behavior and predictable user interaction.

## 17. Quality Attribute Traceability

| Design Decision | Supported Quality Attributes |
|---|---|
| DD01 – Layered Architecture | Maintainability, Modifiability, Testability |
| DD02 – Functional Modularization | Maintainability, Modifiability |
| DD03 – Facade Pattern | Maintainability, Modifiability, Testability |
| DD04 – Strategy Pattern | Modifiability, Extensibility, Testability |
| DD05 – Inter-Module Interface | Maintainability, Modularity |
| DD06 – Repository-Based Access | Maintainability, Reliability, Testability |
| DD07 – Domain Organization | Maintainability, Consistency |
| DD08 – Rule-Based Recommendations | Testability, Modifiability |
| DD09 – Shared Security | Security, Reliability |
| DD10 – Article Lifecycle | Reliability, Security |
| DD11 – Personal Collections | Usability, Reliability |
| DD12 – Controlled Error Handling | Reliability, Testability |

The identified quality attributes represent expected contributions of the design decisions.

Their actual achievement must be evaluated during implementation and testing.

## 18. Outstanding Design Decisions

The following aspects require final coordination before implementation:

| Topic | Required Action |
|---|---|
| Domain package organization | Define the final package locations of all domain classes. |
| Architectural refinement | Update SAD to include ContentManagementFacade and its collaborations. |
| Inter-module dependencies | Include CollectionManagementService as a consumer of IPublishedContent. |
| Interface consistency | Ensure that both modules use the same published content contract. |
| Article deletion policy | Define how existing recommendations and saved article associations are affected. |
| Recommendation configuration | Confirm scoring criteria, weights and strategy selection. |
| Implementation technologies | Select the programming language, framework and database according to project requirements. |
| Security implementation | Define authentication, authorization and session management mechanisms. |
| Performance evaluation | Establish consistent datasets, workloads and testing conditions. |

These items must be reviewed jointly by both team members.

## 19. Related Documentation

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Software Architecture Design](../02-SAD/README.md)
- [Architectural Evaluation](../02-SAD/Architectural-Evaluation.md)
- [System Requirements](../02-SAD/System-Requirements.md)
- [Utility Tree](../02-SAD/Utility-Tree.md)
- [Package Structure](Package-Structure.md)
- [Content Management Detailed Design](Content-Management-Detailed-Design.md)
- [Personalization Detailed Design](Personalization-Detailed-Design.md)
- [Content Management Design Pattern](Content-Management-Design-Pattern.md)
- [Personalization Design Pattern](Personalization-Design-Pattern.md)
- [Content Management Model Mapping](Content-Management-Model-Mapping.md)
- [Personalization Model Mapping](Personalization-Model-Mapping.md)

## 20. Conclusion

The design decisions of THE EDIT establish a consistent foundation for the development of a modular lifestyle platform.

Three-Layer Architecture provides the overall structural organization, while functional modularization separates the responsibilities of both team members.

Facade simplifies editorial service coordination, and Strategy supports flexible recommendation scoring.

Defined interfaces, repository-based data access and controlled business operations contribute to maintainability, security and reliability.

The documented rationale provides a reference for implementation, testing and future modifications.

The final design decisions and remaining architectural refinements must be reviewed by both team members before implementation begins.
