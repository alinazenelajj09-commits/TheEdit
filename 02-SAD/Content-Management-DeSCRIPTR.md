
# Module DeSCRIPTR – Content Management & Discovery

**Project:** THE EDIT

**Responsible Team Member:** Alina Zenelaj

**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Description

The Content Management & Discovery module is responsible for organizing, managing, validating, publishing, and retrieving lifestyle content within THE EDIT.

The module enables authorized editors to manage articles and their categorization, while readers can discover published content through search and filtering functionality.

Editorial operations are coordinated through the Content Management Facade, which provides a unified entry point to the internal article management, validation, and publication services.

The module also provides published article information to the Personalization & Recommendations module through the IPublishedContent interface.

This interface supports personalized recommendation generation and saved article eligibility verification.

## 2. States

The following states describe the article publication lifecycle.

| State | Description |
|---|---|
| Draft | An article has been created but is not yet published. |
| Under Validation | The article is being checked against content requirements. |
| Validated | The article has successfully passed validation. |
| Published | The article is available for discovery and personalization. |
| Unpublished | The article is no longer available for public discovery. |
| Deleted | The article has been removed according to the applicable deletion rules. |

These states describe the lifecycle of an individual article rather than the operational state of the entire module.

Under Validation and Validated represent intermediate processing states and do not necessarily require persistent database status values.

If validation fails, the operation is rejected and the previous valid article status is preserved.

## 3. Collaborations

| Component | Collaboration |
|---|---|
| Article Management UI | Supports editorial operations through the Content Management Facade. |
| Content Discovery UI | Supports article search, filtering, and presentation. |
| Content Management Facade | Coordinates article management, validation, publication, and unpublication operations. |
| Article Management Service | Performs article creation, modification, deletion, and retrieval operations. |
| Content Validation Service | Evaluates article information against defined validation rules. |
| Publication Service | Controls article publication and unpublication. |
| Content Discovery Service | Coordinates the retrieval, search, and filtering of published articles. |
| Article Repository | Provides article retrieval and persistence operations and implements IPublishedContent. |
| Category Repository | Provides category retrieval and existence verification. |
| Recommendation Engine | Consumes published article information through IPublishedContent for recommendation generation. |
| Collection Management Service | Consumes published article information through IPublishedContent for saved article eligibility verification. |

### 3.1 Internal Editorial Collaboration

The Article Management UI delegates editorial requests to the Content Management Facade.

The facade coordinates the following business components:

- Article Management Service
- Content Validation Service
- Publication Service

The facade does not replace the individual business services. Each service maintains its own responsibility.

The Content Discovery UI communicates independently with the Content Discovery Service.

This organization reduces direct dependencies between presentation components and internal editorial services.

## 4. Responsibilities

The module is responsible for:

- Creating, updating, and deleting articles.
- Managing article categorization.
- Validating required article information.
- Coordinating editorial operations through the Content Management Facade.
- Controlling article publication and unpublication.
- Retrieving published lifestyle content.
- Supporting article search and filtering.
- Providing published articles to the personalization module.
- Supporting saved article eligibility verification through IPublishedContent.
- Maintaining consistency between articles and their associated categories.
- Restricting content management operations to authorized editors.

These responsibilities correspond to functional requirements FR01–FR06 defined in the System Requirements document.

Authentication and authorization are supported by the shared system components.

## 5. Interfaces

### 5.1 Provided Operations

The following operations represent the functional services provided by the module.

#### Content Management Facade

- createArticle(article: Article): Article
- updateArticle(article: Article): Article
- deleteArticle(articleId: Integer): void
- publishArticle(articleId: Integer): void
- unpublishArticle(articleId: Integer): void
- getAllArticles(): List<Article>

#### Content Discovery Service

- getPublishedArticles(): List<Article>
- searchArticles(keyword: String): List<Article>
- filterByCategory(categoryId: Integer): List<Article>
- getArticleDetails(articleId: Integer): Article
- getCategories(): List<Category>

Article categorization is performed through article creation and update operations.

Content validation is coordinated internally by the Content Management Facade through the Content Validation Service.

### 5.2 Inter-Module Interface

**Interface Name:** IPublishedContent

