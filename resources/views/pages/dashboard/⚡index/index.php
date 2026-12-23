<?php

use App\Models\Attendance;
use App\Models\Homework;
use App\Models\Jiri;
use Livewire\Component;

new class extends Component
{
    //modal
    public $modalStudent= '';
    public $modalEvaluator = '';
    public $modalScores = [];



    public $jiri_id;
    public $weighting_options = [];
    public $second_weighting = false;


    //public $second_weightings= [];

    public  bool $isopenEvaluationDetailsModal = false;
    public  bool $isopenCautionModal = false;
    public bool $isFinished = false;


//tri
    public $sortField = 'last_name';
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

    public function closeModal(): void
    {
        $this->isopenEvaluationDetailsModal = false;
        $this->isopenCautionModal = false;
    }

    public function openEvaluationDetailsModal()
    {
        $this->isopenEvaluationDetailsModal = true;
    }

    public function finishEvaluation()
    {
        $this->isFinished = true;

        $this->closeModal();

        // TO DO
    }

    public function openCautionModal()
    {
        $this->isopenCautionModal = true;
    }

    public function mount( Jiri $jiri)
    {
        $this->jiri_id = $jiri->id;
        $this->weighting_options = [
            [
                'name' => __('pages/dashboard.no_second_weighting'),
                'value' => false,
            ],
            [
                'name' => __('pages/dashboard.fix_second_weighting'),
                'value' => true,
            ],
        ];

    }

    public function render()
    {
        $jiri = Jiri::findOrFail($this->jiri_id);
        $evaluators=  Attendance::with('contact')->where('jiri_id', $jiri->id)->where('role', 1)->get();
        $evaluated = Attendance::with('contact')->where('jiri_id', $jiri->id)->where('role', 0)->get();

        $projects = [];
        $weightings = [];
        $homeworks = Homework::with('project')->where('jiri_id', $jiri->id)->get();
        //https://laravel.com/framework/docs/13.x/eloquent-relationships#eager-loading
        // utiliser with() fait diminuer les requetes

        foreach ($homeworks as $homework){
            $projects[$homework->project_id] = $homework->project->name;        // projects[ key =>value]
            $weightings[$homework->project_id] = $homework->weighting;
        }

        $totalWeighting = 0;




        return view('pages.dashboard.⚡index.index', [
            'jiri'=>$jiri,
            'evaluated'=>$evaluated,
            'evaluators'=>$evaluators,
            'projects'=>$projects,
            'weightings'=>$weightings,
            'totalWeighting'=>$totalWeighting,
        ])->title(__('general.dashboard'));


    }

    //to do:  second weighting
};
