<?php
use App\Scoleton\Modele\DataObject\Etudiant;

/** @var Etudiant $etudiant */
/** @var array $notesAgregations */
/** @var array $agregations */
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<body>

<div class="chart-container" style="width: 100%; height: 80vh; display: flex; justify-content: center; align-items: center;">
    <canvas id="progressionChart" style="width: 100%; height: 100%;"></canvas>
</div>

<script>
    const notesAgregation = <?php echo json_encode($notesAgregations); ?>;
    const labels = [1, 2, 3, 4]; // Semestres
    const agregations = <?php echo json_encode($agregations); ?>;

    const ctx = document.getElementById('progressionChart').getContext('2d');
    let progressionChart = null;

    // Fonction pour récupérer les données d'une agrégation spécifique
    function getAgregationData(agregation) {
        return labels.map(semestre => {
            const semestreNotes = notesAgregation[semestre] || {}; // Si le semestre n'existe pas, un objet vide est retourné
            const agregationData = semestreNotes[agregation]; // Récupère la note pour l'agrégation
            return agregationData !== undefined ? agregationData : null; // Si aucune donnée n'est trouvée, renvoie null
        });
    }

    // Créer le graphique initialement
    function createChart() {
        const datasets = agregations.map(agregation => {
            const data = getAgregationData(agregation); // Récupère les données pour l'agrégation
            return {
                label: agregation,
                data: data,
                fill: false,
                borderColor: 'hsl(' + Math.random() * 360 + ', 70%, 50%)', // Couleur aléatoire pour chaque agrégation
                tension: 0.1
            };
        });

        progressionChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels, // Semestres
                datasets: datasets // Ajouter toutes les courbes d'agrégations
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
                }
            }
        });
    }

    // Initialiser le graphique
    createChart();

</script>

</body>
