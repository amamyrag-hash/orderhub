<?php

use App\Enums\OrderStatus;

test('example', function () {
    expect(true)->toBeTrue();
});

it('returns a lable for every status', function () {
    foreach (OrderStatus::cases() as $status) {
        expect($status->lable())->toBeString()->not->toBeEmpty();
    }
});

it('returns the correct lable for pending', function () {
    expect(OrderStatus::Pending->lable())->toBe('در انتظار برداخت');
});
