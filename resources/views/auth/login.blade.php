@extends('layouts.guest', [
    'title' => 'Sign In — ARCHORA',
    'description' => 'Sign in to your ARCHORA account to manage residential renovation projects, design recommendations, proposals, and consultations.',
])

@push('head')
    <style>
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
                            <span>Client &amp; Partner Access</span>
                        </div>

                        <h1 class="font-serif-editorial text-3xl sm:text-4xl font-normal leading-[1.15] text-[#2D2A26]">
                            Welcome Back to <span class="italic text-[#B28C67]">ARCHORA</span>
                        </h1>

                        <p class="text-sm leading-relaxed text-[#2D2A26]/75">
                            Access your renovation briefs, spatial design directions, cost estimates, contractor offers, and
                            engineering consultations in one structured workspace.
                        </p>
                    </div>

                    <div class="mt-6 space-y-3.5 border-t border-[#D8CEC0]/90 pt-5">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">01</span>
                            <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                                Continue planning rooms, budgets, and property specifications seamlessly.
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">02</span>
                            <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                                Review proposals, compare company quotes, and communicate with professionals.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Right Login Form Card --}}
                <div x-data="archoraLoginForm()"
                    class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-8 shadow-[0_14px_40px_rgba(45,42,38,0.05)] sm:p-10 lg:col-span-7">
                    <div class="mb-8">
                        <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                            Account Authentication
                        </p>
                        <h2 class="mt-2 font-serif-editorial text-2xl sm:text-3xl font-normal text-[#2D2A26]">
                            Sign In to Your Account
                        </h2>
                        <p class="mt-2 text-sm text-[#2D2A26]/70">
                            Enter your registered email address and password to continue.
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
                            <p class="font-medium" x-text="successMessage"></p>
                            <p class="mt-1 text-xs text-[#2D2A26]/75" x-show="loggedInUser">
                                Signed in as <span class="font-medium" x-text="loggedInUser?.name"></span>
                                (<span x-text="loggedInUser?.role"></span>).
                            </p>
                        </div>
                    </template>

                    <form @submit.prevent="submitLogin" novalidate class="space-y-5">
                        {{-- Email Field --}}
                        <div>
                            <label for="login-email"
                                class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                Email Address
                            </label>
                            <input id="login-email" name="email" type="email" autocomplete="email" required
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
                                    class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                    Password
                                </label>
                            </div>
                            <div class="relative mt-2">
                                <input id="login-password" name="password" :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password" required x-model="form.password"
                                    placeholder="Enter your password"
                                    :class="fieldErrors.password ? 'border-red-400 focus:border-red-500' :
                                        'border-[#D8CEC0] focus:border-[#B28C67]'"
                                    class="block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 pr-12 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20">
                                <button type="button" @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-xs font-medium text-[#2D2A26]/65 transition-colors hover:text-[#2D2A26]">
                                    <span x-text="showPassword ? 'Hide' : 'Show'"></span>
                                </button>
                            </div>
                            <p x-show="fieldErrors.password" x-text="fieldErrors.password?.[0]"
                                class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Remember Session Row --}}
                        <div class="flex items-center justify-between gap-4 pt-1">
                            <label class="inline-flex cursor-pointer items-center gap-2.5 text-xs text-[#2D2A26]/75">
                                <input type="checkbox" x-model="rememberSession"
                                    class="h-4 w-4 rounded border-[#D8CEC0] text-[#2D2A26] focus:ring-[#B28C67]">
                                <span>Keep session token on this device</span>
                            </label>
                        </div>

                        {{-- Submit Button --}}
                        <div class="pt-2">
                            <button type="submit" :disabled="submitting"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#2D2A26] px-6 py-3.5 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-[0_10px_24px_rgba(45,42,38,0.12)] transition-all duration-200 hover:bg-[#B28C67] disabled:cursor-not-allowed disabled:opacity-60">
                                <span x-show="!submitting">Sign In</span>
                                <span x-show="submitting" x-cloak>Signing In...</span>
                            </button>
                        </div>
                    </form>

                    {{-- Footer Switch to Register --}}
                    <div
                        class="mt-8 flex flex-col items-center justify-between gap-3 border-t border-[#D8CEC0]/80 pt-6 text-xs text-[#2D2A26]/70 sm:flex-row">
                        <span>New to ARCHORA?</span>
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}"
                            class="font-medium text-[#2D2A26] underline decoration-[#B28C67] underline-offset-4 transition-colors hover:text-[#B28C67]">
                            Create an Account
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
                rememberSession: true,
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
                        errors.email = ['Email address is required.'];
                    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
                        errors.email = ['Please enter a valid email address.'];
                    }
                    if (!this.form.password) {
                        errors.password = ['Password is required.'];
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
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                            '';
                        const response = await fetch('/api/login', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                ...(csrfToken ? {
                                    'X-CSRF-TOKEN': csrfToken
                                } : {}),
                            },
                            body: JSON.stringify({
                                email: this.form.email,
                                password: this.form.password,
                            }),
                        });

                        let data = {};
                        try {
                            data = await response.json();
                        } catch {
                            data = {};
                        }

                        if (!response.ok) {
                            if (response.status === 422 && data.errors) {
                                this.fieldErrors = data.errors;
                                this.generalError = data.message || 'Please check the highlighted fields.';
                            } else if (response.status === 401) {
                                this.generalError = data.message || 'The email address or password is incorrect.';
                            } else {
                                this.generalError = data.message || 'Sign in could not be completed. Please try again.';
                            }
                            return;
                        }

                        if (!data.user) {
                            this.generalError = 'Login failed. User information was not returned.';
                            return;
                        }

                        this.loggedInUser = data.user;

                        this.successMessage = data.message || 'Login successful.';

                        setTimeout(() => {
                            window.location.href = '/';
                        }, 1200);
                    } catch (error) {
                        this.generalError = 'Sign in could not be completed. Please try again.';
                    } finally {
                        this.submitting = false;
                    }
                },
            };
        }
    </script>
@endpush
