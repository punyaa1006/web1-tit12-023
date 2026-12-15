
@extends('layouts.app')

@section('title','สร้างการ์ดอวยพร')

@section('content')

<style>
    body {
        background:
            radial-gradient(ellipse at top, #315c50, transparent 60%),
            linear-gradient(135deg, #061b19, #102e29, #071511);
        font-family: Georgia, serif;
        min-height: 100vh;
    }

    .christmas-container {
        min-height: 85vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 15px;
    }

    .christmas-card {
        width: 100%;
        max-width: 620px;
        padding: 12px;
        background: linear-gradient(135deg, #d9bd78, #fff0bd, #a9823f);
        border-radius: 8px;
        box-shadow: 0 0 35px rgba(224,185,99,.25),
                    0 25px 60px rgba(0,0,0,.5);
    }

    .inner-card {
        background: #fffaf0;
        text-align: center;
        padding: 35px;
        border: 2px solid #12392d;
    }

    .top-decoration {
        background: #12392d;
        color: #e2c47d;
        padding: 20px;
        font-size: 25px;
        letter-spacing: 10px;
    }

    .christmas-card h1 {
        color: #9c2637;
        font-size: 34px;
        margin-top: 30px;
        letter-spacing: 2px;
    }

    .subtitle {
        color: #a9823f;
        font-size: 12px;
        letter-spacing: 5px;
        margin-bottom: 30px;
    }

    .tree {
        font-size: 65px;
        margin: 15px 0;
    }

    .christmas-card label {
        display: block;
        text-align: left;
        color: #174533;
        font-size: 16px;
        margin: 20px 0 8px;
    }

    .christmas-card input {
        width: 100%;
        padding: 14px;
        box-sizing: border-box;
        background: #fffdf8;
        border: 1px solid #c5a15b;
        outline: none;
        color: #174533;
        font-family: Georgia, serif;
        font-size: 15px;
        transition: .3s;
    }

    .christmas-card input:focus {
        border: 2px solid #174533;
        box-shadow: 0 0 10px rgba(197,161,91,.3);
    }

    .christmas-card button {
        margin-top: 30px;
        padding: 15px 40px;
        background: linear-gradient(135deg, #9e2638, #641b2b);
        color: #fff4d8;
        border: 1px solid #d8b96e;
        font-family: Georgia, serif;
        font-size: 15px;
        letter-spacing: 2px;
        cursor: pointer;
        transition: .4s;
    }

    .christmas-card button:hover {
        background: linear-gradient(135deg, #d5ad58, #a77c32);
        transform: translateY(-5px);
    }

    .bottom-decoration {
        background: #12392d;
        color: #e2c47d;
        padding: 18px 5px;
        margin-top: 35px;
        font-size: 11px;
        letter-spacing: 3px;
    }

    @media(max-width: 600px) {
        .inner-card {
            padding: 25px 18px;
        }

        .christmas-card h1 {
            font-size: 26px;
        }
    }
</style>

<div class="christmas-container">

    <div class="christmas-card">

        <div class="top-decoration">
            ✦ ❄ ✧ 🎄 ✧ ❄ ✦
        </div>

        <div class="inner-card">

            <div class="tree">
                🎄
            </div>

            <h1>สร้างการ์ดอวยพร</h1>

            <p class="subtitle">
                CHRISTMAS ROYAL BALL
            </p>

            {{-- ค่าส่งไปที่การ์ด ปลายทาง GET ส่งข้อมูล --}}
            <form action="{{ route('card.index') }}" method="get">

                <label for="">ส่งถึง</label>
                <input type="text" name="to"
                       placeholder="ชื่อผู้รับ..." required>

                <br>

                <label for="">จาก</label>
                <input type="text" name="from"
                       placeholder="ชื่อผู้ส่ง..." required>

                <br>

                <label for="">คำอวยพร</label>
                <input type="text" name="wish"
                       placeholder="เขียนคำอวยพรของคุณ..." required>

                <br>

                <button type="submit">
                    ✦ CREATE YOUR WISH ✦
                </button>

            </form>

            <div class="bottom-decoration">
                MERRY CHRISTMAS • WINTER MAGIC • 2026
            </div>

        </div>

    </div>

</div>

@endsection
