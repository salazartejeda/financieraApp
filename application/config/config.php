<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
date_default_timezone_set('America/Managua'); #Línea agregada

$config['currency_symbols'] = array(
	'AED' => '&#1583;.&#1573;', 
	'AFN' => '&#65;&#102;',
	'ALL' => '&#76;&#101;&#107;',
	'AMD' => '',
	'ANG' => '&#402;',
	'AOA' => '&#75;&#122;', // ?
	'ARS' => '&#36;',
	'AUD' => '&#36;',
	'AWG' => '&#402;',
	'AZN' => '&#1084;&#1072;&#1085;',
	'BAM' => '&#75;&#77;',
	'BBD' => '&#36;',
	'BDT' => '&#2547;', // ?
	'BGN' => '&#1083;&#1074;',
	'BHD' => '.&#1583;.&#1576;', // ?
	'BIF' => '&#70;&#66;&#117;', // ?
	'BMD' => '&#36;',
	'BND' => '&#36;',
	'BOB' => '&#36;&#98;',
	'BRL' => '&#82;&#36;',
	'BSD' => '&#36;',
	'BTN' => '&#78;&#117;&#46;', // ?
	'BWP' => '&#80;',
	'BYR' => '&#112;&#46;',
	'BZD' => '&#66;&#90;&#36;',
	'CAD' => '&#36;',
	'CDF' => '&#70;&#67;',
	'CHF' => '&#67;&#72;&#70;',
	'CLF' => '', // ?
	'CLP' => '&#36;',
	'CNY' => '&#165;',
	'COP' => '&#36;',
	'CRC' => '&#8353;',
	'CUP' => '&#8396;',
	'CVE' => '&#36;', // ?
	'CZK' => '&#75;&#269;',
	'DJF' => '&#70;&#100;&#106;', // ?
	'DKK' => '&#107;&#114;',
	'DOP' => '&#82;&#68;&#36;',
	'DZD' => '&#1583;&#1580;', // ?
	/*'EGP' => '&#163;',*/
	'EGP' => 'EGP',
	'ETB' => '&#66;&#114;',
	'EUR' => '&#8364;',
	'FJD' => '&#36;',
	'FKP' => '&#163;',
	'GBP' => '&#163;',
	'GEL' => '&#4314;', // ?
	'GHS' => '&#162;',
	'GIP' => '&#163;',
	'GMD' => '&#68;', // ?
	'GNF' => '&#70;&#71;', // ?
	'GTQ' => '&#81;',
	'GYD' => '&#36;',
	'HKD' => 'HK&#36;',
	'HNL' => '&#76;',
	'HRK' => '&#107;&#110;',
	'HTG' => '&#71;', // ?
	'HUF' => '&#70;&#116;',
	'IDR' => '&#82;&#112;',
	'ILS' => '&#8362;',
	'INR' => '&#8377;',
	'IQD' => '&#1593;.&#1583;', // ?
	'IRR' => '&#65020;',
	'ISK' => '&#107;&#114;',
	'JEP' => '&#163;',
	'JMD' => '&#74;&#36;',
	'JOD' => '&#74;&#68;', // ?
	'JPY' => '&#165;',
	'KES' => '&#75;&#83;&#104;', // ?
	'KGS' => '&#1083;&#1074;',
	'KHR' => '&#6107;',
	'KMF' => '&#67;&#70;', // ?
	'KPW' => '&#8361;',
	'KRW' => '&#8361;',
	'KWD' => '&#1583;.&#1603;', // ?
	'KYD' => '&#36;',
	'KZT' => '&#1083;&#1074;',
	'LAK' => '&#8365;',
	'LBP' => '&#163;',
	'LKR' => '&#8360;',
	'LRD' => '&#36;',
	'LSL' => '&#76;', // ?
	'LTL' => '&#76;&#116;',
	'LVL' => '&#76;&#115;',
	'LYD' => '&#1604;.&#1583;', // ?
	'MAD' => '&#1583;.&#1605;.', //?
	'MDL' => '&#76;',
	'MGA' => '&#65;&#114;', // ?
	'MKD' => '&#1076;&#1077;&#1085;',
	'MMK' => '&#75;',
	'MNT' => '&#8366;',
	'MOP' => '&#77;&#79;&#80;&#36;', // ?
	'MRO' => '&#85;&#77;', // ?
	'MUR' => '&#8360;', // ?
	'MVR' => '.&#1923;', // ?
	'MWK' => '&#77;&#75;',
	'MXN' => '&#36;',
	'MYR' => '&#82;&#77;',
	'MZN' => '&#77;&#84;',
	'NAD' => '&#36;',
	'NGN' => '&#8358;',
	'NIO' => '&#67;&#36;',
	'NOK' => '&#107;&#114;',
	'NPR' => '&#8360;',
	'NZD' => '&#36;',
	'OMR' => '&#65020;',
	'PAB' => '&#66;&#47;&#46;',
	'PEN' => '&#83;&#47;&#46;',
	'PGK' => '&#75;', // ?
	'PHP' => '&#8369;',
	'PKR' => '&#8360;',
	'PLN' => '&#122;&#322;',
	'PYG' => '&#71;&#115;',
	'QAR' => '&#65020;',
	'RON' => '&#108;&#101;&#105;',
	'RSD' => '&#1044;&#1080;&#1085;&#46;',
	'RUB' => '&#1088;&#1091;&#1073;',
	'RWF' => '&#1585;.&#1587;',
	'SAR' => '&#65020;',
	'SBD' => '&#36;',
	'SCR' => '&#8360;',
	'SDG' => '&#163;', // ?
	'SEK' => '&#107;&#114;',
	'SGD' => '&#36;',
	'SHP' => '&#163;',
	'SLL' => '&#76;&#101;', // ?
	'SOS' => '&#83;',
	'SRD' => '&#36;',
	'STD' => '&#68;&#98;', // ?
	'SVC' => '&#36;',
	'SYP' => '&#163;',
	'SZL' => '&#76;', // ?
	'THB' => '&#3647;',
	'TJS' => '&#84;&#74;&#83;', // ? TJS (guess)
	'TMT' => '&#109;',
	'TND' => '&#1583;.&#1578;',
	'TOP' => '&#84;&#36;',
	'TRY' => '&#8356;', // New Turkey Lira (old symbol used)
	'TTD' => '&#36;',
	'TWD' => '&#78;&#84;&#36;',
	'TZS' => '',
	'UAH' => '&#8372;',
	'UGX' => '&#85;&#83;&#104;',
	'USD' => '&#36;',
	'UYU' => '&#36;&#85;',
	'UZS' => '&#1083;&#1074;',
	'VEF' => '&#66;&#115;',
	'VND' => '&#8363;',
	'VUV' => '&#86;&#84;',
	'WST' => '&#87;&#83;&#36;',
	'XAF' => '&#70;&#67;&#70;&#65;',
	'XCD' => '&#36;',
	'XDR' => '',
	'XOF' => '',
	'XPF' => '&#70;',
	'YER' => '&#65020;',
	'ZAR' => '&#82;',
	'ZMK' => '&#90;&#75;', // ?
	'ZWL' => '&#90;&#36;',
);

