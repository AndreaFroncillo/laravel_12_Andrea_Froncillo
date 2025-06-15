<x-layout>
    <header class="header">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-md-6 d-flex justify-content-center">
                    <h1 class="text-center">
                        Inserisci un nuovo Prodotto
                    </h1>
                </div>
            </div>
        </div>
    </header>



    <x-display-message />
    <x-display-errors />

    <div class="container">
        <div class="row mt-5 justify-content-center">
            <div class="col-12 col-md-6 justify-content-center my-5">
                <form class="rounded-4 shadow bg-secondary-subtle p-3" method="POST" action="{{route('product_users.update', compact('productUser'))}}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome del Prodotto</label>
                        <input name="name" type="text" value="{{$productUser->name}}" class="form-control" id="name">
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Categoria del Prodotto</label>
                        <input name="category" type="text" value="{{$productUser->category}}" class="form-control" id="category">
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Prezzo del Prodotto</label>
                        <input name="price" type="number" id="price" class="form-control" value="{{$productUser->price}}">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Descrizione del Prodotto</label>
                        <textarea name="description" id="description" class="form-control" cols="30" rows="10">{{$productUser->description}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="img" class="form-label">Inserisci Immagine</label>
                        <input name="img" type="file" class="form-control d-flex me-3" id="img">
                    </div>
                    <button type="submit" class="btn btn-primary">Crea Prodotto</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>