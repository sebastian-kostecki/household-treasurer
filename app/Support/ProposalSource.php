<?php

namespace App\Support;

/**
 * Where a proposed amount of a Month Plan comes from: the branch the proposal took (ADR-0117).
 *
 * `NotInPreviousMonth` is a source month that has no amount for the line, so the proposal is 0; it
 * never reads as `PreviousMonth`.
 *
 * @phpstan-type ProposalSourceData array{kind: 'previous_month', year: int, month: int, from: 'approved'|'proposal'}
 *     |array{kind: 'last_paid', year: int, month: int, amount_minor_units: int}
 *     |array{kind: 'annual_share', annual_minor_units: int, december_remainder: bool}
 *     |array{kind: 'not_in_previous_month', year: int, month: int}
 */
final class ProposalSource
{
    /**
     * @param  ProposalSourceData  $data
     */
    private function __construct(private readonly array $data) {}

    public static function lastPaid(int $year, int $month, int $amountMinorUnits): self
    {
        return new self(['kind' => 'last_paid', 'year' => $year, 'month' => $month, 'amount_minor_units' => $amountMinorUnits]);
    }

    /**
     * @param  'approved'|'proposal'  $from  the state of the source month
     */
    public static function previousMonth(int $year, int $month, string $from): self
    {
        return new self(['kind' => 'previous_month', 'year' => $year, 'month' => $month, 'from' => $from]);
    }

    public static function annualShare(int $annualMinorUnits, int $month): self
    {
        return new self(['kind' => 'annual_share', 'annual_minor_units' => $annualMinorUnits, 'december_remainder' => $month === 12]);
    }

    public static function notInPreviousMonth(int $year, int $month): self
    {
        return new self(['kind' => 'not_in_previous_month', 'year' => $year, 'month' => $month]);
    }

    /**
     * @return ProposalSourceData
     */
    public function toArray(): array
    {
        return $this->data;
    }
}
