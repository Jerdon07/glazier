<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Jobs\NotifyCustomers;
use App\Models\Ingredient;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Product::class);

        return view('pages.products.index', [
            'products' => Product::query()->paginate(10),
        ]);
    }

    public function show(Product $product)
    {
        Gate::authorize('view', $product);

        $product->load('recipes.ingredient');

        return view('pages.products.show', [
            'product' => $product,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('pages.products.create', [
            'ingredients' => Ingredient::all(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        Gate::authorize('create', Product::class);
        
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product = Auth::user()->products()->create($validated);

        (new NotifyCustomers)->handle($product);

        return redirect()
            ->route('products.index')
            ->with('message', 'Product Created!');
    }

    public function edit(Product $product)
    {
        Gate::authorize('update', $product);

        return view('pages.products.edit', [
            'product' => $product,
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        Gate::authorize('update', $product);

        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('products.show', ['product' => $product->id,])
            ->with('message', 'Product Updated!');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);

        $product->delete();

        return redirect('products')
            ->with('message', 'Product Deleted.');
    }
}
