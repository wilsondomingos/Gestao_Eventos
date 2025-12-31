<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Eventos - Yozola Eventos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #4f46e5; /* Roxo profissional */
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
        }

        header p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #f3f4f6; /* Cinza claro */
            color: #111827;
        }

        tr:nth-child(even) {
            background-color: #f9fafb; /* Listras leves */
        }

        footer {
            margin-top: 20px;
            font-size: 10px;
            text-align: center;
            color: #555;
        }

        .currency {
            text-align: right;
        }
    </style>
</head>
<body>

    <header>
        <h1>Yozola Eventos</h1>
        <p>Relatório de Eventos</p>
    </header>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Data do Aluguer</th>
                <th>Cliente</th>
                <th>Pacote</th>
                <th>Primeira Parcela</th>
                <th>Segunda Parcela</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eventosFiltrados as $evento)
            <tr>
                <td>{{ $evento->id }}</td>
                <td>{{ $evento->descricao }}</td>
                <td>{{ date('d/m/Y', strtotime($evento->data_aluguer)) }}</td>
                <td>{{ $evento->nome_cliente }}</td>
                <td>{{ $evento->nome_pacote }}</td>
                <td class="currency">{{ number_format($evento->primeira_parcela, 2, ',', '.') }} KZ</td>
                <td class="currency">{{ number_format($evento->segunda_parcela ?? 0, 2, ',', '.') }} KZ</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        Emitido em: {{ date('d/m/Y H:i') }}
    </footer>

</body>
</html>
