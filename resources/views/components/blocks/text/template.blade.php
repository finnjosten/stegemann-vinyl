@php
    $fields = $block->fields;
    $id = $block->id ?? null;

    $block_classes = "vlx-block vlx-block--text";
    $block_classes .= $fields->wst ? " wst--{$fields->wst}" : '';
    $block_classes .= $fields->wsb ? " wsb--{$fields->wsb}" : '';
    $block_classes .= $fields->bg ? " bg--{$fields->bg}" : '';

    $title = $fields->title ?? '';
    $text1 = $fields->text1 ?? '';
    $text2 = $fields->text2 ?? '';
    $btns = $fields->buttons ?? [];

    $both_filled = !empty($text1) && !empty($text2);

    $container_classes = "container";
    if ($both_filled){
        $container_classes .= " d-grid g-32";
        $container_classes .= $fields->split ? " col-split--{$fields->split}" : '';
    }
@endphp
<section class="{{ $block_classes }}" {{ $id ? "id=$id" : '' }}>
    @if ($title)
        <div class="container vlx-block__header">
            <h2 class="vlx-block__title">{{ $title }}</h2>
        </div>
    @endif
    <div class="{{ $container_classes }}">
        <div class="vlx-text">
            {!! vlxReplacePlaceholders($text1) !!}
        </div>
        <div class="vlx-text">
            {!! vlxReplacePlaceholders($text2) !!}
        </div>
    </div>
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
</section>
