<?php
/* pages.class.php
 * Permet de lire et d'écrire les paramètres dans la BDD (Table setting)
 * Dernière modification : $Date: 2018-02-10 18:00$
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

class Pages {

	static $grrPages;

	public function __construct()
	{
		return self::load();
	}


	static function load()
	{
		$test = grr_sql_query1("SELECT nom FROM ".TABLE_PREFIX."_page WHERE nom = 'CGU'");
		if ($test != -1)
			$sql = "SELECT `nom`, `titre`, `valeur`, `systeme` FROM ".TABLE_PREFIX."_page";
		else
			$sql = "SELECT `nom`, `titre`, `valeur`, `systeme` FROM page";
		$res = grr_sql_query($sql);
		if (!$res)
			return false;
		if (grr_sql_count($res) == 0)
			return false;
		else
		{
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
			{
				self::$grrPages[$row[0]] = array($row[1],$row[2],$row[3]);
			}
			return true;
		}
	}


	static function get($_name)
	{
		if (isset(self::$grrPages[$_name]))
			return self::$grrPages[$_name];
	}


	static function getAll()
	{
		$AllPages = array();
		$sql_query="SELECT `nom`, `titre`, `valeur`, `systeme`, `emplacement` FROM ".TABLE_PREFIX."_page ";
		$res=grr_sql_query($sql_query);
		$i = 0;
		while($row = grr_sql_row($res, $i)){
			$AllPages[$row[0]] = array($row[1],$row[2],$row[3],$row[4]);
			$i++;
		}
		
		return $AllPages;
	}


	static function set($_name, $titre, $_value)
	{
		if (isset(self::$grrPages[$_name]))
		{
			$sql = "UPDATE ".TABLE_PREFIX."_page SET titre = ?, valeur = ? WHERE nom = ?";
			$res = (grr_sql_command($sql, "sss", [(string)$titre, (string)$_value, (string)$_name]) >= 0);
			if (!$res)
				return false;
		}
		else
		{
			$sql = "INSERT INTO ".TABLE_PREFIX."_page SET nom = ?, titre = ?, valeur = ?, systeme = '0'";
			$res = (grr_sql_command($sql, "sss", [(string)$_name, (string)$titre, (string)$_value]) >= 0);
			if (!$res)
				return (false);
		}
		self::$grrPages[$_name] = $_value;
		return true;
	}


	/* Modèle de mail dans une langue, avec repli
	 * Ordre : langue demandée, variante principale de la même langue (fr-ca -> fr-fr), langue par défaut, fr-fr ;
	 * pour chacune, le modèle par défaut (mails_defaut.inc.php) s'il n'est pas encore en base.
	 * Un modèle vide (contenu non renseigné, ex : nouvelle langue fr-ca) est ignoré.
	 * @param string $_base : nom sans la langue, ex : mails_resa_1_1
	 * @param string $_locale : langue souhaitée, ex : fr-ca
	 * @return array|null : array(titre, contenu)
	 */
	static function getMail($_base, $_locale)
	{
		// Variante principale de la même langue (fr-ca -> fr-fr) : celle de la forme xx-xx si elle existe,
		// sinon la première de $gm_liste_language ayant le même préfixe
		$prefixe = substr((string)$_locale, 0, 2);
		$principale = '';
		foreach ((array)($GLOBALS['gm_liste_language'] ?? array()) as $l)
		{
			if (substr($l, 0, 2) !== $prefixe)
				continue;
			if ($l === $prefixe.'-'.$prefixe) { $principale = $l; break; }
			if ($principale === '')
				$principale = $l;
		}
		$langues = array_unique(array_filter(array((string)$_locale, $principale, (string)Settings::get('default_language'), 'fr-fr')));
		$defauts = self::mailsDefaut();
		foreach ($langues as $langue)
		{
			$nom = $_base.'_'.$langue;
			$modele = self::get($nom);
			if (is_array($modele) && isset($modele[1]) && trim(strip_tags((string)$modele[1])) !== '')
				return array($modele[0], $modele[1]);
			if (isset($defauts[$nom]))
				return array($defauts[$nom]['titre'], $defauts[$nom]['valeur']);
		}
		return null;
	}


	/* En-tête ou pied de mail (mails_entete, mails_pied) : contrairement aux autres modèles, un contenu vidé dans
	 * l'administration n'est pas remplacé par une autre langue ; rien n'est alors affiché.
	 * @return string : contenu HTML
	 */
	static function getHabillageMail($_base, $_locale)
	{
		$modele = self::get($_base.'_'.$_locale);
		if (!is_array($modele))
			$modele = self::getMail($_base, $_locale);
		$contenu = is_array($modele) ? (string)$modele[1] : '';
		return (trim(strip_tags($contenu, '<img>')) === '') ? '' : $contenu;
	}


	/* Modèles de mails par défaut (include/mails_defaut.inc.php)
	 * @return array : nom de la page => array('titre' => ..., 'valeur' => ...)
	 */
	static function mailsDefaut()
	{
		static $liste = null;
		if ($liste === null)
		{
			$liste_mails_defaut = array();
			include __DIR__.'/mails_defaut.inc.php';
			$liste = $liste_mails_defaut;
		}
		return $liste;
	}


	/* Remet un modèle de mail à sa valeur par défaut (titre et contenu)
	 * @param string $_name : nom de la page, ex : mails_resa_1_1_fr-fr
	 * @return bool : false si le modèle n'a pas de valeur par défaut ou en cas d'erreur SQL
	 */
	static function reinitMail($_name)
	{
		$defauts = self::mailsDefaut();
		if (!isset($defauts[$_name]))
			return false;

		$nom = (string)$_name;
		$titre = (string)$defauts[$_name]['titre'];
		$valeur = (string)$defauts[$_name]['valeur'];

		if (grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_page WHERE nom = ?", "s", [$nom]) > 0)
			$ok = grr_sql_command("UPDATE ".TABLE_PREFIX."_page SET titre = ?, valeur = ? WHERE nom = ?", "sss", [$titre, $valeur, $nom]);
		else
			$ok = grr_sql_command("INSERT INTO ".TABLE_PREFIX."_page (nom, titre, valeur, systeme, statutmini, lien, nouveauonglet, ordre, emplacement) VALUES (?, ?, ?, 1, '', '', 0, 0, 0)", "sss", [$nom, $titre, $valeur]);

		if ($ok < 0)
			return false;

		self::$grrPages[$_name] = array($defauts[$_name]['titre'], $defauts[$_name]['valeur'], 1);
		return true;
	}


	/* Ajoute les modèles de mails par défaut absents de la base (mise à jour de GRR)
	 * @return array : noms des modèles ajoutés
	 */
	static function ajouteMailsManquants()
	{
		$ajoutes = array();
		foreach (self::mailsDefaut() as $nom => $mail)
		{
			if (grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_page WHERE nom = ?", "s", [(string)$nom]) == 0)
			{
				if (self::reinitMail($nom))
					$ajoutes[] = $nom;
			}
		}
		return $ajoutes;
	}
}
?>
