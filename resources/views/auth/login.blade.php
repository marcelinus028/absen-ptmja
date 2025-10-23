<x-guest-layout>
    
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="p-8 bg-gradient-to-br from-blue-700 to-blue-500 shadow-2xl rounded-2xl w-full max-w-sm md:max-w-md 
                transform transition duration-300 hover:scale-[1.02] 
                shadow-blue-900/50"> 
        
        <div class="text-center mb-6">
            <h1 class="text-3xl font-extrabold text-white">Absensi PT MJA</h1>
            <p class="text-sm text-blue-100 mt-1">Silakan gunakan ID dan password kantor Anda.</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <x-input-label for="employee_id" :value="__('ID Karyawan')" class="sr-only" /> 
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <x-text-input 
                        id="employee_id" 
                        class="block w-full ps-10 border-blue-300 rounded-lg focus:border-blue-300 focus:ring-blue-300 bg-white text-gray-900 placeholder-gray-500" 
                        type="text" 
                        name="email" 
                        :value="old('email')" 
                        placeholder="ID Karyawan Anda"
                        required 
                        autofocus 
                        autocomplete="username" 
                    />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-white" />
            </div>

            <div class="mt-4 mb-4">
                <x-input-label for="password" :value="__('Password')" class="sr-only" />
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-4a2 2 0 00-2-2H6a2 2 0 00-2 2v4a2 2 0 002 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 10V8a3 3 0 016 0v2"></path></svg>
                    </div>
                    
                    <x-text-input 
                        id="password" 
                        class="block w-full ps-10 pe-10 border-blue-300 rounded-lg focus:border-blue-300 focus:ring-blue-300 bg-white text-gray-900 placeholder-gray-500"
                        type="password"
                        name="password"
                        placeholder="Password"
                        required 
                        autocomplete="current-password" 
                    />

                    <button type="button" 
                            id="togglePassword" 
                            class="absolute inset-y-0 end-0 flex items-center pe-3.5 text-gray-400 hover:text-gray-600 transition duration-150">
                        <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7a10.06 10.06 0 011.875.175m5.5 0A10.05 10.05 0 0121.542 12c-1.274 4.057-5.064 7-9.542 7m-4.5-5.5a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-white" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-blue-300 text-blue-200 shadow-sm focus:ring-blue-300 bg-transparent" name="remember">
                    <span class="ms-2 text-sm text-blue-100">{{ __('Ingat Saya') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-blue-200 hover:text-white transition duration-150 ease-in-out" href="{{ route('password.request') }}">
                        {{ __('Lupa Password?') }}
                    </a>
                @endif
            </div>

            <div class="flex items-center justify-end mt-6">
                <x-primary-button class="w-full bg-blue-300 text-blue-800 hover:bg-blue-400 active:bg-blue-500 focus:ring-blue-300 transition ease-in-out duration-150 py-3 font-bold tracking-wider rounded-lg shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 me-2 -ms-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-5a3 3 0 013-3h1"></path></svg>
                    {{ __('MASUK SEKARANG') }}
                </x-primary-button>
            </div>
            
            </form>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function (e) {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            
            // Mengubah tipe input
            passwordInput.setAttribute('type', type);
            
            // Mengubah ikon mata (show/hide)
            document.getElementById('eyeOpen').classList.toggle('hidden');
            document.getElementById('eyeClosed').classList.toggle('hidden');
        });
    </script>
</x-guest-layout>