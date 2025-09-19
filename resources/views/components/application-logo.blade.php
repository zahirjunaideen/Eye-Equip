<a href="{{ Auth::check() ? route('dashboard') : url('/') }}">
    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto">
</a>