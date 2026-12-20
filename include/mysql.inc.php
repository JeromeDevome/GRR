<?php
/**
 * mysql.inc.php
 * Bibliothèque de fonctions pour le support mysql
 * Dernière modification : $Date: 2026-05-14 11:51$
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

if (empty($gc_db_nopersist))
	$GLOBALS['db_c'] = @mysqli_connect('p:'.$dbHost, $dbUser, $dbPass, $dbDb, $dbPort);
else
	$GLOBALS['db_c'] = mysqli_connect($dbHost, $dbUser, $dbPass, $dbDb, $dbPort);
if (!$GLOBALS['db_c'] || !mysqli_select_db ($GLOBALS['db_c'], $dbDb))
{
	// Sous Symfony : une vraie erreur (page d'erreur) plutôt qu'un arrêt du script
	if (!empty($GLOBALS['grr_symfony']))
		throw new \RuntimeException('GRR : connexion à la base de données impossible.');
	echo "\n<p>Database connection failure</p>\n";
	exit;
}
mysqli_query($GLOBALS['db_c'], "SET NAMES UTF8");
mysqli_report(MYSQLI_REPORT_OFF); // comportement par défaut sur php<8.1

/**
 * @param integer $row
 */
function mysqli_result($res, $row, $field = 0)
{
	$res->data_seek($row);
	$datarow = $res->fetch_array();
	return $datarow[$field];
}
// Free a results handle. You need not call this if you call grr_sql_row or
// grr_sql_row_keyed until the row returns 0, since grr_sql_row frees the results
// handle when you finish reading the rows.
function grr_sql_free($r)
{
	if (is_object($r) && $r instanceof mysqli_result && is_resource($r))
		mysqli_free_result($r);
}
/**
 * Signale une requête SQL en échec. L'erreur est toujours journalisée ; en mode debug sous Symfony
 * ($GLOBALS['grr_debug'], posé par GrrApplicationContext), elle lève une exception pour s'afficher
 * avec la page d'erreur de Symfony au lieu de passer inaperçue (valeur de retour 0 ou -1).
 */
function grr_sql_echec($sql, $message = null, ?\Throwable $cause = null)
{
	if ($message === null)
		$message = $cause ? $cause->getMessage() : mysqli_error($GLOBALS['db_c']);
	error_log('GRR - erreur SQL : '.$message.' -- '.$sql);
	if (!empty($GLOBALS['grr_debug']))
		throw new \RuntimeException("Erreur SQL : ".$message."\nRequête : ".$sql, 0, $cause);
}

/* Execute a non-SELECT SQL command (insert/update/delete).
 * Returns the number of tuples affected if OK (a number >= 0).
 * Returns -1 on error; use grr_sql_error to get the error message.
 * Parameters :
 * $sql : a prepared SQL command with $types as types and $params as parameters OR a non-prepared SQL command if $types == $params == NULL
*/
function grr_sql_command($sql, $types=NULL, $params=NULL)
{
    if (class_exists('SecuCsrf', false))
        SecuCsrf::ControlerEcriture($sql);   // protection CSRF des écritures en GET (administration)
    $erreur = null;
    try{
        if(($types == NULL)&&($params == NULL)){
            $res = $GLOBALS['db_c']->query($sql);
            if ($res === false)
                $erreur = mysqli_error($GLOBALS['db_c']);
            $nb = $GLOBALS['db_c']->affected_rows;
        }
        elseif(($types != NULL)&&($params != NULL)){
            $stmt = $GLOBALS['db_c']->prepare($sql);
            if ($stmt === false)
                $erreur = mysqli_error($GLOBALS['db_c']);
            else {
                $stmt->bind_param($types, ...$params);
                if (!$stmt->execute())
                    $erreur = $stmt->error;
                $stmt->store_result();
                $nb = $stmt->affected_rows;
                $stmt->close();
            }
        }
        else
            return -1;  // pourra être amélioré avec php8.2+ où $types peut être omis
    } catch(mysqli_sql_exception $e) {
        $_SESSION['msg_a_afficher'] = $e -> getMessage();
        grr_sql_echec($sql, null, $e);
        return -1;
    }
    if ($erreur !== null) {
        grr_sql_echec($sql, $erreur);
        return -1;
    }
    return $nb;
}
/* Execute an SQL query which should return a single non-negative number value.
 * This is a lightweight alternative to grr_sql_query, good for use with count(*)
 * and similar queries. It returns -1 on error or if the query did not return
 * exactly one value, so error checking is somewhat limited.
 * It also returns -1 if the query returns a single NULL value, such as from
 * a MIN or MAX aggregate function applied over no rows.
 * Parameters :
 * $sql : a prepared SQL command with $types as types and $params as parameters OR a non-prepared SQL command if $types == $params == NULL
 */
