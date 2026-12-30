<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function show(Item $item)
    {
        return view('item-detail', compact('item'));
    }
    public function store(Request $request, Item $item)
    {
        if ($item->status === 'resolved') {
            return redirect()
                ->route('items.show', $item)
                ->with('error', 'This item has already been resolved. Claims are no longer accepted.');
        }

        $validated = $request->validate([
            'claimer_name' => [
                'required',
                'string',
                'max:255',
            ],
            'claimer_contact' => [
                'required',
                'string',
                'max:255',
            ],
            'proof_of_ownership' => [
                'required',
                'string',
                'min:10',
                'max:2000',
            ],
        ]);

        Claim::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'claimer_name' => $validated['claimer_name'],
            'claimer_contact' => $validated['claimer_contact'],
            'proof_of_ownership' => $validated['proof_of_ownership'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with(
                'success',
                'Your claim has been submitted successfully! Our team will review your information.'
            );
    }
}
