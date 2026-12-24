@extends('layouts.auth')

@section('title', 'Admin Login - Krakoa Maritime University')

@section('content')
    <main class="flex w-full max-w-md flex-col gap-gutter-lg">
        <div class="flex flex-col items-center gap-gutter-sm text-center">
            <a href="{{ route('home') }}" class="flex h-12 w-12 items-center justify-center rounded-md bg-gradient-to-br from-primary to-on-primary-container text-on-primary shadow-sm" aria-label="Krakoa Maritime University home">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">anchor</span>
            </a>
            <h1 class="font-headline text-headline-lg-mobile text-on-surface lg:text-headline-lg">Admin Portal Sign In</h1>
            <p class="font-body text-body-sm text-on-surface-variant">Krakoa Maritime University — Staff &amp; Operations</p>
        </div>

        <div class="flex flex-col gap-gutter-lg rounded-md border border-outline-variant/80 bg-gradient-to-br from-surface-container/85 via-surface-container/80 to-primary-container/15 p-gutter-lg shadow-md backdrop-blur-md lg:p-gutter-xl">
            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md">
                @csrf

                <div class="flex flex-col gap-gutter-xs">
                    <label for="email" class="font-label text-label-lg text-on-surface">University Email</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">mail</span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="admin@example.test"
                            class="w-full rounded border border-outline-variant bg-surface-container py-gutter-sm pl-10 pr-gutter-md font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                    @error('email')
                        <p class="font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-gutter-xs" x-data="{ showPassword: false }">
                    <label for="password" class="font-label text-label-lg text-on-surface">Password</label>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 text-on-surface-variant" aria-hidden="true">lock</span>
                        <input
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full rounded border border-outline-variant bg-surface-container py-gutter-sm pl-10 pr-10 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                        >
                        <button
                            type="button"
                            class="absolute right-3 text-on-surface-variant hover:text-on-surface"
                            :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            @click="showPassword = ! showPassword"
                        >
                            <span class="material-symbols-outlined text-title-md" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                        </button>
                    </div>
                    @error('password')
                        <p class="font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex cursor-pointer items-center gap-gutter-xs">
                    <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember')) class="rounded border-outline-variant text-primary focus:ring-primary">
                    <span class="font-body text-body-sm text-on-surface-variant">Keep me signed in</span>
                </label>

                <button type="submit" class="mt-gutter-xs inline-flex w-full items-center justify-center gap-gutter-sm rounded bg-primary px-gutter-lg py-gutter-sm font-label text-label-lg text-on-primary transition-colors duration-state-change hover:opacity-90">
                    <span>Sign In to Dashboard</span>
                </button>
            </form>

            <div class="border-t border-outline-variant pt-gutter-md text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-secondary hover:underline">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                    <span>Return to Public Portal</span>
                </a>
            </div>
        </div>
    </main>
@endsection
