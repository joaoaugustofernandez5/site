<form action="/produtos/salvar" method="POST">

    // Rota para abrir a tela de listagem (Item 6.1.1)
Route::get('/produtos', function () {
    $produtos = DB::table('produtos')->get();
    return view('produtos', ['produtos' => $produtos]);
});

// Rota para salvar o produto (Item 6.1.3)
Route::post('/produtos/salvar', function (Illuminate\Http\Request $request) {
    DB::table('produtos')->insert([
        'nome' => $request->nome,
        'quantidade_atual' => $request->quantidade,
        'estoque_minimo' => 5
    ]);
    return redirect('/produtos');
});


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Estoque - Simulado SENAI</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .alerta { color: red; font-weight: bold; }
        .ok { color: green; }
        .form-movimentacao { background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #ddd; }
    </style>
</head>
<body>

    // Rota para processar a entrada e saída de estoque (Item 7.1.2)
Route::post('/estoque/movimentar', function (Illuminate\Http\Request $request) {
    $produto = DB::table('produtos')->where('id', $request->id_produto)->first();
    
    // Calcula a nova quantidade
    $novaQtd = ($request->tipo == 'entrada') 
        ? $produto->quantidade_atual + $request->quantidade 
        : $produto->quantidade_atual - $request->quantidade;

    // Atualiza no banco
    DB::table('produtos')->where('id', $request->id_produto)->update([
        'quantidade_atual' => $novaQtd
    ]);

    return redirect('/estoque');
});


    <h1>7 - Interface Gestão de Estoque</h1>
    <a href="/principal">⬅ Voltar para Interface Principal</a>
    <hr>

    <h3>Registrar Movimentação (Entrada/Saída)</h3>
    <div class="form-movimentacao">
       
        <form action="/estoque/movimentar" method="POST">
            @csrf
            <label>Produto:</label>
            <select name="id_produto" required>
                <option value="">Selecione um produto...</option>
                @foreach($produtos as $p)
                    <option value="{{ $p->id }}">{{ $p->nome }}</option>
                @endforeach
            </select>

            <label>Tipo:</label>
            <select name="tipo" required>
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>
            </select>

            <label>Quantidade:</label>
            <input type="number" name="quantidade" min="1" required>

            <label>Data:</label>
            <input type="date" name="data_movimentacao" value="{{ date('Y-m-d') }}" required>

            <button type="submit">Confirmar Movimentação</button>
        </form>
    </div>

    <hr>

    <h3>Listagem de Produtos (Ordem Alfabética)</h3>
    
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Quantidade Atual</th>
                <th>Estoque Mínimo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produtos as $p)
            <tr>
                <td>{{ $p->nome }}</td>
                <td>{{ $p->quantidade_atual }}</td>
                <td>{{ $p->estoque_minimo }}</td>
                <td>
            
                    @if($p->quantidade_atual < $p->estoque_minimo)
                        <span class="alerta">⚠ ESTOQUE BAIXO</span>
                    @else
                        <span class="ok">✅ Normal</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
