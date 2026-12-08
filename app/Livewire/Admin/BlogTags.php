<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\GeneratesUniqueSlug;
use App\Models\BlogTag;
use Livewire\Component;
use Livewire\WithPagination;

class BlogTags extends Component
{
    use GeneratesUniqueSlug, WithPagination;

    public $tag_id;

    public $name;

    public $search = '';

    public $isOpen = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = BlogTag::withCount('blogs');

        if ($this->search) {
            $query->where('name', 'like', '%'.$this->search.'%');
        }

        $tags = $query->latest()->paginate(10);

        return view('livewire.admin.blog-tags', compact('tags'))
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

        $tag = BlogTag::findOrFail($id);
        $this->tag_id = $tag->id;
        $this->name = $tag->name;
        $this->isOpen = true;
    }

    public function store()
    {
        $this->validate();

        BlogTag::updateOrCreate(
            ['id' => $this->tag_id],
            [
                'name' => $this->name,
                'slug' => $this->generateUniqueSlug(
                    BlogTag::class,
                    $this->name,
                    $this->tag_id ? (int) $this->tag_id : null,
                    'blog-tag',
                    'name'
                ),
            ]
        );

        session()->flash('message', $this->tag_id ? 'Tag updated.' : 'Tag created.');
        $this->resetInput();
        $this->resetValidation();
        $this->isOpen = false;
    }

    public function delete($id)
    {
        $tag = BlogTag::withCount('blogs')->find($id);
        if (! $tag) {
            return;
        }
        if ($tag->blogs_count > 0) {
            session()->flash('error', 'Cannot delete tag with existing posts.');

            return;
        }
        $tag->delete();

        if ((int) $this->tag_id === (int) $id) {
            $this->resetInput();
            $this->resetValidation();
            $this->isOpen = false;
        }

        session()->flash('message', 'Tag deleted.');
    }

    private function resetInput()
    {
        $this->tag_id = null;
        $this->name = '';
    }
}
