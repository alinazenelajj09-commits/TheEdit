
# Model Mapping – Personalization & Recommendations

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Responsible Team Member:** Meneta Zenelaj  
**Document:** Detailed Design Document (DDD)  
**Architecture:** Three-Layer Architecture with Functional Modularization

## 1. Introduction

This document establishes the relationship between the Conceptual Model, Software Architecture Design (SAD) and Detailed Design Document (DDD) of the Personalization & Recommendations module.

The purpose of model mapping is to maintain traceability between the different design phases and ensure that the detailed class structure preserves the responsibilities, relationships and architectural decisions established in the previous models.

The mapping also provides a reference for the subsequent implementation phase.

## 2. Conceptual Model to Detailed Class Model

The conceptual model defines the main business entities and their relationships independently of technical implementation.

During detailed design, these entities are represented as domain classes, while additional technical classes are introduced to support application behavior.

### 2.1 Domain Class Mapping

| Conceptual Entity | Detailed Class | Ownership | Purpose |
|---|---|---|---|
| User | User | Shared | Represents common user identity and personal information. |
| Reader | Reader | Personalization | Represents a registered reader of the platform. |
| Preference | Preference | Personalization | Represents reader interests, skin type and budget preferences. |
| Recommendation | Recommendation | Personalization | Represents a recommended article and its relevance score. |
| Collection | Collection | Personalization | Represents a personal collection created by a reader. |
| SavedArticle | SavedArticle | Personalization | Represents an article saved within a collection. |
| Article | Article | Content Management | Represents published lifestyle content used for recommendations. |
| Category | Category | Content Management | Represents article classification and reader interests. |

The Article and Category classes are referenced by the Personalization & Recommendations module but remain under the responsibility of the Content Management & Discovery module.

The Editor entity is not included in the personalization class diagram because its responsibilities belong to the Content Management & Discovery module.

### 2.2 Attribute Mapping

| Domain Class | Attributes Preserved from the Conceptual Model |
|---|---|
| User | userId, firstName, lastName, email, registrationDate |
| Reader | displayName, bio |
| Preference | preferenceId, interest, skinType, budgetRange |
| Recommendation | recommendationId, relevanceScore, generatedDate |
| Collection | collectionId, name, description, createdDate |
| SavedArticle | savedArticleId, savedDate |
| Article | articleId, title, content, publicationDate, status, source, targetSkinType, budgetRange |
| Category | categoryId, name, description |

Reader inherits the common attributes of User.

The detailed design preserves the conceptual attributes and introduces visibility modifiers to support encapsulation.

## 3. Relationship Mapping

The relationships defined in the conceptual model are preserved in the detailed class diagram.

| Conceptual Relationship | Detailed Relationship | Multiplicity |
|---|---|---|
| Reader inherits User | Generalization | Not applicable |
| Reader has Preferences | Association | 1 to 0..* |
| Category relates to Preferences | Association | 1 to 0..* |
| Reader receives Recommendations | Association | 1 to 0..* |
| Article relates to Recommendations | Association | 1 to 0..* |
| Reader owns Collections | Association | 1 to 0..* |
| Collection contains SavedArticles | Association | 1 to 0..* |
| Article relates to SavedArticles | Association | 1 to 0..* |
| Category classifies Articles | Association | 1 to 0..* |

These relationships preserve the business meaning and multiplicities established in the conceptual model.

Additional dependencies, associations and realizations are introduced during detailed design to represent technical collaborations between classes.

## 4. SAD Components to Detailed Classes

The static architecture model defines the components of the Personalization & Recommendations module across three architectural layers.

During detailed design, these components are transformed into concrete classes and interfaces.

### 4.1 Presentation Layer Mapping

| SAD Component | DDD Class | Package |
|---|---|---|
| Preference Settings UI | PreferenceSettingsUI | personalization.presentation |
| Recommendations UI | RecommendationsUI | personalization.presentation |
| Personal Collections UI | PersonalCollectionsUI | personalization.presentation |

### 4.2 Business Logic Layer Mapping

| SAD Component | DDD Class or Interface | Package |
|---|---|---|
| Preference Management Service | PreferenceManagementService | personalization.business |
| Recommendation Engine | RecommendationEngine | personalization.business |
| Recommendation Engine – Internal Scoring Logic | RecommendationStrategy | personalization.business |
| Recommendation Engine – Internal Scoring Logic | PreferenceBasedStrategy | personalization.business |
| Recommendation Engine – Internal Scoring Logic | InterestBasedStrategy | personalization.business |
| Collection Management Service | CollectionManagementService | personalization.business |

