<?php

namespace App\Http\Controllers;

use App\Support\AgendaPurchases;
use App\Support\AppDay;
use App\Support\BudgetForYear;
use App\Support\CategoryAppearance;
use App\Support\CurrentMonthReading;
use App\Support\MonthToPay;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Agenda (ADR-0114): the Fixed Charges of the App Day's month with their To Pay, read
 * from the Budget of the App Day year whatever Budget year the session has selected.
 *
 * @phpstan-import-type ToPayItem from MonthToPay
 */
class AgendaController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $today = AppDay::today();
        $reading = CurrentMonthReading::forUser($user, $today);
        $budget = $reading->budget ?? BudgetForYear::find($user, $today->year);
        $monthToPay = $reading === null ? null : MonthToPay::of($reading->monthToSpend);

        return Inertia::render('Agenda', [
            'year' => $today->year,
            'month' => $today->month,
            'budget_phase' => $budget?->phase->value,
            'agenda' => $monthToPay === null ? null : $this->agenda($monthToPay),
            'purchases' => AgendaPurchases::forUser($user, $today),
            'purchase_categories' => AgendaPurchases::categoryOptions($user, $today),
        ]);
    }

    /**
     * Both groups keep the order of the month's rows.
     *
     * @return array<string, mixed>
     */
    private function agenda(MonthToPay $monthToPay): array
    {
        [$toPay, $paid] = collect($monthToPay->items())
            ->partition(fn (array $item): bool => $item['to_pay_minor_units'] > 0);

        return [
            'state' => $monthToPay->state,
            'to_pay_minor_units' => $monthToPay->totalMinorUnits(),
            'to_pay' => $toPay->map($this->item(...))->values()->all(),
            'paid' => $paid->map($this->item(...))->values()->all(),
        ];
    }

    /**
     * @param  ToPayItem  $item
     * @return array<string, mixed>
     */
    private function item(array $item): array
    {
        $line = $item['line'];

        return [
            'category_id' => $line->category_id,
            'name' => $line->category->name,
            ...CategoryAppearance::fields($line),
            'is_archived' => $line->isArchived(),
            'plan_minor_units' => $item['plan_minor_units'],
            'paid_minor_units' => $item['paid_minor_units'],
            'to_pay_minor_units' => $item['to_pay_minor_units'],
            'has_operations' => $item['has_operations'],
        ];
    }
}
