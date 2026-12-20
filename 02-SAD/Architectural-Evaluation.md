# Architectural Alternatives and Evaluation – THE EDIT

## 1. Introduction

The architectural design of THE EDIT is based on the problem definition, conceptual model, system requirements and project constraints.

The purpose of this document is to compare different architectural styles and identify the most suitable architecture for a platform that combines structured lifestyle content with personalized recommendations.

## 2. Architectural Drivers

The architectural decision is influenced by the following requirements:

- Separation of the two functional modules.
- Communication between modules (FR06, FR08 and FR09).
- Efficient search and recommendation generation (NFR01).
- Independent modification of recommendation rules (NFR02).
- Protection of private reader information (NFR03).
- Maintainability of system components (NFR04).
- Usability of the platform (NFR05).
- Reliable storage of preferences and collections (NFR06).
- Support for future system growth (NFR07).
- Independent testing of business rules (NFR08).
- Feasibility within the available project resources.

## 3. Architectural Alternatives

### 3.1 Layered Architecture

Layered Architecture separates the system into three technical layers:

- Presentation Layer
- Business Logic Layer
- Data Access Layer

Both functional modules are represented within these layers.

In THE EDIT, article management, content validation, preference matching and recommendation generation are handled by the Business Logic Layer, while persistent data operations are handled by the Data Access Layer.

Advantages:

- Clear separation of responsibilities.
- Easier maintenance and modification.
- Independent testing of business rules.
- Controlled access to persistent data.
- Suitable for the size of the development team.

Limitations:

- Communication between layers may introduce processing overhead.
- Some functional changes may affect multiple layers.
- Poorly defined interfaces may increase dependencies between components.

### 3.2 Pipe-and-Filter Architecture

Pipe-and-Filter Architecture organizes data processing into a sequence of independent processing steps.

In THE EDIT, this approach could be used for recommendation generation through article selection, preference matching, relevance scoring and ranking.

Advantages:

- Suitable for sequential data processing.
- Individual processing steps can be modified independently.
- Supports reusable and testable filters.

Limitations:

- Less suitable for interactive article management.
- Requires additional mechanisms for authentication and persistent data management.
- Does not naturally represent all responsibilities of the platform.

### 3.3 Shared-Data Architecture

Shared-Data Architecture enables system components to exchange information through a common data repository.

In THE EDIT, both modules could access centralized article, category, preference and collection data.

Advantages:

- Centralized data management.
- Simplified access to shared information.
- Supports persistent storage.

Limitations:

- Increased dependency on the shared data structure.
- Database changes may affect multiple components.
- Direct access to shared data may bypass business rules.
- Independent modification of modules may become more difficult.

### 3.4 Event-Driven Architecture

Event-Driven Architecture enables components to communicate through events.

For example, publishing a new article or updating reader preferences could trigger the generation of updated recommendations.

Advantages:

- Reduced direct coupling between event producers and consumers.
- Supports asynchronous processing.
- Provides opportunities for future system extensions.

Limitations:

- Additional complexity in event handling.
- More difficult debugging and integration testing.
- Potential delays in data consistency.
- Asynchronous communication is not essential for the initial version of THE EDIT.

## 4. Architectural Evaluation

The architectural alternatives are compared using a weighted evaluation matrix.

The evaluation considers the quality attributes defined in the system requirements and the feasibility of implementing each alternative within the available project resources.

### 4.1 Evaluation Criteria

Importance weights:

- High (H) = 3
- Medium (M) = 2
- Low (L) = 1

Suitability ratings:

- 0 = Not supported
- 1 = Very poor
- 2 = Poor
- 3 = Acceptable
- 4 = Good
- 5 = Very good

The ratings represent preliminary engineering judgments based on the current project scope. They are not measured implementation results.

Usability (NFR05) is not evaluated separately in the matrix because the architectural alternatives do not yet provide sufficiently detailed user interface designs for a reliable comparison. This requirement will be evaluated through usability scenarios and prototype testing.

### 4.2 Evaluation Matrix

| Criterion | Weight | Layered | Pipe-and-Filter | Shared-Data | Event-Driven |
|---|---:|---:|---:|---:|---:|
| Performance (NFR01) | 3 | 4 | 4 | 4 | 3 |
| Modifiability (NFR02) | 3 | 5 | 5 | 3 | 4 |
| Security (NFR03) | 3 | 4 | 3 | 3 | 3 |
| Maintainability (NFR04) | 3 | 5 | 3 | 3 | 3 |
| Reliability (NFR06) | 3 | 4 | 3 | 4 | 3 |
| Scalability (NFR07) | 2 | 3 | 4 | 3 | 5 |
| Testability (NFR08) | 3 | 5 | 4 | 3 | 3 |
| Implementation Feasibility | 3 | 5 | 3 | 4 | 2 |
| Weighted Total | 23 | 102 | 83 | 78 | 73 |

### 4.3 Evaluation Method

The weighted total is calculated by multiplying each suitability rating by its corresponding importance weight and summing the results.

For Layered Architecture:

(3 x 4) + (3 x 5) + (3 x 4) + (3 x 5) + (3 x 4) + (2 x 3) + (3 x 5) + (3 x 5) = 102

The normalized score is calculated by dividing the weighted total by the sum of the importance weights.

| Architecture | Weighted Total | Normalized Score |
|---|---:|---:|
| Layered Architecture | 102 | 4.43 / 5 |
| Pipe-and-Filter Architecture | 83 | 3.61 / 5 |
| Shared-Data Architecture | 78 | 3.39 / 5 |
| Event-Driven Architecture | 73 | 3.17 / 5 |

