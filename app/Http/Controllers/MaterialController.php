<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    private const ALLOWED_TYPES = [
        Item::TYPE_BAHAN => 'Bahan Baku',
        Item::TYPE_KEMASAN => 'Kemasan',
    ];

    public function index(Request $request): View
    {
        $query = Item::whereIn('type', array_keys(self::ALLOWED_TYPES));

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && array_key_exists($request->input('type'), self::ALLOWED_TYPES)) {
            $query->where('type', $request->input('type'));
        }

        $stockStatus = $request->input('stock_status');
        if ($stockStatus === 'out') {
            $query->where('stock', '<=', 0);
        } elseif ($stockStatus === 'low') {
            $query->where('stock', '>', 0)
                ->whereColumn('stock', '<=', 'min_stock');
        } elseif ($stockStatus === 'safe') {
            $query->whereColumn('stock', '>', 'min_stock');
        }

        $materials = $query->orderBy('name')->paginate(10)->withQueryString();
        $lowStockCount = Item::whereIn('type', array_keys(self::ALLOWED_TYPES))
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        return view('materials.index', [
            'materials' => $materials,
            'lowStockCount' => $lowStockCount,
            'typeOptions' => self::ALLOWED_TYPES,
        ]);
    }

    public function create(): View
    {
        return view('materials.create', [
            'typeOptions' => self::ALLOWED_TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'in:' . implode(',', array_keys(self::ALLOWED_TYPES))],
            'category' => ['nullable', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'expired_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        Item::create($validated);

        return redirect()
            ->route('materials.index')
            ->with('success', 'Data bahan/kemasan berhasil ditambahkan.');
    }

    public function edit(Item $material): View
    {
        abort_unless(in_array($material->type, array_keys(self::ALLOWED_TYPES), true), 404);

        return view('materials.edit', [
            'material' => $material,
            'typeOptions' => self::ALLOWED_TYPES,
        ]);
    }

    public function update(Request $request, Item $material): RedirectResponse
    {
        abort_unless(in_array($material->type, array_keys(self::ALLOWED_TYPES), true), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'in:' . implode(',', array_keys(self::ALLOWED_TYPES))],
            'category' => ['nullable', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'expired_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $material->update($validated);

        return redirect()
            ->route('materials.index')
            ->with('success', 'Data bahan/kemasan berhasil diperbarui.');
    }

    public function destroy(Item $material): RedirectResponse
    {
        abort_unless(in_array($material->type, array_keys(self::ALLOWED_TYPES), true), 404);

        $material->delete();

        return redirect()
            ->route('materials.index')
            ->with('success', 'Data bahan/kemasan berhasil dihapus.');
    }
}