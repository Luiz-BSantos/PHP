<?php
session_start();
$erropg = "";
$errofrete = "";
$erroct = 0;
if(isset($_POST["botao"])){
    $_SESSION["pg"] = $_POST["pg"] ?? "";
    $_SESSION["frete"] = $_POST["frete"]?? "";

    if($_SESSION["pg"] == ""){
        $erroct++;
        $erropg = "<span style = 'color: red'> ESCOLHA UMA OPÇÃO</span>";
    }

    if($_SESSION["frete"] == ""){
        $erroct++;
        $errofrete = "<span style='color:red'>ESCOLHA UMA OPÇÃO</span>";
    }
    
    if($erroct == 0){
        header("Location: ETAPA4.php");
    
    }

}

?>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESCOLHA SUA FORMA PARA RECEBER</title>
</head>
<body>
    <form action="ETAPA3.php" method = "post">

        <h1>PAGAMENTO</h1>
        <fieldset>
            <legend>ESCOLHA A FORMA DE PAGAMENTO</legend>
            <label for="pg">
                <select name="pg">
                    <option value=""
                    <?php if(isset($_SESSION["pg"]) && $_SESSION["pg"] == "") echo "selected"?>
                    >------</option>
                    <option value="1"
                    <?php if(isset($_SESSION["pg"]) && $_SESSION["pg"] == "1") echo "selected"?>
                    >PIX ---- 15% DE DESCONTO</option>
                    <option value="2"
                    <?php if(isset($_SESSION["pg"]) && $_SESSION["pg"] == "2") echo "selected"?>
                    >CREDITO 6X ---- 5% DE TAXA</option>
                    <option value="3"
                    <?php if(isset($_SESSION["pg"]) && $_SESSION["pg"] == "3") echo "selected"?>
                    >CREDITO 12X ---- 7% DE TAXA</option>
                    <option value="4"
                    <?php if(isset($_SESSION["pg"]) && $_SESSION["pg"] == "4") echo "selected"?>
                    >DEBITO ---- 10% DE DESCONTO</option>
                    <option value="5"
                    <?php if(isset($_SESSION["pg"]) && $_SESSION["pg"] == "5") echo "selected"?>
                    >BOLETO</option>
                </select>
                <?php echo $erropg?>
            </label>
        </fieldset>
        <br><br>
        <fieldset>
            <legend>ESCOLHA A FORMA DE RECEBIMENTO</legend>
            <label for="frete">
            <input type="radio" name="frete" value="1" <?php if ((isset($_SESSION["frete"])) AND ($_SESSION["frete"] == "1")) echo 'checked' ?> >RETIRADA NO ARMAZEM <br/>
		    <input type="radio" name="frete" value="2" <?php if ((isset($_SESSION["frete"])) AND ($_SESSION["frete"] == "2")) echo 'checked' ?> >ENTREGAR NO ENDEREÇO <br/>
		    <input type="radio" name="frete" value="3" <?php if ((isset($_SESSION["frete"])) AND ($_SESSION["frete"] == "3")) echo 'checked' ?> >AGENDAR A ENTREGA 
		<br/>
        <?php echo $errofrete ?>
            </label>
        </fieldset>
        <button name = "botao" type="submit">Próxima</button>
        <button type="button" onclick="location.href='ETAPA2.php'">Voltar</button>
    </form>
</body>
</html>