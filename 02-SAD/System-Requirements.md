# System Requirements – THE EDIT

## 1. Introduction

This document defines the functional and non-functional requirements of THE EDIT. These requirements provide the foundation for evaluating architectural alternatives and selecting an appropriate software architecture.

The requirements are derived from the identified problem, product objectives, stakeholder expectations and conceptual model.

## 2. Functional Requirements

Functional requirements describe the services and functionality that the system must provide.

### 2.1 Content Management & Discovery

Responsible student: Alina Zenelaj

| ID | Requirement | Description |
|---|---|---|
| FR01 | Article Management | Editors shall be able to create, edit and manage articles. |
| FR02 | Content Categorization | The system shall organize articles into lifestyle categories. |
| FR03 | Content Validation | The system shall validate required article information before publication. |
| FR04 | Content Publication | Editors shall be able to manage article publication status. |
| FR05 | Content Discovery | Readers shall be able to search and filter published articles. |
| FR06 | Content Provision | The module shall provide published articles and their characteristics to the personalization module. |

### 2.2 Personalization & Recommendations

Responsible student: Meneta Zenelaj

| ID | Requirement | Description |
|---|---|---|
| FR07 | Preference Management | Readers shall be able to define and update their interests, skin type and budget preferences. |
| FR08 | Preference Matching | The system shall compare reader preferences with article characteristics. |
| FR09 | Recommendation Generation | The system shall generate personalized recommendations using published articles. |
| FR10 | Relevance Ranking | Recommendations shall be ranked according to their relevance scores. |
| FR11 | Personal Collections | Readers shall be able to create and manage personal collections. |
| FR12 | Saved Articles | Readers shall be able to save and remove articles within their collections. |

### 2.3 Shared Functional Requirements

| ID | Requirement | Description |
|---|---|---|
| FR13 | User Registration | The system shall allow readers to create user accounts. |
| FR14 | Authentication | Registered users shall be able to authenticate securely. |
| FR15 | Authorization | The system shall restrict functionality according to user roles. |

## 3. Non-functional Requirements

Non-functional requirements define the quality attributes and operational expectations of the system.

| ID | Quality Attribute | Requirement | Importance |
|---|---|---|---|
| NFR01 | Performance | Search results and personalized recommendations should be returned within two seconds under the defined prototype test conditions. | High |
| NFR02 | Modifiability | Recommendation rules should be modifiable without changing article publication logic. | High |
| NFR03 | Security | Unauthorized users shall not be able to access or modify private reader preferences and collections. | High |
| NFR04 | Maintainability | Each module should have clearly defined responsibilities and interfaces. | High |
| NFR05 | Usability | Readers should be able to discover and save relevant articles through a clear and consistent interface. | High |
| NFR06 | Reliability | Saved articles and reader preferences shall remain available after logout and subsequent login. | High |
| NFR07 | Scalability | The system should support additional lifestyle categories and an increasing number of articles without major architectural changes. | Medium |
| NFR08 | Testability | Core business rules should be testable independently of the user interface. | High |

## 4. System Constraints

- The system shall consist of two interconnected functional modules.
- Each student shall be responsible for one functional module.
- The implementation shall follow object-oriented programming principles.
- The selected architectural style shall remain consistent throughout SAD, DDD and implementation.
- At least two design patterns shall be represented in the detailed design and implementation.
- The initial system shall remain feasible within the available academic project resources.

## 5. Module Dependencies

The Personalization & Recommendations module requires access to published articles and their characteristics from the Content Management & Discovery module.

The Content Management & Discovery module provides structured content without depending on the internal recommendation algorithm.

The interaction between these modules supports the main objective of reducing information overload and improving content relevance.

## 6. Architectural Implications

The architecture must support:

- Separation of functional responsibilities.
- Clearly defined module interfaces.
- Controlled dependencies between modules.
- Independent modification of business rules.
- Secure and consistent data access.
- Testability of individual system components.

These requirements will be used as evaluation criteria when comparing candidate architectural styles.

## 7. Validation

The requirements and quality targets represent initial design objectives.

Their feasibility and achievement will be evaluated through architectural review, scenario analysis and prototype testing.

