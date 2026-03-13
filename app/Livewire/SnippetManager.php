<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Snippet;
use Illuminate\Support\Facades\Auth;

class SnippetManager extends Component
{
    public $title, $code, $language = 'php';

    protected $rules = [
        'title' => 'required|min:3',
        'code' => 'required',
        'language' => 'required',
    ];

    public function save()
    {
        $this->validate();

        Auth::user()->snippets()->create([
            'title' => $this->title,
            'code' => $this->code,
            'language' => $this->language,
        ]);

        $this->reset(['title', 'code']);
        
        session()->flash('message', 'Snippet ajouté avec succès !');
    }

    public function render()
    {
        return view('livewire.snippet-manager', [
            'snippets' => Auth::user()->snippets()->latest()->get()
        ]);
    }
}