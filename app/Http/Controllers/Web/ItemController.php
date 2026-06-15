<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Data\ItemData;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use App\Repositories\CategoryRepository;
use App\Services\ItemService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class ItemController extends BaseController
{
    public function __construct(
        private readonly ItemService $items,
        private readonly OrderService $order,
        private readonly CategoryRepository $categories,
    ) {}

    public function index(Request $request): Response
    {
        $query = $this->items->search($request->only('search'));

        if ($request->filled('category')) {
            $query->where('category_id', $request->string('category')->toString());
        }

        $items = $query->orderBy('order')->paginate(15)->withQueryString();

        return $this->render('item/index', [
            'items' => ItemResource::collection($items),
            'categories' => $this->categories->options(),
            'filters' => [
                'search' => $request->string('search')->toString(),
                'category' => $request->string('category')->toString(),
            ],
        ]);
    }

    public function create(): Response
    {
        return $this->render('item/create', [
            'categories' => $this->categories->options(),
        ]);
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $this->items->create(ItemData::from($request->validated())->toArray());

        return $this->redirectToRoute('items.index');
    }

    public function edit(Item $item): Response
    {
        return $this->render('item/edit', [
            'item' => ItemResource::make($item)->resolve(),
            'categories' => $this->categories->options(),
        ]);
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $this->items->update($item, ItemData::from($request->validated())->toArray());

        return $this->redirectToRoute('items.index');
    }

    public function destroy(Item $item): RedirectResponse
    {
        $this->items->delete($item);

        return $this->redirectToRoute('items.index');
    }

    public function move(Request $request, Item $item): RedirectResponse
    {
        $validated = $request->validate(['order' => ['required', 'integer', 'min:1']]);

        $this->order->moveToPosition($item, (int) $validated['order']);

        return $this->redirectToRoute('items.index');
    }

    public function active(Item $item): RedirectResponse
    {
        $this->items->update($item, ['is_active' => ! $item->is_active]);

        return $this->redirectToRoute('items.index');
    }
}
