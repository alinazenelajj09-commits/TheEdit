# Utility Tree – THE EDIT

## 1. Introduction

The utility tree identifies and prioritizes the quality attributes that influence the architectural design of THE EDIT.

Its purpose is to connect non-functional requirements with concrete quality attribute scenarios and evaluate how the selected architecture supports these requirements.

Each scenario is evaluated according to two criteria:

- Importance: The significance of the scenario for the system and its stakeholders.
- Difficulty: The estimated architectural and implementation effort required to satisfy the scenario.

The following prioritization scale is used:

- H – High
- M – Medium
- L – Low

## 2. Quality Attribute Scenarios

### 2.1 Personalization & Recommendations

**Responsible Team Member:** Meneta Zenelaj

| ID | Quality Attribute | Scenario | Importance | Difficulty |
|---|---|---|---|---|
| QS01 | Performance | Generate personalized recommendations within the defined response time. | H | M |
| QS02 | Modifiability | Modify recommendation rules without changing content management logic. | H | M |

### 2.2 Content Management & Discovery

**Responsible Team Member:** Alina Zenelaj

| ID | Quality Attribute | Scenario | Importance | Difficulty |
|---|---|---|---|---|
| QS03 | Performance | Published article search and filtering return results within two seconds under defined prototype conditions. | H | M |
| QS04 | Maintainability | Modify content validation rules without changing the Recommendation Engine or presentation components. | H | M |

## 3. Utility Tree Structure

- Utility
  - Performance
    - QS01: Personalized recommendation generation (H, M)
    - QS03: Efficient article search and filtering (H, M)
  - Modifiability
    - QS02: Modification of recommendation rules (H, M)
  - Maintainability
    - QS04: Independent modification of content validation rules (H, M)


## 4. Detailed Quality Attribute Scenarios

### 4.1 QS01 – Performance

**Related Requirement:** NFR01 – Performance

**Responsible Module:** Personalization & Recommendations

| Scenario Element | Description |
|---|---|
| Source of Stimulus | Authenticated reader |
| Stimulus | The reader requests personalized article recommendations. |
| Environment | Normal system operation under defined prototype testing conditions. |
| Artifact | Recommendation Engine, Preference Repository, Article Repository, and Recommendation Repository. |
| Response | The system retrieves preferences and published articles, evaluates their relevance, ranks the recommendations, stores the results, and presents them to the reader. |
| Response Measure | Personalized recommendations are displayed within 2 seconds under the agreed prototype testing conditions. |

#### Architectural Support

The Recommendation Engine coordinates recommendation generation within the Business Logic Layer.

Repositories handle data retrieval and persistence, while the IPublishedContent interface provides access to published articles from the Content Management & Discovery module.

This separation allows recommendation processing and data access operations to be evaluated independently.

#### Evaluation Method

The response time will be measured from the reader's recommendation request until the ranked results are displayed.

The dataset size, test environment, and workload must be defined before performance testing.

**Importance:** High

**Difficulty:** Medium

### 4.2 QS02 – Modifiability

**Related Requirement:** NFR02 – Modifiability

**Responsible Module:** Personalization & Recommendations

| Scenario Element | Description |
|---|---|
| Source of Stimulus | Developer |
| Stimulus | A new recommendation rule or relevance scoring criterion is requested. |
| Environment | Development and system maintenance. |
| Artifact | Recommendation Engine and its internal recommendation logic. |
| Response | The recommendation logic is modified without changing article publication or content management logic. |
| Response Measure | No modifications are required to the Content Management & Discovery module or the IPublishedContent interface for changes using existing article attributes. Existing integration tests continue to pass. |

#### Architectural Support

The selected architecture separates recommendation processing from article management responsibilities.

The Recommendation Engine encapsulates matching and ranking logic, while the IPublishedContent interface establishes a defined dependency between the two functional modules.

This structure is intended to reduce the impact of changes to recommendation rules.

#### Evaluation Method

An existing recommendation rule will be modified, for example by changing the relevance assigned to a reader's budget preference.

The affected components will be reviewed, and integration tests will verify that article retrieval and publication continue to function correctly.

**Importance:** High

**Difficulty:** Medium

### 4.3 QS03 – Performance

**Responsible Team Member:** Alina Zenelaj

**Related Requirement:** NFR01 – Performance

| Scenario Element | Description |
|---|---|
| Source | Reader |
| Stimulus | The reader submits a search request or selects filtering criteria. |
| Environment | Normal system operation under defined prototype test conditions. |
| Artifact | Content Discovery UI, Content Discovery Service, Article Repository and Category Repository. |
| Response | The system retrieves matching published articles and displays the results without modifying stored content. |
| Response Measure | Search results are displayed within two seconds. |

**Proposed Test Conditions:**

- A database containing 1,000 articles.
- One active reader performing search and filtering operations.
- Normal local prototype operation.
- Twenty representative search requests.

**Architectural Support:**

The Content Discovery UI forwards search and filtering requests to the Content Discovery Service.

The service retrieves the required information through the Article Repository and Category Repository.

This separation allows retrieval operations to be optimized without directly changing presentation components.

**Importance:** High

Article discovery is a central function of THE EDIT. Slow search operations would negatively affect the reader experience.

**Difficulty:** Medium

Meeting the response-time objective requires efficient retrieval, filtering, and database access.

### 4.4 QS04 – Maintainability

**Responsible Team Member:** Alina Zenelaj

**Related Requirement:** NFR04 – Maintainability

| Scenario Element | Description |
|---|---|
| Source | Developer |
| Stimulus | A new mandatory article validation rule is introduced. |
| Environment | Planned system maintenance. |
| Artifact | Content Validation Service. |
| Response | The validation rule is updated while preserving existing component interfaces and recommendation functionality. |
| Response Measure | The change is completed within four working hours without modifying the Recommendation Engine or presentation components. Existing regression tests must pass. |

**Architectural Support:**

Content validation responsibilities are assigned to the Content Validation Service within the Business Logic Layer.

The separation of validation, publication, and recommendation responsibilities limits the impact of changes across the system.

**Importance:** High

Content requirements may evolve as new editorial standards are introduced.

**Difficulty:** Medium

The change requires modification and testing of business rules while maintaining compatibility with existing operations.

## 5. Architectural Implications

The selected quality attribute scenarios highlight the importance of:

- Efficient retrieval and processing of published articles.
- Separation of business logic from data access responsibilities.
- Clearly defined interfaces between functional modules.
- Encapsulation of recommendation matching and ranking logic.
- Independent testing of recommendation rules.

These architectural decisions are intended to support performance, modifiability, maintainability, and testability.

The actual achievement of these quality objectives must be verified during implementation and testing.

## 6. Conclusion

The utility tree connects the quality requirements of THE EDIT with measurable architectural scenarios.

The four scenarios cover both functional modules and address performance, modifiability, and maintainability.

The selected architecture provides a foundation for achieving these quality objectives. Their achievement will be verified during implementation and testing.

The scenario priorities and proposed evaluation criteria should be reviewed jointly by both team members.
