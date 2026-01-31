<?php

namespace App\Livewire\Templates;

use Livewire\Component;
use App\Models\PostTemplate;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public $templates = [];

    public $name;
    public $template_text;
    public $platform;

    public $editingId = null;

    public function mount()
    {
        $this->loadTemplates();
    }

    public function loadTemplates()
    {
        $this->templates = PostTemplate::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();
    }

    public function resetForm()
    {
        $this->editingId   = null;
        $this->name        = '';
        $this->template_text = '';
        $this->platform    = '';
    }

    public function createNew()
    {
        $this->resetForm();
    }

    public function edit($id)
    {
        $template = PostTemplate::where('user_id', Auth::id())->findOrFail($id);

        $this->editingId     = $template->id;
        $this->name          = $template->name;
        $this->template_text = $template->template_text;
        $this->platform      = $template->platform;
    }

    public function save()
    {
        $data = $this->validate([
            'name'          => 'required|string|max:255',
            'template_text' => 'required|string',
            'platform'      => 'nullable|string|max:50',
        ]);

        if ($this->editingId) {
            // Update
            $template = PostTemplate::where('user_id', Auth::id())
                ->findOrFail($this->editingId);

            $template->update($data);
        } else {
            // Create baru
            PostTemplate::create([
                'user_id'       => Auth::id(),
                'name'          => $data['name'],
                'template_text' => $data['template_text'],
                'platform'      => $data['platform'] ?? null,
            ]);
        }

        $this->resetForm();
        $this->loadTemplates();

        session()->flash('status', 'Template disimpan.');
    }

    public function delete($id)
    {
        $template = PostTemplate::where('user_id', Auth::id())->findOrFail($id);
        $template->delete();

        // Jika sedang mengedit template yang dihapus, reset form
        if ($this->editingId == $id) {
            $this->resetForm();
        }

        $this->loadTemplates();

        session()->flash('status', 'Template dihapus.');
    }

    public function render()
    {
        return view('livewire.templates.index');
    }
}
