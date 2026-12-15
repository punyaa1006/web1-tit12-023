
@extends('layouts.app')

@section ( 'title', 'การ์ดถึง ' .$to)

@section ('content')

<style>
    body {
        background:
            radial-gradient(ellipse at top, #315c50, transparent 60%),
            linear-gradient(135deg, #061b19, #102e29, #071511);
        font-family: Georgia, serif;
        min-height: 100vh;
    }

    .card {
        max-width: 650px;
        margin: 65px auto;
        padding: 12px;
        background: linear-gradient(135deg, #d9bd78, #fff0bd, #a9823f);
        border-radius: 8px;
        box-shadow: 0 0 35px rgba(224,185,99,.25),
                    0 25px 60px rgba(0,0,0,.5);
        position: relative;
    }

    .card::before {
        content: "✦  ✧  ❄  ✧  ✦";
        display: block;
        text-align: center;
        padding: 20px;
        color: #fff8df;
        font-size: 25px;
        letter-spacing: 12px;
        background: #12392d;
    }

    .card h1 {
        color: #9c2637 !important;
        font-size: 38px;
        letter-spacing: 3px;
        margin-top: 25px;
        text-shadow: 1px 2px 1px #d8c18b;
    }

    .card {
        text-align: center;
    }

    .card p {
        color: #244a38;
        font-size: 20px;
        line-height: 2;
        margin: 30px 20px;
    }

    .card p:first-of-type {
        background: rgba(210,190,135,.13);
        padding: 25px;
        border-top: 1px solid #c5a15b;
        border-bottom: 1px solid #c5a15b;
        font-style: italic;
    }

    .card p:last-of-type {
        color: #9c2637;
        font-size: 18px;
        font-weight: bold;
    }

    .card a {
        display: inline-block;
        margin: 20px 0 30px;
        padding: 15px 35px;
        color: #fff4d8;
        background: linear-gradient(135deg, #9e2638, #641b2b);
        border: 1px solid #d8b96e;
        text-decoration: none;
        letter-spacing: 2px;
        transition: .4s;
        box-shadow: 0 5px 15px rgba(0,0,0,.2);
    }

    .card a:hover {
        background: linear-gradient(135deg, #d5ad58, #a77c32);
        transform: translateY(-5px);
    }

    .card::after {
        content: "MERRY CHRISTMAS  •  WINTER MAGIC  •  2026";
        display: block;
        background: #12392d;
        color: #e2c47d;
        padding: 20px 5px;
        font-size: 11px;
        letter-spacing: 4px;
    }

    @media(max-width: 600px) {
        .card {
            margin: 35px 15px;
        }

        .card h1 {
            font-size: 27px;
        }

        .card p {
            font-size: 17px;
        }
    }
</style>

    <div class="card">
        <h1 style="color:red">การ์ดอวยพร</h1>

        <p>{{ $wish}}</p>

        <p>mn.{{$to}}</p>

        <a href="{{ route('card.index') }}">สร้างการ์ดใหม่</a>
    </div>

@endsection
