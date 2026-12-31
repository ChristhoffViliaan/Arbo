<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SalesHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $products = Product::query()
            ->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('unit_price', 'like', '%' . $search . '%');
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
            'unit_price' => ['required', 'integer', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Enter a product name.',
            'name.unique' => 'A product with this name already exists.',
            'description.required' => 'Enter a product description.',
            'unit_price.required' => 'Enter the unit price.',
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
        $data['show_price'] = $request->boolean('show_price');

        try {
            $product = DB::transaction(function () use ($data): Product {
                $product = Product::create($data);

                if ((int) $product->quantity > 0) {
                    SalesHistory::query()->create([
                        'user_id' => Auth::id(),
                        'product_id' => $product->id,
                        'movement_type' => 'initial',
                        'quantity_changed' => $product->quantity,
                        'previous_quantity' => 0,
                        'new_quantity' => $product->quantity,
                        'notes' => 'Initial stock entered when the product was created.',
                    ]);
                }

                return $product;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($imagePath);
            throw $exception;
        }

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
            'unit_price' => ['required', 'integer', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'name.required' => 'Enter a product name.',
            'name.unique' => 'A product with this name already exists.',
            'description.required' => 'Enter a product description.',
            'unit_price.required' => 'Enter the unit price.',
            'image.image' => 'The product image must be a valid image file.',
            'image.mimes' => 'The product image must be JPG, JPEG, PNG, or WebP.',
            'image.max' => 'The product image must not exceed 5 MB.',
        ]);

        unset($data['image']);
        $data['show_price'] = $request->boolean('show_price');
        $previousImage = null;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->storePublicly('uploads/products', 'public');

            if ($newImage === false) {
                throw new RuntimeException('Unable to store the product image.');
            }

            $previousImage = $product->image;
            $data['image'] = $newImage;
        }

        try {
            DB::transaction(function () use ($product, $data): void {
                $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
                $previousQuantity = (int) $lockedProduct->quantity;
                $newQuantity = (int) $data['quantity'];

                $lockedProduct->update($data);

                if ($previousQuantity !== $newQuantity) {
                    SalesHistory::query()->create([
                        'user_id' => Auth::id(),
                        'product_id' => $lockedProduct->id,
                        'movement_type' => 'adjustment',
                        'quantity_changed' => $newQuantity - $previousQuantity,
                        'previous_quantity' => $previousQuantity,
                        'new_quantity' => $newQuantity,
                        'notes' => 'Manual stock adjustment by an administrator.',
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($newImage !== null) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        if ($previousImage !== null) {
            $this->deleteUploadedImage($previousImage);
        }

        return redirect()->route('admin.products.index')->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->salesOrderItems()->exists()
            || $product->receiveProductItems()->exists()
            || $product->salesHistories()->exists()) {
            return redirect()->route('admin.products.index')
                ->with('status', 'This product has transaction history and cannot be deleted.');
        }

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
