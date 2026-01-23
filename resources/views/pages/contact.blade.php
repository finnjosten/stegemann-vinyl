@extends('layouts.app')

<!-- Page head -->
@section('head')

<title>Contact || {{ env('APP_NAME') }}</title>

@endsection

@php
    $headerBlock = new stdClass();
    $headerBlock->id = null;
    $headerBlock->template = "header-subpage";
    $headerBlock->fields = new stdClass();
    $headerBlock->fields->text = "<h1>Contact</h1>";
    $headerBlock->fields->imageUrl = null;
    $headerBlock->fields->imageAlt = null;
@endphp

<!-- Page content -->
@section('content')

<main>
    <x-dynamic-component :component="'blocks.' . $headerBlock->template . '.template'" :block="$headerBlock" />
        
    <x-blocks.form class="wst--medium wsb--medium" container-class="container--x-small">
        @include('components.forms.contact.create')
    </x-blocks.form>
</main>

@endsection
