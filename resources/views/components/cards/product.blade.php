<div class="vlx-card vlx-card--product js-search-item">
    <div class="vlx-card__header">
        <h3 class="js-searchable">{{ $product->name }}</h3>
    </div>
    <div class="vlx-card__body">
        <p><strong>Price:</strong> {{ $product->price }}</p>
        <p><strong>Stock:</strong> {{ $product->stock }}</p>
        <p><strong>Created at:</strong> {{ $product->created_at->format('d-m-Y') }}</p>
        <p><strong>Last updated:</strong> {{ $product->updated_at->format('d-m-Y') }}</p>

    </div>
    <div class="vlx-card__footer">
        <a href="{{ route('dashboard.products.edit', $product->id) }}" class="btn btn--primary btn--small">
            <x-icon icon="pen-to-square" size="small" />
            Edit
        </a>
    </div>
</div>