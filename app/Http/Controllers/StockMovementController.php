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

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockMovement::with(['item', 'user']);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('item', function ($itemQuery) use ($search) {
                        $itemQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('category', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('type') && array_key_exists($request->input('type'), StockMovement::TYPE_OPTIONS)) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('occurred_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('occurred_at', '<=', $request->input('date_to'));
        }

        $movements = $query
            ->orderByDesc('occurred_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('stock-movements.index', [
            'movements' => $movements,
            'typeOptions' => StockMovement::TYPE_OPTIONS,
        ]);
    }

    public function create(): View
    {
        $items = Item::orderBy('name')->get();

        return view('stock-movements.create', [
            'items' => $items,
            'typeOptions' => StockMovement::TYPE_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'integer', Rule::exists('items', 'id')],
            'type' => ['required', 'string', Rule::in(array_keys(StockMovement::TYPE_OPTIONS))],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'occurred_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'evidence' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $evidencePath = null;

        if ($validated['type'] === StockMovement::TYPE_IN && $request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('stock-evidence', 'public');
        }

        try {
            DB::transaction(function () use ($validated, $request, $evidencePath) {
                /** @var Item $item */
                $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

                $stockBefore = (float) $item->stock;
                $qty = (float) $validated['quantity'];
                $type = $validated['type'];

                if ($type === StockMovement::TYPE_IN) {
                    $stockAfter = $stockBefore + $qty;
                } elseif (in_array($type, [StockMovement::TYPE_OUT, StockMovement::TYPE_USAGE, StockMovement::TYPE_DAMAGE], true)) {
                    if ($stockBefore < $qty) {
                        throw ValidationException::withMessages([
                            'quantity' => "Stok tidak mencukupi. Stok {$item->name} saat ini {$stockBefore} {$item->unit}.",
                        ]);
                    }
                    $stockAfter = $stockBefore - $qty;
                } else {
                    // adjustment: set stok langsung ke nilai quantity yang diinput
                    $stockAfter = $qty;
                }

                $stockAfter = round($stockAfter, 2);

                $item->update([
                    'stock' => $stockAfter,
                ]);

                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $request->user()?->id,
                    'type' => $type,
                    'quantity' => round($qty, 2),
                    'stock_before' => round($stockBefore, 2),
                    'stock_after' => $stockAfter,
                    'notes' => $validated['notes'] ?? null,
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

        return redirect()
            ->route('stock-movements.index')
            ->with('success', 'Transaksi inventori berhasil dicatat dan stok barang diperbarui.');
    }
}