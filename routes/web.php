<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    $user = DB::table('usuarios')
            ->where('login', $request->login)
            ->where('senha', $request->senha)
            ->first();

    if ($user) {
        session(['usuario' => $user->nome]);
        return redirect('/principal');
    }

    return redirect('/login')->with('erro', 'Usuário ou senha inválidos!');
});

Route::post('/logout', function () {
    session()->forget('usuario');
    return redirect('/login');
});


Route::get('/principal', function () {
    return view('principal');
});


Route::get('/estoque', function () {
   
    $produtos = DB::table('produtos')->orderBy('nome', 'asc')->get();
    return view('estoque', ['produtos' => $produtos]);
});


Route::get('/produtos/excluir/{id}', function ($id) {
    DB::table('produtos')->where('id', $id)->delete();
    return redirect('/produtos');
});

// Rota para abrir a tela de listagem de produtos (Item 6.1.1)
Route::get('/produtos', function () {
    // Busca todos os produtos para mostrar na tabela
    $produtos = DB::table('produtos')->get();
    return view('produtos', ['produtos' => $produtos]);
});

// Rota para processar o cadastro de um novo produto (Item 6.1.3)
Route::post('/produtos/salvar', function (Request $request) {
    DB::table('produtos')->insert([
        'nome' => $request->nome,
        'quantidade_atual' => $request->quantidade,
        'estoque_minimo' => 5
    ]);
    return redirect('/produtos');
});
