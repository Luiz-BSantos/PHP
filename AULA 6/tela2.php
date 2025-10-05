<?php
session_start();

$erroturno = "";
$erroatividade = "";
$erroct = 0;

if(isset($_POST["botao"])){
    $_SESSION["curso"] = $_POST["curso"];
    $_SESSION["turno"] = $_POST["turno"]?? "";
    $_SESSION["atividade1"] = isset($_POST["atividade1"]) ? 1 : 0;
    $_SESSION["atividade2"] = isset($_POST["atividade2"]) ? 1 : 0;
    $_SESSION["atividade3"] = isset($_POST["atividade3"]) ? 1 : 0;
    
    if($_SESSION["turno"] == ""){
      $erroct++;
      $erroturno = "<span style='color:red'>Selecione um turno</span>";

    }

    if($_SESSION["atividade1"] == 0 && $_SESSION["atividade2"] == 0 && $_SESSION["atividade3"] == 0){
        $erroatividade = "<span style='color:red'>Selecione pelo menos uma atividade</span>";
    }

    if ($erroct == 0) {
		Header("location:tela3.php");
	}
    



 



}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Tela 2 - Turno</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; }
    .box { width: 300px; margin: 50px auto; padding: 20px; background: #fff; border: 1px solid #ccc; }
    label { display: block; margin: 10px 0 5px; }
    select, input[type="text"] { width: 100%; padding: 5px; margin-bottom: 10px; }
    button { margin-top: 15px; width: 48%; padding: 8px; }
  </style>
</head>
<body>
  <div class="box">
    <h2>Turno e Atividades</h2>
    <form action="tela2.php" method="post">
      
      
      <label>Curso:</label>
      <select name="curso">
        <option value="tecnologia"
        <?php if(isset($_SESSION["curso"]) && $_SESSION["curso"]=="ENGENHARIA MECANICA") echo "selected";
        ?>>ENGENHARIA MECANICA</option>
        <option value="adm"
        <?php if(isset($_SESSION["curso"]) && $_SESSION["curso"]=="ADMINISTRAÇÃO") echo "selected";
        ?>>ADMINISTRAÇÃO</option>
        <option value="enfermagem"
        <?php if(isset($_SESSION["curso"]) && $_SESSION["curso"]=="ENFERMAGEM") echo "selected";
        ?>>ENFERMAGEM</option>
        <option value="mecanica"
        <?php if(isset($_SESSION["curso"]) && $_SESSION["curso"]=="TI") echo "selected";
        ?>>TI</option>
      </select>

      <label>Turno:</label>
        <input type="radio" name="turno" value="1"
        <?php if(isset($_SESSION["turno"]) && $_SESSION["turno"] == "1") echo "checked"?> > MANHÃ<br>
        <input type="radio" name="turno" value="2"
        <?php if(isset($_SESSION["turno"]) && $_SESSION["turno"] == "2") echo "checked"?>> TARDE<br>
        <input type="radio" name="turno" value="3"
        <?php if(isset($_SESSION["turno"]) && $_SESSION["turno"] == "3") echo "checked"?>> NOITE<br>
        <?php echo $erroturno?>
        <br>

        <label>Atividades Extras:</label>
        <input type="checkbox" name="atividades1" value="1"
        <?php if(isset($_SESSION["atividade1"]) && $_SESSION["atividade1"] == 1) echo "checked"; ?>
        > INGLÊS<br>
        <input type="checkbox" name="atividade2" value="2"
        <?php if(isset($_SESSION["atividade2"]) && $_SESSION["atividade2"] == 1) echo "checked"; ?>
        > LIBRAS<br>
        <input type="checkbox" name="atividade3" value="3"
        <?php if(isset($_SESSION["atividade3"]) && $_SESSION["atividade3"] == 1) echo "checked"; ?>
        > DIGITAÇÃO<br>
        <br>
        <?php echo $erroatividade?>

      <button type="button" onclick="location.href='tela1.php'">Voltar</button>
      <button type="submit" name="botao">Prosseguir</button>
    </form>
  </div>
</body>
</html>
