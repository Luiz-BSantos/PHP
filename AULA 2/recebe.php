<?php
    $cpf = $_POST["cpf"];

    $nome = $_POST["nome"];

    $endereco = $_POST["endereco"];

    $cidade = $_POST["cidade"];

    $estado = $_POST["estado"];

    $sexo = $_POST["sexo"];

    $vgd = $_POST["vgd"];

    $pesquisa = $_POST["pesquisa"];

    $produto = $_POST["produto"]; 
    
    $preco = $_POST["preco"];

    $quantidade = $_POST["quantidade"];

    $total = $preco * $quantidade;

    echo "CPF: $cpf <br>";
    echo "Nome: $nome <br>";
    echo "Endereço: $endereco <br>";
    echo "Cidade: $cidade <br>";
    echo "Estado: $estado <br>";
    echo "Sexo: $sexo <br>";
    echo "Preferências: " . (!empty($vgd) ? implode(", ", $vgd) : "Nenhuma") . "<br>";
    echo "Pesquisa: $pesquisa <br>";

    echo "Produto: $produto <br>";
    echo "Preço: R$ $preco <br>";
    echo "Quantidade: $quantidade <br>";
    echo "Total: R$: $total <br>";

    

    
?>