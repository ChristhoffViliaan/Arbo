<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyValues;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CompanyValueController extends Controller
{
    private const ICONS = ['accountability', 'reliability', 'breakthrough', 'ownership'];

    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $companyValues = CompanyValues::query()
            ->where(function ($query) use ($search): void {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('icon', 'like', '%' . $search . '%');
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.company-values.index', compact('companyValues', 'search'));
    }

    public function create(): View
    {
        return view('admin.company-values.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'icon' => ['required_without:icon_image', 'nullable', Rule::in(self::ICONS)],
            'icon_image' => ['required_without:icon', 'nullable', 'image', 'mimes:png', 'max:2048'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
        ], [
            'icon.required_without' => 'Choose a built-in icon or upload a PNG icon.',
            'icon.in' => 'Choose one of the available built-in icons.',
            'icon_image.required_without' => 'Choose a built-in icon or upload a PNG icon.',
            'icon_image.image' => 'The company value icon must be a valid image.',
            'icon_image.mimes' => 'The company value icon must be a PNG file.',
            'icon_image.max' => 'The company value PNG must not exceed 2 MB.',
            'title.required' => 'Enter a company value title.',
            'description.required' => 'Enter a company value description.',
        ]);

        // The uploaded PNG takes precedence visually; icon remains populated because
        // the database column is required and the image is stored separately.
        $data['icon'] = $data['icon'] ?? 'accountability';

        if ($request->hasFile('icon_image')) {
            $imagePath = $request->file('icon_image')->storePublicly('uploads/company-values', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('Unable to store the company value icon.');
            }

            $data['icon_image'] = $imagePath;
        }

        CompanyValues::create($data);

        return redirect()
            ->route('admin.company-values.index')
            ->with('status', 'Company value created.');
    }

    public function edit(CompanyValues $companyValue): View
    {
        return view('admin.company-values.form', ['companyValue' => $companyValue]);
    }

    public function update(Request $request, CompanyValues $companyValue): RedirectResponse
    {
        $data = $request->validate([
            'icon' => ['sometimes', 'nullable', Rule::in(self::ICONS)],
            'icon_image' => ['nullable', 'image', 'mimes:png', 'max:2048'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
        ], [
            'icon.in' => 'Choose one of the available built-in icons.',
            'icon_image.image' => 'The company value icon must be a valid image.',
            'icon_image.mimes' => 'The company value icon must be a PNG file.',
            'icon_image.max' => 'The company value PNG must not exceed 2 MB.',
            'title.required' => 'Enter a company value title.',
            'description.required' => 'Enter a company value description.',
        ]);

        $previousImage = $companyValue->icon_image;

        // An empty icon means keep the current icon unless a new PNG is uploaded.
        $shouldClearImage = ! empty($data['icon'] ?? null) && ! $request->hasFile('icon_image');

        if (empty($data['icon'] ?? null)) {
            unset($data['icon']);
        }

        if ($request->hasFile('icon_image')) {
            $imagePath = $request->file('icon_image')->storePublicly('uploads/company-values', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('Unable to store the company value icon.');
            }

            $data['icon_image'] = $imagePath;
        } elseif ($shouldClearImage) {
            // Choosing a built-in icon removes the previously uploaded PNG.
            $data['icon_image'] = null;
        } else {
            unset($data['icon_image']);
        }

        $companyValue->update($data);

        if ($previousImage !== $companyValue->icon_image) {
            $this->deleteUploadedIcon($previousImage);
        }

        return redirect()
            ->route('admin.company-values.index')
            ->with('status', 'Company value updated.');
    }

    public function destroy(CompanyValues $companyValue): RedirectResponse
    {
        $image = $companyValue->icon_image;
        $companyValue->delete();
        $this->deleteUploadedIcon($image);

        return redirect()
            ->route('admin.company-values.index')
            ->with('status', 'Company value deleted.');
    }

    private function deleteUploadedIcon(?string $image): void
    {
        if ($image === null || ! str_starts_with($image, 'uploads/company-values/')) {
            return;
        }

        $disk = Storage::disk('public');

        if (! $disk->delete($image) && $disk->exists($image)) {
            throw new RuntimeException('Unable to delete the company value icon.');
        }
    }
}
