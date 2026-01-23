@extends('layouts.app')

@section('show-nav', 'true')

<!-- Page head -->
@section('head')

<title>Edit page || {{ env('APP_NAME') }}</title>

<link rel="stylesheet" href="/js/wysiwyg/ui/trumbowyg.min.css">
<script src="/js/wysiwyg/trumbowyg.min.js" defer></script>

@if (env('APP_ENV') == 'local' || env('APP_ENV') == 'development')
    <link rel="stylesheet" href="/css/block-editor.css?{{ time() }}">
    <script src="/js/block-editor.js?{{ time() }}"></script>
@else 
    <link rel="stylesheet" href="/css/block-editor.min.css?{{ time() }}">
    <script src="/js/block-editor.min.js?{{ time() }}"></script>
@endif

@php
    $jsonBlockTypes = json_encode(vlxGetBlockTypes(), JSON_PRETTY_PRINT);
    $jsonBlockSettings = trim(file_get_contents(storage_path('app/blocks/settings.json')));
@endphp

<script>
    const defaultFields = JSON.parse(`{!! $jsonBlockSettings !!}`);
    const blockTypes = JSON.parse(`{!! $jsonBlockTypes !!}`);
</script>

@endsection

<!-- Page content -->
@section('content')

<main class="dash pages">
    @include('components.account.sidebar', ['page' => 'pages'])

    <x-blocks.form class="wst--large wsb--medium bg--normal">
        <div class="vlx-block__header">
            <div class="btn-group btn-group--left">
                <a class="btn btn--primary btn--small" href="{{ route('dashboard.pages') }}">
                    <x-icon icon="arrow-left" size="small" />
                    Go back
                </a>

                @if($mode == "edit")
                    <a class="btn btn--primary btn--small btn--danger" href="{{ route('dashboard.pages.trash', $page->id) }}">
                        <x-icon icon="trash" size="small" />
                        Delete
                    </a>
                @endif
            </div>
        </div>

        @if($mode == 'delete')
            @include('components.forms.pages.trash', ['page' => $page])
        @elseif($mode == 'edit')
            @include('components.forms.pages.edit', ['page' => $page])
        @elseif($mode == 'add')
            @include('components.forms.pages.create')
        @endif
    </x-blocks.form>
</main>

@endsection
