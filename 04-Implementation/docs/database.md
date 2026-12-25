# Databaza

Skema: [`database/schema.sql`](../database/schema.sql). Të dhënat demonstruese: [`database/seed.sql`](../database/seed.sql). Nëntë klasat e domenit ruhen në nëntë tabela (InnoDB, `utf8mb4`).

```mermaid
erDiagram
    USERS ||--o| EDITORS : "është"
    USERS ||--o| READERS : "është"
    EDITORS ||--o{ ARTICLES : "menaxhon"
    CATEGORIES ||--o{ ARTICLES : "organizon"
    READERS ||--o{ PREFERENCES : "ka"
    CATEGORIES |o--o{ PREFERENCES : "interesi"
    READERS ||--o{ RECOMMENDATIONS : "merr"
    ARTICLES ||--o{ RECOMMENDATIONS : "rekomandohet"
    READERS ||--o{ COLLECTIONS : "zotëron"
    COLLECTIONS ||--o{ SAVED_ARTICLES : "përmban"
    ARTICLES ||--o{ SAVED_ARTICLES : "ruhet"
```

| Tabela | Klasa | Lidhjet dhe rregullat |
|---|---|---|
| `users` | `User` | `email` unik; `role` vetëm `reader` ose `editor` |
| `editors` | `Editor` | FK `(user_id, role)` te `users`; roli gjithmonë `editor` |
| `readers` | `Reader` | FK `(user_id, role)` te `users`; roli gjithmonë `reader` |
| `categories` | `Category` | `name` dhe `slug` unikë |
| `articles` | `Article` | FK te `editors` dhe `categories`; `slug` unik; `status` me gjashtë gjendje |
| `preferences` | `Preference` | Një rresht për çdo interes; `(reader_id, category_id)` unik |
| `recommendations` | `Recommendation` | `(reader_id, article_id)` unik; rezultati nga 0 deri në 100 |
| `collections` | `Collection` | `(reader_id, name)` unik |
| `saved_articles` | `SavedArticle` | `(collection_id, article_id)` unik: i njëjti artikull ruhet një herë për koleksion |

## Vendimet

- **Trashëgimia:** një tabelë për klasë. Kolona `role` dhe FK e përbërë nuk lejojnë që i njëjti përdorues të jetë Editor dhe Reader.
- **Fshirja e përdoruesit** fshin preferencat, rekomandimet dhe koleksionet (`ON DELETE CASCADE`). Editor me artikuj nuk mund të fshihet.
- **Fshirja e koleksionit** fshin lidhjet `saved_articles`, kurrë artikullin.
- **Fshirja e artikullit** është gjendja `deleted`: rreshti mbetet, por nuk shfaqet askund.
- **NULL te preferencat** do të thotë "nuk e ka treguar" dhe nuk hyn në llogaritje.
- **Indekset** `ix_articles_status_date` dhe `ix_articles_status_category_date` ndihmojnë listat dhe filtrat. Kërkimi me fjalë përdor `LIKE` dhe lexon të gjithë artikujt e publikuar.
- **Transaksionet:** publikimi bllokon rreshtin (`SELECT ... FOR UPDATE`) dhe ruan të gjithë hapat, ose asnjërin.

## Të dhënat demonstruese

41 artikuj origjinalë (37 të publikuar, 2 draft, 2 unpublished), 5 kategori, 2 editorë, 2 lexuese dhe 4 koleksione. Drafti *Spring Nails, First Ideas* është qëllimisht i paplotë, për të treguar validimin.
