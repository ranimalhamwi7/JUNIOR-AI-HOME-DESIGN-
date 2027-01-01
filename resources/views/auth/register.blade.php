@extends('layouts.guest', [
    'title' => 'Create Account — ARCHORA',
    'description' => 'Create your ARCHORA client account to plan interior design, renovation briefs, budget estimates, and contractor proposals.',
])

@section('content')
<section class="bg-[#F8F6F2] py-14 sm:py-20 lg:py-24">
    <div class="mx-auto max-w-[1440px] px-6 sm:px-10 lg:px-14">
        <div class="mx-auto grid max-w-6xl grid-cols-1 items-stretch gap-8 lg:grid-cols-12 lg:gap-10">

            {{-- Left Editorial Panel --}}
            <div class="flex flex-col rounded-2xl border border-[#D8CEC0] bg-[#E9E1D6]/65 p-7 sm:p-9 lg:col-span-5">
                <div class="space-y-5">
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#D8CEC0] bg-[#F8F6F2] px-3.5 py-1.5 text-[11px] font-medium uppercase tracking-[0.18em] text-[#2D2A26]/75">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#B28C67]"></span>
                        <span data-i18n="guest.register.eyebrow">Client Account</span>
                    </div>

                    <h1 class="font-serif-editorial text-3xl sm:text-4xl font-normal leading-[1.15] text-[#2D2A26]">
                        <span data-i18n="guest.register.heroTitle">Begin Your Home Vision with</span> <span class="italic text-[#B28C67]">ARCHORA</span>
                    </h1>

                    <p class="text-sm leading-relaxed text-[#2D2A26]/75">
                        <span data-i18n="guest.register.heroDescription">Create your account to structure home renovation details, explore design styles, estimate costs, and compare offers from verified companies.</span>
                    </p>
                </div>

                <div class="mt-6 space-y-3.5 border-t border-[#D8CEC0]/90 pt-5">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">01</span>
                        <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.register.benefit1">Set your city and preferred architectural style to tailor your experience from day one.</span>
                        </p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">02</span>
                        <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                            <span data-i18n="guest.register.benefit2">Create projects, upload room photos, and move smoothly into proposals and quotes.</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Right Register Form Card --}}
            <div
                x-data="archoraRegisterForm()"
                class="rounded-2xl border border-[#D8CEC0] bg-[#F8F6F2] p-7 shadow-[0_14px_40px_rgba(45,42,38,0.05)] sm:p-9 lg:col-span-7"
            >
                <div class="mb-7">
                    <p class="text-xs font-medium uppercase tracking-[0.2em] text-[#B28C67]">
                        <span data-i18n="guest.register.formEyebrow">Client Registration</span>
                    </p>
                    <h2 class="mt-2 font-serif-editorial text-2xl sm:text-3xl font-normal text-[#2D2A26]">
                        <span data-i18n="guest.register.formTitle">Create Your Account</span>
                    </h2>
                    <p class="mt-1.5 text-sm text-[#2D2A26]/70">
                        <span data-i18n="guest.register.formDescription">Fill in your details below.</span>
                    </p>
                </div>

                {{-- Global Error Alert --}}
                <template x-if="generalError">
                    <div
                        role="alert"
                        class="mb-6 rounded-xl border border-red-300/80 bg-red-50/80 px-4 py-3 text-sm text-red-900"
                    >
                        <p x-text="generalError"></p>
                    </div>
                </template>

                {{-- Success Banner --}}
                <template x-if="successMessage">
                    <div
                        role="status"
                        class="mb-6 rounded-xl border border-[#B28C67]/60 bg-[#E9E1D6]/75 px-4 py-3.5 text-sm text-[#2D2A26]"
                    >
                        <p class="flex items-center gap-2 font-medium">
                            <svg aria-hidden="true" class="h-4 w-4 shrink-0 text-[#B28C67]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 10.5l3.5 3.5L16 6" />
                            </svg>
                            <span data-i18n="guest.feedback.registrationSuccess">Account created successfully</span>
                        </p>
                    </div>
                </template>

                <form @submit.prevent="submitRegister" novalidate class="space-y-5">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Full Name --}}
                        <div>
                            <label for="register-name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                <span data-i18n="guest.auth.fullName">Full Name</span> <span class="text-[#B28C67]">*</span>
                            </label>
                            <input
                                id="register-name"
                                name="name"
                                type="text"
                                autocomplete="name"
                                dir="auto"
                                maxlength="255"
                                required
                                x-model.trim="form.name"
                                :class="fieldErrors.name ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.name" x-text="fieldErrors.name?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="register-email" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                <span data-i18n="guest.auth.email">Email Address</span> <span class="text-[#B28C67]">*</span>
                            </label>
                            <input
                                id="register-email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                dir="ltr"
                                maxlength="255"
                                required
                                x-model.trim="form.email"
                                placeholder="name@example.com" data-i18n-attr="placeholder:guest.login.emailPlaceholder"
                                :class="fieldErrors.email ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.email" x-text="fieldErrors.email?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                        {{-- Phone (09XXXXXXXX) --}}
                        <div>
                            <label for="register-phone" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                <span data-i18n="guest.auth.phone">Phone Number</span> <span class="text-[#B28C67]">*</span>
                            </label>
                            <input
                                id="register-phone"
                                name="phone"
                                type="tel"
                                inputmode="numeric"
                                dir="ltr"
                                maxlength="10"
                                autocomplete="tel"
                                required
                                x-model.trim="form.phone"
                                placeholder="0912345678" data-i18n-attr="placeholder:guest.register.phonePlaceholder"
                                :class="fieldErrors.phone ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.phone" x-text="fieldErrors.phone?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                            <p class="mt-1.5 text-xs text-[#2D2A26]/60" data-i18n="guest.register.phoneHelper">Starts with 09 (10 digits)</p>
                        </div>

                        {{-- City (Optional) --}}
                        <div>
                            <label for="register-city" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                <span data-i18n="guest.auth.city">City</span>
                            </label>
                            <input
                                id="register-city"
                                name="city"
                                type="text"
                                autocomplete="address-level2"
                                dir="auto"
                                maxlength="255"
                                x-model.trim="form.city"
                                placeholder="e.g. Damascus" data-i18n-attr="placeholder:guest.register.cityPlaceholder"
                                :class="fieldErrors.city ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.city" x-text="fieldErrors.city?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Preferred Style (Optional) --}}
                        <div>
                            <label for="register-preferred-style" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                <span data-i18n="guest.auth.preferredStyle">Preferred Style</span>
                            </label>
                            <input
                                id="register-preferred-style"
                                name="preferred_style"
                                type="text"
                                list="archora-styles"
                                dir="auto"
                                maxlength="255"
                                x-model.trim="form.preferred_style"
                                placeholder="e.g. Modern" data-i18n-attr="placeholder:guest.register.stylePlaceholder"
                                :class="fieldErrors.preferred_style ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <datalist id="archora-styles">
                                <option value="Modern" label="Modern" data-i18n-attr="label:guest.register.style.modern"></option>
                                <option value="Luxury" label="Luxury" data-i18n-attr="label:guest.register.style.luxury"></option>
                                <option value="Minimal" label="Minimal" data-i18n-attr="label:guest.register.style.minimal"></option>
                                <option value="Classic" label="Classic" data-i18n-attr="label:guest.register.style.classic"></option>
                                <option value="Contemporary" label="Contemporary" data-i18n-attr="label:guest.register.style.contemporary"></option>
                            </datalist>
                            <p x-show="fieldErrors.preferred_style" x-text="fieldErrors.preferred_style?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Password --}}
                        <div>
                            <label for="register-password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                <span data-i18n="guest.auth.password">Password</span> <span class="text-[#B28C67]">*</span>
                            </label>
                            <div class="relative mt-2">
                                <input
                                    id="register-password"
                                    name="password"
                                    dir="ltr"
                                    :type="showPassword ? 'text' : 'password'"
                                    autocomplete="new-password"
                                    required
                                    x-model="form.password"
                                    placeholder="At least 8 characters" data-i18n-attr="placeholder:guest.register.passwordPlaceholder"
                                    :class="fieldErrors.password ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                    class="archora-auth-input archora-password-placeholder block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 pr-12 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? window.archoraTranslate('guest.auth.hidePassword') : window.archoraTranslate('guest.auth.showPassword')"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-[#2D2A26]/60 transition-colors hover:text-[#B28C67] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#B28C67]/50"
                                >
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
                            <p x-show="fieldErrors.password" x-text="fieldErrors.password?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <label for="register-password-confirmation" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                <span data-i18n="guest.auth.confirmPassword">Confirm Password</span> <span class="text-[#B28C67]">*</span>
                            </label>
                            <input
                                id="register-password-confirmation"
                                name="password_confirmation"
                                dir="ltr"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="new-password"
                                required
                                x-model="form.password_confirmation"
                                placeholder="Re-enter your password" data-i18n-attr="placeholder:guest.register.confirmPasswordPlaceholder"
                                :class="fieldErrors.password_confirmation ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input archora-password-placeholder mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.password_confirmation" x-text="fieldErrors.password_confirmation?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-[#2D2A26] px-6 py-3.5 text-sm font-medium tracking-wide text-[#F8F6F2] shadow-[0_10px_24px_rgba(45,42,38,0.12)] transition-all duration-200 hover:bg-[#B28C67] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span x-show="!submitting" data-i18n="guest.register.submit">Create Account</span>
                            <span x-show="submitting" x-cloak data-i18n="guest.register.submitting">Creating Account...</span>
                        </button>
                    </div>
                </form>

                {{-- Footer Switch to Login --}}
                <div class="mt-7 flex flex-col items-center justify-between gap-3 border-t border-[#D8CEC0]/80 pt-5 text-xs text-[#2D2A26]/70 sm:flex-row">
                    <span data-i18n="guest.register.loginPrompt">Already have an ARCHORA account?</span>
                    <a
                        href="{{ Route::has('login') ? route('login') : url('/login') }}"
                        class="font-medium text-[#2D2A26] underline decoration-[#B28C67] underline-offset-4 transition-colors hover:text-[#B28C67]"
                    >
                        <span data-i18n="guest.login.submit">Sign In</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('head')
<style>
    html[lang^="ar"] .archora-password-placeholder::placeholder {
        direction: rtl;
        unicode-bidi: plaintext;
        text-align: right;
    }
    .archora-auth-input:autofill,
    .archora-auth-input:-webkit-autofill,
    .archora-auth-input:-webkit-autofill:hover,
    .archora-auth-input:-webkit-autofill:focus {
        -webkit-box-shadow: 0 0 0 1000px #F8F6F2 inset !important;
        box-shadow: 0 0 0 1000px #F8F6F2 inset !important;
        -webkit-text-fill-color: #2D2A26 !important;
        caret-color: #2D2A26;
        transition: background-color 5000s ease-in-out 0s;
    }
</style>
@endpush

@push('scripts')
<script>
    function archoraRegisterForm() {
        return {
            form: {
                name: '',
                email: '',
                phone: '',
                city: '',
                preferred_style: '',
                password: '',
                password_confirmation: '',
            },
            showPassword: false,
            submitting: false,
            generalError: '',
            successMessage: '',
            registeredUser: null,
            fieldErrors: {},

            clearMessages() {
                this.generalError = '';
                this.successMessage = '';
                this.fieldErrors = {};
            },

            validateClient() {
                const errors = {};
                const lettersOnlyRegex = /^[\p{L}\s]+$/u;
                const phoneRegex = /^09[0-9]{8}$/;

                if (!this.form.name) {
                    errors.name = [window.archoraTranslate('guest.feedback.nameRequired')];
                } else if (this.form.name.length > 255) {
                    errors.name = [window.archoraTranslate('guest.feedback.nameTooLong')];
                } else if (!lettersOnlyRegex.test(this.form.name)) {
                    errors.name = [window.archoraTranslate('guest.feedback.lettersOnly')];
                }

                if (!this.form.email) {
                    errors.email = [window.archoraTranslate('guest.feedback.emailRequired')];
                } else if (this.form.email.length > 255) {
                    errors.email = [window.archoraTranslate('guest.feedback.emailTooLong')];
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
                    errors.email = [window.archoraTranslate('guest.feedback.emailInvalid')];
                }

                if (!this.form.phone) {
                    errors.phone = [window.archoraTranslate('guest.feedback.phoneRequired')];
                } else if (!phoneRegex.test(this.form.phone)) {
                    errors.phone = [window.archoraTranslate('guest.feedback.phoneFormat')];
                }

                if (this.form.city && this.form.city.length > 255) {
                    errors.city = [window.archoraTranslate('guest.feedback.cityTooLong')];
                } else if (this.form.city && !lettersOnlyRegex.test(this.form.city)) {
                    errors.city = [window.archoraTranslate('guest.feedback.lettersOnly')];
                }

                if (this.form.preferred_style && this.form.preferred_style.length > 255) {
                    errors.preferred_style = [window.archoraTranslate('guest.feedback.styleTooLong')];
                } else if (this.form.preferred_style && !lettersOnlyRegex.test(this.form.preferred_style)) {
                    errors.preferred_style = [window.archoraTranslate('guest.feedback.lettersOnly')];
                }

                if (!this.form.password) {
                    errors.password = [window.archoraTranslate('guest.feedback.passwordRequired')];
                } else if (this.form.password.length < 8) {
                    errors.password = [window.archoraTranslate('guest.feedback.passwordTooShort')];
                }

                if (!this.form.password_confirmation) {
                    errors.password_confirmation = [window.archoraTranslate('guest.feedback.confirmPassword')];
                } else if (this.form.password !== this.form.password_confirmation) {
                    errors.password = errors.password || [];
                    errors.password_confirmation = [window.archoraTranslate('guest.feedback.passwordMismatch')];
                }

                this.fieldErrors = errors;
                return Object.keys(errors).length === 0;
            },

            async submitRegister() {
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

                    const payload = {
                        name: this.form.name,
                        email: this.form.email,
                        phone: this.form.phone,
                        password: this.form.password,
                        password_confirmation: this.form.password_confirmation,
                        ...(this.form.city ? { city: this.form.city } : {}),
                        ...(this.form.preferred_style ? { preferred_style: this.form.preferred_style } : {}),
                    };

                    const response = await fetch(@json(route('register')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(payload),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        if (response.status === 422 && data.errors) {
                            this.fieldErrors = data.errors;
                            this.generalError = data.message || window.archoraTranslate('guest.feedback.checkRegisterFields');
                        } else {
                            this.generalError = data.message || window.archoraTranslate('guest.feedback.registrationFailed');
                        }
                        return;
                    }

                    if (
                        response.status !== 201 ||
                        !data.user ||
                        !['client', 'engineer', 'company', 'admin'].includes(data.user.role) ||
                        typeof data.redirect_url !== 'string'
                    ) {
                        this.generalError = data.message || window.archoraTranslate('guest.feedback.incompleteRegistration');
                        return;
                    }

                    this.registeredUser = data.user;
                    this.successMessage = data.message || window.archoraTranslate('guest.feedback.registrationSuccess');

                    setTimeout(() => {
                        window.location.assign(data.redirect_url);
                    }, 900);
                } catch (error) {
                    this.generalError = window.archoraTranslate('guest.feedback.registrationConnection');
                } finally {
                    this.submitting = false;
                }
            },
        };
    }
</script>
@endpush
