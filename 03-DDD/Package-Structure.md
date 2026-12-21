# Package Structure – THE EDIT

## 1. Introduction

The package structure defines the organization of software components within THE EDIT. It follows the architectural decisions established during the Software Architecture Design phase.

The system is organized into two functional modules supported by shared technical components.

## 2. Package Organization

The proposed package structure is:

```text
theedit/
├── content/
│   ├── presentation/
│   ├── business/
│   └── data/
│
├── personalization/
│   ├── presentation/
│   ├── business/
│   └── data/
│
└── shared/
    ├── presentation/
    ├── business/
    ├── data/
    └── configuration/
```

The package structure is independent of a specific implementation framework.

## 3. Content Management & Discovery

Responsible team member: Alina Zenelaj

| Package | Responsibility |
|---|---|
| content.presentation | Article management and content discovery interfaces |
| content.business | Article management, validation, publication, search and filtering |
| content.data | Article and category persistence and published content provision |

## 4. Personalization & Recommendations

Responsible team member: Meneta Zenelaj

| Package | Responsibility |
|---|---|
| personalization.presentation | Preference settings, recommendations and personal collection interfaces |
| personalization.business | Preference management, recommendation generation, relevance ranking and collection management |
| personalization.data | Persistence of preferences, recommendations, collections and saved articles |

## 5. Shared Packages

| Package | Responsibility |
|---|---|
| shared.presentation | Authentication interface |
| shared.business | Authentication and authorization logic |
| shared.data | User persistence |
| shared.configuration | Common system configuration |

The shared packages provide supporting technical functionality and do not represent an additional functional module.

## 6. Package Dependencies

The package structure follows the downward dependency principle established in the architectural model.

- Presentation packages depend on the corresponding business packages.
- Business packages depend on the required data access packages.
- Data access packages communicate with the persistence infrastructure.
- Presentation packages do not directly access repositories or the database.
- Data access packages do not depend on presentation or business packages.

## 7. Inter-Module Communication

Communication between the two functional modules is supported by the IPublishedContent interface.

The interface belongs to the content.data package and is implemented by the Article Repository.

The Recommendation Engine within personalization.business uses this interface to retrieve published articles without directly accessing the database.

This dependency preserves the architectural separation between the business logic and data access layers.

## 8. Package Mapping

| Architectural Component | Design Package |
|---|---|
| Article Management UI | content.presentation |
| Content Discovery UI | content.presentation |
| Article Management Service | content.business |
| Content Validation Service | content.business |
| Publication Service | content.business |
| Content Discovery Service | content.business |
| Article Repository | content.data |
| Category Repository | content.data |
| IPublishedContent | content.data |
| Preference Settings UI | personalization.presentation |
| Recommendations UI | personalization.presentation |
| Personal Collections UI | personalization.presentation |
| Preference Management Service | personalization.business |
| Recommendation Engine | personalization.business |
| Collection Management Service | personalization.business |
| Preference Repository | personalization.data |
| Recommendation Repository | personalization.data |
| Collection Repository | personalization.data |
| Saved Article Repository | personalization.data |
| Authentication UI | shared.presentation |
| Authentication and Authorization Service | shared.business |
| User Repository | shared.data |

## 9. Design Rationale

The selected package organization combines functional modularization with layered architecture.

Organizing packages by functional responsibility allows each team member to develop and maintain their assigned module while preserving common architectural principles.

The separation of presentation, business logic and data access supports maintainability, testability and controlled dependencies.

## 10. Conclusion

The proposed package structure establishes a consistent foundation for the detailed class design and subsequent implementation of THE EDIT.

Additional classes and interfaces will be specified during the detailed design of each functional module.
