<?php
/**
 * AdminTableauBord.php
 * Tableau de bord personnalisable de l'administration : registre des widgets, droits, données et disposition
 * Dernière modification : $Date: 2026-12-19 18:00$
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
 *
 * Disposition : JSON [{"id":"atraiter","w":6}, ...] ; un widget absent de la liste est masqué.
 * Stockage : _utilisateurs.admin_tdb (par utilisateur), setting admin_tdb_defaut (défaut défini par l'administrateur général).
 */

class AdminTableauBord
{
	/** Largeurs autorisées (colonnes Bootstrap sur 12) : 1/4, 1/2, 3/4, 1/1 */
	const LARGEURS = array(3, 6, 9, 12);

	private $user;
	private $niveauArea;
	private $gestionUser;
	private $ressources = null;
	private $cache = array();

	public function __construct($user)
	{
		$this->user = (string) $user;
		$this->niveauArea = SecuAccess::UserLevel($this->user, -1, 'area');
		$this->gestionUser = ($this->niveauArea >= 6) || (SecuAccess::UserLevel($this->user, -1, 'user') == 1);
	}

	/**
	 * Registre des widgets : id => [titre (clé de traduction), icône, largeur par défaut]
	 * L'ordre du registre est l'ordre de la disposition standard.
	 */
	public static function registre()
	{
		return self::registreGrr() + self::registreModules();
	}

	/**
	 * Point d'accroche "hookTableauBord" pour les modules : widgets supplémentaires.
	 * Le module ajoute à la liste $CtnHook['hookTableauBord'], seulement si l'utilisateur y a droit, des
	 * array('id' => lettres minuscules, chiffres et _, unique et stable, 'titre' => texte, 'icone' => classe Font Awesome, 'w' => largeur (3, 6, 9 ou 12),
	 *       'donnees' => fonction sans paramètre, appelée uniquement si le widget est affiché).
	 * La fonction renvoie des données, mises en forme par templates/tdb/module.twig (textes bruts, échappés à l'affichage) ; tout est facultatif :
	 * - 'chiffres' => liste de array('valeur', 'label', 'icone', 'couleur', 'lien')
	 * - 'barres'   => liste de array('label', 'nb' => nombre positif, 'texte' => valeur affichée au survol)
	 * - 'liste'    => liste de array('texte', 'detail', 'valeur', 'couleur', 'lien')
	 * - 'pied'     => array('texte', 'lien')
	 * Couleurs : celles de Bootstrap (success, warning, danger...). Liens : depuis la racine de GRR.
	 */
	private static function registreModules()
	{
		static $widgets = null;
		if ($widgets !== null)
			return $widgets;
		$widgets = array();
		try {
			$resulHook = Hook::Appel('hookTableauBord');
			if (is_array($resulHook['hookTableauBord'] ?? null))
				foreach ($resulHook['hookTableauBord'] as $w)
					if (preg_match('/^[a-z0-9_]{1,50}$/D', (string) ($w['id'] ?? '')) && is_callable($w['donnees'] ?? null))
						$widgets['mod_'.$w['id']] = array('titre' => (string) ($w['titre'] ?? $w['id']), 'icone' => (string) ($w['icone'] ?? 'fa-puzzle-piece'),
							'w' => self::largeurProche((int) ($w['w'] ?? 6)), 'gabarit' => 'module', 'donnees' => $w['donnees']);
		} catch (Throwable $e) {
			error_log("GRR hookTableauBord : ".$e->getMessage()); // un module ne doit jamais bloquer le tableau de bord
		}
		return $widgets;
	}

	private static function registreGrr()
	{
		return array(
			'chiffres'       => array('titre' => 'tdb_w_chiffres',                    'icone' => 'fa-gauge-high',          'w' => 12),
			'atraiter'       => array('titre' => 'a_traiter',                         'icone' => 'fa-list-check',          'w' => 6),
			'anomalies'      => array('titre' => 'admin_accueil_anomalies',           'icone' => 'fa-triangle-exclamation','w' => 6),
			'activite'       => array('titre' => 'tdb_w_activite',                    'icone' => 'fa-chart-column',        'w' => 6),
			'prochaines'     => array('titre' => 'tdb_w_prochaines',                  'icone' => 'fa-calendar-day',        'w' => 6),
			'moderation'     => array('titre' => 'admin_accueil_a_moderer',           'icone' => 'fa-bell',                'w' => 6),
			'topressources'  => array('titre' => 'tdb_w_top_ressources',              'icone' => 'fa-ranking-star',        'w' => 6),
			'connexions'     => array('titre' => 'admin_accueil_dernieres_connexions','icone' => 'fa-right-to-bracket',    'w' => 6),
			'mails'          => array('titre' => 'tdb_w_mails',                       'icone' => 'fa-envelope',            'w' => 6),
			'actualites'     => array('titre' => 'admin_accueil_actualites',          'icone' => 'fa-newspaper',           'w' => 6),
			'version'        => array('titre' => 'num_version_title',                 'icone' => 'fa-code-branch',         'w' => 6),
			'raccourcis'     => array('titre' => 'tdb_w_raccourcis',                  'icone' => 'fa-bolt',                'w' => 12),
		);
	}

