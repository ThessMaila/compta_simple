<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use PDF;

class BalanceController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        return view('balance.index', compact('clients'));
    }

    public function download()
    {
        $clients = Client::all();
        $pdf = PDF::loadView('balance.pdf', compact('clients'));
        return $pdf->download('balance.pdf');
    }
}
