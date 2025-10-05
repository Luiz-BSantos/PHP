<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CONFIRMAÇÃO DA INSCRIÇÃO</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        padding: 20px;
    }
    .container {
        max-width: 600px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        color: #333;
    }
    h3 {
        margin-bottom: 5px;
        color: #555;
    }
    p {
        margin: 3px 0;
    }
    .button-container {
        text-align: center;
        margin-top: 20px;
    }
    button {
        background-color: #28a745;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }
    button:hover {
        background-color: #218838;
    }
</style>
</head>
<body>

<div class="container">
<?php
$nome = $_SESSION["nome"] ;
$email = $_SESSION["email"] ;
$idade = $_SESSION["idade"] ;
$cpf = $_SESSION["cpf"] ;
$tell = $_SESSION["tell"] ;
$cidade = $_SESSION["cidade"] ;
$estado = $_SESSION["estado"] ;
$endereco = $_SESSION["endereco"] ;
$cep = $_SESSION["cep"] ;

$sexo = "";
if(isset($_SESSION["sexo"])){
    if($_SESSION["sexo"] == "1"){
        $sexo = "MASCULINO";
    } elseif($_SESSION["sexo"] == "2"){
        $sexo = "FEMININO";
    }
}

$curso = $_SESSION["curso"] ;

$turno = "";
if(isset($_SESSION["turno"])){
    if($_SESSION["turno"] == "1"){
        $turno = "MANHÃ";
    } elseif($_SESSION["turno"] == "2"){
        $turno = "TARDE";
    } elseif ($_SESSION["turno"] == "3") {
        $turno = "NOTURNO";
    }
}

$pg = "";
if(isset($_SESSION["pagamento"])){
    if($_SESSION["pagamento"] == "1"){
        $pg = "BOLETO";
    } elseif($_SESSION["pagamento"] == "2"){
        $pg = "CARTÃO DE CRÉDITO";
    } elseif ($_SESSION["pagamento"] == "3") {
        $pg = "CARTÃO DE DÉBITO";
    } elseif($_SESSION["pagamento"] == "4"){
        $pg = "PIX";
    }
}

$modalidade = "";
if(isset($_SESSION["modalidade"])){
    if($_SESSION["modalidade"] == "1"){
        $modalidade = "Presencial";
    } elseif($_SESSION["modalidade"] == "2"){
        $modalidade = "Online";
    } elseif ($_SESSION["modalidade"] == "3") {
        $modalidade = "Híbrido";
    }
}

echo "<h2>Confirmando Dados do Pedido</h2>";
echo "<h2>Dados do Cliente</h2>";
echo "<p><strong>Nome:</strong> $nome</p>"; 
echo "<p><strong>Email:</strong> $email</p>"; 
echo "<p><strong>Idade:</strong> $idade</p>"; 
echo "<p><strong>CPF:</strong> $cpf</p>"; 
echo "<p><strong>Telefone:</strong> $tell</p>"; 
echo "<p><strong>Cidade:</strong> $cidade</p>"; 
echo "<p><strong>Estado:</strong> $estado</p>"; 
echo "<p><strong>Endereço:</strong> $endereco</p>"; 
echo "<p><strong>CEP:</strong> $cep</p>";

echo "<h3>Curso Escolhido</h3>";
echo "<p><strong>Curso:</strong> $curso </p>";
echo "<p><strong>Turno:</strong> $turno </p>";

echo "<h3>Atividades Extras:</h3>";
if(isset($_SESSION["atividade1"]) && $_SESSION["atividade1"] == "1") echo "<p>INGLÊS</p>";
if(isset($_SESSION["atividade2"]) && $_SESSION["atividade2"] == "1") echo "<p>LIBRAS</p>";
if(isset($_SESSION["atividade3"]) && $_SESSION["atividade3"] == "1") echo "<p>DIGITAÇÃO</p>";

echo "<h3>Pagamento e Modalidade</h3>";
echo "<p><strong>Forma de Pagamento:</strong> $pg </p>";
echo "<p><strong>Modalidade:</strong> $modalidade </p>";
?>

<br><br>
<a href="index.php"><button>NOVA INSCRIÇÃO</button></a>
</div>

</body>
</html>