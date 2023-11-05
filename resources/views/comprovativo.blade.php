<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <title>Comprovativo de Evento</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
        }
        .filho1{
            position: relative;
            width: 372px;
            height: 100px;
            right: 19px;
            font-size: 25px;
            border: 1px solid #000;

        }
        .filho2{
            position: relative;
            width: 330px;
            height: 100px;
            left: 370px;
            top: -118px;
           
            border: 1px solid #000;

        }
        .neto1{
            position: relative;
            right: 9px;
            height: 50px;
            border-bottom: 1px solid #000;
            width: 348px;
           
        }

        .neto2{
            height: 50px;
           
           
        }


        .sobrinho1{
            position: relative;
            width: 372px;
            height: 100px;
            right: 19px;
            top: 130px;
           
            border: 1px solid #000;

        }
        .sobrinho2{
            position: relative;
            width: 330px;
            height: 100px;
            left: 370px;
            top: 12px;
          
            border: 1px solid #000;

        }
        .tio{
            margin-top: 20vh;
        }
     
        .table1 {
        position: relative;
        right:18px;
        border: 1px solid #000;
        margin-top: 261px;
        width: 100px;
        font-size: 14px;
        text-align: center;
        }

       
        th{
            border: 1px solid #000;
            
        }

        td{
            border: 1px solid #000;
            width: 144px;
            font-weight: normal;
        }

        .tio1{
            margin-top: 142px;
        }


        .tio1 table {
        position: relative;
        right:18px;
        border: 1px solid #000;
        margin-top: 201px;
        width: 100px;
        font-size: 14px;
        text-align: center;
        }

       
        .tio1 th{
            border: 1px solid #000;
            
        }

        .tio1 td{
            border: 1px solid #000;
            width: 144px;
            font-weight: normal;
        }


        .tio2{
            margin-top: 201px;
            position: relative;
            right:-32px;

        }


        .tio2 table {
        position: relative;
        right:18px;
        border: 1px solid #000;
        margin-top: 201px;
        width: 100px;
        font-size: 14px;
        text-align: center;
        }

       
        .tio2 th{
            border: 1px solid #000;
            
        }

        .tio2 td{
            border: 1px solid #000;
            width: 144px;
            font-weight: normal;
        }

        .Resposavel{
            text-align: center;
        position: relative;
        top: 100px;
        left: -400px;
        }
        .cliente{
            text-align: center;
            top: 42px;
        position: relative;
        right:80px;
        }
        .cliente hr{
            border: 1px solid #b9b8b8cc;
        }
        .Resposavel hr{
            border: 1px solid #b9b8b8cc;
        }
    </style>
</head>
<body>
 
  @foreach($eventos as $ev)
      <div class="pai" style="position: absolute;">
            <div class="p-2 filho1 "><strong class="mr-4">THAY EVENTOS</strong> <br>
                
            </div>
            <div class="p-2 filho2" >

                <div class="neto1 " style="font-size: 20px; text-align: right;">
                    <strong class="mr-4">Comprovativo</strong>
                </div>
                <div class="neto2"  style="font-size: 14px; text-align: right;">
                    <strong class="mr-3">Nº DO COMPROVATIVO {{$ev->id_evento}}</strong><br>
                    <strong class="mr-3 mb-4">DATA: <?php echo date("d-m-Y",strtotime($ev->data_aluguer)); ?></strong>
                </div>
            </div>
           
        </div>  



        <div class="pai" style="position: absolute;">
            <div class="p-2 sobrinho1 ">
                <b class="" style="font-size: 15px; font-weight: normal;">Endereço: Luanda,Rua do Pingo de Ouro, condomínio Vila Israel bairro Benfica</b><br>
                <b class=""style="font-size: 15px; font-weight: normal;">Telefone: 925036216</b><br>
                <b class=""style="font-size: 15px; font-weight: normal;">Email: Thayeventos@gmail.com</b>
            </div>
            <div class="p-2 sobrinho2" >
                <b class="" style="font-size: 15px; font-weight: normal;">Pacote: {{$ev->nome_pacote}}</b><br>
                <b class=""style="font-size: 15px; font-weight: normal;">Preço: {{number_format($ev->preco_pacote,2,",",".")}} KZ</b><br>
                
            </div>

        </div>  
        <div class="tio" style="position: absolute;">
            <table class="table1">
                <thead>
                  <tr>
                    <th scope="col">Cliente</th>
                    <th scope="col">Bilhete de Identidade</th>
                    
                    <th scope="col">Casa</th>
                    <th scope="col">Bairro</th>
                    <th scope="col">Cidade</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td >{{$ev->nome_cliente}}</td>
                    <td>{{$ev->bi_cliente}}</td>
                    <td>{{$ev->casa_cliente}}</td>
                  
                    <td>{{$ev->bairro_cliente}}</td>
                    <td>{{$ev->cidade_cliente}}</td>
                  </tr>
                 
               
                </tbody>
              </table>

        </div>  

        <div class="tio1" style="position: absolute;">
            <table class="table2">
                <thead>
                  <tr>
                    <th scope="col">Evento</th>
                    <th scope="col">Valor</th>
                    
                    <th scope="col">Data da Marcação</th>
                    <th scope="col">Data de Entrega</th>
                    <th scope="col">Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td >{{$ev->tipo_evento}}</td>
                    <td>{{number_format($ev->primeira_parcela + $ev->segunda_parcela,2,",",".")}} KZ</td>
                    <td><?php echo date("d-m-Y",strtotime($ev->data_aluguer)); ?></td>
                  
                    <td><?php echo date("d-m-Y",strtotime($ev->data_entrega)); ?></td>
                    @if($ev->estado==1)
                    <td>Primeira Parcela</td>
                    @elseif($ev->estado==2)
                    <td>Segunda Parcela</td>
                    @endif
                  </tr>
                 
               
                </tbody>
              </table>

        </div>  




        <div class="tio2" style="position: absolute;">
            <table class="table2">
                <thead>
                  <tr>
                    
                    <th scope="col">Brinquedo</th>
                    <th scope="col">Quantidade</th>
                  
                  </tr>
                </thead>
                
                @foreach($pacote_item as $pacote_item)
                @foreach($item as $it)
                @if($pacote_item->pacote_id == $ev->id_pacote && $pacote_item->item_id == $it->id)
                <tbody>
                  <tr>
                    <td >{{$it->nome_item}}</td>
                    <td>{{$it->quantidade}}</td>

                </tr>
               
              
             
              
               
                </tbody>
                @endif
                @endforeach
                @endforeach
              </table>

              <div class="Resposavel">

                <p>Responsável</p>
                <hr>
              </div>

              <div class="cliente">
                <p>Cliente</p>
                <hr>
              </div>

        </div>  

        @endforeach
</body>
</html>