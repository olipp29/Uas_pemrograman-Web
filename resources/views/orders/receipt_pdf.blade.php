<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .center { text-align: center; }
        .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 4px 0; border-bottom: 1px dashed #ccc; }
        .total { font-weight: bold; border-top: 1px solid #222; }
    </style>
</head>
<body>
    <div class="center">
        <strong>CafePOS</strong><br>
        Nota: {{ $order->no_nota }}<br>
        Meja: {{ $order->table->nomor_meja ?? 'Takeaway' }}
    </div>
    <table>
        <thead>
            <tr>
                <th align="left">Menu</th>
                <th align="right">Qty</th>
                <th align="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->menu->nama_menu }}</td>
                    <td class="right">{{ $item->qty }}</td>
                    <td class="right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="2">TOTAL</td>
                <td class="right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
