@extends('layouts.app')

@section('title', 'Edit Reservasi - CafePOS')

@section('content')
@php
    $waktuVal = old(
        'waktu_reservasi',
        $reservation->waktu_reservasi
            ? \Illuminate\Support\Carbon::parse($reservation->waktu_reservasi)->format('Y-m-d\TH:i')
            : now()->format('Y-m-d\TH:i')
    );
@endphp

<div class="max-w-xl mx-auto rounded-3xl bg-white p-6 shadow-sm border border-pink-100">
    <div class="flex items-center justify-between mb-5">
        <h2 class="text-lg font-bold text-gray-900">Edit Reservasi</h2>
        <a href="{{ route('reservations.index') }}" class="text-sm font-medium text-pink-600 hover:underline">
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

    <form action="{{ route('reservations.update', $reservation) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tamu</label>
            <input type="text" name="nama_tamu" value="{{ old('nama_tamu', $reservation->nama_tamu) }}" required
                class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Telepon / WhatsApp</label>
            <input type="text" name="telepon" value="{{ old('telepon', $reservation->telepon) }}" required
                class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Meja</label>
            <select name="table_id" required
                class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                @foreach ($tables as $table)
                    <option value="{{ $table->id }}" @selected(old('table_id', $reservation->table_id) == $table->id)>
                        {{ $table->nomor_meja }} ({{ $table->kapasitas }} org · {{ $table->status }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Reservasi</label>
            <input type="datetime-local" name="waktu_reservasi" value="{{ $waktuVal }}" required
                class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="w-full rounded-xl border border-pink-200 px-3.5 py-2 text-sm focus:border-pink-500 focus:outline-none">
                @foreach (['booked', 'checked_in', 'cancelled', 'completed'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $reservation->status) === $st)>{{ $st }}</option>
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