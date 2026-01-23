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
    <section class="vlx-block vlx-block--cart wst--medium wsb--medium bg--normal">
        <div class="container">
            <div class="inner" id="vlx-cart"></div>
            <div class="vlx-block__footer">
                <div class="btn-group">
                    <a href="{{ route('products.index') }}" class="btn btn--secondary btn--small">
                        <x-icon icon="arrow-left" size="small" />
                        Verder winkelen
                    </a>
                    <a href="{{ route('pages.order') }}" class="btn btn--primary btn--small">
                        Reserveren
                        <x-icon icon="arrow-right" size="small" />
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        initCart();
    });

    let newItem = <?= $newItem ? "`" . json_encode($newItem) . "`" : "''" ?>;

    function initCart() {
        const cartContainer = document.getElementById('vlx-cart');
        const cartItems = JSON.parse(localStorage.getItem('vlxCart')) || [];

        if (newItem && newItem !== 'null') {
            newItem = JSON.parse(newItem);

            const existingItem = cartItems.find(item => item.id === newItem.id);
            if (existingItem) {
                existingItem.quantity += newItem.quantity;
            } else {
                cartItems.push(newItem);
            }
            localStorage.setItem('vlxCart', JSON.stringify(cartItems));
            newItem = null;

            // Remove the query parameter from the URL
            const url = new URL(window.location.href);
            url.searchParams.delete('id');
            window.history.replaceState({}, document.title, url.toString());
        }

        console.log(cartItems);

        if (cartItems.length === 0) {
            cartContainer.innerHTML = '<p>Je winkelmand is leeg.</p>';
            return;
        }

        let cartHTML = '<div class="vlx-table-wrapper"><table class="vlx-table vlx-table--cart"><thead><tr><th>Product</th><th>Aantal</th><th>Prijs</th><th>Totaal</th><th></th></tr></thead><tbody>';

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
                    <td><button class="btn btn--link btn--small js-remove-item" data-id="${item.id}">Verwijderen</button></td>
                </tr>
            `;
        });

        cartHTML += `</tbody><tfoot><tr><td colspan="3"><strong>Totaal:</strong></td><td colspan="2">€${grandTotal.toFixed(2)}</td></tr></tfoot></table></div>`;

        cartContainer.innerHTML = cartHTML;

        document.querySelectorAll('.js-remove-item').forEach(button => {
            button.addEventListener('click', function () {
                const itemId = this.getAttribute('data-id');
                removeFromCart(itemId);
                initCart();
            });
        });
    }

    function removeFromCart(itemId) {
        let cartItems = JSON.parse(localStorage.getItem('vlxCart')) || [];
        cartItems = cartItems.filter(item => item.id != itemId);
        localStorage.setItem('vlxCart', JSON.stringify(cartItems));
    }
</script>
@endsection