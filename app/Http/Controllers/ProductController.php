<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of products
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('product.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product = new Product();
        $product->title = $request->title;
        $product->description = $request->description;
        $product->price = $request->price;

        $product->save();

        // Handle multiple image uploads
        if ($request->hasFile('images')) {
            $images = $request->file('images');
            $slug = Str::slug($request->title);
            $timestamp = time();
            
            foreach ($images as $index => $imageFile) {
                $extension = $imageFile->getClientOriginalExtension();
                $filename = $slug . '-' . $timestamp . '-' . ($index + 1) . '.' . $extension;

                // Save original image
                $imagePath = $imageFile->storeAs('uploads', $filename, 'public');

                // Create thumbnail
                $thumbnailPath = $this->createThumbnail($imageFile, $slug, $timestamp . '-' . ($index + 1), $extension);
                if (!$thumbnailPath) {
                    $thumbnailPath = $imagePath; // Fallback to original
                }

                // Save to product_images table
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $imagePath,
                    'thumbnail' => $thumbnailPath
                ]);

                // Set first image as main image
                if ($index === 0) {
                    $product->image = $imagePath;
                    $product->thumbnail = $thumbnailPath;
                    $product->save();
                }
            }
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully with ' . count($images ?? []) . ' image(s)!');
    }

    /**
     * Display the specified product
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product->title = $request->title;
        $product->description = $request->description;
        $product->price = $request->price;

        // Handle image update
        if ($request->hasFile('images')) {
            // Delete old images from product_images table
            foreach ($product->images as $image) {
                if ($image->image) {
                    Storage::disk('public')->delete($image->image);
                }
                if ($image->thumbnail) {
                    Storage::disk('public')->delete($image->thumbnail);
                }
                $image->delete();
            }

            // Delete old main images
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            if ($product->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }

            $images = $request->file('images');
            $slug = Str::slug($request->title);
            $timestamp = time();
            
            foreach ($images as $index => $imageFile) {
                $extension = $imageFile->getClientOriginalExtension();
                $filename = $slug . '-' . $timestamp . '-' . ($index + 1) . '.' . $extension;

                // Save original image
                $imagePath = $imageFile->storeAs('uploads', $filename, 'public');

                // Create thumbnail
                $thumbnailPath = $this->createThumbnail($imageFile, $slug, $timestamp . '-' . ($index + 1), $extension);
                if (!$thumbnailPath) {
                    $thumbnailPath = $imagePath; // Fallback to original
                }

                // Save to product_images table
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $imagePath,
                    'thumbnail' => $thumbnailPath
                ]);

                // Set first image as main image
                if ($index === 0) {
                    $product->image = $imagePath;
                    $product->thumbnail = $thumbnailPath;
                }
            }
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Product updated successfully with ' . count($images ?? []) . ' image(s)!');
    }

    /**
     * Remove the specified product
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // Images will be deleted automatically via model event

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }

    /**
     * Create thumbnail from uploaded image using GD Library
     */
    private function createThumbnail($file, $slug, $timestamp, $extension)
    {
        // Check if GD extension is loaded
        if (!extension_loaded('gd')) {
            Log::info('GD extension not loaded, using original image as thumbnail');
            return null; // Will fall back to original image
        }

        $thumbnailFilename = $slug . '-' . $timestamp . '-thumb.' . $extension;
        $thumbnailPath = 'uploads/thumbnails/' . $thumbnailFilename;

        // Get the full path to save thumbnail
        $fullPath = storage_path('app/public/' . $thumbnailPath);

        // Create thumbnails directory if it doesn't exist
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        try {
            // Get image info
            $imageInfo = @getimagesize($file->getRealPath());
            if (!$imageInfo) {
                Log::error('Failed to get image size from: ' . $file->getClientOriginalName());
                return null;
            }

            $mimeType = $imageInfo['mime'];

            // Create image resource based on type
            switch ($mimeType) {
                case 'image/jpeg':
                    $source = @imagecreatefromjpeg($file->getRealPath());
                    break;
                case 'image/png':
                    $source = @imagecreatefrompng($file->getRealPath());
                    break;
                case 'image/gif':
                    $source = @imagecreatefromgif($file->getRealPath());
                    break;
                default:
                    Log::warning('Unsupported image type: ' . $mimeType);
                    return null;
            }

            if (!$source) {
                Log::error('Failed to create image resource from: ' . $file->getClientOriginalName());
                return null;
            }

            // Get original dimensions
            $width = imagesx($source);
            $height = imagesy($source);

            // Calculate thumbnail dimensions (300x300)
            $thumbWidth = 300;
            $thumbHeight = 300;

            // Calculate scaling
            $scale = min($thumbWidth / $width, $thumbHeight / $height);
            $newWidth = floor($width * $scale);
            $newHeight = floor($height * $scale);

            // Create thumbnail with white background
            $thumb = imagecreatetruecolor($thumbWidth, $thumbHeight);

            if (!$thumb) {
                imagedestroy($source);
                Log::error('Failed to create thumbnail image');
                return null;
            }

            // Fill background with white
            $white = imagecolorallocate($thumb, 255, 255, 255);
            imagefilledrectangle($thumb, 0, 0, $thumbWidth, $thumbHeight, $white);

            // Center the image
            $x = floor(($thumbWidth - $newWidth) / 2);
            $y = floor(($thumbHeight - $newHeight) / 2);

            // Resize and copy
            imagecopyresampled($thumb, $source, $x, $y, 0, 0, $newWidth, $newHeight, $width, $height);

            // Save thumbnail
            $saved = false;
            switch ($mimeType) {
                case 'image/jpeg':
                    $saved = @imagejpeg($thumb, $fullPath, 90);
                    break;
                case 'image/png':
                    $saved = @imagepng($thumb, $fullPath, 9);
                    break;
                case 'image/gif':
                    $saved = @imagegif($thumb, $fullPath);
                    break;
            }

            // Free memory
            imagedestroy($source);
            imagedestroy($thumb);

            if ($saved) {
                Log::info('Thumbnail created successfully: ' . $thumbnailPath);
                return $thumbnailPath;
            } else {
                Log::error('Failed to save thumbnail: ' . $fullPath);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Thumbnail creation failed: ' . $e->getMessage());
            return null;
        }
    }
}
