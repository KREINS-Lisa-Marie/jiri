@props([
    'href'=> '',
])
<a href="{{$href}}" class="not-evaluated-btn">
    <span class="evaluation">
    <svg class="evaluation-btn-icon" width="16" height="16">
        <use href="#evaluation-btn-icon"></use>
    </svg>
    </span>
    <span class="medium">{{__('pages/dashboard.to_evaluate')}}</span>
</a>
