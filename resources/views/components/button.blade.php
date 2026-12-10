@props(['text', 'href' => '' , 'type' => 'link', 'class'])

@if($type === 'link')
    <a class="{{'px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-md '. $class}}" href="{{ route('home') }}">{{$text}}</a>
@elseif($type === 'button')
    <button type="submit" class="{{'px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-md '. $class}}">{{$text}}</button>
@endif


