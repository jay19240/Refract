@extends('layout')

@section('content')
<div class="container">
    @foreach ($series as $serie)
    <div class="mov">
        <div class="mov-cover">
            <img class="mov-cover-img" src="{{ $serie->cover }}" alt="{{ $serie->title }}">
            <div class="mov-m">{{ $serie->last_ep }}</div>
        </div>
        <a class="mov-t" href="/series/{{ $serie->slug }}">{{ $serie->title }}</a>
    </div>
    @endforeach
    <div class="pages">
        {{ $series->onEachSide(1)->links('pagination::default') }}
    </div>
</div>
@endsection