$config['languages'] = array(
    'ab' => 'Abkhazian',
    'aa' => 'Afar',
    'af' => 'Afrikaans',
    'ak' => 'Akan',
    'sq' => 'Albanian',
    'am' => 'Amharic',
    
	'ar-DZ' => 'Arabic (Algeria)',
    'ar-BH' => 'Arabic (Bahrain)',
    'ar-EG' => 'Arabic (Egypt)',
    'ar-IQ' => 'Arabic (Iraq)',
    'ar-JO' => 'Arabic (Jordan)',
    'ar-KW' => 'Arabic (Kuwait)',
    'ar-LB' => 'Arabic (Lebanon)',
    'ar-LY' => 'Arabic (Libya)',
    'ar-MA' => 'Arabic (Morocco)',
    'ar-OM' => 'Arabic (Oman)',
    'ar-QA' => 'Arabic (Qatar)',
    'ar-SA' => 'Arabic (Saudi Arabia)',
    'ar-SD' => 'Arabic (Sudan)',
    'ar-SY' => 'Arabic (Syria)',
    'ar-TN' => 'Arabic (Tunisia)',
    'ar-AE' => 'Arabic (United Arab Emirates)',
    'ar-YE' => 'Arabic (Yemen)',
    'ar' => 'Arabic',
	
	
	
	
    'an' => 'Aragonese',
    'hy' => 'Armenian',
    'as' => 'Assamese',
    'av' => 'Avaric',
    'ae' => 'Avestan',
    'ay' => 'Aymara',
    'az' => 'Azerbaijani',
    'bm' => 'Bambara',
    'ba' => 'Bashkir',
    'eu' => 'Basque',
    'be' => 'Belarusian',
    'bn' => 'Bengali',
    'bh' => 'Bihari',
    'bi' => 'Bislama',
    'bs' => 'Bosnian',
    'br' => 'Brazil',
    'bg' => 'Bulgarian',
    'my' => 'Burmese',
    'ca' => 'Catalan, Valencian',
    'km' => 'Central Khmer',
    'ch' => 'Chamorro',
    'ce' => 'Chechen',
    'ny' => 'Chichewa, Chewa, Nyanja',
    'zh' => 'Chinese',
    'cu' => 'Church Slavonic, Old Bulgarian, Old Church Slavonic',
    'cv' => 'Chuvash',
    'kw' => 'Cornish',
    'co' => 'Corsican',
    'cr' => 'Cree',
    'hr' => 'Croatian',
    'cs' => 'Czech',
    'da' => 'Danish',
    'dv' => 'Divehi, Dhivehi, Maldivian',
    'nl' => 'Dutch, Flemish',
    'dz' => 'Dzongkha',
    
	'en-AS' => 'English (American Samoa)',
    'en-AU' => 'English (Australia)',
    'en-BE' => 'English (Belgium)',
    'en-BZ' => 'English (Belize)',
    'en-BW' => 'English (Botswana)',
	'en-BS' => 'English (Bahamas)',
    'en-CA' => 'English (Canada)',
    'en-GU' => 'English (Guam)',
    'en-HK' => 'English (Hong Kong SAR China)',
    'en-IN' => 'English (India)',
    'en-IE' => 'English (Ireland)',
    'en-IL' => 'English (Israel)',
    'en-JM' => 'English (Jamaica)',
    'en-MT' => 'English (Malta)',
    'en-MH' => 'English (Marshall Islands)',
    'en-MU' => 'English (Mauritius)',
    'en-NA' => 'English (Namibia)',
    'en-NZ' => 'English (New Zealand)',
    'en-MP' => 'English (Northern Mariana Islands)',
    'en-PK' => 'English (Pakistan)',
    'en-PH' => 'English (Philippines)',
    'en-SG' => 'English (Singapore)',
    'en-ZA' => 'English (South Africa)',
    'en-TT' => 'English (Trinidad and Tobago)',
    'en-UM' => 'English (U.S. Minor Outlying Islands)',
    'en-VI' => 'English (U.S. Virgin Islands)',
    'en-GB' => 'English (United Kingdom)',
    'en-US' => 'English (United States)',
    'en-ZW' => 'English (Zimbabwe)',
    'en' => 'English',
	
	
    'eo' => 'Esperanto',
    'et' => 'Estonian',
    'ee' => 'Ewe',
	
	'es-AR' => 'Spanish (Argentina)',
    'es-BO' => 'Spanish (Bolivia)',
    'es-CL' => 'Spanish (Chile)',
    'es-CO' => 'Spanish (Colombia)',
    'es-CR' => 'Spanish (Costa Rica)',
    'es-DO' => 'Spanish (Dominican Republic)',
    'es-EC' => 'Spanish (Ecuador)',
    'es-SV' => 'Spanish (El Salvador)',
    'es-GQ' => 'Spanish (Equatorial Guinea)',
    'es-GT' => 'Spanish (Guatemala)',
    'es-HN' => 'Spanish (Honduras)',
    
    'es-MX' => 'Spanish (Mexico)',
    'es-NI' => 'Spanish (Nicaragua)',
    'es-PA' => 'Spanish (Panama)',
    'es-PY' => 'Spanish (Paraguay)',
    'es-PE' => 'Spanish (Peru)',
    'es-PR' => 'Spanish (Puerto Rico)',
    /*'es-ES' => 'Spanish (Spain)',*/
    
	'es-US' => 'Spanish (United States)',
    'es-UY' => 'Spanish (Uruguay)',
    'es-VE' => 'Spanish (Venezuela)',
	'es' => 'Spanish',
	
    'fo' => 'Faroese',
    'fj' => 'Fijian',
    'fi' => 'Finnish',
    
	'fr-BE' => 'French (Belgium)',
    'fr-BJ' => 'French (Benin)',
    'fr-BF' => 'French (Burkina Faso)',
    'fr-BI' => 'French (Burundi)',
    'fr-CM' => 'French (Cameroon)',
    'fr-CA' => 'French (Canada)',
    'fr-CF' => 'French (Central African Republic)',
    'fr-TD' => 'French (Chad)',
    'fr-KM' => 'French (Comoros)',
    'fr-CG' => 'French (Congo - Brazzaville)',
    'fr-CD' => 'French (Congo - Kinshasa)',
    'fr-CI' => 'French (Côte d’Ivoire)',
    'fr-DJ' => 'French (Djibouti)',
    'fr-GQ' => 'French (Equatorial Guinea)',
    'fr-FR' => 'French (France)',
    'fr-GA' => 'French (Gabon)',
    'fr-GP' => 'French (Guadeloupe)',
    'fr-GN' => 'French (Guinea)',
    'fr-LU' => 'French (Luxembourg)',
    'fr-MG' => 'French (Madagascar)',
    'fr-ML' => 'French (Mali)',
    'fr-MQ' => 'French (Martinique)',
    'fr-MC' => 'French (Monaco)',
    'fr-NE' => 'French (Niger)',
    'fr-RW' => 'French (Rwanda)',
    'fr-RE' => 'French (Réunion)',
    'fr-BL' => 'French (Saint Barthélemy)',
    'fr-MF' => 'French (Saint Martin)',
    'fr-SN' => 'French (Senegal)',
    'fr-CH' => 'French (Switzerland)',
    'fr-TG' => 'French (Togo)',
    'fr' => 'French',
	
	
	
    'ff' => 'Fulah',
    'gd' => 'Gaelic, Scottish Gaelic',
    'gl' => 'Galician',
    'lg' => 'Ganda',
    'ka' => 'Georgian',
    'de-AT' => 'German (Austria)',
    'de-BE' => 'German (Belgium)',
    'de-DE' => 'German (Germany)',
    'de-LI' => 'German (Liechtenstein)',
    'de-LU' => 'German (Luxembourg)',
    'de-CH' => 'German (Switzerland)',
    'de' => 'German',
	
    'ki' => 'Gikuyu, Kikuyu',
    
	'el-CY' => 'Greek (Cyprus)',
    'el-GR' => 'Greek (Greece)',
    'el' => 'Greek',
	
    'kl' => 'Greenlandic, Kalaallisut',
    'gn' => 'Guarani',
    'gu' => 'Gujarati',
    'ht' => 'Haitian, Haitian Creole',
    'ha' => 'Hausa',
    'he' => 'Hebrew',
    'hz' => 'Herero',
    'hi' => 'Hindi',
    'ho' => 'Hiri Motu',
    'hu' => 'Hungarian',
    'is' => 'Icelandic',
    'io' => 'Ido',
    'ig' => 'Igbo',
    'id' => 'Indonesian',
    
	
    'ga' => 'Irish',
    'it-CH' => 'Italian (Switzerland)',
    'it' => 'Italian',
	
    'ja' => 'Japanese',
    'jv' => 'Javanese',
    'kn' => 'Kannada',
    'kr' => 'Kanuri',
    'ks' => 'Kashmiri',
    'kk' => 'Kazakh',
    'rw' => 'Kinyarwanda',
    'kv' => 'Komi',
    'kg' => 'Kongo',
    'ko' => 'Korean',
    'kj' => 'Kwanyama, Kuanyama',
    'ku' => 'Kurdish',
    'ky' => 'Kyrgyz',
    'lo' => 'Lao',
    'la' => 'Latin',
    'lv' => 'Latvian',
    'lb' => 'Letzeburgesch, Luxembourgish',
    'li' => 'Limburgish, Limburgan, Limburger',
    'ln' => 'Lingala',
    'lt' => 'Lithuanian',
    'lu' => 'Luba-Katanga',
    'mk' => 'Macedonian',
    'mg' => 'Malagasy',
    'ms-BN' => 'Malay (Brunei)',
    'ms-MY' => 'Malay (Malaysia)',
    'ms' => 'Malay',
	
    'ml' => 'Malayalam',
    'mt' => 'Maltese',
    'gv' => 'Manx',
    'mi' => 'Maori',
    'mr' => 'Marathi',
    'mh' => 'Marshallese',
    'ro' => 'Moldovan, Moldavian, Romanian',
    'mn' => 'Mongolian',
    'na' => 'Nauru',
    'nv' => 'Navajo, Navaho',
    'nd' => 'Northern Ndebele',
    'ng' => 'Ndonga',
    'ne' => 'Nepali',
    'se' => 'Northern Sami',
    'no' => 'Norwegian',
    'nb' => 'Norwegian Bokmål',
    'nn' => 'Norwegian Nynorsk',
    'ii' => 'Nuosu, Sichuan Yi',
    'oc' => 'Occitan (post 1500)',
    'oj' => 'Ojibwa',
    'or' => 'Oriya',
    'om' => 'Oromo',
    'os' => 'Ossetian, Ossetic',
    'pi' => 'Pali',
    'pa' => 'Panjabi, Punjabi',
    'ps' => 'Pashto, Pushto',
    'fa' => 'Persian',
    'pl' => 'Polish',
    
	'pt-BR' => 'Portuguese (Brazil)',
    'pt-GW' => 'Portuguese (Guinea-Bissau)',
    'pt-MZ' => 'Portuguese (Mozambique)',
    'pt-PT' => 'Portuguese (Portugal)',
    'pt' => 'Portuguese',
	
    'qu' => 'Quechua',
    'rm' => 'Romansh',
    'rn' => 'Rundi',
    'ru-MD' => 'Russian (Moldova)',
    'ru-RU' => 'Russian (Russia)',
    'ru-UA' => 'Russian (Ukraine)',
    'ru' => 'Russian',
	
    'sm' => 'Samoan',
    'sg' => 'Sango',
    'sa' => 'Sanskrit',
    'sc' => 'Sardinian',
    'sr' => 'Serbian',
    'sn' => 'Shona',
    'sd' => 'Sindhi',
    'si' => 'Sinhala, Sinhalese',
    'sk' => 'Slovak',
    'sl' => 'Slovenian',
    'so-DJ' => 'Somali (Djibouti)',
    'so-ET' => 'Somali (Ethiopia)',
    'so-KE' => 'Somali (Kenya)',
    'so-SO' => 'Somali (Somalia)',
    'so' => 'Somali',
	
    'st' => 'Sotho, Southern',
    'nr' => 'South Ndebele',
    /*'es' => 'Spanish, Castilian',*/
    'su' => 'Sundanese',
    'sw-KE' => 'Swahili (Kenya)',
    'sw-TZ' => 'Swahili (Tanzania)',
    'sw' => 'Swahili',
    'sv-FI' => 'Swedish (Finland)',
    'sv-SE' => 'Swedish (Sweden)',
    'sv' => 'Swedish',
	
    'ss' => 'Swati',
    
    'tl' => 'Tagalog',
    'ty' => 'Tahitian',
    'tg' => 'Tajik',
    'ta' => 'Tamil',
    'tt' => 'Tatar',
    'te' => 'Telugu',
    'th' => 'Thai',
    'bo' => 'Tibetan',
    'ti' => 'Tigrinya',
    'to' => 'Tonga (Tonga Islands)',
    'ts' => 'Tsonga',
    'tn' => 'Tswana',
    'tr' => 'Turkish',
    'tk' => 'Turkmen',
    'tw' => 'Twi',
    'ug' => 'Uighur, Uyghur',
    'uk' => 'Ukrainian',
    'ur' => 'Urdu',
    'uz' => 'Uzbek',
    've' => 'Venda',
    'vi' => 'Vietnamese',
    'vo' => 'Volap_k',
    'wa' => 'Walloon',
    'cy' => 'Welsh',
    'fy' => 'Western Frisian',
    'wo' => 'Wolof',
    'xh' => 'Xhosa',
    'yi' => 'Yiddish',
    'yo' => 'Yoruba',
    'za' => 'Zhuang, Chuang',
	'zh-CN' => 'Chinese',
	'zh-HK' => 'Chinese/Hongkong',
	
	'zh-SG' => 'Chinese/Singapore',
	'zh-TW' => 'Chinese/Taiwan',
    'zu' => 'Zulu'
);

