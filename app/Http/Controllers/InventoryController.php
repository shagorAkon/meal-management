<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $items = InventoryItem::where('mess_id', $mess->id)
            ->orderBy('name', 'asc')
            ->get();

        $transactions = InventoryTransaction::whereHas('item', function ($query) use ($mess) {
                $query->where('mess_id', $mess->id);
            })
            ->with(['item', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(30)
            ->get();

        return view('inventory.index', compact('items', 'transactions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'name' => [
                'required', 
                'string', 
                'max:255',
                // Unique name in the current mess
                function ($attribute, $value, $fail) use ($mess) {
                    $exists = InventoryItem::where('mess_id', $mess->id)
                        ->where('name', $value)
                        ->exists();
                    if ($exists) {
                        $fail('The item name already exists in this mess.');
                    }
                }
            ],
            'unit' => ['required', 'string', 'in:kg,litre,piece,packet,bag,box'],
        ]);

        InventoryItem::create([
            'mess_id' => $mess->id,
            'name' => $validated['name'],
            'unit' => $validated['unit'],
            'stock_quantity' => 0.00,
        ]);

        ActivityLog::log($mess->id, 'inventory_item_added', "Inventory item '{$validated['name']}' was registered.");

        return redirect()->route('inventory.index')->with('success', 'Inventory item added successfully.');
    }

    public function storeTransaction(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'inventory_item_id' => ['required', 'exists:inventory_items,id'],
            'transaction_type' => ['required', 'string', 'in:in,out'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $item = InventoryItem::findOrFail($validated['inventory_item_id']);
        if ($item->mess_id !== $mess->id) {
            abort(403, 'Unauthorized.');
        }

        try {
            DB::transaction(function () use ($validated, $item, $user) {
                if ($validated['transaction_type'] === 'in') {
                    $item->stock_quantity += $validated['quantity'];
                } else {
                    // Out: Consume
                    if ($item->stock_quantity < $validated['quantity']) {
                        throw new \Exception("Insufficient stock! Available: {$item->stock_quantity} {$item->unit}. Requested: {$validated['quantity']} {$item->unit}.");
                    }
                    $item->stock_quantity -= $validated['quantity'];
                }
                
                $item->save();

                InventoryTransaction::create([
                    'inventory_item_id' => $item->id,
                    'transaction_type' => $validated['transaction_type'],
                    'quantity' => $validated['quantity'],
                    'unit_price' => $validated['unit_price'] ?? null,
                    'notes' => $validated['notes'],
                    'logged_by' => $user->id,
                ]);
            });

            $typeMsg = $validated['transaction_type'] === 'in' ? 'restocked' : 'consumed';
            ActivityLog::log($item->mess_id, 'inventory_adjusted', "Inventory item '{$item->name}' was {$typeMsg} by {$validated['quantity']} {$item->unit}.");

            return redirect()->route('inventory.index')->with('success', 'Stock entry logged successfully.');

        } catch (\Exception $e) {
            return redirect()->route('inventory.index')->with('error', $e->getMessage());
        }
    }
}
