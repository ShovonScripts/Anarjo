<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\GeneratesUniqueSlug;
use App\Livewire\Concerns\UploadsMedia;
use App\Models\Author;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Authors extends Component
{
    use GeneratesUniqueSlug, UploadsMedia, WithFileUploads, WithPagination;

    public $author_id;

    public $name;

    public $bio;

    public $status = 'active';

    public $photo;

    public $existing_photo;

    public $search = '';

    public $isOpen = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $authors = Author::where('name', 'like', '%'.$this->search.'%')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.authors', compact('authors'))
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
        $this->photo = null;

        $author = Author::findOrFail($id);
        $this->author_id = $author->id;
        $this->name = $author->name;
        $this->bio = $author->bio;
        $this->status = $author->status;
        $this->existing_photo = $author->photo;
        $this->isOpen = true;
    }

    public function store()
    {
        if ($this->bio === '') {
            $this->bio = null;
        }

        $this->validate();

        $data = [
            'name' => $this->name,
            'slug' => $this->generateUniqueSlug(
                Author::class,
                $this->name,
                $this->author_id ? (int) $this->author_id : null,
                'author',
                'name'
            ),
            'bio' => $this->bio,
            'status' => $this->status,
        ];

        if ($this->photo) {
            $data['photo'] = $this->storeMedia($this->photo, 'authors');
        } elseif ($this->author_id && ! $this->existing_photo) {
            $data['photo'] = null;
        }

        Author::updateOrCreate(['id' => $this->author_id], $data);

        session()->flash('message', $this->author_id ? 'Author updated.' : 'Author created.');
        $this->resetInput();
        $this->resetValidation();
        $this->isOpen = false;
    }

    public function delete($id)
    {
        $author = Author::find($id);
        if (! $author) {
            return;
        }

        $author->delete();

        if ((int) $this->author_id === (int) $id) {
            $this->resetInput();
            $this->resetValidation();
            $this->isOpen = false;
        }

        session()->flash('message', 'Author deleted.');
    }

    private function resetInput()
    {
        $this->author_id = null;
        $this->name = '';
        $this->bio = '';
        $this->status = 'active';
        $this->photo = null;
        $this->existing_photo = null;
    }
}
