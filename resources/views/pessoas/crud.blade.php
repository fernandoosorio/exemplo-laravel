<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($pessoa) ? "Editando a Pesoa" : "Cadastrar nova pessoa" }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <h1>{{ isset($pessoa) ? "Editando a Pesoa" : "Cadastrar nova pessoa" }}</h1>               
    </header>
    <main>
        <form action="{{ isset($pessoa) ? route('pessoas.update', $pessoa->id) : route('pessoas.store') }}" method="POST">
            @csrf
            @if(isset($pessoa))
                @method('PUT')
            @endif
            <div>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="{{ $pessoa ? $pessoa->nome : old('nome') }}" required>
            </div>
            <div>
                <label for="data_nascimento">Data de Nascimento:</label>
                <input type="date" id="data_nascimento" name="data_nascimento" value="{{ $pessoa ? $pessoa->data_nascimento : old('data_nascimento') }}" required>
            </div>
            <button type="submit">{{ isset($pessoa) ? "Editar" : "Salvar" }}</button>
        </form>
    </main>
</body>
</html>