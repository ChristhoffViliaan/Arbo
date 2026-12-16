<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $products = Product::query()
            ->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('price', 'like', '%' . $search . '%');
            })
            ->orderBy('id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create(): View
    {
        return view('admin.products.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name'],
            'description' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Enter a product name.',
            'name.unique' => 'A product with this name already exists.',
            'description.required' => 'Enter a product description.',
            'price.required' => 'Enter a product price or pricing note.',
            'image.required' => 'Choose a product image.',
            'image.image' => 'The product image must be a valid image file.',
            'image.mimes' => 'The product image must be JPG, JPEG, PNG, or WebP.',
            'image.max' => 'The product image must not exceed 5 MB.',
        ]);

        $imagePath = $request->file('image')->storePublicly('uploads/products', 'public');

        if ($imagePath === false) {
            throw new RuntimeException('Unable to store the product image.');
        }

        $data['image'] = $imagePath;
        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Product created.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('products', 'name')->ignore($product->id)],
            'description' => ['required', 'string', 'max:10000'],
            'price' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Enter a product name.',
            'name.unique' => 'A product with this name already exists.',
            'description.required' => 'Enter a product description.',
            'price.required' => 'Enter a product price or pricing note.',
            'image.image' => 'The product image must be a valid image file.',
            'image.mimes' => 'The product image must be JPG, JPEG, PNG, or WebP.',
            'image.max' => 'The product image must not exceed 5 MB.',
        ]);

        unset($data['image']);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->storePublicly('uploads/products', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('Unable to store the product image.');
            }

            $previousImage = $product->image;
            $data['image'] = $imagePath;
        }

        $product->update($data);

        if (isset($previousImage)) {
            $this->deleteUploadedImage($previousImage);
        }

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $image = $product->image;
        $product->delete();
        $this->deleteUploadedImage($image);

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function deleteUploadedImage(string $image): void
    {
        if (! str_starts_with($image, 'uploads/products/')) {
            return;
        }

        $disk = Storage::disk('public');

        if (! $disk->delete($image) && $disk->exists($image)) {
            throw new RuntimeException('Unable to delete the product image.');
        }
    }
}
