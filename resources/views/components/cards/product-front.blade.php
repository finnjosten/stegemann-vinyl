@php
    use App\Models\Media;

    $media = Media::where('id', $product->media_id)->first();
@endphp

<div class="vlx-card vlx-card--media js-search-item">
    <div class="vlx-card__header">
        @if ($media->isImage())
            <img src="{{ Storage::disk('public')->url($media->file_path) }}" alt="" class="aspect--3-2" loading="lazy">
        @endif
        <h3 class="js-searchable">{{ $product->name }}</h3>
    </div>
    <div class="vlx-card__body">
        <p>€{{ $product->price }}</p>
    </div>
    <div class="vlx-card__footer btn-group btn-group--center btn-group--vert">
        <a href="{{ route('products.detail', $product->id) }}" class="btn btn--primary btn--small">
            Bekijk
        </a>
    </div>
</div>