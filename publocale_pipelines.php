<?php
/**
 * Pipelines de Pub locale : feuille de style et script d'alternance sur le site public.
 */
if (!defined('_ECRIRE_INC_VERSION')) {
	return;
}

function publocale_insert_head_css($flux) {
	$css = find_in_path('css/publocale.css');
	if ($css) {
		$flux .= '<link rel="stylesheet" href="' . timestamp($css) . '" type="text/css" />' . "\n";
	}
	return $flux;
}

function publocale_insert_head($flux) {
	$js = find_in_path('javascript/publocale.js');
	if ($js) {
		$flux .= '<script src="' . timestamp($js) . '" defer></script>' . "\n";
	}
	return $flux;
}

function publocale_header_prive_css($flux) {
	if ($css = find_in_path('css/publocale_prive.css')) {
		$flux .= '<link rel="stylesheet" href="' . timestamp($css) . '" type="text/css" />' . "\n";
	}
	return $flux;
}
