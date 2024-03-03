<?php

/**
 * Converts RGB color values to a hexadecimal color code.
 *
 * @param int $r The red value (0-255).
 * @param int $g The green value (0-255).
 * @param int $b The blue value (0-255).
 * @return string The hexadecimal color code.
 */
if (!function_exists('rgbToHex')) {
  function rgbToHex($r, $g, $b)
  {
    $toHex = function ($c) {
      return str_pad(dechex($c), 2, '0', STR_PAD_LEFT);
    };
    return "#" . $toHex($r) . $toHex($g) . $toHex($b);
  }
}


/**
 * Converts a hexadecimal color code to RGB color values.
 *
 * @param string $hex The hexadecimal color code.
 * @return array|null An array containing the RGB color values (r, g, b), or null if the color code is invalid.
 */

if (!function_exists('hexToRgb')) {
  function hexToRgb($hex)
  {
    $sanitizedHex = str_replace("##", "#", $hex);
    $colorParts = [];
    preg_match('/^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i', $sanitizedHex, $colorParts);

    if (empty($colorParts)) {
      return null;
    }

    [, $r, $g, $b] = $colorParts;

    return [
      'r' => hexdec($r),
      'g' => hexdec($g),
      'b' => hexdec($b)
    ];
  }
}

/**
 * Lightens a given hexadecimal color code by a specified intensity.
 *
 * @param string $hex The hexadecimal color code to lighten.
 * @param float $intensity The intensity of the lightening effect (0-1).
 * @return string The lightened hexadecimal color code, or an empty string if the color code is invalid.
 */

if (!function_exists('lighten')) {
  function lighten($hex, $intensity)
  {
    $color = hexToRgb("#" . $hex);

    if (!$color) {
      return "";
    }

    $r = round($color['r'] + (255 - $color['r']) * $intensity);
    $g = round($color['g'] + (255 - $color['g']) * $intensity);
    $b = round($color['b'] + (255 - $color['b']) * $intensity);

    return rgbToHex($r, $g, $b);
  }
}


/**
 * Darkens a given hexadecimal color code by a specified intensity.
 *
 * @param string $hex The hexadecimal color code to darken.
 * @param float $intensity The intensity of the darkening effect (0-1).
 * @return string The darkened hexadecimal color code, or an empty string if the color code is invalid.
 */
if (!function_exists('darken')) {
  function darken($hex, $intensity)
  {
    $color = hexToRgb($hex);

    if (!$color) {
      return "";
    }

    $r = round($color['r'] * $intensity);
    $g = round($color['g'] * $intensity);
    $b = round($color['b'] * $intensity);

    return rgbToHex($r, $g, $b);
  }
}



/**
 * Generates a color palette based on a base color.
 *
 * @param string $baseColor The base hexadecimal color code.
 * @return array An array containing the color palette with various intensity levels.
 */

if (!function_exists('getColorPalette')) {
  function getColorPalette($baseColor)
  {

    $response = [
      'colors' => [
        500 =>  str_replace("##", "#", $baseColor)
      ]
    ];

    $intensityMap = [
      50 => 0.95,
      100 => 0.9,
      200 => 0.75,
      300 => 0.6,
      400 => 0.3,
      600 => 0.99,
      700 => 0.75,
      800 => 0.6,
      900 => 0.49
    ];

    foreach ([50, 100, 200, 300, 400] as $level) {
      $response['colors'][$level] = lighten($baseColor, $intensityMap[$level]);
    }

    foreach ([600, 700, 800, 900] as $level) {
      $response['colors'][$level] = darken($baseColor, $intensityMap[$level]);
    }

    return $response;
  }
}

/**
 * Checks if a given language code represents a right-to-left language.
 *
 * @param string $lang The language code.
 * @return string Returns "rtl" if the language is right-to-left, otherwise "ltr".
 */

if (!function_exists('rtlLang')) {
  function rtlLang($lang)
  {
    $rtlLangs = ['ar', 'fa', 'he', 'ps', 'ur'];
    return in_array($lang, $rtlLangs) ? 'rtl' : 'ltr';
  }
}


/**
 * Retrieves the current language code.
 *
 * @return string The current language code.
 */

