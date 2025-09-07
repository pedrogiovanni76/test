<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jogo;
use App\Models\Cenario;

class JogoController extends Controller
{
    public function index()
    {

        $jogos = Jogo::query()
        ->with(['cenario'])
        ->withCount(['empresas','usuarios'])
        ->orderByDesc('created_at')
        ->paginate(20);

        return view('admin.jogos.index', compact('jogos'));
    }


    public function create()
    {
        $cenarios = Cenario::orderBy('nome')->get(); // para select
        return view('admin.jogos.create', compact('cenarios'));
    }

    public function edit($id)
    {
        //
    }

    public function show(Jogo $jogo)
    {
        $jogo->load('cenario');

        // Empresas do jogo + usuários daquela empresa NESTE jogo (via wherePivot)
        $empresas = $jogo->empresas()
            ->with(['users' => fn ($q) => $q->wherePivot('jogo_id', $jogo->id)])
            ->orderBy('nome')
            ->get();

        $totalUsuarios = $empresas->sum(fn ($e) => $e->users->count());

        return view('admin.jogos.show', compact('jogo', 'empresas', 'totalUsuarios'));
    }
}
