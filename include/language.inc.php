<?php
/**
 * language.inc.php
 * Configuration de la langue
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2022-07-22 12:23$
 * @author    JeromeB & Laurent Delineau & Yan Naessens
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

#####################
# gestion des langues
#####################
global $dbDb, $gc_dbsys, $pass_leng;

# Les "locales" sont un système permettant de gérer le plus proprement possible les différences de langue et de style
# des utilisateurs. Vous pouvez connaître les locales installées sur votre système linux avec la commande "locale -a"
# (les noms semblent peu standardisés, vous aurez des chaînes du genre "fr_FR" ou "fr_FR.ISO8859-1")
if (function_exists("Settings::get"))
	$defaultlanguage = Settings::get("default_language");
else
	$defaultlanguage = false;

if (isset($_SESSION['default_language']))
{
	// si l'utilisateur a défini sa propre langue
	$locale = SecuChaine::Alphanumeric($_SESSION['default_language']);
}
else if ($defaultlanguage)
{
	// sinon, on utilise la variable stockée dans la base
	$locale = $defaultlanguage;
}
else
{
	// sinon, on fixe la valeur à "fr"
	$locale = 'fr-fr';
}
//
// variables utilisées dans les fichiers de langue, d'où les lignes ci-dessous
//
$dbDb = (isset($dbDb))? $dbDb : '';
$pass_leng = "";
if (isset($fichier_mysql_inc_est_present))
	$pass_leng = grr_sql_query1("select VALUE from ".TABLE_PREFIX."_setting where NAME = 'pass_leng'");

$prefixeChemin = cheminDetermination($niveauDossier);
// Dans le cas où le script verif_auto_grr.php est utilisé en tâche cron, il faut ici, donner le chemin complet.
if (defined("CHEMIN_COMPLET_GRR"))
	chdir(CHEMIN_COMPLET_GRR);

if (!function_exists('grr_load_translation_catalogue')) {
	/**
	 * Vocabulaire de translations/messages.<locale>.yaml, complété par fr-fr comme le traducteur Symfony.
	 * Le résultat est mis en cache dans var/cache/translations/ et régénéré si un YAML change.
	 *
	 * @param array<string, string> $parameters remplacements %dbDb%, %dbsys%, %pass_leng%
	 * @return array<string, string>
	 */
	function grr_load_translation_catalogue(string $locale, array $parameters): array
	{
		$projectDir = dirname(__DIR__);
		$fallbackLocale = 'fr-fr';
		if (preg_match('/^[a-z]{2}-[a-z]{2}$/D', $locale) !== 1 || !is_file($projectDir.'/translations/messages.'.$locale.'.yaml'))
			$locale = $fallbackLocale;

		$sources = array_unique([
			$projectDir.'/translations/messages.'.$fallbackLocale.'.yaml',
			$projectDir.'/translations/messages.'.$locale.'.yaml',
		]);
		$cacheFile = $projectDir.'/var/cache/translations/messages.'.$locale.'.php';
		$cacheTime = @filemtime($cacheFile);
		$messages = null;
		if ($cacheTime !== false && $cacheTime >= max(array_map('filemtime', $sources)))
			$messages = include $cacheFile;

		if (!is_array($messages)) {
			require_once $projectDir.'/vendor/autoload.php';
			$messages = [];
			foreach ($sources as $source)
				$messages = array_replace($messages, \Symfony\Component\Yaml\Yaml::parseFile($source));
			$messages = array_map('strval', $messages);
			if (is_dir(dirname($cacheFile)) || @mkdir(dirname($cacheFile), 0775, true))
				@file_put_contents($cacheFile, '<?php return '.var_export($messages, true).';', LOCK_EX);
		}

		return array_map(static fn (string $message): string => strtr($message, $parameters), $messages);
	}
}

