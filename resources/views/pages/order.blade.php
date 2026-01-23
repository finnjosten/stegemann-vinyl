@extends('layouts.app')

<!-- Page head -->
@section('head')

<title>Winkelmand || {{ env('APP_NAME') }}</title>

@endsection

@php
    use App\Models\Product;

    $id = intval(request()->query('id'));
    $newItem = null;

    if ($id) {
        $product = Product::where('id', $id)->first();

        if ($product) {
            $newItem = (object) [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
            ];
        }
    }

@endphp

<!-- Page content -->
@section('content')

<main>
    <section class="vlx-block vlx-block--cart wst--large wsb--medium bg--normal">
        <div class="container">
            <div class="inner" id="vlx-cart"></div>
            <div class="inner wst--small">
                <form method="POST" class="vlx-form" action="{{ route('pages.order.store') }}">
                    @csrf
                    <input type="hidden" name="products" id="products" value="">
                    <input type="hidden" name="price" id="price" value="">

                    <div class="vlx-form__box vlx-form__box--hor">
                        @auth
                            <x-forms.input label="E-mail address" name="email" type="email" desc="Gezien u bent ingelogd hebben we uw e-mailadres al ingevuld. Mocht u een andere willen gebruiken voor dat dan in." value="{{ auth()->user()->email }}" attrs="required" />
                        @endauth
                        @guest
                            <x-forms.input label="E-mail address" name="email" type="email" desc="Gezien u niet bent ingelogd, vragen wij om een e-mailadres op te geven zodat we weten voor wie de bestelling is. Mocht u een account willen aanmaken doe dit dan eerst, uw producten zullen in uw winkelmandje blijven staan." value="{{ old('email') }}" attrs="required" />
                        @endguest
                    </div>

                    <div class="vlx-form__box">
                        <button type="submit" name="update" class="btn btn--success btn--small">
                            <x-icon icon="floppy-disk" size="small" />
                            Reserveer producten
                        </button>
                    </div>

                    <div class="vlx-form__box">
                        <p class="vlx-form__note">De totaal prijs die word weergeven is de verwachte totaalprijs van uw bestelling. Mogelijk dat de prijs nog kan wijzigen. De uiteindelijke prijs wordt bepaald bij het afhalen van uw bestelling.</p>
                        <br>
                        <p class="vlx-form__note">Nadat u op "Reserveer producten" heeft geklikt, ontvangt u een e-mail ter bevestiging van uw bestelling. Wij zullen uw bestelling zo snel mogelijk verwerken. Nadat deze verwerkt is kun je hem op komen halen in de winkel.</p>
                    </div>

                </form>
            </div>
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        initCart();
    });

    function initCart() {
        const cartContainer = document.getElementById('vlx-cart');
        const cartItems = JSON.parse(localStorage.getItem('vlxCart')) || [];

        if (cartItems.length === 0) {
            // Redirect terug naar home met een melding dat de winkelmand leeg is
            window.location.href = "{{ route('products.index') }}";
            return;
        }

        let cartHTML = '<div class="vlx-table-wrapper"><table class="vlx-table vlx-table--cart"><thead><tr><th>Product</th><th>Aantal</th><th>Prijs</th><th>Verwacht totaal</th></tr></thead><tbody>';

        let grandTotal = 0;

        cartItems.forEach(item => {
            const itemPrice = parseFloat(item.price);
            const itemTotal = itemPrice * item.quantity;
            grandTotal += itemTotal;

            cartHTML += `
                <tr>
                    <td>${item.name}</td>
                    <td>${item.quantity}</td>
                    <td>€${itemPrice.toFixed(2)}</td>
                    <td>€${itemTotal.toFixed(2)}</td>
                </tr>
            `;
        });

        cartHTML += `</tbody><tfoot><tr><td colspan="2"><strong>Verwacht totaal:</strong></td><td colspan="2">€${grandTotal.toFixed(2)}</td></tr></tfoot></table></div>`;

        cartContainer.innerHTML = cartHTML;
        document.getElementById('products').value = JSON.stringify(cartItems);
        document.getElementById('price').value = grandTotal.toFixed(2);
    }
</script>
@endsection