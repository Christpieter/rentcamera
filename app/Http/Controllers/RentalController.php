<?php
namespace App\Http\Controllers;
use App\Models\{Equipment, Order};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RentalController extends Controller {
    public function dashboard() {
        if (auth()->user()->role === 'admin') return redirect()->route('admin.dashboard');
        $orders = Order::with('items.equipment')->where('user_id', auth()->id())->latest()->get();
        return view('dashboard', compact('orders'));
    }

    public function catalog(Request $r) {
        $r->validate(['start' => 'nullable|date', 'end' => 'nullable|date|after_or_equal:start']);
        $s = $r->input('start', session('rent.start', today()->toDateString()));
        $e = $r->input('end', $r->has('start') ? $s : session('rent.end', $s));
        abort_if(Carbon::parse($s)->diffInDays($e) > 60, 422, 'Maksimal rentang 60 hari');
        $items = Equipment::when($r->category, fn ($q, $c) => $q->where('category', $c))
            ->orderBy('category')->orderBy('name')->get()
            ->each(fn ($i) => $i->available = $i->availableBetween($s, $e));
        return view('catalog', compact('items', 's', 'e'));
    }

    public function calendar(Equipment $equipment) {
        $days = [];
        for ($i = 0; $i < 30; $i++) {
            $d = today()->addDays($i)->toDateString();
            $days[$d] = $equipment->availableOn($d);
        }
        return view('calendar', compact('equipment', 'days'));
    }
}
