<?php

namespace App\Http\Controllers;

use App\Models\ProductUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProductRequest;

class ProductUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products_users = ProductUser::all();

        return view('product_user.index', compact("products_users"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return view('product_user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        
        $productUser = ProductUser::create([


            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'price' => $request->price,
            'user_id' => Auth::user()->id
            // 'img' => $request->file('img')?->store('img', 'public')
        ]);

        if($request->file('img')){
            $productUser->img = $request->file('img')->store('img', 'public');
            $productUser->save();
        }

        return redirect()->back()->with('message', 'Prodotto inserito con successo');
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductUser $productUser)
    {
        return view('product_user.show', compact('productUser'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductUser $productUser)
    {
        return view('product_user.edit', compact('productUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, ProductUser $productUser)
{
    $productUser->update([
        'name' => $request->name,
        'category' => $request->category,
        'price' => $request->price,
        'description' => $request->description,
    ]);
    
    if ($request->img) {
        $request->validate(['img' => 'image']);
        $productUser->update([
            $productUser->img = $request->file('img')->store('img', 'public'),
        ]);
    }

    return redirect()->route('product_users.index')->with('message', 'Prodotto modificato con successo');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductUser $productUser)
    {
        $productUser->delete();
        return redirect()->route('home')->with('message', 'Hai correttamente eliminato il prodotto');
    }
}
