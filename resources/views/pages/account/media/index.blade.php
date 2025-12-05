@extends('layouts.app')

@section('show-nav', 'true')

<!-- Page head -->
@section('head')

<title>Media || {{ env('APP_NAME') }}</title>

@endsection

<!-- Page content -->
@section('content')

@php
    $media = App\Models\Media::all();
@endphp

<main class="dash media">
    @include('components.account.sidebar', ['page' => 'media'])

    <section class="vlx-block vlx-block--dash-media wst--large wsb--medium bg--normal">
        <div class="container">
            @if (!empty($media))

                <div class="vlx-block__header">
                    <div class="vlx-form">
                        <div class="vlx-form__box vlx-form__box--hor">
                            <div class="vlx-input-group">
                                <x-forms.input type="text" name="search" placeholder="Search media..." class="js-search-input" />
                                <span class="vlx-icon--wrapper">
                                    <x-icon icon="magnifying-glass" size="small" />
                                </span>
                            </div>
                            <div class="vlx-input-group">
                                <p class="js-search-count">{{ count($media) }} @if (count($media) > 1) results @else result @endif</p>
                            </div>
                        </div>
                    </div>
                    <div class="btn-group btn-group--right">
                        <a href="{{ route('dashboard.media.create') }}" class="btn btn--primary btn--small">
                            <x-icon icon="plus" size="small" />
                            Add media
                        </a>
                    </div>
                </div>

                <div class="inner d-grid js-search-items">
                    @foreach ($media as $mediaItem)
                        <x-cards.media :media="$mediaItem" />
                    @endforeach
                </div>

            @else

                <div class="vlx-empty">
                    <h2>No media found</h2>
                    <p>It seems you don't have any media uploaded yet.</p>
                </div>

            @endif
        </div>
    </section>
</main>

@endsection
