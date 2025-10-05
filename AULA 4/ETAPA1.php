<!DOCTYPE html>
<html lang="pt - br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADOS CADASTRAIS</title>
</head>
<body>
    <h1 style = "text-align: center;">DADOS DO CLIENTE</h1>
    <form action = "ETAPA2.php" method = "post">
        <fieldset style = "width: 50%">
            <label for = "cpf">CPF</label>
            <input type="text" name="cpf" maxlength="14" placeholder="000.000.000-00" required><br>
            <label for = "nome"> NOME </label>
            <input type = "text" name = "nome" maxlength = "60" require><br>
            <label for = "tell">TELEFONE</label>
            <input type = "text" name = "tell" maxlength = "15" placeholder="(12)99999-9999" require><br>
            <label for = "email">EMAIL</label>
            <input type="text" name="email" maxlength="60" placeholder = "cicrano@gmail.com"required><br>
            <label for = "estado">ESTADO</label>
            <input type = "text" name = "estado" maxlength = "25" require><br>
            <label for = "cidade">CIDADE</label>
            <input type="text" name="cidade" maxlength="40" required><br>
            <label for = "bairro">BAIRRO</label>
            <input type = "text" name = "bairro" maxlength = "40" require><br>
            <label for = "end">ENDEREÇO</label>
            <input type = "text" name = " end" maxlength = "60" require><br>
        </fieldset>
        <button type="submit">Próximo</button>

    </form>
</body>
</html>