<?php

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

class TwigGRR extends AbstractExtension {

	public function getFilters(){
		return [
			// Texte enregistré encodé par SecuChaine::CleanInput, à réafficher dans un champ de formulaire :
			// le résultat n'est pas marqué sûr, l'échappement automatique de Twig s'applique donc ensuite
			new TwigFilter('decode_saisie', ['SecuChaine', 'DecodeInput'])
		];
	}

	public function getFunctions(){
		return [
			// Protection CSRF : champ caché à placer dans chaque formulaire POST, et jeton seul (balise meta pour les appels AJAX)
			new TwigFunction('csrf_champ', ['SecuCsrf', 'Champ'], ['is_safe' => ['html']]),
			new TwigFunction('csrf_jeton', ['SecuCsrf', 'Jeton'])
		];
	}

/*	public function getFilters(){
		return [
			new Twig_SimpleFilter ('msgwarning', [$this, 'msgwarningParse'], ['is_safe' => ['html']])
		];
	}


	public function msgwarningParse($titre, $msg){
		return "<div class=\"alert alert-warning  alert-dismissible\">
			<h4><i class=\"icon fa fa-warning \"></i>".$titre."</h4>
			Un ou plusieurs types sont actuellement utilisés dans les réservations mais ne figurent pas dans la tables des types. Cela risque d'engendrer des messages d'erreur. <b>Il s'agit du ou des types suivants : ".$liste."</b>. 
			Vous devez donc définir ci-dessus, le ou les types manquants.</div>.".$value;
	}
*/

}

?>