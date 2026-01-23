<div class="vlx-card vlx-card--order js-search-item">
    <div class="vlx-card__header">
        <h3 class="js-searchable">Order {{ $order->id }}</h3>
    </div>
    <div class="vlx-card__body">
        <p><strong>user:</strong> {{ $order->user->name ?? 'Anonymous' }}</p>
        <p><strong>Status:</strong> {{ $order->status->name ?? 'Unknown' }}</p>
        <p><strong>Created at:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
        <p><strong>Last updated:</strong> {{ $order->updated_at->format('d-m-Y') }}</p>

    </div>
    <div class="vlx-card__footer">
        @if (vlxCheckPermission('orders.edit'))
            <a href="{{ route('dashboard.orders.edit', $order->id) }}" class="btn btn--primary btn--small">
                <x-icon icon="pen-to-square" size="small" />
                Edit
            </a>
        @endif
        @if (vlxCheckPermission('orders.show'))
            <a href="{{ route('dashboard.orders.show', $order->id) }}" class="btn btn--info btn--small">
                <x-icon icon="eye" size="small" />
                View
            </a>
        @endif

    </div>
</div>
