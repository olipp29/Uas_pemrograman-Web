<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0 0 8px 0; }
        .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 6px; border: 1px solid #ddd; }
        th { background: #fce7f3; }
    </style>
</head>
<body>
    <h2>Rekap Transaksi CafePOS</h2>
    <table>
        <thead>
            <tr>
                <th>No. Nota</th>
                <th>Meja</th>
                <th>Status</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->no_nota }}</td>
                    <td>{{ $order->table->nomor_meja ?? 'Takeaway' }}</td>
                    <td>{{ $order->status_bayar }}</td>
                    <td class="right">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="3"><strong>Grand Total</strong></td>
                <td class="right"><strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
