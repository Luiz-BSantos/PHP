<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loja de Camisetas</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    header {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 20px;
    }
    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      padding: 20px;
    }
    .produto {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      text-align: center;
      padding: 15px;
    }
    .produto img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 8px;
    }
    .produto h3 {
      margin: 10px 0 5px;
    }
    .produto p {
      color: #555;
      font-size: 14px;
    }
    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 15px;
      background: #222;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      transition: 0.3s;
    }
    .btn:hover {
      background: #555;
    }
  </style>
</head>
<body>
  <header>
    <h1>LOJA TIJOLADA</h1>
    <p>Confira nossos modelos exclusivos!</p>
  </header>

  <main class="container">
    <div class="produto">
      <img src="MELHOR EX DO MUNDO.png" alt="Camiseta 1">
      <h3>Camiseta melhor ex</h3>
      <p>Confortável e estilosa, ideal para o dia a dia.</p>
      <a href="#" class="btn">Comprar</a>
    </div>

    <div class="produto">
      <img src="EU AMO PAGODE.png" alt="Camiseta 2">
      <h3>Camiseta amo pagode</h3>
      <p>Design moderno com estampa exclusiva.</p>
      <a href="#" class="btn">Comprar</a>
    </div>

    <div class="produto">
      <img src="EU AMO PAGAR IMPOSTO.png" alt="Camiseta 3">
      <h3>Camiseta amo imposto</h3>
      <p>Qualidade superior com tecido macio.</p>
      <a href="#" class="btn">Comprar</a>
    </div>
  </main>
</body>
</html>
