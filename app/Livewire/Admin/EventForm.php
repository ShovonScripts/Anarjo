<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\GeneratesUniqueSlug;
use App\Livewire\Concerns\UploadsMedia;
use App\Models\Event;
use Livewire\Component;
use Livewire\WithFileUploads;
use Mews\Purifier\Facades\Purifier;

class EventForm extends Component
{
    use GeneratesUniqueSlug, UploadsMedia, WithFileUploads;

    public $event_id;

    public $title;

    public $date;

    public $venue;

    public $description;

    public $image;

    public $existing_image;

    public $status = 'draft';

    public $is_major = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'date' => 'nullable|date',
            'venue' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'required|in:draft,published',
        ];
    }

    public function mount($event = null): void
    {
        if ($event) {
            $event = $event instanceof Event ? $event : Event::where('slug', $event)->firstOrFail();
            $this->event_id = $event->id;
            $this->title = $event->title;
            $this->date = $event->date?->format('Y-m-d');
            $this->venue = $event->venue;
            $this->description = $event->description;
            $this->existing_image = $event->image;
            $this->status = $event->status;
            $this->is_major = (bool) $event->is_major;
        }
    }

    public function save()
    {
        foreach (['date', 'venue'] as $field) {
            if ($this->$field === '') {
                $this->$field = null;
            }
        }

        $this->validate();

        $data = [
            'title' => $this->title,
            'slug' => $this->generateUniqueSlug(
                Event::class,
                $this->title,
                $this->event_id ? (int) $this->event_id : null,
                'event'
            ),
            'date' => $this->date,
            'venue' => $this->venue,
            'description' => filled($this->description) ? Purifier::clean($this->description) : null,
            'status' => $this->status,
            'is_major' => (bool) ($this->is_major ?? false),
        ];

        if ($this->image) {
            $data['image'] = $this->storeMedia($this->image, 'events');
        } elseif ($this->event_id && ! $this->existing_image) {
            $data['image'] = null;
        }

        Event::updateOrCreate(['id' => $this->event_id], $data);

        session()->flash('message', $this->event_id ? 'Event updated.' : 'Event created.');

        $this->redirect(route('admin.events'), navigate: true);
    }

    public function removeImage()
    {
        $this->image = null;
        $this->existing_image = null;
    }

    public function render()
    {
        return view('livewire.admin.event-form')
            ->layout('layouts.admin');
    }
}
