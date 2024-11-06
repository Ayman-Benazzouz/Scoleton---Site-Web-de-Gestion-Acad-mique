<?php
use App\Scoleton\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var array $notesCompetences */
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<body>

<div class="chart-container" style="width: 100%; height: 80vh; display: flex; justify-content: center; align-items: center;">
    <canvas id="progressionChart" style="width: 100%; height: 100%;"></canvas>
</div>

<script>
    const notesCompetences = <?php echo json_encode($notesCompetences); ?>;
    const labels = [1, 2, 3, 4]; // Semestres

    const datasets = [];

    const competences = ['Réaliser', 'Optimiser', 'Administrer', 'Gérer', 'Conduire', 'Collaborer'];

    competences.forEach((competence, index) => {
        const data = labels.map(semestre => {
            const semestreNotes = notesCompetences[semestre] || [];
            const competenceData = semestreNotes.find(note => note.nom === competence);
            return competenceData ? parseFloat(competenceData.note) : null;
        });

        datasets.push({
            label: competence,
            data: data,
            fill: false,
            borderColor: `hsl(${(index * 60) % 360}, 70%, 50%)`,
            tension: 0.1
        });
    });

    const config = {
        type: 'line',
        data: {
            labels: labels,
            datasets: datasets
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    min: 0,
                    max: 20,
                    title: { display: true, text: 'Notes' }
                },
                x: {
                    title: { display: true, text: 'Semestres' },
                }
            },
            plugins: {
                legend: {
                    labels: {
                        usePointStyle: true,
                    },
                    onClick: function(e, legendItem, legend) {
                        const index = legendItem.datasetIndex;
                        const ci = legend.chart;
                        const meta = ci.getDatasetMeta(index);

                        if (meta.hidden === null) {
                            ci.data.datasets.forEach((dataset, i) => {
                                if (i !== index) {
                                    ci.getDatasetMeta(i).hidden = true;
                                }
                            });
                            meta.hidden = false;
                        } else {
                            meta.hidden = null;
                            ci.data.datasets.forEach((dataset, i) => {
                                if (i !== index) {
                                    ci.getDatasetMeta(i).hidden = false;
                                }
                            });
                        }
                        ci.update();
                    }
                }
            }
        }
    };
    new Chart(document.getElementById('progressionChart'), config);
</script>

</body>
