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
	return $erreurs;
}

function formulaires_editer_publocale_traiter_dist($id_publocale = 'new', $retour = '') {
	$debut = trim((string) _request('date_debut'));
	$fin = trim((string) _request('date_fin'));
	set_request('date_debut', $debut !== '' ? $debut . ' 00:00:00' : '0000-00-00 00:00:00');
	set_request('date_fin', $fin !== '' ? $fin . ' 23:59:59' : '0000-00-00 00:00:00');
	set_request('url', trim((string) _request('url')));
	set_request('poids', max(1, min(100, (int) (_request('poids') ?: 1))));
	return formulaires_editer_objet_traiter('publocale', $id_publocale, 0, 0, $retour, '');
}
