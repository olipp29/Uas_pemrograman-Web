@extends('layouts.app')

@section('title', 'Kelola Reservasi - CafePOS')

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
        {{-- Form Tambah Reservasi --}}
        <div class="rounded-3xl bg-white p-6 shadow-sm border border-pink-100 h-fit">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Buat Reservasi Baru</h2>
            <form action="{{ route('reservations.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tamu</label>
                    <input type="text" name="nama_tamu" value="{{ old('nama_tamu') }}" required
                        placeholder="Contoh: Nisa"
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telepon / WhatsApp</label>
                    <input type="text" name="telepon" value="{{ old('telepon') }}" required
                        placeholder="08xxxxxxxxxx"
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Meja</label>
                    <select name="table_id" required
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                        <option value="">-- Pilih Meja --</option>
                        @foreach ($tables ?? [] as $table)
                            <option value="{{ $table->id }}" @selected(old('table_id') == $table->id)>
                                {{ $table->nomor_meja }} ({{ $table->kapasitas }} org · {{ $table->status }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Reservasi</label>
                    <input type="datetime-local" name="waktu_reservasi"
                        value="{{ old('waktu_reservasi', now()->format('Y-m-d\TH:i')) }}" required
                        class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-pink-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-pink-700 transition">
                    Simpan Reservasi
                </button>
            </form>
        </div>

        {{-- Daftar Reservasi --}}
        <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-sm border border-pink-100">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-gray-900">Daftar Reservasi</h2>
                <span class="rounded-full bg-pink-100 px-3 py-1 text-xs font-semibold text-pink-700">
                    {{ $reservations->count() }} data
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-pink-100 text-xs uppercase text-pink-600">
                            <th class="py-3 pr-3">Tamu</th>
                            <th class="py-3 px-3">Meja</th>
                            <th class="py-3 px-3">Waktu</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50">
                        @forelse ($reservations as $reservation)
                            @php
                                $waktuFormatted = \Illuminate\Support\Carbon::parse($reservation->waktu_reservasi)->format('Y-m-d\TH:i');
                            @endphp
                            <tr>
                                <td class="py-3 pr-3">
                                    <div class="font-medium text-gray-900">{{ $reservation->nama_tamu }}</div>
                                    <div class="text-xs text-gray-500">{{ $reservation->telepon }}</div>
                                </td>
                                <td class="py-3 px-3 text-gray-700">
                                    {{ $reservation->table->nomor_meja ?? ($reservation->table_id ?? '-') }}
                                </td>
                                <td class="py-3 px-3 text-gray-700">
                                    {{ \Illuminate\Support\Carbon::parse($reservation->waktu_reservasi)->format('d M Y H:i') }}
                                </td>
                                <td class="py-3 px-3">
                                    <form action="{{ route('reservations.update', $reservation) }}" method="POST" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="nama_tamu" value="{{ $reservation->nama_tamu }}">
                                        <input type="hidden" name="telepon" value="{{ $reservation->telepon }}">
                                        <input type="hidden" name="table_id" value="{{ $reservation->table_id }}">
                                        <input type="hidden" name="waktu_reservasi" value="{{ $waktuFormatted }}">
                                        <select name="status" class="rounded-lg border border-pink-200 px-2 py-1 text-xs">
                                            @foreach (['booked', 'checked_in', 'cancelled', 'completed'] as $st)
                                                <option value="{{ $st }}" @selected($reservation->status === $st)>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit"
                                            class="rounded-lg bg-pink-100 px-2.5 py-1 text-xs font-semibold text-pink-700 hover:bg-pink-200">
                                            Update
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 pl-3 text-right">
                                    <form action="{{ route('reservations.destroy', $reservation) }}" method="POST"
                                        onsubmit="return confirm('Hapus reservasi ini?')">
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
                                <td colspan="5" class="py-8 text-center text-gray-400">Belum ada data reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection