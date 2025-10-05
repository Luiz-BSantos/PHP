<?php
session_start();
$errocpf = "";
$erronome = "";
$errosexo = "";
$errotell = "";
$erroemail = "";
$errocep = "";
$erroestado = "";
$errocidade = "";
$errobairro = "";
$erroend = "";
$erroct = 0;

if(isset($_POST["botao"])){
    $_SESSION["cpf"] = $_POST["cpf"];
    $_SESSION["nome"] = $_POST["nome"];
    $_SESSION["sexo"] = $_POST["sexo"];
    $_SESSION["tell"] = $_POST["tell"];
    $_SESSION["email"] = $_POST["email"];
    $_SESSION["cep"] = $_POST["cep"];
    $_SESSION["estado"] = $_POST["estado"];
    $_SESSION["cidade"] = $_POST["cidade"];
    $_SESSION["bairro"] = $_POST["bairro"];
    $_SESSION["end"] = $_POST["end"];

    if($_SESSION["cpf"] == ""){
        $erroct++;
        $errocpf = "<span style='color:red'>Preencha o CPF</span>";
    }

    if($_SESSION["nome"] == ""){
        $erroct++;
        $erronome = "<span style='color:red'>Preencha o NOME</span>";
    }

    if($_SESSION["sexo"] == ""){
        $erroct++;
        $errosexo = "<span style='color:red'>Preencha o SEXO</span>";
    }


    if($_SESSION["tell"] == ""){
        $erroct++;
        $errotell = "<span style='color:red'>Preencha o TELEFONE</span>";
    }


    if($_SESSION["email"] == ""){
        $erroct++;
        $erroemail = "<span style='color:red'>Preencha o EMAIL</span>";
    }

    if($_SESSION["cep"] == ""){
        $erroct++;
        $errocep = "<span style='color:red'>Preencha o CEP</span>";
    }

    if($_SESSION["estado"] == ""){
        $erroct++;
        $erroestado = "<span style='color:red'>Preencha o ESTADO</span>";
    }

    if($_SESSION["cidade"] == ""){
        $erroct++;
        $errocidade = "<span style='color:red'>Preencha o CIDADE</span>";
    }

    if($_SESSION["bairro"] == ""){
        $erroct++;
        $errobairro = "<span style='color:red'>Preencha o BAIRRO</span>";
    }

    if($_SESSION["end"] == ""){
        $erroct++;
        $erroend= "<span style='color:red'>Preencha o ENDEREÇO</span>";
    }


    if ($erroct == 0) {
		Header("location:ETAPA2.php");
	}

    
}


?>
<!DOCTYPE html>
<html lang="pt - br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADOS CADASTRAIS</title>
</head>
<body>
    <h1 style = "text-align: center;">DADOS DO CLIENTE</h1>
    <form action = "ETAPA1.php" method = "post">
        <fieldset style = "width: 50%">
            <label for = "cpf">CPF</label>
            <input type="text" name="cpf" minlength = "14" maxlength="14" placeholder="000.000.000-00" 
            value = "<?php if(isset($_SESSION["cpf"])) echo $_SESSION["cpf"] ?>"><br>
            <?php echo $errocpf?><br>

            <label for = "nome"> NOME </label>
            <input type = "text" name = "nome" maxlength = "60" 
            value = "<?php if($_SESSION["nome"]) echo $_SESSION["nome"]?>"><br>
            <?php echo $erronome?><br>


            <label for = "sexo">SEXO</label><br>
            <input type = "radio" name = "sexo" value = "1"
            <?php if($_SESSION["sexo"] && $_SESSION["sexo"] == "1") echo "checked" ?>>Masculino<br>
            <input type = "radio" name = "sexo" value = "2" 
            <?php if($_SESSION["sexo"] && $_SESSION["sexo"] == "2") echo "checked" ?>>Feminino<br>
            <?php echo $errosexo?><br>

            <label for = "tell">TELEFONE</label>
            <input type = "text" name = "tell" maxlength = "15" placeholder="(12)99999-9999" 
            value = "<?php if($_SESSION["tell"]) echo $_SESSION["tell"]?>"><br>
            <?php echo $errotell?><br>

            <label for = "email">EMAIL</label>
            <input type="text" name="email" maxlength="60" placeholder = "cicrano@gmail.com"
            value = "<?php if($_SESSION["email"]) echo $_SESSION["email"]?>"><br>
            <?php echo $erroemail?><br>
            
            <label for = "cep">CEP</label>
            <input type = "text" name = "cep" maxlength = "9"
            value = "<?php if($_SESSION["cep"]) echo $_SESSION["cep"]?>"><br>
            <?php echo $errocep?><br>

            <label for = "estado">ESTADO</label>
            <input type = "text" name = "estado" maxlength = "2" minlength = "2" 
            value = "<?php if($_SESSION["estado"]) echo $_SESSION["estado"]?>"><br>
            <?php echo $erroestado?><br>

            <label for = "cidade">CIDADE</label>
            <input type="text" name="cidade" maxlength="40" 
            value = "<?php if($_SESSION["cidade"]) echo $_SESSION["cidade"]?>"><br>
            <?php echo $errocidade?><br>

            <label for = "bairro">BAIRRO</label>
            <input type = "text" name = "bairro" maxlength = "40" 
            value = "<?php if($_SESSION["bairro"]) echo $_SESSION["bairro"]?>"><br>
            <?php echo $errobairro?><br>

            <label for = "end">ENDEREÇO</label>
            <input type = "text" name = " end" maxlength = "60" 
            value = "<?php if($_SESSION["end"]) echo $_SESSION["end"]?>"><br>
            <?php echo $erroend?><br>

        </fieldset>
        <button type="submit" name = "botao">Próximo</button>
    </form>
        <a href = "loja.php"><button>voltar</button></a>
</body>
</html>