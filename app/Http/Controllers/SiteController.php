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

        return back()->with('success', 'Thanks! Powderlane will follow up within one business day.');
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
            'multi-resort-ski-week' => [
                'title' => 'Multi-Resort Ski Week',
                'summary' => 'Linked resort days with lodging and pass timing.',
                'body' => 'Powderlane stores lift windows and transfer notes on the trip job.',
                'image' => 'https://images.unsplash.com/photo-1551524559-8af4e6624178?auto=format&fit=crop&w=1600&q=80',
            ],
            'mountain-lodge-getaway' => [
                'title' => 'Mountain Lodge Getaway',
                'summary' => 'Non-ski or mixed lodge stays with spa and trail options.',
                'body' => 'Lodge getaways track room types and late check-in flags.',
                'image' => 'https://images.unsplash.com/photo-1605540436563-5bca919a8293?auto=format&fit=crop&w=1600&q=80',
            ],
            'backcountry-intro-package' => [
                'title' => 'Backcountry Intro Package',
                'summary' => 'Guided intro days with avalanche education partners.',
                'body' => 'Backcountry packages document guide ratios and gear lists.',
                'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-mountain-holiday' => [
                'title' => 'Family Mountain Holiday',
                'summary' => 'Kid lessons, rental sizing, and downtime blocks.',
                'body' => 'Family trips keep ages and lesson times beside lodging.',
                'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f0?auto=format&fit=crop&w=1600&q=80',
            ],
            'heli-ski-coordination' => [
                'title' => 'Heli-Ski Coordination',
                'summary' => 'Heli deposits, weather holds, and lodge staging.',
                'body' => 'Heli jobs log weather windows and backup ski days.',
                'image' => 'https://images.unsplash.com/photo-1483728642384-2c918d4388b9?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-ski-incentive' => [
                'title' => 'Corporate Ski Incentive',
                'summary' => 'Team ski rewards with roster and spend caps.',
                'body' => 'Incentive trips attach cost centers and waiver status.',
                'image' => 'https://images.unsplash.com/photo-1418985991508-e47386d96a71?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
