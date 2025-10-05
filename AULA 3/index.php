<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOCEIRA</title>
</head>
<body>
    <form method="POST" action="recebe.php">
        <h3>DADOS DO CLIENTE</h3>
        <fieldset style = "width: 75%">
        NOME: <input type = "text" name = "nome" size = "50" maxlength = "50" require><br>
            TELEFONE: <input type = "text" name = "telefone" size = "15" maxlength = "15" require><br>
            ENDEREÇO: <input type = "text" name = "endereco" size = "60" require><br>
            BAIRRO: <input type = "text" name = "bairro" size = "30" require><br>
        </fieldset>

        <h3>DADOS DO PEDIDO<h3>
        <FIeldset style = "width: 75%">
            <h4>CONE 1</h4>
            <select name=]"cone">
                <option value = "1">OVOMALTINE ---- R$13,00</option>
                <option value = "2">NUTELLA --- R$14,00</option>
                <option value = "3">PRETIGIO ---- R$12,00</option>
                <option value = "4">MARACUJA ---- R$10,50</option>
            </select>
            <select name = "qtacone">
                <option value = "1">1</option>
                <option value = "2">2</option>
                <option value = "3">3</option>
                <option value = "4">4</option>
            </select><br>

            <h4>CONE 2<h4>
            <select name="cone2">
                <option value = "0">-----------------------</option>
                <option value = "1">OVOMALTINE ---- R$13,00</option>
                <option value = "2">NUTELLA --- R$14,00</option>
                <option value = "3">PRETIGIO ---- R$12,00</option>
                <option value = "4">MARACUJA ---- R$10,50</option>
            </select>
            <select name = "qtacone2">
                <option value = "0">0</option>
                <option value = "1">1</option>
                <option value = "2">2</option>
                <option value = "3">3</option>
                <option value = "4">4</option>
            </select><br>

            <h4>BOLOS<H4>
            <select name="bolo">
                <option value = "0">-----------------------</option>
                <option value = "1">FLORESTA NEGRA ---- R$40,00</option>
                <option value = "2">BRIGADEIRO --- R$50,75</option>
                <option value = "3">MORANGO ---- R$45,90</option>
                <option value = "4">ABACAXI ---- R$34,70</option>
            </select>
            <select name = "qtabolo">
                <option value = "0">0</option>
                <option value = "1">1</option>
                <option value = "2">2</option>
                <option value = "3">3</option>
                <option value = "4">4</option>
            </select><br>

            <h4>BEBIDAS<h4>
            <select name="bebida">
                <option value = "0">-----------------------</option>
                <option value = "1">AGUA ---- R$3,00</option>
                <option value = "2">SUCO DE MARACUJA --- R$10,00</option>
                <option value = "3">DOSE DE CAMPARI ---- R$7,50</option>
                <option value = "4">SUCO DE LARANJA ---- R$12,50</option>
            </select>
            <select name = "qtabebida">     
                <option value = "0">0</option>
                <option value = "1">1</option>
                <option value = "2">2</option>
                <option value = "3">3</option>
                <option value = "4">4</option>
            </select>
        </FIeldset><br>

        FINALIZAÇÃO DE PEDIDO

        <FIeldset style = "width: 75%">
            <h4>Forma de pagamento<h4>
                <select name="pg">
                    <option value = "1"> PIX <option>
                    <option value = "2"> DEBITO <option>
                    <option valur = "3"> CREDITO <option>
                </select>
            <h4>Forma de entrega<h4>
            <input type = "radio" name = "entrega" value = "1">retida<br>
            <input type = "radio" name = "entrega" value = "2">entregar no endereço<br>
            <h4>Evento<h4>
            <input type = "checkbox" name = "vento1" value = "1">Gostaria de participar da Feira dos Doces?<br>
            <input type = "checkbox" name = "vento2" value = "1">Gostaria de participar da competiçoes dos doces?<br>
        </FIeldset>
        <input type="submit" value="Confirmar Pedido"> 
		<input type="reset" value="Cancelar Pedido"> 
    </form>
    
</body>
</html>