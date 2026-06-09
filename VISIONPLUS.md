# VisionPlus - Système de Prédiction Mines Éducatif

## 📋 Vue d'ensemble

VisionPlus est une **application éducative autonome** dédiée à l'analyse statistique du jeu Mines. Elle utilise des algorithmes avancés (Bayésiens, Markoviens et Heatmaps) pour aider les utilisateurs à **comprendre les probabilités** et les patterns dans ce type de jeu.

⚠️ **IMPORTANT** : Cette application est un **outil pédagogique uniquement**. Elle n'est pas liée à des casinos réels et ne peut pas être utilisée pour la prédiction de jeux d'argent.

---

## 🎮 Fonctionnalités Principales

### 1. **Jeu de Mines Simulé** (5x5 grille)
- Configurable : 1 à 10 mines
- Génération aléatoire complète côté serveur
- Révélation progressive des cases
- Système de multiplicateurs pour les gains simulés

### 2. **Moteur de Prédiction Bayésien**
- Analyse probabiliste en temps réel
- Fusion de 3 algorithmes :
  - **Bayésien (40%)** : Probabilité basée sur les observations
  - **Markov (30%)** : Transitions d'état entre cellules
  - **Heatmap (30%)** : Distribution historique

### 3. **Interface utilisateur**
- Design Néon moderne avec gradient Tailwind
- Affichage live des probabilités sur chaque case
- Score de confiance global
- Recommandations de meilleure cible

### 4. **Historique et Statistiques**
- Suivi des parties jouées
- Taux de réussite
- Heatmap de distribution
- Analyse de performance

---

## 🚀 Installation et Démarrage

### Prérequis
- PHP 8.2+
- Laravel 11+
- Composer
- Node.js & npm (pour Vite)

### Installation
```bash
cd "VisionPlus"
composer install
npm install
```

### Initialisation
```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'app
php artisan key:generate

# Lancer les migrations
php artisan migrate

# Build des assets front-end
npm run build
```

### Lancement
```bash
# Terminal 1 : Serveur Laravel
php artisan serve

# Terminal 2 : Watcher Vite (optionnel pour dev)
npm run dev
```

Accédez à `http://localhost:8000` dans votre navigateur.

---

## 🎯 Comment utiliser VisionPlus

### 1. **Créer un compte**
- Allez à `/register`
- Remplissez le formulaire (nom, email, mot de passe)
- Vous serez redirigé automatiquement au dashboard

### 2. **Jouer une partie**
```
1. Cliquez sur "Jeu" dans la barre latérale
2. Sélectionnez le nombre de mines (1-10)
3. Entrez votre mise (simulation)
4. Cliquez "Lancer la Partie"
```

