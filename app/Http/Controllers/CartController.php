<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $productId => $item) {
            $product = Product::with('vendor')->find($productId);
            if ($product) {
                // Fiyatı TL olarak al
                $priceInTry = $product->getPriceInTry();
                
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'price' => $priceInTry,
                    'subtotal' => $priceInTry * $item['quantity']
                ];
                $total += $priceInTry * $item['quantity'];
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);
        
        $product = Product::find($productId);
        
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Ürün bulunamadı']);
        }
        
        // Onaylanmamış ürünler sepete eklenemez
        if (!$product->admin_approved || $product->admin_rejected) {
            return response()->json(['success' => false, 'message' => 'Bu ürün şu anda satışa sunulmamaktadır.']);
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'quantity' => $quantity,
                'added_at' => now()
            ];
        }

        session()->put('cart', $cart);
        
        return response()->json([
            'success' => true, 
            'message' => 'Ürün sepete eklendi',
            'cart_count' => array_sum(array_column($cart, 'quantity'))
        ]);
    }

    public function update(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            
            session()->put('cart', $cart);
            
            return response()->json(['success' => true, 'message' => 'Sepet güncellendi']);
        }
        
        return response()->json(['success' => false, 'message' => 'Ürün bulunamadı']);
    }

    public function remove(Request $request)
    {
        $productId = $request->input('product_id');
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
            
            return response()->json(['success' => true, 'message' => 'Ürün sepetten kaldırıldı']);
        }
        
        return response()->json(['success' => false, 'message' => 'Ürün bulunamadı']);
    }

    public function clear()
    {
        session()->forget('cart');
        
        return response()->json(['success' => true, 'message' => 'Sepet temizlendi']);
    }

    public function getCount()
    {
        $cart = session()->get('cart', []);
        $count = array_sum(array_column($cart, 'quantity'));
        
        return response()->json(['count' => $count]);
    }
}