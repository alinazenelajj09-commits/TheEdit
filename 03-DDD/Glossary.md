
# Glossary – THE EDIT

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Team Members:** Alina Zenelaj and Meneta Zenelaj  
**Design Phase:** Detailed Design Document (DDD)  
**Academic Year:** 2026/2027  

---

## 1. Introduction

This glossary defines the main business, architectural and technical terms used throughout the documentation of THE EDIT.

Its purpose is to establish a common terminology between both team members and ensure consistent interpretation of the conceptual model, software architecture, detailed design and implementation.

## 2. Business and Domain Terminology

| Term | Definition |
|---|---|
| THE EDIT | A curated lifestyle platform that provides organized and personalized content for women. |
| Curated Content | Lifestyle information selected, organized and validated by authorized editors. |
| User | A registered individual represented by common identity and profile information. |
| Editor | An authorized user responsible for managing and publishing lifestyle articles. |
| Reader | A user who discovers articles, manages preferences, receives recommendations and organizes saved content. |
| Article | A content entity containing lifestyle information, publication details and personalization attributes. |
| Category | A classification used to organize articles according to their subject or lifestyle area. |
| Preference | Information representing a reader's interests, skin type and budget preferences. |
| Recommendation | An association between a reader and an article, including a calculated relevance score. |
| Collection | A personal group of articles organized by a reader. |
| SavedArticle | An association representing an article saved within a personal collection. |
| Content Discovery | The process of browsing, searching, filtering and viewing published articles. |
| Personalization | The adaptation of article recommendations according to individual reader preferences. |
| Editorial Workflow | The coordinated process of creating, validating, modifying and publishing articles. |
| Content Source | Information identifying the origin or reference of an article. |
| Target Skin Type | An article attribute identifying the skin type for which its content is intended, where applicable. |
| Budget Range | An attribute representing the financial preference of a reader or the intended affordability of article content. |

## 3. Article Lifecycle Terminology

| Term | Definition |
|---|---|
| Draft | An article that has been created but is not publicly available. |
| Under Validation | A temporary processing state in which article information is being checked. |
| Validated | A temporary processing state indicating that the required validation checks have succeeded. |
| Published | An article that has successfully completed publication and is publicly available. |
| Unpublished | A previously published article that has been removed from public availability. |
| Deleted | A lifecycle outcome indicating that an article has been removed according to the applicable deletion policy. |
| Content Validation | The process of checking article information against defined business rules. |
| Publication | The operation that makes a valid article publicly available. |
| Unpublication | The operation that removes a published article from public availability. |
| Publication Date | The date associated with the publication of an article. |
| Publication Status | Information representing the current availability and lifecycle condition of an article. |

Under Validation and Validated represent temporary processing states and do not necessarily require persistent status values.

The final deletion policy must be coordinated between both functional modules.

## 4. Personalization Terminology

| Term | Definition |
|---|---|
| Preference Matching | The comparison of reader preferences with relevant article attributes. |
| Relevance Score | A numerical value representing the degree of compatibility between an article and a reader's preferences. |
| Relevance Ranking | The ordering of recommendations according to their calculated relevance scores. |
| Recommendation Generation | The process of retrieving published articles, evaluating their relevance and producing personalized recommendations. |
| Scoring Criterion | An individual factor used to calculate article relevance. |
| Scoring Weight | A numerical value representing the relative contribution of a scoring criterion. |
| Rule-Based Recommendation | A recommendation approach based on explicitly defined matching and scoring rules. |
| Preference-Based Strategy | A scoring approach that considers interests, skin type and budget preferences where applicable. |
| Interest-Based Strategy | A scoring approach that evaluates compatibility between reader interests and article categories. |
| Article Eligibility | The condition determining whether an article is available for a particular operation, such as saving it into a collection. |
| Collection Ownership | The relationship identifying the reader who owns and is authorized to manage a personal collection. |
| Duplicate Saved Article | An attempt to save the same article more than once within the same collection. |

