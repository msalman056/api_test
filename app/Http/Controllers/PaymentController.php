<?php


namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index() {
        return response()->json(Payment::with('user')->get());
    }

    public function store(Request $request) {
        $payment = Payment::create($request->only(['user_id','amount']));
        return response()->json($payment, 201);
    }

    public function show($id) {
        return response()->json(Payment::with('user')->findOrFail($id));
    }

    public function update(Request $request, $id) {
        $payment = Payment::findOrFail($id);
        $payment->update($request->only(['amount']));
        return response()->json($payment);
    }

    public function destroy($id) {
        Payment::destroy($id);
        return response()->json(['message' => 'Payment deleted']);
    }
}
