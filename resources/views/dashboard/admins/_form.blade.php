@if ($errors->any())
<div class="alert alert-danger">
    <h5>There are some errors:</h5>
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="form-group mb-3">
    <label for="name">Admin Name</label>
    <x-form.input
        name="name"
        id="name"
        :value="old('name', $admin->name ?? '')"
        required />
</div>

<div class="form-group mb-3">
    <label for="username">Username</label>
    <x-form.input
        name="username"
        id="username"
        :value="old('username', $admin->username ?? '')"
        required />
</div>

<div class="form-group mb-3">
    <label for="email">Email</label>
    <x-form.input
        name="email"
        id="email"
        type="email"
        :value="old('email', $admin->email ?? '')"
        required />
</div>

<div class="form-group mb-3">
    <label for="phone_number">Phone Number</label>
    <x-form.input
        name="phone_number"
        id="phone_number"
        :value="old('phone_number', $admin->phone_number ?? '')"
        required />
</div>

<div class="form-group mb-3">
    <label for="password">Password</label>
    <input
        type="password"
        name="password"
        id="password"
        class="form-control"
        autocomplete="new-password"
        {{ isset($admin) ? '' : 'required' }}>

</div>

<div class="form-group mb-3">
    <label for="password_confirmation">Confirm Password</label>
    <input
        type="password"
        name="password_confirmation"
        id="password_confirmation"
        class="form-control"
        autocomplete="new-password"
        {{ isset($admin) ? '' : 'required' }}>
</div>

<div class="form-group mb-3">
    <label class="d-block mb-2">Roles</label>

    <input type="hidden" name="roles_present" value="1">

    @forelse ($roles as $role)
    <div class="form-check">
        <input
            class="form-check-input"
            type="checkbox"
            name="roles[]"
            id="role_{{ $role->id }}"
            value="{{ $role->id }}"
            @checked(
            in_array(
            $role->id,
        old(
        'roles',
        isset($admin)
        ? $admin->roles->pluck('id')->all()
        : []
        )
        )
        )
        >

        <label
            class="form-check-label"
            for="role_{{ $role->id }}">
            {{ $role->name }}
        </label>
    </div>
    @empty
    <p class="text-muted">No roles available.</p>
    @endforelse
</div>


<div class="form-group mt-4">
    <button type="submit" class="btn btn-primary">
        {{ $button_label ?? 'Create Admin' }}
    </button>
</div>
