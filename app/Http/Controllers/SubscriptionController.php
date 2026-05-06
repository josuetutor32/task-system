<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    //
    public function index()
    {
        return view('billing.plans');
    }

    public function subscribe(Request $request)
    {
        $user = Auth::user();

        $paymentMethod = $request->payment_method;

        $user->newSubscription('default', $request->price_id)
             ->create($paymentMethod);

        return redirect('/dashboard')->with('success', 'Subscribed!');
    }
}
