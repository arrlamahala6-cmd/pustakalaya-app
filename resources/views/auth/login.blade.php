@extends('layouts.app')

@section('title', 'Login - Perpustakaan Digital')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-blue-700 p-4">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white/10 backdrop-blur-lg rounded-2xl mb-4 shadow-2xl">
                <span class="text-4xl">📚</span>
            </div>
            <h1 class="text-3xl font-bold text-white">Perpustakaan Digital</h1>
            <p class="text-white/60 mt-2">Silakan masuk untuk melanjutkan</p>
        </div>

        <div class="bg-white/10 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/20 p-8">
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-500/20 border border-red-400/30 rounded-xl">
                    @foreach($errors->all() as $error)
                        <p class="text-red-200 text-sm flex items-center gap-2"><span>⚠️</span> {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Email</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40">📧</span>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full pl-12 pr-4 py-3.5 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/40 focus:ring-2 focus:ring-white/30 focus:border-transparent outline-none transition-all"
                                placeholder="nama@email.com"
                                required
                            >
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-white/80 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40">🔒</span>
                            <input
                                type="password"
                                name="password"
                                class="w-full pl-12 pr-4 py-3.5 bg-white/10 border border-white/20 rounded-xl text-white placeholder-white/40 focus:ring-2 focus:ring-white/30 focus:border-transparent outline-none transition-all"
                                placeholder="Masukkan password"
                                required
                            >
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-white/30 bg-white/10 text-indigo-500 focus:ring-indigo-400">
                        <label for="remember" class="ml-2 text-sm text-white/70">Ingat saya</label>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 bg-white text-indigo-700 rounded-xl font-bold text-sm hover:bg-white/90 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                    >
                        Masuk
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10">
                <p class="text-center text-white/40 text-xs">
                    Demo: admin@perpustakaan.com / user@perpustakaan.com<br>
                    Password: password
                </p>
            </div>
        </div>
    </div>
</div>
@endsection