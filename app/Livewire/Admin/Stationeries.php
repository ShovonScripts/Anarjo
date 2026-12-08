<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\GeneratesUniqueSlug;
use App\Livewire\Concerns\UploadsMedia;
use App\Models\Brand;
use App\Models\Stationery;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Stationeries extends Component
{
    use GeneratesUniqueSlug, UploadsMedia, WithFileUploads, WithPagination;

    public $stationery_id;

    public $title;

    public $brand_id;

    public $description;

    public $price;

    public $sale_price;

    public $stock;

    public $image;

    public $new_image;

    public $featured = false;

    public $status = 'draft';

    public $search = '';

    public $isOpen = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'brand_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'new_image' => 'nullable|image|max:2048',
            'featured' => 'boolean',
            'status' => 'required|in:draft,published,archived',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $items = Stationery::with('brand')
            ->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(10);

        $brands = Brand::where('status', 'active')->get();

        return view('livewire.admin.stationeries', compact('items', 'brands'))
            ->layout('layouts.admin');
    }

    public function create()
    {
        $this->resetValidation();
        $this->resetInputFields();
        $this->isOpen = true;
    }

    public function edit($id)
    {
        $this->resetValidation();
        $this->new_image = null;

        $item = Stationery::findOrFail($id);
        $this->stationery_id = $item->id;
        $this->title = $item->title;
        $this->brand_id = $item->brand_id;
        $this->description = $item->description;
        $this->price = $item->price;
        $this->sale_price = $item->sale_price;
        $this->stock = $item->stock;
        $this->image = $item->image;
        $this->featured = (bool) $item->featured;
        $this->status = $item->status;
        $this->isOpen = true;
    }

    public function store()
    {
        $this->normalizeNullableInputs();
        $this->validate();

        $data = $this->except([
            'stationery_id', 'image', 'new_image', 'isOpen', 'search',
        ]);

        // Ensure MySQL non-nullable numeric/boolean columns always receive valid typed values.
        $data['price'] = (float) $data['price'];
        $data['stock'] = (int) $data['stock'];
        $data['featured'] = (bool) ($data['featured'] ?? false);

        if ($this->new_image) {
            $data['image'] = $this->storeMedia($this->new_image, 'stationeries');
        } elseif ($this->stationery_id && ! $this->image) {
            $data['image'] = null;
        }

        $data['slug'] = $this->generateUniqueSlug(
            Stationery::class,
            $this->title,
            $this->stationery_id ? (int) $this->stationery_id : null,
            'stationery'
        );

        Stationery::updateOrCreate(['id' => $this->stationery_id], $data);

        session()->flash('message', $this->stationery_id ? 'Stationery updated.' : 'Stationery created.');
        $this->resetInputFields();
        $this->resetValidation();
        $this->isOpen = false;
    }

    public function removeImage(): void
    {
        $this->new_image = null;
        $this->image = null;
    }

    public function delete($id)
    {
        $item = Stationery::find($id);
        if (! $item) {
            return;
        }

        $item->delete();

        if ((int) $this->stationery_id === (int) $id) {
            $this->resetInputFields();
            $this->resetValidation();
            $this->isOpen = false;
        }

        session()->flash('message', 'Stationery deleted.');
    }

    private function normalizeNullableInputs(): void
    {
        foreach (['brand_id', 'sale_price', 'description'] as $field) {
            if ($this->$field === '') {
                $this->$field = null;
            }
        }
    }

    private function resetInputFields()
    {
        $this->stationery_id = null;
        $this->title = '';
        $this->brand_id = null;
        $this->description = null;
        $this->price = 0;
        $this->sale_price = null;
        $this->stock = 0;
        $this->image = null;
        $this->new_image = null;
        $this->featured = false;
        $this->status = 'draft';
    }
}
