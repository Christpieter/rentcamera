<?php
namespace App\Http\Controllers;
use App\Models\{Equipment, Order};
use App\Services\Doku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller {
    private function rules(): array {
        return ['name' => 'required|max:100', 'category' => 'required|in:' . implode(',', Equipment::CATEGORIES),
            'stock' => 'required|integer|min:0', 'price_per_day' => 'required|integer|min:0', 'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'];
    }

    public function dashboard() {
        return view('admin.dashboard', [
            'items' => Equipment::orderBy('category')->orderBy('name')->get(),
            'orders' => Order::with('user', 'items.equipment')->whereNotIn('status', ['pending_payment', 'cancelled'])->latest()->take(30)->get(),
            'waiting' => Order::where('status', 'waiting_confirmation')->count(),
        ]);
    }
    public function dokuCheck() {
        try {
            return back()->with('doku', Doku::checkConnection());
        } catch (\RuntimeException|\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('DOKU connection check failed', ['message' => $e->getMessage()]);

            return back()->with('doku', ['ok' => false, 'msg' => $e->getMessage()]);
        }
    }
    public function create() { return view('admin.form', ['item' => new Equipment]); }
    public function store(Request $r) {
        $d = $r->validate($this->rules());
        $d['image'] = $r->hasFile('image') ? $r->file('image')->store('equipment', 'public') : null;
        Equipment::create($d);
        return redirect()->route('admin.dashboard');
    }
    public function edit(Equipment $equipment) { return view('admin.form', ['item' => $equipment]); }
    public function update(Request $r, Equipment $equipment) {
        $d = $r->validate($this->rules());
        unset($d['image']);
        if ($r->hasFile('image')) {
            if ($equipment->image) Storage::disk('public')->delete($equipment->image);
            $d['image'] = $r->file('image')->store('equipment', 'public');
        } elseif ($r->boolean('remove_image')) {
            if ($equipment->image) Storage::disk('public')->delete($equipment->image);
            $d['image'] = null;
        }
        $equipment->update($d);
        return redirect()->route('admin.dashboard');
    }

    public function destroy(Equipment $equipment) {
        if ($equipment->orderItems()->exists())
            return back()->withErrors(['x' => 'Alat ini punya riwayat pesanan, tidak bisa dihapus. Ubah stoknya menjadi 0 sebagai gantinya.']);
        if ($equipment->image) Storage::disk('public')->delete($equipment->image);
        $equipment->delete(); return back();
    }

    public function status(Request $r, Order $order) {
        $new = $r->validate(['status' => 'required|in:approved,rejected,returned'])['status'];
        $ok = ['waiting_confirmation' => ['approved', 'rejected'], 'approved' => ['returned']];
        abort_unless(in_array($new, $ok[$order->status] ?? []), 422);
        $order->update(['status' => $new]);
        return back();
    }
}
