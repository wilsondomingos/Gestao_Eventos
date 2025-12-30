<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Comprovativo de Aluguer</title>

    <style>
        @page {
            size: A4;
            margin: 20mm;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .container {
            width: 100%;
        }

        .header {
            border-bottom: 2px solid #000;
            margin-bottom: 12px;
            padding-bottom: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .empresa {
            font-size: 18px;
            font-weight: bold;
        }

        .documento {
            text-align: right;
        }

        .documento h5 {
            font-size: 14px;
            margin: 0;
            font-weight: bold;
        }

        .box {
            background: #f5f5f5;
            padding: 8px 10px;
            border-radius: 4px;
            margin-bottom: 8px;
        }

        .box-title {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            margin-bottom: 4px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        table th {
            background: #343a40;
            color: #fff;
            font-size: 11px;
            padding: 4px;
            text-align: left;
        }

        table td {
            font-size: 11px;
            padding: 4px;
            border-bottom: 1px solid #ccc;
        }

        .total {
            font-size: 13px;
            font-weight: bold;
            text-align: right;
            margin-top: 5px;
        }

        .assinaturas {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .assinatura {
            width: 40%;
            text-align: center;
            font-size: 11px;
        }

        .assinatura hr {
            margin-top: 35px;
            border: 1px solid #000;
        }

        .rodape {
            text-align: center;
            font-size: 10px;
            color: #666;
            margin-top: 15px;
        }

        /* Evita quebra de página */
        .box,
        table,
        .assinaturas {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <div class="container">

        <!-- CABEÇALHO -->
        <div class="header">
            <div class="empresa">YOZOLA EVENTOS</div>
            <div class="documento">
                <h5>COMPROVATIVO DE ALUGUER</h5>
                <div>Nº {{ $ev->id_evento }}</div>
                <div>Data: {{ date('d/m/Y', strtotime($ev->data_aluguer)) }}</div>
            </div>
        </div>

        <!-- CLIENTE -->
        <div class="box">
            <div class="box-title">Dados do Cliente</div>
            <div><strong>Nome:</strong> {{ $ev->nome_cliente }}</div>
            <div><strong>BI:</strong> {{ $ev->bi_cliente }}</div>
            <div><strong>Contacto:</strong> {{ $ev->telefone_cliente }} | {{ $ev->email_cliente }}</div>
            <div><strong>Endereço:</strong> {{ $ev->casa_cliente }}, {{ $ev->bairro_cliente }}, {{ $ev->cidade_cliente
                }}</div>
        </div>

        <!-- EVENTO -->
        <div class="box">
            <div class="box-title">Evento</div>
            <div><strong>Tipo:</strong> {{ $ev->tipo_evento }}</div>
            <div><strong>Tema:</strong> {{ $ev->tema_evento }}</div>
            <div><strong>Contemplado:</strong> {{ $ev->nome_contemplado }}</div>
            <div><strong>Crianças:</strong> {{ $ev->quantidade_de_crianca }}</div>
            <div><strong>Data:</strong> {{ date('d/m/Y', strtotime($ev->data_aluguer)) }} |
                <strong>Entrega:</strong> {{ date('d/m/Y', strtotime($ev->data_entrega)) }}
            </div>
            <div><strong>Local:</strong> {{ $ev->casa_endereco }}, {{ $ev->bairro_endereco }}, {{ $ev->cidade_endereco
                }}</div>
        </div>


        @if(isset($ev->id_item))
        @if($ev->id_item )
        <div class="box">
            <div class="box-title">Itens</div>
            <table>
            
                <tr>

                    <td>{{$ev->nome_item}} (Qtd: {{$ev->quantidade_item}}) - {{$ev->preco_item ?? '0.00'}} KZ</td>

                </tr>
            </table>
        </div>
        @endif
        @endif
        <!-- PACOTE -->
        @if($ev->id_pacote)
        <div class="box">
            <div class="box-title">Pacote</div>
            <table>
                <tr>
                    <th>Descrição</th>
                    <th>Valor</th>
                </tr>
                <tr>
                    <td>{{ $ev->nome_pacote }}</td>
                    <td>{{ number_format($ev->preco_pacote,2,",",".") }} KZ</td>
                </tr>
            </table>
        </div>
        @endif

        <!-- ITENS -->
        @if(isset($ev->items) && count($ev->items) > 0)
        <div class="box">
            <div class="box-title">Itens Alugados</div>
            <table>
                <tr>
                    <th>Item</th>
                    <th>Qtd.</th>
                </tr>
                @foreach($ev->items as $item)
                <tr>
                    <td>{{ $item->nome_item }}</td>
                    <td>{{ $item->quantidade }}</td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif

        <!-- VALORES -->
        <div class="box">
            <div class="box-title">Resumo Financeiro</div>
            <div>Primeira Parcela: {{ number_format($ev->primeira_parcela,2,",",".") }} KZ</div>
            <div>Segunda Parcela: {{ number_format($ev->segunda_parcela,2,",",".") }} KZ</div>
            <div class="total">
                Total: {{ number_format($ev->primeira_parcela + $ev->segunda_parcela,2,",",".") }} KZ
            </div>
        </div>

        <!-- ASSINATURAS -->
        <div class="assinaturas">
            <div class="assinatura">
                <hr>
                Responsável
            </div>
            <div class="assinatura">
                <hr>
                Cliente
            </div>
        </div>

        <!-- RODAPÉ -->
        <div class="rodape">
            Documento válido como comprovativo de aluguer • YOZOLA EVENTOS © {{ date('Y') }}
        </div>

    </div>

</body>

</html>