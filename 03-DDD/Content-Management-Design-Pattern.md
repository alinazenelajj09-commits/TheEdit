
# Design Pattern – Content Management & Discovery

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Responsible Team Member:** Alina Zenelaj  
**Design Phase:** Detailed Design Document (DDD)  
**Selected Pattern:** Facade  
**Pattern Category:** Structural Design Pattern  
**Architectural Layer:** Business Logic Layer  

---

## 1. Introduction

The Content Management & Discovery module contains several business services responsible for article management, content validation and publication.

These services must collaborate to complete editorial operations while maintaining a clear separation of responsibilities.

The Facade design pattern is selected to simplify communication between the presentation layer and the internal content management services.

This document describes the application of the pattern, its participants, operational behavior, design rationale and expected benefits.

## 2. Design Problem

Editorial operations require coordination between multiple business services.

For example, publishing an article requires retrieving the article, validating its information, checking its publication status and persisting the updated article.

Without a unified interface, ArticleManagementUI would need to communicate directly with several business services and manage the execution order of their operations.

This approach could introduce the following problems:

- Increased coupling between presentation and business logic.
- Exposure of internal service responsibilities.
- Repeated coordination logic within presentation components.
- Greater difficulty when modifying editorial workflows.
- Increased risk of incomplete validation before publication.
- More complex maintenance and testing.

A design solution is therefore required to simplify access to the editorial subsystem without combining all business responsibilities into a single service.

## 3. Selected Design Pattern

### 3.1 Facade Pattern

Facade is a structural design pattern that provides a simplified interface to a subsystem consisting of multiple collaborating components.

Instead of requiring the client to interact directly with each subsystem component, the facade coordinates the required operations on its behalf.

The individual subsystem components retain their specialized responsibilities.

### 3.2 Application in THE EDIT

Within THE EDIT, ContentManagementFacade provides a unified entry point for editorial operations.

ArticleManagementUI communicates with ContentManagementFacade, which coordinates the following services:

- ArticleManagementService
- ContentValidationService
- PublicationService

Each service remains responsible for its own business functionality.

ContentManagementFacade manages the coordination between these services rather than replacing their responsibilities.

## 4. Pattern Participants

| Pattern Role | Class | Responsibility |
|---|---|---|
| Client | ArticleManagementUI | Requests editorial operations through the facade. |
| Facade | ContentManagementFacade | Provides a unified interface and coordinates business services. |
| Subsystem Component | ArticleManagementService | Manages article creation, modification, deletion and retrieval. |
| Subsystem Component | ContentValidationService | Validates mandatory article information and category validity. |
| Subsystem Component | PublicationService | Controls article publication and unpublication. |

ArticleRepository and CategoryRepository support the subsystem through persistence and data retrieval operations.

They are not accessed directly by ArticleManagementUI or ContentManagementFacade.

ContentDiscoveryService remains separate because reader-oriented content discovery does not require the same editorial coordination workflow.

## 5. UML Representation

The Facade pattern is represented within the detailed class diagram of the Content Management & Discovery module.

![Content Management Class Diagram](Content-Management-Class-Diagram.png)

[Open editable UML class diagram](Content-Management-Class-Diagram.drawio)

### 5.1 UML Relationships

| Source | Target | Relationship |
|---|---|---|
| ArticleManagementUI | ContentManagementFacade | Dependency |
| ContentManagementFacade | ArticleManagementService | Directed Association |
| ContentManagementFacade | ContentValidationService | Directed Association |
| ContentManagementFacade | PublicationService | Directed Association |

The dependency between ArticleManagementUI and ContentManagementFacade represents the use of the facade by the presentation component.

The directed associations represent the references maintained by the facade to its collaborating business services.

## 6. Facade Class Specification

### 6.1 Attributes

| Attribute | Type | Visibility |
|---|---|---|
| articleManagementService | ArticleManagementService | Private |
| contentValidationService | ContentValidationService | Private |
| publicationService | PublicationService | Private |

### 6.2 Public Operations

| Operation | Return Type | Responsibility |
|---|---|---|
| createArticle(article: Article) | Article | Coordinates article validation and creation. |
| updateArticle(article: Article) | Article | Coordinates article retrieval, validation and modification. |
| deleteArticle(articleId: Integer) | void | Coordinates authorized article deletion. |
| publishArticle(articleId: Integer) | void | Coordinates article validation and publication. |
| unpublishArticle(articleId: Integer) | void | Coordinates removal from public availability. |
| getAllArticles() | List&lt;Article&gt; | Retrieves articles for authorized editorial management. |

The facade exposes the operations required by editorial clients while hiding the internal coordination between subsystem services.

## 7. Operational Behavior

### 7.1 Article Creation

