@extends('layouts.app')

@section('content')
<style>
    .credits-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .credits-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .credits-header h1 {
        font-size: 32px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 10px;
    }

    .credits-header p {
        font-size: 15px;
        color: #7b8899;
    }

    .current-balance {
        background: linear-gradient(135deg, #0071f2 0%, #0051cc 100%);
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 40px;
        text-align: center;
        border: 1px solid rgba(0, 113, 242, 0.3);
    }

    .current-balance .label {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.7);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .current-balance .amount {
        font-size: 48px;
        font-weight: 700;
        color: #fff;
    }

    .packs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .pack-card {
        background: #11161d;
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .pack-card:hover {
        border-color: #0071f2;
        background: #161c24;
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 113, 242, 0.2);
    }

    .pack-card.popular {
        border: 2px solid #0071f2;
        background: #0a0f1a;
        transform: scale(1.05);
    }

    .popular-badge {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(135deg, #0071f2 0%, #0051cc 100%);
        color: #fff;
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .pack-credits {
        font-size: 36px;
        font-weight: 700;
        color: #0071f2;
        margin-bottom: 8px;
    }

    .pack-credits small {
        display: block;
        font-size: 12px;
        color: #7b8899;
        font-weight: 400;
        margin-top: 4px;
    }

    .pack-bonus {
        background: rgba(0, 113, 242, 0.1);
        border: 1px solid rgba(0, 113, 242, 0.2);
        border-radius: 8px;
        padding: 8px 12px;
        margin: 12px 0;
        font-size: 12px;
        color: #3b92ff;
    }

    .pack-price {
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        margin: 16px 0;
    }

    .pack-price small {
        display: block;
        font-size: 11px;
        color: #7b8899;
    }

    .pack-btn {
        width: 100%;
        background: #0071f2;
        border: none;
        color: #fff;
        padding: 12px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.2s;
        margin-top: 12px;
    }

    .pack-btn:hover {
        background: #0051cc;
    }

    .pack-card.popular .pack-btn {
        background: linear-gradient(135deg, #0071f2 0%, #0051cc 100%);
    }

    .pack-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 113, 242, 0.4);
    }

    @media (max-width: 768px) {
        .credits-header h1 {
            font-size: 24px;
        }

        .current-balance .amount {
            font-size: 36px;
        }

        .packs-grid {
            grid-template-columns: 1fr;
        }

        .pack-card.popular {
            transform: scale(1);
        }
    }
</style>

<div class="credits-container">
    <div class="credits-header">
        <h1>💎 Acheter des Crédits</h1>
        <p>Achetez des crédits pour analyser les grilles de mines avec l'IA</p>
    </div>

    <div class="current-balance">
        <div class="label">Vos crédits disponibles</div>
        <div class="amount" id="current-credits">{{ auth()->user()->credits }}</div>
    </div>

    <div class="packs-grid">
        @foreach($packs as $index => $pack)
            <div class="pack-card {{ $index === 2 ? 'popular' : '' }}" data-pack-index="{{ $index }}">
                @if($index === 2)
                    <div class="popular-badge">⭐ Recommandé</div>
                @endif
                
                <div class="pack-credits">
                    {{ $pack['credits'] }}
                    @if($pack['bonus'] > 0)
                        <small>+ {{ $pack['bonus'] }} bonus</small>
                    @endif
                </div>

                @if($pack['bonus'] > 0)
                    <div class="pack-bonus">
                        Vous économisez {{ number_format($pack['bonus'] * ($pack['price'] / $pack['credits']), 2) }} {{ $pack['currency'] }}
                    </div>
                @endif

                <div class="pack-price">
                    {{ number_format($pack['price'], 0, ',', ' ') }} {{ $pack['currency'] }}
                </div>

                @php
                    $message = "Bonjour, je souhaite acheter le pack:\n- Crédits: " . $pack['credits'] . "\n- Prix: " . number_format($pack['price'], 0, ',', ' ') . " " . $pack['currency'] . "\n- Utilisateur: " . auth()->user()->email;
                    $whatsappUrl = "https://wa.me/225015066374?text=" . urlencode($message);
                @endphp

                <a href="{{ $whatsappUrl }}" target="_blank" class="pack-btn" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    💬 Acheter via WhatsApp
                </a>
            </div>
        @endforeach
    </div>
</div>

<script>
    // Mettre à jour les crédits toutes les 5 secondes
    setInterval(async () => {
        try {
            const response = await fetch('/api/credits');
            const data = await response.json();
            if (data.success) {
                document.getElementById('current-credits').textContent = data.credits;
            }
        } catch (error) {
            console.error('Erreur lors de la mise à jour des crédits');
        }
    }, 5000);
</script>
@endsection
