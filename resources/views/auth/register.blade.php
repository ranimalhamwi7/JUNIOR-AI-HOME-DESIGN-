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
                        <span>New Client Workspace</span>
                    </div>

                    <h1 class="font-serif-editorial text-3xl sm:text-4xl font-normal leading-[1.15] text-[#2D2A26]">
                        Begin Your Home Vision with <span class="italic text-[#B28C67]">ARCHORA</span>
                    </h1>

                    <p class="text-sm leading-relaxed text-[#2D2A26]/75">
                        Create your account to structure home renovation details, explore design styles, estimate costs, and compare offers from verified companies.
                    </p>
                </div>

                <div class="mt-6 space-y-3.5 border-t border-[#D8CEC0]/90 pt-5">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">01</span>
                        <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                            Set your city and preferred architectural style to tailor your experience from day one.
                        </p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 font-serif-editorial text-sm text-[#B28C67]">02</span>
                        <p class="text-xs leading-relaxed text-[#2D2A26]/70">
                            Create projects, upload room photos, and move smoothly into proposals and quotes.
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
                        Client Registration
                    </p>
                    <h2 class="mt-2 font-serif-editorial text-2xl sm:text-3xl font-normal text-[#2D2A26]">
                        Create Your Account
                    </h2>
                    <p class="mt-1.5 text-sm text-[#2D2A26]/70">
                        Fill in your details below. Phone numbers must start with <span class="font-medium text-[#2D2A26]">09</span> (10 digits).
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
                        <p class="font-medium" x-text="successMessage"></p>
                        <p class="mt-1 text-xs text-[#2D2A26]/75" x-show="registeredUser">
                            Welcome, <span class="font-medium" dir="auto" x-text="registeredUser?.name"></span>. Your session is active.
                        </p>
                    </div>
                </template>

                <form @submit.prevent="submitRegister" novalidate class="space-y-5">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Full Name --}}
                        <div>
                            <label for="register-name" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                Full Name <span class="text-[#B28C67]">*</span>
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
                                placeholder="e.g. Rojeena Bouzo"
                                :class="fieldErrors.name ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.name" x-text="fieldErrors.name?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="register-email" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                Email Address <span class="text-[#B28C67]">*</span>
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
                                placeholder="name@example.com"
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
                                Phone Number <span class="text-[#B28C67]">*</span>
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
                                placeholder="0912345678"
                                :class="fieldErrors.phone ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.phone" x-text="fieldErrors.phone?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- City (Optional) --}}
                        <div>
                            <label for="register-city" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                City
                            </label>
                            <input
                                id="register-city"
                                name="city"
                                type="text"
                                autocomplete="address-level2"
                                dir="auto"
                                maxlength="255"
                                x-model.trim="form.city"
                                placeholder="e.g. Damascus"
                                :class="fieldErrors.city ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <p x-show="fieldErrors.city" x-text="fieldErrors.city?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Preferred Style (Optional) --}}
                        <div>
                            <label for="register-preferred-style" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                Preferred Style
                            </label>
                            <input
                                id="register-preferred-style"
                                name="preferred_style"
                                type="text"
                                list="archora-styles"
                                dir="auto"
                                maxlength="255"
                                x-model.trim="form.preferred_style"
                                placeholder="e.g. Modern"
                                :class="fieldErrors.preferred_style ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                            >
                            <datalist id="archora-styles">
                                <option value="Modern"></option>
                                <option value="Classic"></option>
                                <option value="Minimalist"></option>
                                <option value="Warm Contemporary"></option>
                            </datalist>
                            <p x-show="fieldErrors.preferred_style" x-text="fieldErrors.preferred_style?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        {{-- Password --}}
                        <div>
                            <label for="register-password" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                Password <span class="text-[#B28C67]">*</span>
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
                                    placeholder="At least 8 characters"
                                    :class="fieldErrors.password ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                    class="archora-auth-input block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 pr-12 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
                                >
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Hide password' : 'Show password'"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-xs font-medium text-[#2D2A26]/65 transition-colors hover:text-[#2D2A26]"
                                >
                                    <span x-text="showPassword ? 'Hide' : 'Show'"></span>
                                </button>
                            </div>
                            <p x-show="fieldErrors.password" x-text="fieldErrors.password?.[0]" class="mt-1.5 text-xs text-red-700"></p>
                        </div>

                        {{-- Confirm Password --}}
                        <div>
                            <label for="register-password-confirmation" class="block text-xs font-semibold uppercase tracking-[0.14em] text-[#2D2A26]/80">
                                Confirm Password <span class="text-[#B28C67]">*</span>
                            </label>
                            <input
                                id="register-password-confirmation"
                                name="password_confirmation"
                                dir="ltr"
                                :type="showPassword ? 'text' : 'password'"
                                autocomplete="new-password"
                                required
                                x-model="form.password_confirmation"
                                placeholder="Re-enter your password"
                                :class="fieldErrors.password_confirmation ? 'border-red-400 focus:border-red-500' : 'border-[#D8CEC0] focus:border-[#B28C67]'"
                                class="archora-auth-input mt-2 block w-full rounded-xl border bg-[#F8F6F2] px-4 py-3 text-sm text-[#2D2A26] placeholder-[#2D2A26]/40 transition-colors focus:outline-none focus:ring-2 focus:ring-[#B28C67]/20"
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
                            <span x-show="!submitting">Create Account</span>
                            <span x-show="submitting" x-cloak>Creating Account...</span>
                        </button>
                    </div>
                </form>

                {{-- Footer Switch to Login --}}
                <div class="mt-7 flex flex-col items-center justify-between gap-3 border-t border-[#D8CEC0]/80 pt-5 text-xs text-[#2D2A26]/70 sm:flex-row">
                    <span>Already have an ARCHORA account?</span>
                    <a
                        href="{{ Route::has('login') ? route('login') : url('/login') }}"
                        class="font-medium text-[#2D2A26] underline decoration-[#B28C67] underline-offset-4 transition-colors hover:text-[#B28C67]"
                    >
                        Sign In
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@push('head')
<style>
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
                    errors.name = ['Name is required.'];
                } else if (this.form.name.length > 255) {
                    errors.name = ['Name cannot exceed 255 characters.'];
                } else if (!lettersOnlyRegex.test(this.form.name)) {
                    errors.name = ['Name must contain letters only.'];
                }

                if (!this.form.email) {
                    errors.email = ['Email address is required.'];
                } else if (this.form.email.length > 255) {
                    errors.email = ['Email address cannot exceed 255 characters.'];
                } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email)) {
                    errors.email = ['Please enter a valid email address.'];
                }

                if (!this.form.phone) {
                    errors.phone = ['Phone number is required.'];
                } else if (!phoneRegex.test(this.form.phone)) {
                    errors.phone = ['Phone number must start with 09 and contain exactly 10 digits.'];
                }

                if (this.form.city && this.form.city.length > 255) {
                    errors.city = ['City cannot exceed 255 characters.'];
                } else if (this.form.city && !lettersOnlyRegex.test(this.form.city)) {
                    errors.city = ['City must contain letters only.'];
                }

                if (this.form.preferred_style && this.form.preferred_style.length > 255) {
                    errors.preferred_style = ['Preferred style cannot exceed 255 characters.'];
                } else if (this.form.preferred_style && !lettersOnlyRegex.test(this.form.preferred_style)) {
                    errors.preferred_style = ['Preferred style must contain letters only.'];
                }

                if (!this.form.password) {
                    errors.password = ['Password is required.'];
                } else if (this.form.password.length < 8) {
                    errors.password = ['Password must be at least 8 characters long.'];
                }

                if (!this.form.password_confirmation) {
                    errors.password_confirmation = ['Please confirm your password.'];
                } else if (this.form.password !== this.form.password_confirmation) {
                    errors.password = errors.password || [];
                    errors.password_confirmation = ['Password confirmation does not match.'];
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
                            this.generalError = data.message || 'Please review the highlighted registration fields.';
                        } else {
                            this.generalError = data.message || 'Unable to complete registration. Please try again.';
                        }
                        return;
                    }

                    if (
                        response.status !== 201 ||
                        !data.user ||
                        !['client', 'engineer', 'company', 'admin'].includes(data.user.role) ||
                        typeof data.redirect_url !== 'string'
                    ) {
                        this.generalError = data.message || 'The server returned an incomplete registration response. Please try again.';
                        return;
                    }

                    this.registeredUser = data.user;
                    this.successMessage = data.message || 'Account created successfully.';

                    setTimeout(() => {
                        window.location.assign(data.redirect_url);
                    }, 900);
                } catch (error) {
                    this.generalError = 'Registration could not be completed. Check your connection and try again.';
                } finally {
                    this.submitting = false;
                }
            },
        };
    }
</script>
@endpush
