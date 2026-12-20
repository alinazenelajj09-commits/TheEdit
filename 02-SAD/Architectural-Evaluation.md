# Architectural Alternatives and Evaluation – THE EDIT

## 1. Introduction

The architectural design of THE EDIT is based on the identified problem, functional requirements, quality attributes and project constraints.

The purpose of this evaluation is to identify an architectural style that supports structured content discovery and personalized recommendations while maintaining a feasible level of implementation complexity.

The architectural decision is based on the suitability of each alternative for the specific requirements of THE EDIT rather than on the general popularity of an architectural style.

## 2. Architectural Drivers

The following requirements influence the architectural decision:

- Separation of the two functional modules.
- Controlled communication between modules (FR06, FR08 and FR09).
- Efficient content discovery and recommendation generation (NFR01).
- Independent modification of recommendation rules (NFR02).
- Protection of private reader information (NFR03).
- Maintainability and testability (NFR04 and NFR08).
- Usability and accessibility of relevant content (NFR05).
- Reliable storage of preferences and collections (NFR06).
- Support for future system growth (NFR07).
- Feasibility within the available academic project resources.

## 3. Candidate Architectures

### 3.1 Layered Architecture

Layered Architecture organizes the system into three technical layers:

- Presentation Layer
- Business Logic Layer
- Data Access Layer

Both functional modules operate across these layers.

The Content Management & Discovery module provides published content through a defined business service interface. The Personalization & Recommendations module uses this interface to obtain the information required for recommendation generation.

Advantages:

- Clear separation of technical and functional responsibilities.
- Controlled dependencies between modules.
- Independent testing of business rules.
- Easier maintenance and modification.
- Suitable for the project size and development team.

Limitations:

- Requests must pass through multiple layers.
- Changes affecting complete functionality may require modifications across several layers.
- Poorly defined interfaces may increase coupling.
- Additional layers may introduce processing overhead.

### 3.2 Pipe-and-Filter Architecture

This architecture processes information through a sequence of independent filters.

For THE EDIT, recommendation generation could be divided into article selection, preference matching, relevance scoring and ranking.

Advantages:

- Suitable for sequential recommendation processing.
- Individual processing steps can be modified and tested separately.
- Supports reusable filtering operations.

Limitations:

- Less suitable as the primary structure for interactive article management.
- Additional mechanisms are required for authentication, persistent collections and user interaction.
- Does not naturally represent all system responsibilities as a processing pipeline.

### 3.3 Shared-Data Architecture

This architecture enables components to communicate through a shared data repository.

Both modules could access centralized article, preference and collection data.

Advantages:

- Centralized data management.
- Simplified access to shared information.
- Supports persistent data storage.

Limitations:

- Increased dependency on the shared data structure.
- Database schema changes may affect multiple modules.
- Direct data access may bypass business rules unless additional controls are introduced.
- Independent module modification may become more difficult.

### 3.4 Event-Driven Architecture

This architecture enables components to communicate through events.

For example, publishing an article or updating reader preferences could trigger recommendation updates.

Advantages:

- Reduced direct dependency between event producers and consumers.
- Supports asynchronous processing.
- Provides flexibility for future extensions.

Limitations:

- Additional complexity in event management.
- More difficult debugging and integration testing.
- Potential delays in data consistency.
- Asynchronous communication is not essential for the initial product scope.

## 4. Architectural Evaluation

The alternatives are evaluated using a multi-dimensional ranking approach.

Importance weights:

- High (H) = 3
- Medium (M) = 2
- Low (L) = 1

Suitability scale:

- 0 = Not supported
- 1 = Very poor
- 2 = Poor
- 3 = Acceptable
- 4 = Good
- 5 = Very good

The ratings represent preliminary engineering judgments rather than measured implementation results.

Usability (NFR05) is not scored separately in the architectural evaluation matrix because the current alternatives do not specify sufficiently detailed user interface designs to distinguish their usability reliably.

However, usability remains an important system requirement and will be evaluated through quality attribute scenarios and prototype testing.

### 4.1 Evaluation Matrix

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

### 4.2 Evaluation Method

The weighted total is calculated by multiplying each suitability rating by its importance weight and summing the results.

The normalized score is calculated by dividing the weighted total by the sum of all importance weights.

For example, the weighted total for Layered Architecture is calculated as follows:

(3 x 4) + (3 x 5) + (3 x 4) + (3 x 5) + (3 x 4) + (2 x 3) + (3 x 5) + (3 x 5) = 102

The normalized score is:

102 / 23 = 4.43

| Architecture | Normalized Score |
|---|---:|
| Layered Architecture | 4.43 / 5 |
| Pipe-and-Filter Architecture | 3.61 / 5 |
| Shared-Data Architecture | 3.39 / 5 |
| Event-Driven Architecture | 3.17 / 5 |

### 4.3 Justification of Evaluation Ratings

