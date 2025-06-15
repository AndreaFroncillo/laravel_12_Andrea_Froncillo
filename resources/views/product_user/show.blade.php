<x-layout>
    <header class="header">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-md-6 d-flex justify-content-center">
                    <h1 class="text-center">
                        Prodotto con id {{$productUser->id}}
                    </h1>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="card" style="width: 18rem;">
                    <img src="{{Storage::url($productUser->img)}}" class="card-img-top" alt="{{$productUser->name}}">
                    <div class="card-body">
                        <h4 class="card-title">{{$productUser->name}}</h4>
                        <h5 class="card-title">{{$productUser->category}}</h5>
                        <p class="card-subtitle">{{$productUser->description}}</p>
                        <p class="card-text">{{$productUser->price}}</p>
                        <a href="{{route('product_users.show', compact('productUser'))}}" class="btn btn-primary">Dettaglio Prodotto</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <form action="{{route('product_users.delete', compact('productUser'))}}" method="POST" class="d-flex justify-content-center">
            @csrf 
            @method('DELETE')
            <button class="btn btn-danger mt-5 mb-5" type="submit">Elimina il Prodotto</button>
        </form>
    </div>
</x-layout>