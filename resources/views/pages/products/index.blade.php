@extends('layouts.app')

@php 
    use App\Models\Product;

    $products = Product::all();
@endphp

{{-- Page head --}}
@section('head')

<title>Producten || {{ env('APP_NAME') }}</title>

@endsection

{{-- Page content --}}
@section('content')
<main class="vlx-archive vlx-archive--product">

    @php
        $headerBlock = new stdClass();
        $headerBlock->id = null;
        $headerBlock->template = "header-subpage";
        $headerBlock->fields = new stdClass();
        $headerBlock->fields->text = "<h1>Onze Producten</h1>";
        $headerBlock->fields->imageUrl = null;
        $headerBlock->fields->imageAlt = null;
    @endphp
    <x-dynamic-component :component="'blocks.' . $headerBlock->template . '.template'" :block="$headerBlock" />

    <section class="vlx-block vlx-block--products wst--large wsb--medium bg--dark">
        <div class="container">
            @if (!empty($products))

                <div class="vlx-block__header">
                    <div class="vlx-form">
                        <div class="vlx-form__box vlx-form__box--hor">
                            <div class="vlx-input-group">
                                <x-forms.input type="text" name="search" placeholder="Search products..." class="js-search-input" />
                                <span class="vlx-icon--wrapper">
                                    <x-icon icon="magnifying-glass" size="small" />
                                </span>
                            </div>
                            <div class="vlx-input-group">
                                <p class="js-search-count">{{ count($products) }} @if (count($products) > 1) results @else result @endif</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="inner d-grid js-search-items">
                    @foreach ($products as $product)
                        <x-cards.product-front :product="$product" />
                    @endforeach
                </div>

            @else

                <div class="vlx-empty">
                    <h2>No products found</h2>
                    <p>It seems you don't have any products yet.</p>
                </div>

            @endif
        </div>
    </section>
</main>
@endsection