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

        return back()->with('success', 'Thanks! Northloom will follow up within one business day.');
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
            'limited-drops' => [
                'title' => 'Limited Drops',
                'summary' => 'Seasonal capsules with capped size runs and release windows.',
                'body' => 'Northloom publishes drop calendars so preorders and live stock never collide silently.',
                'image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80',
            ],
            'essentials-restocks' => [
                'title' => 'Essentials Restocks',
                'summary' => 'Core tees, layers, and bottoms on a predictable replenishment cadence.',
                'body' => 'Essentials restocks include size-curve notes before the cart reopens.',
                'image' => 'https://images.unsplash.com/photo-1489987707025-941f724b4d3e?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-capsules' => [
                'title' => 'Wholesale Capsules',
                'summary' => 'Boutique packs with MOQs and lookbook sheets.',
                'body' => 'Wholesale orders lock pack contents and ship windows before deposit.',
                'image' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1600&q=80',
            ],
            'studio-fittings' => [
                'title' => 'Studio Fittings',
                'summary' => 'Denver appointments for sizing and fabric feel before you order.',
                'body' => 'Fittings book against sample inventory with notes stored on the client file.',
                'image' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-embroidery' => [
                'title' => 'Custom Embroidery',
                'summary' => 'Small-run marks for teams and events on approved blanks.',
                'body' => 'Custom work requires art approval and unit minimums on the order.',
                'image' => 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=1600&q=80',
            ],
            'returns-exchanges' => [
                'title' => 'Returns & Exchanges',
                'summary' => 'Clear windows with ticket statuses customers can check.',
                'body' => 'Return tickets track RMA, restock, and refund without spreadsheet archaeology.',
                'image' => 'https://images.unsplash.com/photo-1467043237213-65f2da53396f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