if (!function_exists('getLang')) {
  function getLang()
  {
    return app()->getLocale();
  }
}


/**
 * Set the application locale.
 *
 * @param string $locale The locale code to set (e.g., 'en', 'fr', 'es').
 *
 * @return \Illuminate\Http\RedirectResponse
 */

if (!function_exists('setLang')) {
  function setLang($locale)
  {
  // Store the selected locale in the session
  session(['locale' => $locale]);

  // Set the application locale
  app()->setLocale($locale);
    
  }
}

/**
 * Updates the .env file with a new key-value pair or replaces an existing value.
 *
 * @param string $key The key to update in the .env file.
 * @param mixed $value The new value for the key.
 * @return void
 */

if (!function_exists('updateEnvKeyValue')) {

  function updateEnvKeyValue(string $key,  $value)
  {
    $envFile = base_path('.env');

    if (file_exists($envFile)) {
      $currentEnv = file_get_contents($envFile);

      // Check if the key exists in the current .env file
      if (strpos($currentEnv, $key . '=') !== false) {
        // Key exists, replace the value
        $currentEnv = preg_replace('/^' . $key . '=.*/m', $key . '="' . $value.'"', $currentEnv);
      } else {
        // Key doesn't exist, add a new key-value pair
        $currentEnv .= "\n" . $key . '="' . $value.'"';
      }

      // Update the .env file
      file_put_contents($envFile, $currentEnv);
    }
  }
}

/**
 * Updates multiple key-value pairs in the .env file.
 *
 * @param array $data An associative array of key-value pairs.
 * @return void
 */
if (!function_exists('updateEnvKeyValuePairs')) {
  function updateEnvKeyValuePairs($data = array())
  {
    if (count($data) > 0) {
      foreach ($data as $key => $value) {
        updateEnvKeyValue(strtoupper($key), $value);
      }
    }
  }
}


/**
 * Retrieves a list of all available timezones.
 *
 * @return array An associative array of timezones where the key and value are the same.
 */

if (!function_exists('getAllTimezones')) {
  function getAllTimezones()
  {
    $timezones = timezone_identifiers_list();
    $allTimezones = [];

    foreach ($timezones as $timezone) {
      // $allTimezones[$timezone] = $timezone;
      $dateTime = new DateTime("", new DateTimeZone($timezone));
      $offset = $dateTime->format('P');
      $allTimezones[$timezone] = "($offset) $timezone";
    }

    // Sort the timezones based on offset
    //    usort($allTimezones, function ($a, $b) {
    //     $offsetA = substr($a, 1, 6);
    //     $offsetB = substr($b, 1, 6);
    //     return strcmp($offsetA, $offsetB);
    // });


    return $allTimezones;
  }
}


/**
 * Update the server timezone to the selected timezone.
 *
 * @param string $selectedTimezone The selected timezone to set as the server timezone.
 *
 * @return bool True if the timezone is updated successfully, false otherwise.
 */

if (!function_exists('updateServerTimezone')) {
  function updateServerTimezone($selectedTimezone)
  {
    $timezones = getAllTimezones();

    if (isset($timezones[$selectedTimezone])) {
      date_default_timezone_set($selectedTimezone);
      return true; // Timezone updated successfully
    }

    return false; // Invalid timezone selected
  }
}



/**
 * Exclude specific keys from an array.
 *
 * @param array $array The original array.
 * @param array $excludeKeys An array of keys to be excluded.
 *
 * @return array The modified array after excluding the specified keys.
 */

if (!function_exists('arrayExclude')) {
  function arrayExclude($array, array $excludeKeys)
  {
    foreach ($excludeKeys as $key) {
      unset($array[$key]);
    }
    return $array;
  }
}

/**
 * Get a list of countries.
 *
 * @return array An array of countries with their respective ISO codes.
 */