$symfonyCatalogueLoaded = false;
$symfonyTranslator = $GLOBALS['grr_symfony_translator'] ?? null;
if ($symfonyTranslator instanceof \Symfony\Contracts\Translation\TranslatorInterface && method_exists($symfonyTranslator, 'getCatalogue')) {
	$catalogue = $symfonyTranslator->getCatalogue($locale);
	if ($catalogue instanceof \Symfony\Component\Translation\MessageCatalogueInterface) {
		$vocab = [];
		$catalogues = [];
		for ($currentCatalogue = $catalogue; $currentCatalogue !== null; $currentCatalogue = $currentCatalogue->getFallbackCatalogue()) {
			$catalogues[] = $currentCatalogue;
		}

		foreach (array_reverse($catalogues) as $catalogueInFallbackOrder)
			$vocab = array_replace($vocab, $catalogueInFallbackOrder->all('messages'));

		$charset_html = $GLOBALS['charset_html'] = 'utf-8';
		$translationParameters = [
			'%dbDb%' => (string) ($dbDb ?? ''),
			'%dbsys%' => (string) ($gc_dbsys ?? ''),
			'%pass_leng%' => (string) ($pass_leng ?? ''),
		];

		foreach ($vocab as $tag => $message) {
			if (preg_match('/%(?:dbDb|dbsys|pass_leng)%/', $message)) {
				$vocab[$tag] = $symfonyTranslator->trans($tag, $translationParameters, 'messages', $locale);
			}
		}

		$symfonyCatalogueLoaded = true;
	}
}

if (!$symfonyCatalogueLoaded) {
	// Hors Symfony (admin, installation, cron…) : mêmes catalogues translations/messages.<locale>.yaml
	$charset_html = $GLOBALS['charset_html'] = 'utf-8';
	$vocab = grr_load_translation_catalogue($locale, [
		'%dbDb%' => (string) ($dbDb ?? ''),
		'%dbsys%' => (string) ($gc_dbsys ?? ''),
		'%pass_leng%' => (string) ($pass_leng ?? ''),
	]);
}

// Fichiers de personnalisation de langue
if (@file_exists($prefixeChemin."personnalisation/".$gc_DossierLangue."/lang_subst.".$locale.".php"))
	include $prefixeChemin."personnalisation/".$gc_DossierLangue."/lang_subst.".$locale.".php";
// Fichiers de personnalisation de langue par domaine
if (isset($_GET['area']))
{
// Si l'id du domaine est passé en paramètre, on le récupère
	$subst_id_area = intval(SecuChaine::CleanInput($_GET['area']));
}
else if (isset($_GET['room']))
{
// sinon, on essaye avec l'id de la ressource
	$subst_id_area = mrbsGetRoomArea(intval(SecuChaine::CleanInput($_GET['room'])));
}
if (isset($subst_id_area))
{
	if (@file_exists($prefixeChemin."personnalisation/".$gc_DossierLangue."/lang_subst_".$subst_id_area."_".$locale.".php"))
		include $prefixeChemin."personnalisation/".$gc_DossierLangue."/lang_subst_".$subst_id_area."_".$locale.".php";
}

//Format de la date : 'en-gb' pour afficher des dates sous la forme "Jul 10", sinon sous la forme "10 Jul"
//Pourrait être amélioré pour 'de', 'es' et 'it'
if ($locale == 'en-gb')
{
	$dateformat = 'en';
}
else
{
	$dateformat = 'fr';
}
switch ($dateformat)
{
	case "en":
	$dformat = "%A, %B %d, %Y";
	break;
	case "fr":
	$dformat = "%A %d %B %Y";
	break;
}

/**
 * @param string $str
 */
function test_utf8($str)
{
 // astuce pour entrer dans un test booléen ^^
 // (si c'est un tableau... ce qui est forcement vrai)
  if (is_array($str)) {
     $str = implode('', $str);
     // retourne FALSE si aucun caractere n'appartient au jeu utf8
     return !((ord($str[0]) != 239) && (ord($str[1]) != 187) && (ord($str[2]) != 191));
    }
    else {
        // retourne TRUE
        // si la chaine decodée et encodée est égale à elle-même
        return (utf8_encode(utf8_decode($str)) == $str);
    }    
}

