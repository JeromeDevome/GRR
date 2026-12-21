<?php
/**
 * include/securite.class.php
 * fichier Bibliothèque de fonctions de GRR
 * Dernière modification : $Date: 2026-06-01 10:12$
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


/* SecuChaine : Classe de fonctions de sécurisation des données
 * Cette classe regroupe des fonctions de nettoyage et de validation de données, pour réduire les risques de vulnérabilités XSS et SQL injection.
 * Les fonctions de cette classe sont utilisées dans tout le code de GRR pour sécuriser les données entrantes (GET, POST, etc.) avant de les utiliser ou de les stocker.
 * L'utilisation de ces fonctions contribue à renforcer la sécurité globale de l'application en empêchant l'exécution de code malveillant ou l'injection de requêtes SQL dangereuses.
*/
class SecuChaine {

    /*
    CleanInput: Nettoie une chaîne pour limiter les risques XSS (trim, stripslashes, htmlspecialchars).
    CleanLogin: Supprime les caractères non autorisés d’un identifiant utilisateur.
    Alphanumeric: Conserve uniquement les caractères Alphanumericériques, - et _.
    GetFormVar: Récupère une variable GET, POST ou COOKIE avec typage optionnel.
    Numeric: Conserve uniquement les caractères numériques d’une chaîne.
    ProtectDataSql: Protège une donnée contre les injections SQL via mysqli_real_escape_string.
    Unslashes: Supprime les antislashs ajoutés par magic_quotes_gpc.
    UrlInt: Sert à valider et sécuriser une URL interne
    ValideCouleur: Valide et reformate une couleur hexadécimale.
    ValideDate: Vérifie qu’une date respecte un format donné.
    ValideMail: Vérifie la validité syntaxique d’une adresse e-mail.
    ValideNetworkIp: Vérifie la validité d’une ou plusieurs adresses IP.
    ValideNetworkPort: Vérifie qu’un port réseau est compris entre 1 et 65535.
    */

    /* Fonction de nettoyage d'une chaîne de caractères pour réduire les risques de vulnérabilités XSS
     * @param string $data - The input data to clean
     * @return string - The cleaned data
    */
    public static function CleanInput($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    /* Inverse de CleanInput, pour réafficher dans un champ de formulaire (que Twig échappe) un texte enregistré encodé.
     * Décode aussi les valeurs encodées plusieurs fois par des enregistrements successifs.
     * @param string $data - The stored data
     * @return string - The decoded data
    */
    public static function DecodeInput($data){
        $data = (string) $data;
        for ($i = 0; $i < 5; $i++) {
            $decode = htmlspecialchars_decode($data, ENT_QUOTES | ENT_HTML401);
            if ($decode === $data)
                break;
            $data = $decode;
        }
        return $data;
    }
    
    /* Elimine d'une chaîne tous les caractères non autorisés dans un identifiant d'utilisateur [a-zA-Z0-9_@.-]
     * @param string $login - The user login to clean
     * @return string - The cleaned login
    */
    public static function CleanLogin($_login){
        $clean = preg_replace("/[^a-zA-Z0-9_@.-]*/",'',$_login);
        return $clean;
    }

    /* Elimine d'une chaîne tous les caractères non Alphanumericériques, à l'exception de - et _
     * @param string $data - The input data to clean
     * @return string - The cleaned data
    */
    public static function Alphanumeric($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlentities($data);
        $data = preg_replace('/[^A-Za-z0-9\-_]/', '', $data);

        return $data;
    }

    /* récupère les variables passées par GET ou POST ou bien par COOKIE, et leur affecte le type indiqué (int ou string)
     * @param string $nom - The name of the variable to retrieve
     * @param string $type - The expected type of the variable (default is empty, can be 'int' or 'string')
     * @param mixed $default - The default value if the variable is not found
     * @return mixed - The retrieved and typed variable or the default value
    */
    public static function GetFormVar($nom,$type='',$default=NULL){
        $valeur = isset($_GET[$nom])? $_GET[$nom] : (isset($_POST[$nom])? $_POST[$nom] : (isset($_COOKIE[$nom])? $_COOKIE[$nom] : $default));
        if ((isset($valeur)) && (($type =='int')||($type =='string')))
            settype($valeur,$type);
        return $valeur;
    }

    /* récupère les variables passées par GET ou POST ou bien par COOKIE, avec validation de sécurité
     * @param string $nom - The name of the variable to retrieve
     * @param string $type - The expected type of the variable (default is empty, can be 'int', 'string', 'alphanumeric', 'email', 'ip', 'port', 'color')
     * @param mixed $default - The default value if the variable is not found
     * @return mixed - The retrieved and secured variable or the default value
    */
    public static function GetFormVarSecure($nom, $type='', $default=NULL){
        $valeur = isset($_GET[$nom])? $_GET[$nom] : (isset($_POST[$nom])? $_POST[$nom] : (isset($_COOKIE[$nom])? $_COOKIE[$nom] : $default));

        if ((isset($valeur) && $valeur !== '') || isset($default)) { // Si la valeur est vide et qu'aucune par défaut n'est transmise
            switch($type) {
                case 'int':
                    $valeur = SecuChaine::Numeric($valeur);
                   // if ($valeur === '')
                    //    $valeur = $default;
                    break;
                case 'alphanumeric':
                    $valeur = SecuChaine::Alphanumeric($valeur);
                    if ($valeur === '')
                        $valeur = $default;
                    break;
                case 'string':
                    $valeur = SecuChaine::CleanInput($valeur);
                    if ($valeur === '')
                        $valeur = $default;
                    break;
                case 'email':
                    $valeur = trim($valeur);
                    if (!SecuChaine::ValideMail($valeur))
                        $valeur = $default;
                    break;
                case 'ip':
                    if (!SecuChaine::ValideNetworkIp($valeur))
                        $valeur = $default;
                    break;
                case 'port':
                    $valeur = SecuChaine::ValideNetworkPort($valeur);
                    if ($valeur === '')
                        $valeur = $default;
                    break;
                case 'color':
                    $valeur = SecuChaine::ValideCouleur($valeur);
                    if ($valeur === '')
                        $valeur = $default;
                    break;
                default:
                    // Pour les types PHP standards (int, string, etc.)
                    if (in_array($type, ['int', 'integer', 'string', 'bool', 'boolean', 'float', 'double', 'array', 'object'])) {
                        settype($valeur, $type);
                    }
                    break;
            }
        }
        
        return $valeur;
    }

    /* Elimine d'une chaîne tous les caractères non numériques
     * @param string $data - The input data to clean
     * @return int - The cleaned data
    */
    public static function Numeric($data){

        if($data == 'on')
            return 1;
        elseif($data == 'off')
            return 0;

        $data = preg_replace('/(?!^)-|[^\d-]/', '', (string) $data);

        // "" et "-" donnent 0
        return (int) $data;
    }

    /* Transforms a string into a format safe for SQL queries, preventing SQL injection.
     * @param string $_value - The input value to protect
     * @return string - The protected value safe for SQL queries
    */
    public static function ProtectDataSql($_value)
    {
        global $gc_use_function_mysql_real_escape_string;
        //if (get_magic_quotes_gpc())
        if (function_exists('get_magic_quotes_gpc') && @get_magic_quotes_gpc())
            $_value = stripslashes($_value);
        if (!is_numeric($_value) && $_value != null)
            $_value = mysqli_real_escape_string($GLOBALS['db_c'], $_value);

        return $_value;
    }

    /* Removes backslash-escape quoting if PHP is configured to do it with magic_quotes_gpc.
     * Use this whenever you need the actual value of a GET/POST form parameter (which might have special characters) regardless of PHP's magic_quotes_gpc setting.
     * @param string $s - The input string to unescape
     * @return string - The unescaped string
    */
    public static function Unslashes($s)
    {
        if (function_exists('get_magic_quotes_gpc') && @get_magic_quotes_gpc())
            return stripslashes($s);
        else
            return $s;
    }

    /* Sert à valider et sécuriser une URL interne
    * @param string $url - L'url à annalyser
    * @param string $url - L'url nettoyé
    */
    public static function UrlInt($url)
    {
        $parsed = parse_url($url);
        if (!$parsed || (isset($parsed['scheme']) && !in_array($parsed['scheme'], ['http', 'https']))) {
            $url = page_accueil(); // fall back to safe default
        }
        $url = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');

        return $url;
    }

    /* Transforms a string into a valid hexadecimal color format.
     * @param string $entry - The input string to validate as a color
     * @return string - The validated color in hexadecimal format
    */
    public static function ValideCouleur($entry)
    {
        $out = preg_replace('/[^a-fA-F0-9]/','',$entry);
        if (strlen($out)<4)
        {
            $out = '#'.substr($out.'000',0,3);
        }
        else
        {
            $out = '#'.substr($out.'000',0,6);
        }
        return($out);
    }

    /* Retourne true si la date est valide selon le format spécifié, false sinon
     * @param string $date - The input date string to validate
     * @param string $format - The expected date format (default 'Y-m-d H:i:s')
     * @return bool - True if the date is valid, false otherwise
    */
    public static function ValideDate($date, $format = 'Y-m-d H:i:s')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) == $date;
    }

    /* Détermine si l'adresse mail en paramètre est syntaxiquement valable
     * @param string $email - The email address to validate
     * @return bool - True if the email is valid, false otherwise
    */
    public static function ValideMail($email)
    {
        $atom   = '[-a-z0-9!#$%&\'*+\\/=?^_`{|}~]';
            // caractères autorisés avant l'arobase
        $domain = '([a-z0-9]([-a-z0-9]*[a-z0-9]+)?)';
            // caractères autorisés après l'arobase (nom de domaine)
        $regex = '/^' . $atom . '+' . '(\.' . $atom . '+)*' . '@' . '(' . $domain . '{1,63}\.)+' . $domain . '{2,63}$/i';
        if (preg_match($regex, $email))
            return true;
        else {
            $regex2 = '/^' . $atom . '+' . '(\.' . $atom . '+)*' . '@' . 'localhost/i';
            return preg_match($regex2, $email);
        }
    }

    /* Contrôle validité ip
     * @param string $input - The IP address to validate
     * @return bool - True if the IP is valid, false otherwise
    */
    public static function ValideNetworkIp($input) {
        $pattern = '/^(\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})(;\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})*$/';

        if (preg_match($pattern, $input)) {
            $ips = explode(';', $input);
            foreach ($ips as $ip) {
                if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                    return false;
                }
            }
            return true;
        }
        return false;
    }

    /* Contrôle validité port réseau
     * @param string $port - The network port to validate
     * @return int|string - The valid port number if valid, empty string otherwise
    */
    public static function ValideNetworkPort($port) {
        $port = intval($port);
        if ($port >= 1 && $port <= 65535) {
            return $port;
        }
        return '';
    }

}

/* SecuAccess : Classe de fonctions de contrôle d'accès des utilisateurs
 * Cette classe regroupe des fonctions de vérification des droits d'accès des utilisateurs à différentes fonctionnalités de GRR, en fonction de leur rôle et de leurs permissions.
 * Les fonctions de cette classe sont utilisées dans tout le code de GRR pour contrôler l'accès aux pages, aux actions, et aux données sensibles, afin de garantir que seuls les utilisateurs autorisés peuvent effectuer certaines opérations.
 * L'utilisation de ces fonctions contribue à renforcer la sécurité globale de l'application en empêchant les accès non autorisés et en protégeant les données sensibles.
 * Elle ne gère pas les limites de réservations.
*/
class SecuAccess {

    /*
    CheckAccess: Vérifie qu’un utilisateur possède un niveau d’accès minimal.
    DisplayMail: Vérifie si l’utilisateur peut voir les adresses e-mail.
    IsAllowedModify_SSO: Vérifie si un utilisateur SSO peut modifier ses informations.
    IsAllowedToModifyEmail: Vérifie si l’utilisateur peut modifier son e-mail.
    IsAllowedToModifyMdp: Vérifie si l’utilisateur peut modifier son mot de passe.
    IsAllowedToModifyProfil: Vérifie si l’utilisateur peut modifier son profil.
    IsAllowedToModifyResa: Vérifie si l’utilisateur peut modifier/supprimer une réservation.
    ResourcesNotBookingForUser: Retourne les ressources où l’utilisateur ne peut pas réserver.
    UserArea: Vérifie l’accès d’un utilisateur à un domaine/zone.
    UserBookingResourceRestrict: Vérifie l’autorisation de réservation sur une ressource restreinte.
    UserLevel: Retourne le niveau de droits d’un utilisateur.
    UserResource: Vérifie l’accès d’un utilisateur à une ressource.
    UserSearch: Vérifie l’accès à l’outil de recherche.
    UserSheetReservation: Vérifie l’accès à la fiche de réservation d’une ressource.
    UserSheetResource: Vérifie l’accès à la fiche descriptive d’une ressource.
    UserSite: Vérifie l’accès d’un utilisateur à un site.
    VisitorBookingResource: Vérifie si un visiteur peut réserver une ressource.
    */

