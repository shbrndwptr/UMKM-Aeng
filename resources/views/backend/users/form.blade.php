<div class="mb-3">
    <label for="bs-validation-name" class="form-label is-required">{{ tr('name') }}</label>
    <input type="text" id="bs-validation-name" name="name" class="form-control @error('name') is-invalid @enderror"
        placeholder="e.g Budi Tabuti" value="{{ old('name', $user->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="username" class="form-label is-required">Username</label>
    <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror"
        placeholder="budi123" value="{{ old('username', $user->username ?? '') }}" required>
    @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label is-required">Email</label>
    <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
        placeholder="budi@gmail.com" value="{{ old('email', $user->email ?? '') }}" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label {{ isset($user->id) ? '' : 'is-required' }}">{{ tr('profile_picture') }}</label>
    <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror"
        placeholder="budi@gmail.com" value="{{ old('image', $user->image ?? '') }}" {{ isset($user->id) ? '' : 'required' }}>
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label {{ isset($user->id) ? '' : 'is-required' }}">Password</label>
    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
        placeholder="**********" {{ isset($user->id) ? '' : 'required' }}>
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label {{ isset($user->id) ? '' : 'is-required' }}">Confirm
        Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation"
        class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="**********"
        {{ isset($user->id) ? '' : 'required' }}>
    @error('password_confirmation')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="role" class="form-label is-required">Role</label>
    <select name="role" id="role" class="form-control basic-select2 @error('role') is-invalid @enderror"
        data-placeholder="Choose a Role">
        <option value=""></option>
        @foreach ($roles as $item)
            <option value="{{ $item->id }}"
                {{ old('role', isset($user) ? $user->getRoleId() : '') == $item->id ? 'selected' : '' }}>
                {{ $item->name }}</option>
        @endforeach
    </select>
    @error('role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label is-required">Status</label>
    <select name="" id="" class="form-control">
        <option value=""></option>
        <option value="Active" {{ old('status', $user->status ?? 'Active') == 'Active' ? 'selected' : '' }}>
            {{ tr('active') }}</option>
        <option value="Inactive" {{ old('status', $user->status ?? 'Active') == 'Inactive' ? 'selected' : '' }}>
            {{ tr('inactive') }}</option>
    </select>
</div>
