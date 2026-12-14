@extends('layouts.app')

@section ( 'title', 'การ์ดถึง ' .$to)

@section ('content')
    <div.class="card">
        <h1>การ์ดอวยพร</h1>

        <p>{{ $wish}}</p>

        <p>mn.{{$to}}</p>

    <a href="{{ route('card.index') }}">สร้างการ์ดใหม่</a>
</div>

@endsection