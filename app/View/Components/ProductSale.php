<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Product;

class ProductSale extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $product_list = Product::select('id', 'name', 'price_root', 'price_sale', 'slug','thumbnail')
        ->where('status', 1)
        ->where('price_sale', '<>', 0)
        ->orderBy('created_at', 'desc')
        ->limit(4)
        ->get();
        return view('components.product-sale',compact('product_list'));
    }
}
