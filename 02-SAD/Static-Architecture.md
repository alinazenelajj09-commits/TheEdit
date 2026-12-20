
# Static Architecture Model

## 1. Introduction

The static architecture model of THE EDIT describes the structural organization of the system, its main software components, their responsibilities and dependencies.

The system follows a Three-Layer Architecture combined with functional modularization. This approach separates the user interface, business logic and data access responsibilities while maintaining two distinct functional modules.

## 2. Component Diagram

![Static Architecture Model](Static-Architecture.png)

*Figure 1: Static architecture component diagram of THE EDIT.*

[Editable Draw.io diagram](Static-Architecture.drawio)

## 3. Architectural Layers

### 3.1 Presentation Layer

The Presentation Layer provides the interfaces through which readers and editors interact with the platform. It forwards user requests to the corresponding business logic components.

### 3.2 Business Logic Layer

The Business Logic Layer contains the functional rules and processing logic of the platform, including content management, validation, publication, personalization and recommendation generation.

### 3.3 Data Access Layer

The Data Access Layer manages communication between the business logic components and the database through dedicated repositories.

This separation prevents presentation components from accessing the database directly.

## 4. Functional Modules

### 4.1 Content Management & Discovery

Responsible team member: Alina Zenelaj

This module manages editorial content and enables readers to discover published articles.

| Layer | Component | Responsibility |
|---|---|---|
| Presentation | Article Management UI | Provides an interface for managing articles. |
| Presentation | Content Discovery UI | Enables article browsing, searching and filtering. |
| Business Logic | Article Management Service | Manages article creation and modification. |
| Business Logic | Content Validation Service | Validates article information before publication. |
| Business Logic | Publication Service | Controls article publication status. |
| Business Logic | Content Discovery Service | Processes article search and filtering requests. |
| Data Access | Article Repository | Manages article persistence and retrieval. |
| Data Access | Category Repository | Manages category persistence and retrieval. |

### 4.2 Personalization & Recommendations

Responsible team member: Meneta Zenelaj

This module personalizes the reader experience based on individual preferences and supports personal article collections.

| Layer | Component | Responsibility |
|---|---|---|
| Presentation | Preference Settings UI | Enables readers to manage their preferences. |
| Presentation | Recommendations UI | Displays personalized article recommendations. |
| Presentation | Personal Collections UI | Enables readers to organize saved articles. |
| Business Logic | Preference Management Service | Processes reader preference information. |
| Business Logic | Recommendation Engine | Matches and ranks published articles according to reader preferences. |
| Business Logic | Collection Management Service | Manages personal collections and saved articles. |
| Data Access | Preference Repository | Stores and retrieves reader preferences. |
| Data Access | Recommendation Repository | Manages recommendation data. |
| Data Access | Collection Repository | Manages personal collection data. |
| Data Access | Saved Article Repository | Manages saved article records. |

The relevance scoring logic is treated as an internal responsibility of the Recommendation Engine rather than an independent architectural component.

## 5. Shared Components

Both functional modules use shared authentication and authorization functionality.

| Component | Layer | Responsibility |
|---|---|---|
| Authentication UI | Presentation | Provides registration and login interfaces. |
| Authentication & Authorization Service | Business Logic | Manages user authentication and access permissions. |
| User Repository | Data Access | Stores and retrieves user account information. |

These components support both modules and do not constitute an additional functional module.

## 6. Module Interfaces and Collaboration

The interaction between the two functional modules is supported through the IPublishedContent interface.

| Interface | Provider | Consumer |
|---|---|---|
| IPublishedContent | Article Repository | Recommendation Engine |

The Article Repository provides access to published article information through this interface. The Recommendation Engine requires this information to generate personalized recommendations.

The interface establishes an explicit contract between the modules without requiring the Recommendation Engine to access the database directly.

### Interface Specification

- Interface name: IPublishedContent
- Purpose: Retrieve published articles for recommendation processing.
- Input: Optional article selection criteria.
- Output: A collection of published articles.
- Precondition: Any supplied selection criteria must be valid.
- Postcondition: Only published articles matching the supplied criteria are returned. Stored article data remains unchanged.

## 7. Architectural Dependencies

The architecture follows a downward dependency structure:

- Presentation Layer depends on the Business Logic Layer.
- Business Logic Layer depends on the Data Access Layer.
- Data Access Layer communicates with the database.
- Presentation components do not access repositories or the database directly.
- Cross-module collaboration is performed through defined interfaces.

Dashed arrows represent dependencies between components. The provided and required interface notation represents the contract used for cross-module collaboration.

## 8. Database

THE EDIT uses a shared database for persistent storage of articles, categories, user accounts, preferences, recommendations, collections and saved articles.

Each repository is responsible for accessing its corresponding data. The database represents the persistence infrastructure rather than an additional functional module.

## 9. Architectural Benefits

The proposed architecture supports:

- Separation of concerns.
- Clear distribution of module responsibilities.
- Independent development of functional components.
- Maintainability and testability of business logic.
- Controlled collaboration between modules.
- Future extension of content and personalization functionality.

These benefits represent architectural objectives that will be evaluated during detailed design, implementation and testing.

## 10. Conclusion

The static architecture model establishes the structural foundation of THE EDIT by defining its layers, functional modules, components and interfaces.

It provides a reference for the Dynamic Architecture Model, detailed design and subsequent implementation of the system.
