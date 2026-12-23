<div class="bg-opacity">
    <div class="confirmation-modal border-r-big d-flex flex-c j-c-center flex-gap-56 max-w-modal">
        <p class="medium max-w-desktop">{{ __('pages/dashboard.confirm_finish') }}</p>
        <div class="d-flex flex-row gap-12 wrap j-c-center">
            <button type="button" wire:click="finishEvaluation" class="primary-btn medium">
                {{__('pages/dashboard.finish_jiri')}}
            </button>
            <button type="button" wire:click="closeModal" class="secondary-btn medium">
                {{__('pages/dashboard.cancel')}}
            </button>
        </div>
    </div>
</div>
