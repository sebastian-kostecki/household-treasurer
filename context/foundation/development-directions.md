---
project: 'Household Treasurer'
status: draft
created: 2026-11-17
updated: 2026-11-28
after_milestone: M-4
after_version: 1.5.1
---

# Kierunki rozwoju po M-4

Lista kandydatów na dalszy rozwój aplikacji, zebrana w rozmowie z 2026-11-17, po zamknięciu M-4 i wydaniu 1.5.1. To nie jest roadmapa: `roadmap.md` opisuje otwarty kamień milowy, ten dokument trzyma to, co jeszcze nie zostało wybrane.

## Jak korzystać

- Przeczytaj ten dokument przed rozmową o tym, co budować dalej, zanim zaproponujesz nowe kierunki.
- Rozróżniaj trzy rodzaje zapisów: **fakt** (sprawdzony w repo w dniu z nagłówka sekcji), **decyzja użytkownika** i **rekomendacja agenta**. Rekomendacja nie jest zatwierdzonym planem.
- Koszty („mały”, „średni”, „duży”) to szacunki agenta z lektury kodu, bez wyceny.
- Dokument jest edytowany w miejscu (`context/foundation/README.md`). Gdy kierunek wejdzie do kamienia milowego, zmień jego status na `w roadmapie (M-N)`; gdy zmiana zostanie zarchiwizowana, na `zrobione (<change-id>)`; gdy użytkownik go odrzuci, przenieś wiersz do „Odradzane i odrzucone” z powodem.
- Przed budowaniem na fakcie z sekcji „Stan wyjściowy” sprawdź go ponownie w kodzie.

## Stan wyjściowy (fakty, 2026-11-17)

- `roadmap.md`: M-4 zamknięty 2026-11-15, brak otwartego kamienia; `context/changes/` jest puste; brak otwartych issues na GitHubie.
- Produkcja: v1.5.1 na `budget.kostecki.dev`, budżety 2019–2027 (2027 jako szkic), lata 2019–2025 wczytane z arkuszy.
- Kryterium M-1 „pełny miesiąc prowadzony wyłącznie w aplikacji” ma w `roadmap.md` dopisek „do potwierdzenia w użyciu”.
- Year Close, Reserve, Earmark, Agenda i Cash Expectation są w `glossary.md` i ADR, ale nie w kodzie (`app/` nie zawiera żadnego z nich).
- `test-plan.md` ma datę 2026-11-06: fazy 2–5 mają status „not started”, a faza 1 wskazuje folder `context/changes/testing-import-integrity/`, którego nie ma.
- `tests/e2e` zawiera 15 plików `*.spec.ts`; `.github/workflows/tests.yml` nie uruchamia Playwrighta.
- `composer.json` nie ma pakietu do śledzenia błędów; aplikacja nie ma `app/Notifications` ani `app/Mail`, pocztę wysyła tylko monitor kopii zapasowych (`config/backup.php`).
- Wdrożenie jest ręczne (`scripts/deploy.sh`).
- Numer ADR 0008 jest użyty dwa razy (`0008-cross-import-own-transfer-pair.md`, `0008-user-domain-snapshots-via-artisan.md`).
- Kwoty są wyłącznie w PLN: konto ma typ `bank` albo `cash` i nie ma waluty, a Import odrzuca wiersz w obcej walucie („Import obsługuje tylko kwoty w złotych”).
- Lokata ma datę końca (`end_date`), nie ma oprocentowania.
- Operacja ma jedną kategorię (`category_id`); lista Operacji nie ma zaznaczania wielu wierszy.
- Skróty globalne: ⌘K (paleta), `/`, `N`, `1–9` (`resources/js/lib/global-shortcuts.ts`). Wewnątrz list i tabel nie ma nawigacji klawiaturą.
- Plan miesiąca przechowuje kwotę na kategorię, bez daty i bez konta. Rytm „Stała opłata” liczy plan, a po pierwszej operacji kwotę faktyczną, więc „zapłacone / czeka” da się odczytać z istniejących danych.
- Słownik oznacza jako _Avoid_: „Net worth” i „Wealth” (przy Liquidity) oraz „Forecast”, „Schedule” i „due date” (przy Cash Expectation i Agenda). Archiwalna specyfikacja Agendy (`context/archive/2026-09-10-agenda-cash-expectations/spec.md`) zastrzega, że Agenda nie jest prognozą płynności ani mechanizmem powtarzania.
- Unovis, używany w „Trendzie”, ma komponent Sankey (`node_modules/@unovis/ts/components/sankey`).

