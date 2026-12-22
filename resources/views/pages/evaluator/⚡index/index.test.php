<?php

use App\Models\User;
use Livewire\Livewire;
use Illuminate\Support\Str;


beforeEach(function() {
    $this->user = User::factory()->create();
    $jiri = \App\Models\Jiri::factory()->create(['user_id' => $this->user->id]);
    $person = \App\Models\Contact::factory()->create();
    $attendance = \App\Models\Attendance::factory()->create([
        'contact_id' => $person->id,
        'token' => Str::random(32),
        'role' => 1,
        'jiri_id' => $jiri->id,
    ]);
    $this->token = $attendance->token;
});

it('renders successfully', function () {
    Livewire::test('pages::evaluator.index', ['token'=>$this->token])
        ->assertStatus(200);
});


it('verifies that the evaluator page is showing content elements in the right order', function () {
    Livewire::test('pages::evaluator.index', ['token'=>$this->token])
        ->assertStatus(200)
        ->assertSee(['Dashboard', 'Évaluations', 'Etudiants à évaluer', 'Action']);
});
