<?php

use App\Discount\FixedAmountDiscount;
use App\Discount\PercentageDiscount;
use App\Money;

test('example', function () {
    expect(true)->toBeTrue();
});

it('applies a percentage discount', function () {
    $a = new PercentageDiscount(10);

    $result = $a->apply(new Money(1000, 'USD'));

    expect($result->amount)->toBe(900);
});

it('applies a fixed discount', function () {
    $a = new FixedAmountDiscount(new Money(100, 'USD'));

    $result = $a->apply(new Money(1000, 'USD'));

    expect($result->amount)->toBe(900);
});

it('never returns a nagetive amount', function () {
    $a = new FixedAmountDiscount(new Money(5000, 'USD'));

    $result = $a->apply(new Money(1000, 'USD'));

    expect($result->amount)->toBeGreaterThanOrEqual(0); // یعنی مقدار باید بزرگتر یا اندازه صفر باشد
});
