<?php

namespace App\Http\Controllers;

use App\Actions\CreatePlannedPurchase;
use App\Actions\DeletePlannedPurchase;
use App\Actions\UpdatePlannedPurchase;
use App\Http\Requests\StorePlannedPurchaseRequest;
use App\Http\Requests\UpdatePlannedPurchaseRequest;
use App\Models\PlannedPurchase;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlannedPurchaseController extends Controller
{
    use AuthorizesRequests;

    public function store(StorePlannedPurchaseRequest $request, CreatePlannedPurchase $createPlannedPurchase): RedirectResponse
    {
        $createPlannedPurchase->handle($request->user(), $request->plannedPurchasePayload());

        return $this->backToAgenda(__('Purchase added.'));
    }

    public function update(UpdatePlannedPurchaseRequest $request, PlannedPurchase $plannedPurchase, UpdatePlannedPurchase $updatePlannedPurchase): RedirectResponse
    {
        $updatePlannedPurchase->handle($request->user(), $plannedPurchase, $request->plannedPurchasePayload());

        return $this->backToAgenda(__('Purchase saved.'));
    }

    public function destroy(Request $request, PlannedPurchase $plannedPurchase, DeletePlannedPurchase $deletePlannedPurchase): RedirectResponse
    {
        $this->authorize('delete', $plannedPurchase);

        $deletePlannedPurchase->handle($plannedPurchase);

        return $this->backToAgenda(__('Purchase deleted.'));
    }

    private function backToAgenda(string $message): RedirectResponse
    {
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $message,
        ]);

        return to_route('agenda');
    }
}