	/** Le widget est-il accessible à l'utilisateur ? */
	public function estAutorise($id)
	{
		global $gc_Recherche_MAJ;
		switch ($id)
		{
			case 'activite':
			case 'prochaines':
			case 'topressources':
			case 'moderation':
				return ($this->niveauArea >= 4);
			case 'mails':
				return ($this->niveauArea >= 6);
			case 'version':
				return ($gc_Recherche_MAJ == 1);
			case 'connexions':
				return $this->gestionUser;
			default:
				return isset(self::registre()[$id]);
		}
	}

	/**
	 * Disposition standard de GRR (installation et mise à jour) : ordre et largeur des widgets.
	 * Un widget du registre absent de cette liste est ajouté à la fin avec sa largeur par défaut.
	 */
	const DISPOSITION_STANDARD = array(
		array('id' => 'raccourcis'    , 'w' => 12),
		array('id' => 'chiffres'      , 'w' => 12),
		array('id' => 'atraiter'      , 'w' => 3),
		array('id' => 'anomalies'     , 'w' => 6),
		array('id' => 'version'       , 'w' => 3),
		array('id' => 'actualites'    , 'w' => 6),
		array('id' => 'moderation'    , 'w' => 6),
		array('id' => 'activite'      , 'w' => 6),
		array('id' => 'topressources' , 'w' => 6),
		array('id' => 'prochaines'    , 'w' => 6),
		array('id' => 'mails'         , 'w' => 6),
		array('id' => 'connexions'    , 'w' => 6),
	);

	/** Disposition standard : DISPOSITION_STANDARD, complétée des widgets du registre qui n'y figurent pas */
	public static function dispositionStandard()
	{
		$dispo = self::DISPOSITION_STANDARD;
		$presents = array_column($dispo, 'id');
		foreach (self::registre() as $id => $w)
			if (!in_array($id, $presents, true))
				$dispo[] = array('id' => $id, 'w' => $w['w']);
		return $dispo;
	}

	/** Nettoie une disposition (JSON ou tableau) : ids connus, sans doublon, largeurs valides */
	public static function nettoyer($dispo)
	{
		if (is_string($dispo))
			$dispo = json_decode($dispo, true);
		if (!is_array($dispo))
			return null;
		$registre = self::registre();
		$propre = array();
		$vus = array();
		foreach ($dispo as $item)
		{
			if (!is_array($item) || !isset($item['id']) || !is_string($item['id']))
				continue;
			$id = $item['id'];
			if (!isset($registre[$id]) || isset($vus[$id]))
				continue;
			$w = isset($item['w']) ? (int) $item['w'] : $registre[$id]['w'];
			if (!in_array($w, self::LARGEURS, true))
				$w = self::largeurProche($w ?: $registre[$id]['w']);
			$propre[] = array('id' => $id, 'w' => $w);
			$vus[$id] = true;
		}
		return $propre;
	}

	/** Largeur autorisée la plus proche (ancienne disposition en tiers : 4 → 1/4, 8 → 3/4) */
	public static function largeurProche($w)
	{
		$proche = 12;
		foreach (self::LARGEURS as $l)
			if (abs($l - $w) < abs($proche - $w))
				$proche = $l;
		return $proche;
	}

