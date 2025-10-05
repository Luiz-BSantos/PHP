<?php
session_start();
$erronome = "";
$erroemail = "";
$errosexo = "";
$errocpf = "";
$erroidade = "";
$erroct = 0;

if(isset($_POST["botao"])){

    $_SESSION["nome"] = $_POST["nome"];
    $_SESSION["email"] = $_POST["email"];
    $_SESSION["idade"] = $_POST["idade"];
    $_SESSION["sexo"] = $_POST["sexo"];
    $_SESSION["cpf"] = $_POST["cpf"];
    $_SESSION["tell"] = $_POST["tell"];
    $_SESSION["cidade"] = $_POST["cidade"];
    $_SESSION["estado"] = $_POST["estado"];
    $_SESSION["endereco"] = $_POST["endereco"];
    $_SESSION["cep"] = $_POST["cep"];


    
    if($_SESSION["nome"] == ""){
        $erroct++;
        $erronome = "<span style='color:red'>Preencha o NOME</span>";
    }   
    
    if($_SESSION["cpf"] == ""){
        $erroct++;
        $errocpf = "<span style='color:red'>Preencha o CPF</span>";
    }

    if($_SESSION["sexo"] != 1 && $_SESSION["sexo"] != 2){
        $erroct++;
        $errosexo = "<span style='color:red'>Preencha 1 para masculino e 2 para feminino</span>";
    }

    if($_SESSION["email"] == ""){
        $erroct++;
        $erroemail = "<span style='color:red'>Preencha o EMAIL</span>";
    }

    if($_SESSION["idade"] == ""){
        $erroct++;
        $erroidade = "<span style='color:red'>Preencha a IDADE</span>";
    }


    if ($erroct == 0) {
		Header("location:tela2.php");
	}

}



?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Tela 1 - Cadastro</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; }
    .box { width: 400px; margin: 50px auto; padding: 20px; background: #fff; border: 1px solid #ccc; border-radius: 6px; }
    h2 { text-align: center; }
    label { display: block; margin: 10px 0 5px; }
    input { width: 100%; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
    button { margin-top: 15px; width: 100%; padding: 8px; background: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
    button:hover { background: #218838; }
  </style>
</head>
<body>
  <div class = "box">
    <h2>Cadastro de Aluno</h2>
    <form action = "tela1.php" method = "post">

    <label>Nome:</label>
    <input type="text" name="nome" 
    value="<?php if(isset($_SESSION["nome"])) echo $_SESSION["nome"]; ?>">
    <?php echo $erronome ?>

    <label>Email:</label>
    <input type="email" name="email" 
    value="<?php if(isset($_SESSION["email"])) echo $_SESSION["email"]; ?>">
    <?php echo $erroemail ?>

    <label>Idade:</label>
    <input type="number" min="1" name="idade" 
    value="<?php if(isset($_SESSION["idade"])) echo $_SESSION["idade"]; ?>">
    <?php echo $erroidade ?>

    <label>Sexo (M/F):</label>
    <input type="text" maxlength="1" name="sexo" 
    value="<?php if(isset($_SESSION["sexo"])) echo $_SESSION["sexo"]; ?>">
    <?php echo $errosexo ?>

    <label>CPF:</label>
    <input type="text" name="cpf" 
    value="<?php if(isset($_SESSION["cpf"])) echo $_SESSION["cpf"]; ?>">
    <?php echo $errocpf ?>


      <label>Telefone:</label>
      <input type="tel" name = "tell" 
      value = "<?php if(isset($_SESSION["tell"])) echo $_SESSION["tell"];?>">
      <label>Cidade:</label>
      <input type="text" name ="cidade"
      value = "<?php if(isset($_SESSION["cidade"])) echo $_SESSION["cidade"];?>">
      <label>Estado:</label>
      <input type="text" name = "estado"
      value = "<?php if(isset($_SESSION["estado"])) echo $_SESSION["estado"];?>">
      <label>Endereço:</label>
      <input type="text" name = "endereco"
      value = "<?php if(isset($_SESSION["endereco"])) echo $_SESSION["endereco"];?>">
      <label>CEP:</label>
      <input type="text" name = "cep"
      value = "<?php if(isset($_SESSION["cep"])) echo $_SESSION["cep"];?>">
      <button type="submit" name = "botao">Prosseguir</button>

    </form>

  </div>
</body>
</html>
