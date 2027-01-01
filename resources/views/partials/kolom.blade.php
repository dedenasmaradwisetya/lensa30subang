{{-- Kolom isian biasa. Isi: $id, $label, $jenis, $nilai, $atribut --}}
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <input @class(['form-control', 'is-invalid' => $errors->has($id)]) id="{{ $id }}" name="{{ $id }}" type="{{ $jenis ?? 'text' }}"
           value="{{ old($id, $nilai ?? '') }}" placeholder="{{ $contoh ?? '' }}" autocomplete="{{ $isi ?? 'off' }}" @required($wajib ?? true)>
    @error($id)<div class="text-danger mt-1">{{ $message }}</div>@enderror
</div>