function grr_sql_query1($sql, $types = NULL, $params = NULL)
{
    if (class_exists('SecuCsrf', false))
        SecuCsrf::ControlerEcriture($sql);   // protection CSRF des écritures en GET (administration)
    $erreur = null;
    $r = -1;
    try{
        if(($types == NULL)&&($params == NULL)){
            $res = mysqli_query($GLOBALS['db_c'], $sql);
            if ($res === false)
                $erreur = mysqli_error($GLOBALS['db_c']);
            if(!$res || ($res->num_rows != 1) || ($res->field_count != 1) || (($r = $res->fetch_row()[0]) == ""))
              $r = -1;
            if($res) mysqli_free_result($res);
        }
        elseif(($types != NULL)&&($params != NULL)){
            $stmt = $GLOBALS['db_c']->prepare($sql);
            if ($stmt === false)
                $erreur = mysqli_error($GLOBALS['db_c']);
            else {
                $stmt->bind_param($types, ...$params);
                if (!$stmt->execute())
                    $erreur = $stmt->error;
                else {
                    // Mêmes règles que le mode non préparé : exactement une ligne et une colonne,
                    // une valeur NULL (MIN/MAX sur aucune ligne) ou vide donne -1
                    $res = $stmt->get_result();
                    if(!$res || ($res->num_rows != 1) || ($res->field_count != 1)
                        || (($r = $res->fetch_row()[0]) === null) || ($r === ""))
                      $r = -1;
                    if($res) $res->free();
                }
                $stmt->close();
            }
        }
        else
            return null;    // comportement historique : aucun retour si un seul de $types / $params est fourni
    } catch(mysqli_sql_exception $e) {
        grr_sql_echec($sql, null, $e);
        return -1;
    }
    if ($erreur !== null) {
        grr_sql_echec($sql, $erreur);
        return -1;
    }
    return($r);
}
/* Execute an SQL query. Returns a database-dependent result handle,
 * which should be passed back to grr_sql_row or grr_sql_row_keyed to get the results.
 * Returns 0 on error; use grr_sql_error to get the error message.
 * Parameters :
 * $sql : a prepared SQL command with $types as types and $params as parameters OR a non-prepared SQL command if $types == $params == NULL
*/
function grr_sql_query($sql, $types = NULL, $params = NULL)
{
    if (class_exists('SecuCsrf', false))
        SecuCsrf::ControlerEcriture($sql);   // protection CSRF des écritures en GET (administration)
    $erreur = null;
    $res = null;
    try{
        if(($types == NULL)&&($params == NULL)){
            $res = mysqli_query($GLOBALS['db_c'], $sql);
            if ($res === false)
                $erreur = mysqli_error($GLOBALS['db_c']);
        }
        elseif(($types != NULL)&&($params != NULL)){
            $stmt = $GLOBALS['db_c']->prepare($sql);
            if ($stmt === false)
                $erreur = mysqli_error($GLOBALS['db_c']);
            else {
                $stmt->bind_param($types, ...$params);
                if (!$stmt->execute())
                    $erreur = $stmt->error;
                $res = $stmt->get_result();
                $stmt->close();
            }
        }
    } catch(mysqli_sql_exception $e) {
        grr_sql_echec($sql, null, $e);
        return 0;
    }
    if ($erreur !== null) {
        grr_sql_echec($sql, $erreur);
        return 0;
    }
    return($res);
}
/* Prépare une clause IN (...) pour une requête préparée.
 * $valeurs : liste de valeurs ; $type : type mysqli de chacune ('i' par défaut, 's' pour des chaînes)
 * Retourne [marqueurs, types], par exemple ["?,?,?", "iii"], à utiliser ainsi :
 *   list($ph, $types) = grr_sql_in($ids);
 *   grr_sql_query("SELECT ... WHERE id IN ($ph)", $types, array_values($ids));
 * Liste vide : ["NULL", ""], soit IN (NULL) qui ne correspond à aucune ligne.
 */
function grr_sql_in(array $valeurs, $type = 'i')
{
	$n = count($valeurs);
	if ($n == 0)
		return array('NULL', '');
	return array(implode(',', array_fill(0, $n, '?')), str_repeat($type, $n));
}
//retourne la version de mysql
function grr_sql_version()
{
	$r = mysqli_get_server_info($GLOBALS['db_c']);
	return $r;
}

// Return a row from a result. The first row is 0.
// The row is returned as an array with index 0=first column, etc.
// When called with i >= number of rows in the result, cleans up from
// the query and returns 0.
// Typical usage: $i = 0; while ((a = grr_sql_row($r, $i++))) { ... }
/**
 * @param integer $i
 */
