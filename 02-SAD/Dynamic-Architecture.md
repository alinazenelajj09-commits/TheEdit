# Dynamic Architecture Model – THE EDIT

## 1. Introduction

The dynamic architecture model describes how the components of THE EDIT interact during the execution of a specific system scenario.

The selected scenario focuses on personalized recommendation generation and demonstrates the collaboration between the Content Management & Discovery module and the Personalization & Recommendations module.

## 2. Sequence Diagram

The following UML sequence diagram illustrates the interactions between the reader, the presentation layer, the business logic layer, and the data access layer.

![Dynamic Architecture Sequence Diagram](./Dynamic-Architecture.png)

[View editable Draw.io diagram](./Dynamic-Architecture.drawio)

## 3. Scenario Description

**Scenario:** Personalized Recommendation Generation

**Primary Actor:** Reader

**Objective:** Generate and display personalized article recommendations based on the reader's preferences.

The scenario begins when an authenticated reader requests personalized recommendations. The system retrieves the reader's preferences and published articles, evaluates their relevance, ranks the selected articles, and stores the generated recommendations before presenting them to the reader.

## 4. Participating Components

| Component | Architectural Layer | Responsibility |
|---|---|---|
| Reader | External Actor | Requests and views personalized recommendations. |
| Recommendations UI | Presentation | Receives the request and displays the results. |
| Recommendation Engine | Business Logic | Coordinates recommendation generation, matching, and ranking. |
| Preference Repository | Data Access | Retrieves the reader's preferences. |
| Article Repository | Data Access | Provides published articles through IPublishedContent. |
| Recommendation Repository | Data Access | Stores generated recommendations. |

## 5. Interaction Flow

The sequence diagram represents the chronological interaction between the participating components during personalized recommendation generation.

| Step | Message | Description |
|---|---|---|
| 1 | requestRecommendations() | The reader requests personalized recommendations through the Recommendations UI. |
| 2 | generateRecommendations(readerId) | The UI forwards the request to the Recommendation Engine. |
| 3 | getPreferences(readerId) | The engine requests the reader's preferences. |
| 4 | readerPreferences | The Preference Repository returns the stored preferences. |
| 5 | getPublishedArticles() | The engine retrieves published articles through the IPublishedContent interface. |
| 6 | publishedArticles | The Article Repository returns the available published articles. |
| 7 | matchAndRankArticles() | The engine evaluates article relevance and ranks the recommendations. |
| 8 | saveRecommendations(readerId, recommendations) | The generated recommendations are submitted for storage. |
| 9 | confirmation | The Recommendation Repository confirms successful storage. |
| 10 | rankedRecommendations | The engine returns the ranked recommendations to the UI. |
| 11 | displayRecommendations() | The UI presents the personalized recommendations to the reader. |

Solid arrows represent operation calls, while dashed arrows represent return messages. Activation bars indicate the periods during which components execute their responsibilities.

The self-message within the Recommendation Engine represents internal matching and ranking logic.

## 6. Preconditions and Postconditions

### 6.1 Preconditions

- The reader is authenticated and authorized to access personalized recommendations.
- The reader has stored preferences.
- Published articles are available for recommendation processing.
- The required repositories are accessible.

### 6.2 Postconditions

- Published articles have been evaluated against the reader's preferences.
- Recommendations have been ranked according to their relevance.
- Generated recommendations have been stored successfully.
- The ranked results have been displayed to the reader.
- The original article and preference data remain unchanged.

These conditions describe the successful execution scenario. Alternative flows, such as missing preferences or unavailable articles, are not represented in the current diagram.

## 7. Inter-Module Collaboration

The dynamic architecture model demonstrates the interaction between the two functional modules of THE EDIT.

| Module | Role in the Scenario |
|---|---|
| Content Management & Discovery | Provides published articles through the Article Repository. |
| Personalization & Recommendations | Retrieves preferences, evaluates article relevance, generates recommendations, and presents the results. |

The collaboration is established through the IPublishedContent interface, which is provided by the Article Repository and required by the Recommendation Engine.

This interface allows the personalization module to retrieve published content without directly accessing the database or depending on the internal content management logic.

## 8. Architectural Consistency

The sequence diagram follows the selected three-layer architecture with functional modularization.

- The Presentation Layer communicates with the Business Logic Layer.
- The Business Logic Layer coordinates the recommendation process and communicates with the Data Access Layer.
- The Data Access Layer is responsible for retrieving and storing persistent data.
- Cross-module communication occurs through the defined IPublishedContent interface.

The Recommendation Engine contains the matching and ranking logic, maintaining a separation between business rules and data persistence.

Database operations are abstracted through repositories and are therefore not represented as separate interactions in this sequence diagram.

This structure supports separation of concerns, modularity, maintainability, and testability.

## 9. Conclusion

The dynamic architecture model illustrates how the architectural components of THE EDIT collaborate during personalized recommendation generation.

The sequence diagram connects the static architectural structure with the runtime behavior of the system and demonstrates the interaction between the two functional modules through a defined interface.

The model provides a foundation for the subsequent Detailed Design Document (DDD) and system implementation.
