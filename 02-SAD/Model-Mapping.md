# Model Mapping – THE EDIT

## 1. Introduction

Model mapping establishes traceability between the conceptual model, system requirements, and architectural design of THE EDIT.

The purpose of this document is to demonstrate how the domain concepts and functional requirements are represented within the selected Three-Layer Architecture with Functional Modularization.

The mapping also clarifies the distribution of responsibilities between the two functional modules and their architectural components.

## 2. Module Responsibility Mapping

| Team Member | Functional Module | Main Responsibility |
|---|---|---|
| Alina Zenelaj | Content Management & Discovery | Article management, content validation, publication, categorization, search, and filtering. |
| Meneta Zenelaj | Personalization & Recommendations | Reader preferences, personalized recommendations, relevance ranking, personal collections, and saved articles. |

Authentication, authorization, system configuration, and the architectural foundation are shared responsibilities.

## 3. Conceptual Model to Architectural Model

### 3.1 Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

The conceptual entities associated with the Personalization & Recommendations module are mapped to architectural components according to their responsibilities.

| Conceptual Entity | Business Logic Component | Data Access Component | Architectural Responsibility |
|---|---|---|---|
| Reader | Authentication & Authorization Service (shared) | User Repository (shared) | Identification and authorized access to reader-specific functionality. |
| Preference | Preference Management Service, Recommendation Engine | Preference Repository | Management and retrieval of reader preferences for personalization. |
| Recommendation | Recommendation Engine | Recommendation Repository | Generation, ranking, and persistence of personalized recommendations. |
| Collection | Collection Management Service | Collection Repository | Creation, management, and retrieval of personal collections. |
| SavedArticle | Collection Management Service | Saved Article Repository | Management of articles saved within personal collections. |

The Article and Category entities belong to the Content Management & Discovery module but also support personalization through their conceptual relationships.

Published article information is accessed through the IPublishedContent interface rather than through direct access to the database.

### 3.2 Content Management & Discovery
**Responsible Team Member:** Alina Zenelaj

The conceptual entities associated with the Content Management & Discovery module are mapped to architectural components according to their functional responsibilities.

| Conceptual Entity | Business Logic Component | Data Access Component | Architectural Responsibility |
|---|---|---|---|
| Editor | Authentication & Authorization Service (shared) | User Repository (shared) | Identification and authorized access to content management functionality. |
| Article | Article Management Service, Content Validation Service, Publication Service, Content Discovery Service | Article Repository | Creation, modification, validation, publication, retrieval, and discovery of lifestyle articles. |
| Category | Article Management Service, Content Validation Service, Content Discovery Service | Category Repository | Article categorization, category validation, and category-based content discovery. |

The User entity represents the shared conceptual foundation for both Editor and Reader. Authentication and authorization are implemented through shared architectural components.

The Article entity also supports the Personalization & Recommendations module by providing published content through the IPublishedContent interface.

The Category entity establishes a conceptual connection between content organization and reader preferences.

This mapping maintains consistency between the conceptual model and the architectural model while preserving the separation of responsibilities between the two functional modules.


## 4. Functional Requirements to Architectural Components

### 4.1 Personalization & Recommendations

| Requirement ID | Functional Requirement | Architectural Component |
|---|---|---|
| FR07 | Preference Management | Preference Settings UI, Preference Management Service, Preference Repository |
| FR08 | Preference Matching | Recommendation Engine, Preference Repository, IPublishedContent |
| FR09 | Recommendation Generation | Recommendations UI, Recommendation Engine, Recommendation Repository |
| FR10 | Relevance Ranking | Recommendation Engine |
| FR11 | Personal Collections | Personal Collections UI, Collection Management Service, Collection Repository |
| FR12 | Saved Articles | Personal Collections UI, Collection Management Service, Saved Article Repository |

This mapping demonstrates how the functional requirements of the Personalization & Recommendations module are distributed across the Presentation, Business Logic, and Data Access layers.

The Recommendation Engine is responsible for preference matching, relevance scoring, and recommendation ranking.

The Collection Management Service coordinates operations related to personal collections and saved articles.

### 4.2 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

| Requirement ID | Functional Requirement | Architectural Component |
|---|---|---|
| FR01 | Article Management | Article Management UI, Article Management Service, Article Repository |
| FR02 | Content Categorization | Article Management UI, Article Management Service, Category Repository |
| FR03 | Content Validation | Article Management UI, Content Validation Service, Category Repository |
| FR04 | Content Publication | Article Management UI, Publication Service, Article Repository |
| FR05 | Content Discovery | Content Discovery UI, Content Discovery Service, Article Repository, Category Repository |
| FR06 | Content Provision | Article Repository, IPublishedContent |

This mapping demonstrates how the functional requirements of the Content Management & Discovery module are distributed across the Presentation, Business Logic, and Data Access layers.

The Article Management Service coordinates article creation, modification, and categorization, while the Content Validation Service evaluates article information against defined validation rules.

