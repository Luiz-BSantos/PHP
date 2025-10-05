<?php
$cpf =$_POST["cpf"];
$nome=$_POST["nome"]; 
$telefone = $_POST["tell"];
$email = $_POST["email"];
$estado = $_POST["estado"];
$cidade = $_POST["cidade"];
$bairro = $_POST["bairro"];
$end = $_POST["end"];



$camiseta = $_POST["camiseta"];
$qtd1 = $_POST["qtd1"];
$preco1 = $_POST["preco1"];

$moletom = $_POST["moletom"];
$qtd2 = $_POST["qtd2"];
$preco2 = $_POST["preco2"];

$calca = $_POST["calca"];
$qtd3 = $_POST["qtd3"];
$preco3 = $_POST["preco3"];


$brin1 = $_POST["brin1"];
$brin2 = $_POST["brin2"];
$brin3 = $_POST["brin3"];
$brin4 = $_POST["brin4"];


$frete = $_POST["frete"];
$pg = $_POST["pg"];



$total = ($preco1 * $qtd1) + ($preco2 + $qtd2) + ($preco3 * $qtd3);

if($pg == 1){
    $total = $total - $total * 0.15;
}
elseif($pg == 2){
    $total = $total + $total * 0.5;
}
elseif($pg == 3){
    $total = $total + $total * 0.7;
}
elseif($pg == 4){
    $total = $total;
}

if($frete == 1){
    $total += 0;
}
elseif($frete == 2){
    $total += 15;
}
elseif($frete == 3){
    $total += 22;
}



    echo "<h2>Confirmando Dados do Pedido</h2>";
    echo "<h2>Dados do Cliente</h2>";
    echo "<p><strong>CPF:</strong> $cpf</p>";
    echo "<p><strong>Nome:</strong> $nome</p>";
    echo "<p><strong>Telefone:</strong> $telefone</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Estado:</strong> $estado</p>";
    echo "<p><strong>Cidade:</strong> $cidade</p>";
    echo "<p><strong>Bairro:</strong> $bairro</p>";
    echo "<p><strong>Endereco:</strong> $end</p>";
    echo "<h2>Dados do Pedido</h2>";
    echo "<p><strong>Produtos Escolhidos:</strong></p>";
    echo "<p><strong>Produto:</strong> $camiseta <strong>Preço:</strong> $preco1 <strong>Quantidade:</strong> $qtd1 </p>";
    if($moletom != " "){  
        echo "<p><strong>Produto:</strong> $moletom <strong>Preço:</strong> $preco2 <strong>Quantidade:</strong> $qtd2</p>";
    }
    if($calca != " "){  
        echo "<p><strong>Produto:</strong> $calca <strong>Preço:</strong> $preco3 <strong>Quantidade:</strong> $qtd3 </p>";
    }

    echo "<h2>BRINDES</h2>";
    if ($brin1 == "s") echo "<li>COLAR - DINHEIRO E CACETE</li>";
    if ($brin2== "s") echo "<li>PULSEIRA - ANTI ABNT</li>";
    if ($brin3 == "s") echo "<li>CHAVEIRO - AZAR NO AMOR</li>";
    if ($brin4 == "s") echo "<li>POSTER - LUTE COMO NUCA, PERCA COMO SEMPRE</li>";

    echo "<h2>FORMA DE PAGAMENTO</h2>";
    if($pg == 1) echo "<p><strong>PIX: 15% OFF</strong></p>";
    if($pg == 2) echo "<p><strong>CREDITO - 6X 5% DE TAXA</strong></p>";
    if($pg == 3) echo "<p><strong>CREDITO - 12X 7% DE TAXA</strong></p>";
    if($pg == 4) echo "<p><strong>BOLETO</strong></p>";

    echo "<h2>FORMA DE RECEBIMENTO</h2>";
    if($frete == 1) echo "<p><strong>RETIRADA NO LOCAL</strong>";
    if($frete == 2) echo "<p><strong>ENTREGAR NO LOCAL</strong>";
    if($frete == 3) echo "<p><strong>AGENDAR ENTREGA</strong>";

    $total = number_format($total, 2, ",", ".");

    echo "<h2>TOTAL:</h2>";
    echo "<p><strong>R$:$total</strong>";

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>
