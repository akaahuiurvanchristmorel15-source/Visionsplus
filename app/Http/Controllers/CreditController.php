<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CreditController extends Controller
{
    // Packs de crédits disponibles
    const CREDIT_PACKS = [
        ['credits' => 30, 'price' => 2000, 'currency' => 'CFA', 'bonus' => 0],
        ['credits' => 65, 'price' => 5000, 'currency' => 'CFA', 'bonus' => 0],
        ['credits' => 100, 'price' => 9200, 'currency' => 'CFA', 'bonus' => 0],
        ['credits' => 200, 'price' => 15000, 'currency' => 'CFA', 'bonus' => 0],
    ];

    /**
     * Afficher les packs de crédits disponibles
     */
    public function showPacks()
    {
        return view('credits.packs', ['packs' => self::CREDIT_PACKS]);
    }

    /**
     * Obtenir les infos de crédits de l'utilisateur
     */
    public function getCredits()
    {
        return response()->json([
            'success' => true,
            'credits' => auth()->user()->credits,
            'total_purchased' => auth()->user()->total_credits_purchased,
        ]);
    }

    /**
     * Simuler l'achat de crédits (en production, intégrer Stripe/PayPal)
     */
    public function buyPack(Request $request)
    {
        $packIndex = $request->input('pack_index');
        
        if (!isset(self::CREDIT_PACKS[$packIndex])) {
            return response()->json([
                'success' => false,
                'message' => 'Pack invalide',
            ], 400);
        }

        $pack = self::CREDIT_PACKS[$packIndex];
        $user = auth()->user();
        
        // En production: traiter le paiement réel
        // Pour la démo: simuler le paiement
        $creditsToAdd = $pack['credits'] + $pack['bonus'];
        
        $user->increment('credits', $creditsToAdd);
        $user->increment('total_credits_purchased', $pack['credits']);

        return response()->json([
            'success' => true,
            'message' => "Vous avez reçu {$creditsToAdd} crédits !",
            'credits' => $user->credits,
            'pack' => $pack,
        ]);
    }

    /**
     * Déduire 1 crédit pour une analyse
     */
    public function useCredit()
    {
        $user = auth()->user();

        if ($user->credits < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Crédits insuffisants. Achetez des crédits pour continuer.',
                'credits' => $user->credits,
            ], 402);
        }

        $user->decrement('credits');

        return response()->json([
            'success' => true,
            'message' => '1 crédit utilisé',
            'credits' => $user->credits,
        ]);
    }
}
