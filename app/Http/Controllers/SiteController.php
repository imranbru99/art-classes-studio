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

        return back()->with('success', 'Thanks! Clayridge will follow up within one business day.');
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
            'ceramics-class' => [
                'title' => 'Ceramics Class',
                'summary' => 'Wheel and hand-building series with kiln included.',
                'body' => 'Clayridge freezes seat counts early so kiln shelves are not overpromised.',
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1600&q=80',
            ],
            'drawing-foundations' => [
                'title' => 'Drawing Foundations',
                'summary' => 'Line, value, and composition labs for all levels.',
                'body' => 'Drawing series store materials lists on the engagement so kits are ready.',
                'image' => 'https://images.unsplash.com/photo-1460661419401-ecce6199ca7e?auto=format&fit=crop&w=1600&q=80',
            ],
            'painting-intensive' => [
                'title' => 'Painting Intensive',
                'summary' => 'Color studies and multi-session painting blocks.',
                'body' => 'Intensives track easel capacity so studios are not overcrowded.',
                'image' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1600&q=80',
            ],
            'open-studio-membership' => [
                'title' => 'Open Studio Membership',
                'summary' => 'Monthly hours with clay allotments and kiln credits.',
                'body' => 'Memberships log hours and firings against the member card.',
                'image' => 'https://images.unsplash.com/photo-1541961017774-22349e4a1262?auto=format&fit=crop&w=1600&q=80',
            ],
            'private-workshop' => [
                'title' => 'Private Workshop',
                'summary' => 'Team-builds and birthday clay sessions.',
                'body' => 'Private workshops inventory clay and tools before guests arrive.',
                'image' => 'https://images.unsplash.com/photo-1499781350541-7783f73d0fa0?auto=format&fit=crop&w=1600&q=80',
            ],
            'commission-consult' => [
                'title' => 'Commission Consult',
                'summary' => 'Custom piece scoping with timeline and glaze notes.',
                'body' => 'Commissions document glaze recipes and due dates before production.',
                'image' => 'https://images.unsplash.com/photo-1605721915401-679a07e1b5b4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
