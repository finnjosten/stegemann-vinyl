@extends('layouts.app')

{{-- Page head --}}
@section('head')

<title>{{ $page->title }} || {{ env('APP_NAME') }}</title>

@endsection

{{-- Page content --}}
@section('content')
<main>
    @foreach (json_decode($page->content) as $block)
        @if(view()->exists('components.blocks.' . $block->template . '.template'))
            <x-dynamic-component :component="'blocks.' . $block->template . '.template'" :block="$block" />
        @endif
    @endforeach
</main>
@endsection

