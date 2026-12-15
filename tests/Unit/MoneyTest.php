<?php

use App\Money;

test('example', function () {
    expect(true)->toBeTrue();
});

it('adds two money values with the same currency' , function(){
    $a = new Money(1000 , 'IRR');
    $b = new Money(500 , 'IRR');

    $result = $a->add($b);

    expect($result->amount)->toBe(1500);
    expect($result->currency)->toBe('IRR');
});

it('throwws when adding different currencies' , function(){
    $a = new Money(1000 , 'IRR');
    $b = new Money(500 , 'USD');

    $a->add($b);
})->throws(InvalidArgumentException::class); // یعنی این تست وقتی سبزه که این اکسپشن پرتاب شود

it('does not change the original object when adding' , function(){
    $a = new Money(1000 , 'IRR');
    $b = new Money(500 , 'IRR');

    $a->add($b);

    expect($a->amount)->toBe(1000);
});
