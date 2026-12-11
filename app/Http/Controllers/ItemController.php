<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // GET /api/items
    public function index()
    {
        return response()->json(['data' => Item::all()]);
    }

    // POST /api/items
    public function store(Request $request)
    {
        // if validation fails, Laravel returns 422 automatically
        $data = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'integer|min:0',
        ]);

        $item = Item::create($data);
        return response()->json($item, 201);
    }

    // GET /api/items/{id}
    public function show(string $id)
    {
        // if the item does not exist, findOrFail returns 404 automatically
        $item = Item::findOrFail($id);
        return response()->json($item);
    }

    // PUT /api/items/{id}
    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'integer|min:0',
        ]);

        $item->update($data);
        return response()->json($item);
    }

    // DELETE /api/items/{id}
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Item deleted']);
    }
}
