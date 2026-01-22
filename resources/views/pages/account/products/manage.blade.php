@extends('layouts.app')

@section('show-nav', 'true')

<!-- Page head -->
@section('head')

<title>Edit product || {{ env('APP_NAME') }}</title>

@endsection

<!-- Page content -->
@section('content')

<main class="dash products">
    @include('components.account.sidebar', ['page' => 'products'])

    <x-blocks.form class="wst--large wsb--medium bg--normal" container-class="container--x-small">
        <div class="vlx-block__header">
            <div class="btn-group btn-group--left">
                <a class="btn btn--primary btn--small" href="{{ route('dashboard.products') }}">
                    <x-icon icon="arrow-left" size="small" />
                    Go back
                </a>

                @if($mode == "edit")
                    <a class="btn btn--primary btn--small btn--danger" href="{{ route('dashboard.products.trash', $product->id) }}">
                        <x-icon icon="trash" size="small" />
                        Delete
                    </a>
                @endif
            </div>
        </div>

        @if($mode == 'edit')
            @include('components.forms.products.edit', ['product' => $product])
        @elseif($mode == 'delete')
            @include('components.forms.products.trash', ['product' => $product])
        @elseif($mode == 'add')
            @include('components.forms.products.create')
        @endif
    </x-blocks.form>

</main>

@endsection
