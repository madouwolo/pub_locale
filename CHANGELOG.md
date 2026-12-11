# Changelog

## 1.1.0 — 2026-12-11

- Tout se règle dans un seul formulaire : image (aperçu de l'image actuelle, remplacement en une fois), lien, dates, poids, diffusion en ligne / hors ligne. Une bannière se crée donc en une étape. Le cadre « logo » en double est masqué sur sa fiche.
- Une nouvelle image met aussitôt à jour le cache des pages (avant : jusqu'à 10 minutes) ; chaque image a un nom unique, l'ancienne est supprimée.
- Correctif : la feuille de style publique ne s'applique plus à l'espace privé (la fiche d'une bannière était écrasée sur 300 px). Classes publiques renommées `publocale-zone*`.

## 1.0.0 — 2026-12-11

- Première version : objet « bannière » (`spip_publocales`), emplacements nommés déclarés par le pipeline `publocale_emplacements` (en-tête 400×96, entre deux blocs 970×90, colonne 300×250, article 728×90 par défaut), image (logo de la bannière) + lien, dates de début et de fin, poids, statut en ligne / hors ligne, compteur de clics, alternance pondérée en JavaScript compatible avec le cache.