if (!function_exists('countries')) {

  function countries()
  {
    $list_of_countries = ["AF" => "Afghanistan", "AL" => "Albania", "DZ" => "Algeria", "AS" => "American Samoa", "AD" => "Andorra", "AO" => "Angola", "AI" => "Anguilla", "AQ" => "Antarctica", "AG" => "Antigua and Barbuda", "AR" => "Argentina", "AM" => "Armenia", "AW" => "Aruba", "AU" => "Australia", "AT" => "Austria", "AZ" => "Azerbaijan", "BS" => "Bahamas", "BH" => "Bahrain", "BD" => "Bangladesh", "BB" => "Barbados", "BY" => "Belarus", "BE" => "Belgium", "BZ" => "Belize", "BJ" => "Benin", "BM" => "Bermuda", "BT" => "Bhutan", "BO" => "Bolivia", "BA" => "Bosnia and Herzegovina", "BW" => "Botswana", "BV" => "Bouvet Island", "BR" => "Brazil", "IO" => "British Indian Ocean Territory", "BN" => "Brunei Darussalam", "BG" => "Bulgaria", "BF" => "Burkina Faso", "BI" => "Burundi", "KH" => "Cambodia", "CM" => "Cameroon", "CA" => "Canada", "CV" => "Cape Verde", "KY" => "Cayman Islands", "CF" => "Central African Republic", "TD" => "Chad", "CL" => "Chile", "CN" => "China", "CX" => "Christmas Island", "CC" => "Cocos (Keeling) Islands", "CO" => "Colombia", "KM" => "Comoros", "CG" => "Congo", "CD" => "Congo, the Democratic Republic of the", "CK" => "Cook Islands", "CR" => "Costa Rica", "CI" => "Cote D'Ivoire", "HR" => "Croatia", "CU" => "Cuba", "CY" => "Cyprus", "CZ" => "Czech Republic", "DK" => "Denmark", "DJ" => "Djibouti", "DM" => "Dominica", "DO" => "Dominican Republic", "EC" => "Ecuador", "EG" => "Egypt", "SV" => "El Salvador", "GQ" => "Equatorial Guinea", "ER" => "Eritrea", "EE" => "Estonia", "ET" => "Ethiopia", "FK" => "Falkland Islands (Malvinas)", "FO" => "Faroe Islands", "FJ" => "Fiji", "FI" => "Finland", "FR" => "France", "GF" => "French Guiana", "PF" => "French Polynesia", "TF" => "French Southern Territories", "GA" => "Gabon", "GM" => "Gambia", "GE" => "Georgia", "DE" => "Germany", "GH" => "Ghana", "GI" => "Gibraltar", "GR" => "Greece", "GL" => "Greenland", "GD" => "Grenada", "GP" => "Guadeloupe", "GU" => "Guam", "GT" => "Guatemala", "GN" => "Guinea", "GW" => "Guinea-Bissau", "GY" => "Guyana", "HT" => "Haiti", "HM" => "Heard Island and Mcdonald Islands", "VA" => "Holy See (Vatican City State)", "HN" => "Honduras", "HK" => "Hong Kong", "HU" => "Hungary", "IS" => "Iceland", "IN" => "India", "ID" => "Indonesia", "IR" => "Iran, Islamic Republic of", "IQ" => "Iraq", "IE" => "Ireland", "IL" => "Israel", "IT" => "Italy", "JM" => "Jamaica", "JP" => "Japan", "JO" => "Jordan", "KZ" => "Kazakhstan", "KE" => "Kenya", "KI" => "Kiribati", "KP" => "Korea, Democratic People's Republic of", "KR" => "Korea, Republic of", "KW" => "Kuwait", "KG" => "Kyrgyzstan", "LA" => "Lao People's Democratic Republic", "LV" => "Latvia", "LB" => "Lebanon", "LS" => "Lesotho", "LR" => "Liberia", "LY" => "Libyan Arab Jamahiriya", "LI" => "Liechtenstein", "LT" => "Lithuania", "LU" => "Luxembourg", "MO" => "Macao", "MK" => "Macedonia, the Former Yugoslav Republic of", "MG" => "Madagascar", "MW" => "Malawi", "MY" => "Malaysia", "MV" => "Maldives", "ML" => "Mali", "MT" => "Malta", "MH" => "Marshall Islands", "MQ" => "Martinique", "MR" => "Mauritania", "MU" => "Mauritius", "YT" => "Mayotte", "MX" => "Mexico", "FM" => "Micronesia, Federated States of", "MD" => "Moldova, Republic of", "MC" => "Monaco", "MN" => "Mongolia", "MS" => "Montserrat", "MA" => "Morocco", "MZ" => "Mozambique", "MM" => "Myanmar", "NA" => "Namibia", "NR" => "Nauru", "NP" => "Nepal", "NL" => "Netherlands", "AN" => "Netherlands Antilles", "NC" => "New Caledonia", "NZ" => "New Zealand", "NI" => "Nicaragua", "NE" => "Niger", "NG" => "Nigeria", "NU" => "Niue", "NF" => "Norfolk Island", "MP" => "Northern Mariana Islands", "NO" => "Norway", "OM" => "Oman", "PK" => "Pakistan", "PW" => "Palau", "PS" => "Palestinian Territory, Occupied", "PA" => "Panama", "PG" => "Papua New Guinea", "PY" => "Paraguay", "PE" => "Peru", "PH" => "Philippines", "PN" => "Pitcairn", "PL" => "Poland", "PT" => "Portugal", "PR" => "Puerto Rico", "QA" => "Qatar", "RE" => "Reunion", "RO" => "Romania", "RU" => "Russian Federation", "RW" => "Rwanda", "SH" => "Saint Helena", "KN" => "Saint Kitts and Nevis", "LC" => "Saint Lucia", "PM" => "Saint Pierre and Miquelon", "VC" => "Saint Vincent and the Grenadines", "WS" => "Samoa", "SM" => "San Marino", "ST" => "Sao Tome and Principe", "SA" => "Saudi Arabia", "SN" => "Senegal", "CS" => "Serbia and Montenegro", "SC" => "Seychelles", "SL" => "Sierra Leone", "SG" => "Singapore", "SK" => "Slovakia", "SI" => "Slovenia", "SB" => "Solomon Islands", "SO" => "Somalia", "ZA" => "South Africa", "GS" => "South Georgia and the South Sandwich Islands", "ES" => "Spain", "LK" => "Sri Lanka", "SD" => "Sudan", "SR" => "Suriname", "SJ" => "Svalbard and Jan Mayen", "SZ" => "Swaziland", "SE" => "Sweden", "CH" => "Switzerland", "SY" => "Syrian Arab Republic", "TW" => "Taiwan, Province of China", "TJ" => "Tajikistan", "TZ" => "Tanzania, United Republic of", "TH" => "Thailand", "TL" => "Timor-Leste", "TG" => "Togo", "TK" => "Tokelau", "TO" => "Tonga", "TT" => "Trinidad and Tobago", "TN" => "Tunisia", "TR" => "Turkey", "TM" => "Turkmenistan", "TC" => "Turks and Caicos Islands", "TV" => "Tuvalu", "UG" => "Uganda", "UA" => "Ukraine", "AE" => "United Arab Emirates", "GB" => "United Kingdom", "US" => "United States", "UM" => "United States Minor Outlying Islands", "UY" => "Uruguay", "UZ" => "Uzbekistan", "VU" => "Vanuatu", "VE" => "Venezuela", "VN" => "Viet Nam", "VG" => "Virgin Islands, British", "VI" => "Virgin Islands, U.s.", "WF" => "Wallis and Futuna", "EH" => "Western Sahara", "YE" => "Yemen", "ZM" => "Zambia", "ZW" => "Zimbabwe"];
    return $list_of_countries;
  }
}


