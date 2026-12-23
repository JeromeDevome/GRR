<?php
/**
 * admin_purge_accounts.php
 * interface de purge des comptes et réservations
 * Dernière modification : $Date: 2026-12-12 20:30$
 * @author    JeromeB & Laurent Delineau & Christian Daviau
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

class PurgeComptes
{
	// Tables de liaison indexées par login
	const TABLES_LIAISON = array('_j_mailuser_room', '_j_user_area', '_j_user_room', '_j_useradmin_area', '_j_useradmin_site', '_j_userbook_room', '_utilisateurs_groupes');

	// Tables de liaison donnant des privilèges (un compte présent dans l'une d'elles est conservé par la purge « sauf privilèges »)
	const TABLES_PRIVILEGES = array('_j_mailuser_room', '_j_user_area', '_j_user_room', '_j_useradmin_area', '_j_useradmin_site');

	// Tables des réservations : créateur ou bénéficiaire
	const TABLES_RESERVATIONS = array('_entry', '_repeat', '_entry_moderate');

	/**
	 * Ligne de résultat : « Tables de liaison : 3 entrée(s) supprimée(s) »
	 */
	private static function ligneResultat($vocab, $nb)
	{
		return get_vocab($vocab).get_vocab("deux_points").$nb.get_vocab("entres_supprimees");
	}

	/**
	 * Supprime les lignes des tables de liaison dont le login n'existe plus
	 * @return array lignes de résultat
	 */
	public static function NettoyerTablesJointure()
	{
		$nb = 0;
		foreach (self::TABLES_LIAISON as $table)
		{
			$s = grr_sql_command("DELETE j FROM ".TABLE_PREFIX.$table." j LEFT JOIN ".TABLE_PREFIX."_utilisateurs u ON u.login = j.login WHERE u.login IS NULL");
			if ($s > 0)
				$nb += $s;
		}
		return array(self::ligneResultat("tables_liaison", $nb));
	}

	/**
	 * Supprime les comptes de source externe (sauf administrateurs généraux)
	 * @param bool $avec_resa : supprime aussi leurs réservations (créateur ou bénéficiaire)
	 * @param bool $avec_privileges : supprime aussi les comptes ayant des privilèges, et ces privilèges ; sinon ces comptes sont conservés
	 * @return array lignes de résultat
	 */
	public static function supprimerReservationsUtilisateursEXT($avec_resa, $avec_privileges)
	{
		$logins = array();
		$res = grr_sql_query("SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE source = 'ext' AND statut <> 'administrateur'");
		if ($res)
		{
			while ($row = mysqli_fetch_row($res))
				$logins[] = $row[0];
			mysqli_free_result($res);
		}

		// Comptes conservés : ceux qui ont des privilèges, sauf si on les supprime aussi
		if (!$avec_privileges)
		{
			$logins = array_filter($logins, function ($login) {
				foreach (self::TABLES_PRIVILEGES as $table)
				{
					$res = grr_sql_query("SELECT 1 FROM ".TABLE_PREFIX.$table." WHERE login = ? LIMIT 1", "s", [$login]);
					if ($res && mysqli_fetch_row($res))
						return false;
				}
				return true;
			});
		}

		$resultat = array();
		$nbResa = 0;
		$nbLiaison = 0;
		$nbUtilisateurs = 0;
		foreach ($logins as $login)
		{
			if ($avec_resa)
				foreach (self::TABLES_RESERVATIONS as $table)
				{
					$s = grr_sql_command("DELETE FROM ".TABLE_PREFIX.$table." WHERE create_by = ? OR beneficiaire = ?", "ss", [$login, $login]);
					if ($s > 0)
						$nbResa += $s;
				}

			foreach (self::TABLES_LIAISON as $table)
			{
				$s = grr_sql_command("DELETE FROM ".TABLE_PREFIX.$table." WHERE login = ?", "s", [$login]);
				if ($s > 0)
					$nbLiaison += $s;
			}

			$s = grr_sql_command("DELETE FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ? AND source = 'ext' AND statut <> 'administrateur'", "s", [$login]);
			if ($s > 0)
				$nbUtilisateurs += $s;
		}
		\Devome\Grr\Service\DoubleAuth::purgerComptesSupprimes();

		if ($avec_resa)
			$resultat[] = self::ligneResultat("tables_reservations", $nbResa);
		$resultat[] = self::ligneResultat("tables_liaison", $nbLiaison);
		$resultat[] = self::ligneResultat("table_utilisateurs", $nbUtilisateurs);
		return $resultat;
	}
}

?>
