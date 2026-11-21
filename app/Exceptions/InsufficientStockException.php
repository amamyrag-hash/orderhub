<?php

namespace App\Exceptions;

use App\Models\Product;
use Override;
use RuntimeException;
use Throwable;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly Product $product ,
        public readonly int $requested)
    {
        parent::__construct(
            "کافی نیست {$product->name} موجودی محصول" . 
             "{$requested} درخواستی  {$product->stock} موجودی"
        );
        
    }
}