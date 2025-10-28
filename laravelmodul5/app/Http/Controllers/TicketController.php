<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('destination')->get();
        return view('tickets.index', compact('tickets'));
    }
}