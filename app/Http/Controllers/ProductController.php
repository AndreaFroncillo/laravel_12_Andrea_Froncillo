<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public $json;
    public $products;
    public function __construct() {
        $filePath = storage_path('app/products.json');
    
        if (!File::exists($filePath)) {
            throw new \Exception("Il file JSON non esiste!");
        }
    
        $this->json = File::get($filePath);
        $this->products = json_decode($this->json, true) ?? [];
    }
    
     

    public function product() {
        return view('product.product', ['products' => $this->products]); 
    }

    public function detail($id) {
        $product = collect($this->products)->firstWhere('id', $id);
    
        if (!$product) {
            abort(404, "Prodotto non trovato");
        }
    
        return view('product.detail', ['product' => $product]);

        
    }


    
}
