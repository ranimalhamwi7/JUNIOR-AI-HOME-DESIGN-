@extends('layouts.guest', [
    'title' => 'Access Denied — ARCHORA',
    'description' => 'You do not have permission to access this page.',
])

@section('content')
    <section class="mx-auto max-w-3xl px-6 py-24 text-center sm:px-10">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B28C67]">403 · Access Denied</p>
        <h1 class="mt-4 font-serif-editorial text-3xl font-normal text-[#2D2A26] sm:text-4xl">
            This page is not available to your account.
        </h1>
        <p class="mt-4 text-sm leading-relaxed text-[#2D2A26]/70">
            Return to the home page or sign in with an account that has access.
        </p>
        <a href="{{ route('home') }}"
            class="mt-8 inline-flex rounded-xl bg-[#2D2A26] px-5 py-3 text-sm font-medium text-[#F8F6F2] transition hover:bg-[#B28C67]">
            Return Home
        </a>
    </section>
@endsection
