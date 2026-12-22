
# Model Mapping – Content Management & Discovery

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Responsible Team Member:** Alina Zenelaj  
**Design Phase:** Detailed Design Document (DDD)  
**Module:** Content Management & Discovery

---

## 1. Introduction

Model mapping establishes traceability between the different design phases of THE EDIT.

The purpose of this document is to demonstrate how the conceptual entities, architectural components and system requirements are refined into detailed classes, packages, interfaces and operations.

The mapping also establishes a foundation for the implementation of the Content Management & Discovery module.

## 2. Mapping Between Conceptual Model and Detailed Design

The conceptual model identifies the main business entities and relationships of the system.

During detailed design, these entities are preserved as domain classes, while additional application classes are introduced to support the required functionality.

| Conceptual Entity | Detailed Design Class | Responsibility | Ownership |
|---|---|---|---|
| User | User | Represents common user information. | Shared |
| Editor | Editor | Represents an authorized content editor. | Content Management |
| Article | Article | Represents curated lifestyle content. | Content Management |
| Category | Category | Represents content classification. | Content Management |

The detailed design preserves the conceptual meaning of these entities while introducing the technical components required for application behavior.

## 3. Attribute Mapping

### 3.1 User

| Conceptual Attribute | Detailed Design Attribute | Type |
|---|---|---|
| userId | userId | Integer |
| firstName | firstName | String |
| lastName | lastName | String |
| email | email | String |
| registrationDate | registrationDate | Date |

### 3.2 Editor

| Conceptual Attribute | Detailed Design Attribute | Type |
|---|---|---|
| editorName | editorName | String |
| specialization | specialization | String |
| biography | biography | String |

Editor inherits the common attributes defined in User.

### 3.3 Article

| Conceptual Attribute | Detailed Design Attribute | Type |
|---|---|---|
| articleId | articleId | Integer |
| title | title | String |
| content | content | String |
| publicationDate | publicationDate | Date |
| status | status | String |
| source | source | String |
| targetSkinType | targetSkinType | String |
| budgetRange | budgetRange | String |

The targetSkinType and budgetRange attributes support personalized recommendation processing in the Personalization & Recommendations module.

The editor and category of an article are represented through domain associations.

### 3.4 Category

| Conceptual Attribute | Detailed Design Attribute | Type |
|---|---|---|
| categoryId | categoryId | Integer |
| name | name | String |
| description | description | String |

Category supports content organization, article filtering and preference-based recommendations.

## 4. Relationship Mapping

The relationships established during conceptual modeling are preserved in the detailed class diagram.

| Conceptual Relationship | Detailed Design Relationship | Multiplicity |
|---|---|---|
| Editor inherits User | Generalization | Not applicable |
| Editor manages Article | Association | 1 to 0..* |
| Category contains Article | Association | 1 to 0..* |

Each article is associated with exactly one editor and one category.

An editor may manage multiple articles, while a category may contain multiple articles.

The detailed design additionally introduces dependencies, directed associations and interface realization relationships between application components.

These technical relationships were not required in the conceptual model because they describe application structure rather than business concepts.

## 5. Mapping Between SAD and DDD

The architectural components defined during the Software Architecture Design phase are refined into detailed application classes.

### 5.1 Presentation Layer

| SAD Component | DDD Class | Responsibility |
|---|---|---|
| Article Management UI | ArticleManagementUI | Provides editorial functionality. |
| Content Discovery UI | ContentDiscoveryUI | Provides reader-oriented content discovery. |

### 5.2 Business Logic Layer

| SAD Component | DDD Class | Responsibility |
|---|---|---|
| Content Management Facade | ContentManagementFacade | Coordinates editorial business services. |
| Article Management Service | ArticleManagementService | Manages article lifecycle operations. |
| Content Validation Service | ContentValidationService | Validates article information. |
| Publication Service | PublicationService | Controls publication status. |
| Content Discovery Service | ContentDiscoveryService | Supports searching, filtering and article retrieval. |

ContentManagementFacade was introduced during detailed design as a structural refinement of the original architectural components.

The refined SAD documentation incorporates the facade and its internal collaborations.

It does not replace the existing services or introduce an additional architectural layer.

The interpretation of internal same-layer collaborations remains subject to confirmation against the project architecture constraints.

### 5.3 Data Access Layer

| SAD Component | DDD Class or Interface | Responsibility |
|---|---|---|
| Article Repository | ArticleRepository | Provides article persistence and retrieval operations. |
| Category Repository | CategoryRepository | Provides category retrieval and existence checks. |
| Published Content Interface | IPublishedContent | Provides published articles to the personalization module. |

