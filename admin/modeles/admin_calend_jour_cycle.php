<?php
/**
 * admin/modeles/admin_calend_jour_cycle.php
 * Fonctions communes aux pages de configuration des « jours cycles »
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 22:00$
 * @author    JeromeB
 * @copyright Since 2003 Team DEVOME - JeromeB
 * @link      http://www.gnu.org/licenses/licenses.html
 *
 * This file is part of GRR.
 *
 * GRR is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 */

class JoursCycles
{
	/** Jours cycles enregistrés : timestamp du jour => valeur (numéro de jour cycle ou titre) */
	public static function charger()
	{
		$jours = array();
		$res = grr_sql_query("SELECT DAY, Jours FROM ".TABLE_PREFIX."_calendrier_jours_cycle");
		if ($res)
			while ($ligne = mysqli_fetch_row($res))
				$jours[(int) $ligne[0]] = $ligne[1];
		return $jours;
	}

	/** Noms des jours de la semaine, dans l'ordre d'affichage (premier jour = $weekstarts) */
	public static function joursSemaine($weekstarts)
	{
		$noms = array();
		$base = mktime(12, 0, 0, 6, 11 + $weekstarts, 2000);
		for ($i = 0; $i < 7; $i++)
			$noms[] = utf8_strftime('%A', $base + ($i * 24 * 60 * 60));
		return $noms;
	}

	/**
	 * Mois compris entre le début et la fin des réservations, découpés en semaines
	 * Chaque mois : nom, annee, semaines[] ; chaque semaine : numero, jours[7] (null hors du mois, sinon jour, ts, indice)
	 */
	public static function mois($debut, $fin, $weekstarts)
	{
		$liste = array();
		$mois = (int) date('n', $debut);
		$annee = (int) date('Y', $debut);
		$n = mktime(0, 0, 0, $mois, 1, $annee);
		while ($n <= $fin)
		{
			$nbJours = (int) date('t', $n);
			$premier = (date('w', mktime(12, 0, 0, $mois, 1, $annee)) + 7 - $weekstarts) % 7;
			$semaines = array();
			for ($jour = 1 - $premier; $jour <= $nbJours; $jour += 7)
			{
				$semaine = array('numero' => getWeekNumber(mktime(0, 0, 0, $mois, max($jour, 1), $annee)), 'jours' => array());
				for ($i = 0; $i < 7; $i++)
				{
					$j = $jour + $i;
					$semaine['jours'][] = ($j >= 1 && $j <= $nbJours) ? array('jour' => $j, 'ts' => mktime(0, 0, 0, $mois, $j, $annee), 'indice' => $i) : null;
				}
				$semaines[] = $semaine;
			}
			$liste[] = array('nom' => ucfirst(utf8_strftime('%B', mktime(12, 0, 0, $mois, 1, $annee))), 'annee' => $annee, 'semaines' => $semaines);
			$mois++;
			if ($mois == 13)
			{
				$mois = 1;
				$annee++;
			}
			$n = mktime(0, 0, 0, $mois, 1, $annee);
		}
		return $liste;
	}
}
?>
