<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
</head>
<body style="background-color: #b0c4de;">
    <form action="recebe.php" method="post">
    <fieldset style="width: 75%;">
        <legend>DADOS DO CLIENTE</legend>
      <label>CPF</label>
      <input type = "text" name = "cpf"><br>
      <label>NOME</label>
      <input type = "text" name = "nome"><br>
      <label>ENDEREÇO</label>
      <input type = "text" name = "endereco"><br>
      <label>CIDADE</label>
      <input type = "text" name = "cidade"><br>
      <label>ESTADO</label>
      <input type = "text" name = "estado" size = "2" maxlength = "2"><br>
      <label>SEXO<br>
      <input type = "radio" name = "sexo" value = "masculino"> MASCULINO<br>
      <input type = "radio" name = "sexo" value = "feminino"> FEMININO<br>
      </label>
      <label>VOCE GOSTARIA DE?<br>   
      <input type = "checkbox" name = "vgd" value = "1"> DESEJO RECEBER EMAILS SOBRE PRODUTOS E LANÇAMENTOS<br>
      <input type = "checkbox" name = vgd value = "2"> DESEJO RECEBER NOTIFICAÇÕES DA EMPRESA<br>
      </label>
        PESQUISA CAMISETA PREFERIDA<br>
        <select name = "pesquisa"> 
            <option value = "1"> Meia Noite Eu Te Conto
            <option value = "2"> Tudo Deles Nada Nosso
            <option value = "3"> Lute Como Nunca, Perca Como Sempre
        </select>
    </fieldset>
    <fieldset style="width: 75%;">
        <legend>DADOS DO PEDIDO</legend>
        <label>PRODUTO</label>
        <input type = "text" name = "produto"><br>
        <label>PREÇO</label>
        <input type = "number" name = "preco" min = 0 step = 0.01><br>
        <label>QUANTIDADE</label>
        <input type = "number" name = "quantidade" min = 0>
    </fieldset>

    <fieldset style = "width: 75%">
        <label>Formas de pagamento</label>
            <select name = "forma">
                <option value = "1">A VISTA
                <option value = "2">A PRAZO
                <option value = "3"> PARCELADO
            </select>
    <fieldset>
     <h2><b>Confirma Preenchimento?</b></h2>
    
    <form>
        <input type="submit" value="Enviar formulário">
        <input type="reset" value="Apagar tudo">
    </form>
    

</body>
</html>