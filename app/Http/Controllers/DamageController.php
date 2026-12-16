<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class DamageController extends Controller
{
    public function index(Request $request): View
    {
        // Ambil log mutasi stok khusus jenis barang rusak / kedaluwarsa
        $query = StockMovement::with(['item', 'user'])
            ->where('type', StockMovement::TYPE_DAMAGE);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('item', fn ($itemQ) => $itemQ->where('name', 'like', "%{$search}%"));
            });
        }

        $damages = $query->orderByDesc('occurred_at')->orderByDesc('id')->paginate(10)->withQueryString();
        // Pantau bahan/kemasan yang sudah lewat atau mendekati tanggal kedaluwarsa
        $expiringItems = Item::whereIn('type', [Item::TYPE_BAHAN, Item::TYPE_KEMASAN])
            ->whereNotNull('expired_at')
            ->whereDate('expired_at', '<=', now()->addDays(7))
            ->orderBy('expired_at')
            ->get();

        return view('damages.index', compact('damages', 'expiringItems'));
    }

    public function create(): View
    {
        $items = Item::whereIn('type', [Item::TYPE_BAHAN, Item::TYPE_KEMASAN, Item::TYPE_ASET])
            ->orderBy('name')
            ->get();

        return view('damages.create', compact('items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer', Rule::exists('items', 'id')],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'occurred_at' => ['nullable', 'date'],
            'notes' => ['required', 'string', 'max:500'],
            'evidence' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $evidencePath = null;

        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('damages', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $request, $evidencePath) {
                // Kunci baris item agar pengurangan stok aman dari race condition
                $item = Item::lockForUpdate()->findOrFail($validated['item_id']);
                $before = (float) $item->stock;
                $qty = (float) $validated['quantity'];

                if ($before < $qty) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok tidak mencukupi. Stok {$item->name} saat ini {$before} {$item->unit}.",
                    ]);
                }

                $after = round($before - $qty, 2);
                $item->update(['stock' => $after]);

                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $request->user()?->id,
                    'type' => StockMovement::TYPE_DAMAGE,
                    'quantity' => round($qty, 2),
                    'stock_before' => round($before, 2),
                    'stock_after' => $after,
                    'notes' => $validated['notes'],
                    'evidence_path' => $evidencePath,
                    'occurred_at' => !empty($validated['occurred_at']) ? $validated['occurred_at'] : now(),
                ]);
            });
        } catch (Throwable $e) {
            if ($evidencePath && Storage::disk('public')->exists($evidencePath)) {
                Storage::disk('public')->delete($evidencePath);
            }
            throw $e;
        }

        return redirect()->route('damages.index')->with('success', 'Catatan barang rusak/kedaluwarsa berhasil disimpan.');
    }
}