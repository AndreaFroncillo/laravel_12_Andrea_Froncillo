<x-layout>
    <header class="header">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-md-6 d-flex justify-content-center">
                    <h1 class="text-center">
                        I miei Prodotti
                    </h1>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row">
            @foreach($products_users as $productUser)
            <div class="col-12 col-md-6 mt-5">
                <div class="card" style="width: 18rem;">
                    <img src="{{Storage::url($productUser->img)}}" class="card-img-top" alt="{{$productUser->name}}">
                    <div class="card-body">
                        <h4 class="card-title">{{$productUser->name}}</h4>
                        <h4 class="card-title">{{$productUser->category}}</h4>
                        <p class="card-subtitle">Creato dall'utente {{$productUser->user?->name}}</p>
                        <p class="card-subtitle">{{$productUser->price}} €</p>
                        <p class="card-text">{{$productUser->description}}</p>
                        <a href="{{route('product_users.show', compact('productUser'))}}" class="btn btn-primary">Dettaglio Prodotto</a>
                        @if(auth()->id() === $productUser->user_id)
                            <a href="{{route('product_users.edit', compact('productUser'))}}" class="btn btn-primary mt-3">Modifica il Prodotto</a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-layout>