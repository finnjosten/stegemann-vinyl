@extends('layouts.app')

@section('show-nav', 'true')

<!-- Page head -->
@section('head')

<title>Edit order || {{ env('APP_NAME') }}</title>

@endsection

<!-- Page content -->
@section('content')

<main class="dash orders">
    @include('components.account.sidebar', ['page' => 'order'])

    <x-blocks.form class="wst--large wsb--medium bg--normal" container-class="container--x-small">
        <div class="vlx-block__header">
            <div class="btn-group btn-group--left">
                <a class="btn btn--primary btn--small" href="{{ route('dashboard.orders') }}">
                    <x-icon icon="arrow-left" size="small" />
                    Go back
                </a>

                @if($mode == "edit" && vlxCheckPermission('orders.delete'))
                    <a class="btn btn--primary btn--small btn--danger" href="{{ route('dashboard.orders.trash', $order->id) }}">
                        <x-icon icon="trash" size="small" />
                        Delete
                    </a>
                @endif
            </div>
        </div>

        @if($mode == 'edit')
            @include('components.forms.orders.edit', ['order' => $order])
        @elseif($mode == 'view')
            @include('components.forms.orders.view', ['order' => $order])
        @elseif($mode == 'delete')
            @include('components.forms.orders.trash', ['order' => $order])
        @elseif($mode == 'add')
            @include('components.forms.orders.create')
        @endif
    </x-blocks.form>

</main>

@endsection