## Decyzje użytkownika (2026-11-17)

Zapadły w trakcie wywiadu o M-5, który użytkownik przerwał na czwartym pytaniu, a potem poprosił o rekomendację z pominięciem tej rozmowy. **M-5 nie został wtedy wybrany** (2026-11-18 użytkownik wybrał kamień jakości, patrz niżej). Decyzje obowiązują dla kierunku „Płynność w czasie”, jeśli do niego wróci:

1. Główny odczyt to najniższy punkt salda przed kolejnym wpływem („czy starczy i ile zostanie w najgorszym dniu”), a nie lista rachunków, kalendarz ani jedna liczba „wolne środki”.
2. Krzywa liczy sumę wszystkich kont, czyli płynność dysponowalną, bez nowych ustawień na koncie. Odrzucone: suma wybranych kont, jedno konto główne, każde konto osobno.

Wcześniejsze wypowiedzi użytkownika, które zawężają wybór:

- Ma w domu walutę obcą, której aplikacja nie widzi; sam zapytał o wielowalutowość i sekcję „Majątek”.
- Zapytał o obsługę „tylko klawiaturą” i o pomysły z YNAB.
- Poprosił o „pomniejsze poprawki” na teraz i większe etapy na potem.
- 2026-11-18: wybrał kamień jakości bez nowej funkcji (M-5 „Pierwszy pełny cykl na produkcji”); funkcja w styczniu z listy tarć.

## User decision (2026-11-22): the next version is UX fixes

After the app-wide UX review of 2026-11-21 the user decided that the next version is about UX fixes („poprawki ux - to będziemy robic na następną wersję”) and that the look of the sidebar is settled later. The review itself (eleven themes, a recommended scope, the decisions they touch and the questions for the shape session) was never committed and was removed on 2026-11-28, when `development` was aligned with `main`, together with the draft PRD v4 built on it. The shape session for the version starts again from the app, not from that review. The scope is not chosen yet: it is set in `/10x-shape`.

## User decision (2026-11-30): Agenda with the UX fixes

