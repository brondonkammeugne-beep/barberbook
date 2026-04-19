<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Coiffeur;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Traite le message de l'utilisateur et retourne une réponse "intelligente"
     */
    public function sendMessage(Request $request)
    {
        $message = strtolower($request->input('message', ''));
        $response = "";
        
        // 1. Détection des intentions principales
        if (Str::contains($message, ['tarif', 'prix', 'combien', 'coût', 'cout'])) {
            $response = $this->getPricingInfo();
        } elseif (Str::contains($message, ['expert', 'coiffeur', 'barbier', 'qui', 'équipe', 'equipe'])) {
            $response = $this->getExpertsInfo();
        } elseif (Str::contains($message, ['soin', 'service', 'proposez', 'faites'])) {
            $response = $this->getServicesOverview();
        } elseif (Str::contains($message, ['rdv', 'rendez-vous', 'réserver', 'reserver', 'prendre'])) {
            $response = "Pour réserver votre séance d'exception, je vous invite à cliquer sur le bouton **'Réserver'** en haut de page ou à choisir un soin directement dans notre catalogue. Souhaitez-vous que je vous liste nos soins phares ?";
        } elseif (Str::contains($message, ['bonjour', 'salut', 'hello', 'hey'])) {
            $response = "Bienvenue dans l'univers de **L'Obsidienne**. Je suis votre concierge virtuel. Comment puis-je parfaire votre expérience aujourd'hui ?";
        } elseif (Str::contains($message, ['merci', 'remercie', 'thx'])) {
            $response = "C'est un honneur de vous servir. L'excellence est notre seule norme. Avez-vous d'autres questions sur nos rituels de soin ?";
        } else {
            $response = "Je ne suis pas certain de saisir votre requête, mais je suis là pour vous aider. Je peux vous parler de nos **soins**, de nos **tarifs** ou de nos **experts**. Que préférez-vous ?";
        }

        return response()->json([
            'answer' => $response,
            'agent' => 'Le Concierge'
        ]);
    }

    /**
     * Retourne les tarifs des services
     */
    private function getPricingInfo()
    {
        $services = Service::all();
        if ($services->isEmpty()) return "Nos tarifs sont actuellement en cours de mise à jour pour vous offrir le meilleur de l'excellence.";

        $text = "Voici nos rituels de soin et leurs tarifs exclusifs :<br/><ul class='mt-2 space-y-1'>";
        foreach ($services as $service) {
            $text .= "<li>• **{$service->name}** : " . number_format($service->price, 0, ',', ' ') . " CFA</li>";
        }
        $text .= "</ul>";
        return $text;
    }

    /**
     * Retourne les informations sur les experts
     */
    private function getExpertsInfo()
    {
        $experts = Coiffeur::where('is_active', true)->get();
        if ($experts->isEmpty()) return "Nos maîtres artisans se préparent pour vous accueillir très prochainement.";

        $text = "L'excellence passe par nos mains expertes. Voici nos maîtres actuellement en salon :<br/><ul class='mt-2 space-y-1'>";
        foreach ($experts as $expert) {
            $text .= "<li>• **{$expert->name}** (" . ($expert->specialty ?? 'Maître Barbier') . ")</li>";
        }
        $text .= "</ul>";
        return $text;
    }

    /**
     * Retourne un aperçu des services
     */
    private function getServicesOverview()
    {
        $services = Service::limit(3)->get();
        if ($services->isEmpty()) return "Nous proposons une gamme complète de soins pour l'homme moderne. Consultez notre menu de services pour plus de détails.";

        $text = "Nous cultivons l'art du soin masculin. Nos rituels incluent :<br/><ul class='mt-2 space-y-1'>";
        foreach ($services as $service) {
            $text .= "<li>• **{$service->name}** ({$service->duration_minutes} min)</li>";
        }
        $text .= "</ul><br/>Consultez la section **'Nos Services'** pour découvrir l'intégralité de notre carte.";
        return $text;
    }
}