/*

|--------------------------------------------------------------------------

| Base Site URL

|--------------------------------------------------------------------------

|

| URL to your CodeIgniter root. Typically this will be your base URL,

| WITH a trailing slash:

|

|	http://example.com/

|

| If this is not set then CodeIgniter will guess the protocol, domain and

| path to your installation.

|

*/

$config['base_url'] = 'https://sapren.shop/appdemo/';
/*

|--------------------------------------------------------------------------

| Index File

|--------------------------------------------------------------------------

|

| Typically this will be your index.php file, unless you've renamed it to

| something else. If you are using mod_rewrite to remove the page set this

| variable so that it is blank.

|	http://tutsnare.com/remove-index-php-from-url-codeigniter/

*/

$config['index_page'] = '';

//$config['index_page'] = 'index.php';



$config['theme'] = 'default';



/*

|--------------------------------------------------------------------------

| URI PROTOCOL

|--------------------------------------------------------------------------

|

| This item determines which server global should be used to retrieve the

| URI string.  The default setting of 'AUTO' works for most servers.

| If your links do not seem to work, try one of the other delicious flavors:

|

| 'AUTO'			Default - auto detects

| 'PATH_INFO'		Uses the PATH_INFO

| 'QUERY_STRING'	Uses the QUERY_STRING

| 'REQUEST_URI'		Uses the REQUEST_URI

| 'ORIG_PATH_INFO'	Uses the ORIG_PATH_INFO

|

*/