/**
 * Get a list of languages.
 *
 * @return array An array of languages with their respective ISO codes.
 */

if (!function_exists('languages')) {

  function languages()
  {
    $list_of_languages = ["en" => "English", "ar" => "عربي", "fr" => "Français"];
    return $list_of_languages;
  }
}


/**
 * Get a list of currencies.
 *
 * @return array An array of currencies with their respective ISO codes.
 */

 if (!function_exists('currencies')) {
  function currencies(){
$list_of_currencies = ["AFA" => "Afghan Afghani (؋)","ALL" => "Albanian Lek (Lek)","DZD" => "Algerian Dinar (دج)","AOA" => "Angolan Kwanza (Kz)","ARS" => "Argentine Peso ($)","AMD" => "Armenian Dram (֏)","AWG" => "Aruban Florin (ƒ)","AUD" => "Australian Dollar ($)","AZN" => "Azerbaijani Manat (m)","BSD" => "Bahamian Dollar (B$)","BHD" => "Bahraini Dinar (.د.ب)","BDT" => "Bangladeshi Taka (৳)","BBD" => "Barbadian Dollar (Bds$)","BYR" => "Belarusian Ruble (Br)","BEF" => "Belgian Franc (fr)","BZD" => "Belize Dollar ($)","BMD" => "Bermudan Dollar ($)","BTN" => "Bhutanese Ngultrum (Nu.)","BTC" => "Bitcoin (฿)","BOB" => "Bolivian Boliviano (Bs.)","BAM" => "Bosnia-Herzegovina Convertible Mark (KM)","BWP" => "Botswanan Pula (P)","BRL" => "Brazilian Real (R$)","GBP" => "British Pound Sterling (£)","BND" => "Brunei Dollar (B$)","BGN" => "Bulgarian Lev (Лв.)","BIF" => "Burundian Franc (FBu)","KHR" => "Cambodian Riel (KHR)","CAD" => "Canadian Dollar ($)","CVE" => "Cape Verdean Escudo ($)","KYD" => "Cayman Islands Dollar ($)","XOF" => "CFA Franc BCEAO (CFA)","XAF" => "CFA Franc BEAC (FCFA)","XPF" => "CFP Franc (₣)","CLP" => "Chilean Peso ($)","CLF" => "Chilean Unit of Account (CLF)","CNY" => "Chinese Yuan (¥)","COP" => "Colombian Peso ($)","KMF" => "Comorian Franc (CF)","CDF" => "Congolese Franc (FC)","CRC" => "Costa Rican Colón (₡)","HRK" => "Croatian Kuna (kn)","CUC" => "Cuban Convertible Peso ($, CUC)","CZK" => "Czech Republic Koruna (Kč)","DKK" => "Danish Krone (Kr.)","DJF" => "Djiboutian Franc (Fdj)","DOP" => "Dominican Peso ($)","XCD" => "East Caribbean Dollar ($)","EGP" => "Egyptian Pound (ج.م)","ERN" => "Eritrean Nakfa (Nfk)","EEK" => "Estonian Kroon (kr)","ETB" => "Ethiopian Birr (Nkf)","EUR" => "Euro (€)","FKP" => "Falkland Islands Pound (£)","FJD" => "Fijian Dollar (FJ$)","GMD" => "Gambian Dalasi (D)","GEL" => "Georgian Lari (ლ)","DEM" => "German Mark (DM)","GHS" => "Ghanaian Cedi (GH₵)","GIP" => "Gibraltar Pound (£)","GRD" => "Greek Drachma (₯, Δρχ, Δρ)","GTQ" => "Guatemalan Quetzal (Q)","GNF" => "Guinean Franc (FG)","GYD" => "Guyanaese Dollar ($)","HTG" => "Haitian Gourde (G)","HNL" => "Honduran Lempira (L)","HKD" => "Hong Kong Dollar ($)","HUF" => "Hungarian Forint (Ft)","ISK" => "Icelandic Króna (kr)","INR" => "Indian Rupee (₹)","IDR" => "Indonesian Rupiah (Rp)","IRR" => "Iranian Rial (﷼)","IQD" => "Iraqi Dinar (د.ع)","ILS" => "Israeli New Sheqel (₪)","ITL" => "Italian Lira (L,£)","JMD" => "Jamaican Dollar (J$)","JPY" => "Japanese Yen (¥)","JOD" => "Jordanian Dinar (ا.د)","KZT" => "Kazakhstani Tenge (лв)","KES" => "Kenyan Shilling (KSh)","KWD" => "Kuwaiti Dinar (ك.د)","KGS" => "Kyrgystani Som (лв)","LAK" => "Laotian Kip (₭)","LVL" => "Latvian Lats (Ls)","LBP" => "Lebanese Pound (£)","LSL" => "Lesotho Loti (L)","LRD" => "Liberian Dollar ($)","LYD" => "Libyan Dinar (د.ل)","LTC" => "Litecoin (Ł)","LTL" => "Lithuanian Litas (Lt)","MOP" => "Macanese Pataca ($)","MKD" => "Macedonian Denar (ден)","MGA" => "Malagasy Ariary (Ar)","MWK" => "Malawian Kwacha (MK)","MYR" => "Malaysian Ringgit (RM)","MVR" => "Maldivian Rufiyaa (Rf)","MRO" => "Mauritanian Ouguiya (MRU)","MUR" => "Mauritian Rupee (₨)","MXN" => "Mexican Peso ($)","MDL" => "Moldovan Leu (L)","MNT" => "Mongolian Tugrik (₮)","MAD" => "Moroccan Dirham (MAD)","MZM" => "Mozambican Metical (MT)","MMK" => "Myanmar Kyat (K)","NAD" => "Namibian Dollar ($)","NPR" => "Nepalese Rupee (₨)","ANG" => "Netherlands Antillean Guilder (ƒ)","TWD" => "New Taiwan Dollar ($)","NZD" => "New Zealand Dollar ($)","NIO" => "Nicaraguan Córdoba (C$)","NGN" => "Nigerian Naira (₦)","KPW" => "North Korean Won (₩)","NOK" => "Norwegian Krone (kr)","OMR" => "Omani Rial (.ع.ر)","PKR" => "Pakistani Rupee (₨)","PAB" => "Panamanian Balboa (B/.)","PGK" => "Papua New Guinean Kina (K)","PYG" => "Paraguayan Guarani (₲)","PEN" => "Peruvian Nuevo Sol (S/.)","PHP" => "Philippine Peso (₱)","PLN" => "Polish Zloty (zł)","QAR" => "Qatari Rial (ق.ر)","RON" => "Romanian Leu (lei)","RUB" => "Russian Ruble (₽)","RWF" => "Rwandan Franc (FRw)","SVC" => "Salvadoran Colón (₡)","WST" => "Samoan Tala (SAT)","STD" => "São Tomé and Príncipe Dobra (Db)","SAR" => "Saudi Riyal (﷼)","RSD" => "Serbian Dinar (din)","SCR" => "Seychellois Rupee (SRe)","SLL" => "Sierra Leonean Leone (Le)","SGD" => "Singapore Dollar ($)","SKK" => "Slovak Koruna (Sk)","SBD" => "Solomon Islands Dollar (Si$)","SOS" => "Somali Shilling (Sh.so.)","ZAR" => "South African Rand (R)","KRW" => "South Korean Won (₩)","SSP" => "South Sudanese Pound (£)","XDR" => "Special Drawing Rights (SDR)","LKR" => "Sri Lankan Rupee (Rs)","SHP" => "St. Helena Pound (£)","SDG" => "Sudanese Pound (.س.ج)","SRD" => "Surinamese Dollar ($)","SZL" => "Swazi Lilangeni (E)","SEK" => "Swedish Krona (kr)","CHF" => "Swiss Franc (CHf)","SYP" => "Syrian Pound (LS)","TJS" => "Tajikistani Somoni (SM)","TZS" => "Tanzanian Shilling (TSh)","THB" => "Thai Baht (฿)","TOP" => "Tongan Pa'anga ($)","TTD" => "Trinidad & Tobago Dollar ($)","TND" => "Tunisian Dinar (ت.د)","TRY" => "Turkish Lira (₺)","TMT" => "Turkmenistani Manat (T)","UGX" => "Ugandan Shilling (USh)","UAH" => "Ukrainian Hryvnia (₴)","AED" => "United Arab Emirates Dirham (إ.د)","UYU" => "Uruguayan Peso ($)","USD" => "US Dollar ($)","UZS" => "Uzbekistan Som (лв)","VUV" => "Vanuatu Vatu (VT)","VEF" => "Venezuelan BolÃvar (Bs)","VND" => "Vietnamese Dong (₫)","YER" => "Yemeni Rial (﷼)","ZMK" => "Zambian Kwacha (ZK)","ZWL" => "Zimbabwean dollar ($)"];
    return $list_of_currencies;
  }
}
