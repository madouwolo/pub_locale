<?php
/**
 * Formulaire de création / modification d'une bannière.
 * L'image se dépose ensuite dans le cadre « Image de la bannière » (logo) de sa fiche.
 */
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

include_spip('inc/actions');
include_spip('inc/editer');
include_spip('publocale_fonctions');

function formulaires_editer_publocale_identifier_dist($id_publocale = 'new', $retour = '') {
	return serialize([(int) $id_publocale]);
}

function formulaires_editer_publocale_charger_dist($id_publocale = 'new', $retour = '') {
	$valeurs = formulaires_editer_objet_charger('publocale', $id_publocale, 0, 0, $retour, '');
	foreach (['date_debut', 'date_fin'] as $champ) {
		$v = (string) ($valeurs[$champ] ?? '');
		$valeurs[$champ] = ($v !== '' && strncmp($v, '0000', 4) !== 0) ? substr($v, 0, 10) : '';
	}
	if (empty($valeurs['poids'])) {
		$valeurs['poids'] = 1;
	}
	if (empty($valeurs['emplacement']) && _request('emplacement')) {
		$valeurs['emplacement'] = _request('emplacement');
	}
	$valeurs['_emplacements'] = publocale_emplacements();
	$valeurs['statut'] = ($valeurs['statut'] ?? '') === 'publie' ? 'publie' : 'prepa';
	if (_request('statut') && in_array(_request('statut'), ['prepa', 'publie'], true)) {
		$valeurs['statut'] = _request('statut');
	}
	return $valeurs;
}

function formulaires_editer_publocale_verifier_dist($id_publocale = 'new', $retour = '') {
	$erreurs = formulaires_editer_objet_verifier('publocale', $id_publocale, ['titre', 'emplacement']);

	if (_request('emplacement') && !publocale_emplacement(_request('emplacement'))) {
		$erreurs['emplacement'] = _T('publocale:erreur_emplacement');
	}
	$url = trim((string) _request('url'));
	if ($url !== '' && !publocale_url_valide($url)) {
		$erreurs['url'] = _T('publocale:erreur_url');
	}
	$dates = [];
	foreach (['date_debut', 'date_fin'] as $champ) {
		$v = trim((string) _request($champ));
		if ($v === '') {
			continue;
		}
		$d = DateTime::createFromFormat('!Y-m-d', $v);
		if (!$d || $d->format('Y-m-d') !== $v) {
			$erreurs[$champ] = _T('publocale:erreur_date');
		} else {
			$dates[$champ] = $v;
		}
	}
	if (isset($dates['date_debut'], $dates['date_fin']) && $dates['date_fin'] < $dates['date_debut']) {
		$erreurs['date_fin'] = _T('publocale:erreur_date_fin');
	}
	$poids = _request('poids');
	if ($poids !== null && $poids !== '' && (!ctype_digit((string) $poids) || (int) $poids < 1 || (int) $poids > 100)) {
		$erreurs['poids'] = _T('publocale:erreur_poids');
	}
	if ($e = publocale_verifier_image()) {
		$erreurs['image'] = $e;
	}
	if (_request('statut') && !in_array(_request('statut'), ['prepa', 'publie'], true)) {
		$erreurs['statut'] = _T('publocale:erreur_statut');
	}
	return $erreurs;
}

/** Fichier image envoyé par le formulaire, ou null s'il n'y en a pas. */
function publocale_fichier_image() {
	$f = $_FILES['image'] ?? null;
	if (!is_array($f) || !isset($f['error']) || is_array($f['error']) || (int) $f['error'] === UPLOAD_ERR_NO_FILE) {
		return null;
	}
	return $f;
}

/** Vérifie l'image envoyée : vraie image JPG, PNG, GIF ou WebP de 5 Mo au plus. */
function publocale_verifier_image() {
	$f = publocale_fichier_image();
	if (!$f) {
		return '';
	}
	if ((int) $f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
		return _T('publocale:erreur_image_envoi');
	}
	if ($f['size'] > 5 * 1024 * 1024) {
		return _T('publocale:erreur_image_poids');
	}
	$info = @getimagesize($f['tmp_name']);
	if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF, IMAGETYPE_WEBP], true)) {
		return _T('publocale:erreur_image_format');
	}
	return '';
}

function formulaires_editer_publocale_traiter_dist($id_publocale = 'new', $retour = '') {
	$debut = trim((string) _request('date_debut'));
	$fin = trim((string) _request('date_fin'));
	set_request('date_debut', $debut !== '' ? $debut . ' 00:00:00' : '0000-00-00 00:00:00');
	set_request('date_fin', $fin !== '' ? $fin . ' 23:59:59' : '0000-00-00 00:00:00');
	set_request('url', trim((string) _request('url')));
	set_request('poids', max(1, min(100, (int) (_request('poids') ?: 1))));
	$statut = _request('statut');
	$res = formulaires_editer_objet_traiter('publocale', $id_publocale, 0, 0, $retour, '');
	$id = (int) ($res['id_publocale'] ?? 0);
	if (!$id || !empty($res['message_erreur'])) {
		return $res;
	}

	// Image : remplace l'ancienne s'il y en avait une
	if ($f = publocale_fichier_image()) {
		include_spip('action/editer_logo');
		$ext = image_type_to_extension(getimagesize($f['tmp_name'])[2], false);
		// nom unique : les navigateurs et le cache des images ne resservent pas l'ancienne
		$f['name'] = 'banniere-' . $id . '-' . date('YmdHis') . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
		if ($err = logo_modifier('publocale', $id, 'on', $f)) {
			$res['message_erreur'] = _T('publocale:erreur_image_envoi') . ' (' . strip_tags($err) . ')';
			return $res;
		}
		// l'image seule ne compte pas comme une modification : prévenir le cache des pages
		include_spip('inc/invalideur');
		suivre_invalideur("id='publocale/$id'");
	}

	// En ligne / hors ligne
	if (in_array($statut, ['prepa', 'publie'], true)
		&& sql_getfetsel('statut', 'spip_publocales', 'id_publocale=' . $id) !== $statut
		&& autoriser('instituer', 'publocale', $id, null, ['statut' => $statut])
	) {
		include_spip('action/editer_objet');
		objet_instituer('publocale', $id, ['statut' => $statut]);
	}
	return $res;
}