//$config['uri_protocol']	= 'AUTO';

$config['uri_protocol'] = 'REQUEST_URI';

/*

|--------------------------------------------------------------------------

| URL suffix

|--------------------------------------------------------------------------

|

| This option allows you to add a suffix to all URLs generated by CodeIgniter.

| For more information please see the user guide:

|

| http://codeigniter.com/user_guide/general/urls.html

*/



$config['url_suffix'] = '';



/*

|--------------------------------------------------------------------------

| Default Language

|--------------------------------------------------------------------------

|

| This determines which set of language files should be used. Make sure

| there is an available translation if you intend to use something other

| than english.

|

*/

$config['language']	= 'english';



/*

|--------------------------------------------------------------------------

| Default Character Set

|--------------------------------------------------------------------------

|

| This determines which character set is used by default in various methods

| that require a character set to be provided.

|

*/

$config['charset'] = 'UTF-8';



/*

|--------------------------------------------------------------------------

| Enable/Disable System Hooks

|--------------------------------------------------------------------------

|

| If you would like to use the 'hooks' feature you must enable it by

| setting this variable to TRUE (boolean).  See the user guide for details.

|

*/

$config['enable_hooks'] = FALSE;





/*

|--------------------------------------------------------------------------

| Class Extension Prefix

|--------------------------------------------------------------------------

|

| This item allows you to set the filename/classname prefix when extending

| native libraries.  For more information please see the user guide:

|

| http://codeigniter.com/user_guide/general/core_classes.html

| http://codeigniter.com/user_guide/general/creating_libraries.html

|

*/

