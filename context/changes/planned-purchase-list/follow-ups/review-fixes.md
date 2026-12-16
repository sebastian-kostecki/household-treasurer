# Review follow-ups: planned-purchase-list

Queued from `reviews/impl-review.md` (2026-12-16). Not code for S-62.

## For S-64 / S-65 (F7)

S-62 never writes `bought_on`, `in_plan_*` or `financial_operation_id`, and Agenda hides bought rows, so these are decisions for the slices that start writing the fields:

- `UpdatePlannedPurchase` and `DeletePlannedPurchase` do not refuse a purchase with any of the three fields set. A restored v14 snapshot may hold such rows; decide in S-64/S-65 whether editing or deleting one is refused.
- `PlannedPurchaseRows::assertValid` does not couple `bought_on` and `financial_operation_id`, and `financial_operation_id` is `nullOnDelete`: deleting the operation leaves `bought_on` without it.
- `MergeCategories::repointPurchases` moves the purchases of an archived source (it never got a Budget Line, because the join skips archived Categories) to an active target that may have no line in the execution Budget of the purchase year. S-63/S-65 must join the line when the purchase starts to count (Proposal, „Kupione”).
- S-65 extends the runbook section „Wycofanie planned-purchase-list po wdrożeniu” (already planned).

## Open (F1)

Tick Progress rows 1.5 (control numbers before/after `migrate` on a copy of local data) and 2.4 (`user:backup` → `user:restore` with a purchase, and a v13 file) after running them, before the 1.8.0 release PR.

## Not done on purpose (F6)

No index on `planned_purchases.category_id` / `financial_operation_id`: a household holds tens of purchases. Add one in a later migration if that changes.
