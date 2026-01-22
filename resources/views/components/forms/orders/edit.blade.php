<form method="POST" class="vlx-form" action="{{ route('dashboard.orders.update', $order->id) }}">
    @csrf

    <div class="vlx-form__box">
        <button type="submit" name="update" class="btn btn--success btn--small">
            <x-icon icon="floppy-disk" size="small" />
            Update
        </button>
    </div>

</form>
