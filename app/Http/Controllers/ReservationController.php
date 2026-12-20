<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('table')->latest()->get();
        $tables = CafeTable::orderBy('nomor_meja')->get();

        return view('reservations.index', compact('reservations', 'tables'));
    }

    public function create()
    {
        $tables = CafeTable::where('status', 'available')->orderBy('nomor_meja')->get();
        return view('reservations.create', compact('tables'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'table_id' => ['required', 'exists:tables,id'],
            'nama_tamu' => ['required', 'string', 'max:120'],
            'telepon' => ['required', 'string', 'max:30'],
            'waktu_reservasi' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($data) {
            $table = CafeTable::lockForUpdate()->findOrFail($data['table_id']);

            Reservation::create([
                'table_id' => $table->id,
                'nama_tamu' => $data['nama_tamu'],
                'telepon' => $data['telepon'],
                'waktu_reservasi' => $data['waktu_reservasi'],
                'status' => 'booked',
            ]);

            $table->update(['status' => 'reserved']);
        });

        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibuat.');
    }

    public function edit(Reservation $reservation)
    {
        $tables = CafeTable::orderBy('nomor_meja')->get();
        return view('reservations.edit', compact('reservation', 'tables'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'table_id' => ['required', 'exists:tables,id'],
            'nama_tamu' => ['required', 'string', 'max:120'],
            'telepon' => ['required', 'string', 'max:30'],
            'waktu_reservasi' => ['required', 'date'],
            'status' => ['required', 'in:booked,checked_in,cancelled,completed'],
        ]);

        DB::transaction(function () use ($data, $reservation) {
            $oldTableId = $reservation->table_id;
            $reservation->update($data);

            $newTableStatus = match ($data['status']) {
                'booked' => 'reserved',
                'checked_in' => 'occupied',
                'cancelled', 'completed' => 'available',
            };

            CafeTable::where('id', $data['table_id'])->update(['status' => $newTableStatus]);

            if ($oldTableId !== (int) $data['table_id']) {
                CafeTable::where('id', $oldTableId)->update(['status' => 'available']);
            }
        });

        return redirect()->route('reservations.index')->with('success', 'Reservasi diperbarui.');
    }

    public function destroy(Reservation $reservation)
    {
        DB::transaction(function () use ($reservation) {
            $tableId = $reservation->table_id;
            $reservation->delete();
            CafeTable::where('id', $tableId)->update(['status' => 'available']);
        });

        return redirect()->route('reservations.index')->with('success', 'Reservasi dihapus.');
    }
}