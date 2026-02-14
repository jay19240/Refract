@extends('layout')

@section('content')
<div class="container">
    <span class="serieTitle">{{ $serie->title }}</span>
    <iframe src="{{ $episode->video_url }}" scrolling="no" frameborder="0" width="100%" height="450px" allowfullscreen="true" webkitallowfullscreen="true" mozallowfullscreen="true"></iframe>
    <div class="blocEP">
        <span class="blocEP-title">FR</span>
        <ul class="blocEP-list">
            @foreach ($serie->episodes as $ep)
            <li class="blocEP-list-item {{ $ep->id == $episode->id ? 'active' : '' }}">
                <a href="/series/{{ $serie->slug }}?ep={{ $ep->position + 1 }}" class="blocEP-list-item-link">{{ $ep->title }}</a>
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection