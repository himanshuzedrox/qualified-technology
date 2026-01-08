<?php

namespace App\Http\Controllers;

use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render('Items/Index', [
            'items' => Inertia::scroll(fn () => Item::query()
                ->when(! auth()->user()->hasRole('super-admin'), function ($query) {
                    $query->where('created_by', auth()->id());
                })
                ->latest()
                ->paginate(5)
            ),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Items/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        Item::create($data);

        session()->flash('success', __('item.created'));

        return redirect()->route('items.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        if (! auth()->user()->hasRole('super-admin') && $item->created_by !== auth()->id()) {
            abort_if($item->created_by !== auth()->id(), 403);
        }

        return inertia('Items/Edit', [
            'item' => $item,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('images', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }
            $data['image'] = null;
        }

        unset($data['remove_image']);
        $item->update($data);

        session()->flash('success', __('item.updated'));

        return redirect()->route('items.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item): RedirectResponse
    {
        if (! auth()->user()->hasRole('super-admin') && $item->created_by !== auth()->id()) {
            abort_if($item->created_by !== auth()->id(), 403);
        }

        if ($item->image) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        session()->flash('success', __('item.deleted'));

        return redirect()->route('items.index');
    }
}