$config['subclass_prefix'] = 'MY_';





/*

|--------------------------------------------------------------------------

| Allowed URL Characters

|--------------------------------------------------------------------------

|

| This lets you specify with a regular expression which characters are permitted

| within your URLs.  When someone tries to submit a URL with disallowed

| characters they will get a warning message.

|

| As a security measure you are STRONGLY encouraged to restrict URLs to

| as few characters as possible.  By default only these are allowed: a-z 0-9~%.:_-

|

| Leave blank to allow all characters -- but only if you are insane.

|

| DO NOT CHANGE THIS UNLESS YOU FULLY UNDERSTAND THE REPERCUSSIONS!!

|

*/

//$config['permitted_uri_chars'] = 'a-z 0-9~%.:_\-';





/*

|--------------------------------------------------------------------------

| Enable Query Strings

|--------------------------------------------------------------------------

|

| By default CodeIgniter uses search-engine friendly segment based URLs:

| example.com/who/what/where/

|

| By default CodeIgniter enables access to the $_GET array.  If for some

| reason you would like to disable it, set 'allow_get_array' to FALSE.

|

| You can optionally enable standard query string based URLs:

| example.com?who=me&what=something&where=here

|

| Options are: TRUE or FALSE (boolean)

|

| The other items let you set the query string 'words' that will

| invoke your controllers and its functions:

| example.com/index.php?c=controller&m=function

|

| Please note that some of the helpers won't work as expected when

| this feature is enabled, since CodeIgniter is designed primarily to

| use segment based URLs.

|

*/

