<?php
/**
 * Installation et désinstallation de Pub locale.
 */
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function publocale_upgrade($nom_meta_base_version, $version_cible) {
	$maj = [];
	$maj['create'] = [['maj_tables', ['spip_publocales']]];
	include_spip('base/upgrade');
	maj_plugin($nom_meta_base_version, $version_cible, $maj);
}

function publocale_vider_tables($nom_meta_base_version) {
	include_spip('base/abstract_sql');
	// liens des images (logos) vers les bannières
	sql_delete('spip_documents_liens', "objet='publocale'");
	sql_drop_table('spip_publocales');
	effacer_meta($nom_meta_base_version);
}
