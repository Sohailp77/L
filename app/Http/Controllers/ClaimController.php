<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item; 
use App\Models\Claim; 

class ClaimController extends Controller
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'message' => 'required|string|max:500',
        ]);
    
        Claim::create([
            'user_id' => auth()->id(),
            'item_id' => $request->item_id,
            'note' => $request->message,
        ]);
    
        return back()->with('success', 'Claim submitted successfully.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
// update
public function update(Request $request, Claim $claim)
{
    $item = $claim->item;
    
    if (auth()->id() !== $item->user_id) {
        abort(403);
    }

    $claim->update([
        'status' => $request->status
    ]);

    return back()->with('success', 'Claim ' . $request->status . '.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
