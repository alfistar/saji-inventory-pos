<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetInventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::where('type', Item::TYPE_ASET);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%");
            });
        }

        $assets = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('assets-inventory.index', [
            'assets' => $assets,
        ]);
    }

    public function create(): View
    {
        return view('assets-inventory.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['type'] = Item::TYPE_ASET;
        $validated['expired_at'] = null;

        Item::create($validated);

        return redirect()
            ->route('assets-inventory.index')
            ->with('success', 'Data aset inventaris berhasil ditambahkan.');
    }

    public function edit(Item $asset): View
    {
        abort_unless($asset->type === Item::TYPE_ASET, 404);

        return view('assets-inventory.edit', [
            'asset' => $asset,
        ]);
    }

    public function update(Request $request, Item $asset): RedirectResponse
    {
        abort_unless($asset->type === Item::TYPE_ASET, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'numeric', 'min:0'],
            'min_stock' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['type'] = Item::TYPE_ASET;
        $validated['expired_at'] = null;

        $asset->update($validated);

        return redirect()
            ->route('assets-inventory.index')
            ->with('success', 'Data aset inventaris berhasil diperbarui.');
    }

    public function destroy(Item $asset): RedirectResponse
    {
        abort_unless($asset->type === Item::TYPE_ASET, 404);

        $asset->delete();

        return redirect()
            ->route('assets-inventory.index')
            ->with('success', 'Data aset inventaris berhasil dihapus.');
    }
}