### 3. **Utiliser les prédictions**
- Les cases sont colorées selon leur probabilité :
  - **Violet** : Meilleure recommandation (marquée d'un point)
  - **Vert** : Probabilité haute (>70%)
  - **Cyan** : Probabilité moyenne (>50%)
  - **Jaune** : Probabilité basse (>25%)
  - **Gris** : Faible probabilité

- Le **Score de Confiance** indique la fiabilité globale
- **Encaissez** pour terminer la partie et simuler un gain

### 4. **Analyser vos statistiques**
- Allez à `/dashboard` pour voir :
  - Nombre de parties jouées
  - Taux de réussite
  - Meilleur multiplicateur
  - Profit total (simulé)

---

## 🔬 Architecture Technique

### Structure du projet
```
app/
├── Http/Controllers/
│   ├── AuthController.php          # Authentification
│   ├── GameController.php          # Gestion du jeu
│   └── PredictionController.php    # Analyse prédictive
├── Models/
│   ├── User.php                    # Utilisateur
│   ├── Game.php                    # Partie
│   ├── GameCell.php                # Cellule du jeu
│   ├── Prediction.php              # Résultat de prédiction
│   └── UserStats.php               # Statistiques utilisateur
├── Services/
│   ├── MinesPredictorService.php  # Orchestration
│   ├── ProbabilityEngine.php      # Calculs Bayésiens/Markov
│   └── PatternAnalyzer.php        # Analyse de patterns
└── Algorithms/
    ├── BayesianCalculator.php     # Théorème de Bayes
    ├── MarkovChain.php             # Chaînes de Markov
    └── HeatmapGenerator.php        # Distribution historique

routes/
├── web.php                         # Routes web (auth, UI)
└── api.php                         # Routes API (jeu, prédiction)

resources/
├── views/
│   ├── auth/                       # Formulaires login/register
│   ├── game/                       # Interface du jeu
│   ├── dashboard/                  # Tableau de bord
│   └── layouts/                    # Layout principal
└── js/
    └── mines-engine.js             # Logique du jeu (Alpine.js)
```

### Flow API
```
POST /api/game/start
  ↓ (crée une partie)
GET /api/game/current
  ↓ (récupère l'état)
POST /api/game/reveal
  ↓ (révèle une case)
POST /api/prediction/analyze (alias: /start)
  ↓ (calcule les probabilités)
GET /api/prediction/heatmap
  ↓ (récupère la distribution)
```

---

## 📊 Algorithmes Expliqués

### 1. **Théorème de Bayes** (40% du poids)
```
P(Mine|Observations) = P(Observations|Mine) × P(Mine) / P(Observations)
```
- Calcule la probabilité d'une mine basée sur l'historique
- Mise à jour progressive après chaque révélation

### 2. **Chaînes de Markov** (30% du poids)
```
P(Prochaine case) = Distribution de transition × État actuel
```
- Analyse les dépendances spatiales entre cellules
- Coefficient de proximité pour les voisins

### 3. **Heatmap Historique** (30% du poids)
```
Probabilité = (Mines trouvées sur cette position) / (Total de parties)
```
- Apprend les patterns spatiaux au fil du temps
- Mise à jour après chaque partie

---

## 🔐 Sécurité

✅ Authentification Laravel (sessions, tokens CSRF)  
✅ Hash des mots de passe (bcrypt)  
✅ Validation côté serveur de toutes les entrées  
✅ Génération aléatoire côté serveur des grilles  
✅ Aucun lien avec des casinos réels  

---

## 📈 Métriques Suivies

Par partie :
- Nombre de mines révélées
- Nombre d'étoiles révélées
- Multiplicateur atteint
- Score de confiance moyen
- Durée de la partie

Globales (par utilisateur) :
- Total de parties
- Taux de réussite
- Meilleure prédiction
- Distribution des mines (heatmap)

---

## 🛠️ Développement

### Lancer les tests
```bash
php artisan test
```

### Générer des données de test
```bash
php artisan tinker
# Puis exécuter des modèles
User::factory()->create()
Game::factory()->create()
```

### Déboguer une requête API
```javascript
// Dans la console du navigateur
fetch('/api/game/current').then(r => r.json()).then(console.log)
```

---

## 📝 Limitations Actuelles

- Grille fixe 5x5 (extensible)
- Multiplicateurs simplifiés (à affiner)
- Pas de d'IA antagoniste
- Statistiques par session (pas de synchronisation multi-appareils)

---

## 🔮 Améliorations Futures

- [ ] Export des données en CSV/JSON
- [ ] Comparaison de stratégies
- [ ] Mode multijoueur (compétitif)
- [ ] Grille variable (3x3 à 10x10)
- [ ] Tutoriel interactif sur les probabilités
- [ ] API GraphQL

---

## 📞 Support

Pour toute question sur le fonctionnement pédagogique :
- Consultez la section "Configuration" du dashboard
- Lisez le modal "Information sur le moteur" (GET /api/prediction/engine-info)
- Analysez le code source dans `app/Algorithms/`

---

## ⚖️ Clause de non-responsabilité

VisionPlus est **uniquement** un outil éducatif d'analyse statistique. Il ne constitue :
- ❌ Un service de jeux d'argent
- ❌ Un outil de prédiction pour les casinos
- ❌ Une source de gains financiers garantis

L'utilisation doit être **strictement limitée** à l'apprentissage des probabilités et de l'analyse statistique.

---

**© 2026 VisionPlus - Outil Éducatif**
