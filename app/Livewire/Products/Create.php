<?php

namespace App\Livewire\Products;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Concession;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreProductRequest;

/**
 * Componente Livewire para crear un producto.
 * Permite ingresar nombre, descripción, precios, categoría, concesión, imagen y estado del producto.
 * @package App\Livewire\Products
 * @author Ian Labrada
 * @version 1.0.0
 */
class Create extends Component
{
    use WithFileUploads;

    public $name        = '';
    public $description = '';
    public $upc         = '';
    public $sku         = '';
    public $is_active   = true;
    public $cost;
    public $sale_price;
    public $category_id;
    public $concession_id;
    public $image;
    public bool $hasFixedConcession = false;
    protected $code;

    public function mount()
    {
        $this->authorize('create', Product::class);

        $user = auth()->user();
        $this->hasFixedConcession = filled($user->userProfile?->concession_id);

        if ($this->hasFixedConcession) {
            $this->concession_id = $user->userProfile->concession_id;
        }
    }

    public function rules()
    {
        $request = new StoreProductRequest();
        $request->concession_id = $this->concession_id;
        return $request->rules();
    }

    public function messages()
    {
        return (new StoreProductRequest())->messages();
    }

    public function removeImage()
    {
        $this->image = null;
    }

    public function save()
    {
        $validated = $this->validate();

        try {
            DB::transaction(function () use ($validated) {
                $imageUrl = null;

                if ($this->image) {
                    $imageUrl = $this->image->store('product-images', 'public');
                }

                $product = Product::create([
                    ...$this->only([
                        'name', 'description', 'upc', 'sku', 'cost',
                        'sale_price', 'category_id', 'concession_id', 'is_active'
                    ]),
                    'slug'       => Str::slug($validated['name']),
                    'code'       => Str::upper(Str::random(32)),
                    'image_url'  => $imageUrl,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);

                $after = $product->fresh()->toArray();
                $product->audit('products.create', null, $after, true);

                session()->flash('success', 'Producto creado correctamente!');
            });
        } catch (\Throwable $e) {
            if(isset($product)) {
                $product->audit('products.create', null, null, false, $e->getMessage());
            }
            session()->flash('error', 'Ocurrió un error al crear el producto.');
        }

        return redirect()->route('products.index');
    }

    public function render()
    {
        $categories = ProductCategory::query()->where('is_active', true)->get();
        $concessions = Concession::forUser()
            ->where('is_active',true)
            ->orderBy('created_at', 'desc')
            ->get(['id', 'name']);

        return view('livewire.products.create', [
            'categories'  => $categories,
            'concessions' => $concessions,
        ])->layout('layouts.app');
    }
}
