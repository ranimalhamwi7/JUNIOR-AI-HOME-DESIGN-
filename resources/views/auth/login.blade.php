@extends('layouts.guest', [
    'title' => 'Sign In — ARCHORA',
    'description' => 'Sign in to your ARCHORA account to manage residential renovation projects, design recommendations, proposals, and consultations.',
])

@push('head')
    <style>
        html[lang^="ar"] .archora-password-placeholder::placeholder {
            direction: rtl;
            unicode-bidi: plaintext;
            text-align: right;
        }
        #login-email:autofill,
        #login-password:autofill,
        #login-email:-webkit-autofill,
        #login-password:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #F8F6F2 inset;
            box-shadow: 0 0 0 1000px #F8F6F2 inset;
            -webkit-text-fill-color: #2D2A26;
            caret-color: #2D2A26;
            transition: background-color 9999s ease-out 0s;
        }
    </style>
@endpush

@section('content')
    <section class="bg-[#F8F6F2] py-14 sm:py-20 lg:py-24">
        <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
            <div class="mx-auto grid max-w-5xl grid-cols-1 items-stretch gap-8 lg:grid-cols-12 lg:gap-10">

                {{-- Left Architectural Editorial Panel --}}
                <div class="flex flex-col rounded-2xl border border-[#D8CEC0] bg-[#E9E1D6]/65 p-8 sm:p-10 lg:col-span-5">
                    <div class="space-y-6">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-[#D8CEC0] bg-[#F8F6F2] px-3.5 py-1.5 text-[11px] font-medium uppercase tracking-[0.18em] text-[#2D2A26]/75">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#B28C67]"></span>
                            <span data-i18n="guest.login.eyebrow">{{ app()->getLocale() === 'ar' ? 'بوابة الحساب' : 'Account Access' }}</span>
                        </div>

                        <h1 class="font-serif-editorial text-3xl sm:text-4xl font-normal leading-[1.15] text-[#2D2A26]">
                            <span data-i18n="guest.login.heroTitle">Welcome Back to</span> <span class="italic text-[#B28C67]">ARCHORA</span>
                        </h1>

                        <p class="text-sm leading-relaxed text-[#2D2A26]/75">
                            <span data-i18n="guest.login.heroDescription">Access your renovation briefs, spatial design directions, cost estimates, contractor offers, and engineering consultations in one structured workspace.</span>
                        </p>
                    </div>

                    <div class="mt-6 space-y-3.5 border-t border-[#D8CEC0]/90 pt-5">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">01</span>
                            <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                                <span data-i18n="guest.login.benefit1">Continue planning rooms, budgets, and property specifications seamlessly.</span>
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">02</span>
                            <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                                <span data-i18n="guest.login.benefit2">Review proposals, compare company quotes, and communicate with professionals.</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Right Login Form Card --}}
                <div x-data="archoraLoginForm()"
                    class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-8 shadow-[0_14px_40px_rgba(45,42,38,0.05)] sm:p-10 lg:col-span-7">
                    <div class="mb-8">
                        <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                            <span data-i18n="guest.login.formEyebrow">Account Sign In</span>
                        </p>
                        <h2 class="mt-2 font-serif-editorial text-2xl sm:text-3xl font-normal text-[#2D2A26]">
                            <span data-i18n="guest.login.formTitle">Sign In to Your Account</span>
                        </h2>
                        <p class="mt-2 text-sm text-[#2D2A26]/70">
                            <span data-i18n="guest.login.formDescription">Enter your email address and password to continue.</span>
                        </p>
                    </div>

                    {{-- Global Error Alert --}}
                    <template x-if="generalError">
                        <div role="alert"
                            class="mb-6 rounded-xl border border-red-300/80 bg-red-50/80 px-4 py-3 text-sm text-red-900">
                            <p x-text="generalError"></p>
                        </div>
                    </template>

                    {{-- Success Status Banner --}}
                    <template x-if="successMessage">
                        <div role="status"
                            class="mb-6 rounded-xl border border-[#B28C67]/60 bg-[#E9E1D6]/75 px-4 py-3.5 text-sm text-[#2D2A26]">
                            <p class="flex items-center gap-2 font-medium">
                                <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-[#B28C67]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l3.5 3.5L16 6" />
                                </svg>
                                <span data-i18n="guest.feedback.loginSuccess">Signed in successfully</span>
                            </p>
                        </div>
                    </template>

                    <form @submit.prevent="submitLogin" novalidate class="space-y-5">
                        {{-- Email Field --}}
                        <div>
                            <label for="login-email"
                                class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80" data-i18n="guest.auth.email">
                                Email Address
                            </label>
                            <input id="login-email" name="email" type="email" autocomplete="email" dir="ltr" required
                                x-model.trim="form.email" placeholder="name@example.com"
                                :class="fieldErrors.email ? 'border-red-400 focus:border-red-500' :
                                    'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20">
                            <p x-show="fieldErrors.email" x-text="fieldErrors.email?.[0]"
                                class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Password Field --}}
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <label for="login-password"
                                    class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80" data-i18n="guest.auth.password">
                                    Password
                                </label>
                            </div>
                            <div class="relative mt-2">
                                <input id="login-password" name="password" dir="ltr" :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password" required x-model="form.password"
                                    placeholder="Enter your password" data-i18n-attr="placeholder:guest.login.passwordPlaceholder"
                                    :class="fieldErrors.password ? 'border-red-400 focus:border-red-500' :
                                        'border-[#D8CEC0] focus:border-[#B28C67]'"
                                    class="archora-password-placeholder block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 pr-12 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20">
                                <button type="button" @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? window.archoraTranslate('guest.auth.hidePassword') : window.archoraTranslate('guest.auth.showPassword')"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#2D2A26]/60 transition-colors hover:text-[#B28C67] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50">
                                    <svg x-show="showPassword" aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 3l18 18" />
                                        <path d="M10.6 10.7a2 2 0 002.7 2.7" />
                                        <path d="M9.9 4.2A11.2 11.2 0 0112 4c5.5 0 9 6 9 6a16 16 0 01-2.1 2.8" />
                                        <path d="M6.6 6.6C4.3 8.2 3 10 3 10s3.5 6 9 6a9.7 9.7 0 004-.8" />
                                    </svg>
                                    <svg x-show="!showPassword" aria-hidden="true" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                        <circle cx="12" cy="12" r="2.5" />
                                    </svg>
                                </button>
                            </div>
                            <p x-show="fieldErrors.password" x-text="fieldErrors.password?.[0]"
                                class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Submit Button --}}
                        <div class="pt-2">
                            <button type="submit" :disabled="submitting"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#2D2A26] px-6 py-3.5 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-[0_10px_24px_rgba(45,42,38,0.12)] transition-all duration-200 hover:bg-[#B28C67] disabled:cursor-not-allowed disabled:opacity-60">
                                <span x-show="!submitting" data-i18n="guest.login.submit">Sign In</span>
                                <span x-show="submitting" x-cloak data-i18n="guest.login.submitting">Signing In...</span>
                            </button>
                        </div>
                    </form>

                    {{-- Footer Switch to Register --}}
                    <div
                        class="mt-8 flex flex-col items-center justify-between gap-3 border-t border-[#D8CEC0]/80 pt-6 text-xs text-[#2D2A26]/70 sm:flex-row">
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}"
                            class="font-medium text-[#2D2A26] underline decoration-[#B28C67] underline-offset-4 transition-colors hover:text-[#B28C67]">
                            <span data-i18n="guest.login.registerLink">New to ARCHORA? Create an Account</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function archoraLoginForm() {
        return {
            form: {
                email: '',
                password: '',
            },
            showPassword: false,
            submitting: false,
            generalError: '',
            successMessage: '',
            loggedInUser: null,
            fieldErrors: {},

            clearMessages() {
                this.generalError = '';
                this.successMessage = '';
                this.fieldErrors = {};
            },

            validateClient() {
                const errors = {};
                if (!this.form.email) {
                    errors.email = [window.archoraTranslate('guest.feedback.emailRequired')];
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
                    errors.email = [window.archoraTranslate('guest.feedback.emailInvalid')];
                }
                if (!this.form.password) {
                    errors.password = [window.archoraTranslate('guest.feedback.passwordRequired')];
                }
                this.fieldErrors = errors;
                return Object.keys(errors).length === 0;
            },

            async submitLogin() {
                this.clearMessages();
                if (!this.validateClient()) {
                    return;
                }

                this.submitting = true;

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    if (!csrfToken) {
                        throw new Error('The CSRF token is unavailable.');
                    }

                    const response = await fetch(@json(route('login')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            email: this.form.email,
                            password: this.form.password,
                        }),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        if (response.status === 422 && data.errors) {
                            this.fieldErrors = data.errors;
                            this.generalError = data.message || window.archoraTranslate('guest.feedback.checkLoginFields');
                        } else if (response.status === 401) {
                            this.generalError = data.message || window.archoraTranslate('guest.feedback.invalidCredentials');
                        } else {
                            this.generalError = data.message || window.archoraTranslate('guest.feedback.loginFailed');
                        }
                        return;
                    }

                    if (
                        !data.user ||
                        !['client', 'engineer', 'company', 'admin'].includes(data.user.role) ||
                        typeof data.redirect_url !== 'string'
                    ) {
                        this.generalError = window.archoraTranslate('guest.feedback.incompleteLogin');
                        return;
                    }

                    this.loggedInUser = data.user;

                    this.successMessage = data.message || window.archoraTranslate('guest.feedback.loginSuccess');

                    setTimeout(() => window.location.assign(data.redirect_url), 900);
                } catch (error) {
                    this.generalError = window.archoraTranslate('guest.feedback.loginConnection');
                } finally {
                    this.submitting = false;
                }
            },
        };
    }
</script>
@endpush
