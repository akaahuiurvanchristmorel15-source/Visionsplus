document.addEventListener('alpine:init', () => {
    Alpine.data('gameEngine', (initialMines = 3) => ({
        sessionId: null,
        numMines: initialMines,
        betAmount: 1000,
        confidence: 0,
        loading: false,
        gameActive: false,
        
        // Structure de la grille 5x5 (25 cases)
        grid: Array.from({ length: 25 }, () => ({ status: 'unrevealed' })),
        
        // Matrice thermique 5x5 par défaut (0% de danger partout au départ)
        predictionMap: Array.from({ length: 5 }, () => Array(5).fill(0)),
        recommendedCells: [],

        init() {
            this.resetGrid();
        },

        // Réinitialisation de l'affichage client
        resetGrid() {
            this.grid = Array.from({ length: 25 }, () => ({ status: 'unrevealed' }));
            this.predictionMap = Array.from({ length: 5 }, () => Array(5).fill(0));
            this.recommendedCells = [];
            this.confidence = 0;
            this.gameActive = false;
            this.sessionId = null;
        },

        // Démarrage d'une nouvelle session d'analyse de pattern via l'API
        async startSession() {
            this.loading = true;
            try {
                let response = await fetch('/api/prediction/start', {
                    method: 'POST',
                    headers: window.MinesAPI.getHeaders(),
                    body: JSON.stringify({
                        num_mines: this.numMines,
                        bet_amount: this.betAmount
                    })
                });
                let res = await response.json();

                if (res.success) {
                    this.sessionId = res.data.session_id || 'session_' + Date.now();
                    this.syncPredictionData(res.data);
                    this.gameActive = true;
                    window.MinesAPI.toast("Noyau probabiliste initialisé avec succès !");
                } else {
                    window.MinesAPI.toast(res.message || "Échec d'initialisation.", true);
                }
            } catch (e) {
                window.MinesAPI.toast("Liaison API interrompue.", true);
            } finally {
                this.loading = false;
            }
        },

        // Clic Gauche : Révélation d'une Étoile
        async revealCell(row, col) {
            if (!this.gameActive || this.loading) return;
            const index = (row - 1) * 5 + (col - 1);
            if (this.grid[index].status !== 'unrevealed') return;

            this.loading = true;
            try {
                let response = await fetch('/api/prediction/reveal', {
                    method: 'POST',
                    headers: window.MinesAPI.getHeaders(),
                    body: JSON.stringify({
                        session_id: this.sessionId,
                        row: row,
                        col: col
                    })
                });
                let res = await response.json();

                if (res.success) {
                    // Si l'API retourne que la case contenait une mine, fin de partie
                    if (res.data.hit_mine) {
                        this.grid[index].status = 'mine';
                        this.gameActive = false;
                        window.MinesAPI.toast("Alerte : Détonation de mine enregistrée.", true);
                    } else {
                        this.grid[index].status = 'star';
                    }
                    this.syncPredictionData(res.data);
                }
            } catch (e) {
                window.MinesAPI.toast("Erreur de synchronisation du vecteur.", true);
            } finally {
                this.loading = false;
            }
        },

        // Clic Droit : Marquage manuel d'une mine confirmée
        async markMine(row, col) {
            if (!this.gameActive || this.loading) return;
            const index = (row - 1) * 5 + (col - 1);
            if (this.grid[index].status !== 'unrevealed') return;

            this.loading = true;
            try {
                let response = await fetch('/api/prediction/mine', {
                    method: 'POST',
                    headers: window.MinesAPI.getHeaders(),
                    body: JSON.stringify({
                        session_id: this.sessionId,
                        row: row,
                        col: col
                    })
                });
                let res = await response.json();

                if (res.success) {
                    this.grid[index].status = 'mine';
                    this.syncPredictionData(res.data);
                    window.MinesAPI.toast(`Coordonnée L${row}C${col} isolée comme mine.`);
                }
            } catch (e) {
                window.MinesAPI.toast("Erreur lors du marquage de la mine.", true);
            } finally {
                this.loading = false;
            }
        },

        // Traitement et injection des données matricielles bayésiennes transmises par le serveur
        syncPredictionData(data) {
            if (!data) return;
            if (data.prediction_map) this.predictionMap = data.prediction_map;
            if (data.recommended_cells) this.recommendedCells = data.recommended_cells;
            if (data.confidence) this.confidence = parseFloat(data.confidence);
        }
    }));
});