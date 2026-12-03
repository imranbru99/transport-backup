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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Transport Backup',
                'category' => 'Transport',
                'blurb' => 'Unit, Plate, Delivered, Opened, Amount, Source',
                'body' => 'Ivoryline records Transport Backup for Transport Backup in Dubai.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Transport Backup',
                'category' => 'Transport',
                'blurb' => 'Account, Contact, Credit ok, Due, Handler, Sequence',
                'body' => 'Ivoryline records Accounts · Transport Backup for Transport Backup in Dubai.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Ivoryline',
                'category' => 'Transport',
                'blurb' => 'Money record, Payer, Due, Reference, Currency, Money note',
                'body' => 'Ivoryline records Money · Ivoryline for Transport Backup in Dubai.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dubai',
                'category' => 'Transport',
                'blurb' => 'Person, Role title, Phone, Active, Crew note, Language',
                'body' => 'Ivoryline records Crew · Dubai for Transport Backup in Dubai.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Transport Backup',
                'category' => 'Transport',
                'blurb' => 'Supplier, Item, Lead days, Supplier contact, Contract until, Tax number',
                'body' => 'Ivoryline records Suppliers · Transport Backup for Transport Backup in Dubai.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Ivoryline',
                'category' => 'Transport',
                'blurb' => 'Entry, Happened, What happened, Severity, Witness, File reference',
                'body' => 'Ivoryline records Diary · Ivoryline for Transport Backup in Dubai.',
                'image' => '',
            ],
        ];
    }
}
