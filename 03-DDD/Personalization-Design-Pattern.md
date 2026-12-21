
# Design Pattern – Personalization & Recommendations

**Project:** THE EDIT – A Curated Lifestyle Platform for Women  
**Responsible Team Member:** Meneta Zenelaj  
**Design Pattern:** Strategy Pattern  
**Pattern Category:** Behavioral  
**Architectural Layer:** Business Logic Layer  
**Package:** personalization.business

## 1. Introduction

The Strategy design pattern is applied within the Personalization & Recommendations module to support different recommendation scoring algorithms.

Instead of implementing all scoring rules directly inside RecommendationEngine, the calculation logic is separated into interchangeable strategy classes.

This approach allows recommendation algorithms to be modified or extended without restructuring the main recommendation process.

## 2. Design Problem

The platform provides personalized lifestyle content based on individual reader preferences.

Different recommendation approaches may evaluate articles according to:

- Reader interests.
- Article categories.
- Skin type preferences.
- Budget preferences.

Implementing all these approaches directly inside RecommendationEngine would increase class complexity and make future modifications more difficult.

A flexible design is required to separate recommendation processing from the specific algorithm used to calculate relevance scores.

## 3. Selected Design Pattern

The Strategy pattern defines a family of algorithms, encapsulates each algorithm in a separate class and allows them to be used interchangeably through a common interface.

In THE EDIT, RecommendationEngine delegates relevance score calculation to an implementation of RecommendationStrategy.

The engine remains responsible for coordinating the recommendation process, while the selected strategy determines how each article is evaluated.

## 4. Pattern Participants

| Pattern Role | Class or Interface | Responsibility |
|---|---|---|
| Context | RecommendationEngine | Coordinates recommendation generation and delegates score calculation. |
| Strategy | RecommendationStrategy | Defines the common scoring operation. |
| Concrete Strategy | PreferenceBasedStrategy | Evaluates articles using interests, skin type and budget preferences. |
| Concrete Strategy | InterestBasedStrategy | Evaluates articles according to reader interests and article categories. |

## 5. UML Representation

The Strategy pattern is represented within the detailed class diagram of the Personalization & Recommendations module.

![Personalization Class Diagram](/03-DDD/Personalization-Class-Diagram.png)

[View Editable UML Class Diagram](/03-DDD/Personalization-Class-Diagram.drawio)

The relevant UML relationships are:

| Source | Target | Relationship |
|---|---|---|
| RecommendationEngine | RecommendationStrategy | Association |
| PreferenceBasedStrategy | RecommendationStrategy | Realization |
| InterestBasedStrategy | RecommendationStrategy | Realization |

RecommendationEngine maintains a reference to RecommendationStrategy rather than depending directly on a concrete scoring algorithm.

## 6. Strategy Interface

The RecommendationStrategy interface defines the following operation:

`calculateScore(article: Article, preferences: List<Preference>): Double`

### Preconditions

- The supplied article is valid.
- The preference list is valid.
- The information required by the selected scoring algorithm is available.

### Postconditions

- A numerical relevance score is returned.
- The original article remains unchanged.
- Reader preferences remain unchanged.
- The calculation does not directly modify persistent data.

## 7. Concrete Strategies

### 7.1 PreferenceBasedStrategy

PreferenceBasedStrategy evaluates articles using multiple reader preference criteria.

The evaluation considers:

- Interest and category compatibility.
- Skin type compatibility, where applicable.
- Budget compatibility, where applicable.

The proposed default strategy combines these criteria into a relevance score.

This approach supports recommendations that reflect multiple aspects of the reader's preferences.

### 7.2 InterestBasedStrategy

InterestBasedStrategy evaluates articles primarily according to the relationship between reader interests and article categories.

This strategy provides a simpler recommendation approach without considering skin type or budget compatibility.

Both strategies implement the same RecommendationStrategy interface and can therefore be used by RecommendationEngine without changing its main processing logic.

## 8. Strategy Configuration

RecommendationEngine contains the following attribute:

`strategy: RecommendationStrategy`

The active strategy can be configured through:

`setStrategy(strategy: RecommendationStrategy): void`

PreferenceBasedStrategy is proposed as the default implementation.

InterestBasedStrategy provides an alternative scoring approach that can be configured internally by the application.

Strategy selection is an internal design decision and does not require a separate user-facing feature.

## 9. Proposed Scoring Model

For the initial implementation, relevance scores may be normalized to a range between 0 and 100.

### 9.1 Preference-Based Scoring

The following weights are proposed:

| Criterion | Weight |
|---|---|
| Interest and category compatibility | 50% |
| Skin type compatibility | 30% |
| Budget compatibility | 20% |
| Total | 100% |

Each applicable criterion receives a compatibility value between 0 and 1.

The relevance score is calculated using a weighted combination of the applicable criteria.

If a criterion is not relevant to an article, its weight is excluded and the remaining applicable weights are normalized.

### 9.2 Interest-Based Scoring

InterestBasedStrategy considers only interest and category compatibility.

A matching category receives a score of 100, while a non-matching category receives a score of 0.

### 9.3 Illustrative Example

A reader is interested in skincare, has oily skin and prefers affordable products.

| Article | Interest Match | Skin Type Match | Budget Match | Preference-Based Score | Interest-Based Score |
|---|---|---|---|---|---|
| Affordable Skincare for Oily Skin | Yes | Yes | Yes | 100 | 100 |
| Luxury Skincare for Oily Skin | Yes | Yes | No | 80 | 100 |
| Affordable Skincare for Dry Skin | Yes | No | Yes | 70 | 100 |

The example demonstrates how different strategies can produce different relevance scores for the same articles.

The proposed weights are preliminary design decisions and must be reviewed during implementation and testing.

## 10. Execution Flow

The Strategy pattern participates in recommendation generation through the following steps:

1. RecommendationEngine receives a recommendation request.
2. Reader preferences are retrieved from PreferenceRepository.
3. Published articles are retrieved through IPublishedContent.
4. RecommendationEngine invokes matchAndRankArticles.
5. The configured RecommendationStrategy calculates the relevance score of each article.
6. RecommendationEngine creates and ranks Recommendation objects.
7. RecommendationRepository stores the generated recommendations.
8. The ranked results are returned to RecommendationsUI.

The selected strategy is responsible only for score calculation. Retrieval, ranking and persistence remain responsibilities of RecommendationEngine and its collaborating components.

## 11. Alternative Design Approaches

| Approach | Advantages | Limitations |
|---|---|---|
| Direct implementation in RecommendationEngine | Simple initial implementation. | Increases class complexity when additional algorithms are introduced. |
| Conditional scoring logic | Supports multiple scoring approaches within one class. | Requires modification of existing conditional logic when introducing new algorithms. |
| Strategy Pattern | Separates algorithms and supports interchangeable implementations. | Introduces additional classes and requires strategy configuration. |

The Strategy pattern was selected because recommendation scoring is expected to evolve independently of the main recommendation generation process.

## 12. Design Principles

The selected pattern supports the following object-oriented design principles:

| Principle | Application |
|---|---|
| Single Responsibility Principle | RecommendationEngine coordinates processing, while strategy classes calculate relevance scores. |
| Open/Closed Principle | Additional scoring algorithms can be introduced through new strategy implementations. |
| Dependency Inversion Principle | RecommendationEngine depends on the RecommendationStrategy abstraction. |
| Encapsulation | Algorithm-specific calculation logic is contained within individual strategy classes. |
| Polymorphism | Different strategy implementations can be accessed through the same interface. |

## 13. Architectural Consistency

The Strategy pattern is implemented within the Business Logic Layer.

RecommendationEngine and the strategy implementations belong to the personalization.business package.

The pattern does not introduce an additional architectural layer or functional module.

Strategy classes receive article and preference information through operation parameters and do not directly access repositories or the database.

This preserves the separation between presentation, business logic and data access responsibilities.

## 14. Quality Attributes

| Quality Attribute | Expected Contribution |
|---|---|
| Modifiability | Scoring algorithms can be modified independently. |
| Maintainability | Recommendation logic is distributed among focused classes. |
| Extensibility | Additional strategies can be introduced through the common interface. |
| Testability | Individual scoring algorithms can be tested independently. |
| Reusability | Strategy implementations can be reused where compatible scoring behavior is required. |

The expected improvements must be evaluated during implementation and testing.

## 15. Implementation and Verification

During implementation, the following conditions must be verified:

- RecommendationStrategy is defined as a common interface.
- PreferenceBasedStrategy implements the interface.
- InterestBasedStrategy implements the interface.
- RecommendationEngine delegates score calculation to the configured strategy.
- Different strategies can produce different scores for the same input.
- Changing the strategy does not require changes to the Content Management & Discovery module.
- Strategy calculations do not modify original articles or preferences.

These conditions represent planned implementation and verification activities.

## 16. Conclusion

The Strategy design pattern provides a flexible approach to recommendation scoring within THE EDIT.

By separating scoring algorithms from recommendation coordination, the design reduces coupling and supports future modifications.

The pattern is represented in the detailed class diagram and will be reflected in the implementation of the Personalization & Recommendations module.
