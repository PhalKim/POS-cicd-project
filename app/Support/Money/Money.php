<?php

namespace App\Support\Money;

use Brick\Math\BigDecimal;
use Brick\Math\BigRational;
use Brick\Math\RoundingMode;

/**
 * Currency math for USD (integer cents) and KHR (integer riel).
 *
 * Prices are stored in USD. KHR amounts use the branch's exchange rate
 * (riel per 1 USD) and are rounded to the nearest 100 riel, because
 * smaller riel notes are not in everyday use.
 */
final class Money
{
    public const KHR_ROUNDING = 100;

    /** Converts USD cents to riel, rounded half up to the nearest 100 riel. */
    public static function usdCentsToKhr(int $cents, int $khrPerUsd): int
    {
        return self::roundKhr(BigRational::of($cents * $khrPerUsd)->dividedBy(100));
    }

    /**
     * A payment is enough when it covers the exact USD total or the KHR total
     * shown to the customer (rounded to 100 riel), so paying either displayed
     * total always completes the sale.
     */
    public static function isPaid(int $totalCents, int $paidCents, int $paidKhr, int $khrPerUsd): bool
    {
        return self::rawChangeCents($totalCents, $paidCents, $paidKhr, $khrPerUsd) >= 0
            || self::rawChangeKhr($totalCents, $paidCents, $paidKhr, $khrPerUsd) >= 0;
    }

    /**
     * Change in USD cents, rounded half up to the cent. Zero or more when the
     * payment is enough; negative (the shortfall) when it is not.
     */
    public static function changeCents(int $totalCents, int $paidCents, int $paidKhr, int $khrPerUsd): int
    {
        $change = self::rawChangeCents($totalCents, $paidCents, $paidKhr, $khrPerUsd);

        return self::isPaid($totalCents, $paidCents, $paidKhr, $khrPerUsd) ? max(0, $change) : $change;
    }

    /**
     * Change in riel against the rounded KHR total, rounded to 100 riel. Zero
     * or more when the payment is enough; negative (the shortfall) when it is not.
     */
    public static function changeKhr(int $totalCents, int $paidCents, int $paidKhr, int $khrPerUsd): int
    {
        $change = self::rawChangeKhr($totalCents, $paidCents, $paidKhr, $khrPerUsd);

        return self::isPaid($totalCents, $paidCents, $paidKhr, $khrPerUsd) ? max(0, $change) : $change;
    }

    private static function rawChangeCents(int $totalCents, int $paidCents, int $paidKhr, int $khrPerUsd): int
    {
        $paidInCents = BigRational::of($paidCents)->plus(BigRational::of($paidKhr * 100)->dividedBy($khrPerUsd));

        return $paidInCents->minus($totalCents)->toScale(0, RoundingMode::HALF_UP)->toInt();
    }

    private static function rawChangeKhr(int $totalCents, int $paidCents, int $paidKhr, int $khrPerUsd): int
    {
        $paidInKhr = BigRational::of($paidKhr)->plus(BigRational::of($paidCents * $khrPerUsd)->dividedBy(100));

        return self::roundKhr($paidInKhr->minus(self::usdCentsToKhr($totalCents, $khrPerUsd)));
    }

    private static function roundKhr(BigRational $khr): int
    {
        return BigDecimal::of($khr->dividedBy(self::KHR_ROUNDING)->toScale(0, RoundingMode::HALF_UP))
            ->multipliedBy(self::KHR_ROUNDING)
            ->toInt();
    }
}
