<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../css/styles.css">
<title>Confirmando</title>
</head>
<body>
<?php

$cpf = $_SESSION["cpf"];
$nome = $_SESSION["nome"];
$telefone = $_SESSION["tell"];
$email = $_SESSION["email"];
$estado = $_SESSION["estado"];
$cidade = $_SESSION["cidade"];
$bairro = $_SESSION["bairro"];
$end = $_SESSION["end"];


$prod1 = $_SESSION["prod1"];
$qtd1  = $_SESSION["qtdade1"] ?? 1;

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


$prod2 = $_SESSION["prod2"] ?? 0;
$qtd2  = $_SESSION["qtdade2"] ?? 0;

if($prod2 == 1){
    $moletom = "O Pior Ainda Está Por Vir";
    $preco2 = 200;
}
elseif($prod2 == 2){
    $moletom = "Tudo Deles Nada Nosso";
    $preco2 = 240;
}
elseif($prod2 == 3){
    $moletom = "Se Corno Voasse";
    $preco2 = 275;
}


$prod3 = $_SESSION["prod3"] ?? 0;
$qtd3  = $_SESSION["qtdade3"] ?? 0;

if($prod3 == 1){
    $calca = "CALÇA CARGO PRETA";
    $preco3 = 129;
}
elseif($prod3 == 2){
    $calca = "CALCA BAGGY CINZA";
    $preco3 = 144.90;
}
elseif($prod3 == 4){
    $calca = "CALCA JOGGER BEGE";
    $preco3 = 119.90;
}



$pg = $_SESSION["pg"];
$frete = $_SESSION["frete"];


$total = ($preco1 * $qtd1) + ($preco2 * $qtd2) + ($preco3 * $qtd3);


if($pg == 1){
    $total *= 0.85;
}
elseif($pg == 2){
    $total *= 1.05;
}
elseif($pg == 3){
    $total *= 1.07;
}
elseif($pg == 4){
    $total *= 0.90; 
}


if($frete == 2) $total += 15;
elseif($frete == 3) $total += 22;

$total = number_format($total, 2, ",", ".");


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
echo "<p><strong>Produto:</strong> $moletom <strong>Preço:</strong> $preco2 <strong>Quantidade:</strong> $qtd2</p>";
echo "<p><strong>Produto:</strong> $calca <strong>Preço:</strong> $preco3 <strong>Quantidade:</strong> $qtd3</p>";

echo "<h2>FORMA DE PAGAMENTO</h2>";
if($pg == 1) echo "<p><strong>PIX: 15% OFF</strong></p>";
if($pg == 2) echo "<p><strong>CREDITO - 6X 5% DE TAXA</strong></p>";
if($pg == 3) echo "<p><strong>CREDITO - 12X 7% DE TAXA</strong></p>";
if($pg == 4) echo "<p><strong>DEBITO - 10% OFF</strong></p>";

echo "<h2>FORMA DE RECEBIMENTO</h2>";
if($frete == 1) echo "<p><strong>RETIRADA NO LOCAL</strong></p>";
if($frete == 2) echo "<p><strong>ENTREGAR NO LOCAL</strong></p>";
if($frete == 3) echo "<p><strong>AGENDAR ENTREGA</strong></p>";

echo "<h2>TOTAL:</h2>";
echo "<p><strong>R$ $total</strong>";
?>

<br><br>
<a href="loja.php"><button>Nova Venda</button></a>
</body>
</html>