    /* Fonction de verification d'access
     * @param int $level
     * @param string $back
     * @return void
    */
    public static function CheckAccess($level, $back)
    {
        if (SecuAccess::UserLevel(getUserName(), -1, 'area') < $level)
        {
            showAccessDenied($back);
            grr_fin_page();
        }
    }

    /* Vérifier l'accès à l'adresse email
     * @param string $user : le login de l'utilisateur
     * @param int $id_room : l'id de la ressource
     * @return bool
    */
    public static function DisplayMail($user, $id_room)
    {
        if (SecuAccess::UserLevel($user,$id_room) >= Settings::get("display_level_email"))
            return true;
        else
            return false;
    }

    /* Vérifie si utilisateur autorisé à changer ses noms et prénoms et mail
     * @return bool - True if allowed, false otherwise
    */
    private static function IsAllowedModify_SSO()
    {
        if (Settings::get("sso_IsNotAllowedModify")=="y")
        {
            $source = grr_sql_query1("SELECT source FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [(string)getUserName()]);
            if ($source == "ext")
                return false;
            else
                return true;
        }
        else
            return true;
    }

    /* Vérifie que l'utilisateur est autorisé à changer son email
     * @return bool - True if allowed, false otherwise
    */
    public static function IsAllowedToModifyEmail()
    {
        if (!(SecuAccess::IsAllowedModify_SSO()))
            return false;
            // l'utilisateur connecté n'a pas le niveau suffisant pour modifier son compte
        if (SecuAccess::UserLevel(getUserName(),-1) < Settings::get("allow_users_modify_email"))
            return false;
        else
            return true;
    }

    /* Vérifie que l'utilisateur est autorisé à changer ses numéros de téléphone (mobile et fixe)
     * @return bool - True if allowed, false otherwise
    */
    public static function IsAllowedToModifyTelephone()
    {
        if (!(SecuAccess::IsAllowedModify_SSO()))
            return false;
            // l'utilisateur connecté n'a pas le niveau suffisant pour modifier son compte
        return SecuAccess::UserLevel(getUserName(), -1) >= Settings::get("allow_users_modify_telephone");
    }

    /* Vérifie que l'utilisateur est autorisé à changer son mot de passe
     * @return bool - True if allowed, false otherwise
    */
    public static function IsAllowedToModifyMdp() {
            // l'utilisateur connecté n'a pas le niveau suffisant pour modifier son compte
        if (SecuAccess::UserLevel(getUserName(), -1) < Settings::get("allow_users_modify_mdp"))
            return false;
        else if ((Settings::get("sso_statut") != "") or (Settings::get("ldap_statut") != '') or (Settings::get("imap_statut") != ''))
        {
                // ou bien on est dans un environnement SSO ou ldap et l'utilisateur n'est pas un utilisateur local
            $source = grr_sql_query1("SELECT source FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [(string)getUserName()]);
            if ($source == "ext")
                return false;
            else
                return true;
        }
        else
            return true;
    }
    /* Vérifie que l'utilisateur est autorisé à changer ses noms et prénoms
     * @return bool - True if allowed, false otherwise
    */
    public static function IsAllowedToModifyProfil()
    {
        if (!(SecuAccess::IsAllowedModify_SSO()))
            return false;
            // l'utilisateur connecté n'a pas le niveau suffisant pour modifier son compte
        if (SecuAccess::UserLevel(getUserName(),-1) < Settings::get("allow_users_modify_profil"))
            return false;
        else
            return true;
    }

    /* Fonction qui retourne 1 si l'utilisateur a le droit de modifier ou supprimer la réservation d'id $id, 0 sinon
     * @param string $user
     * @param int $id
     * @return int
    */
    public static function IsAllowedToModifyResa($user, $id)
    {
        if (Settings::get("allow_gestionnaire_modify_del") == 0)
            $temp = 3;
        else
            $temp = 2;
        $sql = "SELECT room_id, create_by, beneficiaire, dont_allow_modify, who_can_book, qui_peut_reserver_pour 
                FROM ".TABLE_PREFIX."_entry JOIN ".TABLE_PREFIX."_room ON room_id = ".TABLE_PREFIX."_room.id
                WHERE ".TABLE_PREFIX."_entry.id = ?";
        $res = grr_sql_query($sql, "i", [(int)$id]);
        if (!$res)
            fatal_error(0, grr_sql_error());
        elseif (grr_sql_count($res) == 0) // réservation inconnue
            fatal_error(1, get_vocab('invalid_entry_id'));
        else {
            $data = grr_sql_row_keyed($res,0);
            grr_sql_free($res);
            if (SecuAccess::UserLevel($user,$data['room_id']) > $temp)
                return 1; // Modifications permises si l'utilisateur a les droits suffisants
            else {
                $user_can_book = $data['who_can_book'] || SecuAccess::UserBookingResourceRestrict($user,$data['room_id']);
                $createur = strtolower($data['create_by']);
                $beneficiaire = strtolower($data['beneficiaire']);
                $utilisateur = strtolower($user);
                /* Dans l'étude du cas d'un utilisateur sans droits particuliers, quatre possibilités :
                Cas 1 : l'utilisateur (U) n'est ni le créateur (C) ni le bénéficiaire (B)
                    R1 -> on retourne 0
                Cas 2 : U=B et U<>C  ou ...
                Cas 3 : U=B et U=C
                    R2 -> on retourne 0 si personne hormis les gestionnaires et les administrateurs ne peut modifier ou supprimer ses propres réservations.
                    R3 -> on retourne $user_can_book selon les droits de l'utilisateur sur la ressource
                Cas 4 : U=C et U<>B
                    R4 -> on retourne 0 si personne hormis les gestionnaires et les administrateurs ne peut modifier ou supprimer ses propres réservations.
                    -> sinon
                        R5 -> on retourne $user_can_book selon les droits de l'utilisateur U sur la ressource et s'il peut réserver la ressource pour B
                        R6 -> on retourne 0 sinon (si on permettait à U d'éditer la résa, il ne pourrait de toute façon pas la modifier)*/
                if (($utilisateur != $beneficiaire) && ($utilisateur != $createur)) // cas 1
                    return 0;
                elseif ($utilisateur == $beneficiaire) // cas 2 et 3
                {
                    if (SecuAccess::UserLevel($user, $data['room_id']) > 2) 
                        return 1; // un gestionnaire de ressource peut toujours modifier ses propres réservations
                    elseif ($data['dont_allow_modify'] == 'y')
                        return 0; // un simple utilisateur ne peut pas modifier ses propres réservations
                    else 
                        return $user_can_book;
                }
                elseif ($utilisateur == $createur) // cas 4
                {
                    if (SecuAccess::UserLevel($user, $data['room_id']) > 2) 
                        return 1; // un gestionnaire de ressource peut toujours modifier ses propres réservations
                    elseif ($data['dont_allow_modify'] == 'y')
                        return 0; // un simple utilisateur ne peut pas modifier ses propres réservations
                    else
                    {
                        if (SecuAccess::UserLevel($user, $data['room_id']) >= $data['qui_peut_reserver_pour'])
                            return $user_can_book;
                        else
                            return 0;
                    }
                }
            }
        }
    }

    /* Détermine les ressources dans lesquelles l'utilisateur ne peut pas réserver (droits insuffisants ou ressource restreinte)
     * @param string $user - l'identifiant de l'utilisateur
     * @return array - la liste des identifiants des ressources dans lesquelles l'utilisateur ne peut
    */
    public static function ResourcesNotBookingForUser($user){
        $rooms_no_book = array();
        $sql = "SELECT id,who_can_see,who_can_book FROM ".TABLE_PREFIX."_room";
        $rooms = grr_sql_query($sql);
        if (!$rooms)
            fatal_error(0,grr_sql_error());
        while($room = mysqli_fetch_array($rooms)){
            $auth_level = SecuAccess::UserLevel($user,$room['id']);
            if ($auth_level < $room['who_can_see'])
                $rooms_no_book[] = $room['id'];
            elseif (!$room['who_can_book']){ // ressource restreinte
                // COUNT plutôt que grr_sql_query1 sur login : un utilisateur peut être autorisé plusieurs fois (individuellement et/ou par un ou plusieurs groupes),
                // et grr_sql_query1 renvoie -1 dès qu'il y a plusieurs lignes
                if (!SecuAccess::UserBookingResourceRestrict($user, $room['id']) && ($auth_level < 3)){ // un gestionnaire de ressource peut toujours accéder !
                    $rooms_no_book[] = $room['id'];
                }
            }
        }
        return $rooms_no_book;
    }

    /* Determines if the user access area
     * @param string $user - The user login
     * @param int $id - Which area are we checking
     * @return int - 1 if access is granted, 0 otherwise
    */
    public static function UserArea($user,$id)
    {
        if ($id == '')
            return 0;
        $sql = "SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE (login = ? and statut='administrateur')";
        $res = grr_sql_query($sql, "s", [(string)$user]);
        if (grr_sql_count($res) != "0")
            return 1;
        if (Settings::get("module_multisite") == 1)
        {
            $id_site = mrbsGetAreaSite($id);
            $sql = "SELECT login FROM ".TABLE_PREFIX."_j_useradmin_site j WHERE j.id_site = ? AND j.login = ?";
            $res = grr_sql_query($sql, "is", [(int)$id_site, (string)$user]);
            if (grr_sql_count($res) != "0")
                return 1;
        }
        $sql = "SELECT id FROM ".TABLE_PREFIX."_area WHERE (id = ? and access='r')";
        $res = grr_sql_query($sql, "i", [(int)$id]);
        $test = grr_sql_count($res);
        if ($test == "0")
            return 1;
        else
        {
            $sql2 = "SELECT login FROM ".TABLE_PREFIX."_j_user_area WHERE (login = ? and id_area = ?)";
            $res2 = grr_sql_query($sql2, "si", [(string)$user, (int)$id]);
            $test2 = grr_sql_count($res2);
            if ($test2 != "0")
                return 1;
            else
                return 0;
        }
    }

    /* A utiliser avec une ressource restreinte : détermine si $user est autorisé à réserver dans $room
     * @param string $user - l'identifiant de l'utilisateur
     * @param int $room - l'identifiant de la ressource
     * @return int - 1 si l'utilisateur a le droit de réserver la ressource, 0 sinon
    */
    public static function UserBookingResourceRestrict($user,$room){
        $sql = "SELECT COUNT(*) FROM ".TABLE_PREFIX."_j_userbook_room WHERE (login = ? AND id_room = ?)";
        $test = grr_sql_query1($sql, "si", [(string)$user, (int)$room]);
        return ($test > 0);
    }


    /* Determines the user's access level
     * @param string $user - The user login
     * @param int $id - The resource or area ID to check
     * @param string $type - Optional argument: 'room' (default) if $id refers to a resource, 'area' if $id refers to an area
     * @return int - The user's access level (0: No access, 1: Visitor, 2: User, 3: Resource manager, 4: Area administrator, 5: Site administrator, 6: General admin)
    */
    public static function UserLevel($user, $id, $type = 'room')
    {
        //user level '0': User not logged in, or User value is NULL (getUserName()='')
        if (!isset($user) || ($user == ''))
            return 0;
        // On vient lire le statut de l'utilisateur courant dans la database
        $sql = "SELECT statut FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ? AND etat='actif'";
        $res = grr_sql_query($sql, "s", [(string)$user]);
        $nbraw = grr_sql_count($res);
        //user level '0': User not defined in database
        if (!$res || $nbraw == 0)
            return 0;
        // On vient lire le résultat de la requète
        $status = grr_sql_row($res,$nbraw-1);
        //user level '0': Same User defined multiple time in database !!!
        if ($status === 0)
            return 0;
        // Teste si le type concerne la gestion des utilisateurs
        if ($type === 'user')
        {
            if (strtolower($status[0]) == 'gestionnaire_utilisateur')
                return 1;
            else
                return 0;
        }
        switch (strtolower($status[0]))
        {
            case 'visiteur':
            return 1;
            case 'administrateur':
            return 6;
            default:
            break;
        }
        if ((strtolower($status[0]) == 'utilisateur') || (strtolower($status[0]) == 'gestionnaire_utilisateur'))
        {
            if ($type == 'room')
            {
                // On regarde si l'utilisateur est administrateur du site auquel la ressource $id appartient
                // calcul de l'id du domaine
                $id_area = grr_sql_query1("SELECT area_id FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [(int)$id]);
                // calcul de l'id du site
                $id_site = grr_sql_query1("SELECT id_site FROM ".TABLE_PREFIX."_j_site_area  WHERE id_area = ?", "i", [(int)$id_area]);
                if (Settings::get("module_multisite") == 1)
                {
                    $res3 = grr_sql_query("SELECT login FROM ".TABLE_PREFIX."_j_useradmin_site j WHERE j.id_site = ? AND j.login = ?", "is", [(int)$id_site, (string)$user]);
                    if (grr_sql_count($res3) > 0)
                    {
                        grr_sql_free($res3);
                        return 5;
                    }
                }
                // On regarde si l'utilisateur est administrateur du domaine auquel la ressource $id appartient
                $res3 = grr_sql_query("SELECT u.login
                    FROM ".TABLE_PREFIX."_utilisateurs u, ".TABLE_PREFIX."_j_useradmin_area j
                    WHERE (u.login=j.login AND j.id_area = ? AND u.login = ?)", "is", [(int)$id_area, (string)$user]);
                if (grr_sql_count($res3) > 0)
                    return 4;
                // On regarde si l'utilisateur est gestionnaire des réservations pour une ressource
                $str_res2 = "SELECT *
                FROM ".TABLE_PREFIX."_utilisateurs u, ".TABLE_PREFIX."_j_user_room j
                WHERE u.login=j.login and u.login = ? ";
                $types_res2 = "s";
                $params_res2 = [(string)$user];
                if ($id!=-1)
                {
                    $str_res2.="AND j.id_room = ?";
                    $types_res2 .= "i";
                    $params_res2[] = (int)$id;
                }
                $res2 = grr_sql_query($str_res2, $types_res2, $params_res2);
                if (grr_sql_count($res2) > 0)
                    return 3;
                // Sinon il s'agit d'un simple utilisateur
                return 2;
            }
            // On regarde si l'utilisateur est administrateur d'un domaine
            if ($type == 'area')
            {
                if ($id == '-1')
                {
                    if (Settings::get("module_multisite") == 1)
                    {
                    //On regarde si l'utilisateur est administrateur d'un site quelconque
                        $res2 = grr_sql_query("SELECT u.login
                            FROM ".TABLE_PREFIX."_utilisateurs u JOIN ".TABLE_PREFIX."_j_useradmin_site j ON u.login=j.login
                            WHERE u.login = ?", "s", [(string)$user]);
                        if (grr_sql_count($res2) > 0)
                            return 5;
                    }
                    //On regarde si l'utilisateur est administrateur d'un domaine quelconque
                    $res2 = grr_sql_query("SELECT u.login
                        FROM ".TABLE_PREFIX."_utilisateurs u JOIN ".TABLE_PREFIX."_j_useradmin_area j ON u.login=j.login
                        WHERE u.login = ?", "s", [(string)$user]);
                    if (grr_sql_count($res2) > 0)
                        return 4;
                }
                else
                {
                    if (Settings::get("module_multisite") == 1)
                    {
                    // On regarde si l'utilisateur est administrateur du site auquel le domaine $id appartient
                        $id_site = grr_sql_query1("SELECT id_site FROM ".TABLE_PREFIX."_j_site_area  WHERE id_area = ?", "i", [(int)$id]);
                        $res3 = grr_sql_query("SELECT login FROM ".TABLE_PREFIX."_j_useradmin_site j WHERE j.id_site = ? AND j.login = ?", "is", [(int)$id_site, (string)$user]);
                        if (grr_sql_count($res3) > 0)
                            return 5;
                    }
                    //On regarde si l'utilisateur est administrateur du domaine dont l'id est $id
                    $res3 = grr_sql_query("SELECT u.login
                        FROM ".TABLE_PREFIX."_utilisateurs u JOIN ".TABLE_PREFIX."_j_useradmin_area j ON u.login=j.login
                        WHERE (j.id_area = ? and u.login = ?)", "is", [(int)$id, (string)$user]);
                    if (grr_sql_count($res3) > 0)
                        return 4;
                }
                // Sinon il s'agit d'un simple utilisateur
                return 2;
            }
            // On regarde si l'utilisateur est administrateur d'un site
            if (($type == 'site') and (Settings::get("module_multisite") == 1))
            {
                if ($id == '-1')
                {
                    //On regarde si l'utilisateur est administrateur d'un site quelconque
                    $res2 = grr_sql_query("SELECT u.login
                        FROM ".TABLE_PREFIX."_utilisateurs u JOIN ".TABLE_PREFIX."_j_useradmin_site j ON u.login=j.login
                        WHERE (u.login = ?)", "s", [(string)$user]);
                    if (grr_sql_count($res2) > 0)
                        return 5;
                }
                else
                {
                    //On regarde si l'utilisateur est administrateur du site dont l'id est $id
                    $res3 = grr_sql_query("SELECT u.login
                        FROM ".TABLE_PREFIX."_utilisateurs u JOIN ".TABLE_PREFIX."_j_useradmin_site j ON u.login=j.login
                        WHERE (j.id_site = ? and u.login = ?)", "is", [(int)$id, (string)$user]);
                    if (grr_sql_count($res3) > 0)
                        return 5;
                }
                // Sinon il s'agit d'un simple utilisateur
                return 2;
            }
        }
    }

    /* Vérifier l'accès à la ressource
    * @param string $user : le login de l'utilisateur
    * @param int $id_room : l'id de la ressource
    * @return bool|array
    */
    public static function UserResource($user, $id_room)
    {
        if ($id_room != 'all')
        {
            $who_can_see = grr_sql_query1("SELECT who_can_see FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [(int)$id_room]);
            if (SecuAccess::UserLevel($user,$id_room) >= $who_can_see)
                return true;
            else
                return false;
        }
        else
        {
            $tab_rooms_noaccess = array();
            $sql = "SELECT id, who_can_see FROM ".TABLE_PREFIX."_room";
            $res = grr_sql_query($sql);
            if (!$res)
                fatal_error(0, grr_sql_error());
            foreach($res as $row)
            {
                if (SecuAccess::UserLevel($user,$row['id']) < $row['who_can_see'])
                    $tab_rooms_noaccess[] = $row['id'];
            }
            return $tab_rooms_noaccess;
        }
    }

    /* Vérifier l'accès à l'outil de recherche
     * @param string $user : le login de l'utilisateur
     * @param int $id_room : l'id de la ressource
     * @return bool
     */
    public static function UserSearch($user)
    {
        if (SecuAccess::UserLevel($user,-1) >= Settings::get("allow_search_level"))
            return true;
        return false;
    }

    /* Vérifier l'accès à la fiche de réservation d'une ressource
     * @param string $user : le login de l'utilisateur
     * @param int $id_room : l'id de la ressource
     * @return bool
     */
    public static function UserSheetReservation($user, $id_room)
    {
            if (SecuAccess::UserLevel($user, $id_room) >= Settings::get("acces_fiche_reservation"))
            return true;
        return false;
    }


    /* Vérifier l'accès à la visualisation de la fiche d'une ressource
     * @param string $user : le login de l'utilisateur
     * @param int $id_room : l'id de la ressource
     * @return bool
     */
    public static function UserSheetResource($user, $id_room)
    {
        $show_fic_room = grr_sql_query1("SELECT show_fic_room FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [(int)$id_room]);
        if ($show_fic_room == "y")
        {
            if (SecuAccess::UserLevel($user,$id_room) >= Settings::get("visu_fiche_description"))
                return true;
            return false;
        }
        return false;
    }

    /* Determines if the user access site
     * @param string $user - The user login
     * @param int $id - Which site are we checking
     * @return int - 1 if access is granted, 0 otherwise
    */
    public static function UserSite($user,$id)
    {
        if ($id == '')
            return 0;
        $sql = "SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE (login = ? and statut='administrateur')";
        $res = grr_sql_query($sql, "s", [(string)$user]);
        if (grr_sql_count($res) != "0")
            return 1;
        if (Settings::get("module_multisite") == 1)
        {
            $id_site = mrbsGetAreaSite($id);
            $sql = "SELECT login FROM ".TABLE_PREFIX."_j_useradmin_site j WHERE j.id_site = ? AND j.login = ?";
            $res = grr_sql_query($sql, "is", [(int)$id_site, (string)$user]);
            if (grr_sql_count($res) != "0")
                return 1;
        }
        $sql = "SELECT id FROM ".TABLE_PREFIX."_site WHERE (id = ? and access='r')";
        $res = grr_sql_query($sql, "i", [(int)$id]);
        $test = grr_sql_count($res);
        if ($test == "0")
            return 1;
        else
        {
            $sql2 = "SELECT login FROM ".TABLE_PREFIX."_j_user_site WHERE (login = ? and id_site = ?)";
            $res2 = grr_sql_query($sql2, "si", [(string)$user, (int)$id]);
            $test2 = grr_sql_count($res2);
            if ($test2 != "0")
                return 1;
            else
            {
                $sql3 = "SELECT login FROM ".TABLE_PREFIX."_j_group_site gs 
                JOIN ".TABLE_PREFIX."_utilisateurs_groupes ug on ug.idgroupes = gs.idgroupes 
                WHERE (ug.login = ? and gs.id_site = ?)";
                $res3 = grr_sql_query($sql3, "si", [(string)$user, (int)$id]);
                $test3 = grr_sql_count($res3);
                if ($test3 != "0")
                    return 1;
                else
                    return 0;
            }
        }
    }

    /* Determine si un utitilisateur avec le statut visiteur peut réserver une ressource
    * @param string $user - l'identifiant de l'utilisateur
    * @param int $id_room - l'identifiant de la ressource
    * @return int - 1 si l'utilisateur a le droit de réserver la ressource, 0 sinon
    */
    public static function VisitorBookingResource($user,$id_room)
    {
        global $gc_id_room_autorise;

        if ((!isset($user)) || (!isset($id_room))) //
            return 0;
        $res = grr_sql_query("SELECT statut FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [(string)$user]);
        if (!$res || grr_sql_count($res) == 0) // L'utilisateur n'existe pas ou erreur de requete
            return 0;
        $status = mysqli_fetch_row($res);
        if (strtolower($status[0]) == 'visiteur') // L'utilisateur est un visiteur, on regarde s'il a accès à la ressource
        {
            if ((in_array($id_room,$gc_id_room_autorise)) && ($gc_id_room_autorise != ""))
                return 1;
            else
                return 0;
        }
        return 0;
    }

}

/* SecuCrypto : chiffrement réversible des mots de passe de configuration que GRR doit pouvoir réutiliser (serveur SMTP...)
 * Ces mots de passe ne peuvent pas être hachés : ils doivent être renvoyés en clair au serveur distant.
 * Chiffrement AES-256-GCM (OpenSSL) avec la clé $gx_cleSecrete de personnalisation/connect.inc.php, stockée hors de la base.
 * Une valeur chiffrée commence par "enc:v1:" ; une valeur sans ce préfixe est une valeur en clair (anciennes versions, clé absente).
 * Protège contre la fuite de la base (sauvegarde, export, injection SQL), pas contre un accès aux fichiers du serveur.
*/
class SecuCrypto {

    const PREFIXE = 'enc:v1:';
    const CHIFFREMENT = 'aes-256-gcm';
    const LONGUEUR_MIN_CLE = 32;

    const CLE_OK = 0;
    const CLE_ABSENTE = 1;
    const CLE_TROP_COURTE = 2;
    const OPENSSL_ABSENT = 3;

    private static $cle = null;

    /* Clé secrète $gx_cleSecrete de personnalisation/connect.inc.php.
     * Lue dans une portée isolée : connect.inc.php peut avoir été inclus depuis une méthode (contexte Symfony),
     * ses variables ne sont alors pas globales.
    */
    public static function Cle(){
        if (self::$cle === null) {
            $fichier = dirname(__DIR__).'/personnalisation/connect.inc.php';
            $cle = is_file($fichier) ? (static function ($f) { include $f; return $gx_cleSecrete ?? ''; })($fichier) : '';
            self::$cle = is_string($cle) ? $cle : '';
        }
        return self::$cle;
    }

    /* Force la clé (tests) ; null pour la relire dans connect.inc.php */
    public static function DefinirCle($cle){
        self::$cle = $cle;
    }

    /* Etat de la clé secrète : une des constantes CLE_OK, CLE_ABSENTE, CLE_TROP_COURTE, OPENSSL_ABSENT */
    public static function EtatCle(){
        $cle = self::Cle();
        if ($cle === '')
            return self::CLE_ABSENTE;
        if (strlen($cle) < self::LONGUEUR_MIN_CLE)
            return self::CLE_TROP_COURTE;
        if (!function_exists('openssl_encrypt') || !in_array(self::CHIFFREMENT, openssl_get_cipher_methods(), true))
            return self::OPENSSL_ABSENT;
        return self::CLE_OK;
    }

    public static function CleValide(){
        return self::EtatCle() === self::CLE_OK;
    }

    public static function EstChiffre($valeur){
        return is_string($valeur) && strncmp($valeur, self::PREFIXE, strlen(self::PREFIXE)) === 0;
    }

    /* Clé AES de 256 bits dérivée de $gx_cleSecrete (quelle que soit sa forme : hexadécimal, texte...) */
    private static function CleBinaire(){
        return hash_hmac('sha256', 'GRR-SecuCrypto-v1', self::Cle(), true);
    }

    /* Chiffre une valeur. Sans clé valide, la valeur est retournée en clair (comportement des anciennes versions). */
    public static function Chiffre($clair){
        $clair = (string) $clair;
        if ($clair === '' || !self::CleValide())
            return $clair;
        $iv = random_bytes(12);
        $tag = '';
        $chiffre = openssl_encrypt($clair, self::CHIFFREMENT, self::CleBinaire(), OPENSSL_RAW_DATA, $iv, $tag, '', 16);
        if ($chiffre === false)
            return $clair;
        return self::PREFIXE.base64_encode($iv.$tag.$chiffre);
    }

    /* Déchiffre une valeur. Une valeur en clair est retournée telle quelle.
     * Retourne false si la valeur est chiffrée mais illisible (clé absente ou modifiée, valeur altérée).
    */
    public static function Dechiffre($valeur){
        $valeur = (string) $valeur;
        if (!self::EstChiffre($valeur))
            return $valeur;
        if (!self::CleValide())
            return false;
        $brut = base64_decode(substr($valeur, strlen(self::PREFIXE)), true);
        if ($brut === false || strlen($brut) < 28)
            return false;
        $clair = openssl_decrypt(substr($brut, 28), self::CHIFFREMENT, self::CleBinaire(), OPENSSL_RAW_DATA, substr($brut, 0, 12), substr($brut, 12, 16));
        return $clair;
    }

    /* Valeur d'une variable définie dans un fichier PHP de configuration (personnalisation/config_ldap.inc.php...),
     * lue dans une portée isolée. Retourne null si le fichier ou la variable n'existe pas.
    */
    public static function LireVariableFichier($fichier, $variable){
        if (!is_file($fichier))
            return null;
        $valeur = (static function ($f, $v) { include $f; return isset($$v) ? $$v : null; })($fichier, $variable);
        return is_string($valeur) ? $valeur : null;
    }

    /* Chiffre sur place un mot de passe encore en clair dans un fichier PHP de configuration.
     * La ligne « $variable = '...'; » est réécrite ; le fichier est restauré si la relecture ne redonne pas le mot de passe.
     * Retourne true si le fichier a été modifié.
    */
    public static function ChiffrerVariableFichier($fichier, $variable){
        if (!self::CleValide() || !is_file($fichier) || !is_writable($fichier))
            return false;
        $clair = self::LireVariableFichier($fichier, $variable);
        if ($clair === null || $clair === '' || self::EstChiffre($clair))
            return false;
        $contenu = file_get_contents($fichier);
        $motif = '/^([ \t]*\$'.preg_quote($variable, '/').'[ \t]*=[ \t]*)[^\r\n]*;[ \t]*$/m';
        if ($contenu === false || preg_match_all($motif, $contenu) !== 1)
            return false;
        $chiffre = self::Chiffre($clair);
        $nouveau = preg_replace_callback($motif, function ($m) use ($chiffre) { return $m[1].var_export($chiffre, true).';'; }, $contenu);
        if (@file_put_contents($fichier, $nouveau, LOCK_EX) === false)
            return false;
        if (function_exists('opcache_invalidate'))
            @opcache_invalidate($fichier, true);
        if (self::Dechiffre((string) self::LireVariableFichier($fichier, $variable)) !== $clair) {
            @file_put_contents($fichier, $contenu, LOCK_EX);
            if (function_exists('opcache_invalidate'))
                @opcache_invalidate($fichier, true);
            return false;
        }
        return true;
    }

}

/* SecuCsrf : protection des formulaires contre la falsification de requête inter-sites (CSRF)
 * Un jeton aléatoire est conservé en session. Chaque formulaire POST le renvoie dans le champ caché « csrf_jeton »
 * ({{ csrf_champ() }} dans Twig, SecuCsrf::Champ() en PHP), chaque appel AJAX dans l'en-tête « X-CSRF-Token »
 * (ajouté par $.ajaxSetup dans les gabarits, à partir de la balise <meta name="csrf-token">).
 * Le contrôle est fait de façon centrale : admin/admin.php et include/grr_application_bootstrap.inc.php.
 * Mode réglé par $gc_csrf_mode (include/config.inc.php) : 0 désactivé, 1 journalisation seule, 2 blocage (refus en 403).
*/
class SecuCsrf {

    const CLE_SESSION = 'grr_csrf_jeton';
    const CHAMP = 'csrf_jeton';
    const ENTETE = 'HTTP_X_CSRF_TOKEN';

    const MODE_DESACTIVE = 0;
    const MODE_JOURNAL = 1;
    const MODE_BLOCAGE = 2;

    /* Jeton de la session, créé au premier appel.
     * Session déjà fermée (session_write_close) : jeton encore présent dans $_SESSION, sinon chaîne vide.
    */
    public static function Jeton(){
        if (session_status() !== PHP_SESSION_ACTIVE)
            return (isset($_SESSION[self::CLE_SESSION]) && is_string($_SESSION[self::CLE_SESSION])) ? $_SESSION[self::CLE_SESSION] : '';
        if (empty($_SESSION[self::CLE_SESSION]) || !is_string($_SESSION[self::CLE_SESSION]))
            $_SESSION[self::CLE_SESSION] = bin2hex(random_bytes(32));
        return $_SESSION[self::CLE_SESSION];
    }

    /* Champ caché à placer dans chaque formulaire POST */
    public static function Champ(){
        return '<input type="hidden" name="'.self::CHAMP.'" value="'.htmlspecialchars(self::Jeton(), ENT_QUOTES).'" />';
    }

    /* Jeton reçu (champ du formulaire, sinon en-tête HTTP), comparé à celui de la session */
    public static function Valide(){
        $attendu = (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION[self::CLE_SESSION])) ? $_SESSION[self::CLE_SESSION] : '';
        $recu = isset($_POST[self::CHAMP]) ? $_POST[self::CHAMP] : (isset($_SERVER[self::ENTETE]) ? $_SERVER[self::ENTETE] : (isset($_GET[self::CHAMP]) ? $_GET[self::CHAMP] : ''));
        return is_string($attendu) && $attendu !== '' && is_string($recu) && hash_equals($attendu, $recu);
    }

    /* Requête modifiant des données : tout sauf GET, HEAD et OPTIONS */
    public static function RequeteAControler(){
        $methode = strtoupper(isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET');
        return !in_array($methode, array('GET', 'HEAD', 'OPTIONS'), true);
    }

    /* Garde d'écriture : activée avant d'exécuter un contrôleur (admin/admin.php). Une requête GET sans jeton valide
     * qui écrit en base (grr_sql_command, ou grr_sql_query / grr_sql_query1 avec INSERT, UPDATE, DELETE…) est signalée,
     * et refusée en mode blocage. Les liens d'action en GET portent donc le jeton : ?…&csrf_jeton={{ csrf_jeton() }}
    */
    private static $garde = null;
    private static $gardeSignalee = false;

    public static function ActiverGarde($contexte){
        self::$garde = (string) $contexte;
    }

    /* Exécute une écriture technique sans la garde : prolongation de la session, faite à chaque page y compris en GET.
     * Ne jamais l'utiliser pour une action demandée par l'utilisateur.
    */
    public static function SansGarde(callable $ecriture){
        $garde = self::$garde;
        self::$garde = null;
        try {
            return $ecriture();
        } finally {
            self::$garde = $garde;
        }
    }

    public static function ControlerEcriture($sql){
        if (self::$garde === null || self::$gardeSignalee || self::Mode() === self::MODE_DESACTIVE || self::RequeteAControler())
            return;
        if (!preg_match('/^\s*(INSERT|UPDATE|DELETE|REPLACE|TRUNCATE|ALTER|DROP|CREATE|RENAME)\b/i', (string) $sql) || self::Valide())
            return;
        self::$gardeSignalee = true;    // une seule ligne de journal par requête
        $utilisateur = (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['login'])) ? $_SESSION['login'] : '-';
        error_log(sprintf('GRR CSRF : écriture sans jeton sur une requête GET - contexte=%s uri=%s utilisateur=%s referer=%s requete=%s',
            self::$garde,
            isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '-',
            $utilisateur,
            isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '-',
            substr(preg_replace('/\s+/', ' ', trim((string) $sql)), 0, 120)));
        if (self::Mode() === self::MODE_BLOCAGE)
            self::RefuserEtTerminer();
    }

    /* Refus d'une requête dans une page hors Symfony (administration) : réponse 403 et fin du script */
    public static function RefuserEtTerminer(){
        if (!empty($GLOBALS['grr_symfony']))   // page servie par Symfony : réponse 403 rendue par le noyau
            throw new \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException(self::MessageRefus());
        while (ob_get_level() > 0)
            ob_end_clean();
        http_response_code(403);
        echo htmlspecialchars(self::MessageRefus());
        exit();
    }

    public static function MessageRefus(){
        $traducteur = isset($GLOBALS['grr_symfony_translator']) ? $GLOBALS['grr_symfony_translator'] : null;
        if (is_object($traducteur) && method_exists($traducteur, 'trans'))
            $message = (string) $traducteur->trans('csrf_refus');
        else
            $message = function_exists('get_vocab') ? get_vocab('csrf_refus') : '';
        if ($message === 'csrf_refus')
            $message = '';
        if ($message === '' || $message === '(csrf_refus)')
            $message = 'Requête refusée : jeton de sécurité absent ou expiré. Rechargez la page puis recommencez.';
        return $message;
    }

    public static function Mode(){
        global $gc_csrf_mode;
        return isset($gc_csrf_mode) ? (int) $gc_csrf_mode : self::MODE_JOURNAL;
    }

    /* Contrôle de la requête en cours ; $contexte identifie le point d'entrée dans le journal.
     * Retourne true si la requête peut être traitée. En mode journalisation, une requête sans jeton valide
     * est seulement signalée dans le journal d'erreurs PHP (elle est toujours traitée).
    */
    public static function Controler($contexte){
        if (self::Mode() === self::MODE_DESACTIVE || !self::RequeteAControler() || self::Valide())
            return true;
        $recu = isset($_POST[self::CHAMP]) || isset($_SERVER[self::ENTETE]);
        $utilisateur = (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['login'])) ? $_SESSION['login'] : '-';
        error_log(sprintf('GRR CSRF : jeton %s - contexte=%s methode=%s uri=%s utilisateur=%s referer=%s',
            $recu ? 'invalide' : 'absent',
            $contexte,
            isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : '-',
            isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '-',
            $utilisateur,
            isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '-'));
        return self::Mode() !== self::MODE_BLOCAGE;
    }
}
/* Affichage de GRR dans un cadre (iframe) sur un autre site : protection contre le clickjacking.
 * Réglage propre à chaque base (paramètre iframe_sites_autorises), donc à chaque client même si le répertoire est partagé :
 *  - vide : GRR ne peut être affiché dans un cadre que par lui-même (X-Frame-Options SAMEORIGIN + frame-ancestors 'self') ;
 *  - liste d'adresses (https://www.client.fr https://*.client.fr) : ces sites peuvent afficher GRR dans un cadre ;
 *  - * : tous les sites (aucune protection, déconseillé).
*/
class SecuCadre {

    const PARAMETRE = 'iframe_sites_autorises';
    const MAX_SITES = 20;

    /* Vérifie et normalise une saisie : renvoie [valide, valeur à enregistrer, adresses refusées]
     * Séparateurs acceptés : espace, virgule, point-virgule, retour à la ligne. Chemin et barre finale retirés.
    */
    public static function Normaliser($saisie){
        $saisie = trim((string) $saisie);
        if ($saisie === '')
            return [true, '', []];
        if ($saisie === '*')
            return [true, '*', []];
        $sites = [];
        $refuses = [];
        foreach (preg_split('/[\s,;]+/', $saisie, -1, PREG_SPLIT_NO_EMPTY) as $site) {
            $site = strtolower(rtrim($site, '/'));
            if (preg_match('#^(https?://(?:\*\.)?[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)*(?::[0-9]{1,5})?)(?:/.*)?$#', $site, $m))
                $sites[$m[1]] = true;
            else
                $refuses[] = $site;
        }
        if ($refuses || count($sites) > self::MAX_SITES)
            return [false, '', $refuses];
        return [true, implode(' ', array_keys($sites)), []];
    }

    /* Valeur enregistrée, revalidée (rien d'autre qu'une adresse ne peut arriver dans l'en-tête) */
    public static function Sites(){
        list($valide, $valeur) = self::Normaliser(class_exists('Settings') ? Settings::get(self::PARAMETRE) : '');
        return $valide ? $valeur : '';
    }

    /* true si d'autres sites que GRR lui-même peuvent l'afficher dans un cadre */
    public static function AutresSitesAutorises(){
        return self::Sites() !== '';
    }

    /* Envoie les en-têtes de protection : à appeler une fois les paramètres chargés, avant tout affichage */
    public static function EnvoyerEntetes(){
        if (headers_sent())
            return;
        $sites = self::Sites();
        if ($sites === '*')
            return;
        if ($sites === '') {
            header('X-Frame-Options: SAMEORIGIN');
            header("Content-Security-Policy: frame-ancestors 'self'");
        } else {
            // X-Frame-Options ne sait pas autoriser plusieurs sites : seul frame-ancestors est envoyé
            header_remove('X-Frame-Options');
            header("Content-Security-Policy: frame-ancestors 'self' ".$sites);
        }
    }
}

?>