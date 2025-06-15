<x-layout>
    <header class="header">
        <div class="container h-100">
            <div class="row justify-content-center align-items-center h-100">
                <div class="col-12 col-md-6 d-flex justify-content-center">
                    <h1 class="text-center">
                        Dettaglio del Prodotto
                    </h1>
                </div>
            </div>
        </div>
    </header>

    
    <section>
        <div class="container w-100">
            <div class="row justify-content-center align-items-center w-100">
                <div class="col-1 mt-5 col-md-6">
                    <div class="card" style="width: 18rem;">
                        <img src="{{$product['img']}}" class="card-img-top img-fluid" alt="Immagine del prodotto">
                        <div class="card-body">
                            <h4 class="card-title">{{$product['product_name']}}</h4>
                            <h5 class="card-text">{{$product['product_category']}}</h5>
                            <p class="card-text">{{$product['product_description']}}</p>
                            <p class="card-text">{{$product['product_price']}} €</p>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </section>
</x-layout>