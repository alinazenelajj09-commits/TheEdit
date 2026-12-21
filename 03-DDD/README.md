# Detailed Design Document (DDD) – THE EDIT

## 1. Introduction

The Detailed Design Document describes the internal structure and technical design of THE EDIT, a curated lifestyle platform that provides relevant and personalized content.

This phase builds upon the Conceptual Model and the Software Architecture Design (SAD), refining architectural components into packages, classes, interfaces, methods, and their relationships.

## 2. Design Objectives

The main objectives of the detailed design are:

- Maintain consistency with the conceptual and architectural models.
- Define clear class responsibilities and interactions.
- Apply object-oriented design principles.
- Maintain separation between functional modules and architectural layers.
- Apply suitable design patterns.
- Establish a structured foundation for implementation and testing.

## 3. Team Members and Responsibilities

| Team Member | Responsible Module |
|---|---|
| Alina Zenelaj | Content Management & Discovery |
| Meneta Zenelaj | Personalization & Recommendations |

Each team member is responsible for the detailed design of their assigned functional module.

Both team members contribute to the shared package structure, authentication, system integration, and consistency between design models.

## 4. Architectural Foundation

The detailed design follows the Three-Layer Architecture with Functional Modularization established during the SAD phase.

The system maintains three architectural layers:

- Presentation Layer
- Business Logic Layer
- Data Access Layer

Dependencies follow a downward structure between architectural layers.

Collaboration between the functional modules is maintained through defined interfaces, including the IPublishedContent interface.

## 5. Detailed Design Structure

The detailed design documentation will include:

- System Package Structure
- UML Class Diagrams
- Detailed Module DeSCRIPTR Specifications
- Operation Specifications
- Preconditions and Postconditions
- Design Patterns
- Mapping Between Models
- Design Rationale
- Technical Glossary

## 6. Related Documentation

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Software Architecture Design](../02-SAD/README.md)
  
## 7. Development Status

The detailed design phase is currently in progress.

The classes, interfaces, operations, and design patterns will be developed and reviewed before proceeding to implementation.

## 8. Conclusion

The Detailed Design Document establishes the connection between software architecture and implementation.

It provides a technical foundation for developing a modular, maintainable, and consistent software system.
