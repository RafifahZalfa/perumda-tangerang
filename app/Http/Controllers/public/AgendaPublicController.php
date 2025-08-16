<?php

// app/Http/Controllers/Public/AgendaPublicController.php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Agenda;

class AgendaPublicController extends Controller
{
    public function index()
    {
        $agendas = Agenda::latest()->get();
        return view('public.agenda.index', compact('agendas'));
    }

    public function show($id)
    {
        $agenda = Agenda::findOrFail($id);
        return view('public.agenda.detail', compact('agenda'));
    }
}

