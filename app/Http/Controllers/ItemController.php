<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->input('stock_status') === 'low') {
            $query->whereColumn('stock', '<=', 'min_stock');
        } elseif ($request->input('stock_status') === 'safe') {
            $query->whereColumn('stock', '>', 'min_stock');
        }

        $items = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $lowStockCount = Item::whereColumn('stock', '<=', 'min_stock')->count();

        return view('items.index', [
            'items' => $items,
            'lowStockCount' => $lowStockCount,
            'typeOptions' => Item::TYPE_OPTIONS,
        ]);
    }

    public function create(): View
    {
        return view('items.create', [
            'typeOptions' => Item::TYPE_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'in:' . implode(',', array_keys(Item::TYPE_OPTIONS))],
            'category' => ['nullable', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'expired_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        Item::create($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Item $item): View
    {
        return view('items.edit', [
            'item' => $item,
            'typeOptions' => Item::TYPE_OPTIONS,
        ]);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'in:' . implode(',', array_keys(Item::TYPE_OPTIONS))],
            'category' => ['nullable', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'expired_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $item->update($validated);

        return redirect()
            ->route('items.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}