<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Requisition;
use App\Models\RequisitionItem;
use App\Models\RequisitionIssuedItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RequisitionApprovalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Access is enforced per-route via permission:* middleware (see routes/web.php).
    }

    /**
     * Display a listing of all requisitions.
     */
    public function index(Request $request)
    {
        $query = Requisition::with(['user', 'department', 'subDepartment', 'division', 'items'])
            ->where('status', 'active');

        if ($request->filled('approve_status')) {
            $query->where('approve_status', $request->approve_status);
        }
        if ($request->filled('clear_status')) {
            $query->where('clear_status', $request->clear_status);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $requisitions = $query->orderBy('created_at', 'desc')->paginate(15);
        $users = User::orderBy('name')->get();

        return view('admin.requisitions.index', compact('requisitions', 'users'));
    }

    /**
     * Display the specified requisition.
     */
    public function show(Requisition $requisition)
    {
        $requisition->load([
            'department', 
            'subDepartment', 
            'division', 
            'items.issuedItems', 
            'purchaseOrderItems',
            'user', 
            'approvedBy'
        ]);
        
        return view('admin.requisitions.show', compact('requisition'));
    }

    /**
     * Approve the requisition.
     */
    public function approve(Request $request, Requisition $requisition)
    {
        if ($requisition->approve_status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending requisitions can be approved.');
        }

        $requisition->update([
            'approve_status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('admin.requisitions.show', $requisition->id)
            ->with('success', 'Requisition approved successfully. You can now issue items.');
    }

    /**
     * Reject the requisition.
     */
    public function reject(Request $request, Requisition $requisition)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($requisition->approve_status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending requisitions can be rejected.');
        }

        DB::beginTransaction();
        
        try {
            $requisition->update([
                'approve_status' => 'rejected',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'rejection_reason' => $request->rejection_reason,
                'updated_by' => Auth::id(),
            ]);

            $requisition->allItems()->update([
                'status' => 'rejected',
                'updated_by' => Auth::id(),
            ]);

            DB::commit();

            return redirect()->route('admin.requisitions.show', $requisition->id)
                ->with('success', 'Requisition rejected.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Failed to reject requisition. Please try again.');
        }
    }

    /**
     * Show issue items page.
     */
    public function issueItemsForm(Requisition $requisition)
    {
        if ($requisition->approve_status !== 'approved' || $requisition->status !== 'active' || $requisition->clear_status === 'cleared') {
            return redirect()->route('admin.requisitions.show', $requisition)->with('error', 'Only open, approved requisitions can have items issued.');
        }
        $requisition->load(['items.issuedItems', 'department', 'user']);
        return view('admin.requisitions.issue-items', compact('requisition'));
    }

    public function issueItems(Request $request, Requisition $requisition)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.locations' => 'required|array|min:1',
            'items.*.locations.*.location_code' => 'required|string|max:255',
            'items.*.locations.*.issued_quantity' => 'required|numeric|min:0.0001|decimal:0,4',
            'items.*.locations.*.requisition_item_id' => 'required|integer',
            'items.*.locations.*.unit_price' => 'required|numeric|min:0',
            'items.*.locations.*.notes' => 'nullable|string',
        ]);

        try {
            $count = DB::transaction(function () use ($data, $requisition) {
                $requisition = Requisition::lockForUpdate()->findOrFail($requisition->id);
                if ($requisition->approve_status !== 'approved' || $requisition->status !== 'active' || $requisition->clear_status === 'cleared') {
                    throw new \RuntimeException('Only open, approved requisitions can have items issued.');
                }
                $lines = collect($data['items'])->flatMap(fn($item) => $item['locations']);
                foreach ($lines->groupBy('requisition_item_id') as $id => $locations) {
                    $item = $requisition->items()->lockForUpdate()->findOrFail($id);
                    $remaining = round((float) $item->quantity - (float) $item->issuedItems()->where('status', 'active')->sum('issued_quantity'), 4);
                    if (round($locations->sum('issued_quantity'), 4) > $remaining) {
                        throw new \RuntimeException("Cannot issue more than the remaining quantity for {$item->item_name}.");
                    }
                    foreach ($locations as $line) {
                        RequisitionIssuedItem::create([
                            'requisition_id' => $requisition->id,
                            'requisition_item_id' => $item->id,
                            'item_code' => $item->item_code,
                            'item_name' => $item->item_name,
                            'item_category' => $item->item_category,
                            'unit' => $item->unit,
                            'unit_price' => $line['unit_price'],
                            'total_price' => $line['unit_price'] * $line['issued_quantity'],
                            'issued_quantity' => $line['issued_quantity'],
                            'location_code' => $line['location_code'],
                            'notes' => $line['notes'] ?? null,
                            'issued_by' => Auth::id(),
                            'issued_at' => now(),
                            'status' => 'active',
                            'created_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }
                if ($requisition->items()->get()->every(fn($item) => $item->isFullyIssued())) {
                    $requisition->update(['clear_status' => 'cleared', 'cleared_by' => Auth::id(), 'cleared_at' => now(), 'updated_by' => Auth::id()]);
                }
                return $lines->count();
            });
            return redirect()->route('admin.requisitions.show', $requisition)->with('success', "$count item(s) issued successfully.");
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to issue items: '.$e->getMessage())->withInput();
        }
    }

    /**
     * Manually force-clear a requisition regardless of issued qty.
     */
    public function forceClear(Request $request, Requisition $requisition)
    {
        if ($requisition->approve_status !== 'approved') {
            return redirect()->back()
                ->with('error', 'Only approved requisitions can be cleared.');
        }

        if ($requisition->clear_status === 'cleared') {
            return redirect()->back()
                ->with('error', 'This requisition is already cleared.');
        }

        $request->validate([
            'clear_reason' => 'required|string|max:500',
        ]);

        $requisition->update([
            'clear_status' => 'cleared',
            'cleared_by'   => Auth::id(),
            'cleared_at'   => now(),
            'notes'        => ($requisition->notes ? $requisition->notes . "\n" : '')
                              . '[Force-cleared by ' . Auth::user()->name . ': ' . $request->clear_reason . ']',
            'updated_by'   => Auth::id(),
        ]);

        return redirect()->route('admin.requisitions.show', $requisition->id)
            ->with('success', 'Requisition has been force-cleared successfully.');
    }

    /**
     * Update requisition items (approver can edit quantities, add/remove items while pending).
     */
    public function updateItems(Request $request, Requisition $requisition)
    {
        if ($requisition->approve_status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Items can only be edited while the requisition is pending.');
        }

        $request->validate([
            'items'                     => 'required|array|min:1',
            'items.*.item_code'         => 'required|string',
            'items.*.item_name'         => 'required|string',
            'items.*.quantity'          => ['required', 'numeric', 'min:0.0001'],
            'items.*.unit'              => 'nullable|string',
            'items.*.item_category'     => 'nullable|string',
            'items.*.location_code'     => 'required|string',
            'items.*.specifications'    => 'nullable|string',
            'items.*.id'                => 'nullable|exists:requisition_items,id',
        ]);

        DB::beginTransaction();
        try {
            $submittedIds = collect($request->items)
                ->filter(fn($i) => !empty($i['id']))
                ->pluck('id')
                ->map('intval');

            // Soft-delete items that were removed
            $requisition->allItems()
                ->whereNotIn('id', $submittedIds->toArray())
                ->update(['status' => 'delete', 'updated_by' => Auth::id()]);

            // Update existing / create new items
            foreach ($request->items as $itemData) {
                if (!empty($itemData['id'])) {
                    // Update existing item
                    RequisitionItem::where('id', $itemData['id'])
                        ->where('requisition_id', $requisition->id)
                        ->update([
                            'quantity'       => $itemData['quantity'],
                            'specifications' => $itemData['specifications'] ?? null,
                            'status'         => 'active',
                            'updated_by'     => Auth::id(),
                        ]);
                } else {
                    // New item added by approver
                    RequisitionItem::create([
                        'requisition_id' => $requisition->id,
                        'item_code'      => $itemData['item_code'],
                        'item_name'      => $itemData['item_name'],
                        'item_category'  => $itemData['item_category'] ?? null,
                        'unit'           => $itemData['unit'] ?? null,
                        'quantity'       => $itemData['quantity'],
                        'location_code'  => $itemData['location_code'],
                        'specifications' => $itemData['specifications'] ?? null,
                        'status'         => 'active',
                        'created_by'     => Auth::id(),
                        'updated_by'     => Auth::id(),
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admin.requisitions.show', $requisition->id)
                ->with('success', 'Requisition items updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to update items: ' . $e->getMessage())
                ->withInput();
        }
    }
}
