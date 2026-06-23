<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Models\Newsletter;
use App\Models\Post;
use App\Mail\NewsletterMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index() {
        $subscribers = Subscriber::latest()->paginate(30);
        return view('admin.subscribers.index', compact('subscribers'));
    }

    public function export(): StreamedResponse
    {
        $subscribers = Subscriber::where('active',true)->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=subscribers.csv'];
        return response()->streamDownload(function() use ($subscribers) {
            $fp = fopen('php://output', 'w');
            fputcsv($fp, ['Name','Email','Subscribed At']);
            foreach ($subscribers as $s) fputcsv($fp, [$s->name, $s->email, $s->created_at]);
            fclose($fp);
        }, 'subscribers.csv', $headers);
    }

    public function newsletters() {
        $newsletters = Newsletter::latest()->paginate(20);
        $posts = Post::published()->latest()->take(50)->get();
        return view('admin.subscribers.newsletters', compact('newsletters','posts'));
    }

    public function sendNewsletter(Request $request)
    {
        $request->validate(['subject' => 'required|string', 'post_ids' => 'required|array']);
        $newsletter = Newsletter::create([
            'subject' => $request->subject,
            'post_ids' => $request->post_ids,
            'status' => 'sent',
            'sent_at' => now(),
        ]);
        $subscribers = Subscriber::where('active',true)->whereNotNull('confirmed_at')->get();
        $posts = Post::whereIn('id', $request->post_ids)->get();
        foreach ($subscribers as $subscriber) {
            Mail::to($subscriber->email)->queue(new NewsletterMail($newsletter, $posts, $subscriber));
        }
        $newsletter->update(['sent_count' => $subscribers->count()]);
        return redirect()->back()->with('success', 'Newsletter queued for '.$subscribers->count().' subscribers.');
    }
}
