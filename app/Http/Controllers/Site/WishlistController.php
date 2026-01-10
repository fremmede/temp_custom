<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\Admin\Product\ProductInterface;
use App\Repositories\Interfaces\Site\WishlistInterface;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    protected $wishlist;

    public function __construct(WishlistInterface $wishlist)
    {
        $this->wishlist = $wishlist;
    }

    public function wishlists(): \Illuminate\Http\JsonResponse
    {
        try {
            $data = [
                'wishlists' => $this->wishlist->userWishlist(8)
            ];
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ]);
        }
    }

    public function addToWishlist($id, ProductInterface $product): \Illuminate\Http\JsonResponse
    {
        try {
            $wishlist = $this->wishlist->addOrRemove($id, authId());
        
            $data = [
                'wishlist' => $wishlist,
                'wishlists' => $this->wishlist->getHeaderWishlist(),
                'success' => $wishlist ? __('Added Successfully') : __('Removed Successfully'),
            ];
        
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ]);
        }
    }

    public function wishlistProductRemove(WishlistInterface $wishlist, $id): \Illuminate\Http\JsonResponse
    {
        try {
            $data = [
                'wishlist' => $wishlist->wishlistProductRemove($id),
                'totalWishlist' => $wishlist->getHeaderWishlist(),
                'success' => __('Removed Successfully'),
            ];
            return response()->json($data);
        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage()
            ]);
        }
    }
}