**Provider:** Article Repository

**Providing Module:** Content Management & Discovery

**Consumers:**

- Recommendation Engine
- Collection Management Service

**Consuming Module:** Personalization & Recommendations

**Operation:** getPublishedArticles(): List<Article>

**Input Parameters:** None.

**Return Value:** A list of published Article objects.

**Purpose:** Provides published article information for preference matching, recommendation generation, and saved article eligibility verification.

**Preconditions:**

- The interface provider is accessible.
- Required persistence resources are available.

**Postconditions:**

- Only articles with Published status are returned.
- Stored article information remains unchanged.
- An empty list is returned when no published articles are available.

The interface enables collaboration between the two functional modules without requiring direct access to editorial persistence operations or the database.

The consumers are not permitted to modify article information or publication status through this interface.

### 5.3 Operation Contracts

| Operation | Preconditions | Postconditions |
|---|---|---|
| createArticle | The editor is authenticated and authorized, and the supplied article information is valid. | A new article is stored with Draft status and an associated editor and category. |
| updateArticle | The editor is authorized to modify the existing article, and the supplied changes are valid. | Article information is updated without unauthorized changes to its identity, ownership, or publication status. |
| deleteArticle | The editor is authorized, the article exists, and applicable deletion conditions are satisfied. | The article is removed according to the defined deletion policy. |
| publishArticle | The editor is authorized, the article exists in an eligible state, and its content satisfies the validation requirements. | The article receives Published status, its publication date is recorded, and it becomes available to readers. |
| unpublishArticle | The editor is authorized and the article is currently published. | The article receives Unpublished status and becomes unavailable for public discovery, new recommendation generation, and new saved article operations. |
| getAllArticles | The editor is authenticated and authorized to access editorial content. | The permitted article records are returned without modifying stored content. |
| searchArticles | The supplied keyword is valid. | Matching published articles are returned without modifying stored content. |
| filterByCategory | The supplied category identifier is valid. | Published articles associated with the selected category are returned. |
| getArticleDetails | The requested article exists and is published. | The corresponding published article information is returned. |
| getCategories | Category information is accessible. | Available categories are returned without modifying stored data. |
| getPublishedArticles | The content provider and required persistence resources are available. | Only published articles are returned without modifying stored content. |

If an editorial operation fails because of invalid information, insufficient permissions, or persistence errors, the previous valid article information and publication status must be preserved.

The detailed processing logic of selected operations is specified in the Content Management Operation Specifications document.

## 6. Properties

| Property | Description |
|---|---|
| Modularity | Content management responsibilities are separated from personalization responsibilities. |
| Maintainability | Article management, validation, publication, and discovery are assigned to defined components. |
| Modifiability | Content validation and publication rules can be modified without directly changing recommendation logic. |
| Encapsulation | The facade encapsulates editorial coordination, while repositories encapsulate persistence operations. |
| Security | Content management operations are restricted to authenticated and authorized editors. |
| Reliability | Article information and publication status are maintained consistently. |
| Performance | Search and retrieval operations are intended to satisfy the defined performance requirements. |
| Testability | Content validation, publication, and facade coordination can be tested independently of the user interface. |
| Extensibility | Additional content categories and filtering criteria can be introduced as the platform evolves. |
| Interoperability | Published article information is provided through a defined inter-module interface. |

These properties represent architectural objectives that will be evaluated during implementation and testing.

## 7. Transitions

| Current State | Event or Condition | Next State |
|---|---|---|
| Draft | An authorized publication request initiates validation. | Under Validation |
| Unpublished | An authorized republication request initiates validation. | Under Validation |
| Under Validation | All validation criteria are satisfied. | Validated |
| Under Validation | Validation fails for an article previously in Draft status. | Draft |
| Under Validation | Validation fails for an article previously in Unpublished status. | Unpublished |
| Validated | The authorized publication operation succeeds. | Published |
| Validated | Publication fails. | Previous valid state |
| Published | An authorized editor unpublishes the article. | Unpublished |
| Draft | An authorized deletion operation satisfies the applicable deletion conditions. | Deleted |
| Unpublished | An authorized deletion operation satisfies the applicable deletion conditions. | Deleted |

