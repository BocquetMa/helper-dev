<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Projet;

class GestionnaireProjet extends Component
{
    public $nom;
    public $description;
    public $statut = 'En cours';
    public $progression = 0;
    public $echeance;

    protected $rules = [
        'nom' => 'required|min:3',
        'progression' => 'required|integer|min:0|max:100',
    ];

    public function enregistrer()
    {
        $this->validate();

        auth()->user()->projets()->create([
            'nom' => $this->nom,
            'description' => $this->description,
            'statut' => $this->statut,
            'progression' => $this->progression,
            'echeance' => $this->echeance,
        ]);

        $this->reset(['nom', 'description', 'progression', 'echeance']);
        session()->flash('message', 'Projet ajouté avec succès.');
    }

    public function supprimer($id)
    {
        $projet = auth()->user()->projets()->findOrFail($id);
        $projet->delete();
    }

    public function render()
    {
        return view('livewire.gestionnaire-projet', [
            'projets' => auth()->user()->projets()->latest()->get()
        ]);
    }
}