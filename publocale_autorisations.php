<?php
/**
 * Autorisations : seuls les administrateurs non restreints gèrent les bannières.
 */
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function publocale_autoriser() {
}

function publocale_est_admin($qui) {
	return isset($qui['statut']) && $qui['statut'] === '0minirezo' && empty($qui['restreint']);
}

function autoriser_publocales_menu_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}

function autoriser_publocales_voir_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}

function autoriser_publocale_voir_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}

function autoriser_publocale_creer_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}

function autoriser_publocale_modifier_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}

function autoriser_publocale_instituer_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}

function autoriser_publocale_supprimer_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}

function autoriser_publocale_iconifier_dist($faire, $type, $id, $qui, $opt) {
	return publocale_est_admin($qui);
}
