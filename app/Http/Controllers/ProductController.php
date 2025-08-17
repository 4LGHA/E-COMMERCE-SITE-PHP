<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the vendor's products.
     */
    public function index()
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::where('user_id', Auth::id())
            ->with(['category', 'vendor'])
            ->latest()
            ->paginate(12);

        return view('vendor.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $this->authorize('create', Product::class);

        $categories = Category::active()->ordered()->get();
        
        return view('vendor.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(ProductRequest $request)
    {
        $this->authorize('create', Product::class);

        $user = Auth::user();
        $vendor = $user->vendor;

        if (!$vendor || !$vendor->isApproved()) {
            return redirect()->back()->with('error', 'Your vendor account must be approved before you can add products.');
        }

        $data = $request->validated();
        
        // Handle image uploads
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = Storage::url($path);
            }
            $data['images'] = $images;
        }

        // Generate SKU if not provided
        if (empty($data['sku'])) {
            $data['sku'] = 'PRD-' . strtoupper(Str::random(8));
        }

        // Set vendor information
        $data['user_id'] = $user->id;
        $data['vendor_id'] = $vendor->id;
        $data['status'] = 'draft';

        $product = Product::create($data);

        return redirect()->route('vendor.products.show', $product)
            ->with('success', 'Product created successfully. You can now submit it for approval.');
    }

    /**
     * Display the specified product.
     */
    public function show(Product $product)
    {
        $this->authorize('view', $product);

        $product->load(['category', 'vendor', 'user']);

        return view('vendor.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        $categories = Category::active()->ordered()->get();

        return view('vendor.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(ProductRequest $request, Product $product)
    {
        $this->authorize('update', $product);

        $data = $request->validated();

        // Handle image uploads
        if ($request->hasFile('images')) {
            // Delete old images
            if ($product->images) {
                foreach ($product->images as $oldImage) {
                    $path = str_replace('/storage/', '', $oldImage);
                    Storage::disk('public')->delete($path);
                }
            }

            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = Storage::url($path);
            }
            $data['images'] = $images;
        }

        // Reset status to draft if product was rejected and is being updated
        if ($product->status === 'rejected') {
            $data['status'] = 'draft';
            $data['rejected_at'] = null;
            $data['rejection_reason'] = null;
        }

        $product->update($data);

        return redirect()->route('vendor.products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        // Delete product images
        if ($product->images) {
            foreach ($product->images as $image) {
                $path = str_replace('/storage/', '', $image);
                Storage::disk('public')->delete($path);
            }
        }

        $product->delete();

        return redirect()->route('vendor.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Submit product for approval.
     */
    public function submitForApproval(Product $product)
    {
        $this->authorize('update', $product);

        if ($product->status !== 'draft' && $product->status !== 'rejected') {
            return redirect()->back()->with('error', 'Only draft or rejected products can be submitted for approval.');
        }

        // Validate required fields for submission
        $requiredFields = ['name', 'description', 'price', 'category_id', 'stock_quantity'];
        foreach ($requiredFields as $field) {
            if (empty($product->$field)) {
                return redirect()->back()->with('error', "Please fill in the {$field} field before submitting.");
            }
        }

        if (empty($product->images)) {
            return redirect()->back()->with('error', 'Please add at least one product image before submitting.');
        }

        $product->update([
            'status' => 'pending_approval',
            'submitted_at' => now(),
        ]);

        // TODO: Send notification to admins
        // event(new ProductSubmittedForApproval($product));

        return redirect()->back()->with('success', 'Product submitted for approval successfully.');
    }

    /**
     * Duplicate a product.
     */
    public function duplicate(Product $product)
    {
        $this->authorize('view', $product);
        $this->authorize('create', Product::class);

        $newProduct = $product->replicate();
        $newProduct->name = $product->name . ' (Copy)';
        $newProduct->sku = 'PRD-' . strtoupper(Str::random(8));
        $newProduct->status = 'draft';
        $newProduct->submitted_at = null;
        $newProduct->approved_at = null;
        $newProduct->rejected_at = null;
        $newProduct->rejection_reason = null;
        $newProduct->views_count = 0;
        $newProduct->rating_average = 0;
        $newProduct->rating_count = 0;
        $newProduct->save();

        return redirect()->route('vendor.products.edit', $newProduct)
            ->with('success', 'Product duplicated successfully. You can now edit and submit it.');
    }
}
