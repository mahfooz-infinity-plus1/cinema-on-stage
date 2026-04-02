<?php

namespace App\Http\Controllers;
use App\Models\QrUser;

use Illuminate\Http\Request;

class QrUserController extends Controller
{
    //
    public function view(){
        $qrusers = QrUser::orderBy('id', 'DESC')->get();
        return view('qr-users', compact('qrusers'));
    }

    
}
