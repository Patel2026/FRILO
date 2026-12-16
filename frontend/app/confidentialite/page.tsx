import Link from 'next/link';
import { LegalPage, LegalSection } from '@/components/legal/LegalPage';
import { legalIdentity } from '@/lib/legalIdentity';
import { publicMetadata } from '@/lib/seo';

export const metadata = publicMetadata({
  title: 'Politique de confidentialité',
  description: 'Découvrez comment FRILO utilise les données de compte, de contact, de commande et de paiement.',
  path: '/confidentialite',
});

export default function ConfidentialitePage() {
  return (
    <LegalPage title="Politique de confidentialité" intro="Cette page explique quelles données FRILO utilise pour répondre à vos demandes et réaliser votre site, et comment exercer vos droits.">
      <LegalSection title="Qui traite vos données ?">
        <p>{legalIdentity.name}, entreprise individuelle exploitant FRILO, est responsable des traitements décrits sur cette page. Son adresse professionnelle est {legalIdentity.address}.</p>
      </LegalSection>
      <LegalSection title="Données utilisées et raisons de leur utilisation">
        <ul className="list-disc space-y-2 pl-6">
          <li><strong>Contact et assistance.</strong> Nous utilisons votre nom, votre adresse e-mail, votre numéro de téléphone si vous le renseignez, ainsi que le sujet et le contenu de votre message pour traiter votre demande.</li>
          <li><strong>Compte client.</strong> Vos informations de compte et les données d’authentification servent à vous identifier, à protéger votre espace et à vous permettre de réinitialiser votre mot de passe.</li>
          <li><strong>Commande et livraison.</strong> Nous utilisons le modèle choisi, vos options, les informations sur votre activité, vos consignes et les contenus que vous nous transmettez pour préparer, livrer et suivre votre site.</li>
          <li><strong>Paiement.</strong> FedaPay traite le paiement sur sa propre interface. FRILO conserve les références, le montant et le statut de la transaction pour confirmer et suivre la commande. La saisie des informations du moyen de paiement se fait chez FedaPay.</li>
          <li><strong>Avis et autres contenus.</strong> Si vous soumettez un avis, FRILO le traite pour le modérer. Un avis approuvé peut être affiché avec le nom et les informations de présentation associés à l’avis.</li>
        </ul>
      </LegalSection>
      <LegalSection title="Qui reçoit ces données ?">
        <p>Les personnes habilitées chez FS Services utilisent les informations nécessaires au support et à la réalisation des commandes. Contabo fournit le serveur qui héberge la plateforme. FedaPay intervient pour le paiement. Gmail sert à l’envoi des e-mails transactionnels et à la réception des messages adressés à FRILO.</p>
        <p>Les démonstrations externes de certains modèles sont chargées depuis les sites de leurs éditeurs. Ces sites reçoivent les informations techniques nécessaires à l’affichage de leur démonstration et appliquent leurs propres règles de confidentialité.</p>
      </LegalSection>
      <LegalSection title="Pendant combien de temps ?">
        <ul className="list-disc space-y-2 pl-6">
          <li><strong>Demandes de contact sans commande.</strong> Durée de référence de 12 mois après le dernier échange lié à la demande.</li>
          <li><strong>Compte client.</strong> Les données utiles au compte sont conservées tant qu’il est ouvert. Après sa fermeture, seuls les éléments encore nécessaires au suivi d’une commande, à une obligation applicable ou à un litige peuvent être conservés.</li>
          <li><strong>Dossiers de commande et échanges de support.</strong> Durée de référence de 3 ans après la fin de la prestation ou du suivi contractuel, selon la date la plus tardive.</li>
          <li><strong>Livres et pièces justificatives comptables.</strong> 10 ans conformément à l’article 24 de l’Acte uniforme OHADA relatif au droit comptable et à l’information financière.</li>
        </ul>
        <p>Une obligation applicable ou un litige peut justifier de conserver les seules données nécessaires au-delà de ces durées. Les durées applicables au navigateur sont décrites dans la <Link href="/cookies" className="font-semibold underline">politique de cookies</Link>.</p>
      </LegalSection>
      <LegalSection title="Comment exercer vos droits ?">
        <p>Pour demander l’accès, la rectification ou l’effacement de vos données, ou faire valoir votre droit d’opposition dans les conditions applicables, écrivez à <a className="font-semibold underline" href={`mailto:${legalIdentity.email}`}>{legalIdentity.email}</a>. Vous pouvez aussi vous adresser à l’Autorité de Protection des Données Personnelles du Bénin si vous estimez que vos droits ne sont pas respectés.</p>
      </LegalSection>
    </LegalPage>
  );
}