### 4.4 Evaluation Rationale

| Criterion | Rationale |
|---|---|
| Performance | Layered, Pipe-and-Filter and Shared-Data are expected to support the initial prototype workload. Event-Driven may introduce additional coordination overhead. |
| Modifiability | Layered Architecture separates business rules from presentation and data access. Pipe-and-Filter allows individual processing steps to be modified independently. Shared-Data introduces schema dependencies, while Event-Driven requires stable event contracts. |
| Security | Layered Architecture provides a clear location for authorization and validation rules. All alternatives require appropriate security mechanisms. |
| Maintainability | Layered Architecture provides a clear organization of technical responsibilities. The other alternatives may introduce additional pipeline, database or event coordination dependencies. |
| Reliability | Layered and Shared-Data can support consistent persistent storage. Pipe-and-Filter and Event-Driven require additional mechanisms to handle processing failures and data consistency. |
| Scalability | Event-Driven provides opportunities for asynchronous processing and future component scaling. Pipe-and-Filter supports independent processing stages. |
| Testability | Layered Architecture supports isolated testing of business rules, while Pipe-and-Filter supports individual filter testing. Shared-Data and Event-Driven may require more extensive integration testing. |
| Implementation Feasibility | Layered Architecture provides a manageable structure for a two-member development team. Event-Driven introduces additional implementation complexity that is not required by the initial product scope. |

The ratings are specific to THE EDIT and its current requirements. They do not imply that one architectural style is universally better than another.

### 4.5 Evaluation Results

Layered Architecture achieves the highest preliminary evaluation score.

Its main advantages for THE EDIT are the separation of responsibilities, maintainability, testability and implementation feasibility.

Pipe-and-Filter is particularly suitable for recommendation processing but is less appropriate as the primary architecture for the entire interactive platform.

Shared-Data simplifies information access but increases dependency on the shared data structure.

Event-Driven provides opportunities for future scalability but introduces complexity that is not justified by the initial system requirements.

## 5. Proposed Architectural Decision

Based on the preliminary evaluation, a three-layer architecture with two functional modules is proposed for THE EDIT.

The architecture separates technical responsibilities while preserving the functional responsibilities of each module.

### 5.1 Functional Modules

| Module | Responsible Student | Responsibility |
|---|---|---|
| Content Management & Discovery | Alina Zenelaj | Article management, categorization, validation, publication, search and filtering. |
| Personalization & Recommendations | Meneta Zenelaj | Preference management, recommendation generation, relevance ranking and personal collections. |

Authentication and system configuration are shared responsibilities and are not considered separate functional modules.

### 5.2 Architectural Layers

| Layer | Content Management & Discovery | Personalization & Recommendations |
|---|---|---|
| Presentation Layer | Article management interface, article browsing, search and filtering. | Preference settings, personalized recommendations and personal collections. |
| Business Logic Layer | Article management, content validation, publication rules and content discovery. | Preference management, preference matching, relevance scoring and collection management. |
| Data Access Layer | Storage and retrieval of articles and categories. | Storage and retrieval of preferences, recommendations and collections. |

### 5.3 Dependency Rules

The architecture follows a downward dependency rule:

- The Presentation Layer communicates with the Business Logic Layer.
- The Business Logic Layer communicates with the Data Access Layer.
- The Presentation Layer must not directly access the Data Access Layer.
- Lower layers must not depend on higher layers.

The interaction between functional modules must respect these dependency rules.

The exact placement of provided and required module interfaces will be defined in the static architecture model and verified against the project requirements.

### 5.4 Module Interaction

The Content Management & Discovery module provides structured information about published articles.

The Personalization & Recommendations module requires this information to compare article characteristics with reader preferences.

The recommendation process considers:

- Article category.
- Reader interests.
- Target skin type, where applicable.
- Budget range, where applicable.

Articles are evaluated according to their relevance to the reader and presented as personalized recommendations.

The Content Management & Discovery module does not depend on the internal recommendation algorithm.

### 5.5 Relationship to the Problem Definition

The proposed architecture supports the main objective of THE EDIT through two complementary functional modules.

Content Management & Discovery addresses fragmented and unorganized lifestyle information by providing centralized and structured content.

Personalization & Recommendations addresses irrelevant information by matching article characteristics with individual reader preferences.

The interaction between these modules is intended to reduce information overload and simplify access to relevant lifestyle content.

## 6. Architectural Trade-offs

The proposed architecture prioritizes maintainability, modifiability, testability and implementation feasibility over advanced distributed scalability.

A shared database may be used for persistent storage. However, data access must be controlled through the defined architectural responsibilities.

Sequential filtering and ranking may be implemented within the recommendation business logic without adopting Pipe-and-Filter as the primary architectural style.

The architecture itself does not guarantee performance, security or reliability. These quality attributes depend on implementation decisions and must be evaluated through testing.

## 7. Validation and Review

The proposed architectural decision will be reviewed through:

- Static architecture models.
- Dynamic architecture models.
- Module DeSCRIPTR specifications.
- Quality attribute scenarios.
- Utility Tree analysis.
- Prototype testing.

The evaluation criteria and ratings must be reviewed by both team members.

If subsequent analysis identifies limitations or inconsistencies, the architectural design will be revised before implementation.

## 8. Conclusion

Layered Architecture is proposed as the primary architectural style for THE EDIT because it provides a suitable balance between the functional requirements, quality attributes and available project resources.

It supports the separation of technical responsibilities and provides a structured foundation for the development of both functional modules.

The final architectural decision will be confirmed after reviewing the architectural models and quality attribute scenarios.