The proposed recommendation scoring scale ranges from 0 to 100.

The scoring criteria and weights are subject to final team confirmation and implementation testing.

## 5. Software Architecture Terminology

| Term | Definition |
|---|---|
| Software Architecture | The high-level organization of a software system, including its components, responsibilities and relationships. |
| Architectural Style | A set of structural principles and constraints used to organize a software system. |
| Three-Layer Architecture | An architectural style separating presentation, business logic and data access responsibilities. |
| Presentation Layer | The architectural layer responsible for user interaction and presentation of information. |
| Business Logic Layer | The architectural layer responsible for application rules, validation and workflow coordination. |
| Data Access Layer | The architectural layer responsible for retrieving and persisting application information. |
| Functional Module | A subsystem organized around a defined business responsibility. |
| Functional Modularization | The organization of application functionality into modules with distinct business responsibilities. |
| Architectural Component | A structural element responsible for a defined part of the system's functionality. |
| Package | A logical organization of related classes and interfaces. |
| Domain Model | A representation of business entities, attributes and relationships. |
| Shared Component | A component used by both functional modules. |
| Dependency | A relationship in which one software element relies on another. |
| Downward Dependency | Communication from a higher architectural layer to the appropriate lower layer. |
| Internal Collaboration | Communication between components belonging to the same architectural layer. |
| Inter-Module Communication | Interaction between functional modules through defined contracts. |
| Interface Contract | A specification of the operations and expected behavior exposed by an interface. |
| Static Architecture | A representation of the structural organization of system components and their dependencies. |
| Dynamic Architecture | A representation of component interactions during the execution of a system scenario. |
| Architectural Refinement | The elaboration of an architectural component into more detailed design elements. |
| Repository | A component that encapsulates data retrieval and persistence operations. |
| Persistence | The storage of application information beyond the execution of an individual operation or session. |

## 6. Object-Oriented Design and UML Terminology

| Term | Definition |
|---|---|
| Class | A definition of the attributes and operations of a particular type of object. |
| Object | An instance of a class. |
| Attribute | A property representing information maintained by a class or object. |
| Operation | A specification of behavior provided by a class or interface. |
| Method | The implementation of an operation in source code. |
| Interface | A contract defining operations that implementing classes must provide. |
| Encapsulation | The organization of data and behavior within a class while controlling access to its internal details. |
| Abstraction | The representation of essential responsibilities while hiding unnecessary implementation details. |
| Inheritance | A mechanism through which a specialized class inherits characteristics from a more general class. |
| Polymorphism | The ability to use different implementations through a common type or interface. |
| Association | A structural relationship between classes. |
| Directed Association | An association with a specified navigation direction. |
| Generalization | A UML relationship representing specialization and inheritance between classifiers. |
| Realization | A UML relationship indicating that a class implements an interface or specification. |
| Multiplicity | A specification of the number of instances that may participate in a relationship. |
| Class Diagram | A UML diagram representing classes, attributes, operations and structural relationships. |
| Component Diagram | A UML diagram representing software components, interfaces and dependencies. |
| Sequence Diagram | A UML interaction diagram representing messages exchanged between participants over time. |
| Lifeline | A sequence diagram element representing a participant in an interaction. |
| Activation | A sequence diagram element representing a period during which a participant performs behavior. |
| Visibility | The accessibility of a class attribute or operation. |
| Public Operation | An operation accessible to permitted external clients of a class. |
| Private Operation | An operation intended for internal use within its defining class. |

## 7. Design Pattern Terminology

