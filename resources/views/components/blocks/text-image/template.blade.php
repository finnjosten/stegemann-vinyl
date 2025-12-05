
@php
    $fields = $block->fields;
    $id = $block->id ?? null;
    $image = new \stdClass();

    $block_classes = "vlx-block vlx-block--text-image";
    $block_classes .= $fields->wst ? " wst--{$fields->wst}" : '';
    $block_classes .= $fields->wsb ? " wsb--{$fields->wsb}" : '';
    $block_classes .= $fields->bg ? " bg--{$fields->bg}" : '';

    $container_classes = "container g-32";
    $container_classes .= $fields->split ? " col-split--{$fields->split}" : '';
    $container_classes .= $fields->mediaAlign ? " media-align--{$fields->mediaAlign}" : '';


    $text       = $fields->text ?? '';
    $image->url = vlxGetImageUrl($fields->imageUrl);
    $image->alt = $fields->imageAlt ?? '';
@endphp
<section class="{{ $block_classes }}" {{ $id ? "id=$id" : '' }}>
    <div class="{{ $container_classes }}">
        <div class="vlx-text">
            {!! vlxReplacePlaceholders($text) !!}
        </div>
        <div class="vlx-image">
            @if (isset($image))
                <img src="{{ $image->url }}" alt="{{ $image->alt ?? '' }}" class="vlx-image__img">
            @endif
        </div>
    </div>
</section>
