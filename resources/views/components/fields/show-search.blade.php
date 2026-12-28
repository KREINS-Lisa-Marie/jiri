@props([
    'wire'=> 'search'
])
<div class="text-field">
<label for="{{$wire}}" class="field__label">
    {!! $slot!!}
</label>
<input type="text" name="{{$wire}}" id="{{$wire}}" class="field__input" placeholder="{{__('pages/home.search')}}" wire:model.live.debounce.300ms="{{$wire}}">
</div>
