<form method="POST" class="vlx-form" action="{{ route('dashboard.products.update', $product->id) }}">
    @csrf

    <div class="vlx-form__box vlx-form__box--hor">
        <x-forms.input label="Name" name="name" type="text" value="{{ old('name', $product->name) }}" attrs="required maxlength=255" />
        <x-forms.input label="Price" name="price" type="number" value="{{ old('price', $product->price) }}" attrs="required min=0 max=100000000000 step=0.01" />
    </div>

    <div class="vlx-form__box vlx-form__box--hor">
        <x-forms.input label="Stock" name="stock" type="number" value="{{ old('stock', $product->stock) }}" attrs="required min=0 max=2147483647 step=1" />
        <x-forms.input label="Media ID" name="media_id" type="number" value="{{ old('media_id', $product->media_id) }}" attrs="required min=0 step=1" />
    </div>

    <div class="vlx-form__box">
        <x-forms.text-area label="Description" name="description" value="{{ old('description', $product->description) }}" rows="4" />
    </div>

    <div class="vlx-form__box">
        <x-forms.text-area label="Specifications" name="specifications" value="{{ old('specifications', $product->specifications) }}" rows="4" />
    </div>

    <div class="vlx-form__box">
        <button type="submit" name="update" class="btn btn--success btn--small">
            <x-icon icon="floppy-disk" size="small" />
            Update
        </button>
    </div>

</form>
