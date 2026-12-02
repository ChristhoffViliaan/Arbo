<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $members = Member::query()
            ->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('title', 'like', '%' . $search . '%');
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.members.index', compact('members', 'search'));
    }

    public function create(): View
    {
        return view('admin.members.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:members,name'],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Enter the member name.',
            'name.unique' => 'A member with this name already exists.',
            'title.required' => 'Enter the member role or title.',
            'image.required' => 'Choose a member photo.',
            'image.image' => 'The member photo must be a valid image file.',
            'image.mimes' => 'The member photo must be JPG, JPEG, PNG, or WebP.',
            'image.max' => 'The member photo must not exceed 5 MB.',
        ]);

        $imagePath = $request->file('image')->storePublicly('uploads/members', 'public');

        if ($imagePath === false) {
            throw new RuntimeException('Unable to store the member image.');
        }

        $data['image'] = $imagePath;
        Member::create($data);

        return redirect()
            ->route('admin.members.index')
            ->with('status', 'Member created.');
    }

    public function edit(Member $member): View
    {
        return view('admin.members.form', ['member' => $member]);
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('members', 'name')->ignore($member->id)],
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Enter the member name.',
            'name.unique' => 'A member with this name already exists.',
            'title.required' => 'Enter the member role or title.',
            'image.image' => 'The member photo must be a valid image file.',
            'image.mimes' => 'The member photo must be JPG, JPEG, PNG, or WebP.',
            'image.max' => 'The member photo must not exceed 5 MB.',
        ]);

        unset($data['image']);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->storePublicly('uploads/members', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('Unable to store the member image.');
            }

            $previousImage = $member->image;
            $data['image'] = $imagePath;
        }

        $member->update($data);

        if (isset($previousImage)) {
            $this->deleteUploadedImage($previousImage);
        }

        return redirect()
            ->route('admin.members.index')
            ->with('status', 'Member updated.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $image = $member->image;
        $member->delete();
        $this->deleteUploadedImage($image);

        return redirect()
            ->route('admin.members.index')
            ->with('status', 'Member deleted.');
    }

    private function deleteUploadedImage(string $image): void
    {
        if (! str_starts_with($image, 'uploads/members/')) {
            return;
        }

        $disk = Storage::disk('public');

        if (! $disk->delete($image) && $disk->exists($image)) {
            throw new RuntimeException('Unable to delete the member image.');
        }
    }
}