The detailed design preserves the responsibilities and communication direction established during architectural design.

## 6. Package Mapping

The application classes are organized according to the package structure defined for THE EDIT.

### 6.1 Presentation Package

**Package:** `theedit.content.presentation`

| Class | Responsibility |
|---|---|
| ArticleManagementUI | Editorial interaction. |
| ContentDiscoveryUI | Reader-oriented content interaction. |

### 6.2 Business Package

**Package:** `theedit.content.business`

| Class | Responsibility |
|---|---|
| ContentManagementFacade | Editorial workflow coordination. |
| ArticleManagementService | Article management operations. |
| ContentValidationService | Content validation rules. |
| PublicationService | Publication lifecycle management. |
| ContentDiscoveryService | Published content discovery. |

### 6.3 Data Package

**Package:** `theedit.content.data`

| Class or Interface | Responsibility |
|---|---|
| ArticleRepository | Article persistence and retrieval. |
| CategoryRepository | Category persistence access. |
| IPublishedContent | Published content provision contract. |

### 6.4 Domain Class Organization

The domain classes represent business entities rather than an additional architectural service layer.

According to the refined System Package Structure, the proposed domain class organization is:

| Domain Class | Package | Ownership |
|---|---|---|
| User | theedit.shared.domain | Shared |
| Editor | theedit.content.domain | Content Management |
| Article | theedit.content.domain | Content Management |
| Category | theedit.content.domain | Content Management |

User provides the common domain foundation for Editor and Reader.

Article and Category are owned by the Content Management & Discovery module but are also referenced by the Personalization & Recommendations module.

The content domain package depends on the shared domain package through the inheritance relationship between Editor and User.

Domain classes do not depend on presentation components, business services or repositories.

The proposed package organization must be confirmed jointly before implementation.

## 7. Architectural Dependency Mapping

The detailed design refines architectural dependencies into collaborations between individual classes.

| Source Class | Target Class or Interface | Architectural Direction |
|---|---|---|
| ArticleManagementUI | ContentManagementFacade | Presentation to Business |
| ContentDiscoveryUI | ContentDiscoveryService | Presentation to Business |
| ContentManagementFacade | ArticleManagementService | Internal Business |
| ContentManagementFacade | ContentValidationService | Internal Business |
| ContentManagementFacade | PublicationService | Internal Business |
| ArticleManagementService | ArticleRepository | Business to Data |
| ArticleManagementService | CategoryRepository | Business to Data |
| ContentValidationService | CategoryRepository | Business to Data |
| PublicationService | ArticleRepository | Business to Data |
| ContentDiscoveryService | ArticleRepository | Business to Data |
| ContentDiscoveryService | CategoryRepository | Business to Data |

ArticleRepository realizes the IPublishedContent interface.

The facade coordinates components within the same Business Logic Layer.

Presentation components do not communicate directly with repositories or the database.

## 8. Functional Requirements Mapping

The functional requirements defined during SAD are mapped to the classes and operations responsible for their implementation.

### 8.1 FR01 – Article Management

| Supporting Class | Relevant Operations |
|---|---|
| ArticleManagementUI | createArticle(), updateArticle(), deleteArticle(), displayArticles() |
| ContentManagementFacade | createArticle(), updateArticle(), deleteArticle(), getAllArticles() |
| ArticleManagementService | createArticle(), updateArticle(), deleteArticle(), getArticle(), getAllArticles() |
| ArticleRepository | save(), update(), delete(), findById(), findAll() |

### 8.2 FR02 – Content Categorization

| Supporting Class | Relevant Operations or Elements |
|---|---|
| Article | Association with Category |
| Category | Category information |
| ArticleManagementService | createArticle(), updateArticle() |
| CategoryRepository | findById(), exists(), findAll() |
| ContentValidationService | validateCategory() |

### 8.3 FR03 – Content Validation

| Supporting Class | Relevant Operations |
|---|---|
| ContentManagementFacade | createArticle(), updateArticle(), publishArticle() |
| ContentValidationService | validateArticle(), validateTitle(), validateContent(), validateSource(), validateCategory() |
| CategoryRepository | exists() |

### 8.4 FR04 – Content Publication

| Supporting Class | Relevant Operations |
|---|---|
| ArticleManagementUI | publishArticle() |
| ContentManagementFacade | publishArticle(), unpublishArticle() |
| PublicationService | publishArticle(), unpublishArticle(), validatePublicationStatus() |
| ArticleRepository | findById(), update() |

The facade supports unpublication as a business operation.

The presentation interface must be aligned with this operation if unpublication is exposed as an editorial feature.

