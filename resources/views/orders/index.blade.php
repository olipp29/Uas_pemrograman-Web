@extends('layouts.app', ['title' => 'Kasir - CafePOS'])

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-5">
        <div class="rounded-3xl border border-pink-200 bg-white p-6 shadow-lg shadow-pink-200/30">
            <h2 class="mb-4 text-lg font-bold text-rose-700">Transaksi Baru</h2>

            <form action="{{ route('orders.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium text-slate-700">Meja (Opsional / Takeaway)</label>
                    <select name="table_id" class="w-full rounded-2xl border border-pink-200 px-3 py-2 text-sm">
                        <option value="">-- Takeaway / Tanpa Meja --</option>
                        @foreach ($tables as $table)
                            <option value="{{ $table->id }}">
                                {{ $table->nomor_meja }} ({{ $table->kapasitas }} org • {{ $table->status }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Pilih Menu & Qty</label>
                    @for ($i = 0; $i < 3; $i++)
                        <div class="grid grid-cols-12 gap-2">
                            <select name="items[{{ $i }}][menu_id]" class="col-span-8 rounded-2xl border border-pink-200 px-3 py-2 text-sm">
                                <option value="">-- Pilih Menu --</option>
                                @foreach ($menus as $menu)
                                    <option value="{{ $menu->id }}">
                                        {{ $menu->nama_menu }} (Rp {{ number_format($menu->harga, 0, ',', '.') }} • stok {{ $menu->stok }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="items[{{ $i }}][qty]" min="1" placeholder="Qty"
                                class="col-span-4 rounded-2xl border border-pink-200 px-3 py-2 text-sm">
                        </div>
                    @endfor
                </div>

                <button type="submit"
                    class="w-full rounded-2xl bg-gradient-to-r from-pink-500 to-rose-500 py-2.5 text-sm font-semibold text-white hover:opacity-95">
                    Simpan & Bayar Order
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-7">
        <div class="rounded-3xl border border-pink-200 bg-white p-6 shadow-lg shadow-pink-200/30">
            <div class="mb-4 flex items-center justify-between gap-2">
                <h2 class="text-lg font-bold text-rose-700">Riwayat Transaksi</h2>
                <a href="{{ route('orders.report.pdf') }}"
                    class="rounded-2xl bg-pink-600 px-4 py-2 text-xs font-semibold text-white hover:bg-pink-700">
                    Export Rekap PDF
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-pink-100 text-xs uppercase text-pink-700">
                        <tr>
                            <th class="py-2 pr-3">No. Nota</th>
                            <th class="py-2 pr-3">Meja</th>
                            <th class="py-2 pr-3">Total</th>
                            <th class="py-2 text-right">Struk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-pink-50">
                        @forelse ($orders as $order)
                            <tr>
                                <td class="py-2.5 pr-3 font-medium">{{ $order->no_nota }}</td>
                                <td class="py-2.5 pr-3">{{ $order->table->nomor_meja ?? 'Takeaway' }}</td>
                                <td class="py-2.5 pr-3">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td class="py-2.5 text-right">
                                    <a href="{{ route('orders.receipt.pdf', $order) }}" target="_blank"
                                        class="rounded-xl border border-pink-200 bg-pink-50 px-3 py-1 text-xs font-medium text-pink-700 hover:bg-pink-100">
                                        PDF
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
