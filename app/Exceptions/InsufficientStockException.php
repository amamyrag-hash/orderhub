<?php

namespace App\Exceptions;

use App\Models\Product;
use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly Product $product,
        public readonly int $requested)
    {
        parent::__construct(
            "کافی نیست {$product->name} موجودی محصول".
             "{$requested} درخواستی  {$product->stock} موجودی"
        );

    }
}
