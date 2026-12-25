# Udhëzues për mbrojtjen

Lexojeni së bashku, pastaj secila mëson pjesën e vet. Hapni skedarin e përmendur ndërsa lexoni. Mos mësoni përmendsh: shpjegojeni me fjalët tuaja.

## 1. Projekti në një minutë

**Çfarë bën.** THE EDIT është revistë online për gra: beauty, skincare, fashion, wellness dhe lifestyle. Editoret publikojnë artikuj. Lexuesja tregon çfarë i pëlqen dhe merr artikuj të renditur për të.

**Çfarë problemi zgjidh.** Në internet ka shumë përmbajtje të shpërndarë dhe jo gjithmonë të kontrolluar. Këtu çdo artikull validohet para publikimit dhe lexuesja sheh së pari atë që i përshtatet.

**Nuk është dyqan online.** Nuk ka shportë, pagesa ose AI. Rekomandimi është formulë e qartë.

## 2. Idetë e përbashkëta

| Ideja | Shpjegimi i thjeshtë | Ku shihet |
|---|---|---|
| Tri shtresa | UI shfaq, biznesi vendos, data ruan. Ndryshimi në njërën nuk i prish të tjerat | `presentation`, `business`, `data` |
| Dy module | Një merret me përmbajtjen, tjetri me lexuesen | `content`, `personalization` |
| Lidhja mes moduleve | Meneta kërkon vetëm "artikujt e publikuar" përmes një kontrate | `IPublishedContent.php` |
| Autentikimi i përbashkët | Të dy modulet duhet ta dinë kush është përdoruesja, prandaj nuk i takon vetëm njërit | `shared/business` |
| Trashëgimia | `Editor` dhe `Reader` janë `User`; emri, email-i dhe fjalëkalimi shkruhen një herë | `User.php`, `Editor.php`, `Reader.php` |
| Enkapsulimi | Vetitë janë `private`. Gjendja e artikullit ndryshon vetëm me `transitionTo()` | `Article.php` |
| Polimorfizmi | `getRole()` dhe `getPublicName()` japin përgjigje tjetër për Editor dhe Reader; `calculateScore()` tjetër për çdo strategji | `User.php`, `RecommendationStrategy.php` |
| Ndërfaqet | Kontratë pa kod: thotë çfarë, jo si | `IPublishedContent`, `RecommendationStrategy`, `SessionStore` |
| Dependency injection | Klasa nuk i krijon vetë ndihmëset; ia japim në konstruktor. Në teste i japim zëvendësime | `ComponentFactory.php` |
| Databaza | Nëntë tabela për nëntë klasa, me çelësa unikë dhe FK | [database.md](database.md) |

## 3. Alina: Content Management & Discovery

**Fjalia ime:** "Unë merrem me artikullin, nga drafti deri te faqja publike."

| Skedari | Çfarë bën |
|---|---|
| `ArticleManagementUI` | Faqet e editores |
| `ContentManagementFacade` | Hyrja e vetme për punën me artikuj (Facade) |
| `ContentValidationService` | Gjashtë rregulla; `check()` i liston të gjitha |
| `PublicationService` | Kalon artikullin nga një gjendje te tjetra |
| `ArticleManagementService` | Krijon, ndryshon, fshin, gjen |
| `ContentDiscoveryService`, `ContentDiscoveryUI` | Kërkimi, filtrat, faqja e artikullit |
| `ArticleRepository` | SQL; zbaton `IPublishedContent` |

**Si funksionon Facade.** Si recepsioni në hotel: ti thua "publikoje", ajo thërret shërbimet me rend. Hap `publishArticle()` dhe trego pesë rreshtat: leja dhe pronësia, fillimi i validimit, rregullat, konfirmimi, publikimi.

**Si funksionon validimi.** Çdo rregull është një `ValidationCheck` me emër, rezultat dhe mesazh. Një rregull i ri është edhe një element në listë; faqja e shfaq vetë.

