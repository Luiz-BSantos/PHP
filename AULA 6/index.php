<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Sistema de Inscrições - Engenharia Mecânica</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f9; }
    header { background: #333; color: #fff; padding: 20px; text-align: center; }
    main { max-width: 1000px; margin: 20px auto; padding: 20px; background: #fff; border-radius: 6px; }
    h2 { margin-top: 0; }
    .cursos { display: flex; justify-content: space-between; margin-top: 20px; }
    .curso { width: 30%; background: #f1f1f1; padding: 10px; text-align: center; border-radius: 6px; }
    .curso img { max-width: 100%; height: 150px; object-fit: contain; }
    .curso h3 { margin: 10px 0; }
    .btn { display: block; margin: 30px auto 0; padding: 12px 20px; background: #007BFF; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
    .btn:hover { background: #0056b3; }
  </style>
</head>
<body>
  <header>
    <h1>Bem-vindo ao Sistema de Inscrições</h1>
  </header>

  <main>
    <h2>Sobre o curso de Engenharia Mecânica</h2>
    <p>
      O curso de Engenharia Mecânica é projetado para formar profissionais capazes de projetar, desenvolver,
      supervisionar e manter sistemas mecânicos, térmicos e de energia. Com uma metodologia prática e moderna,
      o curso alia teoria sólida com experiências em laboratórios, oficinas e projetos reais.
    </p>
    <p>
      Durante a formação, o aluno terá contato com disciplinas como termodinâmica, resistência dos materiais,
      dinâmica, sistemas de manufatura, automação e robótica. Além disso, desenvolve habilidades em gestão de projetos,
      inovação tecnológica e sustentabilidade, preparando-se para atuar em indústrias automobilísticas, aeronáuticas,
      de energia, metalúrgicas e muitas outras.
    </p>
    <p>
      O curso pode ser realizado de forma presencial, semipresencial ou híbrida, permitindo flexibilidade e
      adequação às diferentes rotinas dos estudantes. Ao final, os formandos recebem diploma reconhecido pelo MEC
      e certificados complementares que fortalecem sua empregabilidade.
    </p>

    <h2>Cursos Populares</h2>
    <div class="cursos">
      <div class="curso">
        <img src="https://cdn-icons-png.flaticon.com/512/2813/2813275.png" alt="Engenharia Mecânica">
        <h3>Engenharia Mecânica</h3>
      </div>
      <div class="curso">
        <img src="https://cdn-icons-png.flaticon.com/512/685/685655.png" alt="Automação Industrial">
        <h3>Automação Industrial</h3>
      </div>
      <div class="curso">
        <img src="https://cdn-icons-png.flaticon.com/512/3659/3659894.png" alt="Materiais e Processos">
        <h3>Materiais e Processos</h3>
      </div>
    </div>

    <button onclick="location.href='tela1.php'">Inscreva-se</button>
  </main>
</body>
</html>
