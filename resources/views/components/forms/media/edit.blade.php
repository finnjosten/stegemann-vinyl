<form method="POST" class="vlx-form" action="{{ route('dashboard.media.update', $media->id) }}">
    @csrf

    <div class="vlx-form__box">
        <x-forms.input label="Path" name="file_path" type="text" value="{{ $media->file_path }}" attrs="required readonly" />
    </div>

    <div class="vlx-form__box vlx-form__box--hor">
        <x-forms.input label="Name" name="file_name" type="text" value="{{ $media->file_name }}" attrs="required" />
        <x-forms.input label="Type" name="file_type" type="text" value="{{ $media->file_type }}" attrs="required readonly" />
    </div>

    <div class="vlx-form__box vlx-form__box--hor">
        <x-forms.input label="Mime" name="file_mime" type="text" value="{{ $media->mime_type }}" attrs="required readonly" />
        <x-forms.input label="Size" name="file_size" type="text" value="{{ vlxSizeFormat($media->size) }}" attrs="required readonly" />
    </div>

    <div class="vlx-form__box">
        <button type="submit" name="update" class="btn btn--success btn--small">
            <x-icon icon="floppy-disk" size="small" />
            Update
        </button>
    </div>

    @if ($media->isImage())
        <div class="vlx-form__box">
            <img src="{{ Storage::disk('public')->url($media->file_path) }}" alt="" class="aspect--3-2 vlx-image">
        </div>
    @elseif ($media->isVideo())
        <div class="vlx-form__box">
            <video controls class="aspect--16-9 vlx-video">
                <source src="{{ Storage::disk('public')->url($media->file_path) }}" type="{{ $media->mime_type }}">
                Your browser does not support the video tag.
            </video>
        </div>
    @endif

</form>
