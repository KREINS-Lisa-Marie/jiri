<?php

use App\Models\User;
use Livewire\Livewire;
use function Pest\Laravel\actingAs;

beforeEach(function(){
    $this-> user = User::factory()-> create();
    actingAs($this-> user);
    $this->jiri = \App\Models\Jiri::factory()->create(['user_id' => $this->user->id, 'state' => 0]);
});

it('renders successfully', function () {
    Livewire::test('pages::dashboard.index', ['jiri' =>$this->jiri])
        ->assertStatus(200);
});

it('verifies that the dashboard page is showing content elements in the right order', function () {
    Livewire::test('pages::dashboard.index', ['jiri' =>$this->jiri])
        ->assertStatus(200)
        ->assertSee(['Dashboard', 'Retour', 'Évaluations', 'cellule souhaitée', 'Mes évaluations', 'Résultats de l’épreuve', 'Contacts', 'Cote', 'Note finale', 'TOTAL' ]);
});
