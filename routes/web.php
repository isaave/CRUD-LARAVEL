<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\SubcategoriaController;

// Página inicial
Route::get('/', function () {
    return view('welcome');
});

// Rota para o Painel
Route::get('/painel', function() {
    return view('painel');
})->name('painel');

// Rotas para Food usando Resource Controller
Route::resource('food', FoodController::class);

// Rotas para Admin com prefixo "admin" (Rotas nomeadas customizadas)
Route::prefix('admin')->name('admin.')->group(function() {
    // GET /admin -> admin.index (Usada para Listagem e Filtro)
    Route::get('/', [AdminController::class, 'index'])->name('index'); 
    
    // GET /admin/create -> admin.create
    Route::get('/create', [AdminController::class, 'create'])->name('create');
    
    // POST /admin/store -> admin.store
    Route::post('/store', [AdminController::class, 'store'])->name('store');
    
    // GET /admin/{admin} -> admin.show
    Route::get('/{admin}', [AdminController::class, 'show'])->name('show');
    
    // GET /admin/{admin}/edit -> admin.edit
    Route::get('/{admin}/edit', [AdminController::class, 'edit'])->name('edit');
    
    // PUT/PATCH /admin/{admin} -> admin.update
    Route::put('/{admin}', [AdminController::class, 'update'])->name('update');
    
    // DELETE /admin/{admin} -> admin.destroy
    Route::delete('/{admin}', [AdminController::class, 'destroy'])->name('destroy');
});

// Rotas Resource para os outros módulos
Route::resource('categ', CategController::class)->parameters([
    'categ' => 'categoria',
]);
Route::resource('produto', ProdutoController::class);

// ✅ CORREÇÃO APLICADA: Força o parâmetro do modelo a ser 'subcategoria' em vez de 'subcategorium'
Route::resource('subcategoria', SubcategoriaController::class)->parameters([
    'subcategoria' => 'subcategoria',
]);

Route::resource('fornecedor', FornecedorController::class);