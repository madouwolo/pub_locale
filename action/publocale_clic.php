<?php
/**
 * Clic sur une bannière : compte le clic puis redirige vers le lien enregistré en base.
 * L'adresse de destination ne vient jamais de la requête (pas de redirection ouverte).
 */
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function action_publocale_clic_dist() {
	include_spip('base/abstract_sql');
	include_spip('inc/headers');
	include_spip('publocale_fonctions');
	$id = (int) _request('id');
	$row = $id ? sql_fetsel('url, statut', 'spip_publocales', 'id_publocale=' . $id) : null;
	if (!$row || $row['statut'] !== 'publie' || !publocale_url_valide($row['url'])) {
		redirige_par_entete(url_de_base());
		return;
	}
	sql_update('spip_publocales', ['clics' => 'clics+1'], 'id_publocale=' . $id);
	header('X-Robots-Tag: noindex, nofollow');
	redirige_par_entete($row['url']);
}
