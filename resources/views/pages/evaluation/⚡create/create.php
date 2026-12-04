<?php

use App\Models\Contact;
use App\Models\Homework;
use App\Models\Implementation;
use App\Models\Jiri;
use Livewire\Component;

new class extends Component
{
    public Implementation $implementation;      // das was ich bewerte also die arbeit
    public Jiri $jiri;
    public Contact $contact;
    public $homeworks = [];     //arbeiten von der jiri
    public $criterias = [];

    public function mount(Jiri $jiri, Contact $contact): void
    {
       $this->contact = $contact;
        $this->jiri = $jiri;
        $this->homeworks = Homework::with('project', 'criteria')->where('jiri_id', $this->jiri->id)->get();
        // with()
        // https://laravel.com/php/docs/eloquent-relationships#eager-loading-multiple-relationships
        // car sinon il se peut que j'ai un soucis N+1

        foreach ($this->homeworks as $homework){
            $this->criterias[$homework->id] = $homework->criteria->name;
            // id => [name, name,..]
        }
    }

    public function render()
    {
        return view('pages.evaluation.⚡create.create', )->title(__('general.evaluation'));
    }
};
