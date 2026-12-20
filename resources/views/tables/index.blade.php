@extends('layouts.app')

@section('title', 'Kelola Meja - CafePOS')

@section('content')
<div class="space-y-6">
    @if (session('success'))
        <div class="rounded-2xl border border-pink-200 bg-pink-50 px-4 py-3 text-sm font-medium text-pink-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Form Tambah Meja --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm border border-pink-100 h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Tambah Meja Baru</h2>
            <form action="{{ route('tables.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Meja</label>
                    <input type="text" name="nomor_meja" value="{{ old('nomor_meja') }}" required
                        placeholder="Contoh: M-03"
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas', 4) }}" min="1" required
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                        <option value="available" @selected(old('status') === 'available')>Tersedia (available)</option>
                        <option value="occupied" @selected(old('status') === 'occupied')>Terpakai (occupied)</option>
                        <option value="reserved" @selected(old('status') === 'reserved')>Direservasi (reserved)</option>
                    </select>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-pink-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-pink-700 transition">
                    Simpan Meja
                </button>
            </form>
        </div>

        {{-- Daftar Meja --}}
        <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-sm border border-pink-100">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">Daftar Meja</h2>
                <span class="rounded-full bg-pink-100 px-3 py-1 text-xs font-semibold text-pink-700">
                    {{ $tables->count() }} meja
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-pink-100 text-xs uppercase text-pink-600">
                            <th class="py-3 pr-3">Nomor Meja</th>
                            <th class="py-3 px-3">Kapasitas</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50">
                        @forelse ($tables as $table)
                            <tr>
                                <td class="py-3 pr-3 font-medium text-gray-900">{{ $table->nomor_meja }}</td>
                                <td class="py-3 px-3 text-gray-700">{{ $table->kapasitas }} org</td>
                                <td class="py-3 px-3">
                                    <form action="{{ route('tables.update', $table) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="nomor_meja" value="{{ $table->nomor_meja }}">
                                        <input type="hidden" name="kapasitas" value="{{ $table->kapasitas }}">
                                        <select name="status" class="rounded-lg border border-pink-200 px-2 py-1 text-xs">
                                            <option value="available" @selected($table->status === 'available')>available</option>
                                            <option value="occupied" @selected($table->status === 'occupied')>occupied</option>
                                            <option value="reserved" @selected($table->status === 'reserved')>reserved</option>
                                        </select>
                                        <button type="submit"
                                            class="rounded-lg bg-pink-100 px-2.5 py-1 text-xs font-semibold text-pink-700 hover:bg-pink-200">
                                            Update
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 pl-3 text-right">
                                    <form action="{{ route('tables.destroy', $table) }}" method="POST"
                                        onsubmit="return confirm('Hapus meja ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-400">Belum ada data meja.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection