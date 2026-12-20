<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $menus = Menu::where('stok', '>', 0)->orderBy('nama_menu')->get();
        $tables = CafeTable::orderBy('nomor_meja')->get();
        $orders = Order::with(['table', 'items.menu'])->latest()->get();

        return view('orders.index', compact('menus', 'tables', 'orders'));
    }

    public function store(Request $request)
    {
        // Buang baris kosong dari form (misalnya baris ke-2 & ke-3 yang tidak diisi)
        $filteredItems = collect($request->input('items', []))
            ->filter(function ($row) {
                $menuId = $row['menu_id'] ?? null;
                $qty = $row['qty'] ?? null;

                return filled($menuId) || (filled($qty) && (int) $qty > 0);
            })
            ->values()
            ->all();

        $request->merge([
            'table_id' => filled($request->input('table_id')) ? $request->input('table_id') : null,
            'items' => $filteredItems,
        ]);

        $data = $request->validate([
            'table_id' => ['nullable', 'exists:tables,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        // Gabungkan qty jika menu_id yang sama dipilih lebih dari sekali
        $groupedItems = [];
        foreach ($data['items'] as $row) {
            $menuId = (int) $row['menu_id'];
            $groupedItems[$menuId] = ($groupedItems[$menuId] ?? 0) + (int) $row['qty'];
        }
        ksort($groupedItems);

        $order = DB::transaction(function () use ($data, $groupedItems) {
            $menuIds = array_keys($groupedItems);
            $menus = Menu::whereIn('id', $menuIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totalHarga = 0;
            $preparedItems = [];

            foreach ($groupedItems as $menuId => $qty) {
                $menu = $menus[$menuId] ?? null;
                if (! $menu) {
                    abort(422, 'Menu tidak ditemukan.');
                }

                if ($menu->stok < $qty) {
                    abort(422, "Stok {$menu->nama_menu} tidak mencukupi (sisa {$menu->stok}).");
                }

                $hargaSatuan = (int) $menu->harga;
                $subtotal = $hargaSatuan * $qty;
                $totalHarga += $subtotal;

                $menu->decrement('stok', $qty);

                $preparedItems[] = [
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'table_id' => $data['table_id'] ?? null,
                'no_nota' => 'INV-' . now()->format('YmdHis') . '-' . random_int(10, 99),
                'total_harga' => $totalHarga,
                'status_bayar' => 'paid',
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create($item + ['order_id' => $order->id]);
            }

            if (! empty($data['table_id'])) {
                CafeTable::where('id', $data['table_id'])->update(['status' => 'occupied']);
            }

            return $order;
        });

        return redirect()
            ->route('orders.index')
            ->with('success', "Transaksi {$order->no_nota} berhasil disimpan.");
    }

    public function receiptPdf(Order $order)
    {
        $order->load(['table', 'items.menu']);
        $pdf = Pdf::loadView('orders.receipt_pdf', compact('order'));

        return $pdf->stream("struk-{$order->no_nota}.pdf");
    }

    public function reportPdf()
    {
        $orders = Order::with(['table', 'items.menu'])->latest()->get();
        $grandTotal = $orders->sum('total_harga');
        $pdf = Pdf::loadView('orders.report_pdf', compact('orders', 'grandTotal'));

        return $pdf->download('rekap-transaksi-cafepos.pdf');
    }
}