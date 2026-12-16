export const launchOffer = {
  price: 35_000,
  regularPrice: 50_000,
  currency: 'FCFA',
} as const;

const priceLabel = (price: number) => `${price.toLocaleString('fr-FR').replace(/\s/g, ' ')} ${launchOffer.currency}`;

export const launchOfferLabel = `Offre de lancement à ${priceLabel(launchOffer.price)} (tarif normal : ${priceLabel(launchOffer.regularPrice)})`;
export const deliveryPromise = 'Livraison sous 48 h ouvrées après confirmation du paiement et réception de toutes les informations nécessaires.';
