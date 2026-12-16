<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    // GET /api/products
    // Liste paginée, avec filtrage (nom, prix, catégorie) et tri multi-colonnes
    public function index(Request $request): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'price_min'   => 'sometimes|numeric|min:0',
            'price_max'   => 'sometimes|numeric|min:0|gte:price_min',
            'category_id' => 'sometimes|integer',
            'sort'        => 'sometimes|string',
            'direction'   => 'sometimes|in:asc,desc',
            'page'        => 'sometimes|integer|min:1',
        ]);

        $query = Product::query()->with('category');

        if (!empty($validated['name'])) {
            $query->where('name', 'like', '%' . $validated['name'] . '%');
        }
        if (isset($validated['price_min'])) {
            $query->where('price', '>=', $validated['price_min']);
        }
        if (isset($validated['price_max'])) {
            $query->where('price', '<=', $validated['price_max']);
        }
        if (isset($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // Tri sécurisé : seules les colonnes de la liste blanche sont acceptées
        $allowedSorts = ['id', 'name', 'price', 'quantity', 'created_at'];
        $sort      = $validated['sort'] ?? 'id';
        $direction = $validated['direction'] ?? 'asc';

        $applied = [];
        foreach (array_map('trim', explode(',', $sort)) as $field) {
            if (in_array($field, $allowedSorts, true) && !in_array($field, $applied, true)) {
                $query->orderBy($field, $direction);
                $applied[] = $field;
            }
        }
        if (!in_array('id', $applied, true)) {
            $query->orderBy('id', 'asc');
        }

        $products = $query->paginate(10)->withQueryString();

        return ProductResource::collection($products);
    }

    // POST /api/products
    public function store(ProductStoreRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product->load('category')))
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/products/{product}
    public function show(Product $product): JsonResponse
    {
        return (new ProductResource($product->load('category')))->response();
    }

    // PUT/PATCH /api/products/{product}
    public function update(ProductUpdateRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());

        return (new ProductResource($product->fresh('category')))->response();
    }

    // DELETE /api/products/{product}
    public function destroy(Product $product): Response
    {
        $product->delete();

        return response()->noContent();
    }
}