$config['allow_get_array']		= TRUE;

$config['enable_query_strings'] = FALSE;

$config['controller_trigger']	= 'c';

$config['function_trigger']		= 'm';

$config['directory_trigger']	= 'd'; // experimental not currently in use



/*

|--------------------------------------------------------------------------

| Error Logging Threshold

|--------------------------------------------------------------------------

|

| If you have enabled error logging, you can set an error threshold to

| determine what gets logged. Threshold options are:

| You can enable error logging by setting a threshold over zero. The

| threshold determines what gets logged. Threshold options are:

|

|	0 = Disables logging, Error logging TURNED OFF

|	1 = Error Messages (including PHP errors)

|	2 = Debug Messages

|	3 = Informational Messages

|	4 = All Messages

|

| For a live site you'll usually only enable Errors (1) to be logged otherwise

| your log files will fill up very fast.

|

*/

$config['log_threshold'] = 0;



/*

|--------------------------------------------------------------------------

| Error Logging Directory Path

|--------------------------------------------------------------------------

|

| Leave this BLANK unless you would like to set something other than the default

| application/logs/ folder. Use a full server path with trailing slash.

|

*/

$config['log_path'] = '';



/*

|--------------------------------------------------------------------------

| Date Format for Logs

|--------------------------------------------------------------------------

|

| Each item that is logged has an associated date. You can use PHP date

| codes to set your own date formatting

|

*/

