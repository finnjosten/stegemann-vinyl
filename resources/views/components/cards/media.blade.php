<div class="vlx-card vlx-card--media js-search-item">
    <div class="vlx-card__header">
        @if ($media->isImage())
            <img src="{{ Storage::disk('public')->url($media->file_path) }}" alt="" class="aspect--3-2" loading="lazy">
        @else
            <img src="{{ Storage::disk('public')->url("media/templates/{$media->file_type}.png") }}" alt="" class="aspect--3-2" loading="lazy">
        @endif
        <h3 class="js-searchable">{{ $media->file_name }}</h3>
    </div>
    <div class="vlx-card__body">
        <p><strong>id:</strong> {{ $media->id }}</p>
        <p><strong>type:</strong> {{ $media->file_type }}</p>
        <p><strong>size:</strong> {{ vlxSizeFormat($media->size) }}</p>
    </div>
    <div class="vlx-card__footer btn-group btn-group--center btn-group--vert">
        <a href="{{ route('dashboard.media.edit', $media->id) }}" class="btn btn--primary btn--small">
            <x-icon icon="pen-to-square" size="small" />
            Edit
        </a>
        <a class="btn btn--link small js-copy" data-copy="{{ Storage::disk('public')->url($media->file_path) }}">
            Copy url
        </a>
    </div>
</div>
