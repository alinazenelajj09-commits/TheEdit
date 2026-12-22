
# Detailed Design – Content Management & Discovery

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Responsible Team Member:** Alina Zenelaj  
**Design Phase:** Detailed Design Document (DDD)  
**Architectural Style:** Three-Layer Architecture with Functional Modularization  
**Design Pattern:** Facade Pattern  

---

## 1. Introduction

The Content Management & Discovery module is responsible for managing, validating, publishing and organizing lifestyle articles within THE EDIT platform.

The module enables editors to manage curated content and allows readers to discover published articles through searching, category filtering and article visualization.

The detailed design refines the components defined during the Software Architecture Design (SAD) phase into classes, attributes, operations and UML relationships.

The Facade design pattern is introduced to simplify communication between the presentation layer and the content management services.

## 2. Detailed Class Diagram

The following UML class diagram presents the internal structure of the Content Management & Discovery module.

![Content Management Class Diagram](Content-Management-Class-Diagram.png)

[Open editable class diagram](Content-Management-Class-Diagram.drawio)

The diagram contains three architectural layers:

- Presentation Layer
- Business Logic Layer
- Data Access Layer

Domain classes are presented separately to distinguish business entities from application components. They do not represent an additional architectural layer.

## 3. Class Descriptions

### 3.1 Presentation Layer

| Class | Responsibility |
|---|---|
| ArticleManagementUI | Provides the interface through which authorized editors manage articles. |
| ContentDiscoveryUI | Allows readers to browse, search, filter and view published articles. |

The presentation layer delegates business operations to the business logic layer and does not communicate directly with repositories.

### 3.2 Business Logic Layer

| Class | Responsibility |
|---|---|
| ContentManagementFacade | Provides a unified interface for content management operations and coordinates the underlying services. |
| ArticleManagementService | Handles article creation, modification, deletion and retrieval. |
| ContentValidationService | Validates article information, including title, content, source and category. |
| PublicationService | Manages article publication and changes in publication status. |
| ContentDiscoveryService | Retrieves published articles and supports searching, category filtering and article details. |

The business logic layer contains the main application rules and coordinates access to persistent data.

### 3.3 Data Access Layer

| Class or Interface | Responsibility |
|---|---|
| ArticleRepository | Provides operations for storing, updating, deleting and retrieving articles. |
| CategoryRepository | Provides access to categories and verifies their existence. |
| IPublishedContent | Defines the contract through which published articles are provided to other modules. |

The data access layer encapsulates persistence operations and separates business logic from database implementation details.

### 3.4 Domain Classes

| Class | Responsibility |
|---|---|
| User | Represents common user information within the platform. |
| Editor | Extends User and represents an authorized content editor. |
| Article | Represents a curated lifestyle article and its associated information. |
| Category | Represents a classification used to organize articles. |

The domain classes are derived from the conceptual model and preserve the main business relationships established during the earlier design phase.

## 4. Detailed DeSCRIPTR

### 4.1 Description

The Content Management & Discovery module manages the lifecycle of curated articles, from initial creation to validation, publication and discovery.

The module separates editorial operations from reader-oriented content discovery.

ContentManagementFacade coordinates editorial operations, while ContentDiscoveryService provides access to published content.

### 4.2 States

The following states describe the logical lifecycle of an article.

| State | Description |
|---|---|
| Draft | The article has been created but is not publicly available. |
| Under Validation | The article is being evaluated against content validation rules. |
| Validated | The article has successfully passed validation. |
| Published | The article is available to readers and the personalization module. |
| Unpublished | The article is no longer publicly available. |
| Deleted | The article has been removed from active content management. |

These states describe the logical design of the article lifecycle. Temporary processing states do not necessarily require separate values in the persistent status attribute.

### 4.3 Collaborations