| Term | Definition |
|---|---|
| Design Pattern | A reusable design approach addressing a recurring software design problem. |
| Structural Pattern | A design pattern concerned with the organization and relationships of software elements. |
| Behavioral Pattern | A design pattern concerned with responsibilities, interactions and behavior. |
| Facade Pattern | A structural pattern providing a simplified interface to a subsystem of collaborating components. |
| Strategy Pattern | A behavioral pattern that encapsulates interchangeable algorithms behind a common interface. |
| Client | A component that requests functionality from another component or interface. |
| Facade | A component providing a unified entry point to a subsystem. |
| Subsystem Component | A specialized component responsible for part of a subsystem's functionality. |
| Strategy Context | A component that uses a strategy interface to delegate algorithm-specific behavior. |
| Concrete Strategy | A class implementing a particular algorithm through a strategy interface. |
| Coupling | The degree of dependency between software components. |
| Cohesion | The degree to which the responsibilities within a component are related. |
| Separation of Concerns | The organization of software into elements responsible for distinct concerns. |
| Single Responsibility Principle | The principle that a software component should have one primary reason to change. |
| Open/Closed Principle | The principle that software elements should support extension without unnecessary modification of existing behavior. |
| Dependency Inversion Principle | The principle that high-level and low-level components should depend on suitable abstractions. |

## 8. Content Management Module Components

The Content Management & Discovery module is the responsibility of Alina Zenelaj.

| Component | Definition |
|---|---|
| ArticleManagementUI | Presentation component responsible for editorial article management interactions. |
| ContentDiscoveryUI | Presentation component responsible for reader-oriented article discovery. |
| ContentManagementFacade | Business component coordinating article management, validation and publication services. |
| ArticleManagementService | Business service responsible for article creation, modification, deletion and retrieval. |
| ContentValidationService | Business service responsible for checking article information and category validity. |
| PublicationService | Business service responsible for controlling article publication and unpublication. |
| ContentDiscoveryService | Business service responsible for searching, filtering and retrieving published articles. |
| ArticleRepository | Data access component responsible for article persistence and retrieval. |
| CategoryRepository | Data access component responsible for category retrieval and existence checks. |
| IPublishedContent | Interface providing published articles to authorized application consumers. |

ContentManagementFacade represents the Facade pattern within the Content Management & Discovery module.

ArticleRepository implements IPublishedContent.

## 9. Personalization Module Components

The Personalization & Recommendations module is the responsibility of Meneta Zenelaj.

| Component | Definition |
|---|---|
| PreferenceSettingsUI | Presentation component responsible for displaying and submitting reader preferences. |
| RecommendationsUI | Presentation component responsible for requesting and displaying personalized recommendations. |
| PersonalCollectionsUI | Presentation component responsible for managing personal collections and saved articles. |
| PreferenceManagementService | Business service responsible for retrieving, validating and updating reader preferences. |
| RecommendationEngine | Business component responsible for coordinating recommendation generation, scoring, ranking and persistence. |
| CollectionManagementService | Business service responsible for personal collections, saved articles and ownership validation. |
| RecommendationStrategy | Interface defining the common recommendation scoring operation. |
| PreferenceBasedStrategy | Concrete strategy implementing preference-based article scoring. |
| InterestBasedStrategy | Concrete strategy implementing interest-based article scoring. |
| PreferenceRepository | Data access component responsible for reader preference persistence and retrieval. |
| RecommendationRepository | Data access component responsible for recommendation persistence and retrieval. |
| CollectionRepository | Data access component responsible for personal collection persistence and retrieval. |
| SavedArticleRepository | Data access component responsible for saved article associations. |

RecommendationEngine acts as the context of the Strategy pattern.

RecommendationEngine and CollectionManagementService consume the IPublishedContent interface provided by the Content Management & Discovery module.

## 10. Shared System Components

| Component | Definition |
|---|---|
| Authentication UI | Shared presentation component supporting user authentication interactions. |
| Authentication and Authorization Service | Shared business component responsible for identity verification and access control. |
| UserRepository | Shared data access component responsible for user information persistence and retrieval. |
| Shared Configuration | Application configuration used to initialize and connect system components. |
| THE EDIT Database | Persistent storage supporting the information required by both functional modules. |

