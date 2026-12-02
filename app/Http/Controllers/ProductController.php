<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with('compositions.item');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('online_name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'active') {
                $query->where('is_active', true);
            } elseif ($request->input('status') === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $products = $query
            ->orderByRaw('LENGTH(sku) ASC, sku ASC')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        $materials = Item::whereIn('type', [Item::TYPE_BAHAN, Item::TYPE_KEMASAN])->orderBy('name')->get();
        $stationOptions = Product::STATION_OPTIONS;

        return view('products.create', compact('materials', 'stationOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:40', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:120'],
            'online_name' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'station' => ['nullable', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
            'materials' => ['nullable', 'array'],
            'materials.*.item_id' => ['nullable', 'integer', 'exists:items,id'],
            'materials.*.quantity_used' => ['nullable', 'numeric', 'min:0.01'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $product = Product::create([
                'sku' => strtoupper(trim($validated['sku'])),
                'name' => $validated['name'],
                'online_name' => $validated['online_name'] ?? null,
                'category' => $validated['category'] ?? null,
                'station' => $validated['station'] ?? 'Checker',
                'price' => $validated['price'],
                'is_active' => $request->boolean('is_active', true),
                'notes' => $validated['notes'] ?? null,
            ]);

            $this->syncCompositions($product, $validated['materials'] ?? []);
        });

        return redirect()->route('products.index')->with('success', 'Produk & komposisi bahan berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $product->load('compositions');
        $materials = Item::whereIn('type', [Item::TYPE_BAHAN, Item::TYPE_KEMASAN])->orderBy('name')->get();
        $stationOptions = Product::STATION_OPTIONS;

        return view('products.edit', compact('product', 'materials', 'stationOptions'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:40', 'unique:products,sku,' . $product->id],
            'name' => ['required', 'string', 'max:120'],
            'online_name' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:60'],
            'station' => ['nullable', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
            'materials' => ['nullable', 'array'],
            'materials.*.item_id' => ['nullable', 'integer', 'exists:items,id'],
            'materials.*.quantity_used' => ['nullable', 'numeric', 'min:0.01'],
        ]);

        DB::transaction(function () use ($validated, $request, $product) {
            $product->update([
                'sku' => strtoupper(trim($validated['sku'])),
                'name' => $validated['name'],
                'online_name' => $validated['online_name'] ?? null,
                'category' => $validated['category'] ?? null,
                'station' => $validated['station'] ?? 'Checker',
                'price' => $validated['price'],
                'is_active' => $request->boolean('is_active', true),
                'notes' => $validated['notes'] ?? null,
            ]);

            $product->compositions()->delete();
            $this->syncCompositions($product, $validated['materials'] ?? []);
        });

        return redirect()->route('products.index')->with('success', 'Produk & komposisi bahan berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function syncCompositions(Product $product, array $rows): void
    {
        foreach ($rows as $row) {
            if (!empty($row['item_id']) && !empty($row['quantity_used']) && (float) $row['quantity_used'] > 0) {
                $product->compositions()->updateOrCreate(
                    ['item_id' => $row['item_id']],
                    ['quantity_used' => round((float) $row['quantity_used'], 2)]
                );
            }
        }
    }
}