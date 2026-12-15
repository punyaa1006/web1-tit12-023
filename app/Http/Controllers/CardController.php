<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{

    function index(Request $resquest){
//เข้าเงื่อนไข ส่งข้อมูลการ์ดไปcard.show
    if($resquest->filled('to')){
        return redirect()->route('card.show',array_filter([
            'to' => $resquest->to,
            'from' => $resquest->from,
            'wish' => $resquest->wish
        ]));
    }
    //แสดงหน้าสร้างการ์ดเลยถ้าไม่มีการส่งถึง
        return view('card.index');
    }

    function show(Request $resquest,string $to,string $from,string $wish){
        return view('card.show',compact('to','from','wish'));
    }
}
