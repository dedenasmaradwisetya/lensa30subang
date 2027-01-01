{{-- Kolom password dengan tombol mata. Isi: $id, $label, $isi (current-password / new-password) --}}
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <div class="input-group">
        <input @class(['form-control', 'is-invalid' => $errors->has($id)]) id="{{ $id }}" type="password" name="{{ $id }}" required
               autocomplete="{{ $isi }}" @if ($isi === 'new-password') minlength="8" @endif>
        <button type="button" class="btn btn-outline-secondary lihat-sandi" aria-label="Tampilkan password" aria-pressed="false">
            <svg class="mata-buka" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
            </svg>
            <svg class="mata-tutup" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/><path d="M3 3l18 18"/>
            </svg>
        </button>
    </div>
    @error($id)<div class="text-danger mt-1">{{ $message }}</div>@enderror
    @if ($isi === 'new-password')<div class="form-text petunjuk-sandi" data-untuk="{{ $id }}" aria-live="polite"></div>@endif
</div>