# This maps a Windows locale to the charset it uses, which are
# all Windows code pages
$winlocale_codepage_map = array
(
	'chs' => 'CP936',
	'cht' => 'CP950',
	'csy' => 'CP1250',
	'dan' => 'CP1252',
	'dea' => 'CP1252',
	'des' => 'CP1252',
	'deu' => 'CP1252',
	'ell' => 'CP1253',
	'ena' => 'CP1252',
	'enc' => 'CP1252',
	'eng' => 'CP1252',
	'enz' => 'CP1252',
	'esm' => 'CP1252',
	'esp' => 'CP1252',
	'fin' => 'CP1252',
	'fra' => 'CP1252',
	'frb' => 'CP1252',
	'frc' => 'CP1252',
	'frs' => 'CP1252',
	'ita' => 'CP1252',
	'its' => 'CP1252',
	'jpn' => 'CP932',
	'kor' => 'CP949',
	'nlb' => 'CP1252',
	'nld' => 'CP1252',
	'norwegian' => 'CP1252',
	'ptb' => 'CP1252',
	'ptg' => 'CP1252',
	'plk' => 'CP1250',
	'sve' => 'CP1252',
	'usa' => 'CP1252'
	);

/**
 * @param string $string
 */
function utf8_convert($string)
{
	global $windows_locale, $gc_unicode_encoding, $winlocale_codepage_map;

	if ($gc_unicode_encoding && (get_server_os() == "windows") && $windows_locale)
	{
		if ($winlocale_codepage_map[$windows_locale])
		{
			$string = iconv($winlocale_codepage_map[$windows_locale],"utf-8",$string);
		}
	}

	if (!test_utf8($string)){
		return utf8_encode($string);
	} else{
		return $string;
	}
}
/* function date_formatter_strftime(string $format, $time): string
 * utilise strftime() pour formatter le timestamp $time selon $format 
 * rend une chaîne UTF-8
*/
function date_formatter_strftime(string $format, $time): string
{
    $time = (int) $time;
    $result = strftime($format, $time);
    $result = utf8_convert($result);
    return $result;
}
/* function strftime2intlPattern(string $format, string $locale) : string
 * convertit un caractère de formatage pour strftime() en motif équivalent pour IntlDateFormatter
 * limité aux motifs utilisés dans GRR : %a, %A, %b, %B, %c, %d, %H, %I, %m, %M, %T, %w, %y, %Y
*/
function strftime2intlPattern(string $format, string $locale) : string
{
  $map = array(
    // Day
    'a' => 'ccc',
    'A' => 'cccc',
    'd' => 'dd',
    'w' => 'w',
    // Month
    'b' => 'LLL',
    'B' => 'LLLL',
    'm' => 'LL',
    // Year
    'y' => 'yy',
    'Y' => 'y',
    // Time
    'H' => 'HH',
    'I' => 'hh',
    'M' => 'mm',
    'T' => 'HH:mm:ss',
  );
// premier cas : un équivalent est donné par le tableau
    if (isset($map[$format])){
        return $map[$format];
    }
// cas de 'c'
    if($format == 'c'){
        $date_type = IntlDateFormatter::MEDIUM;
        $time_type = IntlDateFormatter::LONG;
        $formatter = new IntlDateFormatter(
            $locale,
            $date_type,
            $time_type
        );
        return $formatter->getPattern();
    }
    // cas non traité
    throw new \Exception("Le format '%$format' n'est pas traité ");
}
/* function strftime2intlFormat(string $format, string $locale) : string
 * convertit un format pour strftime() en format pour IntlDateFormatter
*/
function strftime2intlFormat(string $format, string $locale) : string
{
  if (!isset($format) || ($format === ''))
  {
    return $format;
  }
  // éclate la chaîne contenant éventuellement des caractères multioctets en un tableau
  $chars = preg_split('//u', $format, -1, PREG_SPLIT_NO_EMPTY);
  $char = current($chars);
  $text = '';
  $result = '';
    // itère la fonction précédente sur le tableau
  do
  {
    if ($char == '%')
    {
      if (false === ($next_char = next($chars)))
      {
        trigger_error("Syntaxe de '$format' incorrecte ", E_USER_NOTICE);
      }
      elseif (in_array($next_char, array('n', 't', '%'))) // caractères à échapper
      {
        switch ($next_char)
        {
          case 'n':
            $text_char = "\n";
            break;
          case 't':
            $text_char = "\t";
            break;
          case '%':
            $text_char = '%';
            break;
        }
        $text .= $text_char;
      }
      else // c'est un caractère de formatage
      {
        // s'il y a un caractère de texte alors on l'insère
        if ($text !== '')
        {
          $result .= "'$text'";
          $text = '';
        }
        // puis on insère le motif équivalent
        $result .= strftime2intlPattern($next_char, $locale);
      }
    }
    else
    {
      $text .= ($char == "'") ? "''" : $char;  // échapper les 'single quotes'
    }
  } while (false !== ($char = next($chars)));

  // Add any remaining text
  if ($text !== '')
  {
    $result .= "'$text'";
  }
  return $result;
}
/* function date_formatter_intl(string $format, $time, $locale) : string
 * formate le timestamp $time en une chaîne UTF-8 
 * utilise IntlDateFormatter, $format doit être un format valide pour IntlDateFormatter
*/
function date_formatter_intl(string $format, $time, $locale) : string
{
    $pattern = strftime2intlFormat($format, $locale);
    $formatter = new IntlDateFormatter(
        $locale,
        IntlDateFormatter::FULL,
        IntlDateFormatter::FULL,
        null,
        null,
        $pattern
    );
    return $formatter->format($time);
}
/* function utf8_strftime(string $format, $time) : string
 * formate un timestamp selon le format, dépendant éventuellement de la locale en cours sur le serveur
 * $time peut être un entier ou un flottant
 * la chaîne rendue est au format UTF-8
*/
function utf8_strftime(string $format, $time) : string
{
    global $locale;
  // strftime() is deprecated from PHP 8.1
  // si IntlDateFormatter est installé, on l'utilise. Sinon, une erreur E_DEPRECATED sera déclenchée : adapter ERROR_REPORTING en conséquence
  if (class_exists('IntlDateFormatter'))
  {
    return date_formatter_intl($format, $time, $locale);
  }
  else
  {
    return date_formatter_strftime($format, $time);
  }
}

