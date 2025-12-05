@php
    $fields = $block->fields;
    $id = $block->id ?? null;

    $block_classes = "vlx-header vlx-header--subpage";

    $text = $fields->text ?? '';

    $image = new StdClass();
    $image->url = vlxGetImageUrl($fields->imageUrl);
    $image->alt = $fields->imageAlt ?? '';
@endphp
<section class="{{ $block_classes }}" {{ $id ? "id=$id" : '' }}>
    <div class="container">
        <div class="vlx-text">
            {!! vlxReplacePlaceholders($text) !!}
        </div>
    </div>
    @if ($image->url)
        <div class="vlx-container-bg">
            <img src="{{ $image->url }}" alt="{{ $image->alt }}">
        </div>
    @endif
</section>
