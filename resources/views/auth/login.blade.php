@extends('layouts.app', ['title' => 'Login - CafePOS'])

@section('content')
<div class="flex min-h-[75vh] items-center justify-center">
    <div class="w-full max-w-md rounded-3xl border border-pink-200 bg-white p-8 shadow-xl shadow-pink-200/40">
        <div class="mb-6 text-center">
            <span class="inline-block rounded-full bg-pink-100 px-3 py-1 text-xs font-semibold text-pink-600">
                CafePOS Cashier
            </span>
            <h1 class="mt-2 text-2xl font-bold text-slate-800">Masuk Kasir</h1>
            <p class="text-sm text-slate-500">Gunakan akun dari CafeSeeder</p>
        </div>

        <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-2xl border border-pink-200 px-4 py-2.5 text-sm focus:border-pink-400 focus:outline-none">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" required
                    class="w-full rounded-2xl border border-pink-200 px-4 py-2.5 text-sm focus:border-pink-400 focus:outline-none">
            </div>
            <button type="submit"
                class="w-full rounded-2xl bg-gradient-to-r from-pink-500 to-rose-500 py-2.5 text-sm font-semibold text-white shadow-md shadow-pink-300/50 hover:opacity-95">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection
