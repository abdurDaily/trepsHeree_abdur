@extends('frontend.layout')

@section('frontend-layout')
    @auth
        {{-- If already logged in, redirect to dashboard --}}
        <script>
            window.location.href = "{{ route('dashboard.home') }}";
        </script>
    @endauth

    <div class="min-h-screen flex items-center justify-center bg-[#A0BECC] py-8 px-4">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">

            <!-- Logo / Title -->
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-[#045682]">Login</h2>
                <p class="text-gray-500">Welcome back! Please login to your account.</p>
            </div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFD700] @error('email') border-red-500 @enderror">
                    @error('email')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full mt-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#FFD700] @error('password') border-red-500 @enderror">
                    @error('password')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="h-4 w-4 text-[#045682] border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-600">Remember me </span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm font-medium text-[#045682] hover:underline">
                            Forgot password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-[#FFD700] text-[#045682] font-semibold py-2 rounded-lg shadow hover:bg-yellow-400 transition">
                    Login
                </button>
                <div class="text-center"><a href="{{ route('register') }}">Create an account</a></div>
            </form>

            <!-- Register Link -->

            @role('admin')
                <p class="mt-6 text-center text-sm text-gray-600">
                    Don’t have an account?
                    <a href="{{ route('register') }}" class="text-[#045682] font-medium hover:underline">Sign up</a>
                </p>
            @endrole
        </div>
    </div>
@endsection
