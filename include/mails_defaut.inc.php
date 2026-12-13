<?php
/**
 * mails_defaut.inc.php
 * Modèles de mails par défaut (titre et contenu HTML, par langue).
 * Utilisé à l'installation, à la mise à jour (ajout des modèles manquants) et pour la réinitialisation depuis l'administration.
 * Ce script fait partie de l'application GRR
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

// nom de la page => array('titre' => ..., 'valeur' => ...)
$liste_mails_defaut = array(
	'mails_creationcompte_de-de' => array(
		'titre' => '[%nomdusite%] Erstellung Ihres Kontos',
		'valeur' => '<p>Guten Tag %prenom% %nom%,</p><p>Für Sie wurde ein Konto auf %urlgrr% erstellt.</p><p>Benutzername: %identifiant%<br>Passwort: %motdepasse%</p><p>Aus Sicherheitsgründen empfehlen wir Ihnen, Ihr Passwort nach der ersten Anmeldung zu ändern.</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_creationcompte_en-gb' => array(
		'titre' => '[%nomdusite%] Your account has been created',
		'valeur' => '<p>Hello %prenom% %nom%,</p><p>An account has been created for you on %urlgrr%.</p><p>Username: %identifiant%<br>Password: %motdepasse%</p><p>For security reasons, we recommend that you change your password after your first login.</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_creationcompte_es-es' => array(
		'titre' => '[%nomdusite%] Creación de su cuenta',
		'valeur' => '<p>Hola %prenom% %nom%,</p><p>Se ha creado una cuenta para usted en %urlgrr%.</p><p>Identificador: %identifiant%<br>Contraseña: %motdepasse%</p><p>Por razones de seguridad, le recomendamos que cambie su contraseña después de su primer inicio de sesión.</p><p>---</p><p>Por favor, no responda a este correo.</p>',
	),
	'mails_creationcompte_fr-fr' => array(
		'titre' => '[%nomdusite%] Création de votre compte',
		'valeur' => '<p>Bonjour %prenom% %nom%,</p><p>Un compte a été créé pour vous sur %urlgrr%.</p><p>Identifiant : %identifiant%<br>Mot de passe : %motdepasse%</p><p>Pour des raisons de sécurité, nous vous conseillons de modifier votre mot de passe après votre première connexion.</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_creationcompte_it-it' => array(
		'titre' => '[%nomdusite%] Creazione del tuo account',
		'valeur' => '<p>Buongiorno %prenom% %nom%,</p><p>È stato creato un account per te su %urlgrr%.</p><p>Identificativo: %identifiant%<br>Password: %motdepasse%</p><p>Per motivi di sicurezza, ti consigliamo di modificare la password dopo il primo accesso.</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_demandecompte2_de-de' => array(
		'titre' => '[Ergebnis] Anfrage zur Kontoerstellung',
		'valeur' => '<p>Guten Morgen<br>Ihre Anfrage zur Erstellung eines Kontos auf %urlgrr% wurde angenommen.</p><p><br>Sie können sich jetzt unten mit Ihrem Benutzernamen anmelden.<br>Bezeichner: %identifiant%<br>Passwort: Das Passwort, das Sie bei Ihrer Anfrage angegeben haben.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="de"><span class="jCAhz ChMk0b"><span class="ryNqvb">Bitte antworten Sie nicht auf diese Email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte2_en-gb' => array(
		'titre' => '[Result] Account creation request %formnom% %formprenom%',
		'valeur' => '<p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Good morning,<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Your request to create an account on %urlgrr% has been accepted.<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">You can now log in with your username below.<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Identifier: %identifiant%<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Password: The one you provided during your request.</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb"><br></span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">---</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Please do not reply to this email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte2_es-es' => array(
		'titre' => '[Resultado] Solicitud de creación de cuenta',
		'valeur' => "<p>Buenos dias<br>Su solicitud para crear una cuenta en %urlgrr% ha sido aceptada.<br>Ahora puede iniciar sesión con su nombre de usuario a continuación.<br>Identificador: %identifiant%<br>Contraseña: La que usted proporcionó durante su solicitud.</p><p><br></p><p>---</p><p><span class=\"HwtZe\" lang=\"es\"><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Por favor no responder a este email.</span></span></span></p><p></p>",
	),
	'mails_demandecompte2_fr-fr' => array(
		'titre' => '[Résultat] Demande de création de compte %formnom% %formprenom%',
		'valeur' => '<p>Bonjour,</p><p>Votre demande création de compte sur&nbsp;%urlgrr% a été acceptée.<br>Vous pouvez désormais vous connecter avec votre identifiant ci-dessous.<br>Identifiant : %identifiant%<br>Mot de passe : Celui que vous avez renseigné lors de votre demande.</p><p><br></p><p>---</p>Veuillez ne pas répondre à ce mail.<p></p>',
	),
	'mails_demandecompte2_it-it' => array(
		'titre' => '[Risultato]  Richiesta di creazione dell\'account',
		'valeur' => '<p>Buongiorno<br>La tua richiesta di creare un account su %urlgrr% è stata accettata.<br>Ora puoi accedere con il tuo nome utente qui sotto.<br>Identificatore: %identifiant%<br>Password: quella che hai fornito durante la richiesta.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="it"><span class="jCAhz ChMk0b"><span class="ryNqvb">Per favore non rispondere a questa email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte3_de-de' => array(
		'titre' => '[Ergebnis] Anfrage zur Kontoerstellung',
		'valeur' => '<p>Guten Morgen,<br>Ihre Anfrage, ein Konto bei %urlgrr% zu erstellen, wurde abgelehnt.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="de"><span class="jCAhz ChMk0b"><span class="ryNqvb">Bitte antworten Sie nicht auf diese Email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte3_en-gb' => array(
		'titre' => '[Result] Account creation request %formnom% %formprenom%',
		'valeur' => '<p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Good morning,<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Your request to create an account on %urlgrr% has been refused.</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb"><br></span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">---</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Please do not reply to this email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte3_es-es' => array(
		'titre' => '[Resultado] Solicitud de creación de cuenta',
		'valeur' => "<p>Buenos dias,<br>Su solicitud para crear una cuenta en %urlgrr% ha sido rechazada.</p><p><br></p><p>---</p><p><span class=\"HwtZe\" lang=\"es\"><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Por favor no responder a este email.</span></span></span></p><p></p>",
	),
	'mails_demandecompte3_fr-fr' => array(
		'titre' => '[Résultat] Demande de création de compte %formnom% %formprenom%',
		'valeur' => '<p>Bonjour,</p><p>Votre demande création de compte sur&nbsp;%urlgrr% a été refusée.</p><p>---</p>Veuillez ne pas répondre à ce mail.<p></p>',
	),
	'mails_demandecompte3_it-it' => array(
		'titre' => '[Risultato]  Richiesta di creazione dell\'account',
		'valeur' => '<p>Buongiorno,<br>La tua richiesta di creare un account su %urlgrr% è stata rifiutata.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="it"><span class="jCAhz ChMk0b"><span class="ryNqvb">Per favore non rispondere a questa email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte_de-de' => array(
		'titre' => 'Anfrage zur Kontoerstellung',
		'valeur' => '<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p><br></p><p>Anfrage zur Kontoerstellung für: %formnom% %formprenom%<br>E-Mail: %formemail%<br>Telefon: %formtelephone%<br>Kommentar: %formcommentaire%</p><p><br></p><p>---</p><p><span class="HwtZe" lang="de"><span class="jCAhz ChMk0b"><span class="ryNqvb">Bitte antworten Sie nicht auf diese Email.</span></span></span></p>',
	),
	'mails_demandecompte_en-gb' => array(
		'titre' => 'Account creation request %formnom% %formprenom%',
		'valeur' => "<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Account creation request for: %formnom% %formprenom%<br></span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Email: %formemail%<br></span></span><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Telephone: %formtelephone%<br></span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Comment: %formcommentaire%</span></span></span></p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\"><br></span></span></span></p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">---</span></span></span></p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Please do not reply to this email.</span></span></span></p>",
	),
	'mails_demandecompte_es-es' => array(
		'titre' => 'Solicitud de creación de cuenta',
		'valeur' => "<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p><br></p><p>Solicitud de creación de cuenta para: %formnom% %formprenom%<br>Correo electrónico: %formemail%<br>Teléfono: %formtelephone%<br>Comentario: %formcommentaire%</p><p><br></p><p>---</p><p><span class=\"HwtZe\" lang=\"es\"><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Por favor no responder a este email.</span></span></span></p>",
	),
	'mails_demandecompte_fr-fr' => array(
		'titre' => 'Demande de création de compte %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Demande de création de compte pour : %formnom% %formprenom%<br>Email : %formemail%<br>Téléphone : %formtelephone%<br>Commentaire : %formcommentaire%</p><p><br></p><p>---</p><p>Veuillez ne pas répondre à ce mail.<br></p>',
	),
	'mails_demandecompte_it-it' => array(
		'titre' => 'Richiesta di creazione dell\'account',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p><br></p><p>Richiesta di creazione account per: %formnom% %formprenom%<br>E-mail: %formemail%<br>Telefono: %formtelephone%<br>Commento: %formcommentaire%</p><br><p>---</p><p><span class="HwtZe" lang="it"><span class="jCAhz ChMk0b"><span class="ryNqvb">Per favore non rispondere a questa email.</span></span></span></p>',
	),
	'mails_reinitmdp_de-de' => array(
		'titre' => '[%nomdusite%] Zurücksetzen Ihres Passworts',
		'valeur' => '<p>Guten Tag %prenom% %nom%,</p><p>Für Ihr Konto <b>%identifiant%</b> auf %urlgrr% wurde das Zurücksetzen des Passworts angefordert.</p><p>Klicken Sie auf den folgenden Link, um ein neues Passwort festzulegen:<br>%lienreinit%</p><p>Dieser Link ist %dureevalidite% Minuten gültig und kann nur einmal verwendet werden. Wenn Sie diese Anfrage nicht gestellt haben, ignorieren Sie diese E-Mail: Ihr Passwort bleibt unverändert.</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_reinitmdp_en-gb' => array(
		'titre' => '[%nomdusite%] Reset your password',
		'valeur' => '<p>Hello %prenom% %nom%,</p><p>A password reset has been requested for your account <b>%identifiant%</b> on %urlgrr%.</p><p>Click the following link to choose a new password:<br>%lienreinit%</p><p>This link is valid for %dureevalidite% minutes and can only be used once. If you did not make this request, simply ignore this email: your password will not be changed.</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_reinitmdp_es-es' => array(
		'titre' => '[%nomdusite%] Restablecimiento de su contraseña',
		'valeur' => '<p>Hola %prenom% %nom%,</p><p>Se ha solicitado el restablecimiento de la contraseña de su cuenta <b>%identifiant%</b> en %urlgrr%.</p><p>Haga clic en el siguiente enlace para elegir una nueva contraseña:<br>%lienreinit%</p><p>Este enlace es válido durante %dureevalidite% minutos y solo puede utilizarse una vez. Si no ha realizado esta solicitud, ignore este correo: su contraseña no se modificará.</p><p>---</p><p>Por favor no responder a este email.</p>',
	),
	'mails_reinitmdp_fr-fr' => array(
		'titre' => '[%nomdusite%] Réinitialisation de votre mot de passe',
		'valeur' => '<p>Bonjour %prenom% %nom%,</p><p>Une demande de réinitialisation du mot de passe a été effectuée pour votre compte <b>%identifiant%</b> sur %urlgrr%.</p><p>Cliquez sur le lien suivant pour choisir un nouveau mot de passe :<br>%lienreinit%</p><p>Ce lien est valable %dureevalidite% minutes et ne peut être utilisé qu\'une seule fois. Si vous n\'êtes pas à l\'origine de cette demande, ignorez ce mail : votre mot de passe ne sera pas modifié.</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_reinitmdp_it-it' => array(
		'titre' => '[%nomdusite%] Reimpostazione della password',
		'valeur' => '<p>Buongiorno %prenom% %nom%,</p><p>È stata richiesta la reimpostazione della password per il tuo account <b>%identifiant%</b> su %urlgrr%.</p><p>Fai clic sul seguente link per scegliere una nuova password:<br>%lienreinit%</p><p>Questo link è valido per %dureevalidite% minuti e può essere utilizzato una sola volta. Se non hai effettuato questa richiesta, ignora questa email: la tua password non verrà modificata.</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_resa_1_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Neue Reservierung %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat reserviert %ressource% (%domaine%)</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p></p>',
	),
	'mails_resa_1_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - New reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has reserved %ressource% (%domaine%)</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_1_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Nueva reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% ha reservado %ressource% (%domaine%)</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_1_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Nouvelle réservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a réservé %ressource% (%domaine%)</p><p><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Nuova prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha riservato %ressource% (%domaine%)</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_1_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Neue Reservierung %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% für Sie reserviert hat %ressource% (%domaine%)</p><br><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_1_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - New reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has reserved for you %ressource% (%domaine%)</p><br><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>',
	),
	'mails_resa_1_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Nueva reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% ha reservado para ti %ressource% (%domaine%)</p><br><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_1_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Nouvelle réservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p>L\'utilisateur %logincompletuser%&nbsp; a réservé pour vous %ressource% (%domaine%) </p><p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Nuova prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ti ha riservato %ressource% (%domaine%)</p><br><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_2_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung ändern %enattentemoderation%',
		'valeur' => "<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat folgende Reservierung geändert %ressource% (%domaine%)</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p>",
	),
	'mails_resa_2_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Modifying a reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has modified the reservation of %ressource% (%domaine%)</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Modificación de una reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% cambió la reserva del recurso %ressource%  (%domaine%)</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Modification d\'une réservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a modifié la réservation de la ressource %ressource% (%domaine%)</p><p><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Modifica di una prenotazione %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha cambiato la prenotazione della risorsa %ressource%  (%domaine%)</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p>',
	),
	'mails_resa_2_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung ändern %enattentemoderation%',
		'valeur' => "<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat folgende Reservierung geändert %ressource% (%domaine%) das du getan hast.</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p>",
	),
	'mails_resa_2_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Modifying a reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has modified the reservation of %ressource% (%domaine%) that you had done.</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Modificación de una reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% cambió la reserva del recurso %ressource%  (%domaine%) que habías hecho.</p><br><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Modification d\'une réservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a modifié la réservation de la ressource %ressource% (%domaine%)&nbsp; que vous aviez effectuée.</p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Modifica di una prenotazione %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha cambiato la prenotazione della risorsa %ressource%  (%domaine%) che avevi fatto.<br></p><p><br></p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Reservierung ist im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Der folgende vorbehalt wartet auf die moderation %ressource%  (%domaine%)</p><p>Gebucht von %logincompletuser%</p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_2_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The following reservation is awaiting moderation for %ressource% (%domaine%)</p><p>Booked by %logincompletuser%</p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p><br></p><p></p>',
	),
	'mails_resa_2_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>La siguiente reserva está pendiente de moderación para %ressource% (%domaine%)</p><p>Reservado por %logincompletuser%<br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La réservation suivante est en attente de modération pour %ressource% (%domaine%)</p><p>Réservé par %logincompletuser%</p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La seguente prenotazione è in attesa di moderazione per %ressource%  (%domaine%) <br></p><p><br></p><p>Prenotato da %logincompletuser%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_3_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat folgende Reservierung gelöscht %ressource%</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_3_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has deleted the reservation of %ressource%</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% eliminó la reserva de %ressource%  (%domaine%)</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a supprimé la réservation de %ressource% (%domaine%)</p><p><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% cancellata la prenotazione di %ressource%  (%domaine%)</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Der Benutzer %logincompletuser% hat die von Ihnen vorgenommene Reservierung der Ressource %ressource% (%domaine%) geändert.<br></p><p><br></p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_3_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has deleted the reservation of %ressource% that you had done.</p><br><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_3_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% eliminó la reserva de %ressource%  (%domaine%) que habías hecho.</p><p><br></p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_3_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p>L\'utilisateur %logincompletuser% a supprimé la réservation de la ressource %ressource% (%domaine%)&nbsp; que vous aviez effectuée.</p><p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% -  Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% cancellata la prenotazione di %ressource%  (%domaine%) che avevi fatto.</p><br><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_3_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen',
		'valeur' => "<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p>Benutzer %logincompletuser% hat Buchungsanfrage für Ressource %ressource% (%domaine%) gelöscht</p><p><p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p><br></p><p></p></p>",
	),
	'mails_resa_3_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation',
		'valeur' => "<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The\r\n user %logincompletuser% deleted the booking request for the resource \r\n%ressource% (%domaine%)<br></p><p><br><u>Reminder of the request :</u></p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>",
	),
	'mails_resa_3_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p>El usuario %logincompletuser% eliminó la solicitud de reserva para el recurso %ressource% (%domaine%)<p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation',
		'valeur' => "<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L'utilisateur %logincompletuser%&nbsp; a supprimé la demande de réservation \r\npour la ressource %ressource% (%domaine%)</p><p><br></p><p><u>Rappel de la demande:</u><br></p><p>Réservation au nom de l'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>",
	),
	'mails_resa_3_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha eliminato la richiesta di prenotazione per la risorsa %ressource% (%domaine%)<br></p><br><p><u>Promemoria della richiesta :<br></u>Prenotazione per conto dell\'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_4_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Die Frist für die Reservierungsbestätigung ist abgelaufen.</p>Automatisches Löschen der Ressourcenreservierung %ressource% (%domaine%) <p></p><p><br></p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_4_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The delay of confirmation of the reservation is exceeded.</p><p>Automatic suppression of the reservation of %ressource% (%domaine%) </p><p><br></p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El plazo de confirmación de reserva sobrepasó.</p><p>Supresión automático de la reserva de %ressource%  (%domaine%)</p><p><br></p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Le délai de confirmation de réservation a été dépassé.</p><p>Suppression automatique de la réservation de la ressource %ressource% (%domaine%) </p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>Il termine per la conferma della prenotazione è scaduto.<br>Cancellazione automatica della prenotazione di %ressource%  (%domaine%)</p><p><br></p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Die Frist für die Reservierungsbestätigung ist abgelaufen.</p>Automatisches Löschen der Ressourcenreservierung %ressource% (%domaine%) <p></p><p><br></p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_4_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The delay of confirmation of the reservation is exceeded.</p><p>Automatic suppression of the reservation of %ressource% (%domaine%) </p><p><br></p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El plazo de confirmación de reserva sobrepasó.</p><p>Supresión automático de la reserva de %ressource%  (%domaine%)</p><p><br></p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Le délai de confirmation de réservation a été dépassé.</p><p>Suppression automatique de la réservation de la ressource %ressource% (%domaine%) </p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>Il termine per la conferma della prenotazione è scaduto.<br>Cancellazione automatica della prenotazione di %ressource%  (%domaine%)</p><p><br></p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Reservierung ist im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Der folgende vorbehalt wartet auf die moderation %ressource%  (%domaine%)</p><p>Gebucht von %logincompletuser%</p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_5_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The following reservation is awaiting moderation for %ressource% (%domaine%)</p><p>Booked by %logincompletuser%</p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p><br></p><p></p>',
	),
	'mails_resa_5_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>La siguiente reserva está pendiente de moderación para %ressource% (%domaine%)</p><p>Reservado por %logincompletuser%<br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La réservation suivante est en attente de modération pour %ressource% (%domaine%)</p><p>Réservé par %logincompletuser%</p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La seguente prenotazione è in attesa di moderazione per %ressource%  (%domaine%) <br></p><p><br></p><p>Prenotato da %logincompletuser%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Reservierung ist im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p>Ihre Anfrage steht zur Moderation aus.<br>Sie werden benachrichtigt, sobald der Ressourcenmanager eine Entscheidung trifft.<p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_5_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>Your request is pending moderation.</p><p>You will be notified as soon as the resource manager decides.</p><p><u>Reminder of the request:</u><br></p><p>Booked by %logincompletuser%</p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>',
	),
	'mails_resa_5_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p>Su solicitud está pendiente de moderación.<br>Se le notificará tan pronto como el administrador de recursos decida.<p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Votre demande est en attente de modération.</p><p>Vous serez notifié dès la décision du gestionnaire de la ressource.</p><p><br></p><p><u>Rappel de la demande:</u></p><p> Ressource : %ressource% (%domaine%)<br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La tua richiesta è in attesa di moderazione.<br>Riceverai una notifica non appena il responsabile delle risorse deciderà.<br></p><br><p><u>Promemoria della richiesta :<br></u>Prenotazione per conto dell\'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verarbeitung einer Reservierung im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Eine Reservierungsanfrage lautet nun:</p><p>%urldetail%</p><p>Der folgende vorbehalt wartet auf die moderation %ressource%  (%domaine%)</p><p>Gebucht von %logincompletuser%</p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p><br></p><p></p>",
	),
	'mails_resa_5_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Processing of a reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>A reservation request is to be moderated :</p><p>%urldetail%</p><p>The following reservation is awaiting moderation for %ressource% (%domaine%)<br></p><p>Booked by %logincompletuser%</p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>',
	),
	'mails_resa_5_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Tratamiento de una reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>Una solicitud de reserva debe ser moderada :</p><p>%urldetail%</p>La siguiente reserva está pendiente de moderación para %ressource% (%domaine%)<p></p><p>Reservado por %logincompletuser%</p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Traitement d\'une réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Une demande de réservation est à modérer :</p><p>%urldetail%<br></p><p>La réservation suivante est en attente de modération pour %ressource% (%domaine%)</p><p>Réservé par %logincompletuser%</p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%',
	),
	'mails_resa_5_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Trattamento di una prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>Una richiesta di prenotazione deve essere moderata :</p><p>%urldetail%</p><p>La seguente prenotazione è in attesa di moderazione per %ressource% (%domaine%)<br></p>Prenotato da %logincompletuser%<p>Prenotazione per conto dell\'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verarbeitung einer Reservierung im Warten von Moderation %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat die Reservierungsanfrage für Ressource %ressource% (%domaine%) im Namen von Benutzer %logincompletbeneficiaire% verarbeitet</p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Sehen Sie sich die Details an :</p><p>%urldetail%</p><p><br></p><p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_6_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Processing of a reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% processed the resource booking request %ressource% (%domaine%) on behalf of the user %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>See the details :</p><p>%urldetail%</p><p><br><u>Reminder of the request :</u></p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%',
	),
	'mails_resa_6_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Tratamiento de una reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% procesó la solicitud de reserva del recurso %ressource% (%domaine%) en nombre del usuario %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Ver los detalles :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Traitement d\'une réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser%&nbsp; a traité la demande de réservation de  la ressource %ressource% (%domaine%) au nom de l\'utilisateur %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Voir les détails :</p><p>%urldetail%</p><p><br></p><p><u>Rappel de la demande:</u><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Trattamento di una prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha elaborato la richiesta di prenotazione per la risorsa %ressource% (%domaine%) per conto dell\'utente %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Guarda i dettagli :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Promemoria della richiesta :</u><br></p><p>Prenotato da %logincompletuser%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_6_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verarbeitung einer Reservierung im Warten von Moderation %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer\r\n %logincompletuser% Ihre Reservierungsanfrage für die Ressource wurde bearbeitet %ressource% (%domaine%)</p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Sehen Sie sich die Details an :</p><p>%urldetail%</p><p><br></p><p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_6_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Processing of a reservation waiting for a moderation',
		'valeur' => "<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The\r\n user %logincompletuser% processed your reservation request for the resource \r\n%ressource% (%domaine%)<br></p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>See the details :</p><p>%urldetail%</p><p><br><u>Reminder of the request :</u></p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>",
	),
	'mails_resa_6_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Tratamiento de una reserva en espera de moderación',
		'valeur' => "<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El\r\n usuario %logincompletuser% procesó su solicitud de reserva para el recurso\r\n%ressource% (%domaine%)<br></p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Ver los detalles :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>",
	),
	'mails_resa_6_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Traitement d\'une réservation en attente de modération',
		'valeur' => "<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L'utilisateur %logincompletuser%&nbsp; a traité la demande de votre réservation \r\npour la ressource %ressource% (%domaine%)</p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Voir les détails :</p><p>%urldetail%</p><p><br></p><p><u>Rappel de la demande:</u><br></p><p>Réservation au nom de l'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p><p></p>",
	),
	'mails_resa_6_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Trattamento di una prenotazione in attesa di moderazione',
		'valeur' => "<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L'utente\r\n %logincompletuser% ha elaborato la tua richiesta di prenotazione per la risorsa %ressource% (%domaine%)<br></p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Guarda i dettagli :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Promemoria della richiesta :</u><br></p><p>Prenotazione per conto dell'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all'amministratore di GRR : %webmasteremail%<p></p>",
	),
	'mails_resa_7_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verzögerungsbenachrichtigung',
		'valeur' => "<p>%nometablissement% -&nbsp;Automatische Nachricht von der GRR Webseite :  %urlgrr%</p><p>Ressource<b> %ressource%</b> (%domaine%) <u>wurde nicht zurückgegeben</u>.<br></p>Name des Kreditnehmers : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Wenn die Ressource zurückgegeben wurde, gehen Sie zur folgenden Adresse, um den Status der Reservierung zu ändern:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p><p></p>",
	),
	'mails_resa_7_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Notifying a delay',
		'valeur' => '<p>%nometablissement% -&nbsp;Automatic message emitted by GRR site : %urlgrr%</p><p>The resource<b> %ressource%</b> (%domaine%) <u>has not been returned.</u><br></p>Name of the borrower : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Notificación de retraso',
		'valeur' => '<p>%nometablissement% -&nbsp;Mensaje automático emitido por el GRR : %urlgrr%</p><p>El recurso<b> %ressource%</b> (%domaine%) <u>no ha sido devuelto</u>.<br></p>Nombre del prestatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Cuando el recurso habrá sido restituido, vayase a la dirección siguiente para cambiar el estatuto de la reserva :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Notification de retard',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La ressource<b> %ressource%</b> (%domaine%) <u>n\'a pas été restituée</u>.<br></p>Nom de l\'emprunteur : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Notifica di ritardo',
		'valeur' => '<p>%nometablissement% -&nbsp;Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La risorsa<b> %ressource%</b> (%domaine%) <u>non è stato restituito</u>.<br></p>Nome del mutuatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Quando la risorsa è stata restituita, vai al seguente indirizzo per modificare lo stato della prenotazione :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verzögerungsbenachrichtigung',
		'valeur' => "<p>%nometablissement% -&nbsp;Automatische Nachricht von der GRR Webseite&nbsp; : %urlgrr%</p><br><p>Sofern ich mich nicht irre, wurde die von Ihnen geliehene ressource&nbsp;<b>%ressource%</b> (%domaine%) nicht zurückgegeben. Wenn es sich hierbei um einen Fehler handelt, ignorieren Sie diese E-Mail bitte.</p><p><br></p><p>Reservierung im Namen von : %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%</p><p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p><p></p>",
	),
	'mails_resa_7_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Notifying a delay',
		'valeur' => '<p>%nometablissement% -&nbsp;Automatic message emitted by GRR site : %urlgrr%</p><br><p>Errors excepted, the resource&nbsp;<b>%ressource% </b>(%domaine%) you borrowed was not restored. If it is an error, please not take this mail into account.</p><p><br></p><p>Reservation in the name of : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Notificación de retraso',
		'valeur' => '<p>%nometablissement% -&nbsp;Mensaje automático emitido por el GRR : %urlgrr%</p><br><p>A menos que me equivoque, el recurso <b>%ressource%</b> (%domaine%)que tomó prestado no se ha devuelto. Si se trata de un error, ignore este correo.</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%</p><p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Notification de retard',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><br><p>Sauf erreur, la ressource <b>%ressource%</b> (%domaine%) que vous avez empruntée n\'a pas été restituée. S\'il s\'agit d\'une erreur, veuillez ne pas tenir compte de ce courrier.</p><p><br></p><p>Réservation au nom de l\'utilisateur : %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Notifica di ritardo',
		'valeur' => '<p>%nometablissement% -&nbsp;Messaggio automatico emesso dal sito GRR : %urlgrr%</p><br><p>Se non sbaglio, la risorsa <b>%ressource%</b> (%domaine%) che hai preso in prestito non è stata restituita. Se si tratta di un errore, si prega di ignorare questa mail.</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p>Inizio della prenotazione : %resadatedebut%<p></p><p>Durata : %resaduree%</p><p></p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%</p><p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p><p></p><p></p>',
	),
	'mails_resa_7_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verzögerungsbenachrichtigung',
		'valeur' => "<p>%nometablissement% -&nbsp;Automatische Nachricht von der GRR Webseite :  %urlgrr%</p><p>Ressource<b> %ressource%</b> (%domaine%) <u>wurde nicht zurückgegeben</u>.<br></p>Name des Kreditnehmers : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Wenn die Ressource zurückgegeben wurde, gehen Sie zur folgenden Adresse, um den Status der Reservierung zu ändern:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p><p></p>",
	),
	'mails_resa_7_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Notifying a delay',
		'valeur' => '<p>%nometablissement% -&nbsp;Automatic message emitted by GRR site : %urlgrr%</p><p>The resource<b> %ressource%</b> (%domaine%) <u>has not been returned.</u><br></p>Name of the borrower : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Notificación de retraso',
		'valeur' => '<p>%nometablissement% -&nbsp;Mensaje automático emitido por el GRR : %urlgrr%</p><p>El recurso<b> %ressource%</b> (%domaine%) <u>no ha sido devuelto</u>.<br></p>Nombre del prestatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Cuando el recurso habrá sido restituido, vayase a la dirección siguiente para cambiar el estatuto de la reserva :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Notification de retard',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La ressource<b> %ressource%</b> (%domaine%) <u>n\'a pas été restituée</u>.<br></p>Nom de l\'emprunteur : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Notifica di ritardo',
		'valeur' => '<p>%nometablissement% -&nbsp;Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La risorsa<b> %ressource%</b> (%domaine%) <u>non è stato restituito</u>.<br></p>Nome del mutuatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Quando la risorsa è stata restituita, vai al seguente indirizzo per modificare lo stato della prenotazione :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p><p></p>',
	),
	'mails_test_de-de' => array(
		'titre' => 'Test seit %urlgrr%',
		'valeur' => '<p>Willkommen bei <span style="background-color: rgb(255, 255, 0);">%nomdusite%</span> von %nometablissement%<br></p>Diese E-Mail <b>validiert </b>die Konfiguration Ihres Mailservers.<p></p><p></p><p><br></p>E-Mail von der Verwaltung Ihres GRR.<p></p>',
	),
	'mails_test_en-gb' => array(
		'titre' => 'Test since %urlgrr%',
		'valeur' => '<p>Welcome to <span style="background-color: rgb(255, 255, 0);">%nomdusite%</span>&nbsp; of %nometablissement%<br></p>This email <b>validates</b> the configuration of your mail server.<p></p><p><br></p><p></p><p></p><p></p>Mail sent from the administration of your GRR.<p></p>',
	),
	'mails_test_es-es' => array(
		'titre' => 'Después de la prueba %urlgrr%',
		'valeur' => "<p>Bienvenido a <span style=\"background-color: rgb(255, 255, 0);\"><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\"></font>%nomdusite%</span> de %nometablissement%<br></p>Este correo electrónico <b>valida </b>la configuración de su servidor de correo.\r\n\r\n\r\n<p></p><p></p><p><br></p>Correo enviado desde la administración de su GRR.<p></p>",
	),
	'mails_test_fr-fr' => array(
		'titre' => 'Test depuis %urlgrr%',
		'valeur' => '<p>Bienvenue sur <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> de %nometablissement%<br></p>Ce mail <b>valide </b>la configuration de votre serveur de mail.<p></p><p></p><p><br></p><p>Mail envoyé depuis l\'administration de votre GRR.<br><br></p><p></p><p></p>',
	),
	'mails_test_it-it' => array(
		'titre' => 'Prueba desde %urlgrr%',
		'valeur' => '<p>Benvenuto in <span style="background-color: rgb(255, 255, 0);">%nomdusite%</span>&nbsp; di %nometablissement%<br></p>Questa e-mail <b>convalida</b> la configurazione del tuo server di posta.<p></p><p><br></p><p></p><p></p><p></p>Mail inviata dall\'amministrazione del tuo GRR.<p></p><p></p>',
	),
);