Article creation establishes the initial Draft state.

Article updates must satisfy the applicable validation requirements and must not directly change publication status.

An article must successfully pass validation before publication or republication.

The Content Management Facade coordinates the validation and publication workflow.

Only articles in the Published state are eligible for public content discovery, new recommendation generation, and new saved article operations.

The final deletion policy must account for existing recommendation and saved article references to preserve data consistency.

## 8. Relationships

### 8.1 Conceptual Relationships

| Relationship | Description |
|---|---|
| User – Editor | Editor inherits common user characteristics from User. |
| Editor – Article | An editor manages and creates articles. |
| Category – Article | Each article is associated with a category. |
| Category – Preference | Content categories support reader preference matching. |
| Article – Recommendation | Published articles can be evaluated for personalized recommendations. |
| Article – SavedArticle | Articles can be referenced by saved article records within personal collections. |

The last three relationships establish conceptual connections with the Personalization & Recommendations module.

### 8.2 Architectural Relationships

| Source Component | Target Component or Interface | Relationship |
|---|---|---|
| Article Management UI | Content Management Facade | Delegation of editorial requests. |
| Content Discovery UI | Content Discovery Service | Search, filtering, and article discovery requests. |
| Content Management Facade | Article Management Service | Coordination of article management operations. |
| Content Management Facade | Content Validation Service | Coordination of content validation. |
| Content Management Facade | Publication Service | Coordination of publication and unpublication. |
| Article Management Service | Article Repository | Article retrieval and persistence. |
| Article Management Service | Category Repository | Category retrieval and association. |
| Content Validation Service | Category Repository | Category-related validation. |
| Publication Service | Article Repository | Retrieval and modification of publication status. |
| Content Discovery Service | Article Repository | Retrieval of published articles. |
| Content Discovery Service | Category Repository | Category-based content discovery. |
| Article Repository | IPublishedContent | Provision of the published content interface. |
| Recommendation Engine | IPublishedContent | Published article retrieval for recommendation generation. |
| Collection Management Service | IPublishedContent | Published article retrieval for saved article eligibility verification. |

The architectural relationships follow the dependency rules established in the Static Architecture Model.

Presentation components communicate with Business Logic components, while Business Logic components access stored information through the Data Access Layer.

Internal collaborations between the Content Management Facade and its business services remain within the Business Logic Layer.

These collaborations do not introduce an additional architectural layer or reverse dependencies between layers.

### 8.3 Inter-Module Relationship

The Content Management & Discovery module provides the published content required by the Personalization & Recommendations module.

During recommendation generation, the Recommendation Engine retrieves published articles through IPublishedContent.

During saved article operations, the Collection Management Service uses the same interface to verify whether an article is eligible to be saved.

The content module remains responsible for article management, validation, and publication.

The personalization module remains responsible for preference matching, relevance scoring, recommendation ranking, and personal collection management.

The separation of responsibilities supports independent development and reduces unnecessary dependencies between the two functional modules.

### 8.4 Related Design Documentation

- [Static Architecture Model](Static-Architecture.md)
- [Dynamic Architecture Model](Dynamic-Architecture.md)
- [System Requirements](System-Requirements.md)
- [Content Management Detailed Design](../03-DDD/Content-Management-Detailed-Design.md)
- [Content Management Operation Specifications](../03-DDD/Content-Management-Operation-Specifications.md)
- [Content Management Facade Design Pattern](../03-DDD/Content-Management-Design-Pattern.md)
- [System Package Structure](../03-DDD/Package-Structure.md)

## 9. Conclusion

The Content Management & Discovery module establishes the content foundation of THE EDIT.

Its responsibilities, states, interfaces, collaborations, properties, transitions, and architectural relationships define how lifestyle articles are managed and made available to readers and the personalization module.

The Content Management Facade provides a unified entry point for editorial operations while preserving the individual responsibilities of the internal business services.

The IPublishedContent interface supports controlled collaboration with both the Recommendation Engine and the Collection Management Service.

The refined module specification maintains consistency with the Static Architecture Model and Detailed Design Document and provides a foundation for the subsequent object-oriented implementation of the system.

