# Software Architecture Design (SAD) – THE EDIT

## 1. Introduction

This document provides an overview of the software architecture of THE EDIT, a curated lifestyle platform designed to address information overload and improve access to relevant and personalized content.

The Software Architecture Design establishes the system structure, functional modules, component responsibilities, interactions, and architectural decisions that guide the detailed design and implementation phases.

## 2. Team Members and Modules

| Team Member | Responsible Module |
|---|---|
| Alina Zenelaj | Content Management & Discovery |
| Meneta Zenelaj | Personalization & Recommendations |

Both team members contribute to the shared architectural structure, system integration, authentication, and consistency between the architectural models.

## 3. Selected Architectural Style

THE EDIT adopts a Three-Layer Architecture with Functional Modularization.

The system is organized into three layers:

- Presentation Layer
- Business Logic Layer
- Data Access Layer

Both functional modules are represented across these layers while maintaining clearly defined responsibilities and controlled dependencies.

Communication between layers follows a downward dependency structure. Collaboration between functional modules is established through defined interfaces.

The selected architecture supports separation of concerns, maintainability, modifiability, and independent testing of business logic.

## 4. Architecture Documentation

| Document | Description |
|---|---|
| [Product Overview](Product-Overview.md) | Product vision, objectives, stakeholders, target market, and system scope. |
| [System Requirements](System-Requirements.md) | Functional requirements, non-functional requirements, and system constraints. |
| [Architectural Evaluation](Architectural-Evaluation.md) | Evaluation of architectural alternatives, selection criteria, and architectural rationale. |
| [Static Architecture Model](Static-Architecture.md) | System components, architectural layers, dependencies, and module interfaces. |
| [Dynamic Architecture Model](Dynamic-Architecture.md) | Runtime interaction between architectural components and functional modules. |
| [Content Management DeSCRIPTR](Content-Management-DeSCRIPTR.md) | Architectural specification of the Content Management & Discovery module. |
| [Personalization DeSCRIPTR](Personalization-DeSCRIPTR.md) | Architectural specification of the Personalization & Recommendations module. |
| [Utility Tree](Utility-Tree.md) | Prioritized quality attributes and measurable architectural scenarios for both modules. |
| [Model Mapping](Model-Mapping.md) | Traceability between the conceptual model and the software architecture. |

## 5. Architecture Diagrams

### 5.1 Static Architecture

![Static Architecture Model](Static-Architecture.png)

[Editable Static Architecture Diagram](Static-Architecture.drawio)

### 5.2 Dynamic Architecture

![Dynamic Architecture Model](Dynamic-Architecture.png)

[Editable Dynamic Architecture Diagram](Dynamic-Architecture.drawio)

## 6. Inter-Module Collaboration

The Content Management & Discovery module is responsible for managing, validating, publishing, categorizing, and retrieving lifestyle articles.

The Personalization & Recommendations module manages reader preferences, personalized recommendations, relevance ranking, and personal collections.

The modules collaborate through the IPublishedContent interface, which provides access to published articles required by the Recommendation Engine.

This interaction enables personalized content delivery while preserving the separation of responsibilities between the two functional modules.

## 7. Architectural Quality Objectives

The architectural design addresses the following quality objectives:

- Performance
- Modifiability
- Security
- Maintainability
- Usability
- Reliability
- Scalability
- Testability

The Utility Tree defines prioritized scenarios and measurable objectives for evaluating selected quality attributes.

The achievement of these objectives will be verified during implementation and testing.

## 8. Development Status

The main Software Architecture Design documents have been prepared and integrated into the project repository.

The architecture documentation provides the foundation for the Detailed Design Document (DDD), where architectural components will be refined into packages, classes, interfaces, and operations.

Final consistency checks and team review are required before proceeding to detailed design.

## 9. Conclusion

The Software Architecture Design establishes a structured foundation for the development of THE EDIT.

The selected architecture separates functional responsibilities, defines component interactions, and supports the quality objectives of the system.

The architectural models and specifications guide the subsequent detailed design, implementation, and testing activities.
