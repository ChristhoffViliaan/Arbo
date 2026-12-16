<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurBlog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $blogs = OurBlog::query()
            ->where(function ($query) use ($search): void {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('subtext', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.blogs.index', compact('blogs', 'search'));
    }

    public function create(): View
    {
        return view('admin.blogs.form');
    }

    public function store(Request $request): RedirectResponse
    {
        OurBlog::create($this->validatedData($request));

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'Blog post created.');
    }

    public function edit(OurBlog $blog): View
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, OurBlog $blog): RedirectResponse
    {
        $blog->update($this->validatedData($request));

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'Blog post updated.');
    }

    public function destroy(OurBlog $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('status', 'Blog post deleted.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtext' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'image' => ['required', 'string', 'max:255', 'not_regex:/\.\./', 'regex:/^[A-Za-z0-9_-]+(?:\/[A-Za-z0-9_.-]+)*$/'],
        ]);
    }
}