When an editor creates a new article, ContentManagementFacade coordinates the following workflow:

1. Verify editorial authentication and authorization.
2. Receive the article information.
3. Delegate content validation to ContentValidationService.
4. Reject the request if validation fails.
5. Associate the article with the authenticated editor.
6. Set the initial article status to Draft.
7. Delegate article creation to ArticleManagementService.
8. Return the newly created article.

ArticleManagementService communicates with ArticleRepository to persist the article.

The presentation layer does not perform persistence or coordinate individual validation rules.

### 7.2 Article Modification

When an existing article is modified, the facade performs the following coordination:

1. Verify editorial authentication and authorization.
2. Retrieve the existing article through ArticleManagementService.
3. Verify the editor's permission to modify the article.
4. Delegate validation of the updated information.
5. Preserve protected article information and publication status.
6. Delegate the update to ArticleManagementService.
7. Return the updated article.

If validation fails, the existing stored article remains unchanged.

Ordinary article modification must not bypass publication rules.

### 7.3 Article Publication

Article publication represents the main example of the Facade pattern within the module.

The workflow consists of the following steps:

1. ArticleManagementUI requests publication through ContentManagementFacade.
2. The facade verifies editorial authorization.
3. ArticleManagementService retrieves the requested article.
4. ContentValidationService validates the article information.
5. The facade rejects publication if validation fails.
6. PublicationService verifies the publication state.
7. PublicationService updates the article status and publication date.
8. ArticleRepository persists the changes.
9. The facade completes the operation.

After successful publication, the article becomes available through ContentDiscoveryService and IPublishedContent.

### 7.4 Article Unpublication

When an authorized editor requests unpublication, the facade delegates the operation to PublicationService.

PublicationService verifies that the article is currently published and updates its status through ArticleRepository.

The article must no longer appear in public discovery results or in the published content returned to the personalization module.

## 8. Illustrative Pseudocode

The following pseudocode illustrates the intended coordination logic of the Facade pattern.

It is independent of a specific programming language or implementation framework.

### 8.1 Article Creation

    FUNCTION createArticle(article)

        VERIFY editor authorization

        IF article IS NULL
            RAISE validation error
        END IF

        IF contentValidationService.validateArticle(article) IS FALSE
            RAISE validation error
        END IF

        ASSIGN authenticated editor to article
        SET article status TO Draft

        RETURN articleManagementService.createArticle(article)

    END FUNCTION

### 8.2 Article Publication

    FUNCTION publishArticle(articleId)

        VERIFY editor authorization

        article = articleManagementService.getArticle(articleId)

        IF article DOES NOT EXIST
            RAISE article not found error
        END IF

        VERIFY permission to publish article

        IF contentValidationService.validateArticle(article) IS FALSE
            RAISE validation error
        END IF

        publicationService.publishArticle(articleId)

    END FUNCTION

PublicationService is responsible for checking the current publication state and persisting the publication changes.

The implementation must ensure that the validated article version is the same version that becomes published.

These examples describe proposed behavior and do not represent completed implementation code.

## 9. Design Alternatives

Several approaches were considered for coordinating editorial operations.

| Alternative | Advantages | Limitations |
|---|---|---|
| Direct service access | Simple initial structure with fewer classes. | Increases presentation dependencies and exposes coordination logic. |
| Single content management service | Provides one entry point for editorial operations. | Combines management, validation and publication responsibilities into one class. |
| Facade Pattern | Provides a unified interface while preserving specialized services. | Introduces an additional coordination class that must be maintained. |

The Facade pattern was selected because it provides a suitable balance between simplicity, modularity and separation of responsibilities.

The selected solution allows individual business services to evolve without requiring unnecessary changes to ArticleManagementUI.

## 10. Relationship with SOLID Principles

### 10.1 Single Responsibility Principle

ArticleManagementService, ContentValidationService and PublicationService maintain separate responsibilities.

ContentManagementFacade is responsible for coordinating their operations.

This separation reduces the need to place unrelated business rules within a single class.

### 10.2 Open/Closed Principle

Additional validation rules can be introduced within ContentValidationService without necessarily modifying the presentation layer.

Changes to internal publication behavior can also be implemented within PublicationService while preserving the existing facade interface.

### 10.3 Dependency Inversion Considerations

The presentation layer depends on the public operations exposed by ContentManagementFacade rather than directly coordinating multiple subsystem services.

However, the Facade pattern alone does not guarantee full compliance with the Dependency Inversion Principle.

Additional abstractions may be introduced during implementation if required by the selected technology and testing approach.

## 11. Architectural Consistency

The Facade pattern is implemented within the Business Logic Layer of the selected Three-Layer Architecture.

