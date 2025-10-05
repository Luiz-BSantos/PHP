<?php
session_start();
$erroprod1 = "";
$erroprod2 = "";
$erroprod3 = "";
$erro_quantidade1 = "";
$erro_quantidade2 = "";
$erro_quantidade3 = "";
$erroct = 0;

if(isset($_POST["botao"])){
    $_SESSION["prod1"] = $_POST["prod1"];
    $_SESSION["qtdade1"] = $_POST["qtdade1"];

    $_SESSION["prod2"] = $_POST["prod2"];
    $_SESSION["qtdade2"] = $_POST["qtdade2"];

    $_SESSION["prod3"] = $_POST["prod3"];
    $_SESSION["qtdade3"] = $_POST["qtdade3"];

    if($_SESSION["prod1"] == ""){
        $erroct++;
        $erroprod1 = "<span style='color:red'>Escolha uma opção</span>";
    }
    if($_SESSION["prod2"] == ""){
        $erroct++;
        $erroprod2 = "<span style='color:red'>Escolha uma opção</span>";
    }
    if($_SESSION["prod3"] == ""){
        $erroct++;
        $erroprod3 = "<span style='color:red'>Escolha uma opção</span>";
    }

    if($_SESSION["qtdade1"] < 1){
        $erroct++;
        $erro_quantidade1 = "<span style='color:red'>Escolha uma quantidade</span>";
    }
    if ($_SESSION["qtdade1"] > 4) {
		$erro_quantidade1 = "<span style='color:red'>Limite de Venda excedido</span>";
		$erroct++;
	}


    if($_SESSION["qtdade2"] < 1){
        $erroct++;
        $erro_quantidade2 = "<span style='color:red'>Escolha uma quantidade</span>";
    }
    if ($_SESSION["qtdade2"] > 4) {
		$erro_quantidade2 = "<span style='color:red'>Limite de Venda excedido</span>";
		$erroct++;
	}
    if($_SESSION["qtdade3"] < 1){
        $erroct++;
        $erro_quantidade3 = "<span style='color:red'>Escolha uma quantidade</span>";
    }
    if ($_SESSION["qtdade3"] > 4) {
		$erro_quantidade3 = "<span style='color:red'>Limite de Venda excedido</span>";
		$erroct++;
	}

    if ($erroct == 0) {
		Header("location:ETAPA3.php");
	}

}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUTOS</title>
</head>
<body>
<form action = "ETAPA2.php" method = "post">        
    <h1>PRODUTOS</h1>
        <fieldset style = "width: 75%">
            <legend>escolha sua camiseta</legend>
                <label for = "prod1">
                    <input type="radio" name = "prod1" value ="1"
                    <?php if($_SESSION["prod1"] && $_SESSION["prod1"] == "1") echo "checked = true"?>
                    >CAMISETA - MELHOR EX DO MUNDO --- R$150<br>
                    <input type="radio" name = "prod1" value ="2"
                    <?php if($_SESSION["prod1"] && $_SESSION["prod1"] == "2") echo "checked = true"?>
                    >CAMISETA - EU AMO PAGODE --- R$100<br>
                    <input type="radio" name = "prod1" value ="3"
                    <?php if($_SESSION["prod1"] && $_SESSION["prod1"] == "3") echo "checked = true"?>
                    >CAMISETA - EU AMO PAGAR IMPOSTO --- R$299<br>
                    <?php echo $erroprod1?>
                    <br>
                    Quantidade: 
		            <input type="number" name="qtdade1" size="1" maxlength="1" 
		            value="<?php if (isset($_SESSION["qtdade1"])) echo $_SESSION["qtdade1"] ?>" />
                    <?php echo $erro_quantidade1 ?>
                    <br>

                </label>
        </fieldset>

        <br><br>

        <fieldset style = "width: 75%">
            <legend>escolha seu moletom</legend>
                <label for = "prod2">
                <select name="prod2" >
                        <option value="" 
                        <?php if($_SESSION["prod2"] && $_SESSION["prod2"] == "") echo "selected"?>
                        >----------</option>
                        <option value="1" 
                        <?php if($_SESSION["prod2"] && $_SESSION["prod2"] == "1") echo "selected"?>
                        >O Pior Ainda Está Por Vir ---- R$200,00</option>
                        <option value="2" 
                        <?php if($_SESSION["prod2"] && $_SESSION["prod2"] == "2") echo "selected"?>
                        >Tudo Deles Nada Nosso ---- R$240,00</option>
                        <option value="3" 
                        <?php if($_SESSION["prod2"] && $_SESSION["prod2"] == "3") echo "selected"?>
                        >Se Corno Voasse ---- R$275,00</option>             
                    </select>
                    <?php echo $erroprod2?><br>
                    Quantidade: 
		            <input type="number" name="qtdade2" size="1" maxlength="1" 
		            value="<?php if (isset($_SESSION["qtdade2"])) echo $_SESSION["qtdade2"] ?>"/>
		            <?php echo $erro_quantidade2 ?>
                    <br>

                </label>
        </fieldset>
        <br><br>
        <fieldset style = "width: 75%">
        <legend>escolha sua calça</legend>
                <label for = "prod3">
                    <select name = "prod3"> 
                        <option value="" 
                        <?php if($_SESSION["prod3"] && $_SESSION["prod3"] == "") echo "selected"?>
                        >------------</option>
                        <option value = "1"
                        <?php if($_SESSION["prod3"] && $_SESSION["prod3"] == "1") echo "selected"?>
                        > CALÇA CARGO PRETA ---- R$129,00 </option>
                        <option value = "2"
                        <?php if($_SESSION["prod3"] && $_SESSION["prod3"] == "2") echo "selected"?>
                        > CALÇA BAGGY CINZA ---- R$144,90 </option>
                        <option value = "3"
                        <?php if($_SESSION["prod3"] && $_SESSION["prod3"] == "3") echo "selected"?>
                        > CALÇA JOGGER BEGE ---- R$119,90 </option>
                    </select>
                    <?php echo $erroprod3?>
                    <br>
                    Quantidade: 
		            <input type="number" name="qtdade3" size="1" maxlength="1" 
		            value="<?php if (isset($_SESSION["qtdade3"])) echo $_SESSION["qtdade3"] ?>" />
		            <?php echo $erro_quantidade3 ?>
                    <br>
                </label>
        </fieldset>
        <button name = "botao" type="submit">Próxima</button>
        <button type="button" onclick="location.href='ETAPA1.php'">Voltar</button>
    </form>
</body>
</html>