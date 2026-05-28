<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\BookingDetail;
use App\Models\Seat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BusController extends Controller
{
    public function index(): View
    {
        return view('admin.buses.index', ['buses' => Bus::latest()->get()]);
    }

    public function create(): View
    {
        return view('admin.buses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $classSeatOptions = [
            'Executive' => [30, 31, 32, 33, 34],
            'Super Executive' => [20, 21],
            'Sleeper' => [21],
            'VIP' => [32, 33, 34, 35, 36, 37, 38, 39, 40],
        ];
        $customSeatOptions = range(20, 50);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:bus,plate_number'],
            'class_type' => ['required', 'string', 'max:100'],
            'class_type_custom' => ['nullable', 'string', 'max:100', 'required_if:class_type,custom'],
            'seat_capacity' => ['required', 'integer', 'min:1', 'max:60'],
            'facilities' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($validated['class_type'] === 'custom') {
            $validated['class_type'] = $validated['class_type_custom'];
        }

        $allowedSeats = $classSeatOptions[$validated['class_type']] ?? $customSeatOptions;
        if (!in_array((int) $validated['seat_capacity'], $allowedSeats, true)) {
            return back()->withInput()->with('error', 'Kapasitas kursi tidak sesuai dengan kelas bus yang dipilih.');
        }

        $bus = Bus::create($validated);
        $this->syncBusSeats($bus, (int) $validated['seat_capacity']);

        return redirect()->route('admin.buses.index')->with('success', 'Bus berhasil ditambahkan.');
    }

    public function edit(Bus $bus): View
    {
        return view('admin.buses.edit', compact('bus'));
    }

    public function update(Request $request, Bus $bus): RedirectResponse
    {
        $classSeatOptions = [
            'Executive' => [30, 31, 32, 33, 34],
            'Super Executive' => [20, 21],
            'Sleeper' => [21],
            'VIP' => [32, 33, 34, 35, 36, 37, 38, 39, 40],
        ];
        $customSeatOptions = range(20, 50);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plate_number' => ['required', 'string', 'max:30', 'unique:bus,plate_number,'.$bus->id],
            'class_type' => ['required', 'string', 'max:100'],
            'class_type_custom' => ['nullable', 'string', 'max:100', 'required_if:class_type,custom'],
            'seat_capacity' => ['required', 'integer', 'min:1', 'max:60'],
            'facilities' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($validated['class_type'] === 'custom') {
            $validated['class_type'] = $validated['class_type_custom'];
        }

        $allowedSeats = $classSeatOptions[$validated['class_type']] ?? $customSeatOptions;
        if (!in_array((int) $validated['seat_capacity'], $allowedSeats, true)) {
            return back()->withInput()->with('error', 'Kapasitas kursi tidak sesuai dengan kelas bus yang dipilih.');
        }

        $bus->update($validated);

        try {
            $this->syncBusSeats($bus, (int) $validated['seat_capacity']);
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.buses.index')->with('success', 'Bus berhasil diperbarui.');
    }

    public function destroy(Bus $bus): RedirectResponse
    {
        $bus->delete();

        return redirect()->route('admin.buses.index')->with('success', 'Bus berhasil dihapus.');
    }

    private function syncBusSeats(Bus $bus, int $seatCapacity): void
    {
        $existingSeats = Seat::where('bus_id', $bus->id)
            ->orderBy('seat_number')
            ->get();

        $existingCount = $existingSeats->count();

        if ($seatCapacity > $existingCount) {
            for ($seatNumber = $existingCount + 1; $seatNumber <= $seatCapacity; $seatNumber++) {
                Seat::updateOrCreate([
                    'bus_id' => $bus->id,
                    'seat_number' => str_pad((string) $seatNumber, 2, '0', STR_PAD_LEFT),
                ]);
            }
            return;
        }

        if ($seatCapacity < $existingCount) {
            $seatsToRemove = $existingSeats->filter(function (Seat $seat) use ($seatCapacity) {
                return (int) $seat->seat_number > $seatCapacity;
            });

            if ($seatsToRemove->isEmpty()) {
                return;
            }

            $hasBookedSeat = BookingDetail::whereIn('seat_id', $seatsToRemove->pluck('id'))
                ->exists();

            if ($hasBookedSeat) {
                throw new \RuntimeException('Tidak bisa menurunkan kapasitas karena kursi tambahan sudah pernah dipesan.');
            }

            Seat::whereIn('id', $seatsToRemove->pluck('id'))->delete();
        }
    }
}