| Source Class | Collaborating Class | Purpose |
|---|---|---|
| ArticleManagementUI | ContentManagementFacade | Requests editorial operations. |
| ContentDiscoveryUI | ContentDiscoveryService | Requests published content. |
| ContentManagementFacade | ArticleManagementService | Coordinates article management. |
| ContentManagementFacade | ContentValidationService | Coordinates article validation. |
| ContentManagementFacade | PublicationService | Coordinates publication operations. |
| ArticleManagementService | ArticleRepository | Performs article persistence operations. |
| ArticleManagementService | CategoryRepository | Accesses category information. |
| ContentValidationService | CategoryRepository | Verifies category validity. |
| PublicationService | ArticleRepository | Retrieves articles and updates publication status. |
| ContentDiscoveryService | ArticleRepository | Retrieves published articles. |
| ContentDiscoveryService | CategoryRepository | Retrieves available categories. |
| ArticleRepository | IPublishedContent | Implements the published content contract. |

### 4.4 Responsibilities

The module is responsible for:

- Creating and maintaining curated lifestyle articles.
- Updating existing article information.
- Removing articles according to authorization and data integrity rules.
- Associating articles with valid categories.
- Validating mandatory article information.
- Publishing articles that satisfy validation requirements.
- Removing articles from public availability when unpublished.
- Supporting keyword-based article searches.
- Supporting category-based content filtering.
- Providing published content to the Personalization & Recommendations module.
- Preventing unauthorized editorial operations.

### 4.5 Interfaces

#### Provided Operations

The ContentManagementFacade provides the following editorial operations.

| Operation | Return Type | Purpose |
|---|---|---|
| createArticle(article: Article) | Article | Creates a new article. |
| updateArticle(article: Article) | Article | Updates an existing article. |
| deleteArticle(articleId: Integer) | void | Removes an article. |
| publishArticle(articleId: Integer) | void | Publishes a valid article. |
| unpublishArticle(articleId: Integer) | void | Removes an article from public availability. |
| getAllArticles() | List&lt;Article&gt; | Retrieves articles for authorized editorial management. |

The ContentDiscoveryService provides the following discovery operations.

| Operation | Return Type | Purpose |
|---|---|---|
| getPublishedArticles() | List&lt;Article&gt; | Retrieves published articles. |
| searchArticles(keyword: String) | List&lt;Article&gt; | Retrieves published articles matching a keyword. |
| filterByCategory(categoryId: Integer) | List&lt;Article&gt; | Retrieves published articles belonging to a category. |
| getArticleDetails(articleId: Integer) | Article | Retrieves the details of a published article. |
| getCategories() | List&lt;Category&gt; | Retrieves available categories. |

#### Inter-Module Interface

The module provides the IPublishedContent interface.

| Element | Description |
|---|---|
| Interface | IPublishedContent |
| Provider | ArticleRepository |
| Consumer Module | Personalization & Recommendations |
| Operation | getPublishedArticles() |
| Return Type | List&lt;Article&gt; |

The interface allows the personalization module to retrieve published articles without accessing the internal editorial services.

#### Operation Contracts

| Operation | Preconditions | Postconditions |
|---|---|---|
| createArticle() | The editor is authenticated and authorized. Required creation data and category information are valid. | A new article is stored in draft status. |
| updateArticle() | The editor is authorized and the article exists. Updated information satisfies the applicable validation rules. | The article information is updated without bypassing publication rules. |
| deleteArticle() | The editor is authorized and the article exists. Applicable data integrity requirements are satisfied. | The article is removed according to the defined deletion policy. |
| publishArticle() | The editor is authorized, the article exists and content validation succeeds. | The article becomes available as published content. |
| unpublishArticle() | The editor is authorized and the article is currently published. | The article is no longer publicly available. |
| searchArticles() | The search keyword is valid. | Only matching published articles are returned. |
| filterByCategory() | The specified category exists. | Only published articles belonging to the category are returned. |
| getArticleDetails() | The requested article exists and is published. | The requested article information is returned without modifying stored data. |
| getPublishedArticles() | The content provider is accessible. | Only published articles are returned. |

The authenticated editor identity is obtained from the shared authentication mechanism. Authorization must not depend solely on an identifier supplied by the presentation layer.

