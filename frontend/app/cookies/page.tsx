import Link from 'next/link';
import { LegalPage, LegalSection } from '@/components/legal/LegalPage';
import { publicMetadata } from '@/lib/seo';
import { CONSENT_RETENTION_DAYS, FUNNEL_RETENTION_DAYS } from '@/lib/cookiePreferences';

export const metadata = publicMetadata({
  title: 'Politique de cookies',
  description: 'Découvrez les cookies et stockages de navigateur utilisés sur FRILO et comment les gérer.',
  path: '/cookies',
});

export default function CookiesPage() {
  return (
    <LegalPage title="Politique de cookies" intro="FRILO utilise le stockage de votre navigateur pour faire fonctionner certaines fonctionnalités, mémoriser vos choix et, si vous l’autorisez, enregistrer des étapes de navigation.">
      <LegalSection title="Ce qui est enregistré sur votre appareil">
        <ul className="list-disc space-y-2 pl-6">
          <li><strong>Connexion et commande.</strong> FRILO stocke un jeton pour maintenir la connexion, un brouillon pour reprendre une commande et des repères pour éviter de soumettre la même commande deux fois. L’administration utilise des cookies de session et de sécurité.</li>
          <li><strong>Choix de navigation.</strong> Le navigateur peut garder vos favoris, les modèles que vous avez ajoutés au comparateur et vos filtres de catalogue. Ces éléments servent aux fonctionnalités que vous utilisez.</li>
          <li><strong>Préférences de confidentialité.</strong> Votre choix est valable {CONSENT_RETENTION_DAYS} jours. Passé ce délai, FRILO vous demande de choisir à nouveau lors de votre prochaine visite.</li>
          <li><strong>Mesure du parcours.</strong> Si vous l’autorisez, FRILO utilise jusqu’à 200 événements datant de moins de {FUNNEL_RETENTION_DAYS} jours. Les événements plus anciens sont écartés lors de la prochaine lecture de ce stockage. Ces événements peuvent inclure la date, la page consultée et une référence de modèle ou de commande.</li>
        </ul>
      </LegalSection>
      <LegalSection title="Gérer ou retirer votre choix">
        <p>Utilisez le bouton <strong>Préférences de cookies</strong> dans le pied de page pour modifier votre choix à tout moment. Le refus de la mesure facultative efface les événements conservés par FRILO dans ce navigateur. Le choix s’applique au navigateur utilisé.</p>
        <p>Vous pouvez aussi effacer les données de frilo.pro dans les paramètres de votre navigateur. Cela peut vous déconnecter et supprimer vos réglages, favoris et brouillons enregistrés sur cet appareil.</p>
      </LegalSection>
      <LegalSection title="Démonstrations et paiement">
        <p>Les démonstrations intégrées depuis des sites externes et les pages de paiement FedaPay peuvent utiliser leurs propres cookies ou stockages. Les préférences FRILO s’appliquent aux outils de FRILO. Le fonctionnement de ces services est décrit dans leurs propres politiques.</p>
        <p>Pour en savoir plus sur vos données et vos droits, consultez la <Link href="/confidentialite" className="font-semibold underline">politique de confidentialité</Link>.</p>
      </LegalSection>
    </LegalPage>
  );
}