| Criterion | Evaluation Rationale |
|---|---|
| Performance | Layered, Pipe-and-Filter and Shared-Data can support efficient processing for the expected prototype workload. Event-Driven may introduce additional communication and coordination overhead. |
| Modifiability | Layered Architecture separates business rules from presentation and data access. Pipe-and-Filter allows individual processing steps to be replaced. Shared-Data introduces dependencies on the shared schema. Event-Driven supports independent event consumers but requires stable event contracts. |
| Security | Layered Architecture provides clear boundaries for centralized authorization and validation. The other alternatives also support security but require additional controls adapted to their communication mechanisms. |
| Maintainability | Layered Architecture provides a clear organization of responsibilities. The other alternatives introduce additional challenges related to pipelines, shared data dependencies or event coordination. |
| Reliability | Layered and Shared-Data architectures can support consistent persistent storage through controlled database operations. Pipe-and-Filter and Event-Driven require additional coordination to manage processing failures and consistency. |
| Scalability | Event-Driven provides opportunities for asynchronous processing and independent component scaling. Pipe-and-Filter supports independent processing stages. Layered and Shared-Data provide sufficient growth potential for the initial project scope. |
| Testability | Layered Architecture supports isolated testing of business rules. Pipe-and-Filter supports individual filter testing. Shared-Data and Event-Driven may require additional integration testing. |
| Implementation Feasibility | Layered Architecture is suitable for a two-member development team. Shared-Data is relatively simple to establish, while Pipe-and-Filter and Event-Driven require additional mechanisms to support the complete system. |

These ratings are context-specific engineering judgments. They do not represent universal characteristics or experimentally verified results.

### 4.4 Interpretation

Layered Architecture achieves the highest preliminary evaluation score because it provides a balanced approach to maintainability, modifiability, testability and implementation feasibility.

Pipe-and-Filter Architecture is particularly suitable for recommendation processing but is less suitable as the primary architecture for the complete interactive system.

Shared-Data Architecture simplifies access to persistent information but introduces stronger dependencies on the data structure.

Event-Driven Architecture provides flexibility and scalability but introduces additional complexity that is not justified by the current product requirements.

## 5. Proposed Architectural Decision

Based on the evaluation, a three-layer architecture with two functional modules is proposed for THE EDIT.

The selected approach separates presentation, business logic and data access while maintaining clearly defined functional responsibilities.

### 5.1 Functional Module Allocation

| Module | Responsible Student | Main Responsibility |
|---|---|---|
| Content Management & Discovery | Alina Zenelaj | Article management, categorization, validation, publication and content discovery. |
| Personalization & Recommendations | Meneta Zenelaj | Preference management, recommendation generation, relevance ranking and personal collections. |

Each functional module contains responsibilities within all three architectural layers.

### 5.2 Architectural Layers

| Layer | Responsibility |
|---|---|
| Presentation Layer | Handles user interaction, input and presentation of system results. |
| Business Logic Layer | Implements business rules, content validation, preference matching and recommendation generation. |
| Data Access Layer | Manages persistent data storage and retrieval. |

### 5.3 Dependency Rules

The architecture follows a downward dependency rule.

The Presentation Layer accesses the Business Logic Layer, while the Business Logic Layer accesses the Data Access Layer.

Direct access from the Presentation Layer to the Data Access Layer is prohibited.

Communication between the two functional modules takes place through explicitly defined business service interfaces within the Business Logic Layer, without bypassing the architectural layers.

The Personalization & Recommendations module depends on the published content service provided by the Content Management & Discovery module.

The Content Management & Discovery module does not depend on the internal recommendation algorithm.

### 5.4 Relationship to the Identified Problem

The architecture supports the central product objective by enabling organized lifestyle content to be accessed and transformed into personalized recommendations through controlled module interaction.

Content organization and discovery address the problem of fragmented information, while preference matching and relevance ranking address the problem of irrelevant content.

The separation of these responsibilities supports independent development and future modification of both functional modules.

## 6. Architectural Trade-offs

The proposed architecture prioritizes maintainability, modifiability, testability and implementation feasibility over advanced distributed scalability.

A shared database may be used for persistent storage, but module communication shall primarily occur through defined service interfaces rather than unrestricted access to another module's data.

Sequential filtering and ranking may be implemented within the recommendation business logic without adopting Pipe-and-Filter as the primary system architecture.

The architecture does not automatically guarantee security, performance or reliability. These quality attributes depend on appropriate implementation decisions, validation mechanisms and testing.

## 7. Validation and Review

The architectural decision remains subject to further validation through:

- Static architecture models.
- Dynamic architecture models.
- Module DeSCRIPTR specifications.
- Quality attribute scenarios.
- Architectural review.
- Prototype testing.

The evaluation ratings will be reviewed by both team members before the architecture is finalized.

Any identified architectural limitations will be documented and addressed during subsequent design iterations.

## 8. Conclusion

Layered Architecture is proposed as the primary architectural style for THE EDIT because it provides the most suitable balance between the identified functional requirements, quality attributes and project constraints.

The architecture supports clear module responsibilities, controlled communication, independent modification of business rules and a feasible implementation structure.

The decision is based on the current product scope and preliminary architectural evaluation and will be further validated during the remaining design and implementation phases.

## 9. References

- UBT – Software System Design, Week 6 course material.
- UBT – Software System Design, Week 7: Architectural Design Resolution.
- Project Requirements – Software System Design, 2026.
- THE EDIT – Product Overview.
- THE EDIT – System Requirements.
