<div class="text-field">
    <label for="{{$name}}"  class="field__label" >
        {!! $slot !!}
    </label>
    <input type="hidden" name="MAX_FILE_SIZE" value="3000000000"/>
    <input type="file" wire:model="{{$wire}}" id="{{$name}}" name="{{$name}}" class="file-input field__input">
    @error($name)
        <p class="error">
            {{$message}}
        </p>
    @enderror
    <div wire:loading wire:target="{{$wire}}">Uploading...</div>        {{--indicateur de chargement--}}
</div>
{{--
https://livewire.laravel.com/docs/4.x/uploads
https://livewire.laravel.com/docs/4.x/uploads#loading-indicators
--}}
