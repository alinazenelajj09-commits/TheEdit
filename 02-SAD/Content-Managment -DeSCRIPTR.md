# Module DeSCRIPTR – Content Management & Discovery

**Project:** THE EDIT

**Responsible Team Member:** Alina Zenelaj

**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Description

The Content Management & Discovery module is responsible for organizing, managing, validating, publishing, and retrieving lifestyle content within THE EDIT.

The module enables editors to manage articles and categories, while readers can discover published content through search and filtering functionality.

It also provides published article information to the Personalization & Recommendations module through a defined architectural interface.

## 2. States

The following states describe the article publication lifecycle.

| State | Description |
|---|---|
| Draft | An article has been created but is not yet published. |
| Under Validation | The article is being checked against content requirements. |
| Validation Failed | The article does not satisfy the required validation criteria. |
| Ready for Publication | The article has successfully passed validation. |
| Published | The article is available for discovery and personalization. |
| Unpublished | The article is no longer available to readers. |

These states describe the lifecycle of an individual article rather than the operational state of the entire module.

## 3. Collaborations

| Component | Collaboration |
|---|---|
| Article Management UI | Supports article creation, modification, validation, and publication requests. |
| Content Discovery UI | Supports article search, filtering, and presentation. |
| Article Management Service | Coordinates article management operations. |
| Content Validation Service | Evaluates article information against defined validation rules. |
| Publication Service | Controls article publication and unpublication. |
| Content Discovery Service | Coordinates the retrieval, search, and filtering of published articles. |
| Article Repository | Provides article retrieval and persistence operations. |
| Category Repository | Provides category information and persistence operations. |
| Recommendation Engine | Consumes published article information through IPublishedContent. |

## 4. Responsibilities

The module is responsible for:

- Creating and updating articles.
- Managing article categorization.
- Validating required article information.
- Controlling article publication status.
- Retrieving published lifestyle content.
- Supporting article search and filtering.
- Providing published articles to the personalization module.
- Maintaining consistency between articles and their associated categories.
- Restricting content management operations to authorized editors.

These responsibilities correspond to functional requirements FR01–FR06 defined in the System Requirements document.

## 5. Interfaces

### 5.1 Provided Interfaces

The module provides the following operations:

- createArticle(articleData)
- updateArticle(articleId, articleData)
- assignCategory(articleId, categoryId)
- validateArticle(articleId)
- publishArticle(articleId)
- unpublishArticle(articleId)
- searchArticles(criteria)
- getPublishedArticles()

### 5.2 Inter-Module Interface

**Interface Name:** IPublishedContent

**Provider:** Article Repository

**Providing Module:** Content Management & Discovery

**Consumer:** Recommendation Engine

**Consuming Module:** Personalization & Recommendations

**Operation:** getPublishedArticles()

**Purpose:** Provides published article information for preference matching and recommendation generation.

**Preconditions:**

- The content provider is accessible.
- Any supplied selection criteria are valid.

**Postconditions:**

- Only published articles satisfying the supplied criteria are returned.
- Stored article information remains unchanged.

The interface enables collaboration between the two functional modules without requiring direct database access by the Recommendation Engine.

### 5.3 Operation Contracts

| Operation | Preconditions | Postconditions |
|---|---|---|
| createArticle | The editor is authorized and the minimum required creation data is valid. | A new article is stored with Draft status. |
| updateArticle | The editor is authorized and the article exists in an editable state. | Article information is updated and revalidation is required before publication. |
| assignCategory | The editor is authorized, and the article and category exist. | The article is associated with the selected category. |
| validateArticle | The editor is authorized and the article exists. | The validation result determines whether the article is ready for publication or requires correction. |
| publishArticle | The editor is authorized and the article has successfully passed validation. | The article receives Published status and becomes available to readers. |
| unpublishArticle | The editor is authorized and the article is currently published. | The article becomes unavailable for discovery and new recommendation generation. |
| searchArticles | The supplied search and filtering criteria are valid. | Matching published articles are returned without modifying stored content. |
| getPublishedArticles | The content provider is accessible and any supplied criteria are valid. | Published articles are returned without modifying stored content. |

## 6. Properties

| Property | Description |
|---|---|
| Modularity | Content management responsibilities are separated from personalization responsibilities. |
| Maintainability | Article management, validation, publication, and discovery are assigned to defined components. |
| Modifiability | Content validation and publication rules can be modified without directly changing recommendation logic. |
| Encapsulation | Data access operations are managed through repositories. |
| Security | Content management operations are restricted to authorized editors. |
| Reliability | Article information and publication status are maintained consistently. |
| Performance | Search and retrieval operations are intended to satisfy the defined performance requirements. |
| Testability | Content validation and publication rules can be tested independently of the user interface. |
| Extensibility | Additional content categories and filtering criteria can be introduced as the platform evolves. |

These properties represent architectural objectives that will be evaluated during implementation and testing.

## 7. Transitions

| Current State | Event or Condition | Next State |
|---|---|---|
| Draft | Validation is requested. | Under Validation |
| Under Validation | All validation criteria are satisfied. | Ready for Publication |
| Under Validation | One or more validation criteria are not satisfied. | Validation Failed |
| Validation Failed | The editor corrects article information. | Draft |
| Ready for Publication | An authorized editor publishes the article. | Published |
| Ready for Publication | Article information is modified. | Draft |
| Published | An authorized editor unpublishes the article. | Unpublished |
| Unpublished | The editor prepares the article for republication. | Draft |

An article must successfully pass validation before publication.

Only articles in the Published state are eligible for content discovery and new recommendation generation.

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

| Source Component | Target Component | Relationship |
|---|---|---|
| Article Management UI | Article Management Service | Article management requests. |
| Article Management UI | Content Validation Service | Content validation requests. |
| Article Management UI | Publication Service | Publication and unpublication requests. |
| Content Discovery UI | Content Discovery Service | Search and filtering requests. |
| Article Management Service | Article Repository | Article retrieval and persistence. |
| Article Management Service | Category Repository | Category retrieval and association. |
| Content Validation Service | Category Repository | Category-related validation. |
| Publication Service | Article Repository | Retrieval and modification of publication status. |
| Content Discovery Service | Article Repository | Retrieval of published articles. |
| Content Discovery Service | Category Repository | Category-based content discovery. |
| Recommendation Engine | Article Repository | Published content retrieval through IPublishedContent. |

The architectural relationships follow the dependency rules established in the Static Architecture Model.

Presentation components communicate with Business Logic components, while Business Logic components access stored information through the Data Access Layer.

### 8.3 Inter-Module Relationship

The Content Management & Discovery module provides the content required by the Personalization & Recommendations module.

During recommendation generation, the Recommendation Engine retrieves published articles through IPublishedContent.

The content module remains responsible for article management, validation, and publication, while the personalization module remains responsible for preference matching, relevance scoring, and recommendation ranking.

This separation supports independent development and reduces unnecessary dependencies between the two functional modules.

## 9. Conclusion

The Content Management & Discovery module establishes the content foundation of THE EDIT.

Its responsibilities, states, interfaces, collaborations, and architectural relationships define how lifestyle articles are managed and made available to readers and the personalization module.

The separation of content management, validation, publication, discovery, and data access responsibilities is intended to support maintainability, consistency, and future system development.

This specification provides a foundation for the subsequent Detailed Design Document and Java implementation.
