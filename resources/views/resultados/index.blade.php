@extends('layouts.user')

@section('content')
<h1 class="text-center mb-4" style="color: #333; font-family: 'Arial', sans-serif; font-size: 2.5rem;">
    Resultados de Votos
</h1>

<div class="container">
    <!-- Botón de actualizar -->
    <div class="row mb-4">
        <div class="col text-center">
            <button id="actualizarBtn" class="btn btn-primary btn-lg">
                🔄 Actualizar ahora
            </button>
        </div>
    </div>

    <div class="row justify-content-center">
        <!-- Gráfico -->
        <div class="col-md-6 mb-4">
            <canvas id="votosChart" width="400" height="400"></canvas>
        </div>

        <!-- Lista de porcentajes -->
        <div class="col-md-4">
            <h3 class="mb-3">Porcentajes (%)</h3>
            <ul id="resultadosList" class="list-group shadow-sm"></ul>

            <h3 class="mt-4 mb-3">Valores reales</h3>
            <ul id="valoresList" class="list-group shadow-sm"></ul>

            <h3 class="mt-4 text-center text-success" id="totalVotos"></h3>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let chart;

        async function cargarDatos() {
            try {
                const response = await fetch('/admin/resultados-json', { cache: 'no-store' });
                const json = await response.json();

                const porcentajes = json.porcentajes;
                const valores = json.valores;
                const total = json.total;

                const labels = Object.keys(porcentajes);
                const porcentajesArray = Object.values(porcentajes);
                const valoresArray = Object.values(valores);

                // Lista de porcentajes
                const resultadosList = document.getElementById('resultadosList');
                resultadosList.innerHTML = '';
                labels.forEach((label, i) => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-center';
                    li.innerHTML = `<strong>${label}</strong> <span>${porcentajesArray[i]}%</span>`;
                    resultadosList.appendChild(li);
                });

                // Lista de valores reales
                const valoresList = document.getElementById('valoresList');
                valoresList.innerHTML = '';
                labels.forEach((label, i) => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-center';
                    li.innerHTML = `<strong>${label}</strong> <span>${valoresArray[i]} votos</span>`;
                    valoresList.appendChild(li);
                });

                // Total de votos
                document.getElementById('totalVotos').innerText = `🧾 Total de votos: ${total}`;

                // Crear o actualizar gráfico
                const ctx = document.getElementById('votosChart').getContext('2d');

                if (chart) {
                    chart.data.labels = labels;
                    chart.data.datasets[0].data = porcentajesArray;
                    chart.update();
                } else {
                    chart = new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Porcentaje de Votos',
                                data: porcentajesArray,
                                backgroundColor: [
                                    'rgba(75, 192, 192, 0.6)',
                                    'rgba(255, 99, 132, 0.6)',
                                    'rgba(255, 206, 86, 0.6)',
                                    'rgba(153, 102, 255, 0.6)'
                                ],
                                borderColor: [
                                    'rgba(75, 192, 192, 1)',
                                    'rgba(255, 99, 132, 1)',
                                    'rgba(255, 206, 86, 1)',
                                    'rgba(153, 102, 255, 1)'
                                ],
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        font: {
                                            size: 14,
                                            weight: 'bold'
                                        }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function (context) {
                                            return `${context.label}: ${context.parsed}%`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

            } catch (error) {
                console.error('Error al cargar los datos:', error);
            }
        }

        // Evento del botón
        document.getElementById('actualizarBtn').addEventListener('click', cargarDatos);

        // Carga inicial
        cargarDatos();

        // Actualización automática cada 5 segundos
        setInterval(cargarDatos, 5000);
    });
</script>

<script>
document.addEventListener('hidden.bs.modal', function (event) {
    if (event.target.id.startsWith('editModal')) {
        if (typeof cargarDatos === 'function') {
            cargarDatos();
        }
    }
});
</script>

@endsection
