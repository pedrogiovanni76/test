<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    JogoController,
    CenarioController,
    InsumoController,
    FornecedorController,
    JogoEmpresasController,
    JogoUsuariosController
};

Route::middleware(['auth', 'role:super_admin'])->name('admin.')->group(function () {
    // ===== Jogos (index no "/")
    Route::get('/jogos', [JogoController::class, 'index'])->name('jogos.index');
    Route::redirect('/', '/jogos');
    Route::get('/jogos/create', [JogoController::class, 'create'])->name('jogos.create');
    Route::post('/jogos', [JogoController::class, 'store'])->name('jogos.store');
    Route::get('/jogos/edit/{jogo}', [JogoController::class, 'edit'])->name('jogos.edit');
    Route::put('/jogos/{jogo}', [JogoController::class, 'update'])->name('jogos.update');
    Route::get('/jogos/show/{jogo}', [JogoController::class, 'show'])->name('jogos.show');
    Route::delete('/jogos/{jogo}', [JogoController::class, 'destroy'])->name('jogos.destroy');

    // Usuários do jogo
    Route::resource('jogos.usuarios', JogoUsuariosController::class)
        ->only(['index','store','edit', 'update','destroy']) // /jogos/{jogo}/usuarios/...
        ->Parameters(['usuarios' => 'jogo_usuarios']);
    // Empresas do jogo
    Route::resource('jogos.empresas', JogoEmpresasController::class)
        ->only(['index','store','edit', 'update','destroy']) // /jogos/{jogo}/empresas/...
        ->Parameters(['empresas' => 'jogo_empresas']);


    // ===== Cenários
    Route::get('/cenarios', [CenarioController::class, 'index'])->name('cenarios.index');
    Route::get('/cenarios/create', [CenarioController::class, 'create'])->name('cenarios.create');
    Route::post('/cenarios', [CenarioController::class, 'store'])->name('cenarios.store');
    Route::get('/cenarios/edit/{cenario}', [CenarioController::class, 'edit'])->name('cenarios.edit');
    Route::put('/cenarios/{cenario}', [CenarioController::class, 'update'])->name('cenarios.update');
    Route::get('/cenarios/show/{cenario}', [CenarioController::class, 'show'])->name('cenarios.show');
    Route::delete('/cenarios/{cenario}', [CenarioController::class, 'destroy'])->name('cenarios.destroy');

    // ===== Fornecedores
    Route::get('/fornecedores', [FornecedorController::class, 'index'])->name('fornecedores.index');
    Route::get('/fornecedores/create', [FornecedorController::class, 'create'])->name('fornecedores.create');
    Route::post('/fornecedores', [FornecedorController::class, 'store'])->name('fornecedores.store');
    Route::get('/fornecedores/edit/{fornecedor}', [FornecedorController::class, 'edit'])->name('fornecedores.edit');
    Route::put('/fornecedores/{fornecedor}', [FornecedorController::class, 'update'])->name('fornecedores.update');
    Route::get('/fornecedores/show/{fornecedor}', [FornecedorController::class, 'show'])->name('fornecedores.show');
    Route::delete('/fornecedores/{fornecedor}', [FornecedorController::class, 'destroy'])->name('fornecedores.destroy');

    // ===== Insumos
    Route::get('/insumos', [InsumoController::class, 'index'])->name('insumos.index');
    Route::get('/insumos/create', [InsumoController::class, 'create'])->name('insumos.create');
    Route::post('/insumos', [InsumoController::class, 'store'])->name('insumos.store');
    Route::get('/insumos/edit/{insumo}', [InsumoController::class, 'edit'])->name('insumos.edit');
    Route::put('/insumos/{insumo}', [InsumoController::class, 'update'])->name('insumos.update');
    Route::get('/insumos/show/{insumo}', [InsumoController::class, 'show'])->name('insumos.show');
    Route::delete('/insumos/{insumo}', [InsumoController::class, 'destroy'])->name('insumos.destroy');
});
