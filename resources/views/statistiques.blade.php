@extends('layouts.app')

@section('title', 'Statistiques')

@section('content')
<div class="min-h-screen px-6 py-12 bg-gray-900 text-white">

    <h1 class="text-3xl font-semibold mb-8 text-center">Statistiques</h1>

    <!-- STATISTIQUES GÉNÉRALES -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

        <div class="bg-gray-800 p-6 rounded-xl shadow-md text-center">
            <h2 class="text-xl font-semibold mb-2">Nombre d'utilisateurs</h2>
            <p class="text-4xl font-bold text-green-400">{{ $nbUsers }}</p>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl shadow-md text-center">
            <h2 class="text-xl font-semibold mb-2">Nombre d'avis</h2>
            <p class="text-4xl font-bold text-blue-400">{{ $nbAvis }}</p>
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

        <!-- Bar Chart RDV par jour -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-md">
            <h2 class="text-xl mb-4">RDV par jour (mois en cours)</h2>
            <canvas id="rdvParJourChart"></canvas>
        </div>

        <!-- Bar Chart RDV par mois -->
        <div class="bg-gray-800 p-6 rounded-xl shadow-md">
            <h2 class="text-xl mb-4">RDV par mois (année en cours)</h2>
            <canvas id="rdvParMoisChart"></canvas>
        </div>

    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const rdvParJourData = @json($rdvParJour);
    const rdvParMoisData = @json($rdvParMois);

    const colorsJour = Array.from({length: 31}, () => "#ff7a1a"); // 31 jours

    /* === RDV PAR JOUR (axe X = 1 → 31) === */
    const labelsJour = Array.from({ length: 31 }, (_, i) => i + 1);

    const dataJour = labelsJour.map(day => {
        const found = rdvParJourData.find(r => r.day == day);
        return found ? found.total : 0;
    });

    new Chart(document.getElementById('rdvParJourChart'), {
        type: 'bar',
        data: {
            labels: labelsJour,
            datasets: [{
                label: "RDV par jour",
                data: dataJour,
                backgroundColor: colorsJour,
                borderColor: "#ffffff22",
                borderWidth: 1,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: "#fff", stepSize: 1 },
                    grid: { color: "#444" }
                },
                x: {
                    ticks: { color: "#fff" },
                    grid: { display: false }
                }
            },
            plugins: {
                tooltip: {
                    backgroundColor: "#1a1a1d",
                    titleColor: "#ff7a1a",
                    bodyColor: "#fff",
                    borderColor: "#ff7a1a",
                    borderWidth: 1,
                    padding: 10
                }
            }
        }
    });

    /* === RDV PAR MOIS === */
    const moisNoms = [
        "", "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
        "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"
    ];

    const labelsMois = moisNoms.slice(1);

    const dataMois = Array.from({ length: 12 }, (_, i) => {
        const month = i + 1;
        const found = rdvParMoisData.find(r => r.month == month);
        return found ? found.total : 0;
    });

    new Chart(document.getElementById('rdvParMoisChart'), {
        type: 'bar',
        data: {
            labels: labelsMois,
            datasets: [{
                label: "RDV par mois",
                data: dataMois,
                backgroundColor: Array(12).fill("#ff7a1a"),
                borderColor: "#ffffff22",
                borderWidth: 1,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: "#fff", stepSize: 1 },
                    grid: { color: "#444" }
                },
                x: {
                    ticks: { color: "#fff" },
                    grid: { display: false }
                }
            },
            plugins: {
                tooltip: {
                    backgroundColor: "#1a1a1d",
                    titleColor: "#ff7a1a",
                    bodyColor: "#fff",
                    borderColor: "#ff7a1a",
                    borderWidth: 1,
                    padding: 10
                }
            }
        }
    });
</script>

@endsection
