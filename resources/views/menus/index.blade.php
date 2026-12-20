@extends('layouts.app')

@section('title', 'Kelola Menu - CafePOS')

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
        {{-- Form Tambah Menu --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm border border-pink-100 h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Tambah Menu Baru</h2>
            <form action="{{ route('menus.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Menu</label>
                    <input type="text" name="nama_menu" value="{{ old('nama_menu') }}" required
                        placeholder="Contoh: Kopi Susu Gula Aren"
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori') }}" required
                        placeholder="Kopi / Minuman / Snack"
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" value="{{ old('harga') }}" min="0" required
                            class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" required
                            class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-pink-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-pink-700 transition">
                    Simpan Menu
                </button>
            </form>
        </div>

        {{-- Daftar Menu --}}
        <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-sm border border-pink-100">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">Daftar Menu</h2>
                <span class="rounded-full bg-pink-100 px-3 py-1 text-xs font-semibold text-pink-700">
                    {{ $menus->count() }} item
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-pink-100 text-xs uppercase text-pink-600">
                            <th class="py-3 pr-3">Menu</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Harga</th>
                            <th class="py-3 px-3">Stok</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50">
                        @forelse ($menus as $menu)
                            <tr>
                                <td class="py-3 pr-3 font-medium text-gray-900">{{ $menu->nama_menu }}</td>
                                <td class="py-3 px-3 text-gray-600">{{ $menu->kategori }}</td>
                                <td class="py-3 px-3 text-gray-800">Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td class="py-3 px-3">
                                    <form action="{{ route('menus.update', $menu) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="nama_menu" value="{{ $menu->nama_menu }}">
                                        <input type="hidden" name="kategori" value="{{ $menu->kategori }}">
                                        <input type="hidden" name="harga" value="{{ $menu->harga }}">
                                        <input type="number" name="stok" value="{{ $menu->stok }}" min="0"
                                            class="w-20 rounded-lg border border-pink-200 px-2 py-1 text-xs">
                                        <button type="submit"
                                            class="rounded-lg bg-pink-100 px-2.5 py-1 text-xs font-semibold text-pink-700 hover:bg-pink-200">
                                            Update
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 pl-3 text-right">
                                    <form action="{{ route('menus.destroy', $menu) }}" method="POST"
                                        onsubmit="return confirm('Hapus menu ini?')">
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
                                <td colspan="5" class="py-8 text-center text-gray-400">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection