@props([
    'id',
    'name',
    'placeholder' => '',
    'wire',
    'value' => '',
    'wire_model' => 'blur',
])
<div class="text-field">
    <label for="{!! $name !!}" class="field__label sro">
        {!! $slot!!}
    </label>
    <input
        @if($wire_model === 'blur')
            wire:model.blur="{{$wire}}"
        @elseif($wire_model === 'live')
            wire:model.live.debounce.800ms="{{$wire}}"
        @endif
           type="text" name="{{$name}}" id="{{$id}}" value="{{$value ?? ''}}" class="field__input" placeholder="{{$placeholder}}"
           aria-required="true">
    @error($name)
    <p class="mb-32 error">{{$message}}</p>
    @enderror

    {{--
    wire blurr heisst dass das das formulaire schon an server schickt wenn aus dem feld raus geht also kann das theoretisch button ersetzen aber besser muss auf button whire submit machen!!!
    --}}
</div>
