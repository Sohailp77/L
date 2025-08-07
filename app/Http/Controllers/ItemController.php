<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item; 

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Items.create');
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:lost,found',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);
    
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }
    
        $data['user_id'] = auth()->id();
    
        \App\Models\Item::create($data);
    
        return redirect()->route('dashboard')->with('success', 'Item reported successfully!');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $this->authorizeItem($item);
        return view('items.edit', compact('item'));
    }
    
    public function update(Request $request, Item $item)
    {
        $this->authorizeItem($item);
    
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'type' => 'required|in:lost,found',
            'image' => 'nullable|image|max:2048',
        ]);
    
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('items', 'public');
        }
    
        $item->update($data);
        return redirect()->route('dashboard')->with('success', 'Item updated successfully.');
    }
    
    public function destroy(Item $item)
    {
        $this->authorizeItem($item);
        $item->delete();
        return redirect()->route('dashboard')->with('success', 'Item deleted successfully.');
    }
    
    protected function authorizeItem(Item $item)
    {
        if ($item->user_id !== auth()->id()) {
            abort(403);
        }
    }
    
    
}
