<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * planned-purchase-list (ADR-0118): `planned_purchases` and the purchase part of a Month
 * Plan item. `up()` adds a table and a 0-default column and changes no row, so the control
 * numbers before and after are identical.
 *
 * `down()` refuses while any purchase exists, so a rollback never loses purchases. Without
 * purchases it loses the purchase parts of Month Plan items; plan amounts stay. Both changes
 * are one migration: each `down()` runs in its own transaction, so a refusal of a second
 * one would leave the column already dropped.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planned_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->smallInteger('year');
            $table->smallInteger('month');
            $table->string('description');
            $table->bigInteger('amount_minor_units');
            $table->boolean('is_approximate')->default(false);
            $table->smallInteger('in_plan_year')->nullable();
            $table->smallInteger('in_plan_month')->nullable();
            $table->bigInteger('in_plan_amount_minor_units')->nullable();
            $table->date('bought_on')->nullable();
            $table->foreignId('financial_operation_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'year', 'month']);
        });

        // SQLite cannot add a constraint to an existing table; production and CI run PostgreSQL.
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE planned_purchases ADD CONSTRAINT planned_purchases_amount_check CHECK (amount_minor_units > 0)');
            DB::statement('ALTER TABLE planned_purchases ADD CONSTRAINT planned_purchases_month_check CHECK (month BETWEEN 1 AND 12)');
            DB::statement('ALTER TABLE planned_purchases ADD CONSTRAINT planned_purchases_in_plan_check CHECK (num_nulls(in_plan_year, in_plan_month, in_plan_amount_minor_units) IN (0, 3))');
        }

        Schema::table('month_plan_items', function (Blueprint $table) {
            $table->bigInteger('purchase_part_minor_units')->default(0);
        });
    }

    public function down(): void
    {
        $purchases = DB::table('planned_purchases')->count();

        if ($purchases > 0) {
            throw new RuntimeException(
                "Cannot drop planned_purchases: {$purchases} Planned Purchase(s) exist, and dropping the table would lose them. "
                .'Keep a `user:backup` snapshot, then delete the purchases in the application. '
                .'See context/foundation/operations.md, section "Wycofanie planned-purchase-list po wdrożeniu".',
            );
        }

        Schema::table('month_plan_items', function (Blueprint $table) {
            $table->dropColumn('purchase_part_minor_units');
        });

        Schema::drop('planned_purchases');
    }
};
