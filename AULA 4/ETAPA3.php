<!DOCTYPE html>
<?php
$cpf =$_POST["cpf"];
$nome=$_POST["nome"]; 
$telefone = $_POST["tell"];
$email = $_POST["email"];
$estado = $_POST["estado"];
$cidade = $_POST["cidade"];
$bairro = $_POST["bairro"];
$end = $_POST["end"];

$prod1 = isset($_POST["prod1"]);
$qtd1 = $_POST["qtd1"];


$brin1 = isset($_POST["brin1"])? "s" : "nao";
$brin2 = isset($_POST["brin2"])? "s" : "nao";
$brin3 = isset($_POST["brin3"])? "s" : "nao";
$brin4 = isset($_POST["brin4"])? "s" : "nao";




if($prod1 == 1){
    $camiseta = "CAMISETA - MELHOR EX DO MUNDO";
    $preco1 = 150;
}
elseif($prod1 == 2){
    $camiseta = "CAMISETA - EU AMO PAGODE";
    $preco1 = 100;
}
elseif($prod1 == 3){
    $camiseta = "EU AMO PAGAR IMPOSTO";
    $preco1 = 299;
}

$prod2 = $_POST["prod2"];
$qta2 = $_POST["qtd2"];

if($prod2 == 1){
    $moletom = " ";
    $preco2 = 0;
}
elseif($prod2 == 2){
    $moletom = "O Pior Ainda Está Por Vir";
    $preco2 = 200;
}
elseif($prod2 == 3){
    $moletom = "Tudo Deles Nada Nosso";
    $preco2 = 240;
}
elseif($prod2 == 4){
    $moletom = "Se Corno Voasse";
    $preco2 = 275;
}

$prod3 = $_POST["prod3"];
$qta3 = $_POST["qtd3"];

if($prod3 == 1){
    $calca = " ";
    $preco3 = 0;
}
elseif($prod3 == 2){
    $calca = "CALÇA CARGO PRETA";
    $preco3 = 129;
}
elseif($prod3 == 3){
    $calca = "CALCA BAGGY CINZA";
    $preco3 = 144.90;
}
elseif($prod3 == 4){
    $calca = "CALCA JOGGER BEGE";
    $prod3 = 119.90;
}

?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESCOLHA SUA FORMA PARA RECEBER</title>
</head>
<body>
    <form action="confirmacao.php" method = "post">
        <input type = "hidden" name = "cpf" value ="<?php echo $cpf;?>">
        <input type = "hidden" name = "nome" value ="<?php echo $nome;?>">
        <input type = "hidden" name = "tell" value ="<?php echo $telefone;?>">
        <input type = "hidden" name = "email" value ="<?php echo $email;?>">
        <input type = "hidden" name = "estado" value ="<?php echo $estado;?>">
        <input type = "hidden" name = "cidade" value ="<?php echo $cidade;?>">
        <input type = "hidden" name = "bairro" value ="<?php echo $bairro;?>">
        <input type = "hidden" name = "end" value ="<?php echo $end;?>">
        <input type = "hidden" name = "camiseta" value = "<?php echo $camiseta;?>">
        <input type = "hidden" name = "qtd1" value = "<?php echo $qtd1;?>">
        <input type = "hidden" name = "preco1" value = "<?php echo $preco1;?>">
        <input type = "hidden" name = "brin1" value = "<?php echo $brin1;?>">
        <input type = "hidden" name = "brin2" value = "<?php echo $brin2;?>">
        <input type = "hidden" name = "brin3" value = "<?php echo $brin3;?>">
        <input type = "hidden" name = "brin4" value = "<?php echo $brin4;?>">
        <input type = "hidden" name = "moletom" value = "<?php echo $moletom;?>">
        <input type = "hidden" name = "preco2" value = "<?php echo $preco2;?>">
        <input type = "hidden" name = "qtd2" value = "<?php echo $qta2;?>">
        <input type = "hidden" name = "calca" value = "<?php echo $calca;?>">
        <input type = "hidden" name = "preco3" value = "<?php echo $preco3;?>">
        <input type = "hidden" name = "qtd3" value = "<?php echo $qta3;?>">

        <h1>PAGAMENTO</h1>
        <fieldset>
            <legend>ESCOLHA A FORMA DE PAGAMENTO</legend>
            <label for="pg">
                <select name="pg">
                    <option value="1">PIX ---- 15% DE DESCONTO</option>
                    <option value="2">CREDITO 6X ---- 5% DE TAXA</option>
                    <option value="3">CREDITO 12X ---- 7% DE TAXA</option>
                    <option value="4">DEBITO ---- 10% DE DESCONTO</option>
                    <option value="5">BOLETO</option>
                </select>
            </label>
        </fieldset>
        <br><br>
        <fieldset>
            <legend>ESCOLHA A FORMA DE RECEBIMENTO</legend>
            <label for="frete">
                <select name="frete">
                    <option value="1">RETIRA NO LOCAL</option>
                    <option value="2">ENTREGAR NO ENDEREÇO ---- R$15,00</option>
                    <option value="3">AGENDAR ENTREGA ----- R$22,00</option>

                </select>
            </label>
        </fieldset>
        <button type="submit">Próxima</button>
    </form>
</body>
</html>