### 4.6 Properties

| Property | Description |
|---|---|
| Modularity | Content management and discovery are separated from personalization responsibilities. |
| Encapsulation | Internal editorial services are accessed through a unified facade. |
| Maintainability | Validation, publication and persistence responsibilities are assigned to separate classes. |
| Security | Editorial operations require authentication and authorization. |
| Reliability | Invalid publication requests must not expose unvalidated content. |
| Extensibility | Additional validation rules and content categories can be introduced with limited structural changes. |
| Testability | Business rules can be tested independently from the presentation layer. |
| Performance | Search and filtering operations are designed to support the performance objectives defined in the SAD phase. |

These properties represent design objectives that must be evaluated during implementation and testing.

### 4.7 Transitions

| Current State | Event or Condition | Next State |
|---|---|---|
| No Article | An authorized editor creates an article. | Draft |
| Draft | The editor requests publication. | Under Validation |
| Under Validation | Content validation succeeds. | Validated |
| Under Validation | Content validation fails. | Draft |
| Validated | Publication succeeds. | Published |
| Validated | Publication fails. | Draft |
| Published | The editor unpublishes the article. | Unpublished |
| Unpublished | The editor requests republication. | Under Validation |
| Draft | An authorized deletion succeeds. | Deleted |
| Unpublished | An authorized deletion succeeds. | Deleted |

Published articles that are modified must remain subject to validation and publication rules.

Failed operations must not leave articles in an inconsistent or unintentionally published state.

### 4.8 Relationships

The module contains associations, dependencies, generalization and interface realization relationships.

These relationships describe communication between application components and preserve the business relationships established in the conceptual model.

## 5. UML Relationships

### 5.1 Dependencies

| Source | Target |
|---|---|
| ArticleManagementUI | ContentManagementFacade |
| ContentDiscoveryUI | ContentDiscoveryService |
| ArticleRepository | Article |
| CategoryRepository | Category |
| IPublishedContent | Article |

Dependencies represent the use of another class or interface without necessarily defining a permanent structural association.

### 5.2 Directed Associations

| Source | Target |
|---|---|
| ContentManagementFacade | ArticleManagementService |
| ContentManagementFacade | ContentValidationService |
| ContentManagementFacade | PublicationService |
| ArticleManagementService | ArticleRepository |
| ArticleManagementService | CategoryRepository |
| ContentValidationService | CategoryRepository |
| PublicationService | ArticleRepository |
| ContentDiscoveryService | ArticleRepository |
| ContentDiscoveryService | CategoryRepository |

These associations represent references maintained by business components to their collaborating services and repositories.

### 5.3 Domain Associations and Multiplicities

| First Class | Multiplicity | Second Class | Multiplicity |
|---|---|---|---|
| Editor | 1 | Article | 0..* |
| Category | 1 | Article | 0..* |

An editor may manage zero or more articles, while each article is associated with one editor.

A category may contain zero or more articles, while each article belongs to one category.

### 5.4 Generalization

Editor inherits from User.

This relationship allows Editor to reuse common user attributes while defining additional editorial information.

### 5.5 Interface Realization

ArticleRepository implements IPublishedContent.

The realization relationship ensures that ArticleRepository provides the operation defined by the published content interface.

## 6. Facade Design Pattern

### 6.1 Design Problem

Article management involves several cooperating services, including article management, content validation and publication.

Direct communication between ArticleManagementUI and all these services would increase the number of dependencies and expose internal coordination details to the presentation layer.

### 6.2 Proposed Solution

The Facade design pattern introduces ContentManagementFacade as a unified entry point for editorial operations.

The presentation layer communicates with the facade, which delegates operations to the appropriate internal services.

### 6.3 Pattern Participants

| Participant | Class |
|---|---|
| Client | ArticleManagementUI |
| Facade | ContentManagementFacade |
| Subsystem Component | ArticleManagementService |
| Subsystem Component | ContentValidationService |
| Subsystem Component | PublicationService |

