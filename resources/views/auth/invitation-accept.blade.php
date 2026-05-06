<x-layouts.guest :title="__('invitation.title')">
    <h1 style="font-size: 1.2rem; font-weight: 700; margin: 0 0 0.5rem;">{{ __('invitation.welcome') }}</h1>
    <p style="color: var(--color-ink-muted); font-size: 0.875rem; margin: 0 0 1.5rem;">
        {{ $invitation->customer->company_name }}
    </p>

    <form method="POST" action="{{ route('invitation.accept', $token) }}">
        @csrf

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem;">
                {{ __('auth.name') }}
            </label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                   style="width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 0.9rem; box-sizing: border-box;">
            @error('name')
                <p style="color: var(--color-alert); font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem;">
                {{ __('auth.email') }}
            </label>
            <input type="email" value="{{ $invitation->customer->email }}" disabled
                   style="width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 0.9rem; background: var(--color-soft); box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem;">
                {{ __('auth.password') }}
            </label>
            <input type="password" name="password" required
                   style="width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 0.9rem; box-sizing: border-box;">
            @error('password')
                <p style="color: var(--color-alert); font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem;">
                {{ __('auth.password_confirm') }}
            </label>
            <input type="password" name="password_confirmation" required
                   style="width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 0.9rem; box-sizing: border-box;">
        </div>

        <button type="submit"
                style="width: 100%; background: var(--color-brand); color: var(--color-ink); font-weight: 700; padding: 0.7rem; border: none; border-radius: var(--radius); font-size: 0.95rem; cursor: pointer;">
            {{ __('invitation.activate') }}
        </button>
    </form>
</x-layouts.guest>
