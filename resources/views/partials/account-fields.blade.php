<div class="mb-3">
    <label for="username">Username</label>
    <input class="form-control" id="username" name="username" value="{{ old('username', $account?->username) }}" autocomplete="username" maxlength="100" pattern="[A-Za-z0-9_.\-]+" title="Use letters, numbers, dots, underscores or hyphens." required>
</div>
<div class="mb-3">
    <label for="full_name">Full Name</label>
    <input class="form-control" id="full_name" name="full_name" value="{{ old('full_name', $account?->full_name) }}" autocomplete="name" maxlength="255" required>
</div>
<div class="mb-3">
    <label for="email">Email</label>
    <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $account?->email) }}" autocomplete="email" maxlength="255" required>
</div>
@if (! $account)
    <div class="mb-3">
        <label for="password">Password</label>
        <input class="form-control" id="password" name="password" type="password" minlength="8" maxlength="255" autocomplete="new-password" required>
        <small class="form-text text-muted">At least 8 characters.</small>
    </div>
@endif
<div class="mb-3">
    <label for="address">Address</label>
    <textarea class="form-control" id="address" name="address" rows="3" autocomplete="street-address" maxlength="2000" required>{{ old('address', $account?->address) }}</textarea>
</div>