### 6.4 Publication Workflow

The proposed publication workflow consists of the following steps:

1. An authorized editor requests article publication.
2. ArticleManagementUI forwards the request to ContentManagementFacade.
3. The facade retrieves the article through ArticleManagementService.
4. ContentValidationService evaluates the article information.
5. If validation succeeds, the facade delegates publication to PublicationService.
6. PublicationService updates the article status through ArticleRepository.
7. The result is communicated to the presentation layer.

If validation fails, publication is rejected and the article must not become publicly available.

### 6.5 Expected Benefits

- Reduced dependencies in the presentation layer.
- Simplified access to editorial operations.
- Improved separation of responsibilities.
- Centralized coordination of article management workflows.
- Reduced exposure of internal service implementation details.

The Facade pattern will be implemented and verified during the implementation phase.

## 7. Inter-Module Communication

The Content Management & Discovery module collaborates with the Personalization & Recommendations module through IPublishedContent.

ArticleRepository implements this interface and provides published articles required for recommendation generation and saved article eligibility checks.

The personalization module does not modify editorial content through this interface.

This communication mechanism supports loose coupling and preserves the independent responsibilities of both functional modules.

## 8. Architectural Consistency

The detailed design preserves the Three-Layer Architecture with Functional Modularization established during the SAD phase.

The main architectural rules are:

- Presentation components communicate with business logic components.
- Business logic components communicate with data access components.
- Data access components encapsulate persistence operations.
- Presentation components do not access repositories directly.
- Domain classes represent business entities rather than an additional service layer.
- Inter-module communication occurs through defined interfaces.

ContentManagementFacade is a refinement introduced during detailed design. Its collaborations with internal business services remain within the same architectural layer and do not introduce reverse inter-layer dependencies.

The static architecture documentation and package mappings must be updated to reflect this refinement.

## 9. Functional Requirements Traceability

| Requirement | Description | Supporting Classes |
|---|---|---|
| FR01 | Article Management | ArticleManagementUI, ContentManagementFacade, ArticleManagementService, ArticleRepository |
| FR02 | Content Categorization | Article, Category, CategoryRepository, ArticleManagementService |
| FR03 | Content Validation | ContentValidationService, ContentManagementFacade |
| FR04 | Content Publication | PublicationService, ContentManagementFacade, ArticleRepository |
| FR05 | Content Discovery | ContentDiscoveryUI, ContentDiscoveryService, ArticleRepository, CategoryRepository |
| FR06 | Content Provision | IPublishedContent, ArticleRepository |

Authentication and authorization requirements are supported through the shared system components and must be enforced during implementation.

## 10. Implementation Considerations

The following aspects must be addressed during implementation:

- Enforcement of editorial authorization.
- Validation of mandatory article information.
- Prevention of unauthorized publication status changes.
- Restriction of reader-facing queries to published articles.
- Handling of invalid identifiers and unavailable data.
- Preservation of data integrity when articles are deleted or unpublished.
- Consistent implementation of the IPublishedContent interface.
- Unit and integration testing of editorial and discovery operations.

The final persistence technology and implementation framework will be selected according to the project constraints.

## 11. Related Documentation

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Software Architecture Design](../02-SAD/README.md)
- [System Requirements](../02-SAD/System-Requirements.md)
- [Static Architecture](../02-SAD/Static-Architecture.md)
- [Content Management DeSCRIPTR](../02-SAD/Content-Management-DeSCRIPTR.md)
- [Package Structure](Package-Structure.md)

## 12. Conclusion

The detailed design of the Content Management & Discovery module establishes a structured foundation for implementing editorial content management and reader-oriented content discovery.

The separation of presentation, business logic and data access responsibilities supports maintainability, testability and architectural consistency.

The Facade design pattern simplifies editorial workflows, while the IPublishedContent interface enables controlled collaboration with the Personalization & Recommendations module.

The proposed design will guide the implementation and subsequent verification of the Content Management & Discovery module.
