<x-layouts.guest :title="__('auth.login')">
    <h1 style="font-size: 1.25rem; font-weight: 700; margin: 0 0 1.5rem; text-align: center;">
        {{ __('auth.login_title') }}
    </h1>

    @if(session('status'))
        <div style="background: var(--color-success-bg); color: var(--color-success); padding: 0.75rem 1rem; border-radius: var(--radius); margin-bottom: 1rem; font-size: 0.875rem;">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem;">
                {{ __('auth.email') }}
            </label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   style="width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 0.9rem; box-sizing: border-box; @error('email') border-color: var(--color-alert); @enderror">
            @error('email')
                <p style="color: var(--color-alert); font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.35rem;">
                {{ __('auth.password') }}
            </label>
            <input type="password" name="password" required
                   style="width: 100%; padding: 0.6rem 0.75rem; border: 1px solid var(--color-line); border-radius: var(--radius); font-size: 0.9rem; box-sizing: border-box; @error('password') border-color: var(--color-alert); @enderror">
            @error('password')
                <p style="color: var(--color-alert); font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                style="width: 100%; background: var(--color-brand); color: var(--color-ink); font-weight: 700; padding: 0.7rem; border: none; border-radius: var(--radius); font-size: 0.95rem; cursor: pointer;">
            {{ __('auth.login_button') }}
        </button>
    </form>
</x-layouts.guest>