# A map is needed to convert from the HTTP language specifier to a
# locale specifier for Windows
$lang_map_windows = array
(
	'cs' => 'csy',
	'cs-cs' => 'csy',
	'cs-cz' => 'csy',
	'cz' => 'csy',
	'cz-cz' => 'csy',
	'da' => 'dan',
	'da-da' => 'dan',
	'da-dk' => 'dan',
	'de' => 'deu',
	'de-at' => 'dea',
	'de-ch' => 'des',
	'de-de' => 'deu',
	'el' => 'ell',
	'el-el' => 'ell',
	'el-gr' => 'ell',
	'en' => 'eng',
	'en-au' => 'ena',
	'en-ca' => 'enc',
	'en-en' => 'eng',
	'en-ie' => 'eng',
	'en-nz' => 'enz',
	'en-gb' => 'eng',
	'en-us' => 'usa',
	'es' => 'esp',
	'es-es' => 'esp',
	'es-mx' => 'esm',
	'fi' => 'fin',
	'fi-fi' => 'fin',
	'fr' => 'fra',
	'fr-be' => 'frb',
	'fr-ca' => 'frc',
	'fr-ch' => 'frs',
	'fr-fr' => 'fra',
	'it' => 'ita',
	'it-ch' => 'its',
	'it-it' => 'its',
	'ja' => 'jpn',
	'ja-ja' => 'jpn',
	'ja-jp' => 'jpn',
	'ko' => 'kor',
	'ko-ko' => 'kor',
	'ko-kr' => 'kor',
	'nl' => 'nld',
	'nl-be' => 'nlb',
	'nl-nl' => 'nld',
	'no' => 'norwegian',
	'no-no' => 'norwegian',
	'nb' => 'nor',
	'nb-nb' => 'nor',
	'nn' => 'non',
	'nn-nn' => 'non',
	'pl' => 'plk',
	'pl-pl' => 'plk',
	'pt' => 'ptg',
	'pt-br' => 'ptb',
	'pt-pt' => 'ptg',
	'sv' => 'sve',
	'sv-se' => 'sve',
	'sv-sv' => 'sve',
	'zh' => 'chinese',
	'zh-tw' => 'cht',
	'zh-cn' => 'chs',
	'zh-hk' => 'cht',
	'zh-sg' => 'cht',
	'zh-zh' => 'chinese',
	);
