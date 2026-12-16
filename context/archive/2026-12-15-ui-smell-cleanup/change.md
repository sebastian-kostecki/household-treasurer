---
change_id: ui-smell-cleanup
title: Remove LLM UI smells from the sign-in, landing and in-app screens
status: archived
created: 2026-12-15
updated: 2026-12-15
archived_at: 2026-12-15T09:04:53Z
---

## Notes

Cel: usunąć „LLM UI smells” z ekranów aplikacji Domowy Skarbnik według audytu przewodnika „LLM UI Smells”. Zasada nadrzędna: element zostaje tylko wtedy, gdy mówi użytkownikowi, co robi narzędzie, gdzie jest albo co zrobić dalej. Jedynym użytkownikiem aplikacji jest jej właściciel, więc ekran logowania i strona powitalna nie muszą nikogo przekonywać.

Znaleziska do naprawy (dowody z audytu, każdy sprawdź w kodzie przed zmianą):

1. Panel logowania, resources/js/layouts/auth/AuthCardLayout.vue:36-75 i lang/pl/ui.php:47 (auth.aside): hasło, lead, trzy punkty z ✓ i dekoracyjny pasek postępu roku (12 kafelków, .auth-year/.auth-months). Zostaw znak BrandMark z nazwą (i ewentualnie jedno rzeczowe zdanie), usuń resztę razem z nieużywanym CSS, lib/auth-year-progress.ts i jego testem, jeśli nic innego go nie używa. Wymaga ADR: zastępuje część ADR-0056.
2. Przeciek kontekstu na landingu, lang/pl/ui.php:1221 „Kwoty w groszach, wyświetlane w złotych” (szczegół implementacji minor units) i :1223 oraz feature_privacy_description („Jedno konto użytkownika”, „bez współdzielenia gospodarstwa” to ograniczenia architektury). Zastąp tym, co ma z tego użytkownik, albo usuń.
3. Eyebrowy na landingu: label-caps „Funkcje” i „Jak to działa” nad h2 (resources/js/pages/Welcome.vue:201 i :227) powtarzają nagłówek i nawigację, więc usuń je. Numery kroków „01–04” w label-caps (.landing-step-no, app.css:591; Welcome.vue:65-80): kolejność niesie <ol>, więc usuń numery albo pokaż zwykłą cyfrę bez wersalików. Rozważ, czy siatka 6 kart funkcji z kafelkami ikon (.landing-grid/.landing-feature/.landing-icon) może być zwykłą listą bez kart. Wymaga ADR: zastępuje część ADR-0057.
4. Formuły i wypełniacze na landingu: hero_badge „Budżet domowy, nie arkusz” (pigułka z formułą „nie X”, usuń razem z Badge w Welcome.vue:152), features_lead „Operacyjny panel do planu, płynności i księgowania.”, cta_band_title „Gotowy do pracy z budżetem?”. Pisz dosłownie: rzeczowniki i czasowniki zadania.
5. Podpowiedzi, które powtarzają przycisk: month_plan.proposal_hint, approved_hint i changing_hint (lang/pl/ui.php:626-629, renderowane przez stateHint w resources/js/pages/MonthPlan.vue:380). Zostaw tylko zdania, które mówią coś, czego nie mówią odznaka i przyciski (np. approved_past_hint, blocked_hint). Sidebar: linijka shortcuts_hint (.sidebar-hint) powtarza znaczniki kbd, więc oceń, czy ją usunąć. Jest opisana w design-system.md (sekcja Sidebar), więc zmiana trafia też tam.
6. Znak ✦ przy podpowiedzi kategorii w imporcie (resources/js/components/ImportPreviewRow.vue:689) to powszechny znak „AI”. Sprawdź, skąd pochodzi podpowiedź. Jeśli nie z modelu, usuń znak (tekst „podpowiedź” wystarczy) albo daj ikonę Lucide o dosłownym znaczeniu.
Drobiazgi: ręczna pigułka w wersalikach w resources/js/components/PasskeyItem.vue:29 zamień na Badge, jeśli design-system na to pozwala. Usuń martwe klucze tłumaczeń bez odbiorców: „Funkcja dostępna wkrótce” (add_hint, import_hint) i start_execution_hint (sprawdź grep w resources/js i app).

Poza zakresem tej zmiany: odznaka „W realizacji” na Dashboardzie, „Zatwierdzony” w Planie miesiąca i krój kwot (JetBrains Mono). To osobna zmiana z ADR.

Fazy (zatrzymaj się po każdej i zaraportuj):
- P1: ADR (następny wolny numer w context/foundation/adr) zastępujący części ADR-0056 (.auth-year, .auth-months, .auth-points, hasło panelu) i ADR-0057 (numery kroków, eyebrowy, ewentualnie siatka funkcji); aktualizacja context/foundation/design-system.md (Gotowe elementy, Sidebar, jeśli zmienia się .sidebar-hint).
- P2: ekran logowania i strona powitalna (punkty 1–4), stany w /dev/ui/auth i /dev/ui/welcome.
- P3: teksty w aplikacji (punkty 5–6 i drobiazgi), stany w /dev/month-plan, /dev/import-preview, /dev/ui/sidebar.

Ograniczenia:
- Atrament (context/foundation/design-system.md): tylko tokeny, components/ui/* bez zmian, npm run check:ui na zielono. Każdy stan widoku musi mieć swój kitchen sink.
- Teksty UI są po polsku, w lang/pl/ui.php. Dokumenty w context/ piszemy po angielsku.
- Testy z asercjami na zmieniane teksty: tests/Feature/LandingPageTest.php, tests/Feature/AppShellTest.php, tests/Feature/MonthPlanPageTest.php, resources/js/lib/auth-year-progress.test.ts. Asercje zmieniamy tylko dlatego, że zmienia się wymaganie, i piszemy to w opisie commita. Sprawdź też specy E2E z polskimi tekstami (tests/e2e).
- Inertia props: jeśli znika prop (np. shortcuts w resources/js/types/shell.ts), zmień obie strony w jednym commicie z testem assertInertia.
- Weryfikacja: zrzuty przy 1280 i 390 px przed zmianą i po niej, w obu motywach, do context/changes/ui-smell-cleanup/screenshots/. Gate: composer ci:check i vendor/bin/sloppy ci.
- Commity: type(ui-smell-cleanup): opis po polsku, (p1)/(p2)/(p3) dla faz.
