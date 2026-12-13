<div class="au-isian">
    <label for="{{ $id }}">{{ $label }}</label>
    <div class="au-sandi">
        <input name="{{ $id }}" id="{{ $id }}" type="password" required autocomplete="{{ $auto }}" @isset($min) minlength="{{ $min }}" @endisset @error($id) aria-invalid="true" @enderror @isset($bantuan) aria-describedby="{{ $id }}-bantuan" @endisset>
        <button type="button" data-lihat="{{ $id }}" aria-pressed="false" aria-label="Tampilkan {{ strtolower($label) }}">Lihat</button>
    </div>
    @isset($bantuan)<span class="bantuan" id="{{ $id }}-bantuan">{{ $bantuan }}</span>@endisset
</div>
