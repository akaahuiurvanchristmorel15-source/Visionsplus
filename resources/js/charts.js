window.initDashboardCharts = async function() {
    const ctxSuccess = document.getElementById('chartSuccessRate');
    const ctxMultipliers = document.getElementById('chartMultipliers');
    
    if (!ctxSuccess || !ctxMultipliers) return;

    try {
        // Extraction des données agrégées depuis l'API de statistiques
        let response = await fetch('/api/stats/summary?period=all', {
            headers: window.MinesAPI.getHeaders()
        });
        let res = await response.json();
        
        if (!res.success) return;
        const rawData = res.data;

        // Configurations communes de style Cyber Terminal
        const gridStyle = { color: 'rgba(255, 255, 255, 0.03)', drawBorder: false };
        const fontStyle = { family: 'Audiowide', size: 10, color: '#64748b' };

        // 📊 GRAPHIC 1 : ÉVOLUTION DU SCORE DE CONFIANCE / TAUX DE RÉUSSITE (LINE)
        new Chart(ctxSuccess, {
            type: 'line',
            data: {
                labels: rawData.timeline_labels || ['P-5', 'P-4', 'P-3', 'P-2', 'P-1', 'Actuel'],
                datasets: [{
                    label: 'Score de confiance global (%)',
                    data: rawData.confidence_history || [65, 72, 68, 84, 79, 82.5],
                    borderColor: '#06b6d4',
                    backgroundColor: 'rgba(6, 182, 212, 0.05)',
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2,
                    pointBackgroundColor: '#06b6d4',
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: gridStyle, ticks: { color: '#64748b', font: fontStyle } },
                    y: { min: 0, max: 100, grid: gridStyle, ticks: { color: '#64748b', font: fontStyle } }
                }
            }
        });

        // 📊 GRAPHIC 2 : MULTIPLICATEURS MOYENS ATTEINTS PAR CONFIGURATION DE MINES (BAR)
        new Chart(ctxMultipliers, {
            type: 'bar',
            data: {
                labels: ['1 Mine', '2 Mines', '3 Mines', '5 Mines', '10 Mines'],
                datasets: [{
                    label: 'Multiplicateur Moyen',
                    data: rawData.avg_multipliers || [1.18, 1.45, 2.10, 4.80, 18.50],
                    backgroundColor: function(context) {
                        const chart = context.chart;
                        const {ctx, chartArea} = chart;
                        if (!chartArea) return null;
                        
                        // Création d'un dégradé vertical Premium Violet -> Rose
                        const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                        gradient.addColorStop(0, '#a855f7');
                        gradient.addColorStop(1, '#ec4899');
                        return gradient;
                    },
                    borderRadius: 6,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: gridStyle, ticks: { color: '#64748b', font: fontStyle } },
                    y: { grid: gridStyle, ticks: { color: '#64748b', font: fontStyle } }
                }
            }
        });

    } catch (error) {
        console.error("Erreur lors de l'initialisation des graphiques statistiques :", error);
    }
};

// Auto-chargement si l'élément déclencheur est présent sur la vue actuelle
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('chartSuccessRate')) {
        window.initDashboardCharts();
    }
});