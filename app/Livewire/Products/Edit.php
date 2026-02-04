<?php

namespace App\Livewire\Products;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Concession;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\UpdateProductRequest;

/**
 * Componente Livewire para editar un producto.
 * Permite actualizar nombre, descripción, precios, categoría, concesión, imagen y estado del producto.
 * @package App\Livewire\Products
 * @author Ian Labrada
 * @version 1.0.0
 */
class Edit extends Component
{
    use WithFileUploads;

    public $productId;
    public $name        = '';
    public $description = '';
    public $upc         = '';
    public $sku         = '';
    public $cost;
    public $sale_price;
    public $category_id;
    public $concession_id;
    public $is_active   = true;
    public $image;
    public $currentImageUrl;
    public bool $hasFixedConcession = false;
    public $imageMarkedForDeletion = false;

    public function mount($product)
    {
        $productModel = Product::findOrFail($product);
        $this->authorize('update', $productModel);
        $this->productId       = $productModel->id;
        $this->name            = $productModel->name;
        $this->description     = $productModel->description;
        $this->upc             = $productModel->upc;
        $this->sku             = $productModel->sku;
        $this->cost            = $productModel->cost;
        $this->sale_price      = $productModel->sale_price;
        $this->category_id     = $productModel->category_id;
        $this->concession_id   = $productModel->concession_id;
        $this->is_active       = $productModel->is_active;
        $this->currentImageUrl = $productModel->image_url;
        $user = auth()->user();
        $this->hasFixedConcession = filled($user->userProfile?->concession_id);

    }

    public function rules()
    {
        $request = new UpdateProductRequest();
        $request->productId = $this->productId;
        $request->concession_id = $this->concession_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new UpdateProductRequest())->messages();
    }

    private function deleteImageFromDisk($imagePath)
    {
        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }

    public function removeImage()
    {
        if ($this->image) {
            $this->image = null;
            return;
        }

        if ($this->currentImageUrl) {
            $this->imageMarkedForDeletion = true;
            $this->currentImageUrl = null;
        }
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $product = Product::findOrFail($this->productId);
                $before = $product->toArray();

                $imageUrl = $product->image_url;
                if ($this->imageMarkedForDeletion) {
                    $this->deleteImageFromDisk($product->image_url);
                    $imageUrl = null;
                }
                if ($this->image) {
                    $this->deleteImageFromDisk($product->image_url);
                    $imageUrl = $this->image->store('product-images', 'public');
                }

                $product->update([
                    ...$this->only([
                        'name', 'description', 'upc','sku', 'cost',
                        'sale_price', 'category_id', 'concession_id', 'is_active'
                    ]),
                    'slug'       => Str::slug($validated['name']),
                    'image_url'  => $imageUrl,
                    'updated_by' => auth()->id(),
                ]);

                $after = $product->fresh()->toArray();
                $product->audit('products.update', $before, $after, true);

                session()->flash('success', 'Producto actualizado correctamente!');
            });
        } catch (\Throwable $e) {
            if (isset($this->productId)) {
                $product = Product::find($this->productId);
                if ($product) {
                    $product->audit('products.update', null, null, false, $e->getMessage());
                }
            }
            session()->flash('error', 'Ocurrió un error al actualizar el producto.');
        }

        return redirect()->route('products.index');
    }

    public function render()
    {
        $categories = ProductCategory::query()->where('is_active',true)->get();
        $concessions = Concession::forUser()
            ->orderBy('created_at', 'desc')
            ->get(['id', 'name']);

        return view('livewire.products.edit', [
            'categories'  => $categories,
            'concessions' => $concessions,
        ])->layout('layouts.app');
    }
}
