@if (auth()->user()->type == 'admin')
    <div class="mb-3">
        <label for="umkm_id" class="form-label is-required">{{ tr('umkm') }}</label>
        <select name="umkm_id" id="umkm_id" class="form-control basic-select2 @error('umkm_id') is-invalid @enderror"
            required data-placeholder="{{ tr('choose_an_umkm') }}">
            <option value=""></option>
            @foreach ($umkms as $umkm)
                <option value="{{ $umkm->id }}"
                    {{ old('umkm_id', $umkmUser->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>
                    {{ $umkm->name }}
                </option>
            @endforeach
        </select>
        @error('umkm_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

<div class="mb-3">
    <label for="name" class="form-label is-required">{{ tr('name') }}</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        placeholder="e.g. Budi Santoso" value="{{ old('name', $umkmUser->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label is-required">Email</label>
    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
        placeholder="e.g. budi@mail.com" value="{{ old('email', $umkmUser->email ?? '') }}" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="username" class="form-label is-required">{{ tr('Username') }}</label>
    <input type="text" id="username" name="username"
        class="form-control @error('umkm-username') is-invalid @enderror" placeholder="e.g. budisantoso"
        value="{{ old('username', $umkmUser->username ?? '') }}" required>
    @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label {{ isset($umkmUser) ? '' : 'is-required' }}">{{ tr('password') }}</label>
    <input type="password" id="password" name="password"
        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
        class="form-control @error('password') is-invalid @enderror" {{ isset($umkmUser) ? '' : 'required' }}
        autocomplete="new-password">
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation"
        class="form-label {{ isset($umkmUser) ? '' : 'is-required' }}">{{ tr('confirm_password') }}</label>
    <input type="password" id="password_confirmation"
        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
        name="password_confirmation" class="form-control" {{ isset($umkmUser) ? '' : 'required' }}
        autocomplete="new-password">
</div>

<div class="mb-3">
    <label for="image" class="form-label">{{ tr('image') }}</label>
    <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror"
        accept="image/*">
    @if (!empty($umkmUser?->image))
        <div class="mt-2">
            <img src="{{ asset('storage/' . $umkmUser->image) }}" alt="avatar" class="img-thumbnail"
                style="max-height: 120px;">
        </div>
    @endif
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label is-required">{{ tr('status') }}</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        <option value="Active" {{ old('status', $umkmUser->status ?? 'Active') == 'Active' ? 'selected' : '' }}>
            {{ tr('active') }}</option>
        <option value="Inactive" {{ old('status', $umkmUser->status ?? 'Active') == 'Inactive' ? 'selected' : '' }}>
            {{ tr('inactive') }}</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
