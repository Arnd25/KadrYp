@props(['text', 'href' , 'type' => 'link', 'class'])


<a class="{{'px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-xl '. $class}}" href="{{ route('home') }}">{{$text}}</a>
