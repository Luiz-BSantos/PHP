<?php
session_start();
$erropg = "";
$erromodalidade = "";
$erroct = 0;

if(isset($_POST["botao"])){

    $_SESSION["pagamento"] = $_POST["pagamento"] ;
    $_SESSION["modalidade"] = $_POST["modalidade"]?? "";

    if($_SESSION["pagamento"] == ""){
        $erroct++;
        $erropg = "<span style='color:red'>Selecione o tipo de pagamento</span>";
    }
    

    if($_SESSION["modalidade"] == ""){
        $erroct++;
        $erromodalidade = "<span style='color:red'>Selecione o tipo da modalidade</span>";
    }

    if ($erroct == 0) {
		Header("location:tela4.php");
    }

}

?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagamento e Modalidade</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f6ff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 20px 30px;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      width: 350px;
    }
    h2 {
      text-align: center;
      color: #1a3d7c;
    }
    label {
      font-weight: bold;
      margin-top: 15px;
      display: block;
      color: #333;
    }
    select, input[type="radio"] {
      margin-top: 8px;
    }
    .radio-group {
      margin-top: 10px;
    }
    .radio-group label {
      font-weight: normal;
      margin-left: 5px;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      background-color: #1a3d7c;
      color: #fff;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background-color: #163366;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Pagamento e Modalidade</h2>
    <form action="tela3.php" method="post">
      <label for="pagamento">Forma de Pagamento:</label>
      <select name="pagamento">
        <option value="1"
        <?php if(isset($_SESSION["pagamento"]) && $_SESSION["pagamento"] == "1") echo "selected"?>
        >BOLETO </option>
        <option value="2"
        <?php if(isset($_SESSION["pagamento"]) && $_SESSION["pagamento"] == "2") echo "selected"?>
        >CARTÃO DE CREDITO</option>
        <option value="3"
        <?php if(isset($_SESSION["pagamento"]) && $_SESSION["pagamento"] == "3") echo "selected"?>
        >CARTÃO DE DEBITO</option>
        <option value="4"
        <?php if(isset($_SESSION["pagamento"]) && $_SESSION["pagamento"] == "4") echo "selected"?>
        >PIX</option>
      </select>
      <?php echo $erropg ?>

      <label>Modalidade:</label>
      <div class="radio-group">
        <input type="radio"  name="modalidade" value="1"
        <?php if(isset($_SESSION["modalidade"]) && $_SESSION["modalidade"] == "1") echo "checked"?>>
        <label for="presencial">Presencial</label><br>
        <input type="radio"  name="modalidade" value="2"
        <?php if(isset($_SESSION["modalidade"]) && $_SESSION["modalidade"] == "2") echo "checked"?>>
        <label for="online">Online</label><br>
        <input type="radio"  name="modalidade" value="3"
        <?php if(isset($_SESSION["modalidade"]) && $_SESSION["modalidade"] == "3") echo "checked"?>>
        <label for="hibrido">Híbrido</label>
      </div>
      <?php echo $erromodalidade ?>


      <button type="button" onclick="location.href='tela2.php'">Voltar</button>
      <button type="submit" name = "botao">Confirmar</button>
    </form>
  </div>
</body>
</html>