// Cas particulier de la langue française
// Si la langue française est choisie et que setlocale(LC_TIME,'fr') renvoie false
// On essaye d'autres possibilités
//echo $locale;
//die();
$ok = 'no';
if ($locale == 'fr-fr')
{
	$server_os = get_server_os();
		// Si le serveur est sous windows
	if ($server_os == "windows")
	{
		if ($lang_map_windows[strtolower($locale)])
		{
			setlocale(LC_ALL, $lang_map_windows[strtolower($locale)]);
			$windows_locale = $lang_map_windows[strtolower($locale)];
		}
	}
	else
	{
		if (!setlocale(LC_ALL,$locale))
		{
			if ($gc_unicode_encoding)
			{
				if (setlocale(LC_ALL,'fr_FR.UTF8') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'fr_FR.UTF8') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'fr-UTF8') == TRUE)
					$ok = 'yes';
			}
			else
			{
				if (setlocale(LC_ALL,'fr_FR.ISO8859-1') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'French') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'france') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'fra') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'french') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'FR') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'fr_FR') == TRUE)
					$ok = 'yes';
				else if (setlocale(LC_ALL,'fr_FR@euro') == TRUE)
					$ok = 'yes';
			}
		}
	}
}
// Les autres langues que le français
if ($locale != 'fr-fr')
{
	$server_os = get_server_os();
		// Si le serveur est sous windows
	if ($server_os == "windows")
	{
		if ($lang_map_windows[strtolower($locale)])
		{
			setlocale(LC_ALL, $lang_map_windows[strtolower($locale)]);
			$windows_locale = $lang_map_windows[strtolower($locale)];
		}
	}
	else
	{
				// Si la locale sous la forme de deux lettre (de, en, ...) n'est pas reconue par le serveur,
				// on tente de la mettre sous la forme de_DE, etc...
				// cas perticulier de l'anglais :
		/*if ($locale == 'en-gb')
			$locale = "en_US";*/
				// Autre cas :
		if (strlen($locale) == 2)
		{
			# Convertit locale=xx en xx_XX, ce qui est approprié à certains système
			$locale = strtolower($locale)."_".strtoupper($locale);
		}
		if ($gc_unicode_encoding)
		{
			$locale_utf8 = $locale.".UTF8";
			if (setlocale(LC_ALL, $locale_utf8) == TRUE)
				$ok = 'yes';
			else
				setlocale(LC_ALL,$locale);
		}
		else
			setlocale(LC_ALL,$locale);
	}
}
function get_server_os()
{
	if (stristr(PHP_OS,"Darwin"))
	{
		return "unix";
	}
	else if (stristr(PHP_OS, "WIN"))
	{
		return "windows";
	}
	else if (stristr(PHP_OS, "ux") || stristr(PHP_OS, "BSD"))
	{
		return "unix";
	}
	else
	{
		return "unsupported";
	}
}
// Si $gc_unicode_encoding a pour valeur 1, on teste si iconv est activé
if (($gc_unicode_encoding) && (!function_exists('iconv')))
{
	$grrFinIconv = function_exists('grr_fin_page') ? 'grr_fin_page' : static function (string $message): never { exit($message); };
	$grrFinIconv("
		<p><B>Erreur:</B> Le module iconv, qui permet le support Unicode par PHP, n'est pas installé le serveur.</p>\n
		<p>Pour éviter cette erreur, suivez une des deux possibilités ci-dessous :</p>
		<UL>
			<LI><p>Installez et activez le module iconv.<br /></p></LI>
			<LI><p>Désactivez le support Unicode en donnant à la variable \$gc_unicode_encoding la valeur 0 dans le fichier config.inc.php.
			</p></LI>
		</UL>
		");
}
# Get a vocab item, in UTF-8 or a local encoding, depending on the setting of $gc_unicode_encoding
function get_vocab($tag)
{
	global $vocab, $charset_html, $gc_unicode_encoding;

	// Sous Symfony : le traducteur (Devome\Grr\Service\Translation\GrrTranslator) fait tout le travail —
	// langue de l'utilisateur, variables, textes personnalisés. get_vocab() n'est plus qu'un raccourci
	// conservé pour le code de include/ et de l'administration.
	$translator = $GLOBALS['grr_symfony_translator'] ?? null;
	if ($translator instanceof \Symfony\Contracts\Translation\TranslatorInterface) {
		$translation = $translator->trans((string) $tag);

		return $translation !== (string) $tag ? $translation : "(".$tag.")";
	}

	// Hors Symfony (administration, installation, cron) : vocabulaire chargé depuis les mêmes catalogues YAML
	if (class_exists('Hook') && method_exists('Hook', 'Appel')) {
		$vocabModule = Hook::Appel("vocab");
		if (isset($vocabModule["vocab"]) && is_array($vocabModule["vocab"])) {
			$vocab = array_merge($vocab, $vocabModule["vocab"]);
		}
	}

	if (isset($vocab[$tag]) && Settings::get("trad_".$tag) != "")
		return Settings::get("trad_".$tag);

	if (isset($vocab[$tag])) {
		return $gc_unicode_encoding
			? iconv($charset_html, "utf-8", $vocab[$tag])
			: $vocab[$tag];
	}

	return "(".$tag.")";
}

/**
 * Locale des catalogues GRR (translations/messages.<locale>.yaml) à utiliser pour la traduction.
 * Ordre : locale demandée, langue de la session, langue par défaut du site, puis fr-fr.
 * Les codes courts (« en », « fr »...) sont convertis vers le catalogue correspondant (en-gb, fr-fr...).
 */
function grr_translation_locale(?string $locale): string
{
	static $catalogues = null;
	if ($catalogues === null) {
		$catalogues = [];
		foreach (glob(dirname(__DIR__).'/translations/messages.*.yaml') ?: [] as $file) {
			if (preg_match('/^messages\.([a-z]{2}-[a-z]{2})\.yaml$/D', basename($file), $m) === 1)
				$catalogues[] = $m[1];
		}
	}

	$candidats = [$locale, $_SESSION['default_language'] ?? null];
	if (class_exists('Settings'))
		$candidats[] = Settings::get('default_language');

	foreach ($candidats as $candidat) {
		if (!is_string($candidat) || $candidat === '')
			continue;
		$candidat = strtolower(str_replace('_', '-', $candidat));
		if (in_array($candidat, $catalogues, true))
			return $candidat;
		// Code court ou variante régionale inconnue : premier catalogue de la même langue
		$langue = substr($candidat, 0, 2);
		foreach ($catalogues as $catalogue) {
			if (str_starts_with($catalogue, $langue.'-'))
				return $catalogue;
		}
	}

	return 'fr-fr';
}

function get_vocab_admin($tag)
{
	global $trad;
	$trad[$tag] = get_vocab($tag);
}

if (isset($_SESSION['type_month_all']))
	$type_month_all = $_SESSION['type_month_all'];
else
	$type_month_all = "month_all";
?>