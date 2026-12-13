<?php
/**
*
* @package phpBB Extension - LMDI Multilinks
* @copyright (c) 2017-2022 Pierre Duhem — LMDI
* French version
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(
	'ACP_ML_HIDEGUESTS'		=> 'Montrer les liens aux invités',
	'ACP_ML_HIDEGUESTS_EXPLAIN' => 'Cochez cette option pour montrer les liens aux invités. Décochez-la pour les cacher et ne les montrer qu’aux membres de votre forum.',
	'ACP_ML_PREPEND'		=> 'Liens ajoutés au début de la barre de navigation',
	'ACP_ML_PREPEND_EXPLAIN'	=> 'Le tableau ci-dessous énumère les liens qui peuvent être inclus au début de la barre de navigation (avant le lien de la FAQ). Seuls sont inclus ceux dont la case est cochée. Les autres sont en réserve.',
	'ACP_ML_NOTE'			=> '<b>Nota bene&nbsp;:</b> Tenez bien compte de la place que chacun de ces liens peut occuper dans l’espace disponible sur la barre de navigation. S’il n’y a pas assez de place pour afficher vos liens, phpBB place tous les éléments dans le menu déroulant Accès rapide, si bien que la barre de navigation apparaît totalement vide.',
	'ML_NAME'				=> 'Texte du lien',
	'ML_TITLE'			=> 'Texte affiché au survol',
	'ML_URL'				=> 'URL du lien',
	'ML_ENABLED'			=> 'Validé',
	'ML_GUESTS'			=> 'Invités',
	'ML_ADD_LINK'			=> 'Créer un nouveau lien',
	'ACP_ML_APPEND'		=> 'Liens ajoutés à la fin de la barre de navigation',
	'ACP_ML_APPEND_EXPLAIN'	=> 'Le tableau ci-dessous énumère les liens qui peuvent être inclus à la fin de la barre de navigation (entre le lien de la FAQ et ceux vers le PCA et le PCM). Voir ci-dessus les explications relatives à la case à cocher.',
	'ACP_ML_HIDE_LINKS'		=> 'Masquage des liens pour les invités (visiteurs non inscrits)',
	'ACP_ML_HIDE_EXPLAIN'	=> 'Vous pouvez choisir d’afficher ou non les liens lorsque le visiteur est un invité (qui ne s’est pas inscrit sur le forum).',
	'MULTILINK_CONFIG_UPDATED'	=> 'La configuration de l’extension a été mise à jour.',
	'ACP_ADD_URL_PP'		=> 'Création d’un nouveau lien au début de la barre de navigation',
	'ACP_ADD_URL_AP'		=> 'Création d’un nouveau lien à la fin de la barre de navigation',
	'ACP_ED_URL_PP'		=> 'Édition d’un lien au début de la barre de navigation',
	'ACP_ED_URL_AP'		=> 'Édition d’un lien à la fin de la barre de navigation)',
	'ACP_MULTILINK_ANCHOR'	=> 'Terme affiché dans la barre de navigation',
	'ACP_ML_ANCHOR_EXPLAIN'	=> 'Terme cliquable affiché à l’écran, par exemple « phpBB ».',
	'ACP_MULTILINK_TITLE'	=> 'Texte affiché au survol',
	'ACP_ML_TITLE_EXPLAIN'	=> 'Saisissez ici le texte explicatif qui doit être affiché dans une infobulle lorsque le curseur survole le lien.',
	'ACP_MULTILINK_URL'		=> 'URL utilisée',
	'ACP_ML_URL_EXPLAIN'	=> 'Adresse de la page à afficher. Par exemple, URL du site phpBB.',
	'ACP_MULTILINK_ENABLED'	=> 'Lien validé',
	'ACP_ML_ENABLED_EXPLAIN'	=> 'Cochez cette case si le lien doit être affiché dans la barre de navigation.',
	'ACP_MULTILINK_BLANK'	=> 'Lien avec target="_blank"',
	'ACP_ML_BLANK_EXPLAIN'	=> 'Cochez cette case si vous voulez que le lien s’ouvre dans une nouvelle fenêtre.',
	'ACP_MULTILINK_FA'		=> 'Utiliser une icône Font Awesome',
	'ACP_ML_FA_EXPLAIN'		=> 'Indiquez ici l’icône Font Awesome à utiliser. Visitez le <a href="https://fontawesome.io/icons/" target="_blank">site Font Awesome</a> pour connaître les possibilités offertes par cette police. Il suffit d’ajouter le préfixe &#8216;fa-’ devant le nom. Choisissez « Non » pour choisir un fichier graphique. Si vous ne spécifiez ni icône, ni fichier graphique, l’icône utilisée est fa-external-link (&#xF08e;).',
	'ACP_MULTILINK_ICON'	=> 'Utiliser une icône classique',
	'ACP_ML_ICON_EXPLAIN'	=> 'Indiquez ici l’icône classique à utiliser. Par défaut, l’extension utilise icon-faq. Voir également icon-acp, icon-mcp, icon-search, etc. Voir la liste dans styles/colours.css.',
	'ACP_MULTILINK_FILE'	=> 'Utiliser un fichier graphique',
	'ACP_ML_FILE_EXPLAIN'	=> 'Indiquez ici l’URL d’un fichier graphique à utiliser pour accompagner le lien. Il peut s’agir d’une URL distante (à saisir complète) ou d’une URL locale (sur le serveur du forum). Types de fichiers acceptés&nbsp;: gif, png. Si l’image fait plus de 20&nbsp;x&nbsp;20 pixels, elle sera réduite à ces dimensions.',
	'ACP_ML_TRANSFER'		=> 'Transférer dans l’autre table',
	'ML_SCHEDULE'			=> 'Affiché',
	'ML_SCHEDULE_ALWAYS'	=> 'Toujours',
	'ML_SCHEDULE_FROM'		=> 'À partir du %s',
	'ML_SCHEDULE_UNTIL'		=> 'Jusqu’au %s',
	'ML_SCHEDULE_BETWEEN'	=> 'Du %1$s au %2$s',
	'ML_SCHEDULE_UPCOMING'	=> 'pas encore affiché',
	'ML_SCHEDULE_ENDED'		=> 'terminé',
	'ACP_MULTILINK_START'	=> 'Afficher à partir du',
	'ACP_ML_START_EXPLAIN'	=> 'Quand le lien apparaît dans la barre de navigation. Sans heure, il apparaît en début de journée. Pour un lien affiché une seule fois, laissez la date et l’heure vides pour l’afficher immédiatement.',
	'ACP_MULTILINK_END'		=> 'Afficher jusqu’au',
	'ACP_ML_END_EXPLAIN'	=> 'Le dernier jour où le lien est affiché. Sans heure, il reste affiché jusqu’à la fin de ce jour ; avec une heure, il disparaît à cette heure-là. Pour un lien affiché une seule fois, laissez la date et l’heure vides pour l’afficher sans limite.',
	'ACP_MULTILINK_RECUR'	=> 'Répétition',
	'ACP_ML_RECUR_EXPLAIN'	=> 'Afficher le lien une seule fois, entre deux dates, ou chaque année (par exemple du 1er décembre au 6 janvier) ou chaque mois (par exemple du 3 au 9). Les deux jours sont inclus.',
	'ACP_ML_RECUR_ONCE'	=> 'Une seule fois',
	'ACP_ML_RECUR_YEARLY'	=> 'Chaque année',
	'ACP_ML_RECUR_MONTHLY'	=> 'Chaque mois',
	'ACP_ML_DAY'	=> 'Jour',
	'ACP_ML_MONTH'	=> 'Mois',
	'ACP_ML_RECUR_NEED_DAY_MONTH'	=> 'Un lien affiché chaque année a besoin d’un jour et d’un mois pour « %s ».',
	'ACP_ML_RECUR_NEED_DAY'	=> 'Un lien affiché chaque mois a besoin d’un jour pour « %s ».',
	'ACP_ML_TIME_INVALID'	=> '« %s » n’est pas une heure valide. Utilisez le format HH:MM.',
	'ACP_ML_DAY_INVALID'	=> '« %s » n’est pas un jour de l’année.',
	'ACP_ML_RECUR_SAME'	=> 'Le début et la fin de l’affichage sont identiques : le lien ne serait jamais affiché.',
	'ML_SCHEDULE_YEARLY'	=> 'Chaque année du %1$s au %2$s',
	'ML_SCHEDULE_MONTHLY'	=> 'Chaque mois du %1$s au %2$s',
	'ML_SCHEDULE_DAY_MONTH'	=> '%1$d %2$s',
	'ML_SCHEDULE_DAY_MONTH_TIME'	=> '%1$d %2$s, %3$s',
	'ML_SCHEDULE_DAY_OF_MONTH'	=> 'jour %1$d',
	'ML_SCHEDULE_DAY_OF_MONTH_TIME'	=> 'jour %1$d, %2$s',
	'ML_SCHEDULE_DATE_FORMAT'	=> 'j M Y',
	'ML_SCHEDULE_OFF_NOW'	=> 'pas affiché en ce moment',
	'ML_SCHEDULE_INVALID'	=> 'Planification invalide : modifiez le lien pour la corriger',
	'ACP_ML_CLEAR'			=> 'Effacer',
	'ACP_MULTILINK_TIMEZONE'	=> 'Fuseau horaire',
	'ACP_ML_TIMEZONE_EXPLAIN'	=> 'Le fuseau horaire des dates « Afficher à partir du » et « Afficher jusqu’au ». Par défaut, votre propre fuseau horaire sur le forum.',
	'ACP_ML_TIMEZONE_INVALID'	=> 'Veuillez choisir un fuseau horaire dans la liste.',
	'ML_SCHEDULE_IN_TIMEZONE'	=> '%1$s (%2$s)',
	'ACP_ML_DATE_INVALID'	=> '« %s » n’est pas une date valide. Utilisez le format AAAA-MM-JJ pour la date et HH:MM pour l’heure.',
	'ACP_ML_TIME_WITHOUT_DATE'	=> '« %s » a une heure mais pas de date. Choisissez aussi une date, ou effacez l’heure.',
	'ACP_ML_DATE'			=> 'Date',
	'ACP_ML_TIME'			=> 'Heure (facultative)',
	'ACP_ML_END_BEFORE_START'	=> 'La date de fin d’affichage doit être postérieure à la date de début.',
	));
