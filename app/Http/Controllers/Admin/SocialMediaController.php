<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialMediaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $socialMedias = SocialMedia::query()
            ->where(function ($query) use ($search): void {
                $query->where('url', 'like', '%' . $search . '%')
                    ->orWhere('aria-label', 'like', '%' . $search . '%');
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.social-media.index', compact('socialMedias', 'search'));
    }

    public function create(): View
    {
        return view('admin.social-media.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:500'],
            'aria-label' => ['required', 'string', 'max:255'],
        ], [
            'url.required' => 'Enter the social media URL.',
            'url.url' => 'Enter a valid URL, including https://.',
            'url.max' => 'The URL must not exceed 500 characters.',
            'aria-label.required' => 'Enter the social media platform name.',
        ]);

        SocialMedia::create($data);

        return redirect()
            ->route('admin.social-media.index')
            ->with('status', 'Social media link created.');
    }

    public function edit(SocialMedia $socialMedia): View
    {
        return view('admin.social-media.form', ['socialMedia' => $socialMedia]);
    }

    public function update(Request $request, SocialMedia $socialMedia): RedirectResponse
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:500'],
            'aria-label' => ['required', 'string', 'max:255'],
        ], [
            'url.required' => 'Enter the social media URL.',
            'url.url' => 'Enter a valid URL, including https://.',
            'url.max' => 'The URL must not exceed 500 characters.',
            'aria-label.required' => 'Enter the social media platform name.',
        ]);

        $socialMedia->update($data);

        return redirect()
            ->route('admin.social-media.index')
            ->with('status', 'Social media link updated.');
    }

    public function destroy(SocialMedia $socialMedia): RedirectResponse
    {
        $socialMedia->delete();

        return redirect()
            ->route('admin.social-media.index')
            ->with('status', 'Social media link deleted.');
    }
}
