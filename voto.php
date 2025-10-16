
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>voto</title>
  <link rel="stylesheet" href="assets/css/voto.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <img src="assets/images/Everest.jpg" alt="Fondo Everest" class="fondo">

  <audio id="player" controls>
    <source src="assets/images/No Vaseline.mp3" type="audio/mpeg">
    Tu navegador no soporta audio.
  </audio> 

  <div class="container">
    <h1>Candidatos a Personero</h1>

    <div class="candidato">
      <img src="assets/images/images.jpg" alt="Candidato 1">
      <div class="descripcion">
        <h2>Juan Pérez</h2>
        <p>Estudiante del grado 11°. Propone más actividades deportivas y apoyo académico para todos los estudiantes.</p>
        <a href="voto.php?id=1" class="btn-votar">Votar</a>
      </div>
    </div>

    <div class="candidato">
      <img src="assets/images/descarga.png" alt="Candidato 2">
      <div class="descripcion">
        <h2>María Gómez</h2>
        <p>Estudiante del grado 10°. Promete mayor inclusión estudiantil, proyectos culturales y programas de liderazgo.</p>
        <a href="voto.php?id=2" class="btn-votar">Votar</a>
      </div>
    </div>

    <div class="candidato">
      <img src="assets/images/VEGE.jpg" alt="Candidato 3">
      <div class="descripcion">
        <h2>Carlos Ramírez</h2>
        <p>Estudiante del grado 11°. Quiere mejorar la comunicación entre estudiantes y directivas, y fortalecer los comités estudiantiles.</p>
        <a href="voto.php?id=3" class="btn-votar">Votar</a>
      </div>
    </div>
  </div>

  <section class="results-section">
    <h2>Resultado Votos En Vivo</h2>
    <canvas id="resultsChart"></canvas>
    <p>Total de Votos: <span id="totalVotes">0</span></p>
    <div id="detalleResultados" style="display:none;">
      <h3>Detalle de Resultados</h3>
      <p>Candidato 1: <span id="VotesA">0</span> votos (<span id="percentA">0%</span>)</p>
      <p>Candidato 2: <span id="VotesB">0</span> votos (<span id="percentB">0%</span>)</p>
      <p>Candidato 3: <span id="VotesC">0</span> votos (<span id="percentC">0%</span>)</p>
    </div>
    <button id="showResult" onclick="showDetailedResults()">Resultados</button>
    <button id="reset" onclick="resetVotes()">Reiniciar</button>
  </section>

  <!-- 🔹 Mensaje de éxito -->
  <div id="mensajeExito" style="display:none; background-color:#2ecc71; color:white; padding:10px; margin:20px; border-radius:10px; text-align:center;">
    ✅ ¡Voto realizado con éxito!
  </div>

  <!-- 🔹 Mensaje de “ya ha votado” -->
  <div id="mensajeYaVoto" style="display:none; background-color:#e74c3c; color:white; padding:15px; margin:20px; border-radius:10px; text-align:center;">
    ⚠️ Usted ya ha votado.
    <br><br>
    <button id="aceptarBtn" style="padding:8px 16px; background-color:white; color:#e74c3c; border:none; border-radius:8px; cursor:pointer;">Aceptar</button>
  </div>

  <script>
    let votes = [0, 0, 0];

    const ctx = document.getElementById('resultsChart').getContext('2d');
    const resultsChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Juan Pérez', 'María Gómez', 'Carlos Ramírez'],
        datasets: [{
          label: 'Votos',
          data: votes,
          backgroundColor: ['gray', '#e74c3c', '#2ecc71']
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } }
      }
    });

    function showDetailedResults() {
      document.getElementById("detalleResultados").style.display = "block";
      updateResults();
    }

    function resetVotes() {
      votes = [0, 0, 0];
      resultsChart.data.datasets[0].data = votes;
      resultsChart.update();
      updateResults();
    }

    function updateResults() {
      const total = votes.reduce((a, b) => a + b, 0);
      document.getElementById("totalVotes").innerText = total;

      const percent = votes.map(v => total ? ((v / total) * 100).toFixed(1) : 0);

      document.getElementById("VotesA").innerText = votes[0];
      document.getElementById("VotesB").innerText = votes[1];
      document.getElementById("VotesC").innerText = votes[2];

      document.getElementById("percentA").innerText = percent[0] + "%";
      document.getElementById("percentB").innerText = percent[1] + "%";
      document.getElementById("percentC").innerText = percent[2] + "%";
    }

    // 🔹 Mostrar mensajes según el parámetro en la URL
    const params = new URLSearchParams(window.location.search);

    // ✅ Voto exitoso
    if (params.get('exito') === '1') {
      const msg = document.getElementById('mensajeExito');
      msg.style.display = 'block';
      setTimeout(() => msg.style.display = 'none', 4000);
    }

    // ⚠️ Ya votó
    if (params.get('ya_voto') === '1') {
      const msg = document.getElementById('mensajeYaVoto');
      msg.style.display = 'block';
      document.getElementById('aceptarBtn').addEventListener('click', () => {
        window.location.href = "login.php";
      });
    }
  </script>
</body>
</html>
