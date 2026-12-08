<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\GeneratesUniqueSlug;
use App\Models\BlogCategory;
use Livewire\Component;
use Livewire\WithPagination;

class BlogCategories extends Component
{
    use GeneratesUniqueSlug, WithPagination;

    public $category_id;

    public $name;

    public $description;

    public $search = '';

    public $isOpen = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = BlogCategory::withCount('blogs');

        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }

        $categories = $query->latest()->paginate(10);

        return view('livewire.admin.blog-categories', compact('categories'))
            ->layout('layouts.admin');
    }

    public function create()
    {
        $this->resetValidation();
        $this->resetInput();
        $this->isOpen = true;
    }

    public function edit($id)
    {
        $this->resetValidation();

        $cat = BlogCategory::findOrFail($id);
        $this->category_id = $cat->id;
        $this->name = $cat->name;
        $this->description = $cat->description;
        $this->isOpen = true;
    }

    public function store()
    {
        if ($this->description === '') {
            $this->description = null;
        }

        $this->validate();

        BlogCategory::updateOrCreate(
            ['id' => $this->category_id],
            [
                'name' => $this->name,
                'slug' => $this->generateUniqueSlug(
                    BlogCategory::class,
                    $this->name,
                    $this->category_id ? (int) $this->category_id : null,
                    'blog-category',
                    'name'
                ),
                'description' => $this->description,
            ]
        );

        session()->flash('message', $this->category_id ? 'Category updated.' : 'Category created.');
        $this->resetInput();
        $this->resetValidation();
        $this->isOpen = false;
    }

    public function delete($id)
    {
        $cat = BlogCategory::withCount('blogs')->find($id);
        if (! $cat) {
            return;
        }
        if ($cat->blogs_count > 0) {
            session()->flash('error', 'Cannot delete category with existing posts.');

            return;
        }
        $cat->delete();

        if ((int) $this->category_id === (int) $id) {
            $this->resetInput();
            $this->resetValidation();
            $this->isOpen = false;
        }

        session()->flash('message', 'Category deleted.');
    }

    private function resetInput()
    {
        $this->category_id = null;
        $this->name = '';
        $this->description = '';
    }
}
