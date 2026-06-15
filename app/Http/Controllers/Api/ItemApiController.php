<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\ItemData;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemApiController extends BaseApiController
{
    public function __construct(private readonly ItemService $items) {}

    public function index(Request $request): JsonResponse
    {
        $items = $this->items->search($request->only('search'))
            ->orderBy('order')
            ->paginate(15);

        return $this->sendResponse(ItemResource::collection($items));
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = $this->items->create(ItemData::from($request->validated())->toArray());

        return $this->sendResponse(ItemResource::make($item), 'Item criado.');
    }

    public function show(Item $item): JsonResponse
    {
        return $this->sendResponse(ItemResource::make($item));
    }

    public function update(UpdateItemRequest $request, Item $item): JsonResponse
    {
        $item = $this->items->update($item, ItemData::from($request->validated())->toArray());

        return $this->sendResponse(ItemResource::make($item), 'Item atualizado.');
    }

    public function destroy(Item $item): JsonResponse
    {
        $this->items->delete($item);

        return $this->sendResponse(null, 'Item excluído.');
    }
}
