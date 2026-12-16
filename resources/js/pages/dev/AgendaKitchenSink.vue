<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { defineAsyncComponent } from 'vue';
import { agendaScenarios } from '@/lib/agenda-fixtures';

// Lazy on purpose: a static import would fold Agenda.vue into this chunk and
// drop it from the Vite manifest, so Inertia could no longer render /agenda.
const Agenda = defineAsyncComponent(() => import('@/pages/Agenda.vue'));

const stateMatrix = [
    {
        state: 'default',
        where: 'Scenariusze december (grupy „Do zapłaty” i „Zapłacone”, pusta sekcja zakupów), partly-paid, proposal (odznaka „Niezatwierdzony”), archived (wyciszony wiersz, długa nazwa) i all-paid. Zakupy: purchases-december (dwie sumy, „ok.”, „brak budżetu 2027”), purchases-exact (bez „ok.”), purchases-later-months (miesiące z „brak budżetu RRRR”), purchases-overdue („zaległy zakup”), purchase-other-category (wskazówka „wybierz inną kategorię”), purchase-archived-category i purchases-no-budget (zakupy bez budżetu).',
    },
    {
        state: 'empty',
        where: 'Scenariusze no-fixed-charge, draft i no-budget (także bez zakupów: pusta sekcja „Planowane zakupy” z przyciskiem „Dodaj zakup”).',
    },
    {
        state: 'loading',
        where: 'N/A: strona nie ma deferred props ani żądań w tle.',
    },
    {
        state: 'error',
        where: 'N/A: strona tylko czyta; błąd ładowania obsługuje strona błędu Inertia.',
    },
    {
        state: 'disabled',
        where: 'Zapis zakupu w toku (przycisk „Zapisz” z kółkiem, zablokowane zamykanie): stan „Zakup: zapis w toku” w /dev/ui/dialogs. Sama strona nie ma innych kontrolek wyłączonych.',
    },
    {
        state: 'hover',
        where: 'Nazwa kategorii z operacjami (scenariusze december i partly-paid), przyciski „Dodaj zakup”, „Otwórz budżet na rok …” (draft) i „Dodaj budżet na rok …” (no-budget, otwiera dialog), menu „⋯” wiersza zakupu i wskazówka w purchase-other-category, najechanie myszą.',
    },
    {
        state: 'focus-visible',
        where: 'Kolejność Tab: „Dodaj zakup”, nazwy kategorii z operacjami, wskazówka i menu „⋯” wiersza zakupu (purchases-december, purchase-other-category), przycisk w scenariuszach draft i no-budget.',
    },
];
</script>

<template>
    <Head title="Agenda kitchen sink" />

    <div class="flex flex-1 flex-col gap-8 p-4">
        <header class="space-y-1">
            <h1 class="page-title">Agenda kitchen sink</h1>
            <p class="text-muted-foreground text-sm">
                Strona deweloperska (tylko środowisko local). Prawdziwa strona
                Agenda (Agenda.vue) w każdym scenariuszu danych z fixture.
            </p>
        </header>

        <section class="space-y-3" data-section="state-matrix">
            <h2 class="section-title border-b pb-1">Macierz stanów</h2>
            <table class="w-full text-left text-sm">
                <thead>
                    <tr>
                        <th class="table-header pb-2.5 text-left">Stan</th>
                        <th class="table-header pb-2.5 text-left">
                            Gdzie widoczny
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="row in stateMatrix"
                        :key="row.state"
                        class="border-b align-top"
                    >
                        <td class="py-2 pr-3 font-medium">{{ row.state }}</td>
                        <td class="text-muted-foreground py-2">
                            {{ row.where }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section
            v-for="scenario in agendaScenarios"
            :key="scenario.key"
            class="space-y-2"
            :data-section="scenario.key"
        >
            <h2 class="section-title border-b pb-1">{{ scenario.key }}</h2>
            <p class="meta text-muted-foreground">{{ scenario.caption }}</p>
            <Agenda v-bind="scenario.props" />
        </section>
    </div>
</template>