### 8.5 FR05 – Content Discovery

| Supporting Class | Relevant Operations |
|---|---|
| ContentDiscoveryUI | displayArticles(), searchArticles(), filterByCategory(), viewArticle() |
| ContentDiscoveryService | getPublishedArticles(), searchArticles(), filterByCategory(), getArticleDetails(), getCategories() |
| ArticleRepository | getPublishedArticles(), findByKeyword(), findByCategory(), findById() |
| CategoryRepository | findAll(), findById() |

All reader-facing article retrieval operations must restrict their results to published content.

### 8.6 FR06 – Content Provision

| Supporting Class or Interface | Relevant Operation |
|---|---|
| IPublishedContent | getPublishedArticles() |
| ArticleRepository | getPublishedArticles() |

The interface provides published articles required by the Personalization & Recommendations module.

### 8.7 Shared Functional Requirements

| Requirement | Supporting Design Element |
|---|---|
| FR13 – User Registration | Shared user management components |
| FR14 – Authentication | Shared authentication components |
| FR15 – Authorization | Shared authorization components and editorial permission checks |

Authentication and authorization remain shared system responsibilities.

Editorial operations must obtain the user identity from the authenticated session rather than relying solely on identifiers supplied by the presentation layer.

## 9. Non-Functional Requirements Mapping

| Requirement | Supporting Design Elements | Expected Contribution |
|---|---|---|
| NFR01 – Performance | ContentDiscoveryService, ArticleRepository | Efficient published article retrieval and filtering. |
| NFR02 – Modifiability | ContentManagementFacade, ContentValidationService, IPublishedContent | Separation of editorial rules from recommendation processing. |
| NFR03 – Security | Shared authorization, ContentManagementFacade | Protection of editorial operations. |
| NFR04 – Maintainability | Facade Pattern, separated business services | Clear responsibilities and simplified coordination. |
| NFR05 – Usability | ArticleManagementUI, ContentDiscoveryUI | Accessible editorial and discovery workflows. |
| NFR06 – Reliability | ArticleRepository, PublicationService | Consistent persistence and publication status. |
| NFR07 – Scalability | ArticleRepository, CategoryRepository | Support for increasing content and category volumes. |
| NFR08 – Testability | Independent business services and facade | Separate testing of business rules and coordinated workflows. |

The contributions of the Content Management & Discovery module to NFR02, NFR03 and NFR06 are complementary.

Recommendation modifiability, reader-specific data protection and persistence of personal collections are addressed primarily by the Personalization & Recommendations module.

These mappings identify design elements intended to support the quality objectives.

Actual compliance must be evaluated through implementation and testing.

## 10. Dynamic Behavior Mapping

The dynamic architecture model describes recommendation generation and collaboration between both functional modules.

The Content Management & Discovery module participates by providing published articles.

| SAD Interaction | DDD Operation | Responsible Class or Interface |
|---|---|---|
| Request published content | getPublishedArticles() | IPublishedContent |
| Retrieve published articles | getPublishedArticles() | ArticleRepository |
| Return published articles | List of Article objects | ArticleRepository through IPublishedContent |

The RecommendationEngine receives published content through the defined interface.

It does not directly access the editorial services or database.

### 10.1 Editorial Workflow Refinement

The following interactions describe the proposed detailed publication workflow.

| Interaction | Detailed Design Operation |
|---|---|
| Editor requests publication | ArticleManagementUI.publishArticle() |
| Presentation delegates request | ContentManagementFacade.publishArticle() |
| Retrieve existing article | ArticleManagementService.getArticle() |
| Validate article information | ContentValidationService.validateArticle() |
| Execute publication | PublicationService.publishArticle() |
| Persist publication changes | ArticleRepository.update() |

This workflow complements the existing SAD recommendation scenario by specifying the internal behavior of the content management module.

## 11. Design Pattern Mapping

The Facade design pattern is introduced during detailed design to simplify editorial service coordination.

| Pattern Participant | Detailed Design Class | Package |
|---|---|---|
| Client | ArticleManagementUI | theedit.content.presentation |
| Facade | ContentManagementFacade | theedit.content.business |
| Subsystem Component | ArticleManagementService | theedit.content.business |
| Subsystem Component | ContentValidationService | theedit.content.business |
| Subsystem Component | PublicationService | theedit.content.business |

The Facade pattern preserves the separation of editorial responsibilities while providing a unified entry point.

The existing architectural components remain present within the detailed design.

The pattern must also be represented in the implementation through actual collaboration between these classes.

## 12. Inter-Module Mapping

The Content Management & Discovery module provides content required by the Personalization & Recommendations module.