$config['log_date_format'] = 'Y-m-d H:i:s';



/*

|--------------------------------------------------------------------------

| Cache Directory Path

|--------------------------------------------------------------------------

|

| Leave this BLANK unless you would like to set something other than the default

| system/cache/ folder.  Use a full server path with trailing slash.

|

*/

$config['cache_path'] = '';



/*

|--------------------------------------------------------------------------

| Encryption Key

|--------------------------------------------------------------------------

|

| If you use the Encryption class or the Session class you

| MUST set an encryption key.  See the user guide for info.

|

*/

$config['encryption_key'] = 'CHANGE_ME_RANDOM_32_CHARS';



/*

|--------------------------------------------------------------------------

| Session Variables

|--------------------------------------------------------------------------

|

| 'sess_cookie_name'		= the name you want for the cookie

| 'sess_expiration'			= the number of SECONDS you want the session to last.

|   by default sessions last 7200 seconds (two hours).  Set to zero for no expiration.

| 'sess_expire_on_close'	= Whether to cause the session to expire automatically

|   when the browser window is closed

| 'sess_encrypt_cookie'		= Whether to encrypt the cookie

| 'sess_use_database'		= Whether to save the session data to a database

| 'sess_table_name'			= The name of the session database table

| 'sess_match_ip'			= Whether to match the user's IP address when reading the session data

| 'sess_match_useragent'	= Whether to match the User Agent when reading the session data

| 'sess_time_to_update'		= how many seconds between CI refreshing Session Information

|

*/

