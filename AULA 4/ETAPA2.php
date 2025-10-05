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
?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESCOLHA SUA CAMISETA DO MOMENTO</title>
</head>
<body>
    <form action = "ETAPA3.php" method = "post">
        <input type = "hidden" name = "cpf" value ="<?php echo $cpf;?>">
        <input type = "hidden" name = "nome" value ="<?php echo $nome;?>">
        <input type = "hidden" name = "tell" value ="<?php echo $telefone;?>">
        <input type = "hidden" name = "email" value ="<?php echo $email;?>">
        <input type = "hidden" name = "estado" value ="<?php echo $estado;?>">
        <input type = "hidden" name = "cidade" value ="<?php echo $cidade;?>">
        <input type = "hidden" name = "bairro" value ="<?php echo $bairro;?>">
        <input type = "hidden" name = "end" value ="<?php echo $end;?>">
            
        <h1>PRODUTOS</h1>
        <fieldset style = "width: 75%">
            <legend>escolha sua camiseta</legend>
                <label for = "prod1">
                    <input type="radio" name = "prod1" value ="1">CAMISETA - MELHOR EX DO MUNDO --- R$150<br>
                    <input type="radio" name = "prod1" value ="2">CAMISETA - EU AMO PAGODE --- R$100<br>
                    <input type="radio" name = "prod1" value ="3">CAMISETA - EU AMO PAGAR IMPOSTO --- R$299<br>
                    Quantidade
                    <select name="qtd1" >
                        <option value="1" > 1 </option>
                        <option value="2" > 2 </option>
                        <option value="3" > 3 </option>
                        <option value="4" > 4 </option>             
                    </select>
                </label>
        </fieldset>

        <br><br>

        <fieldset style = "width: 75%">
        <legend>escolha seu brinde personalizado</legend>
                <label for = "brinde">
                    <input type="checkbox" name = "brin1" value ="1">COLAR - DINHEIRO E CACETE<br>
                    <input type="checkbox" name = "brin2" value ="1">PULSEIRA - ANTI ABNT <br>
                    <input type="checkbox" name = "brin3" value ="1">CHAVEIRO - AZAR NO AMOR <br>
                    <input type="checkbox" name = "brin4" value ="1">POSTER - LUTE COMO NUCA, PERCA COMO SEMPRE <br>
                </label>
        </fieldset>
        <br><br>
        <fieldset style = "width: 75%">
            <legend>escolha seu moletom</legend>
                <label for = "prod2">
                <select name="prod2" >
                        <option value="1" > --------- </option>
                        <option value="2" >O Pior Ainda Está Por Vir ---- R$200,00</option>
                        <option value="3" >Tudo Deles Nada Nosso ---- R$240,00</option>
                        <option value="4" >Se Corno Voasse ---- R$275,00</option>             
                    </select>
                    Quantidade
                    <select name="qtd2" >
                        <option value="1" > 1 </option>
                        <option value="2" > 2 </option>
                        <option value="3" > 3 </option>
                        <option value="4" > 4 </option>             
                    </select>
                </label>
        </fieldset>
        <br><br>
        <fieldset style = "width: 75%">
        <legend>escolha sua calça</legend>
                <label for = "prod3">
                    <select name = "prod3"> 
                        <option value = "1"> --------- </option>
                        <option value = "2"> CALÇA CARGO PRETA ---- R$129,00 </option>
                        <option value = "3"> CALÇA BAGGY CINZA ---- R$144,90 </option>
                        <option value = "4"> CALÇA JOGGER BEGE ---- R$119,90 </option>
                    </select>
                    Quantidade
                    <select name="qtd3" >
                        <option value="1" > 1 </option>
                        <option value="2" > 2 </option>
                        <option value="3" > 3 </option>
                        <option value="4" > 4 </option>             
                    </select>
                </label>
        </fieldset>
        <button type="submit">Próxima</button>
    </form>
</body>
</html>