**Gjendjet.** Draft, Under Validation, Validated, Published, Unpublished, Deleted. Published nuk mund të fshihet drejtpërdrejt: së pari Unpublish. Lista e kalimeve është te `ArticleStatus::nextStates()`.

**Pyetje të mundshme**

- *Pse Facade dhe jo thirrje direkte nga UI?* Që rendi dhe kontrolli i lejes të jenë në një vend dhe UI të mos i harrojë.
- *Çfarë ndodh kur validimi dështon?* Transaksioni bën rollback dhe artikulli kthehet Draft ose Unpublished.
- *Çfarë ndodh nëse dy veta e publikojnë njëkohësisht?* `findForUpdate` e bllokon rreshtin; e dyta merr "already published".
- *A mund një editore tjetër ta ndryshojë artikullin tënd?* Jo. `getArticle()` te facade kontrollon `isOwnedBy()`.
- *Si mbrohesh nga SQL injection?* Vlerat shkojnë si parametra te prepared statement, kurrë të ngjitura në SQL.
- *Pse fshirja nuk e heq rreshtin?* `Deleted` është gjendje në DDD; ruan lidhjet dhe nuk shfaqet askund.
- *Si do të shtoje një rregull validimi?* Një `ValidationCheck` i ri te `check()`. Ky është QS04.

## 4. Meneta: Personalization & Recommendations

**Fjalia ime:** "Unë merrem me lexuesen: çfarë i pëlqen, çfarë i rekomandojmë dhe çfarë ruan."

| Skedari | Çfarë bën |
|---|---|
| `PreferenceSettingsUI`, `PreferenceManagementService` | Tri pyetjet dhe ruajtja e preferencave |
| `RecommendationEngine` | Ngarkon, pikëzon, rendit, ruan (context i Strategy) |
| `RecommendationStrategy` | Kontrata: `calculateScore()` |
| `PreferenceBasedStrategy` | 50 interesi, 30 lëkura, 20 buxheti |
| `InterestBasedStrategy` | 100 ose 0, vetëm sipas interesit |
| `CollectionManagementService`, `PersonalCollectionsUI` | Koleksionet dhe artikujt e ruajtur |

**Si funksionon Strategy.** Si zgjedhja e rrugës në hartë: qëllimi është i njëjtë, mënyra ndryshon. Engine thotë "llogarit" dhe nuk e di cila strategji përgjigjet.

**Si llogaritet rezultati, me shembull.** Amelia ka skincare, lëkurë të thatë, buxhet mesatar.

- Artikull skincare, për lëkurë të thatë, buxhet luksoz: 50 + 30 nga 100 = **80**.
- Artikull beauty pa lloj lëkure, buxhet i ndryshëm: lëkura nuk vlen, prandaj 50 nga 70 = **71**.

Lëkura nuk vlen për një fustan, prandaj nuk duhet t'ia ulë rezultatin.

**Si mbrohen koleksionet.** Id-ja e lexueses vjen nga sesioni. Pastaj `isOwnedBy()` kontrollon koleksionin. Edhe nëse dikush e ndryshon numrin në adresë, merr faqen 403.

**Pyetje të mundshme**

- *A është kjo AI?* Jo. Është formulë me pesha dhe rezultati është gjithmonë i njëjtë për të njëjtat të dhëna.
- *Pse Strategy dhe jo `if`?* Algoritmi i ri shtohet si klasë, pa prekur engine ose modulin e Alinës. Ky është QS02.
- *Kur dy artikuj kanë rezultat të njëjtë?* Del i pari më i riu, pastaj ai me id më të madhe.
- *Çfarë ndodh kur një artikull bëhet Unpublished?* `IPublishedContent` nuk e kthen më, prandaj zhduket nga rekomandimet dhe koleksionet.
- *Pse interesat janë rreshta të ndarë?* Një lexuese ka disa interesa; një rresht për secilin është më i pastër se një listë me presje.
- *A mund të ruhet dy herë i njëjti artikull?* Jo në të njëjtin koleksion: e ndalon shërbimi dhe çelësi unik.
- *Çfarë ndodh pas logout?* Të dhënat janë në databazë. Testi `PublishingToReadingJourneyTest` e provon.

