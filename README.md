# Pub locale : bannières publicitaires gérées par le site (SPIP)

Plugin pour SPIP 4.2 à 4.4, sans dépendance et **sans régie externe** : le site diffuse lui-même ses bannières (annonceurs locaux, autopromotion). Aucun script tiers, aucun cookie.

- **Emplacements nommés**, chacun avec son format : `entete` (400×96), `entre_blocs` (970×90), `colonne` (300×250), `article` (728×90). Un thème en ajoute ou en modifie par le pipeline `publocale_emplacements`.
- **Bannière** : nom, emplacement, image (JPG, PNG, GIF ou WebP, 5 Mo au plus), lien http(s) facultatif, texte de remplacement, dates de début et de fin (facultatives), poids (1 à 100), diffusion en ligne / hors ligne. Tout se règle dans le même formulaire : pour changer une bannière, « Modifier la bannière », choisir la nouvelle image, enregistrer.
- **Alternance** : toutes les bannières actives d'un emplacement sont envoyées ; le script en montre une tirée au sort selon son poids, puis les fait alterner (pause au survol et au focus ; pas d'alternance si le lecteur a demandé de réduire les animations). Sans JavaScript, la première s'affiche.
- **Clics** (seulement pendant la période de diffusion) comptés par `spip.php?action=publocale_clic&id=N`, qui redirige vers le lien enregistré en base (jamais vers une adresse reçue : pas de redirection ouverte). Liens en `rel="sponsored noopener"`.
- **Espace privé** : Édition › Publicités (administrateurs non restreints seulement) : liste, état de diffusion (en diffusion, à venir, terminée), clics, emplacements et nombre de bannières diffusées.

## Installation

1. Copier le dossier dans `plugins/pub_locale/` et activer « Pub locale ». La table `spip_publocales` est créée.
2. Placer les emplacements dans les squelettes :

```html
<INCLURE{fond=inclure/publocale, emplacement=entete} />
```

L'inclusion ne produit rien tant qu'aucune bannière n'est en ligne, dans sa période et munie d'une image : on peut la poser partout sans laisser de cadre vide. Pour qu'un thème reste utilisable sans le plugin, l'entourer d'une boucle `CONDITION` :

```html
<BOUCLE_pub(CONDITION){si #PLUGIN{publocale}}><INCLURE{fond=inclure/publocale, emplacement=colonne} /></BOUCLE_pub>
```

## Déclarer ses emplacements

```php
// dans le mes_options.php du thème ou d'un plugin
$GLOBALS['spip_pipeline']['publocale_emplacements'] = ($GLOBALS['spip_pipeline']['publocale_emplacements'] ?? '') . '|mon_theme_emplacements';
function mon_theme_emplacements($e) {
	$e['pied'] = ['libelle' => 'Pied de page', 'largeur' => 728, 'hauteur' => 90, 'rotation' => 12];
	unset($e['article']);
	return $e;
}
```

Nom technique : lettres minuscules, chiffres et `_`. `rotation` : secondes entre deux bannières (0 : pas d'alternance).

## Cache

L'inclusion a son propre cache de 10 minutes : une bannière mise en ligne ou retirée apparaît ou disparaît au plus tard 10 minutes après (une modification faite dans l'espace privé est visible tout de suite). Le tirage au sort se fait dans le navigateur : il fonctionne même quand la page est en cache.

## Licence

GNU GPL v3 (voir `LICENSE`).
