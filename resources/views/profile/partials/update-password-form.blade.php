<section class="mb-4">
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-4 md:px-6 py-4 md:py-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 md:w-12 md:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-white font-bold text-lg md:text-xl">
                        {{ __('Update Password') }}
                    </h2>
                    <p class="text-blue-100 text-xs md:text-sm mt-0.5">
                        {{ __('Ensure your account is using a long, random password to stay secure.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <form method="post" action="{{ route('password.update') }}" class="p-4 md:p-6">
            @csrf
            @method('put')

            {{-- كلمة المرور الحالية --}}
            <div class="mb-4 md:mb-5">
                <label for="update_password_current_password" class="block text-gray-700 font-medium text-sm md:text-base mb-2">
                    {{ __('Current Password') }}
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <input type="password" id="update_password_current_password" name="current_password"
                        class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-400 focus:outline-none transition-all text-sm md:text-base"
                        autocomplete="current-password" placeholder="••••••••" />
                </div>
                @if ($errors->updatePassword->has('current_password'))
                    <div class="text-red-500 text-xs md:text-sm mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $errors->updatePassword->first('current_password') }}
                    </div>
                @endif
            </div>

            {{-- كلمة المرور الجديدة --}}
            <div class="mb-4 md:mb-5">
                <label for="update_password_password" class="block text-gray-700 font-medium text-sm md:text-base mb-2">
                    {{ __('New Password') }}
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                    </div>
                    <input type="password" id="update_password_password" name="password"
                        class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-400 focus:outline-none transition-all text-sm md:text-base"
                        autocomplete="new-password" placeholder="••••••••" />
                </div>
                @if ($errors->updatePassword->has('password'))
                    <div class="text-red-500 text-xs md:text-sm mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $errors->updatePassword->first('password') }}
                    </div>
                @endif
                
                {{-- قوة كلمة المرور - إضافة تفاعلية --}}
                <div class="mt-2">
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-1.5 bg-gray-200 rounded-full overflow-hidden">
                            <div id="passwordStrengthBar" class="h-full w-0 transition-all duration-300 rounded-full"></div>
                        </div>
                        <span id="passwordStrengthText" class="text-xs text-gray-500 min-w-[60px] text-left">ضعيفة</span>
                    </div>
                </div>
            </div>

            {{-- تأكيد كلمة المرور الجديدة --}}
            <div class="mb-5 md:mb-6">
                <label for="update_password_password_confirmation" class="block text-gray-700 font-medium text-sm md:text-base mb-2">
                    {{ __('Confirm Password') }}
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <input type="password" id="update_password_password_confirmation" name="password_confirmation"
                        class="w-full pl-4 pr-10 py-3 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-400 focus:outline-none transition-all text-sm md:text-base"
                        autocomplete="new-password" placeholder="••••••••" />
                </div>
                <div id="passwordMatchMessage" class="text-xs mt-2 hidden"></div>
                @if ($errors->updatePassword->has('password_confirmation'))
                    <div class="text-red-500 text-xs md:text-sm mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $errors->updatePassword->first('password_confirmation') }}
                    </div>
                @endif
            </div>

            {{-- زر الحفظ --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
                <button type="submit" 
                        class="w-full sm:w-auto bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-xl transition-all duration-300 shadow-md hover:shadow-lg active:scale-[0.98] flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                    {{ __('Save') }}
                </button>

                @if (session('status') === 'password-updated')
                    <div class="flex items-center gap-2 text-green-600 bg-green-50 px-4 py-2 rounded-xl animate-fadeIn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-sm font-medium">{{ __('Saved.') }}</span>
                    </div>
                @endif
            </div>
        </form>
    </div>
</section>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fadeIn {
        animation: fadeIn 0.3s ease-out;
    }
    
    /* تحسينات للموبايل */
    @media (max-width: 640px) {
        input {
            font-size: 16px !important; /* منع الزووم التلقائي في iOS */
        }
    }
    
    /* تأثير hover على الحقول */
    input:hover {
        border-color: #97b4d0;
    }
    
    /* تحسين التركيز */
    input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>

<script>
    // ============================================
    // تحسين قوة كلمة المرور
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('update_password_password');
        const confirmInput = document.getElementById('update_password_password_confirmation');
        const strengthBar = document.getElementById('passwordStrengthBar');
        const strengthText = document.getElementById('passwordStrengthText');
        const matchMessage = document.getElementById('passwordMatchMessage');
        
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strength = checkPasswordStrength(password);
                
                let color = '';
                let text = '';
                let width = 0;
                
                if (password.length === 0) {
                    color = '#e5e7eb';
                    text = 'ضعيفة';
                    width = '0%';
                } else if (strength === 'weak') {
                    color = '#ef4444';
                    text = 'ضعيفة';
                    width = '25%';
                } else if (strength === 'fair') {
                    color = '#f59e0b';
                    text = 'متوسطة';
                    width = '50%';
                } else if (strength === 'good') {
                    color = '#10b981';
                    text = 'جيدة';
                    width = '75%';
                } else {
                    color = '#10b981';
                    text = 'قوية جداً';
                    width = '100%';
                }
                
                strengthBar.style.backgroundColor = color;
                strengthBar.style.width = width;
                strengthText.textContent = text;
                strengthText.style.color = color;
                
                // التحقق من تطابق كلمة المرور
                if (confirmInput && confirmInput.value.length > 0) {
                    checkPasswordMatch(passwordInput.value, confirmInput.value);
                }
            });
        }
        
        if (confirmInput) {
            confirmInput.addEventListener('input', function() {
                if (passwordInput && passwordInput.value.length > 0) {
                    checkPasswordMatch(passwordInput.value, this.value);
                }
            });
        }
        
        function checkPasswordStrength(password) {
            let strength = 'weak';
            
            if (password.length >= 8) {
                strength = 'fair';
            }
            if (password.length >= 8 && /[A-Z]/.test(password)) {
                strength = 'good';
            }
            if (password.length >= 10 && /[A-Z]/.test(password) && /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) {
                strength = 'strong';
            }
            
            return strength;
        }
        
        function checkPasswordMatch(password, confirm) {
            if (password === confirm && password.length > 0) {
                matchMessage.innerHTML = `
                    <div class="flex items-center gap-1 text-green-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        كلمة المرور متطابقة
                    </div>
                `;
                matchMessage.classList.remove('hidden');
                matchMessage.classList.add('block');
            } else if (confirm.length > 0) {
                matchMessage.innerHTML = `
                    <div class="flex items-center gap-1 text-red-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        كلمة المرور غير متطابقة
                    </div>
                `;
                matchMessage.classList.remove('hidden');
                matchMessage.classList.add('block');
            } else {
                matchMessage.classList.add('hidden');
                matchMessage.classList.remove('block');
            }
        }
    });
</script>