| Element | Provider | Consumer |
|---|---|---|
| IPublishedContent | ArticleRepository | RecommendationEngine |
| IPublishedContent | ArticleRepository | CollectionManagementService |
| Article | Content Management module | Personalization module |
| Category | Content Management module | Personalization module |

The RecommendationEngine uses published articles for recommendation generation.

CollectionManagementService uses published content to verify article eligibility before saving articles into personal collections.

The interface is read-only from the perspective of the personalization module.

The refined SAD documentation incorporates both consumers of IPublishedContent.

### 12.1 Interface Contract

| Interface Element | Specification |
|---|---|
| Interface | IPublishedContent |
| Package | theedit.content.data |
| Provider | ArticleRepository |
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

The treatment of existing saved article and recommendation references after article unpublication or deletion remains subject to a joint design decision.

## 13. Mapping Between DDD and Planned Implementation

The detailed design establishes the following implementation structure.

| Design Element | Planned Implementation |
|---|---|
| Domain Classes | Object-oriented classes representing business entities. |
| Presentation Classes | User-facing editorial and discovery components. |
| Business Services | Classes implementing application rules and workflows. |
| ContentManagementFacade | Coordination class implementing the Facade pattern. |
| Repository Classes | Components responsible for persistent data access. |
| IPublishedContent | Programming interface implemented by ArticleRepository. |
| UML Associations | Object references and persistent relationships. |
| Operation Specifications | Method implementations and validation logic. |
| Preconditions | Authorization and input validation checks. |
| Postconditions | Expected successful operation outcomes. |
| Exceptional Situations | Application error-handling mechanisms. |
| Proposed Test Cases | Unit and integration tests. |

The final programming language, framework and persistence technology will be selected according to the project requirements.

This mapping describes planned implementation rather than completed source code.

## 14. Model Consistency Review

The following items must be verified before implementation.

| Consistency Item | Expected Condition |
|---|---|
| Conceptual Entities | Domain classes preserve the conceptual model. |
| Attributes | Domain attributes remain consistent across design phases. |
| Relationships | Associations and inheritance preserve their original meaning. |
| Multiplicities | Editor and Category relationships remain consistent. |
| Architectural Layers | Application components follow the selected layered architecture. |
| Package Structure | All application and domain classes have defined package locations. |
| Facade Refinement | SAD and package documentation include ContentManagementFacade. |
| Inter-Module Interface | Both modules use the same IPublishedContent contract. |
| Collection Eligibility | The additional published content dependency is reflected in SAD. |
| Operation Specifications | Method signatures correspond to the detailed class diagram. |
| Editorial Authorization | Editorial operations enforce authenticated permissions. |
| Publication Rules | Only valid published articles are publicly available. |
| Design Patterns | Facade and Strategy are represented in design and implementation. |
| Requirements Traceability | Functional and non-functional requirements have supporting design elements. |

The final consistency review must be performed jointly by both team members.

Any differences between the models must be resolved before the corresponding functionality is implemented.

## 15. Related Documentation

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Software Architecture Design](../02-SAD/README.md)
- [System Requirements](../02-SAD/System-Requirements.md)
- [Static Architecture](../02-SAD/Static-Architecture.md)
- [Dynamic Architecture](../02-SAD/Dynamic-Architecture.md)
- [SAD Model Mapping](../02-SAD/Model-Mapping.md)
- [Package Structure](Package-Structure.md)
- [Content Management Detailed Design](Content-Management-Detailed-Design.md)
- [Content Management Class Diagram](Content-Management-Class-Diagram.png)
- [Content Management Operation Specifications](Content-Management-Operation-Specifications.md)
- [Content Management Design Pattern](Content-Management-Design-Pattern.md)
- [Personalization Model Mapping](Personalization-Model-Mapping.md)
- [Design Rationale](Design-Rationale.md)
- [Glossary](Glossary.md)

## 16. Conclusion

The model mapping of the Content Management & Discovery module establishes traceability between the conceptual model, software architecture and detailed design.

The conceptual entities and relationships are preserved, while architectural components are refined into application classes, interfaces and operations.

The introduction of ContentManagementFacade provides a structured approach to editorial workflow coordination without changing the selected architectural style.

The proposed domain package organization establishes clear ownership of business entities and controlled dependencies between functional modules.

The IPublishedContent interface supports recommendation generation and saved article eligibility verification while preserving the responsibilities of the Content Management & Discovery module.

The mapping also identifies the relationships between system requirements, detailed design elements and planned implementation components.

Together with the Personalization & Recommendations model mapping, this document provides a foundation for consistent implementation and integration of THE EDIT.
