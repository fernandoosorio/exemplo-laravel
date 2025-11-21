<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Pessoas</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <h1>Lista de Pessoas</h1>               
    </header>
    <main>

        <a href="{{ route('pessoas.create') }}">Adicionar Pessoa</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>             
                    <th>Nome</th>
                    <th>Data de Nascimento</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pessoas as $pessoa)
                    <tr>
                        <td>{{ $pessoa->id }}</td>
                        <td>{{ $pessoa->nome }}</td>
                        <td>{{ $pessoa->data_nascimento }}</td>
                        <td>
                            <form action="{{ route('pessoas.destroy', $pessoa->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja deletar esta pessoa?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Deletar</button>
                            </form>

                            {{-- Visualiar e Editar --}}
                            <a href="{{ route('pessoas.show', $pessoa->id) }}">Visualizar</a>
                            <a href="{{ route('pessoas.edit', $pessoa->id) }}">Editar
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </main>
</body>
</html>