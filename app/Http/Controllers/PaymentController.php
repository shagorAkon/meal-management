<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        // Fetch payments for current month
        $startOfMonth = date('Y-m-01');
        $endOfMonth = date('Y-m-t');

        $payments = Payment::where('mess_id', $mess->id)
            ->whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->with('member')
            ->orderBy('payment_date', 'desc')
            ->get();

        // Fetch active members for payment logging dropdown
        $members = Member::where('mess_id', $mess->id)
            ->where('status', 'active')
            ->get();

        $totalCollected = $payments->sum('amount');

        return view('payments.index', compact('payments', 'members', 'totalCollected'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $mess = $user->mess;

        if (!$mess) {
            abort(404, 'No associated mess found.');
        }

        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'in:Cash,bKash,Nagad,Bank Transfer'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        // Validate member belongs to this mess
        $member = Member::findOrFail($validated['member_id']);
        if ($member->mess_id !== $mess->id) {
            abort(403, 'Unauthorized.');
        }

        Payment::create([
            'mess_id' => $mess->id,
            'member_id' => $validated['member_id'],
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'],
        ]);

        ActivityLog::log($mess->id, 'payment_recorded', "Recorded deposit of BDT " . number_format($validated['amount'], 2) . " from member '{$member->name}'.");

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        if ($payment->mess_id !== auth()->user()->mess_id) {
            abort(403, 'Unauthorized action.');
        }

        $payment->delete();

        ActivityLog::log($payment->mess_id, 'payment_deleted', "Deleted deposit of BDT " . number_format($payment->amount, 2) . ".");

        return redirect()->route('payments.index')->with('success', 'Payment record deleted.');
    }
}
