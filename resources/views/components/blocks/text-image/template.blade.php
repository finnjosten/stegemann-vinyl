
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
    $btns = $fields->buttons ?? [];
@endphp
<section class="{{ $block_classes }}" {{ $id ? "id=$id" : '' }}>
    <div class="{{ $container_classes }}">
        <div class="vlx-text">
            {!! vlxReplacePlaceholders($text) !!}
            @if (count($btns) > 0)
                <div class="container">
                    <div class="btn-group btn-group--left">
                        @foreach ($btns as $btn)
                            <a href="{{ $btn->url }}" class="btn btn--{{ $btn->style ?? 'primary' }} btn--small" {{ $btn->target ? 'target="' . $btn->target . '"' : '' }}>
                                {{ $btn->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
        <div class="vlx-image">
            @if (isset($image))
                <img src="{{ $image->url }}" alt="{{ $image->alt ?? '' }}" class="vlx-image__img">
            @endif
        </div>
    </div>
</section>
