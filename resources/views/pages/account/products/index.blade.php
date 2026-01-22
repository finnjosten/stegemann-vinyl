@extends('layouts.app')

@section('show-nav', 'true')

<!-- Page head -->
@section('head')

<title>Products || {{ env('APP_NAME') }}</title>

@endsection

<!-- Page content -->
@section('content')

@php
    $products = App\Models\Product::all();
@endphp

<main class="dash products">
    @include('components.account.sidebar', ['page' => 'products'])

    <section class="vlx-block vlx-block--dash-products wst--large wsb--medium bg--normal">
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
                    <div class="btn-group btn-group--right">
                        <a href="{{ route('dashboard.products.create') }}" class="btn btn--primary btn--small">
                            <x-icon icon="plus" size="small" />
                            Add product
                        </a>
                    </div>
                </div>

                <div class="inner d-grid js-search-items">
                    @foreach ($products as $product)
                        <x-cards.product :product="$product" />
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
