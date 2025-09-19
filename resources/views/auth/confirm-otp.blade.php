<section>
    <header>
        <h2 class="text-lg font-medium bg-blue-500 text-gray-900">
            {{ __('Confirm Password Change') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Enter the OTP sent to your email to confirm your password change.') }}
        </p>
    </header>

    <form method="POST" action="{{ route('password.confirm-otp.post') }}" class="mt-6 space-y-6">
        @csrf

        <div>
            <x-input-label for="otp" :value="__('OTP')" />
            <x-text-input id="otp" name="otp" type="text" class="mt-1 block w-full" maxlength="6" autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
  Tailwind Test
</button>


        <div class="flex items-center gap-4 mt-4 bg-green-600 p-4 rounded">
    <x-primary-button class="bg-white text-green-700 hover:bg-green-100">
        {{ __('Confirm') }}
    </x-primary-button>
</div>

    </form>
</section>