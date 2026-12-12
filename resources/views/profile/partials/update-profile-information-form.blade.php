<section>
    <header>
        <h2 class="text-lg font-medium text-ink">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-quiet">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="photo" :value="__('Foto Profil (Original, Thumbnail & Square)')" />
            @if ($user->photo)
                <div class="photo-preview mt-2 mb-3 flex flex-wrap items-end gap-4 p-3">
                    <div class="text-center">
                        <img src="{{ asset('storage/' . ($user->photo_square ?? $user->photo)) }}" alt="Square 200x200" width="64" height="64" class="w-16 h-16 object-cover photo-preview-img">
                        <span class="block text-xs font-semibold text-ink mt-1">Square (200x200)</span>
                    </div>
                    <div class="text-center">
                        <img src="{{ asset('storage/' . ($user->photo_thumbnail ?? $user->photo)) }}" alt="Thumbnail 300px" width="64" height="64" class="h-16 w-auto object-cover photo-preview-img">
                        <span class="block text-xs font-semibold text-ink mt-1">Thumbnail (300px)</span>
                    </div>
                    <div class="text-center">
                        <a href="{{ asset('storage/' . $user->photo) }}" target="_blank" class="btn btn-secondary btn-sm">Lihat Original</a>
                    </div>
                </div>
            @endif
            <input id="photo" name="photo" type="file" accept="image/*" class="form-field mt-1 block w-full" />
            <p class="mt-1 text-xs text-quiet">Opsional (JPG/PNG/WEBP, maks 2MB). Otomatis di-resize menjadi ukuran Original, Thumbnail (300px), dan Square (200x200).</p>
            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-ink">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="link-quiet text-sm">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-success">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-quiet"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
