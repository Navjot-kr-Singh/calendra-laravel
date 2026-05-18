@extends('layouts.auth')

@section('title', 'Sign In — Calendra')

@section('content')
{{-- 
    Pixel-perfect replica of the Clerk AuthBackground + SignIn component.
    Same layout: left branding panel | right form panel.
    Same colors: #E51E25 primary, black borders, box-shadow neobrutalist style.
--}}
<div class="min-h-screen bg-white flex flex-col md:flex-row overflow-y-auto">

    {{-- ── Left Side: Branding & Illustrations ── --}}
    <div class="hidden md:flex flex-1 flex-col items-center justify-start pt-[10vh] p-12 bg-white relative overflow-hidden border-r border-gray-100">
        <div class="max-w-md w-full flex flex-col items-center text-center">

            {{-- Logo --}}
            <div class="mb-8 flex flex-col items-center">
                <h1 class="text-6xl font-bold text-[#1e4eb8] tracking-tight" style="font-family: 'Fredoka', sans-serif;">
                    Calendra
                </h1>
            </div>

            {{-- Calendar Illustration --}}
            <div class="mb-12 relative">
                <img
                    src="{{ asset('images/calendar.png') }}"
                    alt="Calendar Illustration"
                    class="w-64 h-auto object-contain"
                    style="transform: rotate(-3deg);"
                >
            </div>

            {{-- Text Content --}}
            <div class="mb-12">
                <h2 class="text-4xl font-black text-black mb-4 leading-tight">
                    Your time, perfectly planned
                </h2>
                <p class="text-lg text-gray-600 font-medium max-w-sm mx-auto leading-relaxed">
                    Join millions of professionals who easily book meetings with the #1 scheduling tool
                </p>
            </div>

            {{-- Person Illustration --}}
            <div class="relative">
                <img
                    src="{{ asset('images/woman.png') }}"
                    alt="User Illustration"
                    class="w-56 h-auto object-contain"
                >
            </div>
        </div>
    </div>

    {{-- ── Right Side: Login Form ── --}}
    <div class="flex-1 flex flex-col items-center justify-start pt-[12vh] p-6 bg-[#fcfcfc]">
        <div class="w-full max-w-md">

            {{-- Card --}}
            <div style="box-shadow: 8px 8px 0px 0px rgba(0,0,0,1); border: 2px solid black; border-radius: 0.5rem; padding: 2rem; background: #fff;">

                <h2 class="text-2xl font-bold text-[#1a1a1a] text-center mb-2" style="font-family: 'Inter', sans-serif;">
                    Sign in to Calendra
                </h2>
                <p class="text-center text-[#666] mb-6" style="font-family: 'Inter', sans-serif;">
                    Welcome back! Please sign in to continue
                </p>

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                        @foreach ($errors->all() as $error)
                            <p class="text-red-600 text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="flex flex-col gap-4">
                    @csrf

                    {{-- Email --}}
                    <div class="flex flex-col gap-1">
                        <label class="font-semibold text-[#1a1a1a] text-sm" for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="you@example.com"
                            style="border: 2px solid black; border-radius: 0.5rem; height: 3rem; font-size: 1rem; padding: 0 1rem; outline: none; font-family: 'Inter', sans-serif; width: 100%; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#E51E25'"
                            onblur="this.style.borderColor='black'"
                        >
                    </div>

                    {{-- Password --}}
                    <div class="flex flex-col gap-1">
                        <label class="font-semibold text-[#1a1a1a] text-sm" for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            style="border: 2px solid black; border-radius: 0.5rem; height: 3rem; font-size: 1rem; padding: 0 1rem; outline: none; font-family: 'Inter', sans-serif; width: 100%; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#E51E25'"
                            onblur="this.style.borderColor='black'"
                        >
                    </div>

                    {{-- Remember me --}}
                    <div class="flex items-center gap-2">
                        <input type="checkbox" id="remember" name="remember" class="rounded">
                        <label for="remember" class="text-sm text-gray-600">Remember me</label>
                    </div>

                    {{-- Submit Button --}}
                    <button
                        type="submit"
                        style="background-color: #E51E25; border: 2px solid black; box-shadow: 0 4px 0 0 rgba(0,0,0,1); height: 3rem; font-size: 1rem; font-weight: 700; border-radius: 0.5rem; color: white; cursor: pointer; transition: all 0.1s; font-family: 'Inter', sans-serif;"
                        onmousedown="this.style.transform='translateY(4px)';this.style.boxShadow='none'"
                        onmouseup="this.style.transform='';this.style.boxShadow='0 4px 0 0 rgba(0,0,0,1)'"
                        onmouseover="this.style.backgroundColor='#cc1a21';this.style.transform='translateY(2px)';this.style.boxShadow='0 2px 0 0 rgba(0,0,0,1)'"
                        onmouseout="this.style.backgroundColor='#E51E25';this.style.transform='';this.style.boxShadow='0 4px 0 0 rgba(0,0,0,1)'"
                    >
                        Continue
                    </button>
                </form>

                {{-- Divider --}}
                <div class="flex items-center gap-3 my-5">
                    <div style="flex: 1; height: 1px; background: black;"></div>
                    <span style="font-weight: 600; font-family: 'Inter', sans-serif; font-size: 0.85rem;">or</span>
                    <div style="flex: 1; height: 1px; background: black;"></div>
                </div>

                {{-- Sign up link --}}
                <p class="text-center text-sm" style="font-family: 'Inter', sans-serif;">
                    Don't have an account?
                    <a href="{{ route('signup') }}" style="color: #E51E25; font-weight: 700; text-decoration: underline;">
                        Sign up
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
