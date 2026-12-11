<?php
/**
 * Déclaration de l'objet « publocale » (une bannière) : table spip_publocales.
 */
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function publocale_declarer_tables_interfaces($interfaces) {
	$interfaces['table_des_tables']['publocales'] = 'publocales';
	return $interfaces;
}

function publocale_declarer_tables_objets_sql($tables) {
	$tables['spip_publocales'] = [
		'type' => 'publocale',
		'principale' => 'oui',
		'page' => false, // pas de page publique propre
		'texte_objets' => 'publocale:titre_publocales',
		'field' => [
			'id_publocale' => 'bigint(21) NOT NULL',
			'titre' => "text NOT NULL DEFAULT ''",
			'emplacement' => "varchar(50) NOT NULL DEFAULT ''",
			'url' => "text NOT NULL DEFAULT ''",
			'texte_alt' => "text NOT NULL DEFAULT ''",
			'date_debut' => "datetime NOT NULL DEFAULT '0000-00-00 00:00:00'",
			'date_fin' => "datetime NOT NULL DEFAULT '0000-00-00 00:00:00'",
			'poids' => 'int(11) NOT NULL DEFAULT 1',
			'clics' => 'bigint(21) NOT NULL DEFAULT 0',
			'date' => "datetime NOT NULL DEFAULT '0000-00-00 00:00:00'",
			'statut' => "varchar(20) NOT NULL DEFAULT 'prepa'",
			'maj' => 'TIMESTAMP',
		],
		'key' => [
			'PRIMARY KEY' => 'id_publocale',
			'KEY emplacement' => 'emplacement',
			'KEY statut' => 'statut',
		],
		'titre' => "titre, '' AS lang",
		'date' => 'date',
		'champs_editables' => ['titre', 'emplacement', 'url', 'texte_alt', 'date_debut', 'date_fin', 'poids'],
		'champs_versionnes' => [],
		'rechercher_champs' => ['titre' => 8],
		'statut' => [
			[
				'champ' => 'statut',
				'publie' => 'publie',
				'previsu' => 'publie,prepa',
				'exception' => ['statut', 'tout'],
			],
		],
		'statut_textes_instituer' => [
			'prepa' => 'publocale:statut_prepa',
			'publie' => 'publocale:statut_publie',
			'poubelle' => 'texte_statut_poubelle',
		],
		'statut_titres' => [
			'prepa' => 'publocale:statut_prepa',
			'publie' => 'publocale:statut_publie',
			'poubelle' => 'texte_statut_poubelle',
		],
		'statut_images' => [
			'prepa' => 'puce-preparer-8.png',
			'publie' => 'puce-publier-8.png',
			'poubelle' => 'puce-supprimer-8.png',
		],
		'texte_changer_statut' => 'publocale:texte_changer_statut',
	];
	return $tables;
}
