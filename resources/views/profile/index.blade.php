@extends('layouts.app')

@section('title', 'Public Profile — Calendra')

@section('content')
<div class="min-h-screen bg-[#f0f2f5] flex flex-col font-sans">
    <x-navbar />
    <main class="flex-1 max-w-7xl mx-auto w-full p-8">
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="w-24 h-24 rounded-full bg-[#1e4eb8] flex items-center justify-center mb-6 text-white text-4xl font-bold shadow-lg">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <h1 class="text-4xl font-black text-gray-900 mb-2">{{ auth()->user()->name }}</h1>
            <p class="text-gray-500 font-medium mb-8">{{ auth()->user()->email }}</p>
            <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm max-w-md w-full">
                <p class="text-gray-600 text-center">
                    This is your public profile page. Share your scheduling link with clients to let them book time with you.
                </p>
                <div class="mt-6 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                    <p class="text-xs text-gray-400 font-medium mb-1">Your scheduling link</p>
                    <p class="text-gray-700 font-bold text-sm break-all">{{ url('/') }}/{{ auth()->user()->id }}</p>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