The Recommendation Engine component is refined into a coordinating class, a strategy interface and two concrete strategy implementations.

This refinement supports the Strategy design pattern without introducing a new architectural component or functional module.

### 4.3 Data Access Layer Mapping

| SAD Component | DDD Class or Interface | Package |
|---|---|---|
| Preference Repository | PreferenceRepository | personalization.data |
| Recommendation Repository | RecommendationRepository | personalization.data |
| Collection Repository | CollectionRepository | personalization.data |
| Saved Article Repository | SavedArticleRepository | personalization.data |
| Published Content Interface | IPublishedContent | content.data |

IPublishedContent is provided by the Content Management & Discovery module and consumed by the Personalization & Recommendations module.

## 5. Architectural Package Mapping

The detailed classes are organized according to the package structure established during detailed design.

| Architectural Layer | Package | Classes and Interfaces |
|---|---|---|
| Presentation Layer | personalization.presentation | PreferenceSettingsUI, RecommendationsUI, PersonalCollectionsUI |
| Business Logic Layer | personalization.business | PreferenceManagementService, RecommendationEngine, CollectionManagementService, RecommendationStrategy, PreferenceBasedStrategy, InterestBasedStrategy |
| Data Access Layer | personalization.data | PreferenceRepository, RecommendationRepository, CollectionRepository, SavedArticleRepository |
| External Data Access Interface | content.data | IPublishedContent |

Domain classes represent business information exchanged between architectural components.

Their final package organization must be coordinated with the system-wide package structure before implementation.

Domain classes do not represent an additional architectural layer.

## 6. Dynamic Architecture to Detailed Operations

The dynamic architecture model describes the interaction between architectural components during recommendation generation.

The following mapping connects the sequence diagram messages with the operations defined in the detailed class model.

| Dynamic Architecture Message | Detailed Class | Detailed Operation |
|---|---|---|
| requestRecommendations | RecommendationsUI | `requestRecommendations()` |
| generateRecommendations | RecommendationEngine | `generateRecommendations(readerId)` |
| getPreferences | PreferenceRepository | `getPreferences(readerId)` |
| getPublishedArticles | IPublishedContent | `getPublishedArticles()` |
| matchAndRankArticles | RecommendationEngine | `matchAndRankArticles(articles, preferences)` |
| saveRecommendations | RecommendationRepository | `saveRecommendations(readerId, recommendations)` |
| displayRecommendations | RecommendationsUI | `displayRecommendations(recommendations)` |

The detailed design introduces additional internal operations, including:

- `calculateScore(article, preferences)`
- `setStrategy(strategy)`

These operations refine the internal behavior of RecommendationEngine and support interchangeable recommendation algorithms.

The main interaction flow established in the dynamic architecture model remains unchanged.

## 7. Functional Requirements Traceability

The following table maps the functional requirements of the Personalization & Recommendations module to their corresponding detailed classes and operations.

| Requirement | Description | Detailed Class | Supporting Operations |
|---|---|---|---|
| FR07 | Preference Management | PreferenceManagementService | getPreferences, updatePreferences |
| FR08 | Preference Matching | PreferenceBasedStrategy, InterestBasedStrategy | calculateScore |
| FR09 | Recommendation Generation | RecommendationEngine | generateRecommendations |
| FR10 | Relevance Ranking | RecommendationEngine | matchAndRankArticles |
| FR11 | Personal Collections | CollectionManagementService | createCollection, getCollections |
| FR12 | Saved Articles | CollectionManagementService | saveArticle, removeSavedArticle |

The module also depends on shared authentication and authorization functionality to ensure that personal information is accessed only by authorized readers.

## 8. Quality Requirements Traceability

| Requirement | Quality Attribute | Detailed Design Contribution |
|---|---|---|
| NFR01 | Performance | Focused recommendation processing and repository-based data retrieval. |
| NFR02 | Modifiability | Interchangeable recommendation strategies. |
| NFR03 | Security | Authentication requirements and collection ownership validation. |
| NFR04 | Maintainability | Separation of responsibilities across classes and packages. |
| NFR05 | Usability | Dedicated interfaces for preferences, recommendations and collections. |
| NFR06 | Reliability | Persistent storage through repository classes. |
| NFR07 | Scalability | Separation of scoring algorithms and content retrieval. |
| NFR08 | Testability | Independent testing of business operations and recommendation strategies. |

