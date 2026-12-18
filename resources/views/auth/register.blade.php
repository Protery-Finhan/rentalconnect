<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- First Name -->
        <div>
            <x-input-label for="first_name" :value="__('First Name')" />

            <x-text-input
                id="first_name"
                class="block mt-1 w-full h-14 px-4 text-base"
                type="text"
                name="first_name"
                :value="old('first_name')"
                required
                autofocus
                autocomplete="given-name"
                placeholder="E.g. Protery"
            />

            <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
        </div>

        <!-- Last Name -->
        <div class="mt-4">
            <x-input-label for="last_name" :value="__('Last Name')" />

            <x-text-input
                id="last_name"
                class="block mt-1 w-full h-14 px-4 text-base"
                type="text"
                name="last_name"
                :value="old('last_name')"
                required
                autocomplete="family-name"
                placeholder="E.g. Nditi"
            />

            <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone Number')" />

            <x-text-input
                id="phone"
                class="block mt-1 w-full h-14 px-4 text-base"
                type="text"
                name="phone"
                :value="old('phone')"
                required
                autocomplete="tel"
                placeholder="E.g. 0765805430"
            />

            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />

            <x-text-input
                id="email"
                class="block mt-1 w-full h-14 px-4 text-base"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Account Type -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('Register as:')" />

            <select
                id="role"
                name="role"
                class="block mt-1 w-full h-12 px-4 text-base border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                required
            >
                <option value="">--Select account type--</option>
                <option value="tenant" {{ old('role') === 'tenant' ? 'selected' : '' }}>
                    Tenant
                </option>
                <option value="agent" {{ old('role') === 'agent' ? 'selected' : '' }}>
                    Agent
                </option>
                <option value="landlord" {{ old('role') === 'landlord' ? 'selected' : '' }}>
                    Landlord
                </option>
            </select>

            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input
                id="password"
                class="block mt-1 w-full h-14 px-4 text-base"
                type="password"
                name="password"
                required
                autocomplete="new-password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label
                for="password_confirmation"
                :value="__('Confirm Password')"
            />

            <x-text-input
                id="password_confirmation"
                class="block mt-1 w-full h-14 px-4 text-base"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
            />

            <x-input-error
                :messages="$errors->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a
                class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}"
            >
                Already registered?
            </a>

            <x-primary-button class="ms-4">
                {{ __('Create Account') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>