<?php
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

$GLOBALS[$GLOBALS['idx_lang']] = [
	// Objet
	'titre_menu' => 'Publicités',
	'titre_publocales' => 'Bannières publicitaires',
	'titre_publocale' => 'Bannière',
	'titre_publocale_numero' => 'BANNIÈRE NUMÉRO :',
	'titre_logo_publocale' => 'Image de la bannière',
	'icone_creer_publocale' => 'Nouvelle bannière',
	'icone_modifier_publocale' => 'Modifier la bannière',
	'texte_ajouter_publocale' => 'Ajouter une bannière',
	'texte_creer_associer_publocale' => 'Créer et associer une bannière',
	'info_aucun_publocale' => 'Aucune bannière',
	'info_1_publocale' => 'Une bannière',
	'info_nb_publocales' => '@nb@ bannières',
	'texte_changer_statut' => 'Cette bannière est :',
	'statut_prepa' => 'hors ligne',
	'statut_publie' => 'en ligne',
	'explication_page' => 'Bannières diffusées par le site lui-même, sans régie externe. Une bannière s’affiche si elle est « en ligne », a une image et se trouve dans sa période de diffusion. Plusieurs bannières d’un même emplacement alternent, selon leur poids.',
	'explication_image_apres' => 'Après l’enregistrement, déposez l’image dans le cadre « Image de la bannière » de sa fiche, puis passez-la « en ligne ».',
	'titre_emplacements' => 'Emplacements',

	// Champs
	'champ_titre' => 'Nom de la bannière',
	'champ_titre_explication' => 'Pour vous retrouver (annonceur, campagne). Sert de texte de remplacement si le suivant est vide.',
	'champ_emplacement' => 'Emplacement',
	'champ_url' => 'Lien',
	'champ_url_explication' => 'Adresse ouverte au clic (https://…). Vide : bannière sans lien.',
	'champ_texte_alt' => 'Texte de remplacement',
	'champ_texte_alt_explication' => 'Ce que dit l’image, pour les lecteurs d’écran.',
	'champ_date_debut' => 'Début de diffusion',
	'champ_date_debut_explication' => 'Vide : dès la mise en ligne.',
	'champ_date_fin' => 'Fin de diffusion (incluse)',
	'champ_date_fin_explication' => 'Vide : sans fin.',
	'champ_poids' => 'Poids',
	'champ_poids_explication' => 'De 1 à 100. Une bannière de poids 2 sort deux fois plus souvent qu’une bannière de poids 1 au même emplacement.',
	'champ_image' => 'Image',
	'choisir' => '— choisir —',
	'colonne_periode' => 'Période',
	'colonne_poids' => 'Poids',
	'colonne_clics' => 'Clics',
	'colonne_nom' => 'Nom technique',
	'colonne_format' => 'Format',
	'colonne_actives' => 'Bannières diffusées',
	'sans_limite' => 'sans limite',
	'info_sans_image' => 'Pas encore d’image : la bannière ne s’affiche pas.',
	'info_sans_lien' => 'Sans lien',
	'etat_en_cours' => 'en diffusion',
	'etat_a_venir' => 'à venir',
	'etat_terminee' => 'terminée',

	// Emplacements par défaut
	'emplacement_entete' => 'En-tête',
	'emplacement_entre_blocs' => 'Entre deux blocs',
	'emplacement_colonne' => 'Colonne',
	'emplacement_article' => 'Dans l’article',

	// Public
	'mention_publicite' => 'Publicité',

	// Erreurs
	'erreur_emplacement' => 'Emplacement inconnu.',
	'erreur_url' => 'Le lien doit commencer par http:// ou https://.',
	'erreur_date' => 'Date invalide.',
	'erreur_date_fin' => 'La fin doit suivre le début.',
	'erreur_poids' => 'Un nombre entier de 1 à 100.',
];
