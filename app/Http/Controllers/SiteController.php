<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Pinlane will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'open-bowl-block' => [
                'title' => 'Open Bowl Block',
                'summary' => 'Hourly lane blocks for walk-ins and groups.',
                'body' => 'Pinlane reserves contiguous lanes so Milwaukee groups are not split across the house.',
                'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80',
            ],
            'league-night' => [
                'title' => 'League Night',
                'summary' => 'Season sheets with dues and standings notes.',
                'body' => 'League nights lock lanes and keep roster changes on the same job record.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1600&q=80',
            ],
            'birthday-party-package' => [
                'title' => 'Birthday Party Package',
                'summary' => 'Timed parties with shoes, pizza window, and host lane.',
                'body' => 'Party packages include start times so the kitchen and desk stay synced.',
                'image' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1600&q=80',
            ],
            'cosmic-bowl-night' => [
                'title' => 'Cosmic Bowl Night',
                'summary' => 'Lights-down blocks with music notes for teens and adults.',
                'body' => 'Cosmic bookings flag AV needs so the house does not double-book sound.',
                'image' => 'https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0?auto=format&fit=crop&w=1600&q=80',
            ],
            'shoe-rental-set' => [
                'title' => 'Shoe Rental Set',
                'summary' => 'Sized pairs tracked against the booking.',
                'body' => 'Shoe sets update stock so popular sizes do not vanish mid-shift.',
                'image' => 'https://images.unsplash.com/photo-1545585934-9d0d9d8b0b8a?auto=format&fit=crop&w=1600&q=80',
            ],
            'ball-drill-pro-shop' => [
                'title' => 'Ball Drill / Pro Shop',
                'summary' => 'Drilling and grip notes on the customer file.',
                'body' => 'Pro-shop jobs link span measurements to reorders and invoices.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
