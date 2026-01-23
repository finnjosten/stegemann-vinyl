@extends('layouts.app')

@section('show-nav', 'true')

<!-- Page head -->
@section('head')

<title>Orders || {{ env('APP_NAME') }}</title>

@endsection

<!-- Page content -->
@section('content')

<main class="dash orders">
    @include('components.account.sidebar', ['page' => 'order'])

    <section class="vlx-block vlx-block--dash-orders wst--large wsb--medium bg--normal">
        <div class="container">
            @if (!empty($orders))

                <div class="vlx-block__header">
                    <div class="vlx-form">
                        <div class="vlx-form__box vlx-form__box--hor">
                            <div class="vlx-input-group">
                                <x-forms.input type="text" name="search" placeholder="Search orders..." class="js-search-input" />
                                <span class="vlx-icon--wrapper">
                                    <x-icon icon="magnifying-glass" size="small" />
                                </span>
                            </div>
                            <div class="vlx-input-group">
                                <p class="js-search-count">{{ count($orders) }} @if (count($orders) > 1) results @else result @endif</p>
                            </div>
                        </div>
                    </div>
                    @if (vlxCheckPermission('orders.create'))
                        <div class="btn-group btn-group--right">
                            <a href="{{ route('dashboard.orders.create') }}" class="btn btn--primary btn--small">
                                <x-icon icon="plus" size="small" />
                                Add order
                            </a>
                        </div>
                    @endif
                </div>

                <div class="inner d-grid js-search-items">
                    @foreach ($orders as $order)
                        <x-cards.order :order="$order" />
                    @endforeach
                </div>

            @else

                <div class="vlx-empty">
                    <h2>No orders found</h2>
                    <p>It seems you don't have any orders yet.</p>
                </div>

            @endif
        </div>
    </section>
</main>

@endsection
