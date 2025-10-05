<?php

$nome     = $_POST["nome"];
$fone     = $_POST["telefone"];
$endereco = $_POST["endereco"];
$bairro   = $_POST["bairro"];

$cone = $_POST["cone"];

if ($cone == 1) {
    $cone_nome = "OVOMALTINE";
    $preco1 = 13.00;
} elseif ($cone == 2) {
    $cone_nome = "NUTELLA";
    $preco1 = 14.00;
} elseif ($cone == 3) {
    $cone_nome = "PRETIGIO";
    $preco1 = 12.00;
} elseif ($cone == 4) {
    $cone_nome = "MARACUJA";
    $preco1 = 10.50;
} else {
    $cone_nome = "Nenhum";
    $preco1 = 0;
}
$qta1 = $_POST["qtacone"];
$sub1 = $qta1 * $preco1;

$cone2 = $_POST["cone2"];
if ($cone2 == 1) {
    $cone2_nome = "OVOMALTINE";
    $preco2 = 13.00;
} elseif ($cone2 == 2) {
    $cone2_nome = "NUTELLA";
    $preco2 = 14.00;
} elseif ($cone2 == 3) {
    $cone2_nome = "PRETIGIO";
    $preco2 = 12.00;
} elseif ($cone2 == 4) {
    $cone2_nome = "MARACUJA";
    $preco2 = 10.50;
} else {
    $cone2_nome = "";
    $preco2 = 0;
}
$qta2 = $_POST["qtacone2"];
$sub2 = $qta2 * $preco2;

$bolo = $_POST["bolo"];
if ($bolo == 1) {
    $bolo_nome = "FLORESTA NEGRA";
    $preco3 = 40.00;
} elseif ($bolo == 2) {
    $bolo_nome = "BRIGADEIRO";
    $preco3 = 50.75;
} elseif ($bolo == 3) {
    $bolo_nome = "MORANGO";
    $preco3 = 45.90;
} elseif ($bolo == 4) {
    $bolo_nome = "ABACAXI";
    $preco3 = 34.70;
} else {
    $bolo_nome = "";
    $preco3 = 0;
}
$qta3 = $_POST["qtabolo"];
$sub3 = $qta3 * $preco3;

$bebida = $_POST["bebida"];
if ($bebida == 1) {
    $bebida_nome = "AGUA";
    $preco4 = 3.00;
} elseif ($bebida == 2) {
    $bebida_nome = "SUCO DE MARACUJA";
    $preco4 = 10.00;
} elseif ($bebida == 3) {
    $bebida_nome = "DOSE DE CAMPARI";
    $preco4 = 7.50;
} elseif ($bebida == 4) {
    $bebida_nome = "SUCO DE LARANJA";
    $preco4 = 12.50;
} else {
    $bebida_nome = "";
    $preco4 = 0;
}
$qta4 = $_POST["qtabebida"];
$sub4 = $qta4 * $preco4;

$pg = $_POST["pg"];
if ($pg == 1) {
    $pg_nome = "PIX";
} elseif ($pg == 2) {
    $pg_nome = "DÉBITO";
} elseif ($pg == 3) {
    $pg_nome = "CRÉDITO";
} else {
    $pg_nome = "Não informado";
}

$entrega = $_POST["entrega"];
if ($entrega == 1) {
    $entrega_nome = "Retirar no local";
    $taxa = 0;
} elseif ($entrega == 2) {
    $entrega_nome = "Entrega no endereço";
    $taxa = 7;
} else {
    $entrega_nome = "Não especificado";
    $taxa = 0;
}

$evento1 = isset($_POST["vento1"]) ? "Sim" : "Não";
$evento2 = isset($_POST["vento2"]) ? "Sim" : "Não";

$total = $sub1 + $sub2 + $sub3 + $sub4 + $taxa;

$preco1_f = number_format($preco1, 2, ',', '.');
$preco2_f = number_format($preco2, 2, ',', '.');
$preco3_f = number_format($preco3, 2, ',', '.');
$preco4_f = number_format($preco4, 2, ',', '.');
$sub1_f = number_format($sub1, 2, ',', '.');
$sub2_f = number_format($sub2, 2, ',', '.');
$sub3_f = number_format($sub3, 2, ',', '.');
$sub4_f = number_format($sub4, 2, ',', '.');
$total_f = number_format($total, 2, ',', '.');
$taxa_f = number_format($taxa, 2, ',', '.');

echo "<h2><center>Doceria Delícias & Sabores</center></h2>";

echo "<h3>Dados do Cliente</h3>";
echo "Cliente: $nome<br />";
echo "Telefone: $fone<br />";
echo "Endereço: $endereco<br />";
echo "Bairro: $bairro <br /><br />";

echo "<h3>Dados do Pedido</h3>";
if ($cone_nome != "Nenhum" && $qta1 > 0) {
    echo "Cone 1 escolhido: $cone_nome<br />";
    echo "Valor: R$ $preco1_f<br />";
    echo "Quantidade: $qta1<br />";
    echo "Subtotal: R$ $sub1_f<br /><br />";
}

if ($cone2_nome != "" && $qta2 > 0) {
    echo "Cone 2 escolhido: $cone2_nome<br />";
    echo "Valor: R$ $preco2_f<br />";
    echo "Quantidade: $qta2<br />";
    echo "Subtotal: R$ $sub2_f<br /><br />";
}

if ($bolo_nome != "" && $qta3 > 0) {
    echo "Bolo escolhido: $bolo_nome<br />";
    echo "Valor: R$ $preco3_f<br />";
    echo "Quantidade: $qta3<br />";
    echo "Subtotal: R$ $sub3_f<br /><br />";
}

if ($bebida_nome != "" && $qta4 > 0) {
    echo "Bebida escolhida: $bebida_nome<br />";
    echo "Valor: R$ $preco4_f<br />";
    echo "Quantidade: $qta4<br />";
    echo "Subtotal: R$ $sub4_f<br /><br />";
}

echo "Entrega: $entrega_nome<br />";
if ($taxa > 0) {
    echo "Taxa de entrega: R$ $taxa_f<br />";
}

if ($evento1 == "Sim" || $evento2 == "Sim") {
    echo "<h3>Participação em Eventos</h3>";
    if ($evento1 == "Sim") {
        echo " Participará da Feira dos Doces<br />";
    }
    if ($evento2 == "Sim") {
        echo "Participará da Competição dos Doces<br />";
    }
}

echo "<h3>Finalização do Pedido</h3>";
echo "Forma de Pagamento: $pg_nome<br />";
echo "<strong>Valor Total: R$ $total_f</strong><br />";

?>
