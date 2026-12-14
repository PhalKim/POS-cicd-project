<?php

use App\Support\Money\Money;

// SALE-004
it('converts 12.50 USD at 4,100 to 51,300 riel', function () {
    expect(Money::usdCentsToKhr(1250, 4100))->toBe(51300);
});

it('rounds riel half up at the 50 riel boundary', function (int $cents, int $rate, int $expectedKhr) {
    expect(Money::usdCentsToKhr($cents, $rate))->toBe($expectedKhr);
})->with([
    '49.99 riel rounds down' => [1, 4999, 0],
    '50.00 riel rounds up' => [1, 5000, 100],
    '51,237.50 riel rounds down' => [1250, 4099, 51200],
    '51,250.00 riel rounds up' => [1250, 4100, 51300],
]);

// SALE-005
it('gives change in either currency for a mixed KHR and USD payment', function () {
    // 20,000 KHR + 8.00 USD for 12.50 USD at 4,100.
    expect(Money::changeCents(1250, 800, 20000, 4100))->toBe(38)
        ->and(Money::changeKhr(1250, 800, 20000, 4100))->toBe(1500);
});

it('gives change for a USD-only payment', function () {
    // 20.00 USD for 12.50 USD at 4,100: 7.50 USD, or 82,000 - 51,300 = 30,700 riel.
    expect(Money::changeCents(1250, 2000, 0, 4100))->toBe(750)
        ->and(Money::changeKhr(1250, 2000, 0, 4100))->toBe(30700);
});

it('returns the shortfall as negative change when the payment is short', function () {
    // 50,000 KHR for 12.50 USD at 4,100: short 1,300 riel, about 0.30 USD.
    expect(Money::isPaid(1250, 0, 50000, 4100))->toBeFalse()
        ->and(Money::changeCents(1250, 0, 50000, 4100))->toBe(-30)
        ->and(Money::changeKhr(1250, 0, 50000, 4100))->toBe(-1300);
});

it('accepts the exact USD total even when the KHR total rounds up', function () {
    // 0.50 USD at 4,100 is 2,050 riel, shown as 2,100.
    expect(Money::isPaid(50, 50, 0, 4100))->toBeTrue()
        ->and(Money::changeCents(50, 50, 0, 4100))->toBe(0)
        ->and(Money::changeKhr(50, 50, 0, 4100))->toBe(0);
});

it('accepts the displayed KHR total even when it rounds down', function () {
    // 12.01 USD at 4,100 is 49,241 riel, shown as 49,200; 49,200 riel is 12.00 USD.
    expect(Money::isPaid(1201, 0, 49200, 4100))->toBeTrue()
        ->and(Money::changeCents(1201, 0, 49200, 4100))->toBe(0)
        ->and(Money::changeKhr(1201, 0, 49200, 4100))->toBe(0);
});

it('rejects a payment one riel note short of the displayed KHR total', function () {
    expect(Money::isPaid(1201, 0, 49100, 4100))->toBeFalse();
});
