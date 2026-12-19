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

	/* Paramètres secrets, chiffrés en base par SecuCrypto lorsque la clé $gx_cleSecrete (connect.inc.php) est valide */
	const SECRETS = array('grr_mail_Password');

	/* Lit un paramètre secret, en clair. Retourne '' si la valeur chiffrée est illisible (clé absente ou modifiée). */
	static function getSecret($_name)
	{
		$valeur = (string) self::get($_name);
		if (SecuCrypto::EstChiffre($valeur))
		{
			$clair = SecuCrypto::Dechiffre($valeur);
			return ($clair === false) ? '' : $clair;
		}
		// Valeur en clair : les anciennes versions l'enregistraient encodée par SecuChaine::CleanInput
		return SecuChaine::DecodeInput($valeur);
	}

	/* Indique si un paramètre secret est chiffré mais ne peut plus être déchiffré */
	static function secretIllisible($_name)
	{
		$valeur = (string) self::get($_name);
		return SecuCrypto::EstChiffre($valeur) && SecuCrypto::Dechiffre($valeur) === false;
	}

	/* Enregistre un paramètre secret : chiffré si la clé est valide, en clair sinon */
	static function setSecret2($_name, $_value)
	{
		return self::set2($_name, SecuCrypto::Chiffre($_value));
	}

	/* Mots de passe secrets stockés dans des fichiers de personnalisation : fichier => variable */
	static function secretsFichiers()
	{
		return array(dirname(__DIR__).'/personnalisation/config_ldap.inc.php' => 'ldap_pwd');
	}

	/* Mots de passe seulement vérifiés (jamais réutilisés en clair) : hachés par password_hash, sans besoin de clé */
	const HACHES = array('motdepasse_backup', 'motdepasse_verif_auto_grr');

	static function estHache($valeur)
	{
		$info = password_get_info((string) $valeur);
		return !empty($info['algo']);
	}

	/* Enregistre un mot de passe haché ('' : supprimé) */
	static function setHache2($_name, $_value, $demo = false)
	{
		$_value = (string) $_value;
		return self::set2($_name, ($_value === '') ? '' : password_hash($_value, PASSWORD_DEFAULT), $demo);
	}

	/* Vérifie un mot de passe haché ; un mot de passe vide n'est jamais accepté.
	 * Valeur encore en clair (anciennes versions, éventuellement encodée par SecuChaine::CleanInput) : comparée en temps constant.
	*/
	static function verifierHache($_name, $_value)
	{
		$enregistre = (string) self::get($_name);
		if ($enregistre === '' || !is_string($_value) || $_value === '')
			return false;
		if (self::estHache($enregistre))
			return password_verify($_value, $enregistre);
		return hash_equals($enregistre, $_value) || hash_equals(SecuChaine::DecodeInput($enregistre), $_value);
	}

	/* Chiffre les mots de passe secrets encore en clair, en base et dans les fichiers (anciennes versions, ou clé définie après coup),
	 * et hache les mots de passe de vérification encore en clair (sans condition de clé)
	*/
	static function chiffrerSecrets()
	{
		foreach (self::HACHES as $nom)
		{
			$valeur = (string) self::get($nom);
			if ($valeur !== '' && !self::estHache($valeur))
				self::setHache2($nom, SecuChaine::DecodeInput($valeur));
		}
		if (!SecuCrypto::CleValide())
			return;
		foreach (self::SECRETS as $nom)
		{
			$valeur = (string) self::get($nom);
			if ($valeur !== '' && !SecuCrypto::EstChiffre($valeur))
				self::setSecret2($nom, SecuChaine::DecodeInput($valeur));
		}
		foreach (self::secretsFichiers() as $fichier => $variable)
			SecuCrypto::ChiffrerVariableFichier($fichier, $variable);
	}

	static function delette($name)
	{
		$AllSettings = array();
		$sql_query="DELETE FROM ".TABLE_PREFIX."_setting WHERE NAME = '" . SecuChaine::ProtectDataSql($name) . "'";
		$res=grr_sql_query($sql_query);
	}
}
?>