The Publication Service controls article availability, and the Content Discovery Service supports the search and filtering of published articles.

The IPublishedContent interface enables the Personalization & Recommendations module to retrieve published content without directly accessing the database.

### 4.3 Shared Functional Requirements

| Requirement ID | Functional Requirement | Architectural Component |
|---|---|---|
| FR13 | User Registration | Authentication UI, Authentication & Authorization Service, User Repository |
| FR14 | Authentication | Authentication UI, Authentication & Authorization Service, User Repository |
| FR15 | Authorization | Authentication & Authorization Service |

These components provide shared functionality and do not constitute an independent functional module.

## 5. Static to Dynamic Architecture Mapping

The dynamic architecture model demonstrates how components defined in the static architecture collaborate during personalized recommendation generation.

| Static Architecture Component | Dynamic Architecture Responsibility |
|---|---|
| Recommendations UI | Receives the reader's request and displays ranked recommendations. |
| Recommendation Engine | Coordinates recommendation generation, preference matching, relevance scoring, and ranking. |
| Preference Repository | Retrieves the stored preferences of the reader. |
| Article Repository | Provides published articles through the IPublishedContent interface. |
| Recommendation Repository | Stores the generated recommendations. |

The interaction begins when an authenticated reader requests personalized recommendations.

The Recommendation Engine retrieves the reader's preferences and obtains published articles from the Content Management & Discovery module.

The articles are evaluated and ranked according to their relevance to the reader's preferences.

The generated recommendations are stored and returned to the Recommendations UI for presentation.

This interaction demonstrates consistency between the static component structure and the dynamic behavior of the system.

## 6. Architectural Layer Mapping

### 6.1 Personalization & Recommendations

| Architectural Layer | Components | Responsibility |
|---|---|---|
| Presentation Layer | Preference Settings UI, Recommendations UI, Personal Collections UI | User interaction and presentation of personalization functionality. |
| Business Logic Layer | Preference Management Service, Recommendation Engine, Collection Management Service | Execution of personalization rules and coordination of module operations. |
| Data Access Layer | Preference Repository, Recommendation Repository, Collection Repository, Saved Article Repository | Retrieval and persistence of personalization-related data. |

The Presentation Layer communicates with the Business Logic Layer, while the Business Logic Layer accesses data through the Data Access Layer.

The Presentation Layer does not communicate directly with repositories or the database.

### 6.2 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

The architectural layer mapping for this module will be added by the responsible team member.

## 7. Inter-Module Relationship Mapping

The conceptual model establishes relationships between personalization entities and content-related entities.

| Conceptual Relationship | Architectural Representation |
|---|---|
| Article – Recommendation | The Recommendation Engine evaluates published articles obtained through IPublishedContent. |
| Category – Preference | Reader preferences refer to content categories that support preference matching. |
| Article – SavedArticle | Saved article records reference existing articles within personal collections. |
| Reader – Preference | The Preference Management Service manages preferences associated with a reader. |
| Reader – Recommendation | Generated recommendations are associated with the corresponding reader. |
| Reader – Collection | Personal collections are associated with their respective owners. |
| Collection – SavedArticle | The Collection Management Service manages saved article records within collections. |

The IPublishedContent interface represents the architectural collaboration between the Content Management & Discovery and Personalization & Recommendations modules during recommendation generation.

The interface allows the Recommendation Engine to retrieve published articles without accessing the database directly or depending on article publication logic.

Other conceptual relationships represent domain associations and do not necessarily require direct dependencies between architectural components.

## 8. Quality Attribute Mapping

| Scenario ID | Quality Attribute | Supporting Architectural Components |
|---|---|---|
| QS01 | Performance | Recommendation Engine, Preference Repository, Article Repository, Recommendation Repository |
| QS02 | Modifiability | Recommendation Engine, IPublishedContent |

The separation of recommendation logic from content management responsibilities is intended to support independent modifications and testing.

The repository structure provides defined responsibilities for data retrieval and persistence.

The achievement of these quality objectives will be evaluated during implementation and testing.

Additional quality attribute mappings will be integrated after the Content Management & Discovery scenarios are completed.

## 9. Architectural Traceability

The established mappings provide traceability between:

- Conceptual entities and architectural components.
- Functional requirements and component responsibilities.
- Static architecture and dynamic system behavior.
- Functional modules and architectural layers.
- Quality attribute scenarios and architectural decisions.

This traceability supports the identification of inconsistencies and provides a foundation for the subsequent Detailed Design Document.

The detailed mapping of architectural components to implementation classes and packages will be developed during the detailed design phase.

## 10. Conclusion

The model mapping demonstrates how the conceptual structure and functional requirements of THE EDIT are represented within the selected architecture.

The Personalization & Recommendations module is mapped across the Presentation, Business Logic, and Data Access layers, with clearly defined responsibilities and inter-module relationships.

The complete system mapping will be finalized after the integration of the Content Management & Discovery module and a joint review of architectural consistency.
