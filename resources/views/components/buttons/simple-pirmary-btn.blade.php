@props([
    'href'=> '',
])
<div class="primary-btn">
    <a href="{{$href}}" class="medium" title="Aller vers la page ajouter uné épreuve">
            {{$slot}}
    </a>
</div>