function grr_sql_row ($r, $i)
{
	if ($i >= mysqli_num_rows($r))
	{
		mysqli_free_result($r);
		return 0;
	}
	mysqli_data_seek($r, $i);
	return mysqli_fetch_row($r);
}
// Return a row from a result as an associative array keyed by field name.
// The first row is 0.
// This is actually upward compatible with grr_sql_row since the underlying
// routing also stores the data under number indexes.
// When called with i >= number of rows in the result, cleans up from
// the query and returns 0.
/**
 * @param integer $i
 */
function grr_sql_row_keyed ($r, $i)
{
	if ($i >= mysqli_num_rows($r))
	{
		mysqli_free_result($r);
		return 0;
	}
	mysqli_data_seek($r, $i);
	return mysqli_fetch_array($r);
}
// Return the number of rows returned by a result handle from grr_sql_query.
function grr_sql_count ($r)
{
	if (!$r || $r === false) {
		return 0;
	}
	return mysqli_num_rows($r);
}
// Return the value of an autoincrement field from the last insert.
// Must be called right after an insert on that table!
function grr_sql_insert_id()
{
	return mysqli_insert_id($GLOBALS['db_c']);
}
// Return the text of the last error message.
function grr_sql_error()
{
	return mysqli_error($GLOBALS['db_c']);
}
// Acquire a mutual-exclusion lock on the named table. For portability:
// This will not lock out SELECTs.
// It may lock out DELETE/UPDATE/INSERT or not, depending on the implementation.
// It will lock out other callers of this routine with the same name argument.
// It may timeout in 20 seconds and return 0, or may wait forever.
// It returns 1 when the lock has been acquired.
// Caller must release the lock with grr_sql_mutex_unlock().
// Caller must not have more than one mutex at any time.
// Do not mix this with grr_sql_begin()/sql_end() calls.
//
// In MySQL, we avoid table locks, and use low-level locks instead.
function grr_sql_mutex_lock($name)
{
	global $sql_mutex_shutdown_registered, $grr_sql_mutex_unlock_name;
	if (!grr_sql_query1("SELECT GET_LOCK(?, 20)", "s", [(string)$name]))
		return 0;
	$grr_sql_mutex_unlock_name = $name;
	if (empty($sql_mutex_shutdown_registered))
	{
		register_shutdown_function("grr_sql_mutex_cleanup");
		$sql_mutex_shutdown_registered = 1;
	}
	return 1;
}
// Release a mutual-exclusion lock on the named table. See grr_sql_mutex_unlock.
function grr_sql_mutex_unlock($name)
{
	global $grr_sql_mutex_unlock_name;
	grr_sql_query1("SELECT RELEASE_LOCK(?)", "s", [(string)$name]);
	$grr_sql_mutex_unlock_name = "";
}
// Shutdown function to clean up a forgotten lock. For internal use only.
function grr_sql_mutex_cleanup()
{
	global $sql_mutex_shutdown_registered, $grr_sql_mutex_unlock_name;
	if (!empty($grr_sql_mutex_unlock_name))
	{
		grr_sql_mutex_unlock($grr_sql_mutex_unlock_name);
		$grr_sql_mutex_unlock_name = "";
	}
}
// Generate non-standard SQL to output a TIMESTAMP as a Unix-time:
/**
 * @param string $fieldname
 */
function grr_sql_syntax_timestamp_to_unix($fieldname)
{
	return " UNIX_TIMESTAMP($fieldname) ";
}
// Generate non-standard SQL to match a string anywhere in a field's value
// in a case insensitive manner. $s is the un-escaped/un-slashed string.
// In MySQL, REGEXP seems to be case sensitive, so use LIKE instead. But this
// requires quoting of % and _ in addition to the usual.
/*
function grr_sql_syntax_caseless_contains($fieldname, $s, $type_recherche = 1)
{
	$s = SecuChaine::ProtectDataSql($s);
//    $s = str_replace("'", "''", $s);
//    $s = str_replace("\\", "\\\\", $s);
	$s = str_replace("%", "\\%", $s);
	$s = str_replace("_", "\\_", $s);
	if ($type_recherche == 1)
		return " $fieldname LIKE '%$s%' ";
	else
		return " $fieldname NOT LIKE '%$s%' ";
}
function grr_sql_syntax_caseless_contains_overload($fieldname, $s, $id_overload, $type_recherche = 1)
{
	$s = urlencode($s);
	$s = str_replace("%", "\\%", $s);
	$s = str_replace("_", "\\_", $s);
	if ($type_recherche == 1)
		return " $fieldname LIKE '%@".$id_overload."@%$s%@\/".$id_overload."@%' ";
	else
		return " $fieldname NOT LIKE '%@".$id_overload."@%$s%@\/".$id_overload."@%' ";
}
// Utilisé dans language.inc.php
$fichier_mysql_inc_est_present = 1;
*/
?>
