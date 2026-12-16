<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $answers = [
            [
                'Combien de temps faut-il pour recevoir mon site ?',
                'Nous nous engageons à livrer votre site en 48h ouvrées après réception de tous vos éléments (textes, logos, images). Si vous n\'avez pas encore tous les éléments, nous pouvons commencer avec des contenus génériques.',
                'Nous livrons votre site sous 48 h ouvrées après confirmation du paiement et réception de toutes les informations nécessaires.',
            ],
            [
                'Que se passe-t-il si je ne suis pas satisfait ?',
                'Nous fonctionnons avec une garantie satisfaction. Si le premier rendu ne vous convient pas, nous effectuons une passe de corrections incluse. Si cela ne vous convient toujours pas, nous vous remboursons intégralement.',
                'Contactez FRILO si le rendu ne vous convient pas. Les corrections sont traitées selon le périmètre de votre commande. Pour toute annulation ou demande de remboursement, consultez la rubrique « Annulation et remboursement » de nos CGU / CGV.',
            ],
            [
                'Comment puis-je vous transmettre mes contenus ?',
                'Après votre commande, vous recevrez un formulaire détaillé pour nous transmettre tous vos éléments : textes, logo, couleurs, photos. Vous pouvez également nous envoyer tout par e-mail à contact@frilo.com.',
                'Après votre commande, transmettez vos textes, votre logo et vos photos depuis votre espace client. Si vous avez besoin d’aide, écrivez-nous à appfrilo@gmail.com.',
            ],
        ];

        foreach ($answers as [$question, $previous, $answer]) {
            DB::table('faq_items')
                ->where('question', $question)
                ->where('answer', $previous)
                ->whereNull('deleted_at')
                ->update(['answer' => $answer, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        // Garder les coordonnées et les conditions corrigées lors d’un retour arrière.
    }
};
