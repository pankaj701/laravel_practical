<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class ItemController extends Controller
{

     public function index(Request $request, Category $category)
    {

        if (!$category) {
            return response()->json([
                'message' => 'Category not found'
            ], 404);
        }

      // Query Params Validation
        $validator = \Validator::make($request->all(), [
            'page' => 'integer|min:1|nullable',
            'per_page' => 'integer|min:1|max:50|nullable',
            'q' => 'string|max:255|nullable',
            'min_price' => 'numeric|min:0|nullable',
            'max_price' => 'numeric|min:0|nullable',
            'sort' => 'in:price_asc,price_desc,name_asc,name_desc|nullable'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $params = $validator->validated();

        if (isset($params['min_price'], $params['max_price']) && $params['min_price'] > $params['max_price']) {
            return response()->json(['message' => 'min_price cannot be greater than max_price'], 400);
        }

        $perPage = $params['per_page'] ?? 10;

        $query = $category->items()->newQuery();

        // Search by name
        if (!empty($params['q'])) {
            $query->where('name', 'like', '%'.$params['q'].'%');
        }

        // Price filters
        if (isset($params['min_price'])) {
            $query->where('price', '>=', $params['min_price']);
        }
        if (isset($params['max_price'])) {
            $query->where('price', '<=', $params['max_price']);
        }

        // Sorting
        if (!empty($params['sort'])) {
            switch ($params['sort']) {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('price', 'desc');
                    break;
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
            }
        } else {
            $query->latest(); // default order
        }

        $items = $query->paginate($perPage)->appends($request->query());

        return response()->json([
            'data' => $items->items(),
            'meta' => [
                'current_page' => $items->currentPage(),
                'per_page' => $items->perPage(),
                'total' => $items->total(),
                'last_page' => $items->lastPage(),
            ],
        ]);
    }
}
