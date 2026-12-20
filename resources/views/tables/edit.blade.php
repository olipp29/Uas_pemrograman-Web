@extends('layouts.app')

@section('title', 'Edit Meja - CafePOS')

@section('content')
<div class="max-w-xl mx-auto rounded-3xl bg-white p-6 shadow-sm border border-pink-100">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-lg font-bold text-gray-900">Edit Meja</h2>
        <a href="{{ route('tables.index') }}" class="text-sm font-medium text-pink-600 hover:underline">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tables.update', $table) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Meja</label>
            <input type="text" name="nomor_meja" value="{{ old('nomor_meja', $table->nomor_meja) }}" required
                class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas (Orang)</label>
            <input type="number" name="kapasitas" value="{{ old('kapasitas', $table->kapasitas) }}" min="1" required
                class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                @foreach (['available', 'occupied', 'reserved'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $table->status) === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit"
            class="w-full rounded-xl bg-pink-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-pink-700 transition">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection