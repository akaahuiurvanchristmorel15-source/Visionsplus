/**
 * Moteur de Jeu Mines - Alpine.js Component
 * Gère l'interface utilisateur, les appels API et les interactions
 */

function minesEngine() {
    return {
        // État du jeu
        gameActive: false,
        gameOver: false,
        won: false,
        grid: [],
        numMines: 3,
        betAmount: 10,
        
        // Statistiques
        revealedStarsCount: 0,
        revealedMinesCount: 0,
        estimatedWinnings: '0.00',
        currentMultiplier: 1,
        confidenceScore: 0,
        loadingPrediction: false,
        
        // Session
        currentGameId: null,
        predictionData: null,
        
        /**
         * Initialise le jeu
         */
        init() {
            this.loadCurrentGame();
        },
        
        /**
         * Charge la partie active existante
         */
        async loadCurrentGame() {
            try {
                const response = await fetch('/api/game/current');
                const data = await response.json();
                
                if (data.success && data.data) {
                    this.currentGameId = data.data.id;
                    this.initializeGrid(data.data);
                    this.gameActive = true;
                    this.loadPrediction();
                }
            } catch (error) {
                console.log('Aucune partie active - prêt à démarrer');
            }
        },
        
        /**
         * Initialise la grille 5x5
         */
        initializeGrid(gameData) {
            this.grid = [];
            for (let r = 1; r <= 5; r++) {
                for (let c = 1; c <= 5; c++) {
                    const cell = gameData.cells?.find(cell => cell.row === r && cell.col === c) || {
                        row: r,
                        col: c,
                        type: null,
                        revealed: false,
                        probability: 0
                    };
                    this.grid.push(cell);
                }
            }
        },
        
        /**
         * Démarre une nouvelle partie
         */
        async startNewGame() {
            this.loadingPrediction = true;
            
            try {
                const response = await fetch('/api/game/start', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        num_mines: this.numMines,
                        bet_amount: this.betAmount,
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.currentGameId = data.data.id;
                    this.numMines = data.data.num_mines;
                    this.initializeGrid(data.data);
                    this.gameActive = true;
                    this.gameOver = false;
                    this.revealedStarsCount = 0;
                    this.revealedMinesCount = 0;
                    
                    // Charger les prédictions
                    setTimeout(() => this.loadPrediction(), 500);
                } else {
                    alert('Erreur: ' + data.message);
                }
            } catch (error) {
                console.error('Erreur lors du démarrage du jeu:', error);
                alert('Erreur lors du démarrage de la partie');
            } finally {
                this.loadingPrediction = false;
            }
        },
        
        /**
         * Charge les prédictions depuis le serveur
         */
        async loadPrediction() {
            if (!this.currentGameId) return;
            
            this.loadingPrediction = true;
            
            try {
                // Récupérer les cellules révélées
                const revealedCells = this.grid
                    .filter(cell => cell.revealed)
                    .map(cell => ({
                        row: cell.row,
                        col: cell.col,
                        type: cell.type
                    }));
                
                const response = await fetch('/api/prediction/analyze', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        game_id: this.currentGameId,
                        num_mines: this.numMines,
                        revealed_cells: revealedCells,
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.predictionData = data.data;
                    this.confidenceScore = Math.round(data.data.confidence_score * 100);
                    
                    // Appliquer les probabilités à la grille
                    if (data.data.prediction_map) {
                        for (let r = 0; r < 5; r++) {
                            for (let c = 0; c < 5; c++) {
                                const cellIndex = r * 5 + c;
                                if (this.grid[cellIndex]) {
                                    this.grid[cellIndex].probability = data.data.prediction_map[r]?.[c] || 0;
                                }
                            }
                        }
                    }
                    
                    this.$nextTick();
                }
            } catch (error) {
                console.error('Erreur lors du chargement de la prédiction:', error);
            } finally {
                this.loadingPrediction = false;
            }
        },
        
        /**
         * Révèle une case
         */
        async revealCell(cell) {
            if (cell.revealed || !this.gameActive) return;
            
            try {
                const response = await fetch('/api/game/reveal', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        game_id: this.currentGameId,
                        row: cell.row,
                        col: cell.col,
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Mettre à jour la cellule révélée
                    const updatedCell = this.grid.find(c => c.row === cell.row && c.col === cell.col);
                    if (updatedCell) {
                        updatedCell.revealed = true;
                        updatedCell.type = data.result.type;
                        
                        if (updatedCell.type === 'star') {
                            this.revealedStarsCount++;
                        } else if (updatedCell.type === 'mine') {
                            this.revealedMinesCount++;
                        }
                    }
                    
                    // Vérifier fin de partie
                    if (data.game_over) {
                        this.gameActive = false;
                        this.gameOver = true;
                        this.won = data.won;
                        this.currentMultiplier = data.multiplier || 1;
                        
                        // Révéler toutes les cases si mine touchée
                        if (!this.won && data.all_cells) {
                            data.all_cells.forEach(revealedCell => {
                                const gridCell = this.grid.find(c => c.row === revealedCell.row && c.col === revealedCell.col);
                                if (gridCell) {
                                    gridCell.revealed = true;
                                    gridCell.type = revealedCell.type;
                                }
                            });
                        }
                    }
                    
                    // Recharger les prédictions
                    this.loadPrediction();
                    this.updateEstimatedWinnings();
                }
            } catch (error) {
                console.error('Erreur lors de la révélation:', error);
            }
        },
        
        /**
         * Encaisse les gains
         */
        async cashoutGame() {
            if (this.revealedStarsCount === 0) return;
            
            try {
                const response = await fetch('/api/game/cashout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        game_id: this.currentGameId,
                    }),
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.gameActive = false;
                    this.gameOver = true;
                    this.won = true;
                    this.currentMultiplier = data.multiplier;
                    this.estimatedWinnings = data.winnings.toFixed(2);
                }
            } catch (error) {
                console.error('Erreur lors de l\'encaissement:', error);
                alert('Erreur lors de l\'encaissement');
            }
        },
        
        /**
         * Marque une mine manuellement (clic droit)
         */
        markMineManual(cell) {
            // À implémenter : permettre au joueur de marquer manuellement les mines
            console.log('Mine marquée manuellement:', cell.row, cell.col);
        },
        
        /**
         * Met à jour les gains estimés
         */
        updateEstimatedWinnings() {
            if (this.revealedStarsCount === 0) {
                this.estimatedWinnings = '0.00';
                return;
            }
            
            // Calculer le multiplicateur basé sur le nombre de mines et d'étoiles révélées
            const multiplier = this.calculateMultiplier();
            const winnings = (this.betAmount * multiplier).toFixed(2);
            this.estimatedWinnings = winnings;
            this.currentMultiplier = multiplier;
        },
        
        /**
         * Calcule le multiplicateur
         */
        calculateMultiplier() {
            if (this.revealedStarsCount === 0) return 1;
            
            // Formule simple : chaque étoile augmente le multiplicateur
            // Plus il y a de mines, plus le multiplicateur augmente rapidement
            const baseMultiplier = 1 + (this.revealedStarsCount * 0.5);
            const riskFactor = (this.numMines / 25) * 2;
            
            return parseFloat((baseMultiplier * (1 + riskFactor)).toFixed(2));
        },
        
        /**
         * Retourne les classes CSS pour une cellule
         */
        getCellClasses(cell) {
            let classes = 'transition-all duration-300 ';
            
            if (!cell.revealed) {
                // Cellule non révélée
                let probClass = 'border-slate-700 bg-gradient-to-br from-slate-900 to-slate-950 hover:border-slate-600 text-slate-300';
                
                if (this.isBestPrediction(cell)) {
                    probClass = 'border-purple-500/50 bg-gradient-to-br from-purple-950/50 to-purple-950/30 hover:border-purple-400 shadow-lg shadow-purple-500/10 text-purple-300';
                } else if (cell.probability > 0.7) {
                    probClass = 'border-emerald-500/40 bg-gradient-to-br from-emerald-950/40 to-emerald-950/20 hover:border-emerald-400 text-emerald-300';
                } else if (cell.probability > 0.5) {
                    probClass = 'border-cyan-500/30 bg-gradient-to-br from-cyan-950/30 to-cyan-950/10 hover:border-cyan-400 text-cyan-300';
                } else if (cell.probability > 0.3) {
                    probClass = 'border-yellow-500/20 bg-gradient-to-br from-yellow-950/20 to-yellow-950/10 hover:border-yellow-400 text-yellow-300';
                }
                
                return classes + probClass;
            } else if (cell.type === 'star') {
                return classes + 'border-emerald-500/30 bg-emerald-950/20';
            } else if (cell.type === 'mine') {
                return classes + 'border-rose-500/30 bg-rose-950/30';
            }
            
            return classes + 'border-slate-700 bg-slate-950';
        },
        
        /**
         * Retourne la couleur basée sur la probabilité
         */
        getProbabilityColor(probability) {
            if (probability > 0.7) return 'text-emerald-400';
            if (probability > 0.5) return 'text-cyan-400';
            if (probability > 0.3) return 'text-yellow-400';
            return 'text-slate-500';
        },
        
        /**
         * Vérifie si c'est la meilleure prédiction
         */
        isBestPrediction(cell) {
            if (!this.predictionData || !this.predictionData.best_cell) return false;
            return this.predictionData.best_cell.row === cell.row && 
                   this.predictionData.best_cell.col === cell.col;
        },
    };
}

// Initialiser Alpine.js après le chargement du DOM
document.addEventListener('DOMContentLoaded', () => {
    // Alpine.js gère l'initialisation automatiquement
});
