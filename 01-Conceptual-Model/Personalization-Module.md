# Personalization & Recommendations

**Responsible student:** Meneta Zenelaj

## 1. Problem Definition

Readers often encounter lifestyle content that does not match their individual interests, needs or budget. This makes it difficult to identify relevant information and organize useful articles for future access.

## 2. Module Objective

The objective of this module is to improve content relevance by providing personalized article recommendations based on reader preferences and enabling readers to organize their saved content.

## 3. Module Responsibilities

- Managing reader preferences and interests.
- Considering individual skin types and budget ranges.
- Matching reader preferences with article characteristics.
- Generating personalized article recommendations.
- Ranking recommendations based on relevance.
- Allowing readers to save relevant articles.
- Organizing saved articles into personal collections.

## 4. Main Conceptual Classes

| Class | Responsibility |
|---|---|
| Reader | Represents a user who explores and receives personalized content. |
| Preference | Stores individual interests, skin type and budget preferences. |
| Recommendation | Represents a personalized article suggestion with a relevance score. |
| Collection | Organizes articles saved by a reader. |
| SavedArticle | Represents an article saved within a personal collection. |

## 5. Module Interaction

The Personalization & Recommendations module interacts with the Content Management & Discovery module to access published articles and their characteristics.

Reader preferences are compared with article categories, target skin types and budget ranges to generate relevant recommendations.

The module depends on structured content provided by the Content Management & Discovery module.

## 6. Expected Outcome

The module aims to reduce exposure to irrelevant content, minimize the time spent searching for suitable articles and improve the overall content discovery experience through personalization and personal collections.


