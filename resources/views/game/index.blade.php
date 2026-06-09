@extends('layouts.app')

@section('content')
<style>
    :root {
        --bg: #0b0e11;
        --panel: #11161d;
        --card: #161c24;
        --btn-blue: #0071f2;
        --btn-blue-hover: #1a81f5;
        --cell-bg: rgba(255, 255, 255, 0.03);
        --cell-border: rgba(255, 255, 255, 0.05);
        --cell-hover: rgba(255, 255, 255, 0.07);

        --star-glow: rgba(0, 113, 242, 0.4);
        --bomb-glow: rgba(230, 57, 70, 0.3);

        --t1: #ffffff;
        --t2: #7b8899;
        --t3: #4a5568;
    }

    * {
        box-sizing: border-box;
    }

    body {
        overflow-x: hidden;
    }

    .game-container {
        max-width: 1200px;
        width: 100%;
        margin: 20px auto;
        padding: 0 24px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .main-workspace {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 24px;
        align-items: start;
    }

    .left-panel {
        background: var(--panel);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
        border: 1px solid rgba(255, 255, 255, 0.02);
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .label-row {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--t2);
        font-weight: 500;
    }

    .amount-input-wrapper {
        display: flex;
        background: var(--card);
        border-radius: 8px;
        padding: 6px;
        align-items: center;
        border: 1px solid var(--cell-border);
    }

    .amount-input-wrapper input {
        background: transparent;
        border: none;
        color: #fff;
        font-family: inherit;
        font-size: 15px;
        font-weight: 700;
        padding: 0 10px;
        width: 100%;
        outline: none;
    }

    .step-btn {
        background: transparent;
        border: none;
        color: var(--t2);
        cursor: pointer;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: color 0.2s;
        flex-shrink: 0;
    }

    .step-btn:hover {
        color: #fff;
    }

    .ratio-btns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .ratio-btn {
        background: var(--card);
        border: 1px solid var(--cell-border);
        color: var(--t2);
        padding: 10px 0;
        border-radius: 6px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .ratio-btn:hover {
        color: #fff;
        border-color: rgba(255,255,255,0.1);
    }

    .pari-btn {
        background: var(--btn-blue);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 16px;
        font-family: inherit;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: background 0.2s, transform 0.1s;
    }

    .pari-btn:hover {
        background: var(--btn-blue-hover);
    }

    .pari-btn:active {
        transform: scale(0.98);
    }

    .mines-selector-box {
        background: var(--card);
        border-radius: 8px;
        padding: 4px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 4px;
        border: 1px solid var(--cell-border);
    }

    .mine-opt {
        background: transparent;
        border: none;
        color: var(--t2);
        padding: 10px 0;
        border-radius: 6px;
        cursor: pointer;
        font-family: inherit;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s;
    }

    .mine-opt.active {
        background: #242f3d;
        color: #fff;
    }

    .provably-fair {
        font-size: 11px;
        color: var(--t3);
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 10px;
    }

    .center-view {
        background: var(--panel);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: relative;
        padding: 40px 40px 80px 40px;
        min-height: 480px;
        overflow: hidden;
    }

    .game-board-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 40px;
        width: 100%;
    }

    .side-counter {
        background: rgba(255, 255, 255, 0.01);
        border: 1px solid var(--cell-border);
        border-radius: 12px;
        width: 70px;
        height: 110px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .side-counter svg {
        width: 32px;
        height: 32px;
    }

    .side-counter .count {
        background: rgba(0, 0, 0, 0.4);
        font-size: 12px;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 10px;
        color: #fff;
    }

    .mines-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        background: rgba(0,0,0,0.2);
        padding: 16px;
        border-radius: 16px;
    }

    .cell {
        width: 72px;
        height: 72px;
        background: var(--cell-bg);
        border: 1px solid var(--cell-border);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        transition: all 0.15s ease-in-out;
    }

    .cell:hover {
        background: var(--cell-hover);
        border-color: rgba(255,255,255,0.15);
        transform: translateY(-2px);
    }

    .cell-icon {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cell-icon svg {
        width: 100%;
        height: 100%;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));
    }

    .cell-pct {
        font-size: 11px;
        font-weight: 700;
        margin-top: 4px;
        line-height: 1;
    }

    .cell.safe {
        background: linear-gradient(145deg, #0f2547, #071328);
        border-color: rgba(0, 113, 242, 0.4);
        box-shadow: inset 0 0 12px rgba(0, 113, 242, 0.2);
    }

    .cell.best {
        background: linear-gradient(145deg, #163c73, #0b1f3d);
        border: 2px solid var(--btn-blue);
        box-shadow: 0 0 15px var(--star-glow);
    }

    .cell.risky {
        background: linear-gradient(145deg, #3a1515, #1e0b0b);
        border-color: rgba(230, 57, 70, 0.4);
    }

    .multipliers-bar {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 6px;
    }

    .multipliers-bar::-webkit-scrollbar {
        height: 4px;
    }

    .multipliers-bar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.15);
        border-radius: 10px;
    }

    .mult-badge {
        background: #18202c;
        border: 1px solid var(--cell-border);
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 10px;
        text-align: center;
        white-space: nowrap;
        color: var(--t2);
    }

    .mult-badge span {
        display: block;
        color: #fff;
        font-weight: 700;
        font-size: 12px;
        margin-bottom: 2px;
    }

    .live-bets-panel {
        background: var(--panel);
        border-radius: 12px;
        padding: 20px;
        margin-top: 4px;
        overflow-x: auto;
    }

    .panel-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        gap: 10px;
    }

    .panel-title {
        font-size: 15px;
        font-weight: 700;
    }

    .tabs-area {
        display: flex;
        background: var(--card);
        padding: 4px;
        border-radius: 8px;
        gap: 4px;
        overflow-x: auto;
    }

    .tab-btn {
        background: transparent;
        border: none;
        color: var(--t2);
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 16px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .tab-btn.active {
        background: #242f3d;
        color: #fff;
    }

    .tab-btn.live {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--btn-blue);
    }

    .tab-btn.live .live-dot {
        width: 6px;
        height: 6px;
        background: var(--btn-blue);
        border-radius: 50%;
    }

    .bets-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .bets-table th {
        color: var(--t3);
        font-weight: 600;
        padding: 12px 10px;
        border-bottom: 1px solid var(--cell-border);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .bets-table td {
        padding: 14px 10px;
        color: var(--t2);
        border-bottom: 1px solid rgba(255,255,255,0.02);
    }

    .bets-table tr:hover td {
        background: rgba(255,255,255,0.01);
    }

    /* Spinner Animation */
    .spinner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(11, 14, 17, 0.9);
        border-radius: 12px;
        display: none;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 20px;
        z-index: 100;
    }

    .spinner-overlay.active {
        display: flex;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }
        100% {
            transform: rotate(360deg);
        }
    }

    @keyframes pulse-glow {
        0%, 100% {
            opacity: 0.6;
            filter: drop-shadow(0 0 10px rgba(0, 113, 242, 0.3));
        }
        50% {
            opacity: 1;
            filter: drop-shadow(0 0 20px rgba(0, 113, 242, 0.6));
        }
    }

    .spinner {
        width: 80px;
        height: 80px;
        border: 4px solid rgba(0, 113, 242, 0.2);
        border-top-color: #0071f2;
        border-right-color: #0071f2;
        border-radius: 50%;
        animation: spin 1s linear infinite, pulse-glow 2s ease-in-out infinite;
    }

    .spinner-text {
        font-size: 16px;
        font-weight: 600;
        color: #7b8899;
        text-align: center;
    }

    .spinner-text .dot {
        display: inline-block;
        width: 4px;
        height: 4px;
        background: #0071f2;
        border-radius: 50%;
        margin: 0 3px;
        animation: bounce 1.4s infinite;
    }

    .spinner-text .dot:nth-child(1) {
        animation-delay: -0.32s;
    }

    .spinner-text .dot:nth-child(2) {
        animation-delay: -0.16s;
    }

    @keyframes bounce {
        0%, 80%, 100% {
            opacity: 0.5;
            transform: translateY(0);
        }
        40% {
            opacity: 1;
            transform: translateY(-8px);
        }
    }

    /* =========================
       TABLET
    ========================== */
    @media (max-width: 1100px) {

        .main-workspace {
            grid-template-columns: 1fr;
        }

        .center-view {
            min-height: auto;
        }

        .cell {
            width: 64px;
            height: 64px;
        }
    }

    /* =========================
       MOBILE
    ========================== */
    @media (max-width: 768px) {

        .game-container {
            padding: 0 10px;
        }

        .left-panel,
        .center-view,
        .live-bets-panel {
            padding: 16px;
        }

        .game-board-wrapper {
            flex-direction: column;
            gap: 20px;
        }

        .side-counter {
            width: 100%;
            height: auto;
            flex-direction: row;
            padding: 12px;
            gap: 20px;
        }

        .mines-grid {
            gap: 8px;
            padding: 10px;
        }

        .cell {
            width: 52px;
            height: 52px;
            border-radius: 10px;
        }

        .cell-icon {
            width: 22px;
            height: 22px;
        }

        .cell-pct {
            font-size: 9px;
        }

        .panel-header-row {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* =========================
       SMALL MOBILE
    ========================== */
    @media (max-width: 480px) {

        .game-container {
            padding: 0 6px;
        }

        .left-panel,
        .center-view,
        .live-bets-panel {
            padding: 12px;
        }

        .cell {
            width: 46px;
            height: 46px;
        }

        .cell-icon {
            width: 18px;
            height: 18px;
        }

        .cell-pct {
            font-size: 8px;
        }

        .side-counter svg {
            width: 24px;
            height: 24px;
        }

        .tab-btn {
            font-size: 12px;
            padding: 6px 10px;
        }

        .bets-table th,
        .bets-table td {
            font-size: 11px;
            padding: 10px 8px;
        }
    }
</style>

    <div class="game-container">
        <!-- Top Info Bar: Crédits -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 14px; color: var(--t2); font-weight: 600;">💳 Crédits disponibles:</span>
                <span style="font-size: 20px; font-weight: 700; color: #0071f2;" id="credits-display">{{ auth()->user()->credits }}</span>
            </div>
            <a href="/credits" style="background: #0071f2; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; cursor: pointer; transition: background 0.2s;">
                + Acheter des crédits
            </a>
        </div>

    <div class="game-container" style="margin-top: 0;">
    <div class="main-workspace">
        
        <div class="left-panel">
            <div class="input-group">
                <div class="label-row">
                    <span>Montant du pari</span>
                    <span>9000.00 $</span>
                </div>
                <div class="amount-input-wrapper">
                    <input type="text" value="1000.00" id="bet-amount">
                    <button class="step-btn" id="btn-minus">−</button>
                    <button class="step-btn" id="btn-plus">+</button>
                </div>
            </div>

            <div class="ratio-btns">
                <button class="ratio-btn" id="btn-half">/2</button>
                <button class="ratio-btn" id="btn-double">x2</button>
            </div>

            <div class="input-group">
                <div class="label-row"><span>Nombre de bombes</span></div>
                <div class="mines-selector-box" id="mine-btns">
                    <button class="mine-opt" data-v="2">2</button>
                    <button class="mine-opt active" data-v="3">3</button>
                    <button class="mine-opt" data-v="5">5</button>
                    <button class="mine-opt" data-v="7">7</button>
                </div>
            </div>

            <button class="pari-btn" id="refresh-btn">Analyser</button>

            <div class="provably-fair">🛡️ Provably fair protected</div>
        </div>

        <div class="center-view">
            <div class="spinner-overlay" id="spinner-overlay">
                <div class="spinner"></div>
                <div class="spinner-text">
                    Analyse en cours
                    <span class="dot"></span><span class="dot"></span><span class="dot"></span>
                </div>
            </div>

            <div class="game-board-wrapper">
                <div class="side-counter">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M16 3l3.09 6.26L26 10.27l-5 4.87 1.18 6.88L16 18.77l-6.18 3.25L11 15.14 6 10.27l6.91-1.01L16 3z" fill="#0071f2"/></svg>
                    <div class="count" id="safe-count">22</div>
                </div>

                <div class="mines-grid" id="pred-grid"></div>

                <div class="side-counter">
                    <svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="18" r="8" fill="#e63946"/><line x1="16" y1="10" x2="16" y2="6" stroke="#e63946" stroke-width="2"/></svg>
                    <div class="count" id="bomb-count">3</div>
                </div>
            </div>

            <div class="multipliers-bar" id="mult-bar"></div>
        </div>
    </div>
</div>

<script>
    let numMines = 3, matrix = [], bestCell = null;
    const betInput = document.getElementById('bet-amount');

    const starSVG = isBright => `<svg viewBox="0 0 32 32" fill="none">
        <path d="M16 3l3.09 6.26L26 10.27l-5 4.87 1.18 6.88L16 18.77l-6.18 3.25L11 15.14 6 10.27l6.91-1.01L16 3z"
        fill="${isBright ? '#3b92ff' : '#1c2e4a'}" opacity="0.95"/></svg>`;

    const bombSVG = () => `<svg viewBox="0 0 32 32" fill="none">
        <circle cx="16" cy="18" r="8" fill="#e63946"/>
        <line x1="16" y1="10" x2="16" y2="6" stroke="#e63946" stroke-width="2" stroke-linecap="round"/>
        <circle cx="19" cy="4" r="1" fill="#ffb703"/>
    </svg>`;

    function gen(mines) {
        const base = (25 - mines) / 25;
        return Array.from({ length: 25 }, (_, i) => {
            const r = Math.floor(i / 5) + 1, c = (i % 5) + 1;
            const jitter = (Math.random() - 0.5) * 0.4;
            const d = Math.abs(r - 3) + Math.abs(c - 3);
            const prob = Math.min(0.98, Math.max(0.02, base + jitter + (d <= 1 ? 0.08 : d >= 4 ? -0.06 : 0)));
            return { r, c, prob };
        });
    }

    function renderGrid() {
        const el = document.getElementById('pred-grid');
        el.innerHTML = '';
        matrix.forEach(cell => {
            const pct = Math.round(cell.prob * 100);
            const isBest = bestCell && bestCell.r === cell.r && bestCell.c === cell.c;
            const div = document.createElement('div');
            div.className = 'cell';

            let icon, color;
            if (isBest) {
                icon = starSVG(true); div.classList.add('best'); color = '#3b92ff';
            } else if (pct >= 75) {
                icon = starSVG(true); div.classList.add('safe'); color = '#2463b7';
            } else if (pct < 30) {
                icon = bombSVG(); div.classList.add('risky'); color = '#e63946';
            } else {
                icon = starSVG(false); color = '#4a5568';
            }

            div.innerHTML = `<div class="cell-icon">${icon}</div><span class="cell-pct" style="color:${color}">${pct}%</span>`;
            el.appendChild(div);
        });
    }

    function renderMultipliers() {
        const bar = document.getElementById('mult-bar');
        bar.innerHTML = '';
        let currentMult = 1.00;
        for (let i = 1; i <= 11; i++) {
            currentMult *= (25 - i + 1) / (25 - i + 1 - numMines);
            const box = document.createElement('div');
            box.className = 'mult-badge';
            box.innerHTML = `<span>${i}★</span>x${currentMult.toFixed(2)}`;
            bar.appendChild(box);
        }
    }

    function refresh() {
        matrix = gen(numMines);
        bestCell = [...matrix].sort((a,b) => b.prob - a.prob)[0];
        document.getElementById('bomb-count').textContent = numMines;
        document.getElementById('safe-count').textContent = 25 - numMines;
        renderGrid();
        renderMultipliers();
    }

    // Handlers
    document.getElementById('btn-plus').addEventListener('click', () => {
        let val = parseFloat(betInput.value) || 0;
        betInput.value = (val + 100).toFixed(2);
    });
    document.getElementById('btn-minus').addEventListener('click', () => {
        let val = parseFloat(betInput.value) || 0;
        if(val >= 100) betInput.value = (val - 100).toFixed(2);
    });
    document.getElementById('btn-half').addEventListener('click', () => {
        let val = parseFloat(betInput.value) || 0;
        betInput.value = (val / 2).toFixed(2);
    });
    document.getElementById('btn-double').addEventListener('click', () => {
        let val = parseFloat(betInput.value) || 0;
        betInput.value = (val * 2).toFixed(2);
    });

    document.getElementById('mine-btns').querySelectorAll('.mine-opt').forEach(b => {
        b.addEventListener('click', () => {
            document.querySelectorAll('.mine-opt').forEach(x => x.classList.remove('active'));
            b.classList.add('active');
            numMines = parseInt(b.dataset.v);
            refresh();
        });
    });

    document.getElementById('refresh-btn').addEventListener('click', async () => {
        // Vérifier les crédits avant d'analyser
        try {
            const response = await fetch('/api/credits/use', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                }
            });

            const data = await response.json();

            if (!data.success) {
                alert('❌ ' + data.message);
                return;
            }

            // Afficher le spinner
            const spinnerOverlay = document.getElementById('spinner-overlay');
            spinnerOverlay.classList.add('active');

            // Mettre à jour l'affichage des crédits
            document.getElementById('credits-display').textContent = data.credits;
            
            // Simuler le traitement pendant 3 secondes
            await new Promise(resolve => setTimeout(resolve, 3000));
            
            // Générer les résultats
            refresh();

            // Cacher le spinner
            spinnerOverlay.classList.remove('active');
        } catch (error) {
            console.error('Erreur:', error);
            document.getElementById('spinner-overlay').classList.remove('active');
            alert('Erreur lors de l\'analyse');
        }
    });
    refresh();
</script>
@endsection