Shared components support both modules without constituting a separate functional module.

Their final technical implementation must be consistent with the selected architectural style.

## 11. Security Terminology

| Term | Definition |
|---|---|
| Authentication | The process of verifying the identity of a user. |
| Authorization | The process of determining whether an authenticated user is permitted to perform an operation. |
| User Role | A classification defining a user's permitted responsibilities and operations. |
| Authenticated Session | A mechanism maintaining verified user identity during application interaction. |
| Access Control | Rules and mechanisms restricting access to application resources and operations. |
| Ownership Validation | Verification that a user is authorized to access or modify a resource associated with that user. |
| Unauthorized Access | An attempt to perform an operation without the required identity or permissions. |
| Data Privacy | Protection of private user information against inappropriate access or disclosure. |
| Input Validation | Verification that supplied information satisfies the required format and business constraints. |

## 12. Requirements and Quality Attributes

| Term | Definition |
|---|---|
| Functional Requirement | A specification of functionality that the system must provide. |
| Non-Functional Requirement | A specification of a quality characteristic or constraint that the system must satisfy. |
| Performance | The ability of the system to complete operations within defined resource and response-time conditions. |
| Modifiability | The ability to change software functionality with controlled effort and impact. |
| Maintainability | The ability to understand, correct and maintain software efficiently. |
| Security | The protection of system resources and information against unauthorized access or modification. |
| Usability | The degree to which users can interact with the system effectively and efficiently. |
| Reliability | The ability of the system to perform its required functions consistently under specified conditions. |
| Scalability | The ability of the system to accommodate increasing workloads or information volumes. |
| Testability | The ability to verify software behavior through defined testing procedures. |
| Extensibility | The ability to introduce additional functionality with limited disruption to existing components. |
| Quality Attribute Scenario | A structured description of a situation used to evaluate a software quality objective. |
| Utility Tree | A hierarchical representation of prioritized quality attributes and evaluation scenarios. |
| Trade-off | A compromise between competing design objectives or constraints. |
| Response Measure | A measurable criterion used to evaluate the system's response to a quality attribute scenario. |

## 13. Detailed Design and Testing Terminology

| Term | Definition |
|---|---|
| Operation Specification | A description of an operation's inputs, outputs, conditions, processing logic and exceptional situations. |
| Input Parameter | Information supplied to an operation when it is invoked. |
| Return Value | Information produced and returned by an operation. |
| Precondition | A condition that must hold before an operation can execute successfully. |
| Postcondition | A condition that must hold after successful completion of an operation. |
| Class Invariant | A condition that must remain valid for a class instance at its defined stable boundaries. |
| State | A condition representing the current status or processing situation of an object or component. |
| Transition | A change from one defined state to another. |
| Exceptional Situation | A condition preventing an operation from completing its intended behavior. |
| Pseudocode | A language-independent description of algorithmic or operational logic. |
| Data Integrity | The preservation of accurate and consistent stored information. |
| Transaction | A logical unit of persistence work that must preserve the required consistency conditions. |
| Test Case | A defined scenario containing inputs, execution conditions and expected results. |
| Unit Testing | Testing individual software units in isolation where appropriate. |
| Integration Testing | Testing interactions between collaborating software components. |
| Regression Testing | Repeating relevant tests to identify unintended effects of software changes. |
| Verification | Checking whether a design or implementation satisfies its specified requirements. |
| Model Mapping | The identification of corresponding elements between different software design models. |
| Traceability | The ability to follow relationships between requirements, design elements, implementation and tests. |
| Design Rationale | Documentation explaining design problems, alternatives, selected solutions and trade-offs. |

## 14. Abbreviations