These mappings describe how the detailed design addresses the quality requirements.

Actual achievement of the quality objectives must be evaluated during implementation and testing.

## 9. Design Pattern Mapping

The Strategy design pattern refines the Recommendation Engine component defined in the SAD.

| Architectural Responsibility | Detailed Design Element | Pattern Role |
|---|---|---|
| Recommendation coordination | RecommendationEngine | Context |
| Relevance scoring contract | RecommendationStrategy | Strategy |
| Multi-criteria scoring | PreferenceBasedStrategy | Concrete Strategy |
| Interest-based scoring | InterestBasedStrategy | Concrete Strategy |

This refinement allows recommendation scoring algorithms to evolve independently of recommendation coordination.

The pattern remains within the Business Logic Layer and preserves the selected architectural style.

## 10. Inter-Module Interface Mapping

The collaboration between the two functional modules is established through IPublishedContent.

| Mapping Level | Representation |
|---|---|
| Conceptual Model | Article and Category relationships with personalization entities. |
| Software Architecture Design | Published content provision through IPublishedContent. |
| Detailed Design | RecommendationEngine and CollectionManagementService depend on IPublishedContent. |
| Planned Implementation | ArticleRepository implements IPublishedContent, while personalization services consume the interface. |

RecommendationEngine uses the interface to retrieve published articles for recommendation processing.

CollectionManagementService uses the interface to verify article eligibility before saving an article.

The additional dependency of CollectionManagementService on IPublishedContent is a detailed design refinement that must also be reflected in the corresponding SAD documentation.

## 11. Detailed Design to Planned Implementation

The detailed design provides the foundation for the object-oriented implementation of the module.

| Detailed Design Element | Planned Implementation |
|---|---|
| Domain Classes | Classes representing business entities and their relationships. |
| Presentation Classes | Components responsible for user interaction and result presentation. |
| Business Services | Classes implementing preference and collection management operations. |
| RecommendationEngine | Class coordinating recommendation generation. |
| RecommendationStrategy | Interface defining the relevance scoring contract. |
| Concrete Strategies | Classes implementing alternative scoring algorithms. |
| Repository Classes | Components responsible for persistent data access. |
| IPublishedContent | Interface supporting controlled inter-module communication. |
| UML Associations | Object references and relationships between entities. |
| UML Generalization | Inheritance between User and Reader. |
| UML Realization | Implementation of interfaces by concrete classes. |
| Operation Specifications | Method signatures, validation rules and expected behavior. |

The implementation must preserve the architectural responsibilities and class relationships established during detailed design.

The final programming language, framework and persistence technology will be confirmed before implementation.

## 12. Model Consistency Verification

| Verification Criterion | Design Status |
|---|---|
| Conceptual entities represented in the detailed model | Addressed |
| Conceptual attributes preserved | Addressed |
| Domain relationships and multiplicities preserved | Addressed |
| SAD components mapped to detailed classes | Addressed |
| Architectural packages identified | Addressed |
| Final domain package organization | Pending system-wide agreement |
| Dynamic architecture messages mapped to operations | Addressed |
| Functional requirements mapped to classes | Addressed |
| Strategy design pattern represented | Addressed |
| Inter-module interface preserved | Addressed |
| Additional collection service dependency reflected in SAD | Pending synchronization |
| Implementation consistency | Pending implementation |

The mapping identifies both completed design decisions and remaining consistency checks.

Final verification must be performed jointly by both team members before implementation.

## 13. Related Design Documents

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Software Architecture Design](../02-SAD/README.md)
- [Static Architecture](../02-SAD/Static-Architecture.md)
- [Dynamic Architecture](../02-SAD/Dynamic-Architecture.md)
- [System Requirements](../02-SAD/System-Requirements.md)
- [Package Structure](Package-Structure.md)
- [Personalization Detailed Design](Personalization-Detailed-Design.md)
- [Personalization Operation Specifications](Personalization-Operation-Specifications.md)
- [Personalization Design Pattern](Personalization-Design-Pattern.md)

## 14. Conclusion

The model mapping establishes traceability between the conceptual, architectural and detailed design phases of the Personalization & Recommendations module.

It demonstrates how business entities, architectural components, functional requirements and quality objectives are represented through detailed classes, interfaces, operations and packages.

The mapping provides a structured foundation for implementation and supports consistency between the two functional modules of THE EDIT.