In `/10x-shape` the user asked for one bigger action and chose Agenda, replacing the 2026-11-22 decision that the next version is UX fixes only. Agenda is shaped anew (ADR-0104), not restored from ADR 0017–0022: a page with what is still to pay this month (Fixed Charges paid / waiting, issue #299) and a list of planned purchases that enter the Month Plan Proposal (issue #347). Eight UX fixes join the same milestone (#309, #311, #320, #277, #314, #308, #310, #312); #313 and #315–#319 stay for later. Details: `shape-notes.md`, `prd-v4.md`. Opened as roadmap milestone M-6 (`agenda-and-views-at-a-glance`) on 2026-11-30; statuses below point to it.

## Rekomendacja agenta

Nie otwierać teraz kamienia z nową funkcją. Następny kamień powinien być kamieniem jakości („pierwszy pełny cykl na produkcji”): próba i prawdziwy przełom roku, odświeżona siatka testów, śledzenie błędów, lista tarć z grudnia i stycznia. Zamknięty, gdy plan stycznia 2027 jest zatwierdzony na produkcji bez ręcznych poprawek po przełomie roku. Funkcję wybrać w styczniu z listy tarć.

Jeśli funkcja ma powstać wcześniej: „Majątek z walutą”, bo to jedyny kierunek oparty na fakcie (waluta w domu, „Środki razem” zaniżone), a nie na domyśle o tym, co uwiera.

Uzasadnienie ostrożności: cztery kamienie powstały w dwa tygodnie, a wybór „suma wszystkich kont” przy prognozie salda sprawia, że ostrzeżenie prawie nigdy się nie pojawi, jeśli na kontach leżą oszczędności. To sygnał, że brak pieniędzy przed wypłatą może nie być realnym problemem.

## Na już (do końca 2026)

Kolejność to rekomendacja agenta. Wiersze 1–6 to terminy i zabezpieczenia; z wierszy 7–15 najwyżej trzy w grudniu.

| #   | Co                                               | Po co                                                                                      | Koszt            | Status  |
| --- | ------------------------------------------------ | ------------------------------------------------------------------------------------------ | ---------------- | ------- |
| 1   | Próba przełomu roku 2026→2027 na kopii produkcji | pierwszy przełom na prawdziwych danych: szkic 2027 w wykonanie, „zebrane” na nowy rok, plan stycznia z grudnia; termin 31 grudnia | mały             | zrobione (year-turn-rehearsal); procedura „Przełom roku” w [operations.md](operations.md) |
| 2   | Odświeżenie planu testów                         | plan z 6 listopada nie odpowiada stanowi repo                                              | mały             | w roadmapie (M-5, F-09) |
| 3   | E2E w CI                                         | testy istnieją, CI ich nie uruchamia                                                       | mały             | w roadmapie (M-5, S-44) |
| 4   | Śledzenie błędów na produkcji                    | dziś tylko log plikowy                                                                     | mały do średniego | w roadmapie (M-5, S-45) |
| 5   | Porządek w dokumentach                           | terminy bez kodu w słowniku, zdublowany numer ADR 0008                                     | mały             | zrobione (M-5, S-46): ADR-0104, ADR-0105 |
| 6   | Lista tarć                                       | użytkownik zapisuje przez grudzień i styczeń, co go spowalnia; podstawa wyboru etapu       | zerowy           | w roadmapie (M-5, MS-10) |
| 7   | Plan roczny 2027 z historii                      | propozycja kwot ze średniej i trendu lat 2019–2026, „co jeśli”; przydaje się tylko przy układaniu roku | średni           | otwarte |
| 8   | „Zapłacone / czeka” dla stałych opłat            | lista rachunków miesiąca z sumą „czeka” obok salda; bez nowych pól                          | mały             | w roadmapie (M-6, F-12, S-61) |
| 9   | „Pokryj przekroczenie”                           | jedna akcja „pokryj z kategorii X” zamiast ręcznej zmiany dwóch kwot planu                  | mały             | otwarte |
| 10  | Zbiorcza zmiana kategorii w Operacjach           | zaznacz kilka, zmień kategorię                                                             | mały do średniego | otwarte |
| 11  | Klawiatura w Podglądzie Importu i ściąga `?`     | strzałki po wierszach, litery kategorii, Enter; najwięcej powtarzalnej pracy               | mały do średniego | otwarte |
| 12  | „Zapas w dniach”                                 | kafelek: płynność dysponowalna podzielona przez średni dzienny wydatek                      | mały             | otwarte |
| 13  | Oprocentowanie lokat                             | stopa na lokacie, prognoza odsetek, kalendarz zapadalności                                 | mały             | otwarte |
| 14  | Kreator końca miesiąca                           | uzgodnij salda → Import → podsumowanie → plan następnego; klocki istnieją, brakuje ścieżki  | mały             | otwarte |
| 15  | Tygodniowy e-mail                                | „do wydania”, tempo, rachunki czekające                                                    | mały             | otwarte |
| 16  | Approving January while it is still December     | `StartBudgetExecution` has no date guard, so January of the new year can be approved on 30–31 December and reads incomplete fixed charges; today only „Przełom roku” in [operations.md](operations.md) warns (candidate from year-turn-notices, ADR-0109) | mały             | otwarte |

Luki potwierdzone w próbie przełomu (kandydaci na osobne zmiany, szczegóły w `context/archive/2026-11-18-year-turn-rehearsal/rehearsal.md`): menu roku i domyślne daty dialogów używają czasu przeglądarki (1 stycznia 00:00–01:00 PL), rok w sesji zostaje 2026 po przełomie, Raport „Lata” liczy 1 stycznia tylko jeden dzień poprzednich lat, Import przy szkicu roku nie mówi, że trzeba uruchomić jego Budżet. Status: w roadmapie (M-5, F-08 i S-39…S-43).

Komendy startowe: wiersz 1 `/10x-new-research year-turn-rehearsal`, wiersz 2 `/10x-test-plan --refresh`, wiersz 4 `/10x-observability-audit` (wybór dostawcy należy do `/10x-infra-research`).

## Potem (kolejne etapy)

| Etap                    | Co wchodzi                                                                                                              | Dlaczego w tej kolejności                                                                 | Koszt             | Status  |
| ----------------------- | ----------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- | ----------------- | ------- |
| 1. Majątek z walutą     | konta, lokaty, waluta po kursie, ręczne aktywa i zobowiązania, historia miesiąc po miesiącu; budżet zostaje w PLN         | jedyny brak oparty na fakcie                                                              | średni            | otwarte |
| 2. Szybsze wprowadzanie | klawiatura w Operacjach i Planie miesiąca, reguły kontrahenta, auto-akceptacja pewnych podpowiedzi Importu                | najczęstsza czynność; auto-akceptacja wymaga najpierw pomiaru trafności                    | średni            | otwarte |
| 3. Płynność w czasie    | najniższy punkt salda przed wypłatą dla sumy wszystkich kont (decyzje użytkownika wyżej)                                 | najpierw sprawdzić na liście tarć, czy to realny problem                                   | średni do dużego  | otwarte |
| 4. Analityka            | podsumowanie roku (odczyt; Year Close odpada, ADR-0104), zmiany cen skorygowane o inflację, wykres przepływu, wykrywanie podwyżek        | korzysta z danych 2019–2026, nic nie blokuje                                              | mały do średniego na element | otwarte |
| 5. Do rozważenia        | dostęp dla drugiej osoby, liczniki mediów, serwer MCP do odczytu, aplikacja na telefon (PWA), majątek w czasie jako raport | każde wymaga potwierdzenia potrzeby                                                       | różny             | otwarte |

## Candidate list for GitHub issues (2026-11-25)

An agent's review of further directions, written down at the user's request before anything goes to GitHub. Every row is now an issue (row 38, added 2026-11-28, became #347); the Status column gives its number. Rows that repeat an earlier candidate point to it (K# = row of „Na już”, E# = stage of „Potem”, P = `roadmap.md` → `## Parked`) instead of restating it; their details stay where they are. „New” marks a candidate first proposed here.

**User decision (2026-11-25):** the user accepted the agent recommendation below as it stands: rows 1, 2, 6, 7, 19, 20 and 34, and rows 11, 12 and 14 on condition that the MS-10 friction list names nothing stronger in January. The same day the accepted rows became issues #298–#307 (label `enhancement`; row 34 `ready-for-human`); the conditional ones say so in their body. GitHub milestones group them by date, not by roadmap milestone (M-N stays with `/10x-roadmap`). Later the same day the user accepted a layout of all 37 rows into GitHub milestones, and the remaining rows became issues: „Before the 2026→2027 year turn” (due 2026-12-31: #298, #299, #300); „January 2027: year in numbers” (due 2027-01-31: #301, #321); „M-6: Views read at a glance” (row 37: F-10, F-11, S-49…S-59 as #308–#320); „Faster weekly entry” (#302, #322–#326) and „Majątek z walutą” (#305, #306, #307, #327), the two alternatives chosen in January against MS-10; „Month under control” (#328–#332); „Projects, taxes and export” (due 2027-04-30, the PIT deadline: #303, #304, #333); „Analytics” (#334–#338); „Engineering” (#339–#341); „To shape” (#342–#346, labelled `needs-triage`, each through `/10x-shape` first). The stale GitHub milestone „M-3: One category list, rhythms and reports” was closed.

### Facts checked on 2026-11-25

- GitHub: no open feature issues. Open issues are four bugs labelled `needs-triage`: #271 (Import loses rows after a cell format change), #272 (BNP amount in a currency other than PLN enters as PLN), #273 (To Spend warning for a Category joining in January), #277 (dialogs ignore `prefers-reduced-motion`). Eleven Dependabot PRs are open (#284–#294).
- The last slice issues are S-18…S-33 (M-3). The slices of M-4 and M-5 exist only in `roadmap.md`. The M-6 slices (S-49…S-59) were an uncommitted draft of `roadmap.md`, removed on 2026-11-28 with the alignment of `development` to `main`.
- `context/changes/counterparty-icons/` (counterparty icons in the Operations list) was in preparation on 2026-11-25 and was removed, uncommitted, on 2026-11-28; it is not a candidate below.
- A Financial Operation has no note, tag or attachment field (`2026_09_07_180003_create_financial_operations_table.php`). The app has no export of operations or reports apart from the user snapshot. `routes/console.php` schedules nothing.
- Off-site backup exists in code (`config/backup.php`, `BACKUP_OFFSITE_ENABLED`, `false` in `.env.example`). Whether it is enabled on production is not checked.
- The MCP connector exists (stage 5's „serwer MCP do odczytu” is built) with seven tools in `app/Mcp/Tools`, none of them for reports, searching operations or Term Deposits.

### A. Small wins

| #   | Candidate                                                                                              | Why                                                        | Source            | Status   |
| --- | ------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------- | ----------------- | -------- |
| 1   | Guard against approving January before 1 January                                                       | due before the year turn                                   | K16               | issue #298 |
| 2   | „Zapłacone / czeka” for Fixed Charges                                                                  | see the bills of the month still to pay                    | K8                | issue #299; roadmap M-6 (F-12, S-61) |
| 3   | „Pokryj przekroczenie z kategorii X” as one action                                                     | instead of editing two plan amounts                        | K9                | issue #328 |
| 4   | Bulk Category change in Operations                                                                     | fix several rows after an Import                           | K10               | issue #322 |
| 5   | „Zapas w dniach” under Spendable Liquidity                                                             | YNAB's „Age of Money” in this app's terms                  | K12               | issue #329 |
| 6   | A free-text note on an operation                                                                       | context the bank description does not carry                | new               | issue #302 |
| 7   | Export of operations and of a report to CSV/XLSX                                                       | taxes, spreadsheets, archive                               | new               | issue #303 |
| 8   | Data freshness: „last Import / reconciliation X days ago” on an Account, and a notice when it is stale | a reading that rests on old data says so                   | new (close to T8) | issue #330 |
| 9   | Search Operations by amount, also from the ⌘K palette                                                  | „what was the 149,99?”                                     | P (FR-017)        | issue #323 |
| 10  | MCP connector: period report, operation search, Term Deposits                                          | the connector cannot answer report questions today         | new               | issue #338 |

### B. Medium features

| #   | Candidate                                                                                                   | Why                                                        | Source  | Status   |
| --- | ----------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------- | ------- | -------- |
| 11  | „Majątek z walutą”, step 1: month-by-month history of Account and Term Deposit balances from existing data  | the only direction grounded in a fact                      | E1      | issue #305 (if MS-10 names nothing stronger) |
| 12  | „Majątek z walutą”, step 2: currency on an Account, valuation at the NBP rate, exchange as an Own Transfer with two amounts | foreign currency at home the app does not see | E1      | issue #306 (if MS-10 names nothing stronger) |
| 13  | „Majątek z walutą”, step 3: manual assets and liabilities valued on a date (IKE, bonds, loan)               | the full picture                                           | E1      | issue #327 |
| 14  | Term Deposit interest rate, interest forecast, maturity calendar                                            | a Term Deposit has only an end date                        | K13     | issue #307 (if MS-10 names nothing stronger) |
| 15  | End-of-month wizard                                                                                         | the steps exist, the path does not                         | K14     | issue #331 |
| 16  | Explicit counterparty rules in Import („contains X → Category Y”)                                           | more reliable than the statistical suggestion              | E2      | issue #324 |
| 17  | Measure suggestion accuracy, then auto-accept confident Import rows                                         | a shorter weekly Import                                    | E2      | issue #325 |
| 18  | Keyboard in the Import preview and Operations, `?` cheat sheet                                              | the most repetitive work                                   | K11, E2 | issue #326 |
| 19  | Tags / projects on operations („Wakacje 2026”, „Remont łazienki”) with a project cost report                | a cut across Categories; needs a glossary entry and an ADR | new     | issue #304 |
| 20  | Year summary „2026 w liczbach” (a reading, ADR-0104)                                                        | the natural moment is January                              | E4      | issue #301 |
| 21  | Year plan from history with average, trend and „co jeśli”                                                   | when drafting 2028                                         | K7      | issue #337 |
| 22  | Weekly e-mail: To Spend, pace, waiting bills                                                                | needs a scheduler and mail, neither exists                 | K15     | issue #332 |

### C. Analytics on 2019–2026 data

| #   | Candidate                                                                                               | Source | Status   |
| --- | ------------------------------------------------------------------------------------------------------- | ------ | -------- |
| 23  | Unusual spending: a Category in a month well above its own median                                       | new    | issue #334 |
| 24  | Subscription review and price rises of Fixed Charges, detected by counterparty                          | E4     | issue #321 |
| 25  | Personal inflation: the cost of the user's Category basket year on year against the GUS inflation rate  | E4     | issue #335 |
| 26  | Flow chart income → groups → Categories (Sankey exists in Unovis; a new chart type needs an ADR)        | E4     | issue #336 |

### D. Larger directions, each through `/10x-shape` first

| #   | Candidate                                                                                                                                                 | Source | Status   |
| --- | --------------------------------------------------------------------------------------------------------------------------------------------------------- | ------ | -------- |
| 27  | „Płynność w czasie”: the lowest balance before the next income                                                                                            | E3     | issue #342 |
| 28  | Tax reliefs (PIT): mark expenses for the return (donations, internet, thermal renovation, IKZE) and a yearly list; simplest on top of the tags of row 19  | new    | issue #333 |
| 29  | Receivables („someone will pay me back”): an expense paid for someone, the expected return, settled when the income arrives                              | new    | issue #343 |
| 30  | Quick entry from a phone (PWA, home-screen shortcut)                                                                                                      | E5, T5 | issue #344 |
| 31  | Read access for a second person                                                                                                                           | E5     | issue #345 |
| 32  | Attachments: receipt, invoice, warranty with its end date                                                                                                 | new    | issue #346 |
| 38  | Planned purchases: what to buy, from which Category and by when; worth building only when the date acts on the Month Plan Proposal of that month or on an „is there room for it” reading (details: „Planowane zakupy” below) | new    | issue #347; roadmap M-6 (F-13, S-62…S-65); ADR-0118 (decided 2026-12-03, built in S-62…S-65) |

### E. Engineering and quality

| #   | Candidate                                                                          | Source | Status   |
| --- | ---------------------------------------------------------------------------------- | ------ | -------- |
| 33  | Dependabot: group patch updates into one weekly PR instead of eleven separate ones | new    | issue #339 |
| 34  | Check that off-site backup is enabled on production                                | new    | issue #300 |
| 35  | Automatic deployment instead of `scripts/deploy.sh` by hand                        | P      | issue #340 |
| 36  | Remaining test plan phases: amount invariants, backup and restore, `arch()`        | P      | issue #341 |
| 37  | GitHub issues for the M-6 slices, so the tracker matches the roadmap               | new    | issues #308–#320 |

### Agent recommendation (accepted by the user on 2026-11-25)

- Before 31 December: 1, then 2 and 34.
- January: 20, and the feature chosen from the MS-10 friction list; when that list names nothing stronger, 11 → 12 → 14.
- The new candidates with the best value for their cost: 6, 7 and 19 (19 also prepares 28).
- Rows of group D become issues labelled for shaping, not `ready-for-agent`.

When a row is accepted, set its status to `accepted`; when it becomes an issue, to `issue #N`; when it is rejected, move it to „Odradzane i odrzucone” with the reason.

## Odradzane i odrzucone

| Co                                               | Powód                                                                                  |
| ------------------------------------------------ | -------------------------------------------------------------------------------------- |
| Pełne koperty z przenoszeniem reszty na kategorię | przebudowa modelu, który ADR-0033 świadomie odrzucił                                    |
| Pobieranie z banku przez API (PSD2)              | koszt agregatora i odnawianie zgód przy dwóch bankach i jednej osobie                   |
| Wydatki w obcej walucie w budżecie               | dotyka każdej sumy, raportów, Importu i snapshotu                                       |
| Nazwane cele oszczędnościowe                     | PRD v3 §Non-Goals: użytkownik ich nie używa                                             |
| Podział operacji na kilka kategorii              | duży koszt i ryzyko; wrócić, gdy pojawi się na liście tarć                               |
| Produkt dla innych użytkowników                  | inny projekt niż narzędzie dla jednego domu                                             |
| Jawne rekordy z datą (dawna Agenda)              | powstała przed rytmami i planem miesiąca; przy płynności w czasie kształtować od nowa    |

Zaparkowane wcześniej pozycje są w `roadmap.md` → `## Parked`.

## Szczegóły kierunków

Notatki z rozmowy, żeby nie wyprowadzać ich drugi raz. Każda wymaga kształtowania (`/10x-shape`) przed planem.

### Majątek z walutą

- Dwa poziomy waluty: (a) waluta jako składnik majątku: konto ma walutę, saldo w walucie, wycena w PLN po kursie, wymiana w kantorze to transfer własny z dwiema kwotami, budżet zostaje w PLN; (b) waluta w budżecie: odradzana. Rekomendowany poziom (a).
- Kurs zapisany jako liczba całkowita ze skalą, bo `float` nie wchodzi do kodu kwot. Źródło kursu (tabela NBP przez publiczne API) jest do sprawdzenia przy researchu.
- Proponowana kolejność wycinków: wpis w słowniku i ADR (dziś „Net worth” i „Wealth” są _Avoid_) → strona z historią kont i lokat z istniejących danych → waluta na koncie → ręczne aktywa i zobowiązania z wyceną na dzień → oprocentowanie lokat.
- Historia jest wiarygodna od momentu, gdy konta są prawdziwe; lata wczytane z arkusza nie mają sald (Sheet Account).
- Do rozstrzygnięcia: czy waluta wchodzi do płynności dysponowalnej, czy tylko do majątku; co poza kontami, lokatami i walutą ma się tam znaleźć (nieruchomość, IKE, obligacje, kredyt).

### Szybsze wprowadzanie

- Klawiatura: Podgląd Importu (strzałki, litery kategorii, Enter), Operacje (`j/k`, `e` edycja, `c` kategoria, `x` zaznaczenie), Plan miesiąca (Enter i Tab między kwotami), `?` jako ściąga. Bez migracji i decyzji domenowych; ryzykiem jest zarządzanie fokusem, więc każdy widok potrzebuje testu E2E.
- Reguły kontrahenta: jawne „zawiera X → kategoria Y” ponad statystyczną podpowiedzią (ADR-0034).
- Auto-akceptacja: najpierw pomiar trafności komendą `ImportSuggestionAccuracyCommand`.

### Płynność w czasie

- Otwarte, z rekomendacją agenta: dzień płatności i wpływu jako pole na kategorii, podpowiedziane z historii operacji i zatwierdzane raz; reszta planu wydatków bieżących rozłożona równo na dni do końca miesiąca; horyzont do końca bieżącego miesiąca, a po zatwierdzeniu planu następnego także ten następny; kafelek na Dashboardzie i sekcja w planie miesiąca, bez nowej pozycji w menu.
- Próg ostrzeżenia: przy sumie wszystkich kont próg „minimum < 0” rzadko zadziała; rekomendacja to minimum poniżej sumy „zebranych”, spójnie z Collected Coverage (ADR-0090).
- Proponowana kolejność wycinków: decyzje (słownik i ADR, bo „Forecast” jest _Avoid_ przy Current Plan, a nowy termin wymaga wpisu) → „zapłacone / czeka” i pesymistyczne minimum bez dat → dzień na kategorii i oś czasu z dniem minimum → ostrzeżenie na Dashboardzie → horyzont na następny miesiąc.
- Proponowane „Done when”: przez pełny miesiąc na produkcji minimum z prognozy porównane z faktycznym najniższym saldem, z różnicą akceptowalną dla użytkownika.

### Pomysły z innych aplikacji

- YNAB: „pokryj przekroczenie” (przesunięcie między kategoriami), „Age of Money” jako „zapas w dniach”. Odpowiedniki, które aplikacja już ma: „zebrane” (fundusze celowe), „Uzgodnij saldo” (reconciliation), „do wydania” („Ready to Assign”).
- Actual, Firefly III: jawne reguły kontrahenta.
- Monarch: wykres przepływu przychody → grupy → kategorie; nowy typ wykresu wymaga decyzji w planie i ADR (`.ai/rules/reports.md`).

### Planowane zakupy (2026-11-28)

The user asked whether a list of planned purchases (item, Category, date) fits the app. Agent recommendation, not a decision:

- As a plain list it is a notes app. It earns a place only if it computes: the Proposal of the Month Plan adds the purchase to its Category in the month of the date, or a reading says whether the current plan leaves room for it. That puts it beside „Płynność w czasie” (row 27) and the year plan (row 21).
- Today's tools cover most of it: an Irregular Category whose Collected grows towards a bigger purchase, the Category description (ADR-0088) for what to buy, and the amount in the Month Plan of the month of the purchase.
- It touches two rejected rows: „Jawne rekordy z datą (dawna Agenda)” (shape anew, not by restoring Agenda) and „Nazwane cele oszczędnościowe” (the user does not use named goals). The glossary lists „a Category with a due month” as _Avoid_, so a new term starts with a glossary entry and an ADR (ADR-0104).
- Recommended next step: one month with the existing tools; if it chafes (e.g. several purchases in one Category in different months), the user writes it on the MS-10 friction list, and the candidate goes through `/10x-shape`.

### Rok 2027

- Podsumowanie roku („2026 w liczbach”: plan, wykonanie, odkładanie, największe zmiany) razem z decyzją, czy Year Close powstaje, czy znika ze słownika. Decyzja zapadła 2026-11-19 (ADR-0104): Year Close znika ze słownika, a podsumowanie roku, jeśli powstanie, jest odczytem z nowym ADR.
- Plan roczny z historii: propozycja kwoty na kategorię ze średniej i trendu oraz „co jeśli” (np. czynsz +10%). Wartość raz w roku.

## Otwarte pytania

1. ~~Czy następny kamień to jakość („pierwszy pełny cykl”), czy funkcja?~~ Rozstrzygnięte 2026-11-18: jakość, M-5 „Pierwszy pełny cykl na produkcji” w `roadmap.md`.
2. Które wiersze 7–15 „Na już” wchodzą w grudzień? Wiersze 2–6 są w M-5; z 7–15 użytkownik nie wybrał żadnego. — Właściciel: użytkownik.
3. Ile czasu zajmuje dziś cotygodniowy Import i jaka jest trafność podpowiedzi? — Do zmierzenia; rozstrzyga wagę etapu 2.
4. Czy zdarza się zejść blisko zera przed wypłatą? — Właściciel: użytkownik; rozstrzyga wagę etapu 3.
5. Pytania o Majątek i Płynność z sekcji „Szczegóły kierunków”. — Właściciel: użytkownik, przy kształtowaniu.