| Abbreviation | Full Form |
|---|---|
| UML | Unified Modeling Language |
| SAD | Software Architecture Design |
| DDD | Detailed Design Document |
| OOP | Object-Oriented Programming |
| UI | User Interface |
| PL | Presentation Layer |
| BLL | Business Logic Layer |
| DAL | Data Access Layer |
| DB | Database |
| FR | Functional Requirement |
| NFR | Non-Functional Requirement |
| QS | Quality Attribute Scenario |
| DD | Design Decision |
| CRUD | Create, Read, Update and Delete |
| SRP | Single Responsibility Principle |
| OCP | Open/Closed Principle |
| DIP | Dependency Inversion Principle |
| SOLID | Single Responsibility, Open/Closed, Liskov Substitution, Interface Segregation and Dependency Inversion principles. |
| H | High |
| M | Medium |
| L | Low |

Within THE EDIT, DDD refers to the Detailed Design Document rather than Domain-Driven Design.

## 15. DeSCRIPTR Terminology

DeSCRIPTR provides a structured description of the behavior and responsibilities of software design elements.

| Element | Description |
|---|---|
| Description | The general purpose and identity of the design element. |
| States | The relevant operational or lifecycle conditions. |
| Collaborations | Other elements involved in fulfilling the defined responsibilities. |
| Responsibilities | The functionality and obligations assigned to the element. |
| Interfaces | The operations and contracts through which the element communicates. |
| Properties | The relevant characteristics and constraints of the element. |
| Transitions | The conditions and events associated with changes between states. |
| Relationships | The structural or behavioral connections with other design elements. |

DeSCRIPTR is used in both the Software Architecture Design and Detailed Design documentation of THE EDIT.

## 16. UML Notation Reference

| Notation | Meaning |
|---|---|
| + | Public visibility |
| - | Private visibility |
| 1 | Exactly one associated instance |
| 0..1 | Zero or one associated instance |
| 0..* | Zero or more associated instances |
| 1..* | One or more associated instances |
| Solid line | Association |
| Solid line with open navigation arrow | Directed association |
| Dashed line with open arrow | Dependency |
| Solid line with hollow triangle | Generalization |
| Dashed line with hollow triangle | Interface realization |
| «interface» | UML interface stereotype |
| List&lt;Article&gt; | A collection of Article objects |
| void | An operation that does not return a value |

These notations support consistent interpretation of the conceptual and detailed class diagrams.

## 17. Terminology Consistency Rules

The following rules apply throughout the project documentation and implementation:

- Domain class names must remain consistent across all design phases.
- Application class names must correspond to the detailed class diagrams.
- Shared entities must not have duplicated and conflicting definitions.
- IPublishedContent must represent the same interface contract in both modules.
- Published and unpublished articles must be distinguished consistently.
- Authentication and authorization must be treated as separate security concepts.
- Facade and Strategy must retain their defined responsibilities.
- Architectural layers must not be confused with functional modules.
- Proposed quality objectives must not be presented as measured results.
- Planned implementation behavior must not be presented as completed functionality.

Any terminology changes introduced during implementation must be reflected in the relevant project documentation.

## 18. Related Documentation

- [Conceptual Model](../01-Conceptual-Model/README.md)
- [Software Architecture Design](../02-SAD/README.md)
- [System Requirements](../02-SAD/System-Requirements.md)
- [Static Architecture](../02-SAD/Static-Architecture.md)
- [Dynamic Architecture](../02-SAD/Dynamic-Architecture.md)
- [Utility Tree](../02-SAD/Utility-Tree.md)
- [Detailed Design Overview](README.md)
- [Package Structure](Package-Structure.md)
- [Design Rationale](Design-Rationale.md)
- [Content Management Detailed Design](Content-Management-Detailed-Design.md)
- [Personalization Detailed Design](Personalization-Detailed-Design.md)

## 19. Conclusion

This glossary establishes a common vocabulary for the design and development of THE EDIT.

Consistent terminology supports communication between both team members, improves documentation clarity and reduces misunderstandings during implementation.

The glossary must remain aligned with the conceptual model, architectural components, detailed class diagrams and final source code throughout the development process.
