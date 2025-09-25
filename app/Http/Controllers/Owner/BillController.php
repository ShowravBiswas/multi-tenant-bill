<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Flat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BillController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'flat_id' => 'required|exists:flats,id',
            'category_id' => 'required|exists:bill_categories,id',
            'month' => 'required|date',
            'amount' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $ownerId = auth()->user()->id; // owner
            $flat = Flat::where('id', $request->flat_id)->whereHas('building', function ($q) use ($ownerId) {
                $q->where('owner_id', $ownerId);
            })->firstOrFail();

            $bill = Bill::create([
                'flat_id' => $flat->id,
                'category_id' => $request->category_id,
                'owner_id' => $ownerId,
                'month' => $request->month,
                'amount' => $request->amount,
                'notes' => $request->notes
            ]);

            // send notification email (queueable)
            Mail::to($flat->owner_email ?? auth()->user()->email)
                ->queue(new BillCreated($bill));

            // if you maintain tenant user for the flat, notify tenant too
        });

        return back()->with('success', 'Bill created');
    }
}
