<?php
/**
 * include/mail.class.php
 * fichier de définition d'une classe de traitement des e-mails
 * fait partie de l'application GRR
 * Dernière modification : $Date: 2024-06-10 18:01$
 * @author    JeromeB & Laurent Delineau & Marc-Henri PAMISEUX & NaldDev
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

use Devome\Grr\Service\MailUnsubscribe;

class Email{

	/* Ajoute l'en-tête et le pied de mail (modèles mails_entete et mails_pied, Notifications > Mails) dans la langue du modèle.
	 * %liendesinscription% est laissée en place : elle est propre à chaque destinataire.
	 * @return array : message complet, langue
	 */
	private static function habille($message, $template)
	{
		global $locale;

		require_once __DIR__.'/pages.class.php';
		if (!is_array(Pages::$grrPages))
			Pages::load();

		if (preg_match('/_([a-z]{2}-[a-z]{2})$/', (string)$template, $m))
			$langue = $m[1];
		else
			$langue = !empty($locale) ? (string)$locale : (string)Settings::get('default_language');

		$codes = array(
			'%nomdusite%' => (string)Settings::get('title_home_page'),
			'%nometablissement%' => (string)Settings::get('company'),
			'%urlgrr%' => traite_grr_url('', 'y'),
			'%webmasteremail%' => (string)Settings::get('webmaster_email'),
		);
		$entete = strtr(Pages::getHabillageMail('mails_entete', $langue), $codes);
		$pied = strtr(Pages::getHabillageMail('mails_pied', $langue), $codes);

		return array($entete.$message.$pied, $langue);
	}

	/* Lien HTML de désinscription d'un destinataire, '' s'il n'a pas de compte */
	private static function lienDesinscription($email, $langue)
	{
		$url = MailUnsubscribe::url($email);
		if ($url === '')
			return '';
		if ($langue !== ($GLOBALS['locale'] ?? '') && function_exists('grr_load_translation_catalogue'))
			$texte = grr_load_translation_catalogue($langue, array())['desinscription_lien'];
		else
			$texte = get_vocab('desinscription_lien');
		return '<a href="'.htmlspecialchars($url).'">'.htmlspecialchars($texte).'</a>';
	}

	/* Répartit les destinataires en envois : un seul envoi groupé, ou un par destinataire si le message contient
	 * un lien de désinscription (personnel, il ne doit pas être transmis aux autres destinataires).
	 * Les destinataires désinscrits sont retirés des notifications.
	 * @return array : liste de array('a' => destinataires séparés par « ; », 'message' => message complet)
	 */
	private static function prepareEnvois($A, $message, $template)
	{
		list($message, $langue) = self::habille($message, $template);
		if (!MailUnsubscribe::appliesTo((string)$template))
			return array(array('a' => $A, 'message' => str_replace(MailUnsubscribe::VARIABLE, '', $message)));

		$avecLien = (strpos($message, MailUnsubscribe::VARIABLE) !== false);
		$envois = array();
		foreach (explode(';', (string)$A) as $destinataire)
		{
			$destinataire = trim($destinataire);
			$cle = strtolower($destinataire);
			if ($destinataire === '' || isset($envois[$cle]) || MailUnsubscribe::isUnsubscribed($destinataire)) // une adresse en double ne reçoit qu'un mail
				continue;
			$envois[$cle] = array('a' => $destinataire, 'message' => $avecLien ? str_replace(MailUnsubscribe::VARIABLE, self::lienDesinscription($destinataire, $langue), $message) : $message);
		}
		if (!$avecLien && !empty($envois))
			return array(array('a' => implode(';', array_column($envois, 'a')), 'message' => $message));
		return array_values($envois);
	}

	public static function Envois ($A, $sujet, $message, $DE, $cc1='', $cc2='', $repondre='', $template='', $id_entry = null, $type_destinataire = null, $secret = '') {
		global $gc_NbMail, $gc_MaxMail, $gc_MailExpediteur;

		if($gc_NbMail < $gc_MaxMail || $gc_MaxMail == -1){

			mb_internal_encoding('utf-8');
			$success = true;
			$error = '';
			$envois = (Settings::get('grr_mail_method') == 'bloque') ? array() : self::prepareEnvois($A, $message, $template);
			$erreurs = array(); // erreur de chaque envoi, même clé que $envois

			// Définition $DE par paramètre fonction sinon settings webmaster_email
			if($DE == '' && !empty($webmaster_email))
				$DE = $webmaster_email;

		/**  Envois via serveur SMTP **/
			if (Settings::get('grr_mail_method') == 'smtp') {

				$smtp1				= Settings::get('grr_mail_smtp');
				$username			= Settings::get('grr_mail_Username');
				$password			= Settings::getSecret('grr_mail_Password');
				$mailDe				= Settings::get('grr_mail_from');
				$smtpsecure			= Settings::get('smtp_secure');
				$port				= Settings::get('smtp_port');
				$ass				= Settings::get('smtp_allow_self_signed');
				$verify_peer_name	= Settings::get('smtp_verify_peer_name');
				$verify_peer		= Settings::get('smtp_verify_peer');
				$verify_depth		= Settings::get('smtp_verify_depth');
				$webmaster_email	= Settings::get("webmaster_email");

				

				if(!empty($mailDe))
					$DE = $mailDe;

				if($repondre == '')
					$repondre = $DE;

				$mail = new PHPMailer\PHPMailer\PHPMailer;
				$mail->CharSet = 'UTF-8';
				$mail->SMTPDebug = 0;
				$mail->isSMTP();
				$mail->Host = $smtp1;
				$mail->Username = $username;
				$mail->Password = $password;
				$mail->SMTPSecure = $smtpsecure; // '', tls, ssl
				$mail->Port = $port;
				$mail->setFrom($DE, 'GRR');
				$mail->addReplyTo($repondre, 'GRR');
				$mail->isHTML(true);
				$mail->Subject = $sujet;
				$mail->AltBody = 'Ce message ne peut-être affiché.';

				if ($username != '') {
					$mail->SMTPAuth = true;
				} else {
					$mail->SMTPAuth = false;
				}

				$mail->SMTPOptions = array(
					'ssl' => [
						'verify_peer' => boolval($verify_peer),
						'allow_self_signed' => boolval($ass),
						'verify_depth' => intval($verify_depth),
						'verify_peer_name' => boolval($verify_peer_name),
					],
				);

				// Plusieurs envois : même connexion SMTP
				$mail->SMTPKeepAlive = (count($envois) > 1);
				$erreurConnexion = '';
				if ($mail->SMTPKeepAlive) { // serveur injoignable : inutile d'attendre un échec pour chaque destinataire
					try {
						if (!$mail->smtpConnect($mail->SMTPOptions))
							$erreurConnexion = ($mail->ErrorInfo != '') ? $mail->ErrorInfo : 'SMTP connect() failed.';
					} catch (\Throwable $e) {
						$erreurConnexion = $e->getMessage();
					}
				}

				foreach ($envois as $n => $unEnvoi) {
					$erreurs[$n] = $erreurConnexion;
					if ($erreurConnexion != '')
						continue;
					$mail->clearAllRecipients();
					$mail->Body = nl2br($unEnvoi['message']);
					foreach (explode(";", $unEnvoi['a']) as $destinataire) {
						if (Settings::get("grr_mail_Bcc") == 1){
							$mail->addCC($destinataire);
						} else{
							$mail->AddAddress($destinataire);
						}
					}
					try {
						if(!$mail->send())
							$erreurs[$n] = $mail->ErrorInfo;
					} catch (\Throwable $e) { // serveur injoignable, adresse refusée… : l'erreur est retournée, pas propagée
						$erreurs[$n] = $e->getMessage();
					}
				}
				if ($mail->SMTPKeepAlive)
					$mail->smtpClose();

		/**  Envois via méthode mail **/
			} elseif (Settings::get('grr_mail_method') == 'mail') {

				// Définition $DE, prioritaire sur configuration, sinon settings, sinon via paramètre fonction
				if($gc_MailExpediteur != ''){
					$DE = $gc_MailExpediteur;
				} else{
					$mail_serveur_from = Settings::get('mail_serveur_from');
					if(!empty($mail_serveur_from))
						$DE = $mail_serveur_from;
				}

				// Définition $repondre, via paramètre fonction, sinon $DE
				if($repondre == '')
					$repondre = $DE;


				foreach ($envois as $n => $unEnvoi) {
					$a = $unEnvoi['a'];

					// En-têtes
					$headers  = 'MIME-Version: 1.0' . "\r\n";
					$headers .= 'Content-type: text/html; charset=UTF-8' . "\r\n";
					$headers .= "From: {$DE}" . "\r\n" .
						"Reply-To: {$repondre}" . "\r\n" .
						'X-Mailer: PHP/' . phpversion();

					// A
					if ( (Settings::get("grr_mail_Bcc") == "y") && (substr_count($a, "@") > 1) ){
						$headers .= "Bcc: ".str_replace(";", ",", $a)."\r\n";
						$to =  $DE;
					} else {
						$to = str_replace(";", ",", $a);
					}

					// Serveur de mail injoignable : mail() émet un avertissement (transformé en exception par Symfony en développement)
					// on le capture pour retourner l'erreur au lieu d'interrompre la page
					$erreurMail = '';
					set_error_handler(function ($errno, $errstr) use (&$erreurMail) { $erreurMail = $errstr; return true; });
					try {
						$envoye = mail($to, $sujet, $unEnvoi['message'], $headers);
					} catch (\Throwable $e) {
						$envoye = false;
						$erreurMail = $e->getMessage();
					} finally {
						restore_error_handler();
					}
					$erreurs[$n] = $envoye ? '' : (($erreurMail != '') ? $erreurMail : 'Erreur inconnue lors de l\'envoi du mail.');
				}
			}

			$erreursDistinctes = array_unique(array_filter($erreurs));
			$success = empty($erreursDistinctes);
			$error = implode("\n", $erreursDistinctes);

			/** Log email **/
			// $secret (code de connexion à usage unique) : jamais enregistré dans le journal des mails
			$masque = function ($texte) use ($secret) { return ($secret !== '') ? str_replace($secret, '******', (string)$texte) : (string)$texte; };
			foreach ($envois as $n => $unEnvoi) {
				$sql = "INSERT INTO ".TABLE_PREFIX."_log_mail (date, de, a, sujet, message, template, idresa, type, erreur) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
				grr_sql_command($sql, "isssssiis", [
					time(), (string)$DE, (string)$unEnvoi['a'], $masque($sujet), $masque($unEnvoi['message']), (string)$template,
					($id_entry === '' || $id_entry === null) ? null : (int)$id_entry,
					($type_destinataire === '' || $type_destinataire === null) ? null : (int)$type_destinataire,
					(string)($erreurs[$n] ?? '')
				]);
			}

			$gc_NbMail++; // une notification compte pour un mail, quel que soit le nombre de destinataires
		}

		return array('success' => $success, 'error' => $error);

	}
}
?>