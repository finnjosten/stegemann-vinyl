<form method="POST" class="vlx-form" enctype="multipart/form-data" action="{{ route('dashboard.media.store') }}">
    @csrf

    <div class="vlx-form__box">
        <x-forms.input label="Name" name="name" type="text" description="Optional, enter a name for the media" />
    </div>

    <div class="vlx-form__box vlx-form__box">
        <x-forms.file label="Media file" name="upload" attrs="required" />
    </div>

    <div class="vlx-form__box">
        <button type="submit" name="update" class="btn btn--success btn--small">
            <x-icon icon="floppy-disk" size="small" />
            Update
        </button>
    </div>

</form>
