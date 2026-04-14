<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal - Simulado SENAI</title>
    <!-- Importando o CSS do Bootstrap via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Painel de Controle</h3>
                    </div>
                    <div class="card-body p-5 text-center">
                        <!-- Item 5.1.1: Exibir nome do usuário logado -->
                        <h1 class="display-5 mb-4">Bem-vindo, <span class="fw-bold">{{ session('usuario') }}</span></h1>
                        
                        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center mb-5">
                            <!-- Item 5.1.3 e 5.1.4: Links de acesso -->
                            <a href="/produtos" class="btn btn-primary btn-lg px-4 gap-3">📦 Cadastro de Produto</a>
                            <a href="/estoque" class="btn btn-outline-secondary btn-lg px-4">📊 Gestão de Estoque</a>
                        </div>

                        <hr class="my-4">

                        <!-- Item 5.1.2: Botão de Logout -->
                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">Sair do Sistema</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script do Bootstrap (necessário para alguns componentes) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
