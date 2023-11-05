<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <title>CONTRATO DE PRESTAÇÃO DE SERVIÇO DE RECREAÇÃO INFANTIL</title>
</head>
<body>

    @foreach($eventos as $eventos)
    <h4 style="text-align: center; font-size: 17px; font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif; font-weight: bold; margin-bottom: 20px;">CONTRATO DE PRESTAÇÃO DE SERVIÇO DE RECREAÇÃO INFANTIL</h4>
    
    <div class="mt-5">
        <strong style="text-align: left; 
        
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        
         font-weight: bold; margin-top: 30vh;">IDENTIFICAÇÃO DAS PARTES CONTRATANTES</strong>
<p></p>
     <p style="text-align: justify;"><strong>CONTRATANTE:</strong> {{$eventos->nome_cliente}}, {{$eventos->nacionalidade_cliente}}, {{$eventos->estado_civil_cliente}},
     {{$eventos->Profissao_cliente}}, bilhete de Identidade nº {{$eventos->bi_cliente}}, residente e domiciliado na Rua {{$eventos->rua_cliente}},
      nº {{$eventos->casa_cliente}}, bairro {{$eventos->bairro_cliente}},  Cidade {{$eventos->cidade_cliente}}, na província de {{$eventos->provincia}};</p>
    </div>


    <div class="mt-5">
      

     <p style="text-align: justify;"><strong>CONTRATADA:</strong>  Empresa Thay Eventos,
         LDA, com sede em Luanda, na Rua do Pingo de Ouro,
         nº 118, condomínio Vila Israel bairro Benfica. Contato: 925036216 </p>
    </div>


    <div class="mt-5">
      

        <p style="text-align: justify; font-style: italic; font-weight: bolder;">As partes acima identificadas têm, 
            entre si, justo e acertado o presente Contrato de Prestação de Serviço
             de Recreação Infantil, que se regerá pelas cláusulas seguintes e pelas condições 
             de pagamento descritas no presente. </p>
       </div>



       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 1ª.</p>
        <p style="text-align: center;  font-weight: bolder;">(DO OBJETO DO CONTRATO)</p>

        <p >O presente instrumento tem como objeto
             a prestação de serviços de recreação infantil,
             incluindo brincadeiras, teatro de fantoches, pintura facial e entre outras atividades </p>
       </div>


       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 2ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (DATA DA FESTA)</p>

        <p >        A festa será realizada no dia <?php echo date("d-m-Y",strtotime($eventos->data_aluguer)); ?>  às {{$eventos->hora_aluguer}} horas, no endereço {{$eventos->casa_evento}}, {{$eventos->bairro_evento}}, {{$eventos->cidade_evento}}. </p>
       </div>

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 3ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (HORÁRIO)</p>

        <p >     1.   A recreação terá início às {{$eventos->hora_aluguer}}  horas, encerrando-se às {{$eventos->hora_entrega}}  horas. </p>
        <p >     2.   O tempo previsto para início e término do serviço deverá ser respeitado e em caso de atraso no início por parte
             do <strong>CONTRATANTE</strong> , a <strong>CONTRATADA </strong> se reserva o 
             direito de encerrar as atividades no horário previsto. </p>
       </div>


       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 4ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (HORA EXTRA)</p>

        <p >     1.   Se o <strong>CONTRATANTE</strong>  desejar ampliar o horário da recreação, deverá ser em comum acordo com a <strong>CONTRATADA </strong>, e caso haja acordo, será cobrada taxa extra.   </p>
        <p >     2.   A quantidade de crianças será de aproximadamente {{$eventos->quantidade_de_crianca}} , devendo este número ser comunicado à <strong>CONTRATADA </strong> com 1 dias de antecedência. </p>
       </div>
  


       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 5ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (NOME DO ANIVERSÁRIANTE)</p>

        
        <p >     O aniversariante chama-se {{$eventos->nome_contemplado}}, o tema da festa é {{$eventos->tema_evento}}, os pais do aniversariante possuem restrição a músicas do gênero (xxx). </p>
       </div>


       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 6ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (DAS OBRIGAÇÕES DO CONTRATANTE)</p>

        
        <p >   O  <strong>CONTRATANTE</strong> compromete-se a manter à disposição da <strong>CONTRATADA </strong> todos os meios
             necessários para execução dos serviços, ou 
            seja, energia elétrica, iluminação e local adequado para a realização das atividades.</p>
       </div>

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 7ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (LOCAL DA FESTA)</p>

        
        <p >   Se o evento for realizado em condomínio ou prédio, o <strong>CONTRATANTE</strong> deverá 
            avisar com antecedência aos seguranças e à portaria a chegada dos funcionários da <strong>CONTRATADA </strong>, 
            facilitando a entrada com veículo nas dependências, para carga e descarga de material.</p>
       </div>

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 8ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (PAGAMENTO)</p>

        
        <p > O <strong>CONTRATANTE</strong> deverá efetuar o pagamento na forma e condições estabelecidas na cláusula 13ª.</p>
       </div>

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 9ª.</p>
        <p style="text-align: center;  font-weight: bolder;"> (AVISO)</p>

        
        <p > O <strong>CONTRATANTE</strong> deverá avisar com antecedência de no mínimo 1 
            dias em caso de alteração da data e horário da festa para que seja 
            acordado nova data e horário, disponível com a 
            agenda da <strong>CONTRATADA </strong>, desde que haja disponibilidade na mesma.</p>
       </div>

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 10ª.</p>
        <p style="text-align: center;  font-weight: bolder;">  (DAS OBRIGAÇÕES DA CONTRATADA)</p>

        
        <p > É dever da <strong>CONTRATADA </strong> oferecer ao contratante a
             cópia do presente instrumento, contendo todas as especificidades da
              prestação de serviço contratado.</p>
       </div>


       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 11ª.</p>
       

        
        <p > A <strong>CONTRATADA </strong> deverá executar todas as atividades propostas,
             devendo, caso contrário, ressarcir ao <strong>CONTRATANTE</strong> o valor equivalente
              ao tempo previsto em cada atividade não executada, 
            salvo em caso de pedido expresso do <strong>CONTRATANTE</strong> pela supressão de qualquer atividade.</p>
       </div>


       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 12ª.</p>
       

        
        <p > Se houver atraso por parte da <strong>CONTRATADA </strong>, esta deverá compensar ao final da recreação.</p>
       </div>

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 13ª.</p>
        <p style="text-align: center;  font-weight: bolder;">   (DO PREÇO E DAS CONDIÇÕES DE PAGAMENTO)</p>

        
        <p > 1. O presente serviço será remunerado pela quantia de AOA
        {{number_format($eventos->preco_pacote,2,",",".")}} KZ (Valor expresso), devendo ser pago no ato da assinatura do 
             contrato um valor de AOA  {{number_format($eventos->preco_pacote,2,",",".")}} KZ (Valor expresso) estipulado entre as partes.</p>
        <p>2. O restante do pagamento deverá ser feito no dia da festa 
            e antes do início desta, para que se evite contratempos de fim de festa.</p>
       </div>

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 14ª.</p>
        <p style="text-align: center;  font-weight: bolder;">(DA RESCISÃO)</p>

        
        <p > 1. Se a desistência for por parte do <strong>CONTRATANTE</strong> haverá a perda do sinal dado.</p>

        <p>2. Se a desistência for por parte da <strong>CONTRATADA </strong>, esta deverá 
            ressarcir em dobro o valor do sinal dado pelo <strong>CONTRATANTE</strong>, salvo 
            se ocorrer o previsto na Cláusula 10ª,
             não cabendo, nesse caso, nem a devolução do sinal.</p>
       </div>


       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 15ª.</p>
        <p style="text-align: center;  font-weight: bolder;">(DAS CONDIÇÕES GERAIS)</p>

        
        <p >1. Fica compactuado entre as partes a total inexistência de vínculo trabalhista entre 
            as partes contratantes, excluindo as obrigações previdenciárias e os encargos sociais,
             não havendo entre  <strong>CONTRATADA </strong> e <strong>CONTRATANTE</strong> qualquer tipo de relação de subordinação.</p>

        <p>2.Salvo com a expressa autorização do <strong>CONTRATANTE</strong> , pode a <strong>CONTRATADA </strong> transferir ou
             subcontratar os serviços previstos neste instrumento,
             a título de fazer-se substituir no local do evento sem que ocorra 
             a rescisão do contrato</p>
       </div>
  

       <div class="mt-5">
        <p style="text-align: center;  font-weight: bolder;">Cláusula 16ª.</p>
        <p style="text-align: center;  font-weight: bolder;">(DO FORO)</p>

        
        <p >Para dirimir quaisquer controvérsias oriundas do presente contrato, as partes elegem Tribunal Provincial de Luanda, município de  (xxx);</p>

        <p>Por estarem assim justos e contratados, firmam o presente instrumento, em duas vias de igual teor, juntamente com 2 (duas) testemunhas.</p>
       </div>



       <div class="mt-5">
       <p style="margin-top: 200px;">
        [Local, data e ana]</p>
        <p></p>
        <p></p>
        <p>Contratante</p>

        <p>___________________________________________________________________</p>

       <p></p>
        <p>Representante legal da Contratada</p>

        <p>___________________________________________________________________</p>


        <p></p>
        <p>Testemunha </p>

        <p>___________________________________________________________________</p>



        <p></p>
        <p>Testemunha</p>

        <p>___________________________________________________________________</p>
       </div>
       @endforeach
  
</body>
</html>