<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Item::all()]);
    }

    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'  => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $data = $validator->validated();
        $data['stock'] = $data['stock'] ?? 0;

        $item = Item::create($data);

        return response()->json($this->payload($item), 201);
    }

    public function show(string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return $this->notFound();
        }

        return response()->json($this->payload($item));
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return $this->notFound();
        }

        $validator = Validator::make($request->all(), [
            'name'  => ['sometimes', 'required', 'string', 'max:255'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'nullable', 'integer', 'min:0'],
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $data = $validator->validated();
        if (array_key_exists('stock', $data) && $data['stock'] === null) {
            $data['stock'] = 0;
        }

        $item->update($data);

        return response()->json($this->payload($item->fresh()));
    }

    public function destroy(string $id): JsonResponse
    {
        $item = Item::find($id);

        if (!$item) {
            return $this->notFound();
        }

        $item->delete();

        return response()->json(['message' => 'Item deleted']);
    }

    /**
     * Item fields at the top level, plus a "data" wrapper,
     * so both response shapes work.
     */
    private function payload(Item $item): array
    {
        return $item->toArray() + ['data' => $item->toArray()];
    }

    private function notFound(): JsonResponse
    {
        return response()->json(['message' => 'Item not found'], 404);
    }

    private function validationError($errors): JsonResponse
    {
        return response()->json([
            'message' => 'The given data was invalid.',
            'errors'  => $errors,
        ], 422);
    }
}