$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'ci_session';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = sys_get_temp_dir();
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;
$config['sess_use_database'] = FALSE;


/*

|--------------------------------------------------------------------------

| Cookie Related Variables

|--------------------------------------------------------------------------

|

| 'cookie_prefix' = Set a prefix if you need to avoid collisions

| 'cookie_domain' = Set to .your-domain.com for site-wide cookies

| 'cookie_path'   =  Typically will be a forward slash

| 'cookie_secure' =  Cookies will only be set if a secure HTTPS connection exists.

|

*/

$config['cookie_prefix']	= "";

$config['cookie_domain']	= "";

$config['cookie_path']		= "/";

$config['cookie_secure']	= FALSE;



/*

|--------------------------------------------------------------------------

| Global XSS Filtering

|--------------------------------------------------------------------------

|

| Determines whether the XSS filter is always active when GET, POST or

| COOKIE data is encountered

|

*/

$config['global_xss_filtering'] = FALSE;



/*

|--------------------------------------------------------------------------

| Cross Site Request Forgery

|--------------------------------------------------------------------------

| Enables a CSRF cookie token to be set. When set to TRUE, token will be

| checked on a submitted form. If you are accepting user data, it is strongly

| recommended CSRF protection be enabled.

|

| 'csrf_token_name' = The token name

| 'csrf_cookie_name' = The cookie name

| 'csrf_expire' = The number in seconds the token should expire.

*/

$config['csrf_protection'] = FALSE;

$config['csrf_token_name'] = 'csrf_test_name';

$config['csrf_cookie_name'] = 'csrf_cookie_name';

$config['csrf_expire'] = 7200;



/*

|--------------------------------------------------------------------------

| Output Compression

|--------------------------------------------------------------------------

|

| Enables Gzip output compression for faster page loads.  When enabled,

| the output class will test whether your server supports Gzip.

| Even if it does, however, not all browsers support compression

| so enable only if you are reasonably sure your visitors can handle it.

|

| VERY IMPORTANT:  If you are getting a blank page when compression is enabled it

| means you are prematurely outputting something to your browser. It could

| even be a line of whitespace at the end of one of your scripts.  For

| compression to work, nothing can be sent before the output buffer is called

| by the output class.  Do not 'echo' any values with compression enabled.

|

*/

$config['compress_output'] = FALSE;



/*

|--------------------------------------------------------------------------

| Master Time Reference

|--------------------------------------------------------------------------

|

| Options are 'local' or 'gmt'.  This pref tells the system whether to use

| your server's local time as the master 'now' reference, or convert it to

| GMT.  See the 'date helper' page of the user guide for information

| regarding date handling.

|

*/

$config['time_reference'] = 'local';





/*

|--------------------------------------------------------------------------

| Rewrite PHP Short Tags

|--------------------------------------------------------------------------

|

| If your PHP installation does not have short tag support enabled CI

| can rewrite the tags on-the-fly, enabling you to utilize that syntax

| in your view files.  Options are TRUE or FALSE (boolean)

|

*/

$config['rewrite_short_tags'] = FALSE;





/*

|--------------------------------------------------------------------------

| Reverse Proxy IPs

|--------------------------------------------------------------------------

|

| If your server is behind a reverse proxy, you must whitelist the proxy IP

| addresses from which CodeIgniter should trust the HTTP_X_FORWARDED_FOR

| header in order to properly identify the visitor's IP address.

| Comma-delimited, e.g. '10.0.1.200,10.0.1.201'

|

*/

$config['proxy_ips'] = '';





/* End of file config.php */

/* Location: ./application/config/config.php */
