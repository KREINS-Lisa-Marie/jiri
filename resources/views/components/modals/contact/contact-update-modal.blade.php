@props([
    'successMessage' => '',
    'currentImg'=> null,
    'profileImg'=> null,
])
<div {{ $attributes->class(['bg-opacity']) }} wire:keydown.escape.window ="closeModal()" >
    <button wire:click="closeModal" class="close-modal d-inline">
        {{__('pages/home.close')}}
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
             class="d-inline">
            <path
                d="M6.40331 18.3113L5.69531 17.6033L11.2953 12.0033L5.69531 6.40331L6.40331 5.69531L12.0033 11.2953L17.6033 5.69531L18.3113 6.40331L12.7113 12.0033L18.3113 17.6033L17.6033 18.3113L12.0033 12.7113L6.40331 18.3113Z"
                fill="black"/>
        </svg>
    </button>
    <form wire:submit.prevent="saveContact" class="modal drawer" wire:click.outside="closeModal()"  enctype="multipart/form-data">
        @csrf
        <fieldset>
            <div class="d-flex flex-c gap-24 ">
                <div>
                    <legend class="h2-title bold">
                        {{__('pages/home.save_contact')}}
                    </legend>
                    <p class="obligations">
                        {{__('pages/exams.mandatory_fields')}}
                    </p>
                </div>
                <div class="d-flex flex-c gap-24 ">
                    <x-fields.text wire="last_name" name="last_name" id="last_name" placeholder="Doe">
                        {{__('pages/home.last_name_required')}}
                    </x-fields.text>
                    <x-fields.text wire="first_name" name="first_name" id="first_name" placeholder="John">
                        {{__('pages/home.first_name_required')}}
                    </x-fields.text>
                    <x-fields.email></x-fields.email>
                    @if($currentImg)
                        <dl>
                            <dt class="medium m-b-16">
                                {{__('pages/home.current_img')}}
                            </dt>
                            <dd>
                                {{--{{Storage::disk('s3')->url('images/contacts/variants/288x288/'.basename($available_contact->profile_img))}}"--}}
                                <img src="{!! asset('storage/images/contacts/variants/200x200/'.pathinfo($currentImg, PATHINFO_FILENAME).'.jpg') !!}" alt="{{__('pages/home.current_img')}}" class="big_contact-img">
                            </dd>
                        </dl>
                        <p class="l-h-24">
                            {{__('pages/home.change_img')}}
                        </p>
                    @endif
                    @if($profileImg)
                        <dl>
                            <dt class="medium m-b-16">
                                {{__('pages/home.new_img')}}
                            </dt>
                            <dd>
                                <img src="{{$profileImg->temporaryUrl()}}" alt="{{__('pages/home.profile_image')}}" class=" big_contact-img">
                                {{--
                                https://livewire.laravel.com/docs/4.x/uploads#temporary-preview-urls
                                --}}
                            </dd>
                        </dl>
                        <button type="button" class="primary-btn" wire:click="$set('profile_img', null)">
                            {{__('pages/home.delete_new_img')}}
                        </button>
                        {{-- https://livewire.laravel.com/docs/4.x/actions#set --}}
                        {{--Comme ça je ne dois pas faire une nouvelle fonction dans les fichiers--}}
                    @endif
                    <x-fields.file name="profile_img" wire="profile_img" >
                        {{__('pages/home.profile_image')}}
                    </x-fields.file>
                    @if($profileImg ==null && $currentImg == null)
                        <p>
                            {{__('pages/home.no_new_img')}}
                        </p>
                    @endif

                </div>
            </div>
            <x-buttons.submit-btn class="m-t-80 min-w-full">
                {{__('pages/home.save')}}
            </x-buttons.submit-btn>

            @if($successMessage)
                <p class="success success-modal">
                    {{$successMessage}}
                </p>
            @endif
        </fieldset>
    </form>
</div>
