<x-guest-layout>
    <div class="p-8 bg-gray-950 min-h-screen flex justify-center">
        <div class="w-full max-w-md p-6 rounded-xl bg-gray-900/90 shadow-xl border border-indigo-500/20">
            <!-- Session Status -->
            <x-auth-session-status class="mb-5 text-green-100 bg-green-600/20 rounded-lg p-3" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Judul -->
                <h1 class="font-bold text-2xl mb-6 text-white flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600/30 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-right-to-bracket text-indigo-300 text-xl"></i>
                    </div>
                    <span>Masuk ke Akun</span>
                </h1>

                <!-- Email Address -->
                <div class="mb-5">
                    <x-input-label for="email" :value="__('Email')" class="text-white font-semibold" />
                    <x-text-input id="email" class="block mt-1 w-full bg-gray-800/50 border-gray-700/50 text-gray-100 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-lg" 
                                  type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <x-input-label for="password" :value="__('Kata Sandi')" class="text-white font-semibold" />
                    <x-text-input id="password" class="block mt-1 w-full bg-gray-800/50 border-gray-700/50 text-gray-100 focus:border-indigo-500 focus:ring-indigo-500/50 rounded-lg" 
                                  type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                </div>

                <!-- Remember Me -->
                <div class="mb-5">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" 
                               class="rounded bg-gray-800/50 border-gray-600 text-indigo-500 focus:ring-indigo-500/50" name="remember">
                        <span class="ms-2 text-sm text-gray-100">{{ __('Ingat saya') }}</span>
                    </label>
                </div>

                <!-- Tombol -->
                <div class="flex items-center justify-between mt-6">
                    @if (Route::has('password.request'))
                        <a class="text-sm text-gray-300 hover:text-indigo-300 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 rounded-md transition-all duration-200" 
                           href="{{ route('password.request') }}">
                            {{ __('Lupa kata sandi?') }}
                        </a>
                    @endif
                    <x-primary-button class="px-6 py-3 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02]">
                        {{ __('Masuk') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>