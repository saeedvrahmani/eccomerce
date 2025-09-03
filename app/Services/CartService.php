<?php

namespace App\Services;

use \Cart;
use App\Services\Base\BaseService;
use App\Services\products\ProductService;
use App\Services\products\ProductVariationService;



class CartService extends BaseService
{
    protected ProductService $productService;
    protected ProductVariationService $productVariationService;

    public function __construct(
        ProductService          $productService,
        ProductVariationService $productVariationService,
    )
    {
        $this->productService = $productService;
        $this->productVariationService = $productVariationService;
    }

    public function addToCart(array $data): bool|string
    {
        $product = $this->productService->find($data['product_id']);
        $productVariation = $this->productVariationService->find(json_decode($data['variation'])->id);
        if ($data['qtybutton'] > $productVariation->quantity) {
            return false;
        }

        $rowId = $product->id . '-' . $productVariation->id;

        if (Cart::get($rowId) == null) {
            Cart::add(array(
                'id' => $rowId,
                'name' => $product->name,
                'price' =>
                    $productVariation->is_sale
                        ? $productVariation->sale_price
                        : $productVariation->price,
                'quantity' => $data['qtybutton'],
                'attributes' => $productVariation->toArray(),
                'associatedModel' => $product
            ));
        } else {
            return true;
        }
        return 'exists';
    }
    public function updateCart($request):bool
    {
        foreach ($request->qtybutton as $rowId => $quantity) {

            $item = Cart::get($rowId);

            if ($quantity > $item->attributes->quantity) {
                return false;
            }
            Cart::update($rowId, array(
                'quantity' => array(
                    'relative' => false,
                    'value' => $quantity
                ),
            ));
        }
      return true;
    }
}

