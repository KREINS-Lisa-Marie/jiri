<?php

use App\Models\Contact;
use App\Models\Jiri;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Image;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $project_search = '';

    public Project $project;

    public int $state = 1;
    public string $specifications ='';
    public string $name ='';
    public string $project_information= '';

    //project modal
    public bool $isopenProjectCreateModal = false;
    public bool $isopenProjectUpdateModal = false;

    //contact
    public ?Contact $contact = null;
    public $contact_search = '';
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public $profile_img = null;
    public $current_img = null;

    //Contact modal

    public bool $isopenContactModal = false;


    public $sortContactField = 'created_at';
    public $sortContactDirection = 'desc';

    protected $queryStringContact = ['sortContactField', 'sortContactDirection'];

    //Jiri

    public Jiri $jiri;
    public $jiri_search = '';
    public string $jiri_name = '';
    public string $jiri_date = '';
    public string $jiri_time = '';
    public string $jiri_state = '';


    public $sortJiriField = 'created_at';
    public $sortJiriDirection = 'desc';

    protected $queryStringJiri = ['sortJiriField', 'sortJiriDirection'];



//tri
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    protected $queryString = ['sortField', 'sortDirection'];


    public string $successMessage = '';     //message pour dire à l'utilisateur qu'il a sauvé le contact parce que sinon, on ne voit pas si ça a marché ou pas.
    public string $projectSuccessMessage = '';     //message pour dire à l'utilisateur qu'il a sauvé le projet parce que sinon, on ne voit pas si ça a marché ou pas.



    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }
    public function archiveContact(Contact $contact)
    {
        if ($contact->archived == false) {
            $contact->update([
                'archived' => true,
            ]);
        }
    }
    public function disarchiveContact(Contact $contact)
    {
        if ($contact->archived == true) {
            $contact->update([
                'archived' => false,
                ]);
        }
    }

    public function sortContactsBy($field)
    {

        if ($this->sortContactField === $field) {
            $this->sortContactDirection = $this->sortContactDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortContactDirection = 'asc';
        }

        $this->sortContactField = $field;
    }

    public function sortJirisBy($field)
    {
        if ($this->sortJiriField === $field) {
            $this->sortJiriDirection = $this->sortJiriDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortJiriDirection = 'asc';
        }

        $this->sortJiriField = $field;
    }


    public function openProjectUpdateModal(Project $project)
    {

        $this->projectSuccessMessage = '';
        $this->project = Project::findOrFail($project->id);

        $this->authorize('update', $project);   // ajouter car sinon policy ne marche pas
        $this->name = $project->name;
        $this->specifications = $project->specifications ?? '';
        $this->project_information = $project->project_information ?? '';
        $this->state = $project->state;

        $this->isopenProjectUpdateModal = true;
    }

    public function openProjectCreateModal()
    {
        $this->projectSuccessMessage = '';

        $this->name = '';
        $this->specifications = '';
        $this->project_information = '';
        $this->state = true;

        $this->authorize('create', \App\Models\Project::class);   // ajouter car sinon policy ne marche pas
        $this->isopenProjectCreateModal = true;
    }



    public function openContactModal(Contact $contact)
    {
        $this->successMessage = '';

        $this->first_name = '';
        $this->last_name = '';
        $this->profile_img = null;
        $this->current_img = null;
        $this->email = '';

        if ($contact->exists) {
        $this->contact = Contact::findOrFail($contact->id);
        $user_id = Auth()->user();
        $this->authorize('update', $contact);   // ajouter car sinon policy ne marche pas
        $this->first_name = $contact->first_name ?? '';
        $this->last_name = $contact->last_name ?? '';
        $this->profile_img = null;
        $this->current_img = $contact->profile_img ?? null;
        $this->email = $contact->email ?? '';
        }
        else{
            $this->authorize('create', Contact::class);   // ajouter car sinon policy ne marche pas
        }

        $this->isopenContactModal = true;
    }

    public function closeModal(): void
    {
        $this->isopenProjectUpdateModal = false;
        $this->isopenProjectCreateModal = false;
        $this->isopenContactModal = false;
    }

    public function render(): View
    {
        $projects = Project::get()->all();
        $user_id = Auth::user()->id;

        $currentexams = Jiri::where('user_id', $user_id)
            ->where('state', true)->get();


        return view('pages.home.⚡index.index',  [
            'currentexams' => $currentexams,
            'projects' => Project::query()
                ->where('user_id', $user_id)
                ->where(function ($query){
                    $query->where('name', 'like', '%' . $this->project_search . '%');
                })
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate(10, ['*'], 'projectPage')->onEachSide(0),


            'available_contacts'=> Contact::query()
                ->where('user_id', $user_id)
                ->where('archived', false)
                ->where(function ($query){
                    $query->where('first_name', 'like', '%' . $this->contact_search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->contact_search . '%')
                        ->orWhere('email', 'like', '%' . $this->contact_search . '%');
                })
                ->orderBy($this->sortContactField, $this->sortContactDirection)
                ->paginate(10, ['*'], 'availablePage')->onEachSide(0),
            'archived_contacts'=>  Contact::query()
                ->where('user_id', $user_id)
                ->where('archived', true)
                ->where(function ($query){
                    $query->where('first_name', 'like', '%' . $this->contact_search . '%')
                        ->orWhere('last_name', 'like', '%' . $this->contact_search . '%')
                        ->orWhere('email', 'like', '%' . $this->contact_search . '%');
                })
                ->orderBy($this->sortContactField, $this->sortContactDirection)
                ->paginate(10, ['*'], 'archivedPage')->onEachSide(0),
            'jiris'=>  Jiri::query()
                ->where('user_id', $user_id)
                ->where(function ($query){
                    $query->where('name', 'like', '%' . $this->jiri_search . '%')
                        ->orWhere('date', 'like', '%' . $this->jiri_search . '%')
                        ->orWhere('state', 'like', '%' . $this->jiri_search . '%')->orWhere('time', 'like', '%' . $this->jiri_search . '%');
                })
                ->orderBy($this->sortJiriField, $this->sortJiriDirection)
                ->paginate(10, ['*'], 'jiriPage')->onEachSide(0),
        ])->title(__('general.dashboard'));



        /*
          https://laravel.com/framework/docs/master/pagination#multiple-paginator-instances-per-page
         */

    }

    public function mount()
    {
        $this->authorize('view-any', Project::class);
        $this->authorize('view-any', Contact::class);
        $this->authorize('view-any', Jiri::class);
    }

    public function storeProject(): void
    {
        $this->authorize('create', Project::class);

        $user_id = Auth::user()->id;

        $validated_data= $this->validate([
            'name'=>'required|string|max:255',
            'specifications'=>'required|string|max:255',
            'project_information'=>'required|string',
        ]);

        $project = Project::create([
            'name'=>$validated_data['name'],
            'user_id'=>$user_id,
            'state'=>1,
            'specifications'=>$validated_data['specifications'],
            'project_information'=>$validated_data['project_information'],
        ]);

        $this->projectSuccessMessage = __('pages/home.project_saved');

    }

    public function updateProject(): void
    {
        $this->authorize('update',  $this->project);

        $user_id = Auth::user()->id;

        $validated_data= $this->validate([
            'name'=>'required|string|max:255',
            'specifications'=>'required|string|max:255',
            'project_information'=>'required|string',
            'state'=>'required|bool',
        ]);

        $project = $this->project->update([
            'name'=>$validated_data['name'],
            'state'=>$validated_data['state'],
            'specifications'=>$validated_data['specifications'],
            'project_information'=>$validated_data['project_information'],
        ]);

        $this->projectSuccessMessage = __('pages/home.project_saved');
    }


    public function saveContact(): void
    {
        $this->authorize('create', Contact::class);

        $user_id = Auth::user()->id;

        $validated_data= $this->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'required|string|max:255',
            'profile_img'=>'image|nullable|mimes:jpg,jpeg,png,webp',
            'email'=>['required','string','email','max:255','max:255',Rule::unique('contacts')->ignore($this->contact?->id)],
        ]);


        if ($this->profile_img){
            //$image_path = $this->contact_image->store(config('contactimage.originals_path'), 's3');
            $image_path = $this->profile_img->store(config('contactimage.originals_path'), 'public');
            $filename = pathinfo($image_path, PATHINFO_FILENAME) .'.jpg';
            /*  je prends le nom sans le .jpeg, .png, .webP etc. et puis je lui donne .jpeg à la fin*/
            /* basename($image_path); pas utiliser car sinon il prend encore le .png etc avec dans le nom */
            $image = Image::fromUpload($this->profile_img);
            $sizes = config('contactimage.sizes');
            $compression = config('contactimage.jpg_compression');

            foreach ($sizes as $size){

                $variant = $image->scale(height: $size['height']);
                $variant = $variant->toJpg()->quality($compression);

                $variant_path = sprintf(
                    config('contactimage.variants_path_pattern'),
                    $size['width'],
                    $size['height']
                );
                /*\Storage::disk('s3')->put($variant_path.'/'.$filename,
                    $variant->encodeUsingFormat(\Intervention\Image\Format::JPEG, quality: $compression))*/

                $image_path = $variant->storePubliclyAs(path: $variant_path, name: $filename, disk: 'public');
            }
        }
        else{
            $image_path = $this->current_img ?? null;
        }


        $validated_data['profile_img'] = $image_path;

        if ($this->contact){
            $this->contact->update($validated_data);
        }else{
            $validated_data['archived'] = false;
            $validated_data['user_id'] = $user_id;
            Contact::create($validated_data);
        }
        $this->successMessage = __('pages/home.contact_saved');
    }

    public function updatedProjectSearch(): void
    {
        $this->resetPage('projectPage');
    }
    public function updatedContactSearch(): void
    {
        $this->resetPage('archivedPage');
        $this->resetPage('availablePage');
    }
    public function updatedJiriSearch(): void
    {
        $this->resetPage('jiriPage');
    }

};


/*
 * https://laravel.com/php/docs/images#uploaded-files
 * https://laravel.com/php/docs/images#resizing-images
 * https://www.php.net/manual/en/function.pathinfo.php
 * */
