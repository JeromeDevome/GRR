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
	'mails_entete_da-dk' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_de-de' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_el-gr' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_en-gb' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_es-es' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_fi-fi' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_fr-fr' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_it-it' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_nl-nl' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_pl-pl' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_pt-pt' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_entete_sv-se' => array(
		'titre' => '',
		'valeur' => '<p><strong>%nomdusite%</strong></p><hr>',
	),
	'mails_pied_da-dk' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_de-de' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_el-gr' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_en-gb' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_es-es' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_fi-fi' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_fr-fr' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_it-it' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_nl-nl' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_pl-pl' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_pt-pt' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_pied_sv-se' => array(
		'titre' => '',
		'valeur' => '<hr><p><small>%nomdusite% - %urlgrr%</small></p><p><small>%liendesinscription%</small></p>',
	),
	'mails_creationcompte_da-dk' => array(
		'titre' => '[%nomdusite%] Oprettelse af din konto',
		'valeur' => '<p>Hej %prenom% %nom%,</p><p>Der er oprettet en konto til dig på %urlgrr%.</p><p>Brugernavn: %identifiant%<br>Adgangskode: %motdepasse%</p><p>Af sikkerhedshensyn anbefaler vi, at du ændrer din adgangskode efter dit første login.</p><p>---</p><p>Svar venligst ikke på denne e-mail.</p>',
	),
	'mails_creationcompte_de-de' => array(
		'titre' => '[%nomdusite%] Erstellung Ihres Kontos',
		'valeur' => '<p>Guten Tag %prenom% %nom%,</p><p>Für Sie wurde ein Konto auf %urlgrr% erstellt.</p><p>Benutzername: %identifiant%<br>Passwort: %motdepasse%</p><p>Aus Sicherheitsgründen empfehlen wir Ihnen, Ihr Passwort nach der ersten Anmeldung zu ändern.</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_creationcompte_el-gr' => array(
		'titre' => '[%nomdusite%] Δημιουργία του λογαριασμού σας',
		'valeur' => '<p>Γεια σας %prenom% %nom%,</p><p>Δημιουργήθηκε λογαριασμός για εσάς στο %urlgrr%.</p><p>Όνομα χρήστη: %identifiant%<br>Κωδικός πρόσβασης: %motdepasse%</p><p>Για λόγους ασφαλείας, σας συνιστούμε να αλλάξετε τον κωδικό πρόσβασής σας μετά την πρώτη σύνδεση.</p><p>---</p><p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.</p>',
	),
	'mails_creationcompte_en-gb' => array(
		'titre' => '[%nomdusite%] Your account has been created',
		'valeur' => '<p>Hello %prenom% %nom%,</p><p>An account has been created for you on %urlgrr%.</p><p>Username: %identifiant%<br>Password: %motdepasse%</p><p>For security reasons, we recommend that you change your password after your first login.</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_creationcompte_es-es' => array(
		'titre' => '[%nomdusite%] Creación de su cuenta',
		'valeur' => '<p>Hola %prenom% %nom%,</p><p>Se ha creado una cuenta para usted en %urlgrr%.</p><p>Identificador: %identifiant%<br>Contraseña: %motdepasse%</p><p>Por razones de seguridad, le recomendamos que cambie su contraseña después de su primer inicio de sesión.</p><p>---</p><p>Por favor, no responda a este correo.</p>',
	),
	'mails_creationcompte_fi-fi' => array(
		'titre' => '[%nomdusite%] Käyttäjätilisi on luotu',
		'valeur' => '<p>Hei %prenom% %nom%,</p><p>Sinulle on luotu käyttäjätili palveluun %urlgrr%.</p><p>Käyttäjätunnus: %identifiant%<br>Salasana: %motdepasse%</p><p>Tietoturvasyistä suosittelemme, että vaihdat salasanasi ensimmäisen kirjautumisen jälkeen.</p><p>---</p><p>Älä vastaa tähän viestiin.</p>',
	),
	'mails_creationcompte_fr-fr' => array(
		'titre' => '[%nomdusite%] Création de votre compte',
		'valeur' => '<p>Bonjour %prenom% %nom%,</p><p>Un compte a été créé pour vous sur %urlgrr%.</p><p>Identifiant : %identifiant%<br>Mot de passe : %motdepasse%</p><p>Pour des raisons de sécurité, nous vous conseillons de modifier votre mot de passe après votre première connexion.</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_creationcompte_it-it' => array(
		'titre' => '[%nomdusite%] Creazione del tuo account',
		'valeur' => '<p>Buongiorno %prenom% %nom%,</p><p>È stato creato un account per te su %urlgrr%.</p><p>Identificativo: %identifiant%<br>Password: %motdepasse%</p><p>Per motivi di sicurezza, ti consigliamo di modificare la password dopo il primo accesso.</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_creationcompte_nl-nl' => array(
		'titre' => '[%nomdusite%] Aanmaak van uw account',
		'valeur' => '<p>Beste %prenom% %nom%,</p><p>Er is een account voor u aangemaakt op %urlgrr%.</p><p>Gebruikersnaam: %identifiant%<br>Wachtwoord: %motdepasse%</p><p>Om veiligheidsredenen raden wij u aan uw wachtwoord na uw eerste aanmelding te wijzigen.</p><p>---</p><p>Gelieve niet op deze e-mail te antwoorden.</p>',
	),
	'mails_creationcompte_pl-pl' => array(
		'titre' => '[%nomdusite%] Utworzenie Twojego konta',
		'valeur' => '<p>Dzień dobry %prenom% %nom%,</p><p>Utworzono dla Ciebie konto w serwisie %urlgrr%.</p><p>Identyfikator: %identifiant%<br>Hasło: %motdepasse%</p><p>Ze względów bezpieczeństwa zalecamy zmianę hasła po pierwszym zalogowaniu.</p><p>---</p><p>Prosimy nie odpowiadać na tę wiadomość.</p>',
	),
	'mails_creationcompte_pt-pt' => array(
		'titre' => '[%nomdusite%] Criação da sua conta',
		'valeur' => '<p>Olá %prenom% %nom%,</p><p>Foi criada uma conta para si em %urlgrr%.</p><p>Identificador: %identifiant%<br>Palavra-passe: %motdepasse%</p><p>Por razões de segurança, recomendamos que altere a sua palavra-passe após o primeiro início de sessão.</p><p>---</p><p>Por favor, não responda a este e-mail.</p>',
	),
	'mails_creationcompte_sv-se' => array(
		'titre' => '[%nomdusite%] Ditt konto har skapats',
		'valeur' => '<p>Hej %prenom% %nom%,</p><p>Ett konto har skapats åt dig på %urlgrr%.</p><p>Användarnamn: %identifiant%<br>Lösenord: %motdepasse%</p><p>Av säkerhetsskäl rekommenderar vi att du ändrar ditt lösenord efter din första inloggning.</p><p>---</p><p>Svara inte på det här meddelandet.</p>',
	),
	'mails_demandecompte2_da-dk' => array(
		'titre' => '[Resultat] Anmodning om oprettelse af konto %formnom% %formprenom%',
		'valeur' => '<p>Hej,</p><p>Din anmodning om oprettelse af en konto på %urlgrr% er blevet godkendt.<br>Du kan nu logge ind med nedenstående brugernavn.<br>Brugernavn: %identifiant%<br>Adgangskode: Den, du angav i din anmodning.</p><p><br></p><p>---</p>Svar venligst ikke på denne e-mail.<p></p>',
	),
	'mails_demandecompte2_de-de' => array(
		'titre' => '[Ergebnis] Anfrage zur Kontoerstellung',
		'valeur' => '<p>Guten Morgen<br>Ihre Anfrage zur Erstellung eines Kontos auf %urlgrr% wurde angenommen.</p><p><br>Sie können sich jetzt unten mit Ihrem Benutzernamen anmelden.<br>Bezeichner: %identifiant%<br>Passwort: Das Passwort, das Sie bei Ihrer Anfrage angegeben haben.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="de"><span class="jCAhz ChMk0b"><span class="ryNqvb">Bitte antworten Sie nicht auf diese Email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte2_el-gr' => array(
		'titre' => '[Αποτέλεσμα] Αίτηση δημιουργίας λογαριασμού %formnom% %formprenom%',
		'valeur' => '<p>Γεια σας,</p><p>Η αίτησή σας για δημιουργία λογαριασμού στο %urlgrr% έγινε δεκτή.<br>Μπορείτε πλέον να συνδεθείτε με το παρακάτω όνομα χρήστη.<br>Όνομα χρήστη: %identifiant%<br>Κωδικός πρόσβασης: αυτός που δηλώσατε στην αίτησή σας.</p><p><br></p><p>---</p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.<p></p>',
	),
	'mails_demandecompte2_en-gb' => array(
		'titre' => '[Result] Account creation request %formnom% %formprenom%',
		'valeur' => '<p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Good morning,<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Your request to create an account on %urlgrr% has been accepted.<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">You can now log in with your username below.<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Identifier: %identifiant%<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Password: The one you provided during your request.</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb"><br></span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">---</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Please do not reply to this email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte2_es-es' => array(
		'titre' => '[Resultado] Solicitud de creación de cuenta',
		'valeur' => "<p>Buenos dias<br>Su solicitud para crear una cuenta en %urlgrr% ha sido aceptada.<br>Ahora puede iniciar sesión con su nombre de usuario a continuación.<br>Identificador: %identifiant%<br>Contraseña: La que usted proporcionó durante su solicitud.</p><p><br></p><p>---</p><p><span class=\"HwtZe\" lang=\"es\"><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Por favor no responder a este email.</span></span></span></p><p></p>",
	),
	'mails_demandecompte2_fi-fi' => array(
		'titre' => '[Tulos] Käyttäjätilihakemus %formnom% %formprenom%',
		'valeur' => '<p>Hei,</p><p>Käyttäjätilihakemuksesi palveluun %urlgrr% on hyväksytty.<br>Voit nyt kirjautua alla olevalla käyttäjätunnuksella.<br>Käyttäjätunnus: %identifiant%<br>Salasana: se, jonka annoit hakemuksessasi.</p><p><br></p><p>---</p>Älä vastaa tähän viestiin.<p></p>',
	),
	'mails_demandecompte2_fr-fr' => array(
		'titre' => '[Résultat] Demande de création de compte %formnom% %formprenom%',
		'valeur' => '<p>Bonjour,</p><p>Votre demande création de compte sur&nbsp;%urlgrr% a été acceptée.<br>Vous pouvez désormais vous connecter avec votre identifiant ci-dessous.<br>Identifiant : %identifiant%<br>Mot de passe : Celui que vous avez renseigné lors de votre demande.</p><p><br></p><p>---</p>Veuillez ne pas répondre à ce mail.<p></p>',
	),
	'mails_demandecompte2_it-it' => array(
		'titre' => '[Risultato]  Richiesta di creazione dell\'account',
		'valeur' => '<p>Buongiorno<br>La tua richiesta di creare un account su %urlgrr% è stata accettata.<br>Ora puoi accedere con il tuo nome utente qui sotto.<br>Identificatore: %identifiant%<br>Password: quella che hai fornito durante la richiesta.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="it"><span class="jCAhz ChMk0b"><span class="ryNqvb">Per favore non rispondere a questa email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte2_nl-nl' => array(
		'titre' => '[Resultaat] Aanvraag voor een account %formnom% %formprenom%',
		'valeur' => '<p>Goedendag,</p><p>Uw aanvraag voor een account op %urlgrr% is goedgekeurd.<br>U kunt zich nu aanmelden met de onderstaande gebruikersnaam.<br>Gebruikersnaam: %identifiant%<br>Wachtwoord: het wachtwoord dat u bij uw aanvraag hebt opgegeven.</p><p><br></p><p>---</p>Gelieve niet op deze e-mail te antwoorden.<p></p>',
	),
	'mails_demandecompte2_pl-pl' => array(
		'titre' => '[Wynik] Wniosek o utworzenie konta %formnom% %formprenom%',
		'valeur' => '<p>Dzień dobry,</p><p>Twój wniosek o utworzenie konta w serwisie %urlgrr% został zaakceptowany.<br>Możesz teraz zalogować się, używając poniższego identyfikatora.<br>Identyfikator: %identifiant%<br>Hasło: to, które podano we wniosku.</p><p><br></p><p>---</p>Prosimy nie odpowiadać na tę wiadomość.<p></p>',
	),
	'mails_demandecompte2_pt-pt' => array(
		'titre' => '[Resultado] Pedido de criação de conta %formnom% %formprenom%',
		'valeur' => '<p>Olá,</p><p>O seu pedido de criação de conta em %urlgrr% foi aceite.<br>Já pode iniciar sessão com o identificador abaixo.<br>Identificador: %identifiant%<br>Palavra-passe: a que indicou no seu pedido.</p><p><br></p><p>---</p>Por favor, não responda a este e-mail.<p></p>',
	),
	'mails_demandecompte2_sv-se' => array(
		'titre' => '[Resultat] Ansökan om konto %formnom% %formprenom%',
		'valeur' => '<p>Hej,</p><p>Din ansökan om ett konto på %urlgrr% har godkänts.<br>Du kan nu logga in med användarnamnet nedan.<br>Användarnamn: %identifiant%<br>Lösenord: Det som du angav i din ansökan.</p><p><br></p><p>---</p>Svara inte på det här meddelandet.<p></p>',
	),
	'mails_demandecompte3_da-dk' => array(
		'titre' => '[Resultat] Anmodning om oprettelse af konto %formnom% %formprenom%',
		'valeur' => '<p>Hej,</p><p>Din anmodning om oprettelse af en konto på %urlgrr% er blevet afvist.</p><p>---</p>Svar venligst ikke på denne e-mail.<p></p>',
	),
	'mails_demandecompte3_de-de' => array(
		'titre' => '[Ergebnis] Anfrage zur Kontoerstellung',
		'valeur' => '<p>Guten Morgen,<br>Ihre Anfrage, ein Konto bei %urlgrr% zu erstellen, wurde abgelehnt.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="de"><span class="jCAhz ChMk0b"><span class="ryNqvb">Bitte antworten Sie nicht auf diese Email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte3_el-gr' => array(
		'titre' => '[Αποτέλεσμα] Αίτηση δημιουργίας λογαριασμού %formnom% %formprenom%',
		'valeur' => '<p>Γεια σας,</p><p>Η αίτησή σας για δημιουργία λογαριασμού στο %urlgrr% απορρίφθηκε.</p><p>---</p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.<p></p>',
	),
	'mails_demandecompte3_en-gb' => array(
		'titre' => '[Result] Account creation request %formnom% %formprenom%',
		'valeur' => '<p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Good morning,<br></span></span><span class="jCAhz ChMk0b"><span class="ryNqvb">Your request to create an account on %urlgrr% has been refused.</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb"><br></span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">---</span></span></span></p><p><span class="HwtZe" lang="en"><span class="jCAhz ChMk0b"><span class="ryNqvb">Please do not reply to this email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte3_es-es' => array(
		'titre' => '[Resultado] Solicitud de creación de cuenta',
		'valeur' => "<p>Buenos dias,<br>Su solicitud para crear una cuenta en %urlgrr% ha sido rechazada.</p><p><br></p><p>---</p><p><span class=\"HwtZe\" lang=\"es\"><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Por favor no responder a este email.</span></span></span></p><p></p>",
	),
	'mails_demandecompte3_fi-fi' => array(
		'titre' => '[Tulos] Käyttäjätilihakemus %formnom% %formprenom%',
		'valeur' => '<p>Hei,</p><p>Käyttäjätilihakemuksesi palveluun %urlgrr% on hylätty.</p><p>---</p>Älä vastaa tähän viestiin.<p></p>',
	),
	'mails_demandecompte3_fr-fr' => array(
		'titre' => '[Résultat] Demande de création de compte %formnom% %formprenom%',
		'valeur' => '<p>Bonjour,</p><p>Votre demande création de compte sur&nbsp;%urlgrr% a été refusée.</p><p>---</p>Veuillez ne pas répondre à ce mail.<p></p>',
	),
	'mails_demandecompte3_it-it' => array(
		'titre' => '[Risultato]  Richiesta di creazione dell\'account',
		'valeur' => '<p>Buongiorno,<br>La tua richiesta di creare un account su %urlgrr% è stata rifiutata.</p><p><br></p><p>---</p><p><span class="HwtZe" lang="it"><span class="jCAhz ChMk0b"><span class="ryNqvb">Per favore non rispondere a questa email.</span></span></span></p><p></p>',
	),
	'mails_demandecompte3_nl-nl' => array(
		'titre' => '[Resultaat] Aanvraag voor een account %formnom% %formprenom%',
		'valeur' => '<p>Goedendag,</p><p>Uw aanvraag voor een account op %urlgrr% is afgewezen.</p><p>---</p>Gelieve niet op deze e-mail te antwoorden.<p></p>',
	),
	'mails_demandecompte3_pl-pl' => array(
		'titre' => '[Wynik] Wniosek o utworzenie konta %formnom% %formprenom%',
		'valeur' => '<p>Dzień dobry,</p><p>Twój wniosek o utworzenie konta w serwisie %urlgrr% został odrzucony.</p><p>---</p>Prosimy nie odpowiadać na tę wiadomość.<p></p>',
	),
	'mails_demandecompte3_pt-pt' => array(
		'titre' => '[Resultado] Pedido de criação de conta %formnom% %formprenom%',
		'valeur' => '<p>Olá,</p><p>O seu pedido de criação de conta em %urlgrr% foi recusado.</p><p>---</p>Por favor, não responda a este e-mail.<p></p>',
	),
	'mails_demandecompte3_sv-se' => array(
		'titre' => '[Resultat] Ansökan om konto %formnom% %formprenom%',
		'valeur' => '<p>Hej,</p><p>Din ansökan om ett konto på %urlgrr% har avslagits.</p><p>---</p>Svara inte på det här meddelandet.<p></p>',
	),
	'mails_demandecompte_da-dk' => array(
		'titre' => 'Anmodning om oprettelse af konto %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Anmodning om oprettelse af konto for: %formnom% %formprenom%<br>E-mail: %formemail%<br>Telefon: %formtelephone%<br>Kommentar: %formcommentaire%</p><p><br></p><p>---</p><p>Svar venligst ikke på denne e-mail.<br></p>',
	),
	'mails_demandecompte_de-de' => array(
		'titre' => 'Anfrage zur Kontoerstellung',
		'valeur' => '<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p><br></p><p>Anfrage zur Kontoerstellung für: %formnom% %formprenom%<br>E-Mail: %formemail%<br>Telefon: %formtelephone%<br>Kommentar: %formcommentaire%</p><p><br></p><p>---</p><p><span class="HwtZe" lang="de"><span class="jCAhz ChMk0b"><span class="ryNqvb">Bitte antworten Sie nicht auf diese Email.</span></span></span></p>',
	),
	'mails_demandecompte_el-gr' => array(
		'titre' => 'Αίτηση δημιουργίας λογαριασμού %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Αίτηση δημιουργίας λογαριασμού για: %formnom% %formprenom%<br>Email: %formemail%<br>Τηλέφωνο: %formtelephone%<br>Σχόλιο: %formcommentaire%</p><p><br></p><p>---</p><p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.<br></p>',
	),
	'mails_demandecompte_en-gb' => array(
		'titre' => 'Account creation request %formnom% %formprenom%',
		'valeur' => "<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Account creation request for: %formnom% %formprenom%<br></span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Email: %formemail%<br></span></span><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Telephone: %formtelephone%<br></span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Comment: %formcommentaire%</span></span></span></p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\"><br></span></span></span></p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">---</span></span></span></p><p><span class=\"HwtZe\" lang=\"en\"><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Please do not reply to this email.</span></span></span></p>",
	),
	'mails_demandecompte_es-es' => array(
		'titre' => 'Solicitud de creación de cuenta',
		'valeur' => "<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p><br></p><p>Solicitud de creación de cuenta para: %formnom% %formprenom%<br>Correo electrónico: %formemail%<br>Teléfono: %formtelephone%<br>Comentario: %formcommentaire%</p><p><br></p><p>---</p><p><span class=\"HwtZe\" lang=\"es\"><span class=\"jCAhz\"><span class=\"ryNqvb\">\r\n</span></span><span class=\"jCAhz ChMk0b\"><span class=\"ryNqvb\">Por favor no responder a este email.</span></span></span></p>",
	),
	'mails_demandecompte_fi-fi' => array(
		'titre' => 'Käyttäjätilihakemus %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjätilihakemus henkilölle: %formnom% %formprenom%<br>Sähköposti: %formemail%<br>Puhelin: %formtelephone%<br>Kommentti: %formcommentaire%</p><p><br></p><p>---</p><p>Älä vastaa tähän viestiin.<br></p>',
	),
	'mails_demandecompte_fr-fr' => array(
		'titre' => 'Demande de création de compte %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Demande de création de compte pour : %formnom% %formprenom%<br>Email : %formemail%<br>Téléphone : %formtelephone%<br>Commentaire : %formcommentaire%</p><p><br></p><p>---</p><p>Veuillez ne pas répondre à ce mail.<br></p>',
	),
	'mails_demandecompte_it-it' => array(
		'titre' => 'Richiesta di creazione dell\'account',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p><br></p><p>Richiesta di creazione account per: %formnom% %formprenom%<br>E-mail: %formemail%<br>Telefono: %formtelephone%<br>Commento: %formcommentaire%</p><br><p>---</p><p><span class="HwtZe" lang="it"><span class="jCAhz ChMk0b"><span class="ryNqvb">Per favore non rispondere a questa email.</span></span></span></p>',
	),
	'mails_demandecompte_nl-nl' => array(
		'titre' => 'Aanvraag voor een account %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Aanvraag voor een account voor: %formnom% %formprenom%<br>E-mail: %formemail%<br>Telefoon: %formtelephone%<br>Opmerking: %formcommentaire%</p><p><br></p><p>---</p><p>Gelieve niet op deze e-mail te antwoorden.<br></p>',
	),
	'mails_demandecompte_pl-pl' => array(
		'titre' => 'Wniosek o utworzenie konta %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Wniosek o utworzenie konta dla: %formnom% %formprenom%<br>E-mail: %formemail%<br>Telefon: %formtelephone%<br>Komentarz: %formcommentaire%</p><p><br></p><p>---</p><p>Prosimy nie odpowiadać na tę wiadomość.<br></p>',
	),
	'mails_demandecompte_pt-pt' => array(
		'titre' => 'Pedido de criação de conta %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>Pedido de criação de conta para: %formnom% %formprenom%<br>E-mail: %formemail%<br>Telefone: %formtelephone%<br>Comentário: %formcommentaire%</p><p><br></p><p>---</p><p>Por favor, não responda a este e-mail.<br></p>',
	),
	'mails_demandecompte_sv-se' => array(
		'titre' => 'Ansökan om konto %formnom% %formprenom%',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Ansökan om konto för: %formnom% %formprenom%<br>E-post: %formemail%<br>Telefon: %formtelephone%<br>Kommentar: %formcommentaire%</p><p><br></p><p>---</p><p>Svara inte på det här meddelandet.<br></p>',
	),
	'mails_doubleauth_da-dk' => array(
		'titre' => '[%nomdusite%] Din loginkode',
		'valeur' => '<p>Hej %prenom% %nom%,</p><p>Her er din loginkode til %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Den er gyldig i %dureevalidite% minutter og kan kun bruges én gang. Del den ikke med nogen.</p><p>Hvis du ikke har forsøgt at logge ind, skal du ændre din adgangskode.</p><p>---</p><p>Svar venligst ikke på denne e-mail.</p>',
	),
	'mails_doubleauth_de-de' => array(
		'titre' => '[%nomdusite%] Ihr Anmeldecode',
		'valeur' => '<p>Guten Tag %prenom% %nom%,</p><p>Hier ist Ihr Anmeldecode für %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Er ist %dureevalidite% Minuten gültig und kann nur einmal verwendet werden. Geben Sie ihn an niemanden weiter.</p><p>Wenn Sie sich nicht anmelden wollten, ändern Sie Ihr Passwort.</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_doubleauth_el-gr' => array(
		'titre' => '[%nomdusite%] Ο κωδικός σύνδεσής σας',
		'valeur' => '<p>Γεια σας %prenom% %nom%,</p><p>Αυτός είναι ο κωδικός σύνδεσής σας στο %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Ισχύει για %dureevalidite% λεπτά και μπορεί να χρησιμοποιηθεί μόνο μία φορά. Μην τον κοινοποιήσετε σε κανέναν.</p><p>Αν δεν προσπαθήσατε να συνδεθείτε, αλλάξτε τον κωδικό πρόσβασής σας.</p><p>---</p><p>Παρακαλούμε μην απαντήσετε σε αυτό το email.</p>',
	),
	'mails_doubleauth_en-gb' => array(
		'titre' => '[%nomdusite%] Your login code',
		'valeur' => '<p>Hello %prenom% %nom%,</p><p>Here is your login code for %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>It is valid for %dureevalidite% minutes and can only be used once. Do not share it with anyone.</p><p>If you did not attempt to log in, change your password.</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_doubleauth_es-es' => array(
		'titre' => '[%nomdusite%] Su código de acceso',
		'valeur' => '<p>Hola %prenom% %nom%,</p><p>Este es su código de acceso a %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Es válido durante %dureevalidite% minutos y solo puede utilizarse una vez. No lo comparta con nadie.</p><p>Si no ha intentado iniciar sesión, cambie su contraseña.</p><p>---</p><p>Por favor, no responda a este correo.</p>',
	),
	'mails_doubleauth_fi-fi' => array(
		'titre' => '[%nomdusite%] Kirjautumiskoodisi',
		'valeur' => '<p>Hei %prenom% %nom%,</p><p>Tässä on kirjautumiskoodisi palveluun %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Se on voimassa %dureevalidite% minuuttia, ja sitä voi käyttää vain kerran. Älä anna sitä kenellekään.</p><p>Jos et yrittänyt kirjautua, vaihda salasanasi.</p><p>---</p><p>Älä vastaa tähän viestiin.</p>',
	),
	'mails_doubleauth_fr-fr' => array(
		'titre' => '[%nomdusite%] Votre code de connexion',
		'valeur' => '<p>Bonjour %prenom% %nom%,</p><p>Voici votre code de connexion à %urlgrr% :</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Il est valable %dureevalidite% minutes et ne peut être utilisé qu\'une seule fois. Ne le communiquez à personne.</p><p>Si vous n\'êtes pas à l\'origine de cette connexion, changez votre mot de passe.</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_doubleauth_it-it' => array(
		'titre' => '[%nomdusite%] Il tuo codice di accesso',
		'valeur' => '<p>Buongiorno %prenom% %nom%,</p><p>Ecco il tuo codice di accesso a %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>È valido per %dureevalidite% minuti e può essere utilizzato una sola volta. Non comunicarlo a nessuno.</p><p>Se non hai tentato di accedere, cambia la tua password.</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_doubleauth_nl-nl' => array(
		'titre' => '[%nomdusite%] Uw aanmeldcode',
		'valeur' => '<p>Beste %prenom% %nom%,</p><p>Dit is uw aanmeldcode voor %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>De code is %dureevalidite% minuten geldig en kan maar één keer worden gebruikt. Deel de code met niemand.</p><p>Als u niet hebt geprobeerd u aan te melden, wijzig dan uw wachtwoord.</p><p>---</p><p>Gelieve niet op deze e-mail te antwoorden.</p>',
	),
	'mails_doubleauth_pl-pl' => array(
		'titre' => '[%nomdusite%] Twój kod logowania',
		'valeur' => '<p>Dzień dobry %prenom% %nom%,</p><p>Oto Twój kod logowania do %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Jest ważny przez %dureevalidite% minut i można go użyć tylko raz. Nie udostępniaj go nikomu.</p><p>Jeśli to nie Ty próbujesz się zalogować, zmień hasło.</p><p>---</p><p>Prosimy nie odpowiadać na tę wiadomość.</p>',
	),
	'mails_doubleauth_pt-pt' => array(
		'titre' => '[%nomdusite%] O seu código de acesso',
		'valeur' => '<p>Olá %prenom% %nom%,</p><p>Este é o seu código de acesso a %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>É válido durante %dureevalidite% minutos e só pode ser utilizado uma vez. Não o partilhe com ninguém.</p><p>Se não tentou iniciar sessão, altere a sua palavra-passe.</p><p>---</p><p>Por favor, não responda a este e-mail.</p>',
	),
	'mails_doubleauth_sv-se' => array(
		'titre' => '[%nomdusite%] Din inloggningskod',
		'valeur' => '<p>Hej %prenom% %nom%,</p><p>Här är din inloggningskod för %urlgrr%:</p><p style="font-size:24px;letter-spacing:4px;"><b>%code%</b></p><p>Den är giltig i %dureevalidite% minuter och kan bara användas en gång. Dela den inte med någon.</p><p>Om du inte har försökt logga in bör du byta lösenord.</p><p>---</p><p>Svara inte på det här meddelandet.</p>',
	),
	'mails_reinitmdp_da-dk' => array(
		'titre' => '[%nomdusite%] Nulstilling af din adgangskode',
		'valeur' => '<p>Hej %prenom% %nom%,</p><p>Der er anmodet om nulstilling af adgangskoden til din konto <b>%identifiant%</b> på %urlgrr%.</p><p>Klik på følgende link for at vælge en ny adgangskode:<br>%lienreinit%</p><p>Linket er gyldigt i %dureevalidite% minutter og kan kun bruges én gang. Hvis du ikke selv har bedt om dette, kan du se bort fra denne e-mail: din adgangskode bliver ikke ændret.</p><p>---</p><p>Svar venligst ikke på denne e-mail.</p>',
	),
	'mails_reinitmdp_de-de' => array(
		'titre' => '[%nomdusite%] Zurücksetzen Ihres Passworts',
		'valeur' => '<p>Guten Tag %prenom% %nom%,</p><p>Für Ihr Konto <b>%identifiant%</b> auf %urlgrr% wurde das Zurücksetzen des Passworts angefordert.</p><p>Klicken Sie auf den folgenden Link, um ein neues Passwort festzulegen:<br>%lienreinit%</p><p>Dieser Link ist %dureevalidite% Minuten gültig und kann nur einmal verwendet werden. Wenn Sie diese Anfrage nicht gestellt haben, ignorieren Sie diese E-Mail: Ihr Passwort bleibt unverändert.</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_reinitmdp_el-gr' => array(
		'titre' => '[%nomdusite%] Επαναφορά του κωδικού πρόσβασής σας',
		'valeur' => '<p>Γεια σας %prenom% %nom%,</p><p>Υποβλήθηκε αίτημα επαναφοράς του κωδικού πρόσβασης για τον λογαριασμό σας <b>%identifiant%</b> στο %urlgrr%.</p><p>Κάντε κλικ στον παρακάτω σύνδεσμο για να ορίσετε νέο κωδικό πρόσβασης:<br>%lienreinit%</p><p>Ο σύνδεσμος ισχύει για %dureevalidite% λεπτά και μπορεί να χρησιμοποιηθεί μόνο μία φορά. Αν δεν υποβάλατε εσείς αυτό το αίτημα, αγνοήστε αυτό το μήνυμα: ο κωδικός πρόσβασής σας δεν θα αλλάξει.</p><p>---</p><p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.</p>',
	),
	'mails_reinitmdp_en-gb' => array(
		'titre' => '[%nomdusite%] Reset your password',
		'valeur' => '<p>Hello %prenom% %nom%,</p><p>A password reset has been requested for your account <b>%identifiant%</b> on %urlgrr%.</p><p>Click the following link to choose a new password:<br>%lienreinit%</p><p>This link is valid for %dureevalidite% minutes and can only be used once. If you did not make this request, simply ignore this email: your password will not be changed.</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_reinitmdp_es-es' => array(
		'titre' => '[%nomdusite%] Restablecimiento de su contraseña',
		'valeur' => '<p>Hola %prenom% %nom%,</p><p>Se ha solicitado el restablecimiento de la contraseña de su cuenta <b>%identifiant%</b> en %urlgrr%.</p><p>Haga clic en el siguiente enlace para elegir una nueva contraseña:<br>%lienreinit%</p><p>Este enlace es válido durante %dureevalidite% minutos y solo puede utilizarse una vez. Si no ha realizado esta solicitud, ignore este correo: su contraseña no se modificará.</p><p>---</p><p>Por favor no responder a este email.</p>',
	),
	'mails_reinitmdp_fi-fi' => array(
		'titre' => '[%nomdusite%] Salasanan palauttaminen',
		'valeur' => '<p>Hei %prenom% %nom%,</p><p>Salasanan palauttamista on pyydetty käyttäjätilillesi <b>%identifiant%</b> palvelussa %urlgrr%.</p><p>Valitse uusi salasana napsauttamalla seuraavaa linkkiä:<br>%lienreinit%</p><p>Linkki on voimassa %dureevalidite% minuuttia, ja sitä voi käyttää vain kerran. Jos et itse tehnyt tätä pyyntöä, voit jättää tämän viestin huomiotta: salasanaasi ei muuteta.</p><p>---</p><p>Älä vastaa tähän viestiin.</p>',
	),
	'mails_reinitmdp_fr-fr' => array(
		'titre' => '[%nomdusite%] Réinitialisation de votre mot de passe',
		'valeur' => '<p>Bonjour %prenom% %nom%,</p><p>Une demande de réinitialisation du mot de passe a été effectuée pour votre compte <b>%identifiant%</b> sur %urlgrr%.</p><p>Cliquez sur le lien suivant pour choisir un nouveau mot de passe :<br>%lienreinit%</p><p>Ce lien est valable %dureevalidite% minutes et ne peut être utilisé qu\'une seule fois. Si vous n\'êtes pas à l\'origine de cette demande, ignorez ce mail : votre mot de passe ne sera pas modifié.</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_reinitmdp_it-it' => array(
		'titre' => '[%nomdusite%] Reimpostazione della password',
		'valeur' => '<p>Buongiorno %prenom% %nom%,</p><p>È stata richiesta la reimpostazione della password per il tuo account <b>%identifiant%</b> su %urlgrr%.</p><p>Fai clic sul seguente link per scegliere una nuova password:<br>%lienreinit%</p><p>Questo link è valido per %dureevalidite% minuti e può essere utilizzato una sola volta. Se non hai effettuato questa richiesta, ignora questa email: la tua password non verrà modificata.</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_reinitmdp_nl-nl' => array(
		'titre' => '[%nomdusite%] Uw wachtwoord opnieuw instellen',
		'valeur' => '<p>Beste %prenom% %nom%,</p><p>Er is gevraagd om het wachtwoord opnieuw in te stellen voor uw account <b>%identifiant%</b> op %urlgrr%.</p><p>Klik op de volgende link om een nieuw wachtwoord te kiezen:<br>%lienreinit%</p><p>Deze link is %dureevalidite% minuten geldig en kan maar één keer worden gebruikt. Als u dit niet zelf hebt aangevraagd, kunt u deze e-mail negeren: uw wachtwoord wordt niet gewijzigd.</p><p>---</p><p>Gelieve niet op deze e-mail te antwoorden.</p>',
	),
	'mails_reinitmdp_pl-pl' => array(
		'titre' => '[%nomdusite%] Resetowanie hasła',
		'valeur' => '<p>Dzień dobry %prenom% %nom%,</p><p>Złożono wniosek o zresetowanie hasła do Twojego konta <b>%identifiant%</b> w serwisie %urlgrr%.</p><p>Kliknij poniższy link, aby ustawić nowe hasło:<br>%lienreinit%</p><p>Link jest ważny przez %dureevalidite% minut i można go użyć tylko raz. Jeśli to nie Ty złożyłeś ten wniosek, zignoruj tę wiadomość: Twoje hasło nie zostanie zmienione.</p><p>---</p><p>Prosimy nie odpowiadać na tę wiadomość.</p>',
	),
	'mails_reinitmdp_pt-pt' => array(
		'titre' => '[%nomdusite%] Reposição da sua palavra-passe',
		'valeur' => '<p>Olá %prenom% %nom%,</p><p>Foi feito um pedido de reposição da palavra-passe para a sua conta <b>%identifiant%</b> em %urlgrr%.</p><p>Clique na seguinte ligação para escolher uma nova palavra-passe:<br>%lienreinit%</p><p>Esta ligação é válida durante %dureevalidite% minutos e só pode ser utilizada uma vez. Se não fez este pedido, ignore este e-mail: a sua palavra-passe não será alterada.</p><p>---</p><p>Por favor, não responda a este e-mail.</p>',
	),
	'mails_reinitmdp_sv-se' => array(
		'titre' => '[%nomdusite%] Återställning av ditt lösenord',
		'valeur' => '<p>Hej %prenom% %nom%,</p><p>En begäran om återställning av lösenordet har gjorts för ditt konto <b>%identifiant%</b> på %urlgrr%.</p><p>Klicka på följande länk för att välja ett nytt lösenord:<br>%lienreinit%</p><p>Länken är giltig i %dureevalidite% minuter och kan bara användas en gång. Om det inte var du som gjorde begäran kan du bortse från det här meddelandet: ditt lösenord ändras inte.</p><p>---</p><p>Svara inte på det här meddelandet.</p>',
	),
	'mails_resa_1_1_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Ny reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Brugeren %logincompletuser% har reserveret %ressource% (%domaine%)</p><p><br></p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Neue Reservierung %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat reserviert %ressource% (%domaine%)</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p></p>',
	),
	'mails_resa_1_1_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Νέα κράτηση %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο χρήστης %logincompletuser% έκανε κράτηση για %ressource% (%domaine%)</p><p><br></p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - New reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has reserved %ressource% (%domaine%)</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_1_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Nueva reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% ha reservado %ressource% (%domaine%)</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_1_1_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Uusi varaus %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjä %logincompletuser% on varannut resurssin %ressource% (%domaine%)</p><p><br></p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Nouvelle réservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a réservé %ressource% (%domaine%)</p><p><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Nuova prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha riservato %ressource% (%domaine%)</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_1_1_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Nieuwe reservering %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Gebruiker %logincompletuser% heeft %ressource% (%domaine%) gereserveerd</p><p><br></p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Nowa rezerwacja %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Użytkownik %logincompletuser% zarezerwował %ressource% (%domaine%)</p><p><br></p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Nova reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O utilizador %logincompletuser% reservou %ressource% (%domaine%)</p><p><br></p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_1_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Ny bokning %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Användaren %logincompletuser% har bokat %ressource% (%domaine%)</p><p><br></p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Ny reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p>Brugeren %logincompletuser% har reserveret %ressource% (%domaine%) til dig </p><p><p><br></p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Neue Reservierung %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% für Sie reserviert hat %ressource% (%domaine%)</p><br><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_1_2_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Νέα κράτηση %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p>Ο χρήστης %logincompletuser% έκανε για εσάς κράτηση για %ressource% (%domaine%) </p><p><p><br></p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - New reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has reserved for you %ressource% (%domaine%)</p><br><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>',
	),
	'mails_resa_1_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Nueva reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% ha reservado para ti %ressource% (%domaine%)</p><br><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_1_2_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Uusi varaus %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p>Käyttäjä %logincompletuser% on varannut sinulle resurssin %ressource% (%domaine%) </p><p><p><br></p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Nouvelle réservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p>L\'utilisateur %logincompletuser%&nbsp; a réservé pour vous %ressource% (%domaine%) </p><p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Nuova prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ti ha riservato %ressource% (%domaine%)</p><br><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_1_2_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Nieuwe reservering %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p>Gebruiker %logincompletuser% heeft voor u %ressource% (%domaine%) gereserveerd </p><p><p><br></p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Nowa rezerwacja %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p>Użytkownik %logincompletuser% zarezerwował dla Ciebie %ressource% (%domaine%) </p><p><p><br></p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Nova reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p>O utilizador %logincompletuser% reservou para si %ressource% (%domaine%) </p><p><p><br></p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_1_2_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Ny bokning %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p>Användaren %logincompletuser% har bokat %ressource% (%domaine%) åt dig </p><p><p><br></p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p><p></p><p></p><p></p></p>',
	),
	'mails_resa_2_1_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Ændring af en reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Brugeren %logincompletuser% har ændret reservationen af ressourcen %ressource% (%domaine%)</p><p><br></p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung ändern %enattentemoderation%',
		'valeur' => "<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat folgende Reservierung geändert %ressource% (%domaine%)</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p>",
	),
	'mails_resa_2_1_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Τροποποίηση κράτησης %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο χρήστης %logincompletuser% τροποποίησε την κράτηση του πόρου %ressource% (%domaine%)</p><p><br></p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Modifying a reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has modified the reservation of %ressource% (%domaine%)</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Modificación de una reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% cambió la reserva del recurso %ressource%  (%domaine%)</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_1_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varauksen muutos %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjä %logincompletuser% on muuttanut resurssin %ressource% (%domaine%) varausta</p><p><br></p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Modification d\'une réservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a modifié la réservation de la ressource %ressource% (%domaine%)</p><p><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Modifica di una prenotazione %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha cambiato la prenotazione della risorsa %ressource%  (%domaine%)</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p>',
	),
	'mails_resa_2_1_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Wijziging van een reservering %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Gebruiker %logincompletuser% heeft de reservering van het middel %ressource% (%domaine%) gewijzigd</p><p><br></p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Zmiana rezerwacji %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Użytkownik %logincompletuser% zmienił rezerwację zasobu %ressource% (%domaine%)</p><p><br></p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Alteração de uma reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O utilizador %logincompletuser% alterou a reserva do recurso %ressource% (%domaine%)</p><p><br></p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<br></p>',
	),
	'mails_resa_2_1_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Ändring av en bokning %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Användaren %logincompletuser% har ändrat bokningen av resursen %ressource% (%domaine%)</p><p><br></p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p><p>%resaconfirmation%</p><p><br></p><p>------</p><p>%raisonmail%<br></p><p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<br></p>',
	),
	'mails_resa_2_2_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Ændring af en reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Brugeren %logincompletuser% har ændret den reservation af ressourcen %ressource% (%domaine%), som du havde foretaget.</p><p><br></p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung ändern %enattentemoderation%',
		'valeur' => "<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat folgende Reservierung geändert %ressource% (%domaine%) das du getan hast.</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p>",
	),
	'mails_resa_2_2_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Τροποποίηση κράτησης %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο χρήστης %logincompletuser% τροποποίησε την κράτηση του πόρου %ressource% (%domaine%) που είχατε κάνει.</p><p><br></p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Modifying a reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has modified the reservation of %ressource% (%domaine%) that you had done.</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Modificación de una reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% cambió la reserva del recurso %ressource%  (%domaine%) que habías hecho.</p><br><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varauksen muutos %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjä %logincompletuser% on muuttanut tekemääsi resurssin %ressource% (%domaine%) varausta.</p><p><br></p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Modification d\'une réservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a modifié la réservation de la ressource %ressource% (%domaine%)&nbsp; que vous aviez effectuée.</p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Modifica di una prenotazione %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha cambiato la prenotazione della risorsa %ressource%  (%domaine%) che avevi fatto.<br></p><p><br></p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Wijziging van een reservering %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Gebruiker %logincompletuser% heeft uw reservering van het middel %ressource% (%domaine%) gewijzigd.</p><p><br></p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Zmiana rezerwacji %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Użytkownik %logincompletuser% zmienił dokonaną przez Ciebie rezerwację zasobu %ressource% (%domaine%).</p><p><br></p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Alteração de uma reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O utilizador %logincompletuser% alterou a reserva do recurso %ressource% (%domaine%) que tinha efetuado.</p><p><br></p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_2_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Ändring av en bokning %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Användaren %logincompletuser% har ändrat bokningen av resursen %ressource% (%domaine%) som du hade gjort.</p><p><br></p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p></p>',
	),
	'mails_resa_2_3_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Reservation afventer godkendelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Følgende reservation af %ressource% (%domaine%) afventer godkendelse</p><p>Reserveret af %logincompletuser%</p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Reservierung ist im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Der folgende vorbehalt wartet auf die moderation %ressource%  (%domaine%)</p><p>Gebucht von %logincompletuser%</p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_2_3_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Κράτηση σε αναμονή έγκρισης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Η ακόλουθη κράτηση για %ressource% (%domaine%) είναι σε αναμονή έγκρισης</p><p>Κράτηση από %logincompletuser%</p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The following reservation is awaiting moderation for %ressource% (%domaine%)</p><p>Booked by %logincompletuser%</p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p><br></p><p></p>',
	),
	'mails_resa_2_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>La siguiente reserva está pendiente de moderación para %ressource% (%domaine%)</p><p>Reservado por %logincompletuser%<br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varaus odottaa hyväksyntää',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Seuraava resurssin %ressource% (%domaine%) varaus odottaa hyväksyntää</p><p>Varaaja: %logincompletuser%</p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La réservation suivante est en attente de modération pour %ressource% (%domaine%)</p><p>Réservé par %logincompletuser%</p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La seguente prenotazione è in attesa di moderazione per %ressource%  (%domaine%) <br></p><p><br></p><p>Prenotato da %logincompletuser%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Reservering in afwachting van goedkeuring',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>De volgende reservering van %ressource% (%domaine%) is in afwachting van goedkeuring</p><p>Gereserveerd door %logincompletuser%</p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Rezerwacja oczekuje na akceptację',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Następująca rezerwacja zasobu %ressource% (%domaine%) oczekuje na akceptację</p><p>Zarezerwowane przez %logincompletuser%</p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Reserva a aguardar aceitação',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>A seguinte reserva de %ressource% (%domaine%) está a aguardar aceitação</p><p>Reservado por %logincompletuser%</p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_2_3_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Bokning väntar på godkännande',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Följande bokning av %ressource% (%domaine%) väntar på godkännande</p><p>Bokad av %logincompletuser%</p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p>',
	),
	'mails_resa_3_1_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Sletning af en reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Brugeren %logincompletuser% har slettet reservationen af %ressource% (%domaine%)</p><p><br></p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat folgende Reservierung gelöscht %ressource%</p><p><br></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_3_1_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διαγραφή κράτησης %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο χρήστης %logincompletuser% διέγραψε την κράτηση για %ressource% (%domaine%)</p><p><br></p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has deleted the reservation of %ressource%</p><p><br></p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% eliminó la reserva de %ressource%  (%domaine%)</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_1_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varauksen poisto %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjä %logincompletuser% on poistanut resurssin %ressource% (%domaine%) varauksen</p><p><br></p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser% a supprimé la réservation de %ressource% (%domaine%)</p><p><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% cancellata la prenotazione di %ressource%  (%domaine%)</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_1_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Verwijdering van een reservering %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Gebruiker %logincompletuser% heeft de reservering van %ressource% (%domaine%) verwijderd</p><p><br></p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Usunięcie rezerwacji %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Użytkownik %logincompletuser% usunął rezerwację %ressource% (%domaine%)</p><p><br></p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Eliminação de uma reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O utilizador %logincompletuser% eliminou a reserva de %ressource% (%domaine%)</p><p><br></p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_1_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Borttagning av en bokning %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Användaren %logincompletuser% har tagit bort bokningen av %ressource% (%domaine%)</p><p><br></p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p><p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<br></p><p></p>',
	),
	'mails_resa_3_2_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Sletning af en reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p>Brugeren %logincompletuser% har slettet den reservation af ressourcen %ressource% (%domaine%), som du havde foretaget.</p><p><p><br></p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Der Benutzer %logincompletuser% hat die von Ihnen vorgenommene Reservierung der Ressource %ressource% (%domaine%) geändert.<br></p><p><br></p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_3_2_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διαγραφή κράτησης %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p>Ο χρήστης %logincompletuser% διέγραψε την κράτηση του πόρου %ressource% (%domaine%) που είχατε κάνει.</p><p><p><br></p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% has deleted the reservation of %ressource% that you had done.</p><br><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_3_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% eliminó la reserva de %ressource%  (%domaine%) que habías hecho.</p><p><br></p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_3_2_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varauksen poisto %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p>Käyttäjä %logincompletuser% on poistanut tekemäsi resurssin %ressource% (%domaine%) varauksen.</p><p><p><br></p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p>L\'utilisateur %logincompletuser% a supprimé la réservation de la ressource %ressource% (%domaine%)&nbsp; que vous aviez effectuée.</p><p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% -  Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% cancellata la prenotazione di %ressource%  (%domaine%) che avevi fatto.</p><br><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_3_2_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Verwijdering van een reservering %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p>Gebruiker %logincompletuser% heeft uw reservering van het middel %ressource% (%domaine%) verwijderd.</p><p><p><br></p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Usunięcie rezerwacji %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p>Użytkownik %logincompletuser% usunął dokonaną przez Ciebie rezerwację zasobu %ressource% (%domaine%).</p><p><p><br></p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Eliminação de uma reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p>O utilizador %logincompletuser% eliminou a reserva do recurso %ressource% (%domaine%) que tinha efetuado.</p><p><p><br></p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_2_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Borttagning av en bokning %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p>Användaren %logincompletuser% har tagit bort bokningen av resursen %ressource% (%domaine%) som du hade gjort.</p><p><p><br></p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p></p>',
	),
	'mails_resa_3_3_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Sletning af en reservation',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Brugeren %logincompletuser% har slettet reservationsanmodningen for ressourcen %ressource% (%domaine%)</p><p><br></p><p><u>Påmindelse om anmodningen:</u><br></p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen',
		'valeur' => "<p><p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p>Benutzer %logincompletuser% hat Buchungsanfrage für Ressource %ressource% (%domaine%) gelöscht</p><p><p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p><br></p><p></p></p>",
	),
	'mails_resa_3_3_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διαγραφή κράτησης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο χρήστης %logincompletuser% διέγραψε το αίτημα κράτησης για τον πόρο %ressource% (%domaine%)</p><p><br></p><p><u>Υπενθύμιση του αιτήματος:</u><br></p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation',
		'valeur' => "<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The\r\n user %logincompletuser% deleted the booking request for the resource \r\n%ressource% (%domaine%)<br></p><p><br><u>Reminder of the request :</u></p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>",
	),
	'mails_resa_3_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p>El usuario %logincompletuser% eliminó la solicitud de reserva para el recurso %ressource% (%domaine%)<p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varauksen poisto',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjä %logincompletuser% on poistanut resurssia %ressource% (%domaine%) koskevan varauspyynnön</p><p><br></p><p><u>Muistutus pyynnöstä:</u><br></p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation',
		'valeur' => "<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L'utilisateur %logincompletuser%&nbsp; a supprimé la demande de réservation \r\npour la ressource %ressource% (%domaine%)</p><p><br></p><p><u>Rappel de la demande:</u><br></p><p>Réservation au nom de l'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>",
	),
	'mails_resa_3_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha eliminato la richiesta di prenotazione per la risorsa %ressource% (%domaine%)<br></p><br><p><u>Promemoria della richiesta :<br></u>Prenotazione per conto dell\'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Verwijdering van een reservering',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Gebruiker %logincompletuser% heeft de reserveringsaanvraag voor het middel %ressource% (%domaine%) verwijderd</p><p><br></p><p><u>Herinnering aan de aanvraag:</u><br></p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Usunięcie rezerwacji',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Użytkownik %logincompletuser% usunął wniosek o rezerwację zasobu %ressource% (%domaine%)</p><p><br></p><p><u>Przypomnienie wniosku:</u><br></p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Eliminação de uma reserva',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O utilizador %logincompletuser% eliminou o pedido de reserva do recurso %ressource% (%domaine%)</p><p><br></p><p><u>Lembrete do pedido:</u><br></p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_3_3_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Borttagning av en bokning',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Användaren %logincompletuser% har tagit bort bokningsförfrågan för resursen %ressource% (%domaine%)</p><p><br></p><p><u>Påminnelse om förfrågan:</u><br></p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p>',
	),
	'mails_resa_4_1_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Sletning af en reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Fristen for bekræftelse af reservationen er overskredet.</p><p>Automatisk sletning af reservationen af ressourcen %ressource% (%domaine%) </p><p><br></p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Die Frist für die Reservierungsbestätigung ist abgelaufen.</p>Automatisches Löschen der Ressourcenreservierung %ressource% (%domaine%) <p></p><p><br></p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_4_1_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διαγραφή κράτησης %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Η προθεσμία επιβεβαίωσης της κράτησης έχει λήξει.</p><p>Αυτόματη διαγραφή της κράτησης του πόρου %ressource% (%domaine%) </p><p><br></p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The delay of confirmation of the reservation is exceeded.</p><p>Automatic suppression of the reservation of %ressource% (%domaine%) </p><p><br></p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El plazo de confirmación de reserva sobrepasó.</p><p>Supresión automático de la reserva de %ressource%  (%domaine%)</p><p><br></p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_1_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varauksen poisto %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Varauksen vahvistamisen määräaika on ylittynyt.</p><p>Resurssin %ressource% (%domaine%) varauksen automaattinen poisto </p><p><br></p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Le délai de confirmation de réservation a été dépassé.</p><p>Suppression automatique de la réservation de la ressource %ressource% (%domaine%) </p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>Il termine per la conferma della prenotazione è scaduto.<br>Cancellazione automatica della prenotazione di %ressource%  (%domaine%)</p><p><br></p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_1_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Verwijdering van een reservering %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>De termijn voor het bevestigen van de reservering is verstreken.</p><p>Automatische verwijdering van de reservering van het middel %ressource% (%domaine%) </p><p><br></p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Usunięcie rezerwacji %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Termin potwierdzenia rezerwacji upłynął.</p><p>Automatyczne usunięcie rezerwacji zasobu %ressource% (%domaine%) </p><p><br></p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Eliminação de uma reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O prazo de confirmação da reserva foi ultrapassado.</p><p>Eliminação automática da reserva do recurso %ressource% (%domaine%) </p><p><br></p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_1_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Borttagning av en bokning %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Tidsfristen för att bekräfta bokningen har passerat.</p><p>Automatisk borttagning av bokningen av resursen %ressource% (%domaine%) </p><p><br></p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Sletning af en reservation %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Fristen for bekræftelse af reservationen er overskredet.</p><p>Automatisk sletning af reservationen af ressourcen %ressource% (%domaine%) </p><p><br></p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Eine Reservierung löschen %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Die Frist für die Reservierungsbestätigung ist abgelaufen.</p>Automatisches Löschen der Ressourcenreservierung %ressource% (%domaine%) <p></p><p><br></p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_4_2_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διαγραφή κράτησης %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Η προθεσμία επιβεβαίωσης της κράτησης έχει λήξει.</p><p>Αυτόματη διαγραφή της κράτησης του πόρου %ressource% (%domaine%) </p><p><br></p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Deleting a reservation %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The delay of confirmation of the reservation is exceeded.</p><p>Automatic suppression of the reservation of %ressource% (%domaine%) </p><p><br></p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Supresión de una reserva %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El plazo de confirmación de reserva sobrepasó.</p><p>Supresión automático de la reserva de %ressource%  (%domaine%)</p><p><br></p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_2_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varauksen poisto %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Varauksen vahvistamisen määräaika on ylittynyt.</p><p>Resurssin %ressource% (%domaine%) varauksen automaattinen poisto </p><p><br></p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Suppression d\'une réservation  %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Le délai de confirmation de réservation a été dépassé.</p><p>Suppression automatique de la réservation de la ressource %ressource% (%domaine%) </p><p><br></p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Soppressione di una prenotazione %enattentemoderation%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>Il termine per la conferma della prenotazione è scaduto.<br>Cancellazione automatica della prenotazione di %ressource%  (%domaine%)</p><p><br></p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p></p><p></p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_4_2_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Verwijdering van een reservering %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>De termijn voor het bevestigen van de reservering is verstreken.</p><p>Automatische verwijdering van de reservering van het middel %ressource% (%domaine%) </p><p><br></p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Usunięcie rezerwacji %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Termin potwierdzenia rezerwacji upłynął.</p><p>Automatyczne usunięcie rezerwacji zasobu %ressource% (%domaine%) </p><p><br></p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Eliminação de uma reserva %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O prazo de confirmação da reserva foi ultrapassado.</p><p>Eliminação automática da reserva do recurso %ressource% (%domaine%) </p><p><br></p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p></p>',
	),
	'mails_resa_4_2_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Borttagning av en bokning %enattentemoderation%',
		'valeur' => '<p><p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Tidsfristen för att bekräfta bokningen har passerat.</p><p>Automatisk borttagning av bokningen av resursen %ressource% (%domaine%) </p><p><br></p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%</p><p><p><br></p><p>------<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p></p>',
	),
	'mails_resa_5_1_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Reservation afventer godkendelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Følgende reservation af %ressource% (%domaine%) afventer godkendelse</p><p>Reserveret af %logincompletuser%</p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Reservierung ist im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Der folgende vorbehalt wartet auf die moderation %ressource%  (%domaine%)</p><p>Gebucht von %logincompletuser%</p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_5_1_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Κράτηση σε αναμονή έγκρισης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Η ακόλουθη κράτηση για %ressource% (%domaine%) είναι σε αναμονή έγκρισης</p><p>Κράτηση από %logincompletuser%</p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The following reservation is awaiting moderation for %ressource% (%domaine%)</p><p>Booked by %logincompletuser%</p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p><br></p><p></p>',
	),
	'mails_resa_5_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>La siguiente reserva está pendiente de moderación para %ressource% (%domaine%)</p><p>Reservado por %logincompletuser%<br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varaus odottaa hyväksyntää',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Seuraava resurssin %ressource% (%domaine%) varaus odottaa hyväksyntää</p><p>Varaaja: %logincompletuser%</p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La réservation suivante est en attente de modération pour %ressource% (%domaine%)</p><p>Réservé par %logincompletuser%</p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La seguente prenotazione è in attesa di moderazione per %ressource%  (%domaine%) <br></p><p><br></p><p>Prenotato da %logincompletuser%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Reservering in afwachting van goedkeuring',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>De volgende reservering van %ressource% (%domaine%) is in afwachting van goedkeuring</p><p>Gereserveerd door %logincompletuser%</p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Rezerwacja oczekuje na akceptację',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Następująca rezerwacja zasobu %ressource% (%domaine%) oczekuje na akceptację</p><p>Zarezerwowane przez %logincompletuser%</p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Reserva a aguardar aceitação',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>A seguinte reserva de %ressource% (%domaine%) está a aguardar aceitação</p><p>Reservado por %logincompletuser%</p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_5_1_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Bokning väntar på godkännande',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Följande bokning av %ressource% (%domaine%) väntar på godkännande</p><p>Bokad av %logincompletuser%</p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p>',
	),
	'mails_resa_5_2_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Reservation afventer godkendelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Din anmodning afventer godkendelse.</p><p>Du får besked, så snart ressourcens ansvarlige har truffet en beslutning.</p><p><br></p><p><u>Påmindelse om anmodningen:</u></p><p> Ressource: %ressource% (%domaine%)<br></p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Reservierung ist im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p>Ihre Anfrage steht zur Moderation aus.<br>Sie werden benachrichtigt, sobald der Ressourcenmanager eine Entscheidung trifft.<p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_5_2_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Κράτηση σε αναμονή έγκρισης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Το αίτημά σας είναι σε αναμονή έγκρισης.</p><p>Θα ειδοποιηθείτε μόλις ο υπεύθυνος του πόρου λάβει απόφαση.</p><p><br></p><p><u>Υπενθύμιση του αιτήματος:</u></p><p> Πόρος: %ressource% (%domaine%)<br></p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>Your request is pending moderation.</p><p>You will be notified as soon as the resource manager decides.</p><p><u>Reminder of the request:</u><br></p><p>Booked by %logincompletuser%</p><p>Reservation in the name of %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>',
	),
	'mails_resa_5_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p>Su solicitud está pendiente de moderación.<br>Se le notificará tan pronto como el administrador de recursos decida.<p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_2_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Varaus odottaa hyväksyntää',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Pyyntösi odottaa hyväksyntää.</p><p>Saat ilmoituksen heti, kun resurssin vastuuhenkilö on tehnyt päätöksen.</p><p><br></p><p><u>Muistutus pyynnöstä:</u></p><p> Resurssi: %ressource% (%domaine%)<br></p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Votre demande est en attente de modération.</p><p>Vous serez notifié dès la décision du gestionnaire de la ressource.</p><p><br></p><p><u>Rappel de la demande:</u></p><p> Ressource : %ressource% (%domaine%)<br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La tua richiesta è in attesa di moderazione.<br>Riceverai una notifica non appena il responsabile delle risorse deciderà.<br></p><br><p><u>Promemoria della richiesta :<br></u>Prenotazione per conto dell\'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_2_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Reservering in afwachting van goedkeuring',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Uw aanvraag is in afwachting van goedkeuring.</p><p>U ontvangt bericht zodra de beheerder van het middel een beslissing heeft genomen.</p><p><br></p><p><u>Herinnering aan de aanvraag:</u></p><p> Middel: %ressource% (%domaine%)<br></p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Rezerwacja oczekuje na akceptację',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Twój wniosek oczekuje na akceptację.</p><p>Otrzymasz powiadomienie, gdy tylko zarządca zasobu podejmie decyzję.</p><p><br></p><p><u>Przypomnienie wniosku:</u></p><p> Zasób: %ressource% (%domaine%)<br></p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Reserva a aguardar aceitação',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O seu pedido está a aguardar aceitação.</p><p>Será notificado assim que o gestor do recurso tomar uma decisão.</p><p><br></p><p><u>Lembrete do pedido:</u></p><p> Recurso: %ressource% (%domaine%)<br></p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_2_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Bokning väntar på godkännande',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Din förfrågan väntar på godkännande.</p><p>Du meddelas så snart resursens ansvarige har fattat ett beslut.</p><p><br></p><p><u>Påminnelse om förfrågan:</u></p><p> Resurs: %ressource% (%domaine%)<br></p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p><p></p>',
	),
	'mails_resa_5_3_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Behandling af en reservation, der afventer godkendelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>En reservationsanmodning skal godkendes:</p><p>%urldetail%<br></p><p>Følgende reservation af %ressource% (%domaine%) afventer godkendelse</p><p>Reserveret af %logincompletuser%</p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%',
	),
	'mails_resa_5_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verarbeitung einer Reservierung im Warten von Moderation',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Eine Reservierungsanfrage lautet nun:</p><p>%urldetail%</p><p>Der folgende vorbehalt wartet auf die moderation %ressource%  (%domaine%)</p><p>Gebucht von %logincompletuser%</p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p><br></p><p></p>",
	),
	'mails_resa_5_3_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διεκπεραίωση κράτησης σε αναμονή έγκρισης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ένα αίτημα κράτησης χρειάζεται έγκριση:</p><p>%urldetail%<br></p><p>Η ακόλουθη κράτηση για %ressource% (%domaine%) είναι σε αναμονή έγκρισης</p><p>Κράτηση από %logincompletuser%</p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%',
	),
	'mails_resa_5_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Processing of a reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>A reservation request is to be moderated :</p><p>%urldetail%</p><p>The following reservation is awaiting moderation for %ressource% (%domaine%)<br></p><p>Booked by %logincompletuser%</p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>',
	),
	'mails_resa_5_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Tratamiento de una reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>Una solicitud de reserva debe ser moderada :</p><p>%urldetail%</p>La siguiente reserva está pendiente de moderación para %ressource% (%domaine%)<p></p><p>Reservado por %logincompletuser%</p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_3_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Hyväksyntää odottavan varauksen käsittely',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Varauspyyntö odottaa hyväksyntää:</p><p>%urldetail%<br></p><p>Seuraava resurssin %ressource% (%domaine%) varaus odottaa hyväksyntää</p><p>Varaaja: %logincompletuser%</p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%',
	),
	'mails_resa_5_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Traitement d\'une réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Une demande de réservation est à modérer :</p><p>%urldetail%<br></p><p>La réservation suivante est en attente de modération pour %ressource% (%domaine%)</p><p>Réservé par %logincompletuser%</p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%',
	),
	'mails_resa_5_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Trattamento di una prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>Una richiesta di prenotazione deve essere moderata :</p><p>%urldetail%</p><p>La seguente prenotazione è in attesa di moderazione per %ressource% (%domaine%)<br></p>Prenotato da %logincompletuser%<p>Prenotazione per conto dell\'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_5_3_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Behandeling van een reservering in afwachting van goedkeuring',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Er moet een reserveringsaanvraag worden beoordeeld:</p><p>%urldetail%<br></p><p>De volgende reservering van %ressource% (%domaine%) is in afwachting van goedkeuring</p><p>Gereserveerd door %logincompletuser%</p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%',
	),
	'mails_resa_5_3_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Rozpatrzenie rezerwacji oczekującej na akceptację',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Wniosek o rezerwację wymaga akceptacji:</p><p>%urldetail%<br></p><p>Następująca rezerwacja zasobu %ressource% (%domaine%) oczekuje na akceptację</p><p>Zarezerwowane przez %logincompletuser%</p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%',
	),
	'mails_resa_5_3_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Tratamento de uma reserva a aguardar aceitação',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>Há um pedido de reserva para moderar:</p><p>%urldetail%<br></p><p>A seguinte reserva de %ressource% (%domaine%) está a aguardar aceitação</p><p>Reservado por %logincompletuser%</p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%',
	),
	'mails_resa_5_3_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Behandling av en bokning som väntar på godkännande',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>En bokningsförfrågan behöver godkännas:</p><p>%urldetail%<br></p><p>Följande bokning av %ressource% (%domaine%) väntar på godkännande</p><p>Bokad av %logincompletuser%</p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%',
	),
	'mails_resa_6_1_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Behandling af en reservation, der afventer godkendelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Brugeren %logincompletuser% har behandlet reservationsanmodningen for ressourcen %ressource% (%domaine%) på vegne af brugeren %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Se detaljer:</p><p>%urldetail%</p><p><br></p><p><u>Påmindelse om anmodningen:</u><br></p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verarbeitung einer Reservierung im Warten von Moderation %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer %logincompletuser% hat die Reservierungsanfrage für Ressource %ressource% (%domaine%) im Namen von Benutzer %logincompletbeneficiaire% verarbeitet</p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Sehen Sie sich die Details an :</p><p>%urldetail%</p><p><br></p><p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_6_1_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διεκπεραίωση κράτησης σε αναμονή έγκρισης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο χρήστης %logincompletuser% διεκπεραίωσε το αίτημα κράτησης του πόρου %ressource% (%domaine%) στο όνομα του χρήστη %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Δείτε τις λεπτομέρειες:</p><p>%urldetail%</p><p><br></p><p><u>Υπενθύμιση του αιτήματος:</u><br></p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Processing of a reservation waiting for a moderation',
		'valeur' => '<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The user %logincompletuser% processed the resource booking request %ressource% (%domaine%) on behalf of the user %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>See the details :</p><p>%urldetail%</p><p><br><u>Reminder of the request :</u></p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%',
	),
	'mails_resa_6_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Tratamiento de una reserva en espera de moderación',
		'valeur' => '<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El usuario %logincompletuser% procesó la solicitud de reserva del recurso %ressource% (%domaine%) en nombre del usuario %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Ver los detalles :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Hyväksyntää odottavan varauksen käsittely',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjä %logincompletuser% on käsitellyt resurssia %ressource% (%domaine%) koskevan varauspyynnön käyttäjän %logincompletbeneficiaire% nimissä</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Näytä tiedot:</p><p>%urldetail%</p><p><br></p><p><u>Muistutus pyynnöstä:</u><br></p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Traitement d\'une réservation en attente de modération',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L\'utilisateur %logincompletuser%&nbsp; a traité la demande de réservation de  la ressource %ressource% (%domaine%) au nom de l\'utilisateur %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Voir les détails :</p><p>%urldetail%</p><p><br></p><p><u>Rappel de la demande:</u><br></p><p>Réservation au nom de l\'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><br><p>------</p><p>%raisonmail%</p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Trattamento di una prenotazione in attesa di moderazione',
		'valeur' => '<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L\'utente %logincompletuser% ha elaborato la richiesta di prenotazione per la risorsa %ressource% (%domaine%) per conto dell\'utente %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Guarda i dettagli :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Promemoria della richiesta :</u><br></p><p>Prenotato da %logincompletuser%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Behandeling van een reservering in afwachting van goedkeuring',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Gebruiker %logincompletuser% heeft de reserveringsaanvraag voor het middel %ressource% (%domaine%) op naam van gebruiker %logincompletbeneficiaire% behandeld</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Details bekijken:</p><p>%urldetail%</p><p><br></p><p><u>Herinnering aan de aanvraag:</u><br></p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Rozpatrzenie rezerwacji oczekującej na akceptację',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Użytkownik %logincompletuser% rozpatrzył wniosek o rezerwację zasobu %ressource% (%domaine%) w imieniu użytkownika %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Zobacz szczegóły:</p><p>%urldetail%</p><p><br></p><p><u>Przypomnienie wniosku:</u><br></p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Tratamento de uma reserva a aguardar aceitação',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O utilizador %logincompletuser% tratou o pedido de reserva do recurso %ressource% (%domaine%) em nome do utilizador %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Ver os detalhes:</p><p>%urldetail%</p><p><br></p><p><u>Lembrete do pedido:</u><br></p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p>',
	),
	'mails_resa_6_1_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Behandling av en bokning som väntar på godkännande',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Användaren %logincompletuser% har behandlat bokningsförfrågan för resursen %ressource% (%domaine%) i användarens namn %logincompletbeneficiaire%</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Visa detaljer:</p><p>%urldetail%</p><p><br></p><p><u>Påminnelse om förfrågan:</u><br></p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><br><p>------</p><p>%raisonmail%</p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p>',
	),
	'mails_resa_6_2_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Behandling af en reservation, der afventer godkendelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Brugeren %logincompletuser% har behandlet din reservationsanmodning for ressourcen %ressource% (%domaine%)</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Se detaljer:</p><p>%urldetail%</p><p><br></p><p><u>Påmindelse om anmodningen:</u><br></p><p>Reservation på vegne af brugeren %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%<p></p><p></p><p></p>',
	),
	'mails_resa_6_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verarbeitung einer Reservierung im Warten von Moderation %enattentemoderation%',
		'valeur' => "<p>%nometablissement% - Automatische Nachricht von der GRR Webseite : %urlgrr%</p><p>Benutzer\r\n %logincompletuser% Ihre Reservierungsanfrage für die Ressource wurde bearbeitet %ressource% (%domaine%)</p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Sehen Sie sich die Details an :</p><p>%urldetail%</p><p><br></p><p><u>Erinnerung an die Anfrage:</u><br></p><p></p><p>Reservierung im Namen von&nbsp; %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%<p></p>",
	),
	'mails_resa_6_2_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Διεκπεραίωση κράτησης σε αναμονή έγκρισης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο χρήστης %logincompletuser% διεκπεραίωσε το αίτημα κράτησής σας για τον πόρο %ressource% (%domaine%)</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Δείτε τις λεπτομέρειες:</p><p>%urldetail%</p><p><br></p><p><u>Υπενθύμιση του αιτήματος:</u><br></p><p>Κράτηση στο όνομα του χρήστη %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%<p></p><p></p><p></p>',
	),
	'mails_resa_6_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Processing of a reservation waiting for a moderation',
		'valeur' => "<p>%nometablissement% - Automatic message emitted by GRR site : %urlgrr%</p><p>The\r\n user %logincompletuser% processed your reservation request for the resource \r\n%ressource% (%domaine%)<br></p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>See the details :</p><p>%urldetail%</p><p><br><u>Reminder of the request :</u></p><p>Reservation on behalf of the user : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%<p></p>",
	),
	'mails_resa_6_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Tratamiento de una reserva en espera de moderación',
		'valeur' => "<p>%nometablissement% - Mensaje automático emitido por el GRR : %urlgrr%</p><p>El\r\n usuario %logincompletuser% procesó su solicitud de reserva para el recurso\r\n%ressource% (%domaine%)<br></p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Ver los detalles :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Recordatorio de la solicitud:</u><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><br><p>------</p><p>%raisonmail%<br></p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%<p></p>",
	),
	'mails_resa_6_2_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Hyväksyntää odottavan varauksen käsittely',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Käyttäjä %logincompletuser% on käsitellyt resurssia %ressource% (%domaine%) koskevan varauspyyntösi</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Näytä tiedot:</p><p>%urldetail%</p><p><br></p><p><u>Muistutus pyynnöstä:</u><br></p><p>Varaus käyttäjän %logincompletbeneficiaire% nimissä</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%<p></p><p></p><p></p>',
	),
	'mails_resa_6_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Traitement d\'une réservation en attente de modération',
		'valeur' => "<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>L'utilisateur %logincompletuser%&nbsp; a traité la demande de votre réservation \r\npour la ressource %ressource% (%domaine%)</p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Voir les détails :</p><p>%urldetail%</p><p><br></p><p><u>Rappel de la demande:</u><br></p><p>Réservation au nom de l'utilisateur %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%<p></p><p></p><p></p>",
	),
	'mails_resa_6_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Trattamento di una prenotazione in attesa di moderazione',
		'valeur' => "<p>%nometablissement% - Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>L'utente\r\n %logincompletuser% ha elaborato la tua richiesta di prenotazione per la risorsa %ressource% (%domaine%)<br></p><p><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Guarda i dettagli :</p><p>%urldetail%</p><p></p><p><br></p><p><u>Promemoria della richiesta :</u><br></p><p>Prenotazione per conto dell'utente %logincompletbeneficiaire%</p><p>Inizio della prenotazione : %resadatedebut%<br></p><p>Durata : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p><br></p><p>------</p><p>%raisonmail%<br></p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all'amministratore di GRR : %webmasteremail%<p></p>",
	),
	'mails_resa_6_2_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Behandeling van een reservering in afwachting van goedkeuring',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Gebruiker %logincompletuser% heeft uw reserveringsaanvraag voor het middel %ressource% (%domaine%) behandeld</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Details bekijken:</p><p>%urldetail%</p><p><br></p><p><u>Herinnering aan de aanvraag:</u><br></p><p>Reservering op naam van gebruiker %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%<p></p><p></p><p></p>',
	),
	'mails_resa_6_2_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Rozpatrzenie rezerwacji oczekującej na akceptację',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Użytkownik %logincompletuser% rozpatrzył Twój wniosek o rezerwację zasobu %ressource% (%domaine%)</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Zobacz szczegóły:</p><p>%urldetail%</p><p><br></p><p><u>Przypomnienie wniosku:</u><br></p><p>Rezerwacja w imieniu użytkownika %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%<p></p><p></p><p></p>',
	),
	'mails_resa_6_2_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Tratamento de uma reserva a aguardar aceitação',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O utilizador %logincompletuser% tratou o seu pedido de reserva do recurso %ressource% (%domaine%)</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Ver os detalhes:</p><p>%urldetail%</p><p><br></p><p><u>Lembrete do pedido:</u><br></p><p>Reserva em nome do utilizador %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%<p></p><p></p><p></p>',
	),
	'mails_resa_6_2_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Behandling av en bokning som väntar på godkännande',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Användaren %logincompletuser% har behandlat din bokningsförfrågan för resursen %ressource% (%domaine%)</p><p><font style="background-color: rgb(255, 255, 0);" color="#000000">%decisionmoderation%</font></p><p>%decisionmotif%</p><p>Visa detaljer:</p><p>%urldetail%</p><p><br></p><p><u>Påminnelse om förfrågan:</u><br></p><p>Bokning i användarens namn %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p><br></p><p></p><p>------</p><p>%raisonmail%<br></p>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%<p></p><p></p><p></p>',
	),
	'mails_resa_7_1_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Meddelelse om forsinkelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Ressourcen<b> %ressource%</b> (%domaine%) <u>er ikke blevet returneret</u>.<br></p>Lånerens navn: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Når ressourcen er returneret, skal du gå til følgende adresse for at ændre reservationens status:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verzögerungsbenachrichtigung',
		'valeur' => "<p>%nometablissement% -&nbsp;Automatische Nachricht von der GRR Webseite :  %urlgrr%</p><p>Ressource<b> %ressource%</b> (%domaine%) <u>wurde nicht zurückgegeben</u>.<br></p>Name des Kreditnehmers : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Wenn die Ressource zurückgegeben wurde, gehen Sie zur folgenden Adresse, um den Status der Reservierung zu ändern:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p><p></p>",
	),
	'mails_resa_7_1_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Ειδοποίηση καθυστέρησης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο πόρος<b> %ressource%</b> (%domaine%) <u>δεν έχει επιστραφεί</u>.<br></p>Όνομα δανειζόμενου: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Όταν ο πόρος επιστραφεί, μεταβείτε στην παρακάτω διεύθυνση για να αλλάξετε την κατάσταση της κράτησης:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Notifying a delay',
		'valeur' => '<p>%nometablissement% -&nbsp;Automatic message emitted by GRR site : %urlgrr%</p><p>The resource<b> %ressource%</b> (%domaine%) <u>has not been returned.</u><br></p>Name of the borrower : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_1_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Notificación de retraso',
		'valeur' => '<p>%nometablissement% -&nbsp;Mensaje automático emitido por el GRR : %urlgrr%</p><p>El recurso<b> %ressource%</b> (%domaine%) <u>no ha sido devuelto</u>.<br></p>Nombre del prestatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Cuando el recurso habrá sido restituido, vayase a la dirección siguiente para cambiar el estatuto de la reserva :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_1_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Ilmoitus myöhästymisestä',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Resurssia<b> %ressource%</b> (%domaine%) <u>ei ole palautettu</u>.<br></p>Lainaajan nimi: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Kun resurssi on palautettu, muuta varauksen tila seuraavassa osoitteessa:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Notification de retard',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La ressource<b> %ressource%</b> (%domaine%) <u>n\'a pas été restituée</u>.<br></p>Nom de l\'emprunteur : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Notifica di ritardo',
		'valeur' => '<p>%nometablissement% -&nbsp;Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La risorsa<b> %ressource%</b> (%domaine%) <u>non è stato restituito</u>.<br></p>Nome del mutuatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Quando la risorsa è stata restituita, vai al seguente indirizzo per modificare lo stato della prenotazione :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_1_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Melding van te late teruggave',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Het middel<b> %ressource%</b> (%domaine%) <u>is niet teruggebracht</u>.<br></p>Naam van de lener: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Ga, zodra het middel is teruggebracht, naar het volgende adres om de status van de reservering te wijzigen:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Powiadomienie o opóźnieniu',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Zasób<b> %ressource%</b> (%domaine%) <u>nie został zwrócony</u>.<br></p>Wypożyczający: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Po zwrocie zasobu przejdź pod poniższy adres, aby zmienić status rezerwacji:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Notificação de atraso',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O recurso<b> %ressource%</b> (%domaine%) <u>não foi devolvido</u>.<br></p>Nome de quem pediu emprestado: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Quando o recurso tiver sido devolvido, aceda ao seguinte endereço para alterar o estado da reserva:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_1_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Meddelande om försening',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Resursen<b> %ressource%</b> (%domaine%) <u>har inte lämnats tillbaka</u>.<br></p>Låntagarens namn: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>När resursen har lämnats tillbaka går du till följande adress för att ändra bokningens status:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_2_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Meddelelse om forsinkelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><br><p>Medmindre der er tale om en fejl, er ressourcen <b>%ressource%</b> (%domaine%), som du har lånt, ikke blevet returneret. Hvis der er tale om en fejl, kan du se bort fra denne besked.</p><p><br></p><p>Reservation på vegne af brugeren: %logincompletbeneficiaire%</p><p>Reservationens start: %resadatedebut%<br></p><p>Varighed: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verzögerungsbenachrichtigung',
		'valeur' => "<p>%nometablissement% -&nbsp;Automatische Nachricht von der GRR Webseite&nbsp; : %urlgrr%</p><br><p>Sofern ich mich nicht irre, wurde die von Ihnen geliehene ressource&nbsp;<b>%ressource%</b> (%domaine%) nicht zurückgegeben. Wenn es sich hierbei um einen Fehler handelt, ignorieren Sie diese E-Mail bitte.</p><p><br></p><p>Reservierung im Namen von : %logincompletbeneficiaire%</p><p>Beginn der Reservierung : %resadatedebut%<br></p><p>Dauer : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Art : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%</p><p>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p><p></p>",
	),
	'mails_resa_7_2_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Ειδοποίηση καθυστέρησης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><br><p>Εκτός λάθους, ο πόρος <b>%ressource%</b> (%domaine%) που δανειστήκατε δεν έχει επιστραφεί. Αν πρόκειται για λάθος, αγνοήστε αυτό το μήνυμα.</p><p><br></p><p>Κράτηση στο όνομα του χρήστη: %logincompletbeneficiaire%</p><p>Έναρξη κράτησης: %resadatedebut%<br></p><p>Διάρκεια: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Τύπος: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Notifying a delay',
		'valeur' => '<p>%nometablissement% -&nbsp;Automatic message emitted by GRR site : %urlgrr%</p><br><p>Errors excepted, the resource&nbsp;<b>%ressource% </b>(%domaine%) you borrowed was not restored. If it is an error, please not take this mail into account.</p><p><br></p><p>Reservation in the name of : %logincompletbeneficiaire%</p><p>Reservation will start : %resadatedebut%<br></p><p>Duration : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Notificación de retraso',
		'valeur' => '<p>%nometablissement% -&nbsp;Mensaje automático emitido por el GRR : %urlgrr%</p><br><p>A menos que me equivoque, el recurso <b>%ressource%</b> (%domaine%)que tomó prestado no se ha devuelto. Si se trata de un error, ignore este correo.</p><p><br></p><p>Reserva por cuenta del usuario : %logincompletbeneficiaire%</p><p>Principio de la reserva : %resadatedebut%<br></p><p>Duración : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%</p><p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Ilmoitus myöhästymisestä',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><br><p>Ellei kyseessä ole virhe, resurssia <b>%ressource%</b> (%domaine%), jonka lainasit, ei ole palautettu. Jos kyseessä on virhe, voit jättää tämän viestin huomiotta.</p><p><br></p><p>Varaus käyttäjän nimissä: %logincompletbeneficiaire%</p><p>Varauksen alku: %resadatedebut%<br></p><p>Kesto: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tyyppi: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Notification de retard',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><br><p>Sauf erreur, la ressource <b>%ressource%</b> (%domaine%) que vous avez empruntée n\'a pas été restituée. S\'il s\'agit d\'une erreur, veuillez ne pas tenir compte de ce courrier.</p><p><br></p><p>Réservation au nom de l\'utilisateur : %logincompletbeneficiaire%</p><p>Début de la réservation : %resadatedebut%<br></p><p>Durée : %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Notifica di ritardo',
		'valeur' => '<p>%nometablissement% -&nbsp;Messaggio automatico emesso dal sito GRR : %urlgrr%</p><br><p>Se non sbaglio, la risorsa <b>%ressource%</b> (%domaine%) che hai preso in prestito non è stata restituita. Se si tratta di un errore, si prega di ignorare questa mail.</p><p><br></p><p>Prenotazione per conto dell\'utente : %logincompletbeneficiaire%</p>Inizio della prenotazione : %resadatedebut%<p></p><p>Durata : %resaduree%</p><p></p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo : %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%</p><p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p><p></p><p></p>',
	),
	'mails_resa_7_2_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Melding van te late teruggave',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><br><p>Tenzij wij ons vergissen, is het middel <b>%ressource%</b> (%domaine%) dat u hebt geleend niet teruggebracht. Als dit een vergissing is, kunt u dit bericht negeren.</p><p><br></p><p>Reservering op naam van gebruiker: %logincompletbeneficiaire%</p><p>Begin van de reservering: %resadatedebut%<br></p><p>Duur: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Type: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Powiadomienie o opóźnieniu',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><br><p>O ile nie zaszła pomyłka, zasób <b>%ressource%</b> (%domaine%), który wypożyczyłeś, nie został zwrócony. Jeśli to pomyłka, zignoruj tę wiadomość.</p><p><br></p><p>Rezerwacja w imieniu użytkownika: %logincompletbeneficiaire%</p><p>Początek rezerwacji: %resadatedebut%<br></p><p>Czas trwania: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Notificação de atraso',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><br><p>Salvo erro, o recurso <b>%ressource%</b> (%domaine%) que pediu emprestado não foi devolvido. Se se tratar de um erro, ignore esta mensagem.</p><p><br></p><p>Reserva em nome do utilizador: %logincompletbeneficiaire%</p><p>Início da reserva: %resadatedebut%<br></p><p>Duração: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Tipo: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_2_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Meddelande om försening',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><br><p>Om vi inte misstar oss har resursen <b>%ressource%</b> (%domaine%) som du har lånat inte lämnats tillbaka. Om detta är ett misstag kan du bortse från det här meddelandet.</p><p><br></p><p>Bokning i användarens namn: %logincompletbeneficiaire%</p><p>Bokningens början: %resadatedebut%<br></p><p>Längd: %resaduree%</p><p>%resanom%<br></p><p>%resadescription%<br></p><p>%resachampsadditionnels%</p><p>Typ: %resatype%</p><p>%resaperiodique%</p>%resaconfirmation%<p><br></p><p></p>------<p></p><p>%raisonmail%<br>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_3_da-dk' => array(
		'titre' => 'GRR: meddelelse %ressource% - %resadatedebut% - Meddelelse om forsinkelse',
		'valeur' => '<p>%nometablissement% - Automatisk besked sendt fra GRR-webstedet: %urlgrr%</p><p>Ressourcen<b> %ressource%</b> (%domaine%) <u>er ikke blevet returneret</u>.<br></p>Lånerens navn: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Når ressourcen er returneret, skal du gå til følgende adresse for at ændre reservationens status:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Hvis du ikke længere ønsker at modtage disse automatiske beskeder, så skriv det til GRR-administratoren: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_de-de' => array(
		'titre' => 'GRR: Meldung %ressource% - %resadatedebut% - Verzögerungsbenachrichtigung',
		'valeur' => "<p>%nometablissement% -&nbsp;Automatische Nachricht von der GRR Webseite :  %urlgrr%</p><p>Ressource<b> %ressource%</b> (%domaine%) <u>wurde nicht zurückgegeben</u>.<br></p>Name des Kreditnehmers : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Wenn die Ressource zurückgegeben wurde, gehen Sie zur folgenden Adresse, um den Status der Reservierung zu ändern:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Wenn\r\n sie diese automatische Nachricht nicht mehr erhalten wollen, wenden Sie\r\n sich bitte an Ihren GRR-Systemverwalter : %webmasteremail%</p><p></p>",
	),
	'mails_resa_7_3_el-gr' => array(
		'titre' => 'GRR: ειδοποίηση %ressource% - %resadatedebut% - Ειδοποίηση καθυστέρησης',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Ο πόρος<b> %ressource%</b> (%domaine%) <u>δεν έχει επιστραφεί</u>.<br></p>Όνομα δανειζόμενου: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Όταν ο πόρος επιστραφεί, μεταβείτε στην παρακάτω διεύθυνση για να αλλάξετε την κατάσταση της κράτησης:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Αν δεν επιθυμείτε πλέον να λαμβάνετε αυτά τα αυτόματα μηνύματα, ενημερώστε σχετικά τον διαχειριστή του GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_en-gb' => array(
		'titre' => 'GRR : notice %ressource% - %resadatedebut% - Notifying a delay',
		'valeur' => '<p>%nometablissement% -&nbsp;Automatic message emitted by GRR site : %urlgrr%</p><p>The resource<b> %ressource%</b> (%domaine%) <u>has not been returned.</u><br></p>Name of the borrower : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>If you no longer wish to get these automatic mails, write to GRR manager : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_3_es-es' => array(
		'titre' => 'GRR : opinión %ressource% - %resadatedebut% - Notificación de retraso',
		'valeur' => '<p>%nometablissement% -&nbsp;Mensaje automático emitido por el GRR : %urlgrr%</p><p>El recurso<b> %ressource%</b> (%domaine%) <u>no ha sido devuelto</u>.<br></p>Nombre del prestatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Cuando el recurso habrá sido restituido, vayase a la dirección siguiente para cambiar el estatuto de la reserva :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Si usted no desea recibir estos mensajes automáticos, escriba al gestor de GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_3_fi-fi' => array(
		'titre' => 'GRR: ilmoitus %ressource% - %resadatedebut% - Ilmoitus myöhästymisestä',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Resurssia<b> %ressource%</b> (%domaine%) <u>ei ole palautettu</u>.<br></p>Lainaajan nimi: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Kun resurssi on palautettu, muuta varauksen tila seuraavassa osoitteessa:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Jos et enää halua vastaanottaa näitä automaattisia viestejä, ilmoita siitä GRR:n ylläpitäjälle: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_fr-fr' => array(
		'titre' => 'GRR : avis %ressource% - %resadatedebut% - Notification de retard',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>La ressource<b> %ressource%</b> (%domaine%) <u>n\'a pas été restituée</u>.<br></p>Nom de l\'emprunteur : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Lorsque la ressource aura été restituée, rendez-vous à l\'adresse suivante pour changer le statut de la réservation :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Si vous ne souhaitez plus recevoir ces messages automatiques, écrivez en ce sens au gestionnaire de GRR : %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_it-it' => array(
		'titre' => 'GRR : opinione %ressource% - %resadatedebut% - Notifica di ritardo',
		'valeur' => '<p>%nometablissement% -&nbsp;Messaggio automatico emesso dal sito GRR : %urlgrr%</p><p>La risorsa<b> %ressource%</b> (%domaine%) <u>non è stato restituito</u>.<br></p>Nome del mutuatario : %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Quando la risorsa è stata restituita, vai al seguente indirizzo per modificare lo stato della prenotazione :<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%</p><p>Se non desiderate ricevere più questi messaggi automatici, scrivete in questo senso all\'amministratore di GRR : %webmasteremail%</p><p></p>',
	),
	'mails_resa_7_3_nl-nl' => array(
		'titre' => 'GRR: melding %ressource% - %resadatedebut% - Melding van te late teruggave',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Het middel<b> %ressource%</b> (%domaine%) <u>is niet teruggebracht</u>.<br></p>Naam van de lener: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Ga, zodra het middel is teruggebracht, naar het volgende adres om de status van de reservering te wijzigen:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Als u deze automatische berichten niet langer wilt ontvangen, laat dit dan weten aan de beheerder van GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_pl-pl' => array(
		'titre' => 'GRR: powiadomienie %ressource% - %resadatedebut% - Powiadomienie o opóźnieniu',
		'valeur' => '<p>%nometablissement% - Wiadomość automatyczna wysłana przez serwis GRR: %urlgrr%</p><p>Zasób<b> %ressource%</b> (%domaine%) <u>nie został zwrócony</u>.<br></p>Wypożyczający: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Po zwrocie zasobu przejdź pod poniższy adres, aby zmienić status rezerwacji:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Jeśli nie chcesz już otrzymywać tych automatycznych wiadomości, napisz o tym do administratora GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_pt-pt' => array(
		'titre' => 'GRR: aviso %ressource% - %resadatedebut% - Notificação de atraso',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>O recurso<b> %ressource%</b> (%domaine%) <u>não foi devolvido</u>.<br></p>Nome de quem pediu emprestado: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>Quando o recurso tiver sido devolvido, aceda ao seguinte endereço para alterar o estado da reserva:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Se já não pretende receber estas mensagens automáticas, escreva nesse sentido ao gestor do GRR: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_resa_7_3_sv-se' => array(
		'titre' => 'GRR: meddelande %ressource% - %resadatedebut% - Meddelande om försening',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Resursen<b> %ressource%</b> (%domaine%) <u>har inte lämnats tillbaka</u>.<br></p>Låntagarens namn: %logincompletbeneficiaire%<p></p><p></p><p>%maildestinataire%<br></p>När resursen har lämnats tillbaka går du till följande adress för att ändra bokningens status:<p></p>%urldetail%<p></p><p></p><p><br></p>------<p></p><p>%raisonmail%<br>Om du inte längre vill få dessa automatiska meddelanden kan du skriva till GRR-administratören: %webmasteremail%</p><p></p><p></p><p></p><p></p><p></p>',
	),
	'mails_test_da-dk' => array(
		'titre' => 'Test fra %urlgrr%',
		'valeur' => '<p>Velkommen til <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> hos %nometablissement%<br></p>Denne e-mail <b>bekræfter </b>konfigurationen af din mailserver.<p></p><p></p><p><br></p><p>E-mail sendt fra administrationen af dit GRR.<br><br></p><p></p><p></p>',
	),
	'mails_test_de-de' => array(
		'titre' => 'Test seit %urlgrr%',
		'valeur' => '<p>Willkommen bei <span style="background-color: rgb(255, 255, 0);">%nomdusite%</span> von %nometablissement%<br></p>Diese E-Mail <b>validiert </b>die Konfiguration Ihres Mailservers.<p></p><p></p><p><br></p>E-Mail von der Verwaltung Ihres GRR.<p></p>',
	),
	'mails_test_el-gr' => array(
		'titre' => 'Δοκιμή από %urlgrr%',
		'valeur' => '<p>Καλώς ήρθατε στο <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> (%nometablissement%)<br></p>Αυτό το μήνυμα <b>επιβεβαιώνει </b>τη ρύθμιση του διακομιστή αλληλογραφίας σας.<p></p><p></p><p><br></p><p>Μήνυμα που στάλθηκε από τη διαχείριση του GRR σας.<br><br></p><p></p><p></p>',
	),
	'mails_test_en-gb' => array(
		'titre' => 'Test since %urlgrr%',
		'valeur' => '<p>Welcome to <span style="background-color: rgb(255, 255, 0);">%nomdusite%</span>&nbsp; of %nometablissement%<br></p>This email <b>validates</b> the configuration of your mail server.<p></p><p><br></p><p></p><p></p><p></p>Mail sent from the administration of your GRR.<p></p>',
	),
	'mails_test_es-es' => array(
		'titre' => 'Después de la prueba %urlgrr%',
		'valeur' => "<p>Bienvenido a <span style=\"background-color: rgb(255, 255, 0);\"><font style=\"background-color: rgb(255, 255, 0);\" color=\"#000000\"></font>%nomdusite%</span> de %nometablissement%<br></p>Este correo electrónico <b>valida </b>la configuración de su servidor de correo.\r\n\r\n\r\n<p></p><p></p><p><br></p>Correo enviado desde la administración de su GRR.<p></p>",
	),
	'mails_test_fi-fi' => array(
		'titre' => 'Testi osoitteesta %urlgrr%',
		'valeur' => '<p>Tervetuloa palveluun <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> (%nometablissement%)<br></p>Tämä viesti <b>vahvistaa </b>sähköpostipalvelimesi asetukset.<p></p><p></p><p><br></p><p>Viesti lähetetty GRR:n ylläpidosta.<br><br></p><p></p><p></p>',
	),
	'mails_test_fr-fr' => array(
		'titre' => 'Test depuis %urlgrr%',
		'valeur' => '<p>Bienvenue sur <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> de %nometablissement%<br></p>Ce mail <b>valide </b>la configuration de votre serveur de mail.<p></p><p></p><p><br></p><p>Mail envoyé depuis l\'administration de votre GRR.<br><br></p><p></p><p></p>',
	),
	'mails_test_it-it' => array(
		'titre' => 'Prueba desde %urlgrr%',
		'valeur' => '<p>Benvenuto in <span style="background-color: rgb(255, 255, 0);">%nomdusite%</span>&nbsp; di %nometablissement%<br></p>Questa e-mail <b>convalida</b> la configurazione del tuo server di posta.<p></p><p><br></p><p></p><p></p><p></p>Mail inviata dall\'amministrazione del tuo GRR.<p></p><p></p>',
	),
	'mails_test_nl-nl' => array(
		'titre' => 'Test vanaf %urlgrr%',
		'valeur' => '<p>Welkom bij <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> van %nometablissement%<br></p>Deze e-mail <b>bevestigt </b>de configuratie van uw mailserver.<p></p><p></p><p><br></p><p>E-mail verzonden vanuit het beheer van uw GRR.<br><br></p><p></p><p></p>',
	),
	'mails_test_pl-pl' => array(
		'titre' => 'Test z %urlgrr%',
		'valeur' => '<p>Witamy w <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> (%nometablissement%)<br></p>Ta wiadomość <b>potwierdza </b>poprawność konfiguracji serwera pocztowego.<p></p><p></p><p><br></p><p>Wiadomość wysłana z panelu administracyjnego GRR.<br><br></p><p></p><p></p>',
	),
	'mails_test_pt-pt' => array(
		'titre' => 'Teste a partir de %urlgrr%',
		'valeur' => '<p>Bem-vindo a <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> de %nometablissement%<br></p>Este e-mail <b>valida </b>a configuração do seu servidor de correio.<p></p><p></p><p><br></p><p>E-mail enviado a partir da administração do seu GRR.<br><br></p><p></p><p></p>',
	),
	'mails_test_sv-se' => array(
		'titre' => 'Test från %urlgrr%',
		'valeur' => '<p>Välkommen till <span style="background-color: rgb(255, 255, 0);"><font style="background-color: rgb(255, 255, 0);" color="#000000"></font>%nomdusite%</span> hos %nometablissement%<br></p>Det här meddelandet <b>bekräftar </b>konfigurationen av din e-postserver.<p></p><p></p><p><br></p><p>E-post skickad från administrationen av ditt GRR.<br><br></p><p></p><p></p>',
	),
	// Demandes de réservation (formulaire contactresa) : dépôt, acceptation, refus
	'mails_demanderesa_fr-fr' => array(
		'titre' => 'Demande de réservation %ressource% : %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Nouvelle demande de réservation, en attente de validation par un gestionnaire :</p><p>Demandeur : %formprenom% %formnom%<br>Email : %formemail%<br>Téléphone : %formtelephone%</p><p>Domaine : %domaine%<br>Ressource : %ressource%<br>Début : %resadatedebut%<br>Fin : %resadatefin%<br>Sujet : %resadescription%</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_demanderesa2_fr-fr' => array(
		'titre' => 'Votre demande de réservation a été acceptée',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Bonjour %formprenom% %formnom%,</p><p>Votre demande de réservation a été acceptée.</p><p>Domaine : %domaine%<br>Ressource : %ressource%<br>Début : %resadatedebut%<br>Fin : %resadatefin%<br>Sujet : %resadescription%</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_demanderesa3_fr-fr' => array(
		'titre' => 'Votre demande de réservation a été refusée',
		'valeur' => '<p>%nometablissement% - Message automatique émis par le site GRR : %urlgrr%</p><p>Bonjour %formprenom% %formnom%,</p><p>Votre demande de réservation a été refusée.</p><p>Domaine : %domaine%<br>Ressource : %ressource%<br>Début : %resadatedebut%<br>Fin : %resadatefin%<br>Sujet : %resadescription%</p><p>Motif : %decisionmotif%</p><p>---</p><p>Veuillez ne pas répondre à ce mail.</p>',
	),
	'mails_demanderesa_en-gb' => array(
		'titre' => 'Booking request %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Automatic message sent by the GRR site: %urlgrr%</p><p>New booking request, awaiting approval by a manager:</p><p>Requester: %formprenom% %formnom%<br>Email: %formemail%<br>Phone: %formtelephone%</p><p>Area: %domaine%<br>Resource: %ressource%<br>Start: %resadatedebut%<br>End: %resadatefin%<br>Subject: %resadescription%</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_demanderesa2_en-gb' => array(
		'titre' => 'Your booking request has been accepted',
		'valeur' => '<p>%nometablissement% - Automatic message sent by the GRR site: %urlgrr%</p><p>Hello %formprenom% %formnom%,</p><p>Your booking request has been accepted.</p><p>Area: %domaine%<br>Resource: %ressource%<br>Start: %resadatedebut%<br>End: %resadatefin%<br>Subject: %resadescription%</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_demanderesa3_en-gb' => array(
		'titre' => 'Your booking request has been rejected',
		'valeur' => '<p>%nometablissement% - Automatic message sent by the GRR site: %urlgrr%</p><p>Hello %formprenom% %formnom%,</p><p>Your booking request has been rejected.</p><p>Area: %domaine%<br>Resource: %ressource%<br>Start: %resadatedebut%<br>End: %resadatefin%<br>Subject: %resadescription%</p><p>Reason: %decisionmotif%</p><p>---</p><p>Please do not reply to this email.</p>',
	),
	'mails_demanderesa_de-de' => array(
		'titre' => 'Reservierungsanfrage %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Automatische Nachricht der GRR-Website: %urlgrr%</p><p>Neue Reservierungsanfrage, wartet auf Bestätigung durch einen Verwalter:</p><p>Antragsteller: %formprenom% %formnom%<br>E-Mail: %formemail%<br>Telefon: %formtelephone%</p><p>Bereich: %domaine%<br>Ressource: %ressource%<br>Beginn: %resadatedebut%<br>Ende: %resadatefin%<br>Betreff: %resadescription%</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_demanderesa2_de-de' => array(
		'titre' => 'Ihre Reservierungsanfrage wurde angenommen',
		'valeur' => '<p>%nometablissement% - Automatische Nachricht der GRR-Website: %urlgrr%</p><p>Guten Tag %formprenom% %formnom%,</p><p>Ihre Reservierungsanfrage wurde angenommen.</p><p>Bereich: %domaine%<br>Ressource: %ressource%<br>Beginn: %resadatedebut%<br>Ende: %resadatefin%<br>Betreff: %resadescription%</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_demanderesa3_de-de' => array(
		'titre' => 'Ihre Reservierungsanfrage wurde abgelehnt',
		'valeur' => '<p>%nometablissement% - Automatische Nachricht der GRR-Website: %urlgrr%</p><p>Guten Tag %formprenom% %formnom%,</p><p>Ihre Reservierungsanfrage wurde abgelehnt.</p><p>Bereich: %domaine%<br>Ressource: %ressource%<br>Beginn: %resadatedebut%<br>Ende: %resadatefin%<br>Betreff: %resadescription%</p><p>Grund: %decisionmotif%</p><p>---</p><p>Bitte antworten Sie nicht auf diese E-Mail.</p>',
	),
	'mails_demanderesa_es-es' => array(
		'titre' => 'Solicitud de reserva %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Mensaje automático enviado por el sitio GRR: %urlgrr%</p><p>Nueva solicitud de reserva, pendiente de validación por un gestor:</p><p>Solicitante: %formprenom% %formnom%<br>Correo: %formemail%<br>Teléfono: %formtelephone%</p><p>Dominio: %domaine%<br>Recurso: %ressource%<br>Inicio: %resadatedebut%<br>Fin: %resadatefin%<br>Asunto: %resadescription%</p><p>---</p><p>Por favor, no responda a este correo.</p>',
	),
	'mails_demanderesa2_es-es' => array(
		'titre' => 'Su solicitud de reserva ha sido aceptada',
		'valeur' => '<p>%nometablissement% - Mensaje automático enviado por el sitio GRR: %urlgrr%</p><p>Hola %formprenom% %formnom%:</p><p>Su solicitud de reserva ha sido aceptada.</p><p>Dominio: %domaine%<br>Recurso: %ressource%<br>Inicio: %resadatedebut%<br>Fin: %resadatefin%<br>Asunto: %resadescription%</p><p>---</p><p>Por favor, no responda a este correo.</p>',
	),
	'mails_demanderesa3_es-es' => array(
		'titre' => 'Su solicitud de reserva ha sido rechazada',
		'valeur' => '<p>%nometablissement% - Mensaje automático enviado por el sitio GRR: %urlgrr%</p><p>Hola %formprenom% %formnom%:</p><p>Su solicitud de reserva ha sido rechazada.</p><p>Dominio: %domaine%<br>Recurso: %ressource%<br>Inicio: %resadatedebut%<br>Fin: %resadatefin%<br>Asunto: %resadescription%</p><p>Motivo: %decisionmotif%</p><p>---</p><p>Por favor, no responda a este correo.</p>',
	),
	'mails_demanderesa_it-it' => array(
		'titre' => 'Richiesta di prenotazione %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Messaggio automatico inviato dal sito GRR: %urlgrr%</p><p>Nuova richiesta di prenotazione, in attesa di convalida da parte di un gestore:</p><p>Richiedente: %formprenom% %formnom%<br>E-mail: %formemail%<br>Telefono: %formtelephone%</p><p>Dominio: %domaine%<br>Risorsa: %ressource%<br>Inizio: %resadatedebut%<br>Fine: %resadatefin%<br>Oggetto: %resadescription%</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_demanderesa2_it-it' => array(
		'titre' => 'La vostra richiesta di prenotazione è stata accettata',
		'valeur' => '<p>%nometablissement% - Messaggio automatico inviato dal sito GRR: %urlgrr%</p><p>Buongiorno %formprenom% %formnom%,</p><p>La vostra richiesta di prenotazione è stata accettata.</p><p>Dominio: %domaine%<br>Risorsa: %ressource%<br>Inizio: %resadatedebut%<br>Fine: %resadatefin%<br>Oggetto: %resadescription%</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_demanderesa3_it-it' => array(
		'titre' => 'La vostra richiesta di prenotazione è stata rifiutata',
		'valeur' => '<p>%nometablissement% - Messaggio automatico inviato dal sito GRR: %urlgrr%</p><p>Buongiorno %formprenom% %formnom%,</p><p>La vostra richiesta di prenotazione è stata rifiutata.</p><p>Dominio: %domaine%<br>Risorsa: %ressource%<br>Inizio: %resadatedebut%<br>Fine: %resadatefin%<br>Oggetto: %resadescription%</p><p>Motivo: %decisionmotif%</p><p>---</p><p>Per favore non rispondere a questa email.</p>',
	),
	'mails_demanderesa_pt-pt' => array(
		'titre' => 'Pedido de reserva %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>Novo pedido de reserva, a aguardar validação por um gestor:</p><p>Requerente: %formprenom% %formnom%<br>Email: %formemail%<br>Telefone: %formtelephone%</p><p>Domínio: %domaine%<br>Recurso: %ressource%<br>Início: %resadatedebut%<br>Fim: %resadatefin%<br>Assunto: %resadescription%</p><p>---</p><p>Por favor, não responda a este email.</p>',
	),
	'mails_demanderesa2_pt-pt' => array(
		'titre' => 'O seu pedido de reserva foi aceite',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>Olá %formprenom% %formnom%,</p><p>O seu pedido de reserva foi aceite.</p><p>Domínio: %domaine%<br>Recurso: %ressource%<br>Início: %resadatedebut%<br>Fim: %resadatefin%<br>Assunto: %resadescription%</p><p>---</p><p>Por favor, não responda a este email.</p>',
	),
	'mails_demanderesa3_pt-pt' => array(
		'titre' => 'O seu pedido de reserva foi recusado',
		'valeur' => '<p>%nometablissement% - Mensagem automática enviada pelo site GRR: %urlgrr%</p><p>Olá %formprenom% %formnom%,</p><p>O seu pedido de reserva foi recusado.</p><p>Domínio: %domaine%<br>Recurso: %ressource%<br>Início: %resadatedebut%<br>Fim: %resadatefin%<br>Assunto: %resadescription%</p><p>Motivo: %decisionmotif%</p><p>---</p><p>Por favor, não responda a este email.</p>',
	),
	'mails_demanderesa_nl-nl' => array(
		'titre' => 'Reserveringsaanvraag %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Nieuwe reserveringsaanvraag, wacht op validatie door een beheerder:</p><p>Aanvrager: %formprenom% %formnom%<br>E-mail: %formemail%<br>Telefoon: %formtelephone%</p><p>Domein: %domaine%<br>Bron: %ressource%<br>Begin: %resadatedebut%<br>Einde: %resadatefin%<br>Onderwerp: %resadescription%</p><p>---</p><p>Gelieve niet op deze e-mail te antwoorden.</p>',
	),
	'mails_demanderesa2_nl-nl' => array(
		'titre' => 'Uw reserveringsaanvraag is aanvaard',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Beste %formprenom% %formnom%,</p><p>Uw reserveringsaanvraag is aanvaard.</p><p>Domein: %domaine%<br>Bron: %ressource%<br>Begin: %resadatedebut%<br>Einde: %resadatefin%<br>Onderwerp: %resadescription%</p><p>---</p><p>Gelieve niet op deze e-mail te antwoorden.</p>',
	),
	'mails_demanderesa3_nl-nl' => array(
		'titre' => 'Uw reserveringsaanvraag is geweigerd',
		'valeur' => '<p>%nometablissement% - Automatisch bericht van de GRR-site: %urlgrr%</p><p>Beste %formprenom% %formnom%,</p><p>Uw reserveringsaanvraag is geweigerd.</p><p>Domein: %domaine%<br>Bron: %ressource%<br>Begin: %resadatedebut%<br>Einde: %resadatefin%<br>Onderwerp: %resadescription%</p><p>Reden: %decisionmotif%</p><p>---</p><p>Gelieve niet op deze e-mail te antwoorden.</p>',
	),
	'mails_demanderesa_da-dk' => array(
		'titre' => 'Reservationsanmodning %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Automatisk besked fra GRR-webstedet: %urlgrr%</p><p>Ny reservationsanmodning, afventer godkendelse af en administrator:</p><p>Ansøger: %formprenom% %formnom%<br>E-mail: %formemail%<br>Telefon: %formtelephone%</p><p>Område: %domaine%<br>Ressource: %ressource%<br>Start: %resadatedebut%<br>Slut: %resadatefin%<br>Emne: %resadescription%</p><p>---</p><p>Svar venligst ikke på denne e-mail.</p>',
	),
	'mails_demanderesa2_da-dk' => array(
		'titre' => 'Din reservationsanmodning er accepteret',
		'valeur' => '<p>%nometablissement% - Automatisk besked fra GRR-webstedet: %urlgrr%</p><p>Hej %formprenom% %formnom%,</p><p>Din reservationsanmodning er accepteret.</p><p>Område: %domaine%<br>Ressource: %ressource%<br>Start: %resadatedebut%<br>Slut: %resadatefin%<br>Emne: %resadescription%</p><p>---</p><p>Svar venligst ikke på denne e-mail.</p>',
	),
	'mails_demanderesa3_da-dk' => array(
		'titre' => 'Din reservationsanmodning er afvist',
		'valeur' => '<p>%nometablissement% - Automatisk besked fra GRR-webstedet: %urlgrr%</p><p>Hej %formprenom% %formnom%,</p><p>Din reservationsanmodning er afvist.</p><p>Område: %domaine%<br>Ressource: %ressource%<br>Start: %resadatedebut%<br>Slut: %resadatefin%<br>Emne: %resadescription%</p><p>Begrundelse: %decisionmotif%</p><p>---</p><p>Svar venligst ikke på denne e-mail.</p>',
	),
	'mails_demanderesa_sv-se' => array(
		'titre' => 'Bokningsförfrågan %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Ny bokningsförfrågan, väntar på godkännande av en ansvarig:</p><p>Sökande: %formprenom% %formnom%<br>E-post: %formemail%<br>Telefon: %formtelephone%</p><p>Område: %domaine%<br>Resurs: %ressource%<br>Start: %resadatedebut%<br>Slut: %resadatefin%<br>Ämne: %resadescription%</p><p>---</p><p>Svara inte på detta e-postmeddelande.</p>',
	),
	'mails_demanderesa2_sv-se' => array(
		'titre' => 'Din bokningsförfrågan har godkänts',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Hej %formprenom% %formnom%,</p><p>Din bokningsförfrågan har godkänts.</p><p>Område: %domaine%<br>Resurs: %ressource%<br>Start: %resadatedebut%<br>Slut: %resadatefin%<br>Ämne: %resadescription%</p><p>---</p><p>Svara inte på detta e-postmeddelande.</p>',
	),
	'mails_demanderesa3_sv-se' => array(
		'titre' => 'Din bokningsförfrågan har avslagits',
		'valeur' => '<p>%nometablissement% - Automatiskt meddelande från GRR-webbplatsen: %urlgrr%</p><p>Hej %formprenom% %formnom%,</p><p>Din bokningsförfrågan har avslagits.</p><p>Område: %domaine%<br>Resurs: %ressource%<br>Start: %resadatedebut%<br>Slut: %resadatefin%<br>Ämne: %resadescription%</p><p>Skäl: %decisionmotif%</p><p>---</p><p>Svara inte på detta e-postmeddelande.</p>',
	),
	'mails_demanderesa_fi-fi' => array(
		'titre' => 'Varauspyyntö %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Uusi varauspyyntö odottaa ylläpitäjän hyväksyntää:</p><p>Pyytäjä: %formprenom% %formnom%<br>Sähköposti: %formemail%<br>Puhelin: %formtelephone%</p><p>Alue: %domaine%<br>Resurssi: %ressource%<br>Alku: %resadatedebut%<br>Loppu: %resadatefin%<br>Aihe: %resadescription%</p><p>---</p><p>Älä vastaa tähän viestiin.</p>',
	),
	'mails_demanderesa2_fi-fi' => array(
		'titre' => 'Varauspyyntösi on hyväksytty',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Hei %formprenom% %formnom%,</p><p>Varauspyyntösi on hyväksytty.</p><p>Alue: %domaine%<br>Resurssi: %ressource%<br>Alku: %resadatedebut%<br>Loppu: %resadatefin%<br>Aihe: %resadescription%</p><p>---</p><p>Älä vastaa tähän viestiin.</p>',
	),
	'mails_demanderesa3_fi-fi' => array(
		'titre' => 'Varauspyyntösi on hylätty',
		'valeur' => '<p>%nometablissement% - GRR-sivuston lähettämä automaattinen viesti: %urlgrr%</p><p>Hei %formprenom% %formnom%,</p><p>Varauspyyntösi on hylätty.</p><p>Alue: %domaine%<br>Resurssi: %ressource%<br>Alku: %resadatedebut%<br>Loppu: %resadatefin%<br>Aihe: %resadescription%</p><p>Syy: %decisionmotif%</p><p>---</p><p>Älä vastaa tähän viestiin.</p>',
	),
	'mails_demanderesa_pl-pl' => array(
		'titre' => 'Prośba o rezerwację %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Automatyczna wiadomość wysłana przez serwis GRR: %urlgrr%</p><p>Nowa prośba o rezerwację, oczekuje na zatwierdzenie przez zarządcę:</p><p>Wnioskodawca: %formprenom% %formnom%<br>E-mail: %formemail%<br>Telefon: %formtelephone%</p><p>Domena: %domaine%<br>Zasób: %ressource%<br>Początek: %resadatedebut%<br>Koniec: %resadatefin%<br>Temat: %resadescription%</p><p>---</p><p>Prosimy nie odpowiadać na tę wiadomość.</p>',
	),
	'mails_demanderesa2_pl-pl' => array(
		'titre' => 'Twoja prośba o rezerwację została przyjęta',
		'valeur' => '<p>%nometablissement% - Automatyczna wiadomość wysłana przez serwis GRR: %urlgrr%</p><p>Dzień dobry %formprenom% %formnom%,</p><p>Twoja prośba o rezerwację została przyjęta.</p><p>Domena: %domaine%<br>Zasób: %ressource%<br>Początek: %resadatedebut%<br>Koniec: %resadatefin%<br>Temat: %resadescription%</p><p>---</p><p>Prosimy nie odpowiadać na tę wiadomość.</p>',
	),
	'mails_demanderesa3_pl-pl' => array(
		'titre' => 'Twoja prośba o rezerwację została odrzucona',
		'valeur' => '<p>%nometablissement% - Automatyczna wiadomość wysłana przez serwis GRR: %urlgrr%</p><p>Dzień dobry %formprenom% %formnom%,</p><p>Twoja prośba o rezerwację została odrzucona.</p><p>Domena: %domaine%<br>Zasób: %ressource%<br>Początek: %resadatedebut%<br>Koniec: %resadatefin%<br>Temat: %resadescription%</p><p>Powód: %decisionmotif%</p><p>---</p><p>Prosimy nie odpowiadać na tę wiadomość.</p>',
	),
	'mails_demanderesa_el-gr' => array(
		'titre' => 'Αίτημα κράτησης %ressource%: %formprenom% %formnom%',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Νέο αίτημα κράτησης, σε αναμονή επικύρωσης από διαχειριστή:</p><p>Αιτών: %formprenom% %formnom%<br>Email: %formemail%<br>Τηλέφωνο: %formtelephone%</p><p>Τομέας: %domaine%<br>Πόρος: %ressource%<br>Έναρξη: %resadatedebut%<br>Λήξη: %resadatefin%<br>Θέμα: %resadescription%</p><p>---</p><p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.</p>',
	),
	'mails_demanderesa2_el-gr' => array(
		'titre' => 'Το αίτημα κράτησής σας έγινε δεκτό',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Γεια σας %formprenom% %formnom%,</p><p>Το αίτημα κράτησής σας έγινε δεκτό.</p><p>Τομέας: %domaine%<br>Πόρος: %ressource%<br>Έναρξη: %resadatedebut%<br>Λήξη: %resadatefin%<br>Θέμα: %resadescription%</p><p>---</p><p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.</p>',
	),
	'mails_demanderesa3_el-gr' => array(
		'titre' => 'Το αίτημα κράτησής σας απορρίφθηκε',
		'valeur' => '<p>%nometablissement% - Αυτόματο μήνυμα από τον ιστότοπο GRR: %urlgrr%</p><p>Γεια σας %formprenom% %formnom%,</p><p>Το αίτημα κράτησής σας απορρίφθηκε.</p><p>Τομέας: %domaine%<br>Πόρος: %ressource%<br>Έναρξη: %resadatedebut%<br>Λήξη: %resadatefin%<br>Θέμα: %resadescription%</p><p>Αιτία: %decisionmotif%</p><p>---</p><p>Παρακαλούμε μην απαντήσετε σε αυτό το μήνυμα.</p>',
	),
);
