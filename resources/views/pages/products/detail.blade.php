@extends('layouts.app')

@php 
    use App\Models\Product;
    use Illuminate\Mail\Markdown;

    // Check if $product is a product model
    if (!isset($product) || !is_a($product, Product::class)) {
        $product = Product::where('id', $product)->first();
    }

    if (!isset($product) || !$product) {
        abort(404);
    }
@endphp

{{-- Page head --}}
@section('head')

<title>{{ $product->name }} || {{ env('APP_NAME') }}</title>

@endsection

@php
    $blocks = [];

    /* $blocks[] = (object) [
        'id' => null,
        'template' => 'header-subpage',
        'fields' => (object) [
            'text' => "<h1>" . htmlspecialchars($product->name) . "</h1>",
            'imageUrl' => null,
            'imageAlt' => null,
        ],
    ]; */

    $blocks[] = (object) [
        'id' => null,
        'template' => 'text-image',
        'fields' => (object) [
            // Settings
            "wst" => "large",
            "wsb" => "medium",
            "bg" => "dark",

            "split" => "50-50",
            "mediaAlign" => "left",

            // Content
            "text" => "<h2>" . htmlspecialchars($product->name) . "</h2><h3>€" . htmlspecialchars(number_format($product->price, 2)) . "</h3>",
            "imageUrl" => "id:" . $product->media_id, 
            'buttons' => [
                (object) [
                    'title' => 'Voeg toe aan winkelmand',
                    'url' => route('pages.cart') . "?id=" . $product->id,
                    'style' => 'primary',
                    'target' => null,
                ],
            ],
        ],
    ];

    $blocks[] = (object) [
        'id' => null,
        'template' => 'text',
        'fields' => (object) [
            // Settings
            "wst" => "medium",
            "wsb" => "medium",
            "bg" => "normal",

            // Content
            "text1" => Markdown::parse($product->description),
        ],
    ];

    $blocks[] = (object) [
        'id' => null,
        'template' => 'text',
        'fields' => (object) [
            // Settings
            "wst" => "medium",
            "wsb" => "medium",
            "bg" => "dark",

            // Content
            "text1" => Markdown::parse($product->specifications),
        ],
    ];
@endphp

{{-- Page content --}}
@section('content')
<main class="vlx-detail vlx-detail--product">
    @foreach ($blocks as $block)
        @if(view()->exists('components.blocks.' . $block->template . '.template'))
            <x-dynamic-component :component="'blocks.' . $block->template . '.template'" :block="$block" />
        @endif
    @endforeach
</main>
@endsection

