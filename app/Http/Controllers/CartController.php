<?php
namespace App\Http\Controllers;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CartController extends Controller {
    public static function summary(): array {
        $cart = session('cart', []);
        $s = max(session('rent.start', today()->toDateString()), today()->toDateString());
        $e = max(session('rent.end', $s), $s);
        $days = (int) Carbon::parse($s)->diffInDays($e) + 1;
        $lines = []; $total = 0;
        foreach (Equipment::whereIn('id', array_keys($cart))->get() as $eq) {
            $sub = $eq->price_per_day * $cart[$eq->id] * $days; $total += $sub;
            $lines[] = ['eq' => $eq, 'qty' => $cart[$eq->id], 'avail' => $eq->availableBetween($s, $e), 'sub' => $sub];
        }
        return compact('lines', 's', 'e', 'days', 'total');
    }

    public function index() { return view('cart', ['c' => self::summary()]); }

    public function add(Request $r) {
        $v = $r->validate(['equipment_id' => 'required|exists:equipment,id', 'qty' => 'required|integer|min:1|max:99',
            'start_date' => 'nullable|date', 'end_date' => 'nullable|date|after_or_equal:start_date']);
        $cart = session('cart', []); $id = $v['equipment_id'];
        $cart[$id] = min(($cart[$id] ?? 0) + $v['qty'], 99);
        session(['cart' => $cart]);
        if (! empty($v['start_date'])) session(['rent' => ['start' => $v['start_date'], 'end' => $v['end_date'] ?? $v['start_date']]]);
        return back()->with('ok', 'Ditambahkan ke keranjang.');
    }

    public function dates(Request $r) {
        $v = $r->validate(['start_date' => 'required|date|after_or_equal:today', 'end_date' => 'required|date|after_or_equal:start_date']);
        session(['rent' => ['start' => $v['start_date'], 'end' => $v['end_date']]]);
        return back();
    }

    public function update(Request $r, Equipment $equipment) {
        $r->validate(['qty' => 'required|integer|min:1|max:99']);
        $cart = session('cart', []);
        if (isset($cart[$equipment->id])) { $cart[$equipment->id] = (int) $r->qty; session(['cart' => $cart]); }
        return back();
    }

    public function remove(Equipment $equipment) {
        $cart = session('cart', []); unset($cart[$equipment->id]); session(['cart' => $cart]);
        return back();
    }
}
