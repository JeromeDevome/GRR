<?php
/* settings.class.php
 * Permet de lire et d'écrire les paramètres dans la BDD (Table setting)
 * Dernière modification : $Date: 2017-12-16 14:00$
 * @author    JeromeB & Laurent Delineau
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

class Settings {

	static $grrSettings;
	// Fuseau horaire défini par config.inc.php / configperso.inc.php, mémorisé avant d'appliquer celui de l'administration
	static $fuseauConfig = null;

	public function __construct()
	{
		return self::load();
	}


	static function load()
	{
		$test = grr_sql_query1("SELECT NAME FROM ".TABLE_PREFIX."_setting WHERE NAME='version'");
		if ($test != -1)
			$sql = "SELECT `NAME`, `VALUE` FROM ".TABLE_PREFIX."_setting";
		else
			$sql = "SELECT `NAME`, `VALUE` FROM setting";
		$res = grr_sql_query($sql);
		if (!$res)
			return false;
		if (grr_sql_count($res) == 0)
			return false;
		else
		{
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
				self::$grrSettings[$row[0]] = $row[1];
			self::appliquerFuseauHoraire();
			return true;
		}
	}

	/* Fuseau horaire de GRR : celui choisi dans l'administration (paramétrage général),
	 * à défaut (vide ou invalide) celui de config.inc.php / configperso.inc.php
	 */
	static function appliquerFuseauHoraire()
	{
		if (self::$fuseauConfig === null)
			self::$fuseauConfig = date_default_timezone_get();
		$fuseau = (string) (self::$grrSettings['fuseau_horaire'] ?? '');
		date_default_timezone_set(self::fuseauHoraireValide($fuseau) ? $fuseau : self::$fuseauConfig);
	}

	static function fuseauHoraireValide($fuseau)
	{
		return $fuseau != '' && in_array($fuseau, timezone_identifiers_list(), true);
	}

	static function get($_name)
	{
		if (isset(self::$grrSettings[$_name]))
			return self::$grrSettings[$_name];
	}

	static function getAll()
	{
		$AllSettings = array();
		$sql_query="SELECT name,value FROM ".TABLE_PREFIX."_setting ";
		$res=grr_sql_query($sql_query);
		$i = 0;
		while($row = grr_sql_row($res, $i)){
			$AllSettings[$row[0]] = $row[1];
			$i++;
		}
		
		return $AllSettings;
	}

	static function set($_name, $_value)
	{
		if (isset(self::$grrSettings[$_name]))
		{
			$sql = "UPDATE ".TABLE_PREFIX."_setting set VALUE = '" . SecuChaine::ProtectDataSql($_value) . "' where NAME = '" . SecuChaine::ProtectDataSql($_name) . "'";
			$res = grr_sql_query($sql);
			if (!$res)
				return false;
		}
		else
		{
			$sql = "INSERT INTO ".TABLE_PREFIX."_setting set NAME = '" . SecuChaine::ProtectDataSql($_name) . "', VALUE = '" . SecuChaine::ProtectDataSql($_value) . "'";
			$res = grr_sql_query($sql);
			if (!$res)
				return (false);
		}
		self::$grrSettings[$_name] = $_value;
		return true;
	}

	//Returne un tableau avec le résultat de l'enregistrement et un message d'erreur éventuel 1: enregistrement réussi, 2: info, 3: Avertissement, 4: Erreur
	static function set2($_name, $_value, $demo = false)
	{
		if ($demo == true && VerifyModeDemo(false))
		{
			if (Settings::get($_name) <> $_value)
				return array(3, $_name . " ne peut pas être modifié en mode démo !");
		}

		if (isset(self::$grrSettings[$_name]))
		{
			$sql = "UPDATE ".TABLE_PREFIX."_setting set VALUE = '" . SecuChaine::ProtectDataSql($_value) . "' where NAME = '" . SecuChaine::ProtectDataSql($_name) . "'";
			$res = grr_sql_query($sql);
			if (!$res)
				return array(4, get_vocab("message_records_error"). " " . $_name);
		}
		else
		{
			$sql = "INSERT INTO ".TABLE_PREFIX."_setting set NAME = '" . SecuChaine::ProtectDataSql($_name) . "', VALUE = '" . SecuChaine::ProtectDataSql($_value) . "'";
			$res = grr_sql_query($sql);
			if (!$res)
				return array(4, get_vocab("message_records_error"). " " . $_name);
		}
		self::$grrSettings[$_name] = $_value;

		return  array(1, "");
	}

	static function delette($name)
	{
		$AllSettings = array();
		$sql_query="DELETE FROM ".TABLE_PREFIX."_setting WHERE NAME = '" . SecuChaine::ProtectDataSql($name) . "'";
		$res=grr_sql_query($sql_query);
	}
}
?>