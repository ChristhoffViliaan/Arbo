<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OurGallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $galleries = OurGallery::query()
            ->where(function ($query) use ($search): void {
                $query->where('image', 'like', '%' . $search . '%')
                    ->orWhere('alt_text', 'like', '%' . $search . '%');
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.gallery.index', compact('galleries', 'search'));
    }

    public function create(): View
    {
        return view('admin.gallery.form');
    }

    public function store(Request $request): RedirectResponse
    {
        OurGallery::create($this->validatedData($request));

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Gallery image created.');
    }

    public function edit(OurGallery $gallery): View
    {
        return view('admin.gallery.form', compact('gallery'));
    }

    public function update(Request $request, OurGallery $gallery): RedirectResponse
    {
        $gallery->update($this->validatedData($request));

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Gallery image updated.');
    }

    public function destroy(OurGallery $gallery): RedirectResponse
    {
        $gallery->delete();

        return redirect()
            ->route('admin.gallery.index')
            ->with('status', 'Gallery image deleted.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'image' => ['required', 'string', 'max:255', 'not_regex:/\.\./', 'regex:/^[A-Za-z0-9_-]+(?:\/[A-Za-z0-9_.-]+)*$/'],
            'alt_text' => ['required', 'string', 'max:255'],
        ]);
    }
}
