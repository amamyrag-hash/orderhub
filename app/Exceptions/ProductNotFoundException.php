<?php

namespace App\Exceptions;

use RuntimeException;

class ProductNotFoundException extends RuntimeException
{
    public function __construct(
        public readonly int $productId
    ) {
        parent::__construct("پیدا نشد {$productId}محصول با شناسه");
    }
}