	/** Disposition de l'utilisateur : la sienne, sinon celle par défaut de l'établissement, sinon la standard */
	public function disposition()
	{
		$dispo = null;
		$res = grr_sql_query("SELECT admin_tdb FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [$this->user]);
		if ($res && ($row = grr_sql_row($res, 0)) && $row[0] !== null && $row[0] !== '')
			$dispo = self::nettoyer($row[0]);
		if ($dispo === null && Settings::get('admin_tdb_defaut') != '')
			$dispo = self::nettoyer(Settings::get('admin_tdb_defaut'));
		if ($dispo === null)
			$dispo = self::dispositionStandard();
		return $dispo;
	}

	/** Enregistre la disposition de l'utilisateur ; null = retour au défaut */
	public function enregistrer($dispo)
	{
		$valeur = ($dispo === null) ? null : json_encode(self::nettoyer($dispo));
		if ($valeur === null)
			return grr_sql_command("UPDATE ".TABLE_PREFIX."_utilisateurs SET admin_tdb = NULL WHERE login = ?", "s", [$this->user]) >= 0;
		return grr_sql_command("UPDATE ".TABLE_PREFIX."_utilisateurs SET admin_tdb = ? WHERE login = ?", "ss", [$valeur, $this->user]) >= 0;
	}

	/** Enregistre la disposition par défaut de l'établissement (administrateur général) */
	public function enregistrerDefaut($dispo)
	{
		if ($this->niveauArea < 6)
			return false;
		return Settings::set('admin_tdb_defaut', json_encode(self::nettoyer($dispo)));
	}

	/**
	 * Widgets à afficher (avec leurs données) et widgets disponibles mais masqués
	 * @return array{0: array, 1: array}
	 */
	public function widgets()
	{
		$registre = self::registre();
		$visibles = array();
		$affiches = array();
		foreach ($this->disposition() as $item)
		{
			if (!$this->estAutorise($item['id']))
				continue;
			$visibles[] = array_merge($registre[$item['id']], array('id' => $item['id'], 'w' => $item['w'], 'data' => $this->donnees($item['id'])));
			$affiches[$item['id']] = true;
		}
		$masques = array();
		foreach ($registre as $id => $w)
			if (!isset($affiches[$id]) && $this->estAutorise($id))
				$masques[] = array_merge($w, array('id' => $id));
		return array($visibles, $masques);
	}

	/** Données d'un widget (calculées uniquement s'il est affiché) */
	public function donnees($id)
	{
		$module = self::registre()[$id]['donnees'] ?? null;
		if ($module !== null)
		{
			try {
				return (array) $module();
			} catch (Throwable $e) {
				error_log("GRR hookTableauBord ".$id." : ".$e->getMessage());
				return array();
			}
		}
		$methode = 'donnees'.ucfirst($id);
		return method_exists($this, $methode) ? $this->$methode() : array();
	}

	/* ---------------------------------------------------------------- */
	/* Données des widgets                                              */
	/* ---------------------------------------------------------------- */

	private function donneesChiffres()
	{
		$aTraiter = $this->donneesAtraiter();
		$total = 0;
		foreach ($aTraiter as $item)
			$total += $item['nb'];
		$debut = mktime(0, 0, 0);
		$fin = $debut + 86400;
		return array(
			'connectes' => AdminFonctions::NombreDeConnecter(),
			'utilisateurs' => AdminFonctions::NombreUtilisateurs(),
			'resasJour' => $this->compterReservations($debut, $fin),
			'aTraiter' => $total,
			'anomalies' => count($this->warnings()),
		);
	}

	private function donneesAtraiter()
	{
		$items = array();
		if ($this->niveauArea >= 4)
		{
			list($nb) = $this->aModerer();
			$items[] = array('nb' => $nb, 'label' => get_vocab('admin_accueil_a_moderer'), 'icone' => 'fa-bell', 'lien' => '../moderationsliste');
			$items[] = array('nb' => \Devome\Grr\Service\ReservationRequest::countPending($this->user), 'label' => get_vocab('demande_resa_titre'), 'icone' => 'fa-envelope-open-text', 'lien' => '../moderationsliste');
		}
		if ($this->gestionUser && Settings::get('fct_crea_cpt') == 1)
		{
			$nb = max(0, (int) grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_utilisateurs_demandes WHERE etat = 0"));
			$items[] = array('nb' => $nb, 'label' => get_vocab('demande_compte_titre'), 'icone' => 'fa-user-plus', 'lien' => '?p=admin_user_demandes');
		}
		foreach (elements_a_traiter_modules() as $e)
			$items[] = array('lien' => '../'.$e['lien']) + $e;
		return $items;
	}

	private function donneesAnomalies()
	{
		return $this->warnings();
	}

	private function donneesModeration()
	{
		list($nb, $liste) = $this->aModerer();
		return array('nb' => $nb, 'liste' => $liste);
	}

	/** Réservations par jour (date de début) sur les 30 derniers jours */
	private function donneesActivite()
	{
		$jours = array();
		$debut = mktime(0, 0, 0) - 29 * 86400;
		for ($i = 0; $i < 30; $i++)
		{
			$t = mktime(0, 0, 0, (int) date('n', $debut), (int) date('j', $debut) + $i, (int) date('Y', $debut));
			$jours[date('Y-m-d', $t)] = array('date' => date('d/m', $t), 'nb' => 0);
		}
		$filtre = $this->filtreRessources('room_id');
		if ($filtre !== false)
		{
			$res = grr_sql_query("SELECT start_time FROM ".TABLE_PREFIX."_entry WHERE supprimer = 0 AND start_time >= ? AND start_time < ?".$filtre[0],
				"ii".$filtre[1], array_merge(array((int) $debut, (int) (mktime(0, 0, 0) + 86400)), $filtre[2]));
			if ($res)
				foreach ($res as $row)
				{
					$cle = date('Y-m-d', (int) $row['start_time']);
					if (isset($jours[$cle]))
						$jours[$cle]['nb']++;
				}
		}
		$max = 0;
		$total = 0;
		foreach ($jours as $j)
		{
			$max = max($max, $j['nb']);
			$total += $j['nb'];
		}
		return array('jours' => array_values($jours), 'max' => $max, 'total' => $total);
	}

	/** Prochaines réservations (maintenant → fin de demain) */
	private function donneesProchaines()
	{
		global $dformat;
		$liste = array();
		$filtre = $this->filtreRessources('e.room_id');
		if ($filtre === false)
			return $liste;
		$fin = mktime(0, 0, 0) + 2 * 86400;
		$res = grr_sql_query("SELECT e.id, e.start_time, e.name, e.beneficiaire, e.beneficiaire_ext, e.moderate, r.room_name FROM ".TABLE_PREFIX."_entry e JOIN ".TABLE_PREFIX."_room r ON r.id = e.room_id WHERE e.supprimer = 0 AND e.end_time > ? AND e.start_time < ?".$filtre[0]." ORDER BY e.start_time LIMIT 10",
			"ii".$filtre[1], array_merge(array(time(), (int) $fin), $filtre[2]));
		if ($res)
			foreach ($res as $row)
				$liste[] = array(
					'debut' => time_date_string($row['start_time'], $dformat),
					'ressource' => $row['room_name'],
					'nom' => $row['name'],
					'beneficiaire' => ($row['beneficiaire'] != '') ? $row['beneficiaire'] : $row['beneficiaire_ext'],
					'moderate' => (int) $row['moderate'],
					'lien' => '../app.php?p=vuereservation&id='.(int) $row['id'].'&mode=page',
				);
		return $liste;
	}

	/** Ressources les plus réservées sur le mois en cours */
	private function donneesTopressources()
	{
		$liste = array();
		$filtre = $this->filtreRessources('e.room_id');
		if ($filtre === false)
			return $liste;
		$debut = mktime(0, 0, 0, (int) date('n'), 1);
		$fin = mktime(0, 0, 0, (int) date('n') + 1, 1);
		$res = grr_sql_query("SELECT r.room_name, COUNT(*) AS nb FROM ".TABLE_PREFIX."_entry e JOIN ".TABLE_PREFIX."_room r ON r.id = e.room_id WHERE e.supprimer = 0 AND e.start_time >= ? AND e.start_time < ?".$filtre[0]." GROUP BY e.room_id, r.room_name ORDER BY nb DESC LIMIT 5",
			"ii".$filtre[1], array_merge(array((int) $debut, (int) $fin), $filtre[2]));
		$max = 0;
		if ($res)
			foreach ($res as $row)
			{
				$liste[] = array('ressource' => $row['room_name'], 'nb' => (int) $row['nb']);
				$max = max($max, (int) $row['nb']);
			}
		return array('liste' => $liste, 'max' => $max, 'mois' => date('m/Y'));
	}

	private function donneesConnexions()
	{
		return AdminFonctions::DernieresConnexion(5) ?? array();
	}

	private function donneesMails()
	{
		$liste = array();
		$res = grr_sql_query("SELECT idlogmail, date, a, sujet, erreur FROM ".TABLE_PREFIX."_log_mail ORDER BY date DESC LIMIT 6");
		if ($res)
			foreach ($res as $row)
			{
				$sujet = (string) $row['sujet'];
				if (strpos($sujet, '=?') !== false)
				{
					$decode = iconv_mime_decode($sujet, ICONV_MIME_DECODE_CONTINUE_ON_ERROR, 'UTF-8');
					if ($decode !== false)
						$sujet = $decode;
				}
				$liste[] = array('id' => (int) $row['idlogmail'], 'date' => date('d/m H:i', (int) $row['date']), 'a' => $row['a'], 'sujet' => $sujet, 'erreur' => (string) $row['erreur']);
			}
		return array('liste' => $liste, 'actif' => (Settings::get('log_mail') == 1));
	}

	private function donneesActualites()
	{
		global $gc_FluxNewsDevome;
		$ctx = stream_context_create(array('http' => array('method' => 'GET', 'timeout' => 2, 'header' => array('User-Agent: PHP'))));
		return (string) @file_get_contents("https://grr.devome.com/API/information.php?flux=".$gc_FluxNewsDevome, false, $ctx);
	}

	private function donneesVersion()
	{
		global $gm_version_grr;
		list($texte, $num, $version) = AdminFonctions::RechercheMajGRR();
		// Modules externes : réservé aux administrateurs généraux, comme la page des modules
		$modules = ($this->niveauArea >= 6) ? AdminFonctions::SyntheseMajModules() : null;
		return array('texte' => $texte, 'num' => $num, 'derniere' => $version, 'actuelle' => $gm_version_grr, 'modules' => $modules);
	}

	private function donneesRaccourcis()
	{
		$liens = array();
		if ($this->niveauArea >= 6)
			$liens[] = array('lien' => 'admin_save_mysql.php?p_flag_connect=yes', 'icone' => 'fa-floppy-disk', 'label' => 'Backup');
		if ($this->niveauArea >= 6)
			$liens[] = array('lien' => '?p=admin_page_generale', 'icone' => 'fa-sliders', 'label' => get_vocab('admin_menu_page_generale'));
		if ($this->niveauArea >= 4)
			$liens[] = array('lien' => '?p=admin_room', 'icone' => 'fa-sitemap', 'label' => get_vocab('admin_room'));
		if ($this->niveauArea >= 4)
			$liens[] = array('lien' => '?p=admin_page_reservation', 'icone' => 'fa-calendar-check', 'label' => get_vocab('admin_menu_page_reservation'));
		if ($this->gestionUser)
			$liens[] = array('lien' => '?p=admin_user', 'icone' => 'fa-users', 'label' => get_vocab('admin_user'));
		if ($this->gestionUser)
			$liens[] = array('lien' => '?p=admin_view_connexions', 'icone' => 'fa-right-to-bracket', 'label' => get_vocab('admin_view_connexions'));
		if ($this->niveauArea >= 6)
			$liens[] = array('lien' => '?p=admin_view_emails', 'icone' => 'fa-envelope', 'label' => get_vocab('admin_view_emails'));
		return $liens;
	}

	/* ---------------------------------------------------------------- */
	/* Outils                                                           */
	/* ---------------------------------------------------------------- */

	/** Anomalies (calculées une seule fois : chiffres clés + widget) */
	private function warnings()
	{
		if (!isset($this->cache['warnings']))
			$this->cache['warnings'] = AdminFonctions::Warning();
		return $this->cache['warnings'];
	}

	/** Réservations à modérer [nb, liste] (calculées une seule fois) */
	private function aModerer()
	{
		if (!isset($this->cache['moderation']))
			$this->cache['moderation'] = AdminFonctions::ReservationsAModerer($this->user);
		return $this->cache['moderation'];
	}

	/**
	 * Restriction SQL aux ressources gérées par l'utilisateur
	 * @return array|false [clause SQL, types, paramètres] : clause vide pour l'administrateur général,
	 *                     ' AND col IN (?,...)' sinon ; false si aucune ressource
	 */
	private function filtreRessources($colonne)
	{
		if ($this->niveauArea >= 6)
			return array('', '', array());
		if ($this->ressources === null)
		{
			$this->ressources = array();
			$res = grr_sql_query("SELECT id FROM ".TABLE_PREFIX."_room");
			if ($res)
				foreach ($res as $row)
					if (SecuAccess::UserLevel($this->user, (int) $row['id']) >= 3)
						$this->ressources[] = (int) $row['id'];
		}
		if (count($this->ressources) == 0)
			return false;
		list($marques, $types) = grr_sql_in($this->ressources);
		return array(' AND '.$colonne.' IN ('.$marques.')', $types, $this->ressources);
	}

	/** Nombre de réservations qui chevauchent [debut, fin[ */
	private function compterReservations($debut, $fin)
	{
		$filtre = $this->filtreRessources('room_id');
		if ($filtre === false)
			return 0;
		return max(0, (int) grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_entry WHERE supprimer = 0 AND start_time < ? AND end_time > ?".$filtre[0],
			"ii".$filtre[1], array_merge(array((int) $fin, (int) $debut), $filtre[2])));
	}
}