The communication structure follows this general direction:

    Presentation Layer
            |
            v
    ContentManagementFacade
            |
            v
    Internal Business Services
            |
            v
    Data Access Layer
            |
            v
    Database

ContentManagementFacade and its collaborating services belong to the same architectural layer.

The facade does not introduce an additional architectural layer.

The following architectural rules remain applicable:

- ArticleManagementUI communicates with the business logic layer.
- The facade coordinates internal business services.
- Business services communicate with the appropriate repositories.
- Presentation components do not access repositories directly.
- The facade does not communicate directly with the database.
- Inter-module content provision remains available through IPublishedContent.

The SAD documentation and package mappings must reflect the introduction of ContentManagementFacade as a detailed design refinement.

## 12. Quality Attribute Contribution

| Quality Attribute | Expected Contribution |
|---|---|
| Maintainability | Editorial coordination is centralized within the facade. |
| Modifiability | Internal service behavior can change while preserving the public interface. |
| Testability | Individual business services and facade workflows can be tested separately. |
| Reliability | Validation and publication operations follow a defined execution order. |
| Security | Editorial workflows provide a consistent entry point for authorization checks. |
| Modularity | Presentation components remain separated from internal subsystem responsibilities. |

These contributions represent expected design benefits rather than measured implementation results.

Security and reliability depend on the correct enforcement of authorization, validation and persistence rules during implementation.

## 13. Relationship with the Strategy Pattern

THE EDIT applies two complementary design patterns across its functional modules.

| Module | Design Pattern | Purpose |
|---|---|---|
| Content Management & Discovery | Facade | Simplifies and coordinates editorial operations. |
| Personalization & Recommendations | Strategy | Supports interchangeable recommendation scoring algorithms. |

Facade addresses the structural complexity of coordinating multiple editorial services.

Strategy addresses the behavioral flexibility required for personalized recommendation generation.

Both patterns operate within the Business Logic Layer of their respective modules.

The modules collaborate through IPublishedContent, which provides access to published articles.

Neither pattern replaces the architectural responsibilities of the other module.

## 14. Implementation Requirements

The implementation of the Facade pattern must satisfy the following requirements:

- ContentManagementFacade must expose the operations defined in the detailed class diagram.
- ArticleManagementUI must delegate editorial operations to the facade.
- Specialized services must retain their individual responsibilities.
- Editorial authorization must be enforced using the authenticated user identity.
- Article creation and modification must include the applicable validation rules.
- Publication must not occur before successful content validation.
- Publication status must not be changed directly through ordinary article updates.
- Failed operations must preserve previously stored data.
- Reader-facing queries must return only published articles.
- Internal services must not be exposed as alternative public entry points that bypass editorial rules.

The implementation must remain consistent with the detailed design and the selected architectural style.

## 15. Proposed Pattern Verification

| Verification ID | Verification Scenario | Expected Result |
|---|---|---|
| FP-01 | Inspect ArticleManagementUI dependencies. | Editorial operations are delegated to ContentManagementFacade. |
| FP-02 | Create an article with valid information. | The facade coordinates validation and creation. |
| FP-03 | Create an article with invalid information. | The operation is rejected before persistence. |
| FP-04 | Publish a valid draft article. | Validation and publication services execute in the correct order. |
| FP-05 | Attempt to publish an invalid article. | Publication is rejected. |
| FP-06 | Modify an internal validation rule. | The existing presentation interface remains unchanged. |
| FP-07 | Inspect facade dependencies. | The facade does not directly access repositories or the database. |
| FP-08 | Retrieve a successfully published article through IPublishedContent. | The article is available to the personalization module. |
| FP-09 | Attempt an unauthorized editorial operation. | The request is rejected. |

These verification scenarios are planned for the implementation and testing phase.

They do not represent executed tests or confirmed implementation results.

## 16. Related Documentation

- [Content Management Detailed Design](Content-Management-Detailed-Design.md)
- [Content Management Operation Specifications](Content-Management-Operation-Specifications.md)
- [Content Management Class Diagram](Content-Management-Class-Diagram.png)
- [Personalization Design Pattern](Personalization-Design-Pattern.md)
- [Package Structure](Package-Structure.md)
- [Static Architecture](../02-SAD/Static-Architecture.md)
- [System Requirements](../02-SAD/System-Requirements.md)

## 17. Conclusion

The Facade design pattern provides a structured solution for coordinating editorial operations within the Content Management & Discovery module.

By introducing ContentManagementFacade, the presentation layer can access editorial functionality through a unified interface while specialized business services retain their individual responsibilities.

The selected pattern supports the maintainability, modularity and testability objectives of THE EDIT and remains consistent with the Three-Layer Architecture.

Together with the Strategy pattern applied within the Personalization & Recommendations module, Facade establishes a foundation for a modular and extensible object-oriented implementation.