## 5. Pyetje për të dyja

- *Pse PHP pa framework?* Që shtresat dhe patterns të jenë kod yni i dukshëm, jo sjellje e fshehur e framework-ut.
- *Çfarë është composition dhe aggregation te ju?* `Collection` mban një listë `SavedArticle`; heqja e një ruajtjeje nuk e fshin artikullin.
- *Si i ruani fjalëkalimet?* Me `password_hash`. As ne nuk i lexojmë dot.
- *Çfarë është CSRF token?* Një vlerë e fshehtë në formë. Një faqe tjetër nuk e di, prandaj nuk mund të dërgojë forma në emrin tonë.
- *Si e testuat?* 136 teste automatike, plus kontroll në browser. Databaza e testeve është e ndarë.
- *Sa shpejt punon?* Me 1.000 artikuj, nën 0,1 sekondë në kompjuterin ku u mat. Kufiri ishte 2 sekonda.
- *Çfarë mungon?* Kufi për përpjekjet e hyrjes, rikthim i fjalëkalimit dhe test me shumë përdorues njëkohësisht.

## 6. Demonstrimi, rreth 7 minuta

**Para fillimit:** nis Apache dhe MySQL, hap http://localhost/the-edit/, dhe përgatit dy dritare: njëra normale, tjetra *Incognito*.

| Hapi | Kush | Çfarë bën | Çfarë thotë |
|---:|---|---|---|
| 1 | Alina | Tregon faqen kryesore, hap *Fashion*, kërkon "skin" | "Vizitorja sheh vetëm artikuj të publikuar" |
| 2 | Alina | Hyn si `editor@theedit.test`, tregon panelin | "Vetëm Editor hyn këtu" |
| 3 | Alina | Te *Spring Nails, First Ideas* klikon **Validate** | "Teksti është i shkurtër, prandaj nuk publikohet" |
| 4 | Alina | **New article**: titull, hyrje, tekst mbi 200 karaktere, kategoria Skincare, lëkura Dry, buxheti Mid-range, foto dhe përshkrimi i saj, **Publish** | "Një klik, por Facade bën të gjithë hapat" |
| 5 | Meneta | Në *Incognito* hyn si `amelia@theedit.test`, hap **For You** | "Artikulli i ri doli me 100%, përmes `IPublishedContent`" |
| 6 | Meneta | **Preferences**, ndryshon interesin në Fashion | "Renditja ndryshon menjëherë" |
| 7 | Meneta | Ruan një artikull në koleksion, provon përsëri | "Nuk ruhet dy herë" |
| 8 | Meneta | **Sign out**, hyn përsëri, hap **Collections** | "Të dhënat mbeten" |
| 9 | Alina | Te artikulli i ri klikon **Unpublish** | "Kthehet në gjendjen Unpublished" |
| 10 | Meneta | Rifreskon **For You** | "Nuk shfaqet më" |
| 11 | Meneta | Si Amelia hap `/the-edit/editor` | "Faqja 403: roli kontrollohet në server" |
| 12 | Të dyja | Hapin `ContentManagementFacade.php` dhe `RecommendationStrategy.php` | Secila shpjegon pattern-in e vet |

**Plani B:** nëse diçka nuk hapet, pamjet reale janë te `docs/screenshots`.

## 7. Kontrolli para mbrojtjes

- [ ] Aplikacioni u provua në kompjuterin që do të përdoret.
- [ ] Repozitori është publik dhe linku është në Moodle.
- [ ] Secila ka commit-e të vetat për modulin e vet.
- [ ] Kapitulli 4 është në dokumentin Word.
- [ ] Secila gjen klasat e veta pa ndihmë dhe shpjegon metodën kryesore.
