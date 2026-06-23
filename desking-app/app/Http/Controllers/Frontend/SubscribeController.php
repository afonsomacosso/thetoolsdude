<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubscribeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['email' => 'required|email', 'name' => 'nullable|string|max:100']);
        $subscriber = Subscriber::firstOrCreate(
            ['email' => $request->email],
            ['name' => $request->name, 'token' => Str::random(32), 'active' => true, 'confirmed_at' => now()]
        );
        return back()->with('subscribe_success', 'You have been subscribed successfully.');
    }

    public function unsubscribe(string $token)
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        $subscriber->update(['active' => false]);
        return view('frontend.unsubscribed');
    }
}
