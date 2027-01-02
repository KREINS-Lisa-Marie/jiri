<?php

use App\Models\Attendance;
use Livewire\Component;

new class extends Component
{

    public $jiri_id;
    public $token;

    public $evaluationProgress = [];


    //tri
    public $sortField = 'first_name';
    public $sortDirection = 'desc';

    protected $queryString = ['sortField', 'sortDirection'];


    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }


    public function mount($token)
    {
        $this->token = $token;

        $attendance = Attendance::where('token', $token)->firstOrFail();    // first n'affiche pas d'erreru si token mauvais
        $this->jiri_id = $attendance->jiri_id;

        session(['token' => $token]);
        /*
         https://laravel.com/php/docs/session#the-global-session-helper
         *
        */
    }

    public function render()
    {
        $students = Attendance::with('contact')->where('jiri_id', $this->jiri_id)->where('role', 0)->get();
        $evaluators = Attendance::with('contact')->where('jiri_id', $this->jiri_id)->where('role', 1)->get();
        $homeworks = \App\Models\Homework::where('jiri_id', $this->jiri_id)->pluck('id');

        $currentEvaluator = Attendance::where('token', $this->token)->first();
        $evaluatorId = $currentEvaluator->contact_id;

        $isEvaluated = [];

        foreach ($students as $student){
            $contactId = $student->contact_id;

            $implementations = \App\Models\Implementation::where('contact_id' , $contactId)->whereIn('homework_id', $homeworks)->pluck('id');
            // implemenatations qui ont homework_id dans les homeworks du jiri pour cet étudiant

            $scoresShouldHave = count($implementations);

            $scores = \App\Models\Score::whereIn('implementation_id', $implementations)->where('contact_id', $evaluatorId)->count();

            if ($scores != $scoresShouldHave){
                $isEvaluated[$contactId] = false;
            }else {
                $isEvaluated[$contactId] = true;
            }

            $this->evaluationProgress[$contactId] = "$scores / $scoresShouldHave";
        }

        if ($this->sortDirection == 'asc'){
            $students = $students->sortBy('contact.first_name');
        }else{
            $students = $students->sortByDesc('contact.first_name');
        }

        $evaluator = \App\Models\Contact::where('id', $evaluatorId)->first();
        $jiri = \App\Models\Jiri::where('id', $this->jiri_id)->first();

        return view('pages.evaluator.⚡index.index', compact('students', 'evaluators', 'isEvaluated', 'evaluator', 'jiri'))->title(__('general.evaluator'));
    }
};

/*
 * https://laravel.com/php/docs/eloquent-relationships#eager-loading
 * évite problèmes N+1 par après
 *
 * https://laravel.com/php/docs/collections#method-sortby
 * */
