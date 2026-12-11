<?php
/**
 * Fonctions et filtres de Pub locale.
 */
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

/**
 * Emplacements disponibles : nom => [libelle, largeur, hauteur, rotation (secondes)].
 * Un thème ou un plugin les complète ou les modifie par le pipeline « publocale_emplacements ».
 *
 * @return array
 */
function publocale_emplacements() {
	static $emplacements = null;
	if ($emplacements === null) {
		$defaut = [
			'entete' => ['libelle' => _T('publocale:emplacement_entete'), 'largeur' => 400, 'hauteur' => 96, 'rotation' => 8],
			'entre_blocs' => ['libelle' => _T('publocale:emplacement_entre_blocs'), 'largeur' => 970, 'hauteur' => 90, 'rotation' => 8],
			'colonne' => ['libelle' => _T('publocale:emplacement_colonne'), 'largeur' => 300, 'hauteur' => 250, 'rotation' => 10],
			'article' => ['libelle' => _T('publocale:emplacement_article'), 'largeur' => 728, 'hauteur' => 90, 'rotation' => 10],
		];
		$emplacements = pipeline('publocale_emplacements', $defaut);
		foreach ($emplacements as $nom => $e) {
			if (!preg_match('/^[a-z][a-z0-9_]{1,49}$/', (string) $nom)) {
				unset($emplacements[$nom]);
				continue;
			}
			$emplacements[$nom] = [
				'libelle' => (string) ($e['libelle'] ?? $nom),
				'largeur' => max(10, (int) ($e['largeur'] ?? 300)),
				'hauteur' => max(10, (int) ($e['hauteur'] ?? 250)),
				'rotation' => max(0, (int) ($e['rotation'] ?? 8)),
			];
		}
	}
	return $emplacements;
}

/**
 * Description d'un emplacement (tableau vide s'il n'existe pas). Filtre : [(#ENV{emplacement}|publocale_emplacement)]
 */
function publocale_emplacement($nom) {
	$e = publocale_emplacements();
	return $e[(string) $nom] ?? [];
}

/** Libellé d'un emplacement, pour l'espace privé. */
function publocale_libelle_emplacement($nom) {
	$e = publocale_emplacement($nom);
	return $e ? $e['libelle'] . ' (' . $e['largeur'] . '×' . $e['hauteur'] . ')' : (string) $nom;
}

/**
 * Bannières publiées et en cours de diffusion pour un emplacement (heure du serveur).
 * Une date de début ou de fin à zéro signifie « sans limite ».
 *
 * @return int[]
 */
function publocale_actives($emplacement) {
	$emplacement = (string) $emplacement;
	if (!publocale_emplacement($emplacement)) {
		return [0];
	}
	include_spip('base/abstract_sql');
	$maintenant = sql_quote(date('Y-m-d H:i:s'));
	$zero = sql_quote('0000-00-00 00:00:00');
	$ids = array_map('intval', array_column(sql_allfetsel(
		'id_publocale',
		'spip_publocales',
		[
			"statut='publie'",
			'emplacement=' . sql_quote($emplacement),
			"(date_debut=$zero OR date_debut<=$maintenant)",
			"(date_fin=$zero OR date_fin>=$maintenant)",
		]
	), 'id_publocale'));
	return $ids ?: [0];
}

/** Adresse de suivi du clic (redirige vers le lien de la bannière). */
function publocale_url_clic($id_publocale) {
	return generer_url_action('publocale_clic', 'id=' . (int) $id_publocale);
}

/** Lien http(s) valide ? */
function publocale_url_valide($url) {
	$url = trim((string) $url);
	return $url !== '' && preg_match(',^https?://[^\s<>"\']+$,i', $url) && filter_var($url, FILTER_VALIDATE_URL);
}

/** Date SQL lisible (vide si « sans limite »). */
function publocale_date($date) {
	$date = (string) $date;
	if ($date === '' || strncmp($date, '0000', 4) === 0) {
		return '';
	}
	return affdate_jourcourt($date);
}

/**
 * État de diffusion d'une bannière publiée : « en_cours », « a_venir » ou « terminee ».
 */
function publocale_etat($date_debut, $date_fin) {
	$maintenant = date('Y-m-d H:i:s');
	if ($date_debut && strncmp($date_debut, '0000', 4) !== 0 && $date_debut > $maintenant) {
		return 'a_venir';
	}
	if ($date_fin && strncmp($date_fin, '0000', 4) !== 0 && $date_fin < $maintenant) {
		return 'terminee';
	}
	return 'en_cours';
}

/** Libellé de l'état de diffusion (en diffusion, à venir, terminée). */
function publocale_etat_texte($date_debut, $date_fin) {
	return _T('publocale:etat_' . publocale_etat($date_debut, $date_fin));
}

/** Pastille d'état de diffusion pour la liste de l'espace privé (vide si la bannière est hors ligne). */
function publocale_pastille_etat($statut, $date_debut, $date_fin) {
	if ($statut !== 'publie') {
		return '';
	}
	$etat = publocale_etat($date_debut, $date_fin);
	return '<span class="publocale-etat publocale-etat--' . $etat . '">' . _T('publocale:etat_' . $etat) . '</span>';
}

/** État affiché sur la fiche : état de diffusion si en ligne, sinon « hors ligne ». */
function publocale_etat_contenu($date_debut, $date_fin, $statut) {
	return $statut === 'publie' ? publocale_etat_texte($date_debut, $date_fin) : _T('publocale:statut_prepa');
}
