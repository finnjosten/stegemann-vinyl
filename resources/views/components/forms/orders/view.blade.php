<div class="vlx-form">

    <div class="vlx-form__box vlx-form__box--hor">
        <x-forms.input type="number" name="id" label="ID" value="{{ $order->id }}" attrs="readonly" />
        <x-forms.input type="text" name="email" label="Email" value="{{ $order->email }}" attrs="readonly" />
    </div>

    <div class="vlx-form__box">
        <x-forms.input type="text" name="status" label="Status" value="{{ $order->status->name }}" attrs="readonly" />
    </div>

    <div class="vlx-form__box">
        <label class="vlx-input-box__label h4">User</label>
        @if($order->user)
            <div class="vlx-card vlx-card--user-small">
                <div class="vlx-card__header">
                    <p class="strong">{{ $order->user->name }}</p>
                </div>
                <div class="vlx-card__body">
                    <p>{{ $order->user->email }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="vlx-form__box">
        <label class="vlx-input-box__label h4">Products</label>
        @foreach($order->products as $product)
            <div class="vlx-card vlx-card--product-small">
                <div class="vlx-card__header">
                    <p class="strong">{{ $product->name }}</p>
                </div>
                <div class="vlx-card__body">
                    <p>€{{ number_format($product->price, 2, ',', '.') }}</p>
                    <p class="strong">x{{ $product->pivot->product_quantity ?? 1 }}</p>
                </div>
            </div>
        @endforeach
    </div>

</div>
