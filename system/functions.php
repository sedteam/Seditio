<?php

/* ====================
Seditio - Website engine
Copyright (c) Seditio Team
https://seditio.org

[BEGIN_SED]
File=system/functions.php
Version=186
Updated=2026-dec-18
Type=Core
Author=Seditio Team
Description=Functions
[END_SED]
==================== */

if (!defined('SED_CODE')) {
	die('Wrong URL.');
}

$cfg = array();
$out = array();
$plu = array();
$sys = array();
$usr = array();

require(SED_ROOT . '/system/config.extensions.php');

/* ======== Urltranslation rules ========= */
$sed_urls_cache = SED_ROOT . '/datas/cache/sed_urls.php';
if (file_exists($sed_urls_cache)) {
	require($sed_urls_cache);
} else {
	require(SED_ROOT . '/system/config.urltranslation.php');
}

/* ======== Image functions ========= */
require(SED_ROOT . '/system/functions.image.php');

/* ======== Xtemplate class ========= */
require(SED_ROOT . '/system/templates.php');

/* ======== Pre-sets ========= */

$i = explode(' ', microtime());
$sys['starttime'] = $i[1] + $i[0];

unset($warnings, $moremetas, $morejavascript, $morecss, $error_string,  $sed_cat, $sed_smilies, $sed_acc, $sed_catacc, $sed_rights, $sed_config, $sql_config, $sed_usersonline, $sed_plugins, $sed_parser, $sed_groups, $rsedition, $rseditiop, $rseditios, $tcount, $qcount);

/* ======== Group ID constants and default auth arrays ======== */
if (!defined('SED_GROUP_DEFAULT')) {
	define('SED_GROUP_DEFAULT', 0);
	define('SED_GROUP_GUESTS', 1);
	define('SED_GROUP_INACTIVE', 2);
	define('SED_GROUP_BANNED', 3);
	define('SED_GROUP_MEMBERS', 4);
	define('SED_GROUP_SUPERADMINS', 5);
	define('SED_GROUP_MODERATORS', 6);
}

// Default rights/lock for page, forums, plugins, modules (standard RWA pattern)
$sed_default_auth_rights = array(
	SED_GROUP_DEFAULT => 'RW',
	SED_GROUP_GUESTS => 'R',
	SED_GROUP_INACTIVE => 'R',
	SED_GROUP_BANNED => '',
	SED_GROUP_MEMBERS => 'RW',
	SED_GROUP_MODERATORS => 'RW',
	SED_GROUP_SUPERADMINS => 'RWA12345',
);
$sed_default_auth_lock = array(
	SED_GROUP_DEFAULT => 'A',
	SED_GROUP_GUESTS => 'W12345A',
	SED_GROUP_INACTIVE => 'W12345A',
	SED_GROUP_BANNED => 'RWA12345',
	SED_GROUP_MEMBERS => 'A',
	SED_GROUP_MODERATORS => '',
	SED_GROUP_SUPERADMINS => 'RWA12345',
);

// ALL the value below are DEFAULTS, change the value in datas/config.php if needed, NOT HERE., change the value in datas/config.php if needed, NOT HERE.

$cfg['authmode'] = 3; 				// (1:cookies, 2:sessions, 3:cookies+sessions)
$cfg['authsecret'] = TRUE;			// Update the secret code upon every authorization
$cfg['enablecustomhf'] = TRUE;		// To enable header.$location.tpl and footer.$location.tpl
$cfg['devmode'] = FALSE;
$cfg['sefurls'] = TRUE;
$cfg['abs_url'] = TRUE;
$cfg['redirmode'] = FALSE;
$cfg['pfs_dir'] = 'datas/users/';
$cfg['av_dir'] = 'datas/avatars/';
$cfg['photos_dir'] = 'datas/photos/';
$cfg['sig_dir'] = 'datas/signatures/';
$cfg['defav_dir'] = 'datas/defaultav/';
$cfg['th_dir'] = 'datas/thumbs/';
$cfg['res_dir'] = 'datas/resized/';
$cfg['font_dir'] = 'datas/fonts/';
$cfg['gd_supported'] = array('jpg', 'jpeg', 'png', 'gif', 'webp');
$cfg['video_supported'] = array('mp4', 'ogv', 'webm');
$cfg['audio_supported'] = array('mp3', 'ogg', 'wav');
$cfg['pagination'] = '<li class="page-item">[ %s ]</li>';
$cfg['pagination_cur'] = '<li class="page-item active"><strong class="page-link">&gt; %s &lt;</strong></li>';
$cfg['pagination_arrowleft'] = "<";
$cfg['pagination_arrowright'] = ">";
$cfg['readmore'] = " <div class=\"readmore\"> %s </div>";
$cfg['pfsmaxuploads'] = 6;
$cfg['textarea_default_width'] = 75;
$cfg['textarea_default_height'] = 16;
$cfg['sqldb'] = 'mysqli';
$cfg['sqldbprefix'] = 'sed_';
$cfg['mysqlengine'] = 'InnoDB';
$cfg['mysqlcharset'] = 'utf8mb4';
$cfg['mysqlcollate'] = 'utf8mb4_unicode_ci';
$cfg['version'] = '186';
$cfg['hash_algorithm'] = 'sha256';
$cfg['cookiesamesite'] = 'Lax';
$cfg['patchmode'] = FALSE;  // TRUE = enable automatic schema patches (for upgrades)
$cfg['versions_list'] = array(120, 121, 125, 126, 130, 150, 159, 160, 161, 162, 170, 171, 172, 173, 175, 177, 178, 179, 180, 185, 186);
$cfg['group_colors'] = array('red', 'yellow', 'black', 'blue', 'white', 'green', 'gray', 'navy', 'darkmagenta', 'pink', 'cadetblue', 'linen', 'deepskyblue', 'inherit');
$cfg['separator_symbol'] = "&raquo;";
$cfg['structuresort'] = TRUE;
$cfg['treetemplate'] = 'indent'; // select boxes: unicode | indent | dash; override in datas/config.php only
$cfg['treeindent_nbsp'] = 4; // nbsp per level for indent mode in selects
$cfg['available_image_sizes'] = array(); // array("800x600", "400x300");
$cfg['adminskin'] = "sympfy";

/* Message type:  warning => w, error => e, success => s, info => i */
$cfg['msgtype'] = array(
	'100' => 'e',
	'101' => 'e',
	'102' => 'i',
	'104' => 'i',
	'105' => 's',
	'106' => 's',
	'109' => 's',
	'113' => 's',
	'117' => 'i',
	'118' => 's',
	'151' => 'e',
	'152' => 'e',
	'153' => 'e',
	'157' => 'w',
	'300' => 's',
	'301' => 's',
	'302' => 's',
	'303' => 'e',
	'918' => 'w',
	'400' => 'e',
	'401' => 'e',
	'403' => 'e',
	'404' => 'e',
	'500' => 'e',
	'502' => 's',
	'602' => 'w',
	'603' => 'w',
	'900' => 'w',
	'904' => 'w',
	'907' => 'e',
	'911' => 'e',
	'915' => 'e',
	'916' => 's',
	'917' => 's',
	'919' => 's',
	'922' => 's',
	'923' => 's',
	'930' => 'w',
	'940' => 'w',
	'950' => 'e'
);

$cfg['msgtype_name'] = array('e' => 'error', 's' => 'success', 'i' => 'info', 'w' => 'warning');

// Determine response header 
$cfg['msg_status'] = array(
	// Seditio internal message codes
	100 => '403 Forbidden',
	101 => '200 OK',
	102 => '200 OK',
	104 => '200 OK',
	105 => '200 OK',
	106 => '200 OK',
	109 => '200 OK',
	113 => '200 OK',
	117 => '403 Forbidden',
	118 => '200 OK',
	151 => '403 Forbidden',
	152 => '403 Forbidden',
	153 => '403 Forbidden',
	157 => '403 Forbidden',
	300 => '200 OK',
	602 => '403 Forbidden',
	603 => '403 Forbidden',
	900 => '503 Service Unavailable',
	904 => '403 Forbidden',
	907 => '404 Not Found',
	911 => '404 Not Found',
	915 => '200 OK',
	916 => '200 OK',
	920 => '200 OK',
	930 => '403 Forbidden',
	940 => '403 Forbidden',
	950 => '403 Forbidden',
	951 => '503 Service Unavailable',

	// Standard HTTP response codes (RFC 7231 / 7235 / 6585)
	200 => '200 OK',
	201 => '201 Created',
	204 => '204 No Content',
	301 => '301 Moved Permanently',
	302 => '302 Found',
	304 => '304 Not Modified',
	400 => '400 Bad Request',
	401 => '401 Unauthorized',
	403 => '403 Forbidden',
	404 => '404 Not Found',
	405 => '405 Method Not Allowed',
	409 => '409 Conflict',
	422 => '422 Unprocessable Entity',
	429 => '429 Too Many Requests',
	500 => '500 Internal Server Error',
	502 => '502 Bad Gateway',
	503 => '503 Service Unavailable'
);

/* ======== Empty default Var ======== */

$out['notices'] = '';
$out['subdesc'] = '';
$out['subkeywords'] = '';
$out['robots_index'] = 1;
$out['robots_follow'] = 1;
$morejavascript = '';
$morecss = '';
$moremetas = '';
$sys['abs_url'] = '';
$sys['sublocation'] = '';
$sys['qcount'] = 0;
$sys['tcount'] = 0;
$error_string = '';
$shield_hammer = 0;

/* ======== Names of the SQL tables ========= */

$sed_dbnames = array(
	'auth',
	'banlist',
	'cache',
	'com',
	'core',
	'config',
	'dic',
	'dic_items',
	'forum_posts',
	'forum_sections',
	'forum_structure',
	'forum_topics',
	'groups',
	'groups_users',
	'languages',
	'logger',
	'menu',
	'pages',
	'pfs',
	'pfs_folders',
	'plugins',
	'pm',
	'polls_options',
	'polls',
	'polls_voters',
	'rated',
	'ratings',
	'referers',
	'shield',
	'smilies',
	'stats',
	'structure',
	'translations',
	'trash',
	'users'
);

foreach ($sed_dbnames as $k => $i) {
	$j = 'db_' . $i;
	$$j = $cfg['sqldbprefix'] . $i;
}

/** 
 * Add protocol to url
 * 
 * @param string $url Url
 * @param string $scheme Protocol
 * @return string 
 */
function sed_addhttp($url, $scheme = "http://")
{
	$url = trim((string)$url);
	if (empty($url)) {
		return '';
	}

	// Reject dangerous schemes
	if (preg_match('/^(javascript|vbscript|data|file):/i', $url)) {
		return '';
	}

	if (preg_match('~^(?:f|ht)tps?://~i', $url)) {
		return $url;
	}

	if (strpos($url, '//') === 0) {
		return 'http:' . $url;
	}

	$parsed = @parse_url($url);
	if (!empty($parsed['scheme'])) {
		// Contains an unsupported or invalid scheme
		return '';
	}

	return $scheme . ltrim($url, '/');
}

/** 
 * Strips everything but alphanumeric, hyphens and underscores 
 * 
 * @param mixed $alert Alert text (or arr text & title)
 * @param string $type Alert type 
 * @return string 
 */
function sed_alert($alert, $type = 'i', $close = TRUE)
{
	global $L, $cfg, $out;

	if (is_array($alert) && isset($alert['title'])) {
		$alert_text = "<strong>" . $alert['title'] . "</strong><br />" . $alert['text'];
	} else {
		$alert_text = $alert;
	}

	$alert_icon = isset($out['ic_alert_' . $cfg['msgtype_name'][$type]]) ? "<span class=\"alert-icon\">" . $out['ic_alert_' . $cfg['msgtype_name'][$type]] . "</span>" : '';
	$alert_close = ($close) ? "<button class=\"alert-close\" title=\"" . $L['Close'] . "\">" . $out['ic_close'] . "</button>" : '';

	return "<div class=\"alert alert-" . $cfg['msgtype_name'][$type] . "\">" . $alert_icon . $alert_text . $alert_close . "</div>";
}

/** 
 * Strips everything but alphanumeric, hyphens and underscores 
 * 
 * @param string $text Input 
 * @return string 
 */
function sed_alphaonly($text)
{
	if ($text === null || $text === '') {
		return '';
	}
	return (preg_replace('/[^a-zA-Z0-9_]/', '', (string)$text));
}

/**
 * Strips everything but digits and plus sign
 *
 * @param string $text Input
 * @return string
 */
function sed_onlydigits($text)
{
	if ($text === null || $text === '') {
		return '';
	}
	return (preg_replace('/[^0-9+]/', '', (string)$text));
}

/**
 * Parses a semicolon-separated list of thumb paths (page_thumb, category thumb, etc.).
 * Trailing whitespace is stripped; a trailing semicolon is removed; each segment is trimmed;
 * empty segments are omitted. Safe for null/non-string input (PHP 8+).
 *
 * @param mixed $raw Raw field value from DB or form
 * @return array List of non-empty thumb path strings
 */
function sed_thumb_list($raw)
{
	$s = is_string($raw) ? $raw : '';
	$s = rtrim($s);
	if ($s === '') {
		return array();
	}
	if (mb_substr($s, -1, 1) === ';') {
		$s = mb_substr($s, 0, mb_strlen($s) - 1);
	}
	if ($s === '') {
		return array();
	}
	$parts = explode(';', $s);
	$out = array();
	foreach ($parts as $p) {
		$p = trim($p);
		if ($p !== '') {
			$out[] = $p;
		}
	}
	return $out;
}

/** 
 * Displays results AJAX request 
 * 
 * Clearing the output buffer and sending a new content generated as a result of the AJAX call. 
 * 
 * @param string $res Result of the AJAX call
 * @param string $ajax Ajax content flag
 * @param string $content_type Content type
 */
function sed_ajax_flush($res, $ajax, $content_type = 'text/html')
{
	if ($ajax) {
		ob_clean();
		sed_sendheaders($content_type);
		echo $res;
		ob_flush();
		exit;
	}
}

/**
 * Generates a formatted string of HTML attributes
 *
 * Accepts attributes as a string or array and returns a space-separated string
 * of HTML attributes for use in tags. JavaScript event attributes (e.g., onClick)
 * are not escaped to preserve functionality.
 *
 * @param string|array $attrs Attributes as a string or key-value array
 * @return string Formatted attribute string
 */
function sed_attr($attrs)
{
	$attributes = '';

	if (is_array($attrs)) {
		foreach ($attrs as $key => $value) {
			$escapedKey = preg_replace('/[^a-zA-Z0-9_\-:]/', '', (string)$key);
			if ($escapedKey === '') {
				continue;
			}
			$escapedValue = htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
			$attributes .= " " . $escapedKey . "=\"" . $escapedValue . "\"";
		}
	} elseif (is_string($attrs) && !empty($attrs)) {
		$attributes = " " . $attrs;
	}

	return $attributes;
}

/**
 * Checks user authorization for specific actions or options within a designated area.
 *
 * This function is used to verify if the user has the required permissions
 * for a specific action or option within a designated area of the system.
 * The area can represent different sections, such as pages, user settings,
 * or admin functionalities. The option parameter is flexible and can represent
 * various specific actions, categories, identifiers, or the special keyword 'any'
 * to check for any permission within the specified area.
 *
 * @param string $area   The area for which permissions are being checked (e.g., 'page', 'user', 'admin').
 * @param string $option The specific action, category, identifier, or option for which permissions are being checked.
 *                       Alternatively, use 'any' to check for any permission within the specified area.
 * @param string $mask   The permission mask indicating the allowed actions ('R' - read, 'W' - write, 'A' - admin, custom options).
 *
 * @global array $sys   Global system settings array.
 * @global array $usr   Global user information array.
 *
 * @return bool|array Returns a boolean value or an array of boolean values indicating whether the user has the required permissions:
 *                   - If checking a single permission, returns a boolean value (TRUE if authorized, FALSE otherwise).
 *                   - If checking multiple permissions or 'any', returns an array of boolean values for each permission.
 */
function sed_auth($area, $option, $mask = 'RWA')
{
	global $sys, $usr;

	$mn['R'] = 1;
	$mn['W'] = 2;
	$mn['1'] = 4;
	$mn['2'] = 8;
	$mn['3'] = 16;
	$mn['4'] = 32;
	$mn['5'] = 64;
	$mn['A'] = 128;

	$masks = str_split($mask);
	$res = array();

	foreach ($masks as $k => $ml) {
		if (empty($mn[$ml])) {
			$sys['auth_log'][] = $area . "." . $option . "." . $ml . "=0";
			$res[] = FALSE;
		} elseif ($option == 'any') {
			$cnt = 0;

			if (isset($usr['auth'][$area]) && is_array($usr['auth'][$area])) {
				foreach ($usr['auth'][$area] as $k => $g) {
					$cnt += (($g & $mn[$ml]) == $mn[$ml]);
				}
			}
			$cnt = ($cnt == 0 && !empty($usr['auth']['admin']['a']) && $ml == 'A') ? 1 : $cnt;

			$sys['auth_log'][] = ($cnt > 0) ? $area . "." . $option . "." . $ml . "=1" : $area . "." . $option . "." . $ml . "=0";
			$res[] = ($cnt > 0) ? TRUE : FALSE;
		} else {
			$has_opt = isset($usr['auth'][$area][$option]) && ($usr['auth'][$area][$option] & $mn[$ml]) == $mn[$ml];
			$sys['auth_log'][] = $has_opt ? $area . "." . $option . "." . $ml . "=1" : $area . "." . $option . "." . $ml . "=0";
			$res[] = $has_opt ? TRUE : FALSE;
		}
	}
	if (count($res) == 1) {
		return ($res[0]);
	} else {
		return ($res);
	}
}

/**
 * Builds Access Control List for a specific user
 *
 * @param int $userid User ID
 * @param int $maingrp User main group
 * @return array
 */
function sed_auth_build($userid, $maingrp = 0)
{
	global $db_auth, $db_groups_users;

	$groups = array();
	$authgrid = array();
	$tmpgrid = array();

	if ($userid == 0 || $maingrp == 0) {
		$groups[] = 1;
	} else {
		$groups[] = $maingrp;
		$sql = sed_sql_query("SELECT gru_groupid FROM $db_groups_users WHERE gru_userid='$userid'");

		while ($row = sed_sql_fetchassoc($sql)) {
			$groups[] = $row['gru_groupid'];
		}
	}

	$sql_groups = implode(',', $groups);
	$sql = sed_sql_query("SELECT auth_code, auth_option, auth_rights FROM $db_auth WHERE auth_groupid IN (" . $sql_groups . ") ORDER BY auth_code ASC, auth_option ASC");

	$i = 0;
	while ($row = sed_sql_fetchassoc($sql)) {
		$i++;
		@$authgrid[$row['auth_code']][$row['auth_option']] |= $row['auth_rights'];
	}

	return ($authgrid);
}

/**
 * Clears user permissions cache
 *
 * @param mixed $id User ID or 'all'
 * @return int
 */
function sed_auth_clear($id = 'all')
{
	global $db_users;

	if ($id == 'all') {
		$sql = sed_sql_query("UPDATE $db_users SET user_auth='' WHERE 1");
	} else {
		$sql = sed_sql_query("UPDATE $db_users SET user_auth='' WHERE user_id='$id'");
	}
	return (sed_sql_affectedrows());
}

/**
 * Converts an access character mask into a permission byte
 *
 * @param string $mask Access character mask, e.g. 'RW1A'
 * @return int
 */
function sed_auth_getvalue($mask)
{
	$mn['0'] = 0;
	$mn['R'] = 1;
	$mn['W'] = 2;
	$mn['1'] = 4;
	$mn['2'] = 8;
	$mn['3'] = 16;
	$mn['4'] = 32;
	$mn['5'] = 64;
	$mn['A'] = 128;

	$masks = str_split($mask);
	$res = 0;

	foreach ($mn as $k => $v) {
		if (in_array($k, $masks)) {
			$res += $mn[$k];
		}
	}
	return ($res);
}

/**
 * Install auth rights for one (auth_code, auth_option): insert missing rows per group.
 * Uses letter masks (R, W, 1-5, A) converted via sed_auth_getvalue().
 *
 * @param string $auth_code Area code (e.g. 'page', 'forums', 'plug').
 * @param string|int $auth_option Option (e.g. category code, section id).
 * @param array $rights_by_group [groupid => letter_mask], e.g. [1 => 'R', 4 => 'RW']. Empty string = 0.
 * @param array|null $lock_by_group Same keyed by groupid for lock; null = 0 for all.
 * @param int $setby_userid Value for auth_setbyuserid.
 * @return void
 */
function sed_auth_install_option($auth_code, $auth_option, $rights_by_group, $lock_by_group = null, $setby_userid = 1)
{
	global $db_auth;

	$auth_code = sed_sql_prep($auth_code);
	$auth_option = is_int($auth_option) ? (int)$auth_option : sed_sql_prep($auth_option);
	$setby_userid = (int)$setby_userid;

	foreach ($rights_by_group as $gid => $mask) {
		$gid = (int)$gid;
		$chk = sed_sql_query("SELECT 1 FROM $db_auth WHERE auth_code='$auth_code' AND auth_option='" . sed_sql_prep($auth_option) . "' AND auth_groupid=$gid LIMIT 1");
		if (sed_sql_numrows($chk) > 0) {
			continue;
		}
		$rval = sed_auth_getvalue($mask === '' ? '' : $mask);
		$lval = ($lock_by_group !== null && array_key_exists($gid, $lock_by_group)) ? sed_auth_getvalue($lock_by_group[$gid] === '' ? '' : $lock_by_group[$gid]) : 0;
		sed_sql_query("INSERT INTO $db_auth (auth_groupid, auth_code, auth_option, auth_rights, auth_rights_lock, auth_setbyuserid) VALUES ($gid, '$auth_code', '" . sed_sql_prep($auth_option) . "', " . (int)$rval . ", " . (int)$lval . ", $setby_userid)");
	}
}

/**
 * Install auth rights for multiple options with the same rights per group.
 *
 * @param string $auth_code Area code.
 * @param string|int|array $options Single option or array of options.
 * @param array $rights_by_group [groupid => letter_mask].
 * @param array|null $lock_by_group Same for lock; null = 0 for all.
 * @param int $setby_userid Value for auth_setbyuserid.
 * @return void
 */
function sed_auth_install($auth_code, $options, $rights_by_group, $lock_by_group = null, $setby_userid = 1)
{
	$options = is_array($options) ? $options : array($options);
	foreach ($options as $opt) {
		sed_auth_install_option($auth_code, $opt, $rights_by_group, $lock_by_group, $setby_userid);
	}
}

/** 
 * Block user if he is not allowed to access the page 
 * 
 * @param bool $allowed Authorization result 
 * @return bool 
 */
function sed_block($allowed)
{
	if (!$allowed) {
		global $sys;
		sed_redirect(sed_url("message", "msg=930&" . $sys['url_redirect'], "", true));
	}
	return (FALSE);
}

/** 
 * Block guests from viewing the page 
 * 
 * @return bool 
 */
function sed_blockguests()
{
	global $usr, $sys;

	if ($usr['id'] < 1) {
		sed_redirect(sed_url("message", "msg=930&" . $sys['url_redirect'], "", true));
	}
	return (FALSE);
}

/** 
 * Builds a javascript function for text insertion 
 * 
 * @param string $c1 Form name 
 * @param string $c2 Field name 
 * @return string 
 */
function sed_build_addtxt($c1, $c2)
{
	$result = "
	function addtxt(text)
	{
	document." . $c1 . "." . $c2 . ".value  += text;
	document." . $c1 . "." . $c2 . ".focus();
	}
	";
	return ($result);
}

/** 
 * Calculates age out of D.O.B. 
 * 
 * @param int $birth Date of birth as UNIX timestamp 
 * @return int|string 
 */
function sed_build_age($birth)
{
	global $sys;

	if ($birth == 1) {
		return ('?');
	}

	$day1 = @date('d', $birth);
	$month1 = @date('m', $birth);
	$year1 = @date('Y', $birth);

	$day2 = @date('d', $sys['now_offset']);
	$month2 = @date('m', $sys['now_offset']);
	$year2 = @date('Y', $sys['now_offset']);

	$age = ($year2 - $year1) - 1;

	if ($month1 < $month2 || ($month1 == $month2 && $day1 <= $day2)) {
		$age++;
	}

	if ($age < 0) {
		$age += 136;
	}

	return ($age);
}

/** 
 * Builds category path 
 * 
 * @param string $cat Category code 
 * @param string $mask Format mask 
 * @return string 
 */
function sed_build_catpath($cat, $mask)
{
	global $sed_cat, $cfg;

	$pathcodes = explode('.', $sed_cat[$cat]['path']);
	$tmp = array();
	foreach ($pathcodes as $k => $x) {
		if ($x != 'system') {
			$tmp[] = sprintf($mask, sed_url("page", "c=" . $x), $sed_cat[$x]['title']);
		}
	}

	$result = (count($tmp) > 0) ? implode(' ' . $cfg['separator'] . ' ', $tmp) : '';
	return ($result);
}

/* sed_build_comments moved to plugins/comments/inc/comments.functions.php */

/* sed_build_usertext() moved to modules/users/inc/users.functions.php */

/** 
 * Returns country text button 
 * 
 * @param string $flag Country code 
 * @return string 
 */
function sed_build_country($flag)
{
	global $sed_countries;

	$flag = (empty($flag)) ? '00' : $flag;

	$result = sed_link(sed_url("users", "f=country_" . $flag), $sed_countries[$flag]);
	return ($result);
}

/** 
 * Returns date 
 * 
 * @param string $formatmask Date mask
 * @param int $udate Date in UNIX timestamp
 * @param string $mask Custom date mask   
 * @return string
 * @example $mask = "<span class=\"sdate\">{d-m-Y}</span><span class=\"stime\">{H:i}</span>";  
 */
function sed_build_date($dateformat, $udate, $mask = "")
{
	global $usr, $cfg;

	$udate = $udate + $usr['timezone'] * 3600;

	if (!empty($mask)) {
		$mask = preg_replace('#\{(.+?)\}#isu', "{{" . $udate . "}{\$1}}", $mask);
		$result = preg_replace_callback('#\{\{(.+?)\}\{(.+?)\}\}#isu', function ($matches) {
			return @date($matches[2], $matches[1]);
		}, $mask);
		return ($result);
	}

	$result = @date($dateformat, 	$udate);
	return ($result);
}

/**
 * Format byte count for human-readable display.
 *
 * @param int $bytes Size in bytes
 * @param array $opts precision (int), unit (auto|b|kb|mb), spaced (bool)
 * @return string
 */
function sed_format_size($bytes, $opts = array())
{
	global $L;

	$bytes = (int)$bytes;
	$precision = isset($opts['precision']) ? (int)$opts['precision'] : 0;
	$unit = isset($opts['unit']) ? $opts['unit'] : 'auto';
	$spaced = !isset($opts['spaced']) || !empty($opts['spaced']);

	$label_bytes = isset($L['bytes']) ? $L['bytes'] : ' bytes';
	$label_kb = isset($L['kb']) ? $L['kb'] : 'KB';
	$label_mb = isset($L['mb']) ? $L['mb'] : 'MB';

	if ($bytes <= 0) {
		return '0';
	}

	$sep = $spaced ? ' ' : '';

	if ($unit === 'b') {
		return $bytes . $sep . $label_bytes;
	}

	if ($unit === 'kb') {
		return sed_format_size_round($bytes / 1024, $precision) . $sep . $label_kb;
	}

	if ($unit === 'mb') {
		return sed_format_size_round($bytes / 1048576, $precision) . $sep . $label_mb;
	}

	if ($bytes >= 1048576) {
		if ($precision === 0 && ($bytes % 1048576) === 0) {
			return ($bytes / 1048576) . $sep . $label_mb;
		}
		return sed_format_size_round($bytes / 1048576, $precision > 0 ? $precision : 1) . $sep . $label_mb;
	}

	if ($bytes >= 1024) {
		if ($precision === 0 && ($bytes % 1024) === 0) {
			return ($bytes / 1024) . $sep . $label_kb;
		}
		return sed_format_size_round($bytes / 1024, $precision > 0 ? $precision : 0) . $sep . $label_kb;
	}

	return $bytes . $sep . $label_bytes;
}

/**
 * Round size value for sed_format_size display.
 *
 * @param float $value Numeric value
 * @param int $precision Decimal places
 * @return string
 */
function sed_format_size_round($value, $precision)
{
	if ($precision <= 0) {
		return (string)round($value);
	}

	return number_format($value, $precision, '.', '');
}

/** 
 * Returns user email link 
 * 
 * @param string $email E-mail address 
 * @param bool $hide Hide email option 
 * @return string 
 */
function sed_build_email($email, $hide = false)
{
	global $L;
	if ($hide) {
		$result = $L['Hidden'];
	} elseif (!empty($email) && mb_strpos($email, '@') !== FALSE) {
		$email = sed_cc($email);
		$result = sed_link("mailto:" . $email, $email);
	} else {
		$result = $email;
	}

	return ($result);
}

/**
 * Validates email format
 *
 * @param string $email Email address to validate
 * @return bool True if valid format, false otherwise
 */
function sed_validate_email($email)
{
	if ($email === '' || $email === null) {
		return false;
	}
	return (filter_var($email, FILTER_VALIDATE_EMAIL) !== false);
}

/** 
 * Returns country flag button 
 * 
 * @param string $flag Country code 
 * @return string 
 */
function sed_build_flag($flag)
{
	$flag = (empty($flag)) ? '00' : $flag;
	$result = sed_link(sed_url("users", "f=country_" . $flag), "<img src=\"system/img/flags/f-" . $flag . ".gif\" alt=\"\" />");
	return ($result);
}

/* Forum functions moved to modules/forums/inc/forums.functions.php */
/* sed_build_list_bc moved to modules/page/inc/page.functions.php */

/** 
 * Build a link for open popup or modal window for gallery 
 * 
 * @param int $id ID folder is gallery
 * @param string $c1 Form name 
 * @param string $c2 Field name
 * @param string $title Title link  
 * @return string 
 */
function sed_build_gallery($id, $c1, $c2, $title)
{
	return sed_link("javascript:sedjs.gallery('" . $id . "','" . $c1 . "','" . $c2 . "')", $title);
}

/** 
 * Returns group link (button) 
 * 
 * @param int $grpid Group ID 
 * @return string 
 */
function sed_build_group($grpid)
{
	global $sed_groups, $L;

	if (empty($grpid) || !isset($sed_groups[$grpid])) {
		$res = '';
	} else {
		if ($sed_groups[$grpid]['hidden']) {
			if (sed_auth('users', 'a', 'A')) {
				$res = sed_link(sed_url("users", "gm=" . $grpid), $sed_groups[$grpid]['title']) . ' (' . $L['Hidden'] . ')';
			} else {
				$res = $L['Hidden'];
			}
		} else {
			$res = sed_link(sed_url("users", "gm=" . $grpid), $sed_groups[$grpid]['title']);
		}
	}
	return ($res);
}

/* sed_build_groupsms() moved to modules/users/inc/users.functions.php */

/** 
 * Returns IP Search link 
 * 
 * @param string $ip IP mask 
 * @return string 
 */
function sed_build_ipsearch($ip)
{
	if (!empty($ip)) {
		$result = sed_link(sed_url("admin", "m=manage&p=ipsearch&a=search&id=" . $ip . "&" . sed_xg()), $ip);
	}
	return ($result);
}

/** 
 * Odd/even class choser for row 
 * 
 * @param int $number Row number 
 * @return string 
 */
function sed_build_oddeven($number)
{
	if ($number % 2 == 0) {
		return ('even');
	} else {
		return ('odd');
	}
}

/** 
 * Build a link for open popup or modal window for PFS 
 * 
 * @param int $id ID User ID
 * @param string $c1 Form name 
 * @param string $c2 Field name
 * @param string $title Title link  
 * @return string 
 */
function sed_build_pfs($id, $c1, $c2, $title)
{
	global $L, $cfg, $usr, $sed_groups;
	if (!sed_module_active('pfs')) {
		$res = '';
	} else {
		$modal = ($cfg['enablemodal']) ? ',1' : '';
		if ($id == 0) {
			$res = sed_link("javascript:sedjs.pfs('0','" . $c1 . "','" . $c2 . "'" . $modal . ")", $title);
		} elseif ($sed_groups[$usr['maingrp']]['pfs_maxtotal'] > 0 && $sed_groups[$usr['maingrp']]['pfs_maxfile'] > 0 && sed_auth('pfs', 'a', 'R')) {
			$res = sed_link("javascript:sedjs.pfs('" . $id . "','" . $c1 . "','" . $c2 . "'" . $modal . ")", $title);
		} else {
			$res = '';
		}
	}
	return ($res);
}

/** 
 * Returns user PM link 
 * 
 * @param int $user User ID 
 * @return string 
 */
function sed_build_pm($user)
{
	global $usr, $cfg, $L, $out;
	$result = sed_link(sed_url("pm", "m=send&to=" . $user), $out['ic_pm']);
	return ($result);
}

/** 
 * Returns stars image for user level 
 * 
 * @param int $level User level 
 * @return string 
 */
function sed_build_stars($level)
{
	global $skin;

	if ($level > 0 and $level < 100) {
		return ("<img src=\"skins/" . $skin . "/img/system/stars" . (floor($level / 10) + 1) . ".gif\" alt=\"\" />");
	} else {
		return ('');
	}
}

/** 
 * Returns time gap between 2 dates 
 * 
 * @param int $t1 Stamp 1 
 * @param int $t2 Stamp 2 
 * @return string 
 */
function sed_build_timegap($t1, $t2)
{
	global $L;

	$gap = $t2 - $t1;

	if ($gap <= 0 || !$t2) {
		$result = '';
	} elseif ($gap < 60) {
		$result  = $gap . ' ' . $L['Seconds'];
	} elseif ($gap < 3600) {
		$gap = floor($gap / 60);
		$result = ($gap < 2) ? '1 ' . $L['Minute'] : $gap . ' ' . $L['Minutes'];
	} elseif ($gap < 86400) {
		$gap1 = floor($gap / 3600);
		$gap2 = floor(($gap - $gap1 * 3600) / 60);
		$result = ($gap1 < 2) ? '1 ' . $L['Hour'] . ' ' : $gap1 . ' ' . $L['Hours'] . ' ';

		if ($gap2 > 0) {
			$result .= ($gap2 < 2) ? '1 ' . $L['Minute'] : $gap2 . ' ' . $L['Minutes'];
		}
	} else {
		$gap = floor($gap / 86400);
		$result = ($gap < 2) ? '1 ' . $L['Day'] : $gap . ' ' . $L['Days'];
	}

	return ($result);
}

/** 
 * Returns user timezone offset 
 * 
 * @param int $tz Timezone 
 * @return string 
 */
function sed_build_timezone($tz)
{
	global $L;

	$result = 'GMT';

	if ($tz == -1 or $tz == 1) {
		$result .= $tz . ' ' . $L['Hour'];
	} elseif ($tz != 0) {
		$result .= $tz . ' ' . $L['Hours'];
	}
	return ($result);
}

/** 
 * Returns link for URL 
 * 
 * @param string $text URL 
 * @param int $maxlen Max allowed length 
 * @return string 
 */
function sed_build_url($text, $maxlen = 64)
{
	global $cfg;

	if (!empty($text)) {
		$raw_text = trim((string)$text);
		$url = sed_addhttp($raw_text);
		if (empty($url)) {
			return '';
		}

		$text = sed_link($url, sed_cutstring(sed_cc($raw_text), $maxlen));
	}
	return ($text);
}

/* sed_build_user() moved to modules/users/inc/users.functions.php */

/* sed_build_userimage() moved to modules/users/inc/users.functions.php */

/**
 * Renders a button element
 *
 * @param string $text Button text
 * @param string $type Button type (submit, reset, button)
 * @param string $name Button name attribute
 * @param string $class CSS class for styling
 * @param bool $disabled Disable the button (true or false)
 * @param array $additionalAttributes Additional HTML attributes
 * @return string HTML representation of the button
 */
function sed_button($text, $type = 'button', $name = '', $class = 'button', $disabled = false, $additionalAttributes = [])
{
	$attributes = [
		'type' => $type,
		'class' => $class
	];
	if ($name) {
		$attributes['name'] = $name;
	}
	if ($disabled) {
		$attributes['disabled'] = 'disabled';
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	return '<button' . sed_attr($attributes) . '>' . sed_cc($text) . '</button>';
}

/** 
 * Automatic replace \n on <br /> 
 * 
 * @param string $text Text body 
 * @return string 
 */
function sed_br2nl($text)
{
	return (preg_replace('#<br\s*/?>#i', "\n", $text));
}

/**
 * Build breadcrumbs
 *
 * @global array $urlpaths Urls and titles array
 * @global int $startpos Position
 * @param bool $home Home link flag
 * @return string
 */
function sed_breadcrumbs($urlpaths, $startpos = 1, $home = true)
{
	global $L, $t, $sys;

	if (is_array($urlpaths)) {
		$isarray = true;
	} else {
		$urlpaths = explode(',', $urlpaths);
	}

	$urlpaths = ($home) ? array_merge(array($sys['dir_uri'] => $L['Home']), $urlpaths) : $urlpaths;

	$b = new XTemplate(sed_skinfile('breadcrumbs'));

	$total = count($urlpaths);
	$i = 1;
	foreach ($urlpaths as $url => $title) {
		$class = ($i === $total) ? 'active' : '';

		$b->assign(array(
			"BREADCRUMB_URL" => $url,
			"BREADCRUMB_TITLE" => $title,
			"BREADCRUMB_POSITION" => $startpos,
			"BREADCRUMB_CLASS" => $class
		));
		$startpos++;
		$i++;
		$b->parse("BREADCRUMBS.BREADCRUMBS_LIST");
	}

	$b->parse("BREADCRUMBS");
	$breadcrumbs = $b->text("BREADCRUMBS");
	$t->assign("BREADCRUMBS", $breadcrumbs);

	return $breadcrumbs;
}

/** 
 * Clears cache item 
 * 
 * @param string $name Item name 
 * @return bool 
 */
function sed_cache_clear($name)
{
	global $db_cache;

	$sql = sed_sql_query("DELETE FROM $db_cache WHERE c_name='$name'");
	return (TRUE);
}

/** 
 * Clears cache completely 
 * 
 * @return bool 
 */
function sed_cache_clearall()
{
	global $db_cache;
	$sql = sed_sql_query("DELETE FROM $db_cache");
	return (TRUE);
}

/**
 * Clears XTemplate file cache (datas/cache/templates directory).
 *
 * @return bool
 */
function sed_tplcache_clear()
{
	$cache_dir = SED_ROOT . '/datas/cache/templates';
	if (!is_dir($cache_dir)) {
		return true;
	}
	$items = @scandir($cache_dir);
	if ($items === false) {
		return false;
	}
	foreach ($items as $item) {
		if ($item === '.' || $item === '..' || $item === 'index.php') {
			continue;
		}
		$path = $cache_dir . '/' . $item;
		if (is_file($path)) {
			@unlink($path);
		} elseif (is_dir($path)) {
			$sub = @scandir($path);
			if ($sub !== false) {
				foreach ($sub as $s) {
					if ($s !== '.' && $s !== '..' && $s !== 'index.php') {
						@unlink($path . '/' . $s);
					}
				}
			}
			@rmdir($path);
		}
	}
	return true;
}

/**
 * Safely unserializes data with protection against PHP Object Injection.
 * Fully compatible with PHP 5.6 and PHP 7.0 - 8.x.
 *
 * @param string $data Serialized data
 * @return mixed Unserialized data or false on failure
 */
function sed_unserialize($data)
{
	if (empty($data) || !is_string($data)) {
		return false;
	}

	// For PHP 7.0+, use native allowed_classes option to prevent object instantiation
	if (PHP_VERSION_ID >= 70000) {
		return @unserialize($data, array('allowed_classes' => false));
	}

	// For PHP 5.6: reject payloads containing serialized object markers (O: or C:)
	if (preg_match('/(^|;|{|})[OC]:\+?[0-9]+:"/', $data)) {
		return false;
	}

	return @unserialize($data);
}

/** 
 * Fetches cache value 
 * 
 * @param string $name Item name
 * @param bool $expire Flag disable expire time 
 * @return mixed 
 */
function sed_cache_get($name, $expire = true)
{
	global $cfg, $sys, $db_cache;

	if (!$cfg['cache']) {
		return FALSE;
	}

	$sql_exp = ($expire) ? " AND c_expire > '" . $sys['now'] . "'" : "";

	$sql = sed_sql_query("SELECT c_value FROM $db_cache WHERE c_name='$name'" . $sql_exp);
	if ($row = sed_sql_fetchassoc($sql)) {
		return (sed_unserialize($row['c_value']));
	} else {
		return (FALSE);
	}
}

/** 
 * Get all cache data and import it into global scope 
 * 
 * @param int $auto Only with autoload flag 
 * @return mixed 
 */
function sed_cache_getall($auto = 1)
{
	global $cfg, $sys, $db_cache;

	if (!$cfg['cache']) {
		return FALSE;
	}
	$sql = sed_sql_query("DELETE FROM $db_cache WHERE c_expire < '" . $sys['now'] . "'");
	if ($auto) {
		$sql = sed_sql_query("SELECT c_name, c_value FROM $db_cache WHERE c_auto = 1");
	} else {
		$sql = sed_sql_query("SELECT c_name, c_value FROM $db_cache");
	}
	if (sed_sql_numrows($sql) > 0) {
		return ($sql);
	} else {
		return (FALSE);
	}
}

/** 
 * Puts an item into cache 
 * 
 * @param string $name Item name 
 * @param mixed $value Item value 
 * @param int $expire Expires in seconds 
 * @param int $auto Autload flag 
 * @return bool 
 */
function sed_cache_store($name, $value, $expire, $auto = 1)
{
	global $db_cache, $sys, $cfg;

	if (!$cfg['cache']) {
		return (FALSE);
	}
	$sql = sed_sql_query("REPLACE INTO $db_cache (c_name, c_value, c_expire, c_auto) VALUES ('$name', '" . sed_sql_prep(serialize($value)) . "', '" . ($expire + $sys['now']) . "', '$auto')");
	return (TRUE);
}

/** 
 * Makes HTML sequences safe 
 * 
 * @param string $text Source string
 * @param bool $ent_quotes Flag ENT_QUOTES
 * @param bool $bbmode Using bbcode in HTML mode  
 * @return string 
 */
function sed_cc($text, $ent_quotes = null, $bbmode = FALSE)
{
	global $cfg;
	$text = is_null($text) ? '' : $text;
	if (!$bbmode) {
		return is_null($ent_quotes) ? htmlspecialchars($text) : htmlspecialchars($text, ENT_QUOTES);
	} else {
		$text = preg_replace('/&#([0-9]{2,4});/is', '&&#35$1;', $text);
		$text = str_replace(
			array('{', '<', '>', '$', '\'', '"', '\\', '&amp;', '&nbsp;'),
			array('&#123;', '&lt;', '&gt;', '&#036;', '&#039;', '&quot;', '&#92;', '&amp;amp;', '&amp;nbsp;'),
			$text
		);
		return ($text);
	}
}

/** 
 * Check CSRF token in headers
 * 
 * @return bool
 */
function sed_check_csrf()
{
	$csrf = isset($_SERVER['HTTP_X_SEDITIO_CSRF']) ? $_SERVER['HTTP_X_SEDITIO_CSRF'] : '';
	$sk = sed_sourcekey();
	return ($csrf === $sk);
}

/** 
 * Checks GET anti-XSS parameter 
 * 
 * @return bool 
 */
function sed_check_xg()
{
	global $xg, $cfg;

	$sk = sed_sourcekey();

	if ($xg != $sk) {
		sed_diefatal('Wrong parameter in the URL.');
	}
	return (TRUE);
}

/** 
 * Checks POST anti-XSS parameter 
 * 
 * @return string
 */
function sed_check_xp()
{
	global $xp;

	$sk = sed_sourcekey();

	if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SERVER['HTTP_X_SEDITIO_CSRF'])) {
		if (!sed_check_csrf()) {
			sed_diefatal('Invalid CSRF token for AJAX POST request.');
		}
	} elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && !defined('SED_AUTH') && !defined('SED_DISABLE_XFORM')) {
		if (empty($xp) || $xp != $sk) {
			sed_diefatal('Wrong parameter in the URL.');
		}
	}

	return $sk;
}

/**
 * Normalizes IP address or ban mask to canonical form for consistent matching.
 * IPv4 is returned as-is. IPv6 is expanded to full form (8 groups of 4 hex digits).
 *
 * @param string $ip IP address or mask (e.g. 2001:db8::1 or 2001:db8::*)
 * @return string|false Canonical form or false on invalid input
 */
function sed_normalize_ip_for_banmask($ip)
{
	$ip = trim($ip);
	if (empty($ip)) {
		return false;
	}

	// IPv4 - no normalization needed
	if (strpos($ip, ':') === false) {
		if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
			return $ip;
		}
		// IPv4 mask like 192.168.1.*
		$parts = explode('.', $ip);
		if (count($parts) !== 4) {
			return false;
		}
		foreach ($parts as $p) {
			if ($p === '*') continue;
			if (!ctype_digit($p) || (int)$p > 255) return false;
		}
		return $ip;
	}

	// IPv6 - normalize to canonical form
	$is_mask = (strpos($ip, '*') !== false);
	$star_count = 0;
	if ($is_mask) {
		$star_count = substr_count($ip, '*');
		$ip_to_validate = str_replace('*', '0', $ip);
		$groups = count(array_filter(explode(':', $ip_to_validate), 'strlen'));
		if ($groups < 8 && strpos($ip_to_validate, '::') === false) {
			$ip_to_validate .= str_repeat(':0', 8 - $groups);
		}
	} else {
		$ip_to_validate = $ip;
	}

	$bin = @inet_pton($ip_to_validate);
	if ($bin === false || strlen($bin) !== 16) {
		return false;
	}

	$parts = array();
	for ($i = 0; $i < 8; $i++) {
		$parts[] = sprintf('%04x', unpack('n', substr($bin, $i * 2, 2))[1]);
	}

	if ($is_mask && $star_count > 0) {
		$replace = min($star_count, 8);
		for ($i = 0; $i < $replace; $i++) {
			$parts[8 - 1 - $i] = '*';
		}
	}

	return implode(':', $parts);
}

/**
 * Checks if the user's IP address is banned.
 *
 * This function checks if the user's IP address is present in the banlist database.
 * It supports both IPv4 and IPv6 addresses.
 *
 * @param string $userip The user's IP address.
 * @return void Outputs a message and terminates execution if the IP is banned.
 */
function sed_check_banlist($userip)
{
	global $db_banlist, $sys, $cfg;

	// Skip check for empty or invalid IP
	if (empty($userip) || $userip === '0.0.0.0') {
		return;
	}

	// Determine if the IP is IPv4 or IPv6
	if (strpos($userip, ':') !== false) {
		// Handle IPv6 - normalize to canonical form first
		$userip_normalized = sed_normalize_ip_for_banmask($userip);
		if ($userip_normalized === false) {
			return;
		}
		$userip_parts = explode(':', $userip_normalized);
		$ipmasks = [
			$userip_normalized,
			implode(':', array_slice($userip_parts, 0, 7)) . ':*',
			implode(':', array_slice($userip_parts, 0, 6)) . ':*:*',
			implode(':', array_slice($userip_parts, 0, 5)) . ':*:*:*',
			implode(':', array_slice($userip_parts, 0, 4)) . ':*:*:*:*',
		];
		$ipmasks_safe = array_map(function ($m) {
			return "'" . sed_sql_prep($m) . "'";
		}, $ipmasks);
		$ipmasks = "(" . implode(",", $ipmasks_safe) . ")";
	} else {
		// Handle IPv4
		$userip_parts = explode('.', $userip);
		if (count($userip_parts) !== 4) {
			return;
		}
		$ipmasks_arr = [
			$userip_parts[0] . "." . $userip_parts[1] . "." . $userip_parts[2] . "." . $userip_parts[3],
			$userip_parts[0] . "." . $userip_parts[1] . "." . $userip_parts[2] . ".*",
			$userip_parts[0] . "." . $userip_parts[1] . ".*.*",
			$userip_parts[0] . ".*.*.*",
		];
		$ipmasks_safe = array_map(function ($m) {
			return "'" . sed_sql_prep($m) . "'";
		}, $ipmasks_arr);
		$ipmasks = "(" . implode(",", $ipmasks_safe) . ")";
	}

	$sql = sed_sql_query("SELECT banlist_id, banlist_ip, banlist_reason, banlist_expire FROM $db_banlist WHERE banlist_ip IN " . $ipmasks, 'Common/banlist/check');

	if (sed_sql_numrows($sql) > 0) {
		$row = sed_sql_fetchassoc($sql);
		if ($sys['now'] > $row['banlist_expire'] && $row['banlist_expire'] > 0) {
			$sql = sed_sql_query("DELETE FROM $db_banlist WHERE banlist_id='" . $row['banlist_id'] . "' LIMIT 1");
		} else {
			$disp = "Your IP is banned.<br />Reason: " . $row['banlist_reason'] . "<br />Until: ";
			$disp .= ($row['banlist_expire'] > 0) ? @date($cfg['dateformat'], $row['banlist_expire']) . " GMT" : "Never expire.";
			sed_diefatal($disp);
		}
	}
}

/** 
 * Forward and backward replacement tag HR to comment
 * 
 * @param string $text Source string
 * @param bool $more Forward OR backward
 * @return string 
 */
function sed_checkmore($text = '', $more = false)
{
	global $cfg;

	$text = (is_null($text)) ? '' : $text;

	if ($more == true) {
		$text = preg_replace('/(\<hr id="readmore"(.*?)?\>)/', '<!--readmore-->', $text);
	} else {
		$text = preg_replace('/(\<!--readmore--\>)/', '<hr id="readmore" />', $text);
	}

	return ($text);
}

/**
 * Adds CSS to the global collection, either as a file path or inline code
 *
 * @param string $css CSS content or file path
 * @param bool $is_file Whether to treat $css as a file path (true) or inline CSS (false)
 */
/**
 * Normalizes relative paths in CSS content to absolute paths relative to the site root
 *
 * @param string $css_content The CSS code
 * @param string $file_path Path to the CSS file
 * @return string
 */
function sed_normalize_css_paths($css_content, $file_path)
{
	global $cfg;

	$file_dir = dirname($file_path) . '/';
	$file_dir = str_replace('\\', '/', $file_dir);

	return preg_replace_callback('/url\(\s*(?:([\'"])(.*?)\1|([^\'")\s]+))\s*\)/i', function($matches) use ($file_dir, $cfg) {
		$url = !empty($matches[2]) ? $matches[2] : $matches[3];
		
		// If path is absolute, starts with scheme, // or data:, leave it untouched
		if (preg_match('/^(https?:|data:|ftp:|\/\/|\/)/i', $url)) {
			return $matches[0];
		}
		
		// Separate query string or anchor if present
		$suffix = '';
		if (($pos = strpos($url, '?')) !== false) {
			$suffix = substr($url, $pos);
			$url = substr($url, 0, $pos);
		} elseif (($pos = strpos($url, '#')) !== false) {
			$suffix = substr($url, $pos);
			$url = substr($url, 0, $pos);
		}
		
		// Combine directory of the CSS file and the relative path
		$combined = $file_dir . $url;
		
		// Resolve components like ../ and ./
		$parts = explode('/', $combined);
		$absolutes = array();
		foreach ($parts as $part) {
			if ('.' == $part || empty($part)) continue;
			if ('..' == $part) {
				array_pop($absolutes);
			} else {
				$absolutes[] = $part;
			}
		}
		$canonical_path = implode('/', $absolutes);
		
		// Build full URL using mainurl
		$site_url = rtrim($cfg['mainurl'], '/') . '/';
		return "url('" . $site_url . $canonical_path . $suffix . "')";
	}, $css_content);
}

/**
 * Adds CSS to the global collection, either as a file path or inline code
 *
 * @param string $css CSS content or file path
 * @param bool $is_file Whether to treat $css as a file path (true) or inline CSS (false)
 * @param int $priority Priority for order of inclusion
 * @param bool $cache Whether to group and cache the file in a combined CSS file
 */
function sed_add_css($css = '', $is_file = false, $priority = 50, $cache = false)
{
	global $sed_css_collection; // Global array to store CSS

	if (empty($css)) {
		return;
	}

	// Initialize the array if it doesn't exist
	if (!isset($sed_css_collection)) {
		$sed_css_collection = array('files' => array(), 'inline' => array());
	}

	// Add CSS to the appropriate category
	if ($is_file) {
		// Check for duplicates (support both old string format and new array format)
		$already_exists = false;
		foreach ($sed_css_collection['files'] as $existing) {
			$existing_path = is_array($existing) ? $existing['path'] : $existing;
			if ($existing_path === $css) {
				$already_exists = true;
				break;
			}
		}

		if (!$already_exists) {
			$sed_css_collection['files'][] = array('path' => $css, 'priority' => $priority, 'cache' => $cache);
		}
	} else {
		$sed_css_collection['inline'][] = $css;
	}
}

/**
 * Outputs all collected CSS as <link> and <style> tags
 *
 * @return string
 */
function sed_css()
{
	global $sed_css_collection, $cfg;
	$result = '';

	// Return empty string if collection is empty or doesn't exist
	if (empty($sed_css_collection)) {
		return $result;
	}

	// Process external files (<link>)
	if (!empty($sed_css_collection['files'])) {
		// Normalize array: convert old string format to new array format
		$normalized_files = array();
		foreach ($sed_css_collection['files'] as $file) {
			if (is_array($file)) {
				$normalized_files[] = array(
					'path' => $file['path'],
					'priority' => isset($file['priority']) ? $file['priority'] : 50,
					'cache' => isset($file['cache']) ? $file['cache'] : false
				);
			} else {
				$normalized_files[] = array('path' => $file, 'priority' => 50, 'cache' => false);
			}
		}

		// Separate files to cached and non-cached
		$cached_files = array();
		$non_cached_files = array();

		foreach ($normalized_files as $file) {
			// Check if file is local (does not start with http/https or //) and has cache option enabled
			$is_local = !preg_match('/^(https?:|\/\/)/i', $file['path']);
			if ($file['cache'] && $is_local && file_exists($file['path'])) {
				$cached_files[] = $file;
			} else {
				$non_cached_files[] = $file;
			}
		}

		$final_files = $non_cached_files;

		if (!empty($cached_files)) {
			// Sort cached files by priority to combine in the correct order
			usort($cached_files, function ($a, $b) {
				return $a['priority'] - $b['priority'];
			});

			// Generate cache filename based on files and their modification times
			$cache_key = '';
			foreach ($cached_files as $file) {
				$cache_key .= $file['path'] . @filemtime($file['path']);
			}
			$cache_hash = md5($cache_key);
			$cache_filename = 'datas/cache/css_' . $cache_hash . '.css';

			$cache_success = true;
			if (!file_exists($cache_filename)) {
				$combined_css = '';
				foreach ($cached_files as $file) {
					$content = @file_get_contents($file['path']);
					if ($content !== false) {
						$content = sed_normalize_css_paths($content, $file['path']);
						$combined_css .= "/* " . $file['path'] . " */\n" . $content . "\n\n";
					}
				}
				if (!is_dir('datas/cache')) {
					@mkdir('datas/cache', 0777, true);
				}
				if (@file_put_contents($cache_filename, $combined_css) === false) {
					$cache_success = false;
				}
			}

			if ($cache_success && file_exists($cache_filename)) {
				// Use the priority of the first cached file to maintain output order
				$min_priority = $cached_files[0]['priority'];
				$final_files[] = array('path' => $cache_filename, 'priority' => $min_priority, 'cache' => false);
			} else {
				// Fallback to normal files if caching failed
				foreach ($cached_files as $file) {
					$final_files[] = $file;
				}
			}
		}

		// Sort all final files by priority
		usort($final_files, function ($a, $b) {
			return $a['priority'] - $b['priority'];
		});

		// Output sorted files
		foreach ($final_files as $file) {
			$result .= '<link href="' . $file['path'] . '" type="text/css" rel="stylesheet" />' . "\n";
		}
	}

	// Process inline CSS (<style>)
	if (!empty($sed_css_collection['inline'])) {
		$result .= '<style type="text/css">' . "\n";
		foreach ($sed_css_collection['inline'] as $inline_css) {
			$result .= $inline_css . "\n";
		}
		$result .= '</style>' . "\n";
	}

	return $result;
}

/** 
 * Truncates a string 
 * 
 * @param string $res Source string 
 * @param int $l Length 
 * @return string 
 */
function sed_cutstring($res, $l, $ellipsis = '...')
{
	global $cfg;

	if ($res === null || $res === '') {
		return '';
	}
	$res = (string) $res;
	$enc = mb_strtolower($cfg['charset']);
	if ($enc == 'utf-8') {
		if (mb_strlen($res) > $l) {
			$res = mb_substr($res, 0, ($l - mb_strlen($ellipsis)), $enc) . $ellipsis;
		}
	} else {
		if (mb_strlen($res) > $l) {
			$res = mb_substr($res, 0, ($l - mb_strlen($ellipsis))) . $ellipsis;
		}
	}
	return ($res);
}

/**
 * Finds readmore delimiter position in parsed text.
 *
 * @param string $text Source string
 * @return int|false Character offset of marker, or false if none
 */
function sed_findreadmore($text)
{
	$readmore = mb_strpos($text, "<!--readmore-->");
	if ($readmore == 0) {
		$readmore = mb_strpos($text, "[more]");
	}

	return $readmore;
}

/** 
 * Truncates a string and add readmore link 
 * 
 * @param string $text Source string 
 * @param string $url Url 
 * @param string $class CSS class for the read-more link
 * @return string 
 */
function sed_cutreadmore($text, $url, $class = 'readmore')
{
	global $cfg, $L;

	$readmore = sed_findreadmore($text);

	if ($readmore > 0) {
		$text = mb_substr($text, 0, $readmore) . " ";
		$text .= sprintf($cfg['readmore'], sed_link($url, $L['ReadMore'], array('class' => $class)));
	}

	return ($text);
}

/** 
 * JS build antispam
 * 
 * @return string
 */
function sed_build_antispam()
{
	$hash1 = sed_unique(5);
	$hash2 = sed_unique(3);
	$_SESSION['antispam'] = $hash1 . $hash2;
	$res = sed_textbox_hidden('anti1', $hash1) . sed_textbox_hidden('anti2', $hash2);
	return $res;
}

/** 
 * JS check antispam
 * 
 * @return bool 
 */
function sed_check_antispam()
{
	$anti1 = sed_import('anti1', 'P', 'TXT');
	$anti2 = sed_import('anti2', 'P', 'TXT');
	if ($_SESSION['antispam'] == $anti1) {
		return 1;
	}
	return false;
}

/**
 * Checks if an absolute URL belongs to current site or its subdomains
 *
 * @param string $url Absolute URL
 * @return bool
 */
function sed_url_check($url)
{
	global $sys;
	return preg_match('`^' . preg_quote($sys['scheme'] . '://') . '([\w\p{L}\.\-]+\.)?' . preg_quote($sys['domain']) . '`ui', $url);
}

/**
 * Check if a module is active and not paused.
 * Uses global $sed_modules (only modules with ct_state=1 are loaded there).
 * Pause is managed via Admin → Modules (ct_state), not via config.
 *
 * @param string $code Module code (e.g. 'forums', 'gallery')
 * @return bool
 */
function sed_module_active($code)
{
	global $sed_modules;
	return !empty($code) && is_array($sed_modules) && isset($sed_modules[$code]);
}

/**
 * Check if a module part is active (not paused).
 * Uses global $sed_plugins (only pl_active=1 rows are there; paused parts are absent).
 *
 * @param string $code Module code (e.g. 'page', 'forums')
 * @param string $part Part identifier as in pl_part (e.g. 'page.add', 'main')
 * @return bool
 */
function sed_module_part_active($code, $part)
{
	if (!sed_module_active($code)) {
		return false;
	}
	global $sed_plugins;
	if (!is_array($sed_plugins) || !isset($sed_plugins['module'])) {
		return false;
	}
	foreach ($sed_plugins['module'] as $k) {
		if ($k['pl_code'] === $code && $k['pl_part'] === $part) {
			return true;
		}
	}
	return false;
}

/**
 * Die (redirect to message 907) if module part is not active (paused).
 *
 * @param string $code Module code (e.g. 'page', 'forums')
 * @param string $part Part identifier as in pl_part (e.g. 'page.add', 'forums.topics')
 */
function sed_dieifdisabled_part($code, $part)
{
	if (!sed_module_part_active($code, $part)) {
		sed_redirect(sed_url("message", "msg=909", "", true));
		exit;
	}
}

/**
 * Renders a date/time input element
 *
 * @param string $name Input name attribute
 * @param string $type Input type (date, time, datetime-local, month, week)
 * @param string $value Initial value
 * @param string $class CSS class for styling
 * @param bool $disabled Disable the input
 * @param array $additionalAttributes Additional HTML attributes
 * @return string HTML representation of the date/time input
 */
function sed_datetimebox($name, $type = 'date', $value = '', $class = 'datetime', $disabled = false, $additionalAttributes = [])
{
	$valid_types = ['date', 'time', 'datetime-local', 'month', 'week'];
	$type = in_array($type, $valid_types) ? $type : 'date';

	$attributes = [
		'type' => $type,
		'class' => $class,
		'name' => $name,
		'value' => sed_cc($value)
	];
	if ($disabled) {
		$attributes['disabled'] = 'disabled';
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	return '<input' . sed_attr($attributes) . ' />';
}

/** 
 * Terminates script execution and performs redirect 
 * 
 * @param bool $cond Really die? 
 * @return bool 
 */
function sed_die($cond = TRUE, $code = '950')
{
	if ($cond) {
		sed_die_message($code);
	}
	return (FALSE);
}

function sed_die_message($code, $message_title = '', $message_body = '', $redirect = '')
{
	global $L, $cfg, $sys, $usr, $lang;

	$mskin = sed_skinfile(array($code, 'message')) ? sed_skinfile(array($code, 'message')) : sed_skinfile('service.message');

	if (array_key_exists($code, $cfg['msg_status'])) {
		sed_sendheaders('text/html', $cfg['msg_status'][$code]);
		// Determine message title and body 
		$title = empty($message_title) ? $L['msg' . $code . '_0'] : $message_title;
		$body = empty($message_body) ? $L['msg' . $code . '_1'] : $message_body;

		// Render the message page 
		$redirect_meta = '';
		if (!empty($redirect)) {
			if (sed_url_check($redirect)) {
				$redirect_meta = '<meta http-equiv="refresh" content="3; url=' . $redirect . '" />';
			}
		}

		$t = new XTemplate($mskin);

		$t->assign(array(
			'MESSAGE_BASEHREF' => $sys['abs_url'],
			'MESSAGE_CODE' => $code,
			'MESSAGE_REDIRECT' => $redirect_meta,
			'MESSAGE_TITLE' => $title,
			'MESSAGE_BODY' => $body
		));

		$t->parse('MAIN');
		$t->out('MAIN');

		exit;
	} else {
		return (FALSE);
	}
}

/** 
 * Terminates script execution with fatal error 
 * 
 * @param string $text Reason 
 * @param string $title Message title 
 */
function sed_diefatal($text = 'Reason is unknown.', $title = 'Fatal error')
{
	global $cfg;
	@error_log("Seditio Fatal Error: " . $title . " - " . strip_tags($text));
	if (!headers_sent()) {
		while (ob_get_level() > 0) {
			@ob_end_clean();
		}
		http_response_code(500);
	}
	$disp = "<div style=\"font:14px Segoe UI, Verdana, Arial; border:1px dashed #CCCCCC; padding:8px; margin:16px;\">";
	$disp .= (isset($cfg['mainurl']) && isset($cfg['maintitle'])) ? "<strong>" . sed_link($cfg['mainurl'], $cfg['maintitle']) . "</strong><br />" : "";
	$disp .= @date('Y-m-d H:i') . ' / ' . $title . ' : ' . $text;
	$disp .= "</div>";
	die($disp);
}

/** 
 * Terminates with "disabled" error and performs redirect 
 * 
 * @param bool $disabled 
 */
function sed_dieifdisabled($disabled)
{
	if ($disabled) {
		sed_redirect(sed_url("message", "msg=940", "", true));
	}
	return;
}

/** 
 * Maintenance Mode
 * 
 */
function sed_diemaintenance($err_msg = '')
{
	global $L, $cfg, $sys;

	$mskin = sed_skinfile('maintenance', false, true);

	if (file_exists($mskin)) {
		$maintenans_header1 = $cfg['doctype'] . "<html><head>" . sed_htmlmetas();
		$maintenans_header2 = "</head><body>";
		$maintenans_footer = "</body></html>";

		$t = new XTemplate($mskin);
		$t->assign(array(
			"MAINTENANCE_HEADER1" => $maintenans_header1,
			"MAINTENANCE_HEADER2" => $maintenans_header2,
			"MAINTENANCE_FOOTER" => $maintenans_footer,
			"MAINTENANCE_MAINTITLE" => sed_cc($cfg['maintitle']),
			"MAINTENANCE_SUBTITLE" => sed_cc($cfg['subtitle']),
			"MAINTENANCE_TITLE" => $L['Maintenance'],
			"MAINTENANCE_BODY" => !empty($cfg['maintenancereason']) ? $cfg['maintenancereason'] : '',
			"MAINTENANCE_REASON" => $cfg['maintenancereason'],
			"MAINTENANCE_FORM_SEND" => sed_url("users", "m=auth&a=check&redirect=" . base64_encode(sed_url("index", "", "", false, true))),
			"MAINTENANCE_USER" => sed_textbox("rusername", "", 24, 100),
			"MAINTENANCE_PASSWORD" => sed_textbox("rpassword", "", 16, 32, "password", false, "password")
		));

		if (!empty($err_msg)) {
			$t->assign("MAINTENANCE_ERROR_BODY", $err_msg);
			$t->parse("MAINTENANCE.MAINTENANCE_ERROR");
		}

		$t->parse("MAINTENANCE");
		$t->out("MAINTENANCE");
		exit;
	} else {
		sed_redirect(sed_url("users", "m=auth", "", true));
		exit;
	}
}

/**
 * Renders a file input element
 *
 * @param string $name Input name attribute
 * @param string $class CSS class for styling
 * @param bool $multiple Allow multiple file uploads
 * @param string $accept Accepted file types (e.g., 'image/*,.pdf')
 * @param bool $disabled Disable the input
 * @param array $additionalAttributes Additional HTML attributes
 * @return string HTML representation of the file input
 */
function sed_filebox($name, $class = 'file', $multiple = false, $accept = '', $disabled = false, $additionalAttributes = array())
{
	global $cfg;
	$enable_file = isset($cfg['enable_sed_file']) ? (bool)$cfg['enable_sed_file'] : true;
	if ($enable_file && strpos($class, 'sed-file') === false) {
		$class .= ' sed-file';
	}
	$attributes = array(
		'type' => 'file',
		'class' => trim($class),
		'name' => $name
	);
	if ($enable_file) {
		$attributes['data-file'] = 'true';
	}
	if ($multiple) {
		$attributes['multiple'] = 'multiple';
	}
	if ($accept) {
		$attributes['accept'] = $accept;
	}
	if ($disabled) {
		$attributes['disabled'] = 'disabled';
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	return '<input' . sed_attr($attributes) . ' />';
}

/* sed_forum_info, sed_forum_prunetopics, sed_forum_sectionsetlast moved to modules/forums/inc/forums.functions.php */

/** 
 * Returns a list of plugins/modules registered for a hook 
 * 
 * @param string $hook Hook name 
 * @param string $cond Permissions (default 'R')
 * @param string $ret_type Return type: 'path' for array of file paths, 'full' for array of hook records
 * @return array 
 */
function sed_getextplugins($hook, $cond = 'R', $ret_type = 'path')
{
	global $sed_plugins, $cfg, $sys;

	$extplugins = array();

	if (isset($sed_plugins[$hook]) && is_array($sed_plugins[$hook])) {
		foreach ($sed_plugins[$hook] as $i => $k) {
			$is_module = !empty($k['pl_module']);

			$auth_valid = $is_module
				? sed_auth($k['pl_code'], 'any', $cond)
				: sed_auth('plug', $k['pl_code'], $cond);

			if ($k['pl_hook'] == $hook && $auth_valid) {
				$dir = $is_module ? 'modules' : 'plugins';
				$file_path = SED_ROOT . '/' . $dir . '/' . $k['pl_code'] . '/' . $k['pl_file'] . '.php';

				if (file_exists($file_path)) {
					$k['pl_file_path'] = $file_path;

					$extplugins[] = ($ret_type === 'path') ? $file_path : $k;

					if ($cfg['devmode']) {
						$sys['devmode']['hooks'][] = $k;
					}
				}
			}
		}
	}
	return ($extplugins);
}

/**
 * Parse pl_dependencies JSON and return array with requires/requires_plugins.
 *
 * @param string|null $json pl_dependencies from DB
 * @return array array('requires' => array(), 'requires_plugins' => array())
 */
function sed_get_pl_dependencies($json)
{
	$empty = array('requires' => array(), 'requires_plugins' => array());
	if ($json === null || $json === '') {
		return $empty;
	}
	$deps = json_decode((string) $json, true);
	if (!is_array($deps)) {
		return $empty;
	}
	return array(
		'requires' => (isset($deps['requires']) && is_array($deps['requires'])) ? $deps['requires'] : array(),
		'requires_plugins' => (isset($deps['requires_plugins']) && is_array($deps['requires_plugins'])) ? $deps['requires_plugins'] : array()
	);
}

/**
 * Parse pl_dependencies JSON and return human-readable string.
 *
 * @param string|null $json pl_dependencies from DB
 * @return string e.g. "mods: pfs | plugs: uploader" or "—"
 */
function sed_parse_pl_dependencies($json)
{
	$deps = sed_get_pl_dependencies($json);
	$parts = array();
	if (!empty($deps['requires'])) {
		$parts[] = 'mods: ' . implode(', ', $deps['requires']);
	}
	if (!empty($deps['requires_plugins'])) {
		$parts[] = 'plugs: ' . implode(', ', $deps['requires_plugins']);
	}
	return !empty($parts) ? implode(' | ', $parts) : '—';
}

/**
 * Check if a plugin is active (has at least one active part, pl_module=0).
 * Uses global $sed_plugins (only pl_active=1 rows are there).
 *
 * @param string $code Plugin code
 * @return bool
 */
function sed_plug_active($code)
{
	global $sed_plugins;
	if (!is_array($sed_plugins)) {
		return false;
	}
	foreach ($sed_plugins as $hook_plugins) {
		if (!is_array($hook_plugins)) continue;
		foreach ($hook_plugins as $pl) {
			if (isset($pl['pl_code']) && $pl['pl_code'] === $code && (int)$pl['pl_module'] === 0) {
				return true;
			}
		}
	}
	return false;
}


/** 
 * Returns current url 
 * 
 * @return string 
 */
function sed_getcurrenturl()
{
	global $_SERVER;
	$url = (sed_is_ssl()) ? 'https' : 'http';
	$url .= "://";
	if ($_SERVER["SERVER_PORT"] != "80") {
		$url .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
	} else {
		$url .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
	}

	return ($url);
}

/**
 * Retrieves the user's IP address supporting both IPv4 and IPv6.
 * Automatically detects trusted local/private reverse proxies (Nginx, Apache, Cloudflare)
 * and prevents IP spoofing on direct client connections.
 *
 * @return string Validated and escaped IPv4/IPv6 address or '0.0.0.0'
 */
function sed_get_userip()
{
	global $cfg;

	$remote = !empty($_SERVER['REMOTE_ADDR']) ? trim($_SERVER['REMOTE_ADDR']) : '';

	// Clean IPv6 brackets or ports from REMOTE_ADDR if present
	if (preg_match('/^\[?([a-fA-F0-9:.]+)\]?(?::\d+)?$/', $remote, $m)) {
		$remote = $m[1];
	}

	$ip = '';

	// Determine if connection comes from a local/private reverse proxy (Nginx, Docker, HAProxy)
	$is_private_proxy = false;
	if (!empty($remote)) {
		if (filter_var($remote, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
			$is_private_proxy = true;
		} elseif (strpos($remote, ':') !== false) {
			$lower = strtolower($remote);
			if ($lower === '::1' || strpos($lower, 'fe80:') === 0 || strpos($lower, 'fc') === 0 || strpos($lower, 'fd') === 0) {
				$is_private_proxy = true;
			}
		}
	}

	// Trust proxy headers if site is behind Cloudflare, behind a private proxy, or if explicitly enabled
	$trust_headers = $is_private_proxy || !empty($cfg['trust_proxy']) || !empty($_SERVER['HTTP_CF_CONNECTING_IP']);

	if ($trust_headers) {
		$headers = array(
			'HTTP_CF_CONNECTING_IP',
			'HTTP_X_REAL_IP',
			'HTTP_X_FORWARDED_FOR',
			'HTTP_FORWARDED_FOR',
			'HTTP_FORWARDED',
			'HTTP_X_CLUSTER_CLIENT_IP',
			'HTTP_CLIENT_IP'
		);

		foreach ($headers as $hdr) {
			if (!empty($_SERVER[$hdr])) {
				$addresses = explode(',', $_SERVER[$hdr]);
				$candidate = trim($addresses[0]);

				// Clean IPv6 brackets or ports if present
				if (preg_match('/^\[?([a-fA-F0-9:.]+)\]?(?::\d+)?$/', $candidate, $m)) {
					$candidate = $m[1];
				}

				if (filter_var($candidate, FILTER_VALIDATE_IP)) {
					$ip = $candidate;
					break;
				}
			}
		}
	}

	// Fallback to direct REMOTE_ADDR
	if (empty($ip) && !empty($remote) && filter_var($remote, FILTER_VALIDATE_IP)) {
		$ip = $remote;
	}

	// Safe fallback if no valid IP detected
	if (empty($ip)) {
		$ip = '0.0.0.0';
	}

	// IPv6 max length is 45 chars (with IPv4 mapping), escape for SQL safety
	$ip = substr($ip, 0, 45);
	return sed_sql_prep($ip);
}

/**
 * Hashes a value with given salt using the specified algorithm.
 *
 * @param  string $data Data to be hash-protected
 * @param  int $type Type of hashing algorithm (1 - double hash with salt, 2 - double hash with salt & site secret)
 * @param  string $salt Hashing salt, usually a random value
 * @param  string $algorithm The hashing algorithm to use (e.g., 'md5', 'sha256', 'sha512'). Default is empty (uses $cfg['hash_algorithm'] or 'sha256').
 * @return string $res Hashed value
 */
function sed_hash($data, $type = 1, $salt = '', $algorithm = '')
{
	global $cfg;

	$algorithm = empty($algorithm) ? (!empty($cfg['hash_algorithm']) ? $cfg['hash_algorithm'] : 'sha256') : $algorithm;

	if (isset($cfg['site_secret']) && !empty($cfg['site_secret']) && ($type == 2)) {
		$res = hash($algorithm, hash($algorithm, $data) . $cfg['site_secret'] . $salt);
	} else {
		$res = ($type == 1) ? hash($algorithm, hash($algorithm, $data) . $salt) : hash($algorithm, $data);
	}

	return $res;
}

/**
 * Generates HTML meta tags for the page head section.
 *
 * This function constructs a block of HTML meta tags including content type, description, keywords,
 * robots directives (index/noindex, follow/nofollow), and other standard tags. It uses global
 * configuration and system variables to populate default values where applicable.
 *
 * @param string $description Page description. Defaults to $cfg['subtitle'] if empty.
 * @param string $keywords Comma-separated list of keywords. Defaults to $cfg['metakeywords'] if empty.
 * @param int $robots_index Indexing directive: 1 = 'index' (default), 0 = 'noindex'.
 * @param int $robots_follow Link following directive: 1 = 'follow' (default), 0 = 'nofollow'.
 * @param string $contenttype Content type of the page. Defaults to 'text/html'.
 * @return string HTML string containing meta tags and base href.
 */
function sed_htmlmetas($description = '', $keywords = '', $robots_index = 1, $robots_follow = 1, $contenttype = 'text/html')
{
	global $cfg, $sys;

	$description = htmlspecialchars((empty($description)) ? (string)$cfg['subtitle'] : (string)$description, ENT_QUOTES, 'UTF-8');
	$keywords = htmlspecialchars((empty($keywords)) ? (string)$cfg['metakeywords'] : (string)$keywords, ENT_QUOTES, 'UTF-8');

	// Define robots directives
	$robots_index = ($robots_index == 1) ? 'index' : 'noindex';
	$robots_follow = ($robots_follow == 1) ? 'follow' : 'nofollow';
	$robots = "$robots_index, $robots_follow";

	$result = "<base href=\"" . $sys['abs_url'] . "\" />
    <meta http-equiv=\"content-type\" content=\"" . $contenttype . "; charset=" . $cfg['charset'] . "\" />
    <meta name=\"description\" content=\"" . $description . "\" />
    <meta name=\"keywords\" content=\"" . $keywords . "\" />
    <meta name=\"robots\" content=\"" . $robots . "\" />
    <meta name=\"generator\" content=\"Seditio CMS https://seditio.org\" />
    <meta http-equiv=\"last-modified\" content=\"" . gmdate("D, d M Y H:i:s") . " GMT\" />
	<meta name=\"csrf-token\" content=\"" . sed_sourcekey() . "\" />
    <link rel=\"shortcut icon\" href=\"favicon.ico\" />";
	return ($result);
}

/** 
 * The function of the future, for compatibility upgrading bb to html! 
 * 
 */
function sed_html($text)
{
	/* =====	
	To implement the changes [spoiler] [/spoiler] [hidden] [/hidden] and etc.
  ===== */

	$text = sed_spoiler($text);

	return $text;
}

/**
 * Processes HTML content to handle spoiler visibility based on user group and level.
 *
 * This function searches for `div` elements with the class `spoiler-content` or `hidden-content`
 * and checks their `data-mingroup` and `data-minlevel` attributes to determine if the content
 * should be displayed or hidden based on the current user's group and level.
 *
 * @param string $text The HTML content to process. This content may include spoiler
 *                elements that need to be conditionally displayed or hidden.
 *
 * @return string The processed HTML content with spoiler visibility adjusted based
 *                on the user's permissions. The structure of the `div` elements is
 *                preserved, but their content is conditionally replaced with a message
 *                if the user does not meet the visibility criteria.
 */
function sed_spoiler($text)
{
	global $cfg, $usr, $L;

	if (!is_string($text)) {
		return '';
	}

	// Regular expression to find spoilers with either spoiler-content or hidden-content class
	$pattern = '#<div class="(spoiler-content|hidden-content)"( data-mingroup="([^"]*)")?( data-minlevel="([^"]*)")?>(.*?)<\/div>#s';

	$callback = function ($matches) {
		global $usr, $L;

		$mingroup = isset($matches[3]) ? $matches[3] : '';
		$minlevel = isset($matches[5]) ? $matches[5] : '';
		$content = $matches[6];
		$class = $matches[1];

		// Form the opening div tag with attributes if present
		$divOpen = '<div class="' . $class . '"' .
			(!empty($mingroup) ? ' data-mingroup="' . $mingroup . '"' : '') .
			(!empty($minlevel) ? ' data-minlevel="' . $minlevel . '"' : '') .
			'>';
		$divClose = '</div>';

		// Determine group name
		$groupName = !empty($mingroup) ? sed_build_group($mingroup) : '';

		// Check conditions to display or hide content
		if (!empty($mingroup) && !empty($minlevel)) {
			// Both attributes are set
			if ($usr['maingrp'] == $mingroup && $usr['level'] >= $minlevel) {
				return $divOpen . $content . $divClose;
			} else {
				return $divOpen . str_replace(
					array('{groupName}', '{minlevel}'),
					array($groupName, $minlevel),
					$L['spoiler_locked_both']
				) . $divClose;
			}
		} elseif (!empty($mingroup)) {
			// Only mingroup is set
			if ($usr['maingrp'] == $mingroup) {
				return $divOpen . $content . $divClose;
			} else {
				return $divOpen . str_replace(
					'{groupName}',
					$groupName,
					$L['spoiler_locked_group']
				) . $divClose;
			}
		} elseif (!empty($minlevel)) {
			// Only minlevel is set
			if ($usr['level'] >= $minlevel) {
				return $divOpen . $content . $divClose;
			} else {
				return $divOpen . str_replace(
					'{minlevel}',
					$minlevel,
					$L['spoiler_locked_level']
				) . $divClose;
			}
		} else {
			// No attributes set
			return $divOpen . $content . $divClose;
		}
	};

	// Replace matches with callback result
	return preg_replace_callback($pattern, $callback, $text);
}

/**
 * Imports data from the outer world
 *
 * @param string $name         Variable name
 * @param string $source       Source type: G (GET), P (POST), C (COOKIE) or D (direct variable)
 * @param string $filter       Filter type (INT, NUM, TXT, ALP, SLU, BOL, ARR, HTM, HTR, etc.)
 * @param int    $maxlen       Maximum length (0 = no limit)
 * @param bool   $dieonerror   Die with fatal error on invalid input (default: false)
 * @return mixed               Filtered value or null/default on failure
 */
function sed_import($name, $source, $filter, $maxlen = 0, $dieonerror = false)
{
	global $cfg;

	switch ($source) {
		case 'G':
			$v = isset($_GET[$name]) ? $_GET[$name] : null;
			$log = true;
			break;
		case 'P':
			$v = isset($_POST[$name]) ? $_POST[$name] : null;
			$log = true;
			break;
		case 'C':
			$v = isset($_COOKIE[$name]) ? $_COOKIE[$name] : null;
			$log = true;
			break;
		case 'D':
			$v = $name; // Direct pass-through (used for internal variables)
			$log = false;
			break;
		default:
			sed_diefatal('Unknown source for a variable : <br />Name = ' . $name . '<br />Source = ' . $source . ' ? (must be G, P, C or D)');
			return null;
	}

	// If value is empty or null — return it immediately (no filtering needed)
	if ($v === '' || $v === null) {
		return $v;
	}

	// Apply length limit if specified
	if ($maxlen > 0 && is_string($v)) {
		$v = mb_substr($v, 0, $maxlen, 'UTF-8');
	}

	$pass = false;
	$defret = null;
	$filter = ($filter === 'STX') ? 'TXT' : $filter; // Backward compatibility

	switch ($filter) {
		case 'INT':
			if (is_numeric($v) && (int)$v == $v) {
				$v = (int)$v;
				$pass = true;
			}
			break;

		case 'NUM':
			if (is_numeric($v)) {
				$v = $v + 0; // Convert to float/int
				$pass = true;
			}
			break;

		case 'TXT':
			$v = trim($v);
			if (mb_strpos($v, '<') === false) {
				$pass = true;
			} else {
				$defret = htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
			}
			break;

		case 'SLU': // Slug-like: letters, numbers, underscore, dash, slash
			$v = trim($v);
			$clean = preg_replace('/[^a-zA-Z0-9_\-\=\/]/', '', $v);
			if ($v === $clean) {
				$pass = true;
			} else {
				$defret = $clean;
			}
			break;

		case 'ALP': // Alphabetic only (with sed_alphaonly helper)
			$v = trim($v);
			$clean = sed_alphaonly($v);
			if ($v === $clean) {
				$pass = true;
			} else {
				$defret = $clean;
			}
			break;

		case 'ALS': // Alphanumeric + spaces + dash (for titles)
			$v = trim($v);
			$v = preg_replace('/[^\w\s\-]/u', '_', $v);
			$pass = true;
			break;

		case 'PSW': // Password-like: safe chars, max 32
			$v = trim($v);
			$clean = preg_replace('#[\'"&<>]#', '', $v);
			$clean = mb_substr($clean, 0, 32, 'UTF-8');
			if ($v === $clean) {
				$pass = true;
			} else {
				$defret = $clean;
			}
			break;

		case 'H32': // Hash-like: alphanumeric, max 32
			$v = trim($v);
			$clean = sed_alphaonly($v);
			$clean = mb_substr($clean, 0, 32, 'UTF-8');
			if ($v === $clean) {
				$pass = true;
			} else {
				$defret = $clean;
			}
			break;

		case 'HTR': // HTML trusted (no filtering)
			$v = trim($v);
			$pass = true;
			break;

		case 'HTM': // HTML with plugin filtering
			$v = trim($v);
			$extplugins = sed_getextplugins('import.filter');
			if (!empty($extplugins)) {
				/* == Hook for plugins == */
				foreach ($extplugins as $pl) {
					include $pl;
				}
				/* ===== */
			} else {
				// Basic fallback sanitization when no filtering plugin (e.g. jevix) is registered
				$v = strip_tags($v, '<p><br><b><strong><i><em><u><a><ul><ol><li><blockquote><img><h1><h2><h3><h4><h5><h6><hr><table><tr><td><th><tbody><thead><tfoot>');
				$v = preg_replace('#\s*on[a-z]+\s*=\s*(["\']).*?\1#is', '', $v);
				$v = preg_replace('#\s*on[a-z]+\s*=\s*[^>\s]+#is', '', $v);
				$v = preg_replace('#\s*(href|src)\s*=\s*(["\'])\s*(javascript|vbscript|data):.*?\2#is', '', $v);
				$v = preg_replace('#\s*(href|src)\s*=\s*(javascript|vbscript|data):[^>\s]+#is', '', $v);
			}
			$pass = true;
			break;

		case 'ARR': // Array — no filtering, return as-is
			$pass = true;
			break;

		case 'BOL': // Boolean
			if ($v === '1' || $v === 'on' || $v === true || $v === 1) {
				$v = true;
				$pass = true;
			} elseif ($v === '0' || $v === 'off' || $v === false || $v === 0) {
				$v = false;
				$pass = true;
			} else {
				$defret = false;
			}
			break;

		case 'LVL': // User level (0-100)
			if (is_numeric($v) && $v >= 0 && $v <= 100 && floor($v) == $v) {
				$v = (int)$v;
				$pass = true;
			} else {
				$defret = null;
			}
			break;

		case 'NOC': // No check — return raw
			$pass = true;
			break;

		default:
			sed_diefatal('Unknown filter for a variable : <br />Var = ' . $v . '<br />Filter = ' . $filter . ' ?');
			return null;
	}

	if ($pass) {
		return $v;
	} else {
		if ($log) {
			sed_log_sed_import($source, $filter, $name, $v);
		}
		if ($dieonerror) {
			sed_diefatal('Wrong input.');
		}
		return $defret;
	}
}

/** 
 * Extract info from SED file headers 
 * 
 * @param string $file File path 
 * @param string $limiter Tag name 
 * @param int $maxsize Max header size 
 * @return array 
 */
function sed_infoget($file, $limiter = 'SED', $maxsize = 32768)
{
	$result = array();

	if ($fp = @fopen($file, 'r')) {
		$limiter_begin = "[BEGIN_" . $limiter . "]";
		$limiter_end = "[END_" . $limiter . "]";
		$data = fread($fp, $maxsize);
		$begin = mb_strpos($data, $limiter_begin);
		$end = mb_strpos($data, $limiter_end);

		if ($end > $begin && $begin > 0) {
			$lines = mb_substr($data, $begin + 8 + mb_strlen($limiter), $end - $begin - mb_strlen($limiter) - 8);
			$lines = explode("\n", $lines);
			foreach ($lines as $line) {
				$line = ltrim($line, " */");
				$linex = preg_split('/\s*\=\s*/', trim($line), 2);
				if ($linex[0]) {
					@$result[$linex[0]] = $linex[1];
				}
			}
		} elseif (mb_substr(mb_strtolower($file), mb_strlen($file) - 12) == ".install.php") {
			$result['Error'] = 'Optional install file';
		} elseif (mb_substr(mb_strtolower($file), mb_strlen($file) - 14) == ".uninstall.php") {
			$result['Error'] = 'Optional uninstall file';
		} else {
			$result['Error'] = 'Warning: No markers found in ' . $file;
		}
		@fclose($fp);
	} else {
		$result['Error'] = 'Error: File ' . $file . ' is missing!';
	}
	return ($result);
}

/**
 * Creating a radio input item.
 *
 * @param string $name Name attribute for the radio input.
 * @param string $value Value attribute for the radio input.
 * @param string $label Label for the radio item.
 * @param string $id ID attribute for the radio input.
 * @param bool $checked Checked flag.
 * @param string $onclick JavaScript code for the onclick event.
 * @param array $additionalAttributes Additional HTML attributes for the input.
 * @return string HTML representation of the radio input item.
 */
function sed_radio_item($name, $value, $label = '', $id = '', $checked = false, $onclick = '', $additionalAttributes = array())
{
	$id = (empty($id)) ? $name : $name . '_' . $id;

	$attributes = array(
		'type' => 'radio',
		'class' => 'radio',
		'id' => $id,
		'name' => $name,
		'value' => $value
	);
	if ($checked) {
		$attributes['checked'] = 'checked';
	}
	if ($onclick) {
		$attributes['onclick'] = $onclick;
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	$result = '<span class="radio-item"><input' . sed_attr($attributes) . ' /><label for="' . $id . '">' . $label . '</label></span>';

	return $result;
}

/**
 * Creating a radio input field.
 *
 * @param string $name Name attribute for the radio input.
 * @param array|string $options Array of options or a comma-separated string.
 * @param string $checked_val Checked radio value.
 * @param array $additionalAttributes Additional HTML attributes for the input.
 * @return string HTML representation of the radio input.
 */
function sed_radiobox($name, $options, $checked_val = '', $additionalAttributes = array())
{
	if (!is_array($options)) {
		$options = explode(',', $options);
	}

	$jj = 0;
	$result = '';
	foreach ($options as $key => $value) {
		$jj++;
		$checked_state = ((string)$checked_val === (string)$key) ? true : false;
		$result .= sed_radio_item($name, $key, $value, $jj, $checked_state, '', $additionalAttributes);
	}

	return $result;
}

/**
 * Renders a Yes/No boolean control according to site settings ($cfg['yesno_type'], $cfg['enable_sed_switch'])
 *
 * @param string $name Form field name
 * @param int|string|bool $checked_val Current checked state (1/0, true/false)
 * @param array $additionalAttributes Additional HTML attributes
 * @param string|null $type Override type ('switch', 'radio', 'checkbox')
 * @return string HTML representation of the control
 */
function sed_yesno($name, $checked_val = '0', $additionalAttributes = array(), $type = null)
{
	global $cfg, $yesno_arr, $L;

	$val_int = ((int)$checked_val === 1 || $checked_val === true || $checked_val === '1') ? 1 : 0;
	$type = ($type !== null) ? $type : (!empty($cfg['yesno_type']) ? $cfg['yesno_type'] : 'switch');

	// If switch is requested but switch styling is disabled, fallback to radio or standard checkbox
	$enable_switch = isset($cfg['enable_sed_switch']) ? (bool)$cfg['enable_sed_switch'] : true;

	if ($type === 'switch' && $enable_switch) {
		$attrs = array_merge(array('class' => 'sed-switch', 'with_hidden' => true), $additionalAttributes);
		return sed_checkbox($name, '1', ($val_int === 1), '', false, $attrs);
	} elseif ($type === 'radio' || ($type === 'switch' && !$enable_switch)) {
		if (empty($yesno_arr)) {
			$yesno_arr = array(1 => (isset($L['Yes']) ? $L['Yes'] : 'Yes'), 0 => (isset($L['No']) ? $L['No'] : 'No'));
		}
		return sed_radiobox($name, $yesno_arr, (string)$val_int, $additionalAttributes);
	} else {
		$attrs = array_merge(array('with_hidden' => true), $additionalAttributes);
		return sed_checkbox($name, '1', ($val_int === 1), '', false, $attrs);
	}
}

/** 
 * Replace relative path to absolute url
 * 
 * @param string $text Text
 * @return string 
 */
function sed_rel2abs($text)
{
	global $cfg;
	$text = preg_replace('#(href|src)="([^:"]*)("|(?:(?:%20|\s|\+)[^"]*"))#', '$1="' . $cfg['mainurl'] . "/" . '$2$3', $text);
	return $text;
}


/**
 * Generates the content of robots.txt dynamically
 * Uses a global array $sed_robots_collection to store rules and allows additional rules via $cfg['robots'].
 * Supports a no-index option via the $noindex parameter to block site indexing.
 *
 * @param bool $noindex If true, blocks indexing of the entire site with "Disallow: /"
 * @return string The generated robots.txt content as a string
 */
function sed_generate_robots($noindex = false)
{
	global $cfg, $sys, $sed_robots_collection;

	if (!isset($sed_robots_collection)) {
		$sed_robots_collection = array();
	}

	// Check if no-index option is enabled via parameter
	if ($noindex === true) {
		// If no-index is enabled, override all rules with a full disallow
		$robots_content = "User-agent: *\n";
		$robots_content .= "Disallow: /\n";
		return $robots_content;
	}

	$base_rules = array(
		"User-agent: *",
		"Disallow: /cgi-bin",
		"Disallow: /plugins",
		"Disallow: /system",
		"Disallow: /resize"
	);

	if (!empty($cfg['robots']) && is_array($cfg['robots'])) {
		$sed_robots_collection = array_merge($sed_robots_collection, $cfg['robots']);
	}

	$sed_robots_collection = array_merge($base_rules, $sed_robots_collection);

	$robots_content = '';

	if (!empty($sed_robots_collection) && is_array($sed_robots_collection)) {
		foreach ($sed_robots_collection as $rule) {
			$robots_content .= "$rule\n";
		}
	}

	return $robots_content;
}

/** 
 * Translit seo url
 * 
 * @param string $value Text for url value
 * @return string 
 */
function sed_translit_seourl($value)
{
	global $sed_translit;

	$value = mb_strtolower($value);
	$value = strtr($value, $sed_translit);
	$value = mb_ereg_replace('[^-_0-9a-z]', '-', $value);
	$value = mb_ereg_replace('[-]+', '-', $value);
	$value = trim($value, '-');
	$value = rtrim($value, '-');
	$value = str_replace('-.', '.', $value);

	return $value;
}

/** 
 * Renders a text input box 
 * 
 * @param string $name Input name attribute 
 * @param string $value Initial input value 
 * @param int $size Size of the input box 
 * @param int $maxlength Maximum length of the input 
 * @param string $class CSS class for styling 
 * @param bool $disabled Disable the input (true or false) 
 * @param string $type Input type (e.g., text, password) 
 * @return string HTML representation of the text input 
 */

function sed_textbox($name, $value, $size = 56, $maxlength = 255, $class = "text", $disabled = false, $type = "text", $additionalAttributes = array())
{
	$attributes = array(
		'type' => $type,
		'class' => $class,
		'name' => $name,
		'value' => $value,
		'size' => $size,
		'maxlength' => $maxlength
	);
	if ($disabled) {
		$attributes['disabled'] = 'disabled';
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	return '<input' . sed_attr($attributes) . ' />';
}


function sed_textbox_hidden($name, $value, $size = 56, $maxlength = 255, $class = "text", $disabled = false)
{
	return sed_textbox($name, $value, $size, $maxlength, $class, $disabled, 'hidden');
}

/**
 * Renders a textarea input element.
 *
 * @param string $name Name attribute for the textarea
 * @param string $value Initial value for the textarea
 * @param int $rows Number of rows for the textarea
 * @param int $cols Number of columns for the textarea
 * @param string $editor Editor type (e.g., "noeditor", "Micro", "Basic", "Extended", "Full" etc.)
 * @param array $additionalAttributes Additional HTML attributes for the textarea
 * @param bool $disabled Set to true to disable the textarea
 * @param string $class CSS class for styling 
 * @return string HTML representation of the textarea
 */
function sed_textarea($name, $value, $rows, $cols, $editor = "noeditor", $disabled = FALSE, $class = "textarea", $additionalAttributes = array())
{
	global $cfg;

	$rows = (empty($rows)) ? $cfg['textarea_default_height'] : $rows;
	$cols = (empty($cols)) ? $cfg['textarea_default_width'] : $cols;

	$escapedValue = sed_cc(sed_checkmore($value, false), ENT_QUOTES);

	$attributes = array(
		'name' => $name,
		'class' => $class,
		'rows' => $rows,
		'cols' => $cols,
		'data-editor' => $editor
	);
	if ($disabled) {
		$attributes['disabled'] = 'disabled';
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	return '<textarea' . sed_attr($attributes) . '>' . $escapedValue . '</textarea>';
}

/** 
 * Renders a checkbox or a group of checkboxes 
 * 
 * @param string $name Checkbox name attribute 
 * @param mixed $data Checkbox value or array of values (for multiple checkboxes) 
 * @param mixed $check_data Checked value(s) 
 * @param string $label Checkbox label text
 * @param bool $disabled Disable the checkbox (true or false) 
 * @param array $additionalAttributes Additional HTML attributes for the input tag
 * @return string HTML representation of the checkbox(es) 
 */
function sed_checkbox($name, $data = '', $check_data = FALSE, $label = '', $disabled = FALSE, $additionalAttributes = array())
{
	$hidden_html = '';
	if (!empty($additionalAttributes['with_hidden'])) {
		$hidden_val = isset($additionalAttributes['hidden_value']) ? $additionalAttributes['hidden_value'] : '0';
		unset($additionalAttributes['with_hidden'], $additionalAttributes['hidden_value']);
		$hidden_html = '<input type="hidden" name="' . $name . '" value="' . $hidden_val . '" />';
	}

	if (empty($data) || !is_array($data)) {
		$val = (empty($data)) ? '1' : $data;

		$attributes = array(
			'type' => 'checkbox',
			'class' => 'checkbox',
			'id' => $name,
			'name' => $name,
			'value' => $val
		);
		if ($check_data) {
			$attributes['checked'] = 'checked';
		}
		if ($disabled) {
			$attributes['disabled'] = 'disabled';
		}
		if (!empty($additionalAttributes['class'])) {
			$attributes['class'] .= ' ' . $additionalAttributes['class'];
			unset($additionalAttributes['class']);
		}
		$attributes = array_merge($attributes, $additionalAttributes);

		$lbl_text = (empty($label)) ? ' ' : $label;
		$result = $hidden_html . '<span class="checkbox-item"><input' . sed_attr($attributes) . ' /><label for="' . $attributes['id'] . '">' . $lbl_text . '</label></span>';
	} else {
		if (!is_array($data)) {
			$data = explode(',', $data);
		}
		if (!is_array($check_data)) {
			$check_data = explode(',', $check_data);
		}
		$jj = 0;
		$result = '';
		foreach ($data as $key => $v) {
			$jj++;
			$attributes = array(
				'type' => 'checkbox',
				'class' => 'checkbox',
				'id' => $name . '_' . $jj,
				'name' => $name . '[]',
				'value' => $key
			);
			if (is_array($check_data) && in_array($key, $check_data)) {
				$attributes['checked'] = 'checked';
			}
			if ($disabled) {
				$attributes['disabled'] = 'disabled';
			}
			$attributes = array_merge($attributes, $additionalAttributes);

			$result .= '<span class="checkbox-item"><input' . sed_attr($attributes) . ' /><label for="' . $name . '_' . $jj . '">' . $v . '</label></span>';
		}
	}
	return $result;
}

/** 
 * Check SSL 
 * 
 * @return bool
 */
function sed_is_ssl()   // New in 175
{
	if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] == 'https') {
		$_SERVER['HTTPS'] = 'on';
	}
	if (isset($_SERVER['HTTPS'])) {
		if (mb_strtolower($_SERVER['HTTPS']) == 'on' || $_SERVER['HTTPS'] == '1') return true;
	} elseif (isset($_SERVER['SERVER_PORT']) && ($_SERVER['SERVER_PORT'] == '443')) {
		return true;
	}
	return false;
}

/** 
 * Check user agent is bot? 
 * 
 * @return bool
 */
function sed_is_bot()
{
	if (!empty($_SERVER['HTTP_USER_AGENT'])) {
		$options = array(
			'YandexBot',
			'YandexAccessibilityBot',
			'YandexMobileBot',
			'YandexDirectDyn',
			'YandexScreenshotBot',
			'YandexImages',
			'YandexVideo',
			'YandexVideoParser',
			'YandexMedia',
			'YandexBlogs',
			'YandexFavicons',
			'YandexWebmaster',
			'YandexPagechecker',
			'YandexImageResizer',
			'YandexAdNet',
			'YandexDirect',
			'YaDirectFetcher',
			'YandexCalendar',
			'YandexSitelinks',
			'YandexMetrika',
			'YandexNews',
			'YandexNewslinks',
			'YandexCatalog',
			'YandexAntivirus',
			'YandexMarket',
			'YandexVertis',
			'YandexForDomain',
			'YandexSpravBot',
			'YandexSearchShop',
			'YandexMedianaBot',
			'YandexOntoDB',
			'YandexOntoDBAPI',
			'Googlebot',
			'Googlebot-Image',
			'Mediapartners-Google',
			'AdsBot-Google',
			'Mail.RU_Bot',
			'bingbot',
			'Accoona',
			'ia_archiver',
			'Ask Jeeves',
			'OmniExplorer_Bot',
			'W3C_Validator',
			'WebAlta',
			'YahooFeedSeeker',
			'Yahoo!',
			'Ezooms',
			'',
			'Tourlentabot',
			'MJ12bot',
			'AhrefsBot',
			'SearchBot',
			'SiteStatus',
			'Nigma.ru',
			'Baiduspider',
			'Statsbot',
			'SISTRIX',
			'AcoonBot',
			'findlinks',
			'proximic',
			'OpenindexSpider',
			'statdom.ru',
			'Exabot',
			'Spider',
			'SeznamBot',
			'oBot',
			'C-T bot',
			'Updownerbot',
			'Snoopy',
			'heritrix',
			'Yeti',
			'DomainVader',
			'DCPbot',
			'PaperLiBot'
		);

		foreach ($options as $row) {
			if (stripos($_SERVER['HTTP_USER_AGENT'], $row) !== false) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Outputs all collected JavaScript as <script> tags
 *
 * @return string
 */
function sed_javascript()
{
	global $sed_js_collection;
	$result = '';

	// Return empty string if collection is empty or doesn't exist
	if (empty($sed_js_collection)) {
		return $result;
	}

	// Process external files (<script src>)
	if (!empty($sed_js_collection['files'])) {
		// Normalize array: convert old string format to new array format
		$normalized_files = array();
		foreach ($sed_js_collection['files'] as $file) {
			if (is_array($file)) {
				$normalized_files[] = array(
					'path' => $file['path'],
					'priority' => isset($file['priority']) ? $file['priority'] : 50,
					'cache' => isset($file['cache']) ? $file['cache'] : false
				);
			} else {
				$normalized_files[] = array('path' => $file, 'priority' => 50, 'cache' => false);
			}
		}

		// Separate files to cached and non-cached
		$cached_files = array();
		$non_cached_files = array();

		foreach ($normalized_files as $file) {
			// Check if file is local (does not start with http/https or //) and has cache option enabled
			$is_local = !preg_match('/^(https?:|\/\/)/i', $file['path']);
			if ($file['cache'] && $is_local && file_exists($file['path'])) {
				$cached_files[] = $file;
			} else {
				$non_cached_files[] = $file;
			}
		}

		$final_files = $non_cached_files;

		if (!empty($cached_files)) {
			// Sort cached files by priority to combine in the correct order
			usort($cached_files, function ($a, $b) {
				return $a['priority'] - $b['priority'];
			});

			// Generate cache filename based on files and their modification times
			$cache_key = '';
			foreach ($cached_files as $file) {
				$cache_key .= $file['path'] . @filemtime($file['path']);
			}
			$cache_hash = md5($cache_key);
			$cache_filename = 'datas/cache/js_' . $cache_hash . '.js';

			$cache_success = true;
			if (!file_exists($cache_filename)) {
				$combined_js = '';
				foreach ($cached_files as $file) {
					$content = @file_get_contents($file['path']);
					if ($content !== false) {
						$combined_js .= "/* " . $file['path'] . " */\n" . $content . "\n;\n\n";
					}
				}
				if (!is_dir('datas/cache')) {
					@mkdir('datas/cache', 0777, true);
				}
				if (@file_put_contents($cache_filename, $combined_js) === false) {
					$cache_success = false;
				}
			}

			if ($cache_success && file_exists($cache_filename)) {
				// Use the priority of the first cached file to maintain output order
				$min_priority = $cached_files[0]['priority'];
				$final_files[] = array('path' => $cache_filename, 'priority' => $min_priority, 'cache' => false);
			} else {
				// Fallback to normal files if caching failed
				foreach ($cached_files as $file) {
					$final_files[] = $file;
				}
			}
		}

		// Sort all final files by priority
		usort($final_files, function ($a, $b) {
			return $a['priority'] - $b['priority'];
		});

		// Output sorted files
		foreach ($final_files as $file) {
			$result .= '<script type="text/javascript" src="' . $file['path'] . '"></script>' . "\n";
		}
	}

	// Process inline JavaScript (<script>)
	if (!empty($sed_js_collection['inline'])) {
		$result .= '<script type="text/javascript">' . "\n";
		foreach ($sed_js_collection['inline'] as $inline_js) {
			$result .= $inline_js . "\n";
		}
		$result .= '</script>' . "\n";
	}

	return $result;
}
/**
 * Adds JavaScript to the global collection, either as a file path or inline code
 *
 * @param string $js JavaScript content or file path
 * @param bool $is_file Whether to treat $js as a file path (true) or inline JS (false)
 */
/**
 * Adds JavaScript to the global collection, either as a file path or inline code
 *
 * @param string $js JavaScript content or file path
 * @param bool $is_file Whether to treat $js as a file path (true) or inline JS (false)
 * @param int $priority Priority for order of inclusion
 * @param bool $cache Whether to group and cache the file in a combined JS file
 */
function sed_add_javascript($js = '', $is_file = false, $priority = 50, $cache = false)
{
	global $sed_js_collection; // Global array to store JavaScript

	if (empty($js)) {
		return;
	}

	// Initialize the array if it doesn't exist
	if (!isset($sed_js_collection)) {
		$sed_js_collection = array('files' => array(), 'inline' => array());
	}

	// Add JavaScript to the appropriate category
	if ($is_file) {
		// Check for duplicates (support both old string format and new array format)
		$already_exists = false;
		foreach ($sed_js_collection['files'] as $existing) {
			$existing_path = is_array($existing) ? $existing['path'] : $existing;
			if ($existing_path === $js) {
				$already_exists = true;
				break;
			}
		}

		if (!$already_exists) {
			$sed_js_collection['files'][] = array('path' => $js, 'priority' => $priority, 'cache' => $cache);
		}
	} else {
		$sed_js_collection['inline'][] = $js;
	}
}

/**
 * Exports localized strings for JavaScript core components (Datepicker, File Drop, etc.) into window.L
 *
 * @param array $extra Optional extra key-value pairs to merge into window.L
 * @return void
 */
function sed_export_js_lang($extra = array())
{
	global $L, $usr, $sed_daysweek_short;

	$days = (!empty($sed_daysweek_short) && is_array($sed_daysweek_short))
		? $sed_daysweek_short
		: array('Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su');

	$js_lang = array(
		'months' => array(
			isset($L['January']) ? $L['January'] : 'January',
			isset($L['February']) ? $L['February'] : 'February',
			isset($L['March']) ? $L['March'] : 'March',
			isset($L['April']) ? $L['April'] : 'April',
			isset($L['May']) ? $L['May'] : 'May',
			isset($L['June']) ? $L['June'] : 'June',
			isset($L['July']) ? $L['July'] : 'July',
			isset($L['August']) ? $L['August'] : 'August',
			isset($L['September']) ? $L['September'] : 'September',
			isset($L['October']) ? $L['October'] : 'October',
			isset($L['November']) ? $L['November'] : 'November',
			isset($L['December']) ? $L['December'] : 'December'
		),
		'days' => $days,
		'today' => isset($L['Today']) ? $L['Today'] : 'Today',
		'clear' => isset($L['Clear']) ? $L['Clear'] : 'Clear',
		'time' => isset($L['Time']) ? $L['Time'] : 'Time:',
		'file_browse' => isset($L['file_browse']) ? $L['file_browse'] : 'Browse',
		'file_change' => isset($L['file_change']) ? $L['file_change'] : 'Change',
		'file_choose' => isset($L['file_choose']) ? $L['file_choose'] : 'Choose a file or drag & drop...',
		'file_files_chosen' => isset($L['file_files_chosen']) ? $L['file_files_chosen'] : 'files chosen'
	);

	if (!empty($usr['isadmin'])) {
		$js_lang['pageadd'] = isset($L['admintooltip_pageadd']) ? $L['admintooltip_pageadd'] : 'Add page';
		$js_lang['pageedit'] = isset($L['admintooltip_pageedit']) ? $L['admintooltip_pageedit'] : 'Edit page';
		$js_lang['pageeditcategory'] = isset($L['admintooltip_pageeditcategory']) ? $L['admintooltip_pageeditcategory'] : 'Edit category';
		$js_lang['pageeditoption'] = isset($L['admintooltip_pageeditoption']) ? $L['admintooltip_pageeditoption'] : 'Edit config option';
		$js_lang['translateedit'] = isset($L['admintooltip_translateedit']) ? $L['admintooltip_translateedit'] : 'Edit translation';
	}

	if (!empty($extra) && is_array($extra)) {
		$js_lang = array_merge($js_lang, $extra);
	}

	$js = "var L = L || {}; (function(d){for(var k in d){L[k]=d[k];}})(" . json_encode($js_lang) . ");";
	sed_add_javascript($js);
}

/* sed_load_structure, sed_structure_sort moved to modules/page/inc/page.functions.php */

/**
 * Generates an HTML anchor tag quickly
 *
 * Takes a URL, link text, and additional attributes to create a properly formatted <a> tag.
 *
 * @param string $url The URL for the href attribute
 * @param string $text The text inside the <> tag
 * @param string|array $attrs Additional attributes as a string or key-value array
 * @return string The HTML code for the link
 */
function sed_link($url, $text, $attrs = '')
{
	$href = !empty($url) ? ' href="' . $url . '"' : '';
	return '<a' . $href . sed_attr($attrs) . '>' . $text . '</a>';
}

/** 
 * Logs an event 
 * 
 * @param string $text Event description 
 * @param string $group Event group 
 */
function sed_log($text, $group = 'def')
{
	global $db_logger, $sys, $usr;

	$text = mb_substr($text, 0, 250 - mb_strlen($sys['request_uri'])) . ' - ' . $sys['request_uri'];
	$sql = sed_sql_query("INSERT INTO $db_logger (log_date, log_ip, log_name, log_group, log_text) VALUES (" . (int)$sys['now_offset'] . ", '" . sed_sql_prep($usr['ip']) . "', '" . sed_sql_prep($usr['name']) . "', '$group', '" . sed_sql_prep($text) . "')");
	return;
}

/** 
 * Logs wrong input 
 * 
 * @param string $s Source type 
 * @param string $e Filter type 
 * @param string $v Variable name 
 * @param string $o Value 
 */
function sed_log_sed_import($s, $e, $v, $o)
{
	$text = "A variable type check failed, expecting " . $s . "/" . $e . " for '" . $v . "' : " . $o;
	sed_log($text, 'sec');
	return;
}

/** 
 * Sends mail with standard PHP mail() 
 * 
 * @global $cfg 
 * @param string $fmail Recipient 
 * @param string $subject Subject 
 * @param string $body Message body 
 * @param string $headers Message headers
 * @param string $param Additional parameters passed to sendmail
 * @param string $content Content type: plain or html 
 * @return bool 
 */
function sed_mail($fmail, $subject, $body, $headers = '', $param = '', $content = 'plain')
{
	global $cfg;

	$connector = 0;

	/* === Hook === */  //New in 177

	$c_fmail = $fmail;
	$c_subject = $subject;
	$c_body = $body;
	$c_headers = $headers;
	$c_param = $param;
	$c_content = $content;

	foreach (sed_getextplugins('mail.connector') as $pl) {
		include $pl;
	}

	/* ===== */

	if (!$connector) {
		if (empty($fmail)) {
			return (FALSE);
		} else {
			$hdrs   = array();  // new in 175
			$hdrs[] = "MIME-Version: 1.0";
			$hdrs[] = "Content-type: text/" . $content . "; charset=" . $cfg['charset'];
			$hdrs[] = "Content-Transfer-Encoding: 8bit";
			$hdrs[] = "Date: " . date('r', $_SERVER['REQUEST_TIME']);
			$hdrs[] = "Message-ID: <" . md5(uniqid(microtime())) . "@" . $_SERVER['SERVER_NAME'] . ">";
			$hdrs[] = "From: =?" . $cfg['charset'] . "?B?" . base64_encode($cfg['maintitle']) . "?= <" . $cfg['adminemail'] . ">";
			$hdrs[] = "Reply-To: <" . $cfg['adminemail'] . ">";
			$hdrs[] = "X-Mailer: PHP/" . phpversion();

			$headers = (empty($headers)) ? implode("\r\n", $hdrs) : $headers;

			$param = empty($param) ? "-f" . $cfg['adminemail'] : $param;

			$body .= "\n\n" . $cfg['maintitle'] . " - " . $cfg['mainurl'] . "\n" . $cfg['subtitle'];

			$subject = "=?" . $cfg['charset'] . "?B?" . base64_encode($subject) . "?=";

			if (ini_get('safe_mode')) {
				mail($fmail, $subject, $body, $headers);
			} else {
				mail($fmail, $subject, $body, $headers, $param);
			}

			sed_stat_inc('totalmailsent');
			return (TRUE);
		}
	}
}

/**
 * Build virtual menu rows from a page category (auto-children for menu manager).
 *
 * @param array $menu_item Parent row from $db_menu
 * @return array List of pseudo menu rows keyed by synthetic menu_id
 */
function sed_menu_items_from_category($menu_item)
{
	global $sed_cat;

	if (!sed_module_active('page')) {
		return array();
	}

	$cat = isset($menu_item['menu_cat']) ? $menu_item['menu_cat'] : '';
	$show_subcats = !empty($menu_item['menu_cat_subcats']);
	$show_pages = !empty($menu_item['menu_cat_pages']);

	if ($cat === '' || $cat === 'system' || !isset($sed_cat[$cat])) {
		return array();
	}
	if (!$show_subcats && !$show_pages) {
		return array();
	}

	$items = array();
	$pos = 0;

	if ($show_subcats) {
		foreach (sed_page_category_children($cat) as $code => $cdata) {
			$pos++;
			$items['cat_' . $code] = array(
				'menu_id' => 'cat_' . $code,
				'menu_pid' => $menu_item['menu_id'],
				'menu_title' => $cdata['title'],
				'menu_url' => sed_url('page', 'c=' . $code),
				'menu_position' => $pos,
				'menu_visible' => 1,
				'menu_target' => '',
				'menu_cssclass' => '',
				'menu_cat' => '',
				'menu_cat_subcats' => 0,
				'menu_cat_pages' => 0,
			);
		}
	}

	if ($show_pages) {
		foreach (sed_page_category_pages($cat) as $page) {
			$pos++;
			$url = sed_page_build_url($page);

			$items['page_' . $page['page_id']] = array(
				'menu_id' => 'page_' . $page['page_id'],
				'menu_pid' => $menu_item['menu_id'],
				'menu_title' => $page['page_title'],
				'menu_url' => $url,
				'menu_position' => $pos,
				'menu_visible' => 1,
				'menu_target' => '',
				'menu_cssclass' => '',
				'menu_cat' => '',
				'menu_cat_subcats' => 0,
				'menu_cat_pages' => 0,
			);
		}
	}

	return $items;
}

/**
 * Append auto-generated category children to the menu tree.
 *
 * @param array $menu_tree Tree indexed by menu_pid (modified by reference)
 * @param array $menu_row  Flat menu rows indexed by menu_id
 */
function sed_menu_merge_category_children(&$menu_tree, $menu_row)
{
	foreach ($menu_row as $id => $item) {
		if (empty($item['menu_cat'])) {
			continue;
		}

		$auto = sed_menu_items_from_category($item);
		if (count($auto) === 0) {
			continue;
		}

		$maxpos = 0;
		if (isset($menu_tree[$id]) && is_array($menu_tree[$id])) {
			foreach ($menu_tree[$id] as $child) {
				if ((int)$child['menu_position'] > $maxpos) {
					$maxpos = (int)$child['menu_position'];
				}
			}
		} else {
			$menu_tree[$id] = array();
		}

		$pos = $maxpos;
		foreach ($auto as $key => $child) {
			$pos++;
			$child['menu_position'] = $pos;
			$menu_tree[$id][$key] = $child;
		}
	}
}

/**
 * Generate a menu tree
 *
 * @param array $menus Array of menu items
 * @param int $parent_id Parent menu ID
 * @param int $level Current menu level
 * @param bool $only_parent Return only the parent item
 * @param bool $only_childrensonlevel Return only children at the current level
 * @param string $class Additional CSS class for the menu
 * @return string|null HTML menu code or null if the menu is empty
 */
function sed_menu_tree($menus, $parent_id, $level = 0, $only_parent = false, $only_childrensonlevel = false, $class = "", $without_ul = false)
{
	global $sys;

	// Check if the menu exists for the given parent_id
	if (is_array($menus) && isset($menus[$parent_id])) {
		$ul_class = ($level == 0 && !empty($class)) ? " " . $class : "";
		$tree = ($level == 0 && $without_ul) ? "" : "<ul class=\"level-" . $level . $ul_class . "\">";

		if ($only_parent == false) {
			$level++;
			foreach ($menus[$parent_id] as $item) {
				// Skip hidden menu items
				if ($item['menu_visible'] != 1) {
					continue;
				}

				$item['menu_url'] = ($item['menu_url'] == '/') ? $sys['dir_uri'] : $item['menu_url'];
				// Prepare attributes array with data-mid and optional target
				$attributes = array('data-mid' => $item['menu_id']);
				if (!empty($item['menu_target'])) {
					$attributes['target'] = $item['menu_target'];
				}

				// Build li class from menu_cssclass and optionally has-children
				$li_classes = array();
				if (!empty($item['menu_cssclass'])) {
					$li_classes[] = $item['menu_cssclass'];
				}

				if ($only_childrensonlevel) {
					$li_class_attr = empty($li_classes) ? '' : ' class="' . implode(' ', $li_classes) . '"';
					$tree .= "<li" . $li_class_attr . ">" . sed_link($item['menu_url'], $item['menu_title'], $attributes) . "</li>";
				} else {
					// Check for visible children to apply 'has-children' class
					$has_children = false;
					if (isset($menus[$item['menu_id']])) {
						foreach ($menus[$item['menu_id']] as $child) {
							if ($child['menu_visible'] == 1) {
								$has_children = true;
								break;
							}
						}
					}
					if ($has_children) {
						$li_classes[] = 'has-children';
					}
					$li_class_attr = empty($li_classes) ? '' : ' class="' . implode(' ', $li_classes) . '"';
					$tree .= "<li" . $li_class_attr . ">" . sed_link($item['menu_url'], $item['menu_title'], $attributes);
					$tree .= sed_menu_tree($menus, $item['menu_id'], $level, false, false, "");
					$tree .= "</li>";
				}
			}
			// Return null if no visible items remain after filtering
			if ($tree == "<ul class=\"level-" . ($level - 1) . $ul_class . "\">") {
				return null;
			}
		} elseif ($only_parent) {
			$item = $menus[$parent_id];
			// Skip hidden parent item
			if ($item['menu_visible'] != 1) {
				return null;
			}
			// Prepare attributes array with data-mid and optional target
			$attributes = array('data-mid' => $item['menu_id']);
			if (!empty($item['menu_target'])) {
				$attributes['target'] = $item['menu_target'];
			}
			$tree = (!empty($item['menu_url'])) ? sed_link($item['menu_url'], $item['menu_title'], $attributes) : "<span data-mid=\"" . $item['menu_id'] . "\">" . $item['menu_title'] . "</span>";
			return $tree;
		}

		$tree .= "</ul>";
	} else {
		return null;
	}

	return $tree;
}

/**
 * Normalize tree template name.
 *
 * @param string $t
 * @return string 'unicode', 'dash', or 'indent'
 */
function sed_tree_validate_template($t)
{
	if ($t === 'unicode' || $t === 'dash' || $t === 'indent') {
		return $t;
	}

	return 'unicode';
}

/**
 * Returns validated tree display template for select boxes.
 *
 * @return string 'unicode', 'dash', or 'indent'
 */
function sed_tree_get_template()
{
	global $cfg;

	$t = isset($cfg['treetemplate']) ? $cfg['treetemplate'] : 'unicode';

	return sed_tree_validate_template($t);
}

/**
 * Resolve nbsp count per indent level for dash/indent modes.
 *
 * @param string   $template
 * @param int|null $indent_nbsp Explicit override (per call or per-list cfg)
 * @return int
 */
function sed_tree_resolve_indent_nbsp($template, $indent_nbsp = null)
{
	global $cfg;

	if ($indent_nbsp !== null) {
		$n = (int)$indent_nbsp;
		return ($n > 0) ? $n : 2;
	}

	if ($template === 'dash') {
		return 3;
	}

	return isset($cfg['treeindent_nbsp']) ? max(1, (int)$cfg['treeindent_nbsp']) : 2;
}

/**
 * Build nbsp + '-- ' prefix for dash/indent modes.
 *
 * @param int $depth
 * @param int $indent_nbsp Nbsp characters per depth level
 * @return string
 */
function sed_tree_format_prefix_indent($depth, $indent_nbsp)
{
	$unit = str_repeat('&nbsp;', $indent_nbsp);

	return str_repeat($unit, $depth - 1) . '-- ';
}

/**
 * HTML prefix for one hierarchical tree row (select options, admin lists).
 *
 * @param int        $depth
 * @param bool       $is_last
 * @param array      $prefix_continues Per ancestor level: true = draw vertical bar (unicode mode)
 * @param string|null $template        null = $cfg['treetemplate'] (selects); or explicit mode
 * @param int|null   $indent_nbsp      Nbsp per level for dash/indent; null = cfg default for mode
 * @return string
 */
function sed_tree_format_prefix($depth, $is_last, $prefix_continues, $template = null, $indent_nbsp = null)
{
	$depth = (int)$depth;

	if ($depth < 1) {
		return '';
	}

	if ($template === null) {
		$template = sed_tree_get_template();
	} else {
		$template = sed_tree_validate_template($template);
	}

	if ($template === 'dash' || $template === 'indent') {
		$nbsp = sed_tree_resolve_indent_nbsp($template, $indent_nbsp);

		return sed_tree_format_prefix_indent($depth, $nbsp);
	}

	$out = '';
	$pc = is_array($prefix_continues) ? $prefix_continues : array();

	for ($k = 0; $k < $depth - 1; $k++) {
		if (!empty($pc[$k])) {
			$out .= '&#x2502;&nbsp;&nbsp;';
		} else {
			$out .= '&nbsp;&nbsp;&nbsp;&nbsp;';
		}
	}

	$out .= $is_last ? '&#x2514;&#x2500;&nbsp;' : '&#x251C;&#x2500;&nbsp;';

	return $out;
}

/**
 * Flatten a parent-id tree into display order with depth metadata.
 *
 * @param array         $rows
 * @param string        $id_key
 * @param string        $parent_key
 * @param int           $root
 * @param callable|null $sort_callback Optional usort-style callback for sibling rows
 * @return array
 */
function sed_tree_flat_from_parent($rows, $id_key, $parent_key, $root = 0, $sort_callback = null)
{
	$index = array();
	$children = array();

	foreach ($rows as $row) {
		if (!is_array($row) || !isset($row[$id_key])) {
			continue;
		}
		$id = $row[$id_key];
		$index[$id] = $row;
		$pid = isset($row[$parent_key]) ? (int)$row[$parent_key] : 0;
		if (!isset($children[$pid])) {
			$children[$pid] = array();
		}
		$children[$pid][] = $id;
	}

	if ($sort_callback !== null) {
		foreach ($children as $pid => $ids) {
			usort($children[$pid], function ($a, $b) use ($sort_callback, $index) {
				return call_user_func($sort_callback, $index[$a], $index[$b]);
			});
		}
	}

	$result = array();
	$walk = function ($pid, $depth, $prefix_continues) use (&$walk, &$children, &$index, &$result) {
		if (!isset($children[$pid])) {
			return;
		}
		$ids = $children[$pid];
		$count = count($ids);
		foreach ($ids as $i => $id) {
			if (!isset($index[$id])) {
				continue;
			}
			$is_last = ($i === $count - 1);
			$item = $index[$id];
			$item['depth'] = $depth;
			$item['is_last'] = $is_last;
			$item['prefix_continues'] = $prefix_continues;
			$result[] = $item;
			$child_prefix = $prefix_continues;
			$child_prefix[] = !$is_last;
			$walk($id, $depth + 1, $child_prefix);
		}
	};

	$walk($root, 0, array());

	return $result;
}

/**
 * Flatten a dot-path tree (structure_path, fn_path, etc.) with depth metadata.
 *
 * @param array  $rows     Pre-sorted rows
 * @param string $path_key Dot-path field name
 * @return array
 */
function sed_tree_flat_from_dotpath($rows, $path_key)
{
	$children = array();
	$items = array();
	$path_exists = array();

	foreach ($rows as $idx => $row) {
		if (!is_array($row) || !isset($row[$path_key])) {
			continue;
		}
		$path = (string)$row[$path_key];
		$items[$idx] = $row;
		$path_exists[$path] = true;
	}

	foreach ($items as $idx => $row) {
		$path = (string)$row[$path_key];
		$last_dot = mb_strrpos($path, '.');
		$parent = ($last_dot !== false && $last_dot > 0) ? mb_substr($path, 0, $last_dot) : '';
		if ($parent !== '' && !isset($path_exists[$parent])) {
			$parent = '';
		}
		if (!isset($children[$parent])) {
			$children[$parent] = array();
		}
		$children[$parent][] = $idx;
	}

	$result = array();
	$visited_child_paths = array();
	$walk = function ($parent_path, $depth, $prefix_continues) use (&$walk, &$children, &$items, &$visited_child_paths, &$result, $path_key) {
		if (!isset($children[$parent_path])) {
			return;
		}
		$idxs = $children[$parent_path];
		$count = count($idxs);
		foreach ($idxs as $i => $idx) {
			$item = $items[$idx];
			$path = (string)$item[$path_key];
			$is_last = ($i === $count - 1);
			$item['depth'] = $depth;
			$item['is_last'] = $is_last;
			$item['prefix_continues'] = $prefix_continues;
			$result[] = $item;
			if ($path !== '' && !isset($visited_child_paths[$path])) {
				$visited_child_paths[$path] = true;
				$child_prefix = $prefix_continues;
				$child_prefix[] = !$is_last;
				$walk($path, $depth + 1, $child_prefix);
			}
		}
	};

	$walk('', 0, array());

	return $result;
}

/**
 * Build HTML for a hierarchical <select> from flat tree rows.
 *
 * Each item: value, title, depth (or level), is_last, prefix_continues; optional selected flag.
 *
 * @param string $name
 * @param array  $items
 * @param mixed  $selected
 * @param string $extra_html Leading <option> / markup after <select> open
 * @param string $select_attrs Extra attributes on <select> (e.g. onchange)
 * @return string
 */
function sed_selectbox_tree_html($name, $items, $selected, $extra_html = '', $select_attrs = '')
{
	$class_attr = (strpos($select_attrs, 'class=') === false) ? ' class="sed-select"' : '';
	$result = '<select name="' . $name . '"' . $class_attr . $select_attrs . ' size="1">' . $extra_html;

	foreach ($items as $item) {
		if (!is_array($item)) {
			continue;
		}
		$depth = isset($item['depth']) ? (int)$item['depth'] : 0;
		if (isset($item['level'])) {
			$depth = (int)$item['level'];
		}
		$is_last = !empty($item['is_last']);
		$prefix_continues = (isset($item['prefix_continues']) && is_array($item['prefix_continues']))
			? $item['prefix_continues']
			: array();
		$prefix = sed_tree_format_prefix($depth, $is_last, $prefix_continues);
		$title = isset($item['title']) ? $item['title'] : '';
		$value = isset($item['value']) ? $item['value'] : '';
		$sel = '';
		if (!empty($item['selected'])) {
			$sel = ' selected="selected"';
		} elseif ((string)$value === (string)$selected) {
			$sel = ' selected="selected"';
		}
		$result .= '<option value="' . $value . '"' . $sel . '>' . $prefix . sed_cc($title) . '</option>';
	}

	$result .= '</select>';

	return $result;
}

/** 
 * Creates UNIX timestamp out of a date 
 * 
 * @param int $hour Hours 
 * @param int $minute Minutes 
 * @param int $second Seconds 
 * @param int $month Month 
 * @param int $date Day of the month 
 * @param int $year Year 
 * @return int 
 */
function sed_mktime($hour = false, $minute = false, $second = false, $month = false, $date = false, $year = false)
{

	if ($hour === false)  $hour  = Date('G');
	if ($minute === false) $minute = Date('i');
	if ($second === false) $second = Date('s');
	if ($month === false)  $month  = Date('n');
	if ($date === false)  $date  = Date('j');
	if ($year === false)  $year  = Date('Y');

	if ($year >= 1970) return mktime($hour, $minute, $second, $month, $date, $year);

	$m_days = array(31, 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31);
	if ($year % 4 == 0 && ($year % 100 > 0 || $year % 400 == 0)) {
		$m_days[1] = 29;
	}

	$d_year = 1970 - $year;
	$days = 0 - $d_year * 365;
	$days -= floor($d_year / 4);
	$days += floor(($d_year - 70) / 100);
	$days -= floor(($d_year - 370) / 400);

	for ($i = 1; $i < $month; $i++) {
		$days += $m_days[$i - 1];
	}
	$days += $date - 1;

	$stamp = $days * 86400;
	$stamp += $hour * 3600;
	$stamp += $minute * 60;
	$stamp += $second;

	return $stamp;
}

/** 
 * Rename file name uses translit or unique number
 * 
 * @global $sed_translit 
 * @param string $name File name to be rename
 * @param bool $underscore Replace spaces to symbol under score 
 * @return string 
 */
function sed_newname($name, $underscore = TRUE)
{
	global $lang, $sed_translit;

	$newname = mb_substr($name, 0, mb_strrpos($name, "."));
	$ext = mb_strtolower(mb_substr($name, mb_strrpos($name, ".") + 1));
	if (is_array($sed_translit)) {
		$newname = strtr($newname, $sed_translit);
	}
	if ($underscore) {
		$newname = str_replace(' ', '_', $newname);
	}

	$newname = preg_replace('#[^a-zA-Z0-9\-_\.\ \+]#', '', $newname);
	$newname = str_replace('..', '.', $newname);
	if (empty($newname)) {
		$newname = sed_unique();
	}

	return $newname . "." . $ext;
}

/**
 * Renders a number input element
 *
 * @param string $name Input name attribute
 * @param string $value Initial value
 * @param int $min Minimum value
 * @param int $max Maximum value
 * @param float $step Step value
 * @param string $class CSS class for styling
 * @param bool $disabled Disable the input
 * @param array $additionalAttributes Additional HTML attributes
 * @return string HTML representation of the number input
 */
function sed_numberbox($name, $value = '', $min = null, $max = null, $step = null, $class = 'number', $disabled = false, $additionalAttributes = [])
{
	$attributes = [
		'type' => 'number',
		'class' => $class,
		'name' => $name,
		'value' => sed_cc($value)
	];
	if ($min !== null) {
		$attributes['min'] = $min;
	}
	if ($max !== null) {
		$attributes['max'] = $max;
	}
	if ($step !== null) {
		$attributes['step'] = $step;
	}
	if ($disabled) {
		$attributes['disabled'] = 'disabled';
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	return '<input' . sed_attr($attributes) . ' />';
}

/** 
 * Standard SED output filters, adds XSS protection to forms 
 * 
 * @param string $output 
 * @return string 
 */
function sed_outputfilters($output)
{
	global $cfg;

	chdir($_SERVER['DOCUMENT_ROOT']); //fix v173

	/* === Hook === */
	foreach (sed_getextplugins('output') as $pl) {
		include $pl;
	}
	/* ==== */

	if (!defined('SED_DISABLE_XFORM')) {
		$output = str_replace('</FORM>', '</form>', $output);
		$output = str_replace('</form>', sed_xp() . '</form>', $output);
	}

	return ($output);
}

/** 
 * Creating page navigation bar 
 * 
 * @param string $url Basic URL 
 * @param int $current Current page number 
 * @param int $entries Total rows 
 * @param int $perpage Rows per page 
 * @param string $characters It is symbol for parametre which transfer pagination 
 * @return string 
 */
function sed_pagination($url, $current, $entries, $perpage, $characters = 'd')
{
	global $cfg;

	if ($entries <= $perpage) {
		return ("");
	}

	$address = $url . ((mb_strpos($url, '?') !== false) ? '&amp;' : '?') . $characters . '=';

	$totalpages = ceil($entries / $perpage);
	$currentpage = floor($current / $perpage) + 1;
	$each_side = 3;
	$cur_left = $currentpage - $each_side;
	if ($cur_left < 1) $cur_left = 1;
	$cur_right = $currentpage + $each_side;
	if ($cur_right > $totalpages) $cur_right = $totalpages;

	$i = 1;
	$n = 0;
	$res = '';

	while ($i < $cur_left) {
		$k = ($i - 1) * $perpage;
		$res .= sprintf($cfg['pagination'], sed_link((($k == 0) ? $url : $address . $k),  $i, array('class' => 'page-link')));
		$i *= ($n % 2) ? 2 : 5;
		$n++;
	}
	for ($j = $cur_left; $j <= $cur_right; $j++) {
		$k = ($j - 1) * $perpage;
		if (($j == $currentpage) && ($j != $totalpages)) {
			$res .= sprintf($cfg['pagination_cur'], ($j));
		} elseif ($j != $totalpages) {
			$res .= sprintf($cfg['pagination'], sed_link((($k == 0) ? $url : $address . $k),  $j, array('class' => 'page-link')));
		}
	}
	while ($i <= $cur_right) {
		$i *= ($n % 2) ? 2 : 5;
		$n++;
	}
	while ($i < $totalpages) {
		$k = ($i - 1) * $perpage;
		$res .= sprintf($cfg['pagination'], sed_link((($k == 0) ? $url : $address . $k),  $i, array('class' => 'page-link')));
		$i *= ($n % 2) ? 5 : 2;
		$n++;
	}
	$k = ($totalpages - 1) * $perpage;
	if ($currentpage == $totalpages) {
		$res .= sprintf($cfg['pagination_cur'], ($totalpages));
	} else {
		$res .= sprintf($cfg['pagination'], sed_link((($k == 0) ? $url : $address . $k),  $totalpages, array('class' => 'page-link')));
	}
	return ($res);
}

/** 
 * Creating page navigation previous/next buttons 
 * 
 * @param string $url Basic URL 
 * @param int $current Current page number 
 * @param int $entries Total rows 
 * @param int $perpage Rows per page 
 * @param bool $res_array Return results as array 
 * @param string $characters It is symbol for parametre which transfer pagination 
 * @return mixed 
 */
function sed_pagination_pn($url, $current, $entries, $perpage, $res_array = FALSE, $characters = 'd')
{
	global $L, $cfg;

	$address = $url . ((mb_strpos($url, '?') !== false) ? '&amp;' : '?') . $characters . '=';
	$res_r = '';
	$res_l = '';

	if ($current > 0) {
		$prevpage = $current - $perpage;
		if ($prevpage < 0 || $prevpage == 0) {
			$address_prev = $url;
		} else {
			$address_prev = $address . $prevpage;
		}
		$res_l = sed_link($address_prev, $cfg['pagination_arrowleft'] . " " . $L['Previous'], array('class' => 'page-link page-prev'));
	}

	if (($current + $perpage) < $entries) {
		$nextpage = $current + $perpage;
		$res_r = sed_link($address . $nextpage,  $L['Next'] . " " . $cfg['pagination_arrowright'], array('class' => 'page-link page-next'));
	}
	if ($res_array) {
		return (array($res_l, $res_r));
	} else {
		return ($res_l . " " . $res_r);
	}
}

/** 
 * Parses text body 
 * 
 * @param string $text Source text 
 * @param bool $parse_bbcodes Enable bbcode parsing 
 * @param bool $parse_smilies Enable emoticons 
 * @param bool $parse_newlines Replace line breaks with <br />   
 * @return string 
 */
function sed_parse($text, $parse_bbcodes = TRUE, $parse_smilies = TRUE, $parse_newlines = TRUE)
{
	return (sed_html($text));
}

/**
 * Renders a range input element
 *
 * @param string $name Input name attribute
 * @param string $value Initial value
 * @param int $min Minimum value
 * @param int $max Maximum value
 * @param float $step Step value
 * @param string $class CSS class for styling
 * @param bool $disabled Disable the input
 * @param array $additionalAttributes Additional HTML attributes
 * @return string HTML representation of the range input
 */
function sed_rangebox($name, $value = '', $min = 0, $max = 100, $step = 1, $class = 'range', $disabled = false, $additionalAttributes = [])
{
	$attributes = [
		'type' => 'range',
		'class' => $class,
		'name' => $name,
		'value' => sed_cc($value),
		'min' => $min,
		'max' => $max,
		'step' => $step
	];
	if ($disabled) {
		$attributes['disabled'] = 'disabled';
	}
	$attributes = array_merge($attributes, $additionalAttributes);

	return '<input' . sed_attr($attributes) . ' />';
}

/** 
 * Reads raw data from file 
 * 
 * @param string $file File path 
 * @return string 
 */
function sed_readraw($file)
{
	if ($fp = @fopen($file, 'r')) {
		$res = fread($fp, 256000);
		@fclose($fp);
	} else {
		$res = "File not found : " . $file;
	}
	return ($res);
}

/** 
 * Displays redirect page.
 * If $msg is provided (admin flash), stores it in session and redirects to $url (URL should not contain msg when using this).
 *
 * @param string $url Target URI
 * @param bool   $base64 Whether URL is base64-encoded
 * @param array  $msg Optional flash: array('msg' => '917', 'num' => 5, 'rc' => 102)
 * @param int    $status HTTP status code (301, 302, 303, 307, etc.). Default 302
 */
function sed_redirect($url, $base64 = false, $msg = array(), $status = 302)
{
	global $cfg, $sys;

	$url = ($base64) ? base64_decode($url) : $url;

	if (!empty($msg) && isset($msg['msg'])) {
		$key = (isset($sys['site_id']) ? $sys['site_id'] : 'default') . '_admin_flash';
		$_SESSION[$key] = array('msg' => $msg['msg']);
		if (isset($msg['num'])) $_SESSION[$key]['num'] = $msg['num'];
		if (isset($msg['rc']))  $_SESSION[$key]['rc']  = $msg['rc'];
	}

	$status = (int)$status;

	if ($cfg['redirmode']) {
		$output = $cfg['doctype'] . "
		<html>
		<head>
		<meta http-equiv=\"content-type\" content=\"text/html; charset=iso-8859-1\" />
		<meta http-equiv=\"refresh\" content=\"0; url=" . $url . "\" />
		<title>Redirecting...</title></head>
		<body>Redirecting to " . sed_link($url, $cfg['mainurl'] . "/") . "
		</body>
		</html>";
		header("Refresh: 0; URL=" . $url, true, $status);
		echo ($output);
		exit;
	} else {
		header("Location: " . $url, true, $status);
		exit;
	}
	return;
}

/**
 * Get and consume admin flash message from session.
 *
 * @return array|false array('msg' => '917', 'num' => ..., 'rc' => ...) or false
 */
function sed_flash_get()
{
	global $sys;
	$key = (isset($sys['site_id']) ? $sys['site_id'] : 'default') . '_admin_flash';
	if (empty($_SESSION[$key])) return false;
	$data = $_SESSION[$key];
	unset($_SESSION[$key]);
	return $data;
}

/** 
 * Renders a dropdown/select box 
 * 
 * @param string|array $check Selected value(s) or array of selected values for multiple select 
 * @param string $name Select box name attribute 
 * @param mixed $values Options available for the select box 
 * @param bool $empty_option Insert first empty option (true or false) 
 * @param bool $key_isvalue Use value & key from array $values, or only value (if false) 
 * @param bool $isMultiple Allow multiple selection in the dropdown (true or false) 
 * @param array $additionalAttributes Additional HTML attributes for the select box 
 * @return string HTML representation of the select box 
 */
function sed_selectbox($check, $name, $values, $empty_option = TRUE, $key_isvalue = TRUE, $isMultiple = FALSE, $additionalAttributes = array(), $disableSedCc = FALSE)
{
	$check = is_array($check) ? array_map(function($v) { return trim((string)$v); }, $check) : trim((string)$check);

	$isArray = is_array($values);
	if (!$isArray) {
		$values = explode(',', $values);
	}

	$selected = 'selected="selected"';
	$first_option = ($empty_option) ? '<option value="" ' . (($check === '') ? $selected : '') . '>---</option>' : '';

	$attributes = array(
		'name' => $name,
		'class' => 'sed-select'
	);
	if ($isMultiple) {
		$attributes['multiple'] = 'multiple';
	}

	if (!empty($additionalAttributes['class'])) {
		$attributes['class'] .= ' ' . $additionalAttributes['class'];
		unset($additionalAttributes['class']);
	}

	$attributes = array_merge($attributes, $additionalAttributes);

	$result = '<select' . sed_attr($attributes) . '>';
	$result .= $first_option;

	foreach ($values as $k => $x) {
		$x = trim((string)$x);
		$v = ($isArray && $key_isvalue) ? $k : $x;
		$selected = ($isMultiple && in_array($v, (array)$check)) ? 'selected="selected"' : ((string)$v === (string)$check ? 'selected="selected"' : '');
		$optionValue = ($disableSedCc) ? $x : sed_cc($x);
		$result .= '<option value="' . $v . '" ' . $selected . '>' . $optionValue . '</option>';
	}

	$result .= '</select>';
	return $result;
}

/* sed_selectbox_categories moved to modules/page/inc/page.functions.php */
/* sed_selectbox_folders moved to modules/pfs/inc/pfs.functions.php */
/* sed_selectbox_forumcat, sed_selectbox_sections, sed_selectbox_forum_parent moved to modules/forums/inc/forums.functions.php */
/* sed_menu_list_with_level, sed_selectbox_menu_parent moved to system/functions.admin.php */

/** 
 * Renders country dropdown 
 * 
 * @param string $check Selected value 
 * @param string $name Dropdown name 
 * @return string 
 */
function sed_selectbox_countries($check, $name)
{
	global $sed_countries;

	$check = (empty($check)) ? '00' : (string)$check;
	$result = "<select name=\"$name\" class=\"sed-select\" size=\"1\">";
	foreach ($sed_countries as $i => $x) {
		$selected = ((string)$i === $check) ? "selected=\"selected\"" : '';
		$result .= "<option value=\"$i\" $selected>" . $x . "</option>";
	}
	$result .= "</select>";

	return ($result);
}

/** 
 * Generates date part dropdown 
 * 
 * @param int $utime Selected timestamp 
 * @param string $mode Display mode: 'short' or complete 
 * @param string $ext Variable name suffix 
 * @return string 
 */
function sed_selectbox_date($utime, $mode, $ext = '')
{
	global $cfg, $L;
	list($s_year, $s_month, $s_day, $s_hour, $s_minute) = explode('-', @date('Y-m-d-H-i', $utime));
	$p_monthes = array();
	$p_monthes[] = array(1, $L['January']);
	$p_monthes[] = array(2, $L['February']);
	$p_monthes[] = array(3, $L['March']);
	$p_monthes[] = array(4, $L['April']);
	$p_monthes[] = array(5, $L['May']);
	$p_monthes[] = array(6, $L['June']);
	$p_monthes[] = array(7, $L['July']);
	$p_monthes[] = array(8, $L['August']);
	$p_monthes[] = array(9, $L['September']);
	$p_monthes[] = array(10, $L['October']);
	$p_monthes[] = array(11, $L['November']);
	$p_monthes[] = array(12, $L['December']);

	$enable_dp = isset($cfg['enable_sed_datepicker']) ? (bool)$cfg['enable_sed_datepicker'] : true;
	$dp_attr = $enable_dp ? ' data-datepicker="true"' : '';
	$sel_class = (!isset($cfg['enable_sed_select']) || !empty($cfg['enable_sed_select'])) ? ' class="sed-select"' : '';

	$result = '<div class="sed-date-group"' . $dp_attr . ' data-mode="' . $mode . '" data-time="' . (int)$utime . '">';
	$result .= '<span class="sed-date-selects">';
	$result .= "<select name=\"ryear" . $ext . "\"" . $sel_class . ">";
	for ($i = 1902; $i < 2030; $i++) {
		$selected = ($i == $s_year) ? "selected=\"selected\"" : '';
		$result .= "<option value=\"$i\" $selected>$i</option>";
	}
	$result .= ($utime == 0) ? "<option value=\"0\" selected=\"selected\">---</option>" : "<option value=\"0\">---</option>";

	$result .= "</select><select name=\"rmonth" . $ext . "\"" . $sel_class . ">";
	reset($p_monthes);
	foreach ($p_monthes as $k => $line) {
		$selected = ($line[0] == $s_month) ? "selected=\"selected\"" : '';
		$result .= "<option value=\"" . $line[0] . "\" $selected>" . $line[1] . "</option>";
	}
	$result .= ($utime == 0) ? "<option value=\"0\" selected=\"selected\">---</option>" : "<option value=\"0\">---</option>";

	$result .= "</select><select name=\"rday" . $ext . "\"" . $sel_class . ">";
	for ($i = 1; $i < 32; $i++) {
		$selected = ($i == $s_day) ? "selected=\"selected\"" : '';
		$result .= "<option value=\"$i\" $selected>$i</option>";
	}
	$result .= ($utime == 0) ? "<option value=\"0\" selected=\"selected\">---</option>" : "<option value=\"0\">---</option>";
	$result .= "</select>";

	if ($mode == 'short') {
		$result .= '</span></div>';
		return ($result);
	}

	$result .= " <select name=\"rhour" . $ext . "\"" . $sel_class . ">";
	for ($i = 0; $i < 24; $i++) {
		$selected = ($i == $s_hour) ? "selected=\"selected\"" : '';
		$result .= "<option value=\"$i\" $selected>" . sprintf("%02d", $i) . "</option>";
	}
	$result .= ($utime == 0) ? "<option value=\"0\" selected=\"selected\">---</option>" : "<option value=\"0\">---</option>";

	$result .= "</select><span class=\"sed-date-separator\">:</span><select name=\"rminute" . $ext . "\"" . $sel_class . ">";
	for ($i = 0; $i < 60; $i = $i + 1) {
		$selected = ($i == $s_minute) ? "selected=\"selected\"" : '';
		$result .= "<option value=\"$i\" $selected>" . sprintf("%02d", $i) . "</option>";
	}
	$result .= ($utime == 0) ? "<option value=\"0\" selected=\"selected\">---</option>" : "<option value=\"0\">---</option>";
	$result .= "</select></span></div>";

	return ($result);
}

/**
 * Renders a standalone datepicker input field
 *
 * @param string $name Name attribute for the input
 * @param int|string $value UNIX timestamp or date string
 * @param string $mode 'date' or 'datetime'
 * @param array $additionalAttributes Additional HTML attributes
 * @return string HTML representation of the datepicker
 */
function sed_datepicker($name, $value = '', $mode = 'date', $additionalAttributes = array())
{
	$val_str = '';
	if (!empty($value)) {
		if (is_numeric($value)) {
			$format = ($mode === 'datetime' || $mode === 'long') ? 'Y-m-d H:i' : 'Y-m-d';
			$val_str = @date($format, (int)$value);
		} else {
			$val_str = (string)$value;
		}
	}

	$attributes = array(
		'type' => 'text',
		'name' => $name,
		'value' => $val_str,
		'class' => 'sed-datepicker text',
		'data-time' => ($mode === 'datetime' || $mode === 'long') ? 'true' : 'false'
	);

	if (!empty($additionalAttributes['class'])) {
		$attributes['class'] .= ' ' . $additionalAttributes['class'];
		unset($additionalAttributes['class']);
	}

	$attributes = array_merge($attributes, $additionalAttributes);

	return '<input' . sed_attr($attributes) . ' />';
}



/** 
 * Generates gender dropdown 
 * 
 * @param string $check Checked gender 
 * @param string $name Input name 
 * @return string 
 */
function sed_selectbox_gender($check, $name)
{
	global $L;

	$genlist = array('U', 'M', 'F');
	$result =  "<select name=\"$name\" class=\"sed-select\" size=\"1\">";
	foreach (array('U', 'M', 'F') as $i) {
		$selected = ($i == $check) ? "selected=\"selected\"" : '';
		$result .= "<option value=\"$i\" $selected>" . $L['Gender_' . $i] . "</option>";
	}
	$result .= "</select>";
	return ($result);
}

/** 
 * Returns group selection dropdown code 
 * 
 * @param string $check Selected value 
 * @param string $name Dropdown name 
 * @param array $skip Hidden groups 
 * @return string 
 */
function sed_selectbox_groups($check, $name, $skip = array(0))
{
	global $sed_groups;

	$res = "<select name=\"$name\" class=\"sed-select\" size=\"1\">";

	foreach ($sed_groups as $k => $i) {
		$selected = ($k == $check) ? "selected=\"selected\"" : '';
		$res .= (in_array($k, $skip)) ? '' : "<option value=\"$k\" $selected>" . $sed_groups[$k]['title'] . "</option>";
	}
	$res .= "</select>";

	return ($res);
}

/** 
 * Returns language selection dropdown 
 * 
 * @param string $check Selected value 
 * @param string $name Dropdown name 
 * @return string 
 */
function sed_selectbox_lang($check, $name)
{
	global $sed_languages_active, $sed_languages, $db_languages;

	if (empty($sed_languages_active) && !empty($db_languages)) {
		$sed_languages_active = array();
		$sql_langs = @sed_sql_query("SELECT * FROM $db_languages WHERE lang_active=1 ORDER BY lang_order ASC, lang_code ASC");
		if ($sql_langs) {
			while ($lrow = sed_sql_fetchassoc($sql_langs)) {
				$sed_languages_active[$lrow['lang_code']] = $lrow;
			}
		}
	}

	if (!empty($sed_languages_active) && is_array($sed_languages_active)) {
		$result = "<select name=\"$name\" class=\"sed-select\" size=\"1\">";
		foreach ($sed_languages_active as $lcode => $ldata) {
			$selected = ($lcode == $check) ? "selected=\"selected\"" : '';
			$title = !empty($ldata['lang_title']) ? $ldata['lang_title'] : (isset($sed_languages[$lcode]) ? $sed_languages[$lcode] : ucfirst($lcode));
			$native = !empty($ldata['lang_native']) ? ' (' . $ldata['lang_native'] . ')' : '';
			$result .= "<option value=\"$lcode\" $selected>" . $title . $native . "</option>";
		}
		$result .= "</select>";
		return $result;
	}

	$lang_path = (defined('SED_ROOT') ? SED_ROOT : '') . '/system/lang/';
	if (!is_dir($lang_path)) {
		return "<select name=\"$name\" class=\"sed-select\" size=\"1\"><option value=\"$check\">$check</option></select>";
	}
	$handle = opendir($lang_path);
	if ($handle === false) {
		return "<select name=\"$name\" class=\"sed-select\" size=\"1\"><option value=\"$check\">$check</option></select>";
	}
	$langlist = array();
	while ($f = readdir($handle)) {
		if ($f[0] != '.') {
			$langlist[] = $f;
		}
	}
	closedir($handle);
	sort($langlist);

	$result = "<select name=\"$name\" class=\"sed-select\" size=\"1\">";
	foreach ($langlist as $i => $x) {
		$selected = ($x == $check) ? "selected=\"selected\"" : '';
		$lng = !empty($sed_languages[$x]) ? $sed_languages[$x] : ucfirst($x);
		$result .= "<option value=\"$x\" $selected>" . $lng . " (" . $x . ")</option>";
	}
	$result .= "</select>";

	return ($result);
}


/** 
 * Returns skin selection dropdown 
 * 
 * @param string $check Selected value 
 * @param string $name Dropdown name 
 * @return string 
 */
function sed_selectbox_skin($check, $name)
{
	$skinlist = array();
	$skins_path = (defined('SED_ROOT') ? SED_ROOT : '') . '/skins/';
	if (is_dir($skins_path)) {
		$handle = opendir($skins_path);
		if ($handle !== false) {
			while ($f = readdir($handle)) {
				if (mb_strpos($f, '.') === FALSE) {
					$skinlist[] = $f;
				}
			}
			closedir($handle);
			sort($skinlist);
		}
	}

	$result = "<select name=\"$name\" class=\"sed-select\" size=\"1\">";
	foreach ($skinlist as $i => $x) {
		$selected = ($x == $check) ? "selected=\"selected\"" : '';
		$skininfo = SED_ROOT . "/skins/" . $x . "/" . $x . ".php";
		if (file_exists($skininfo)) {
			$info = sed_infoget($skininfo);
			$result .= (!empty($info['Error'])) ? "<option value=\"$x\" $selected>" . $x . " (" . $info['Error'] . ")" : "<option value=\"$x\" $selected>" . $info['Name'];
		} else {
			$result .= "<option value=\"$x\" $selected>" . $x;
		}
		$result .= "</option>";
	}
	$result .= "</select>";

	return ($result);
}

/** 
 * Return translate & beautify date
 * 
 * @param int $timestampDate Timestamp date
 * @return string 
 */
function sed_translate_date($timestampDate)
{
	global $sed_months_list;
	$tday = date("d", $timestampDate);
	$tmonths = $sed_months_list[(date('n', $timestampDate))];
	$tyear = date("Y", $timestampDate);
	return $tday . " " . $tmonths . " " . $tyear;
}

/** 
 * Returns skin selection radiobox 
 * 
 * @param string $check Selected value 
 * @param string $name Dropdown name 
 * @return string 
 */
function sed_radiobox_skin($check, $name)
{
	$skinlist = array();
	$skins_path = (defined('SED_ROOT') ? SED_ROOT : '') . '/skins/';
	if (is_dir($skins_path)) {
		$handle = opendir($skins_path);
		if ($handle !== false) {
			while ($f = readdir($handle)) {
				if (mb_strpos($f, '.') === FALSE) {
					$skinlist[] = $f;
				}
			}
			closedir($handle);
			sort($skinlist);
		}
	}
	$result = '';
	foreach ($skinlist as $i => $x) {
		$checked = ($x == $check) ? "checked=\"checked\"" : '';
		$skininfo = SED_ROOT . "/skins/" . $x . "/" . $x . ".php";
		$info = sed_infoget($skininfo);
		$result .= (!empty($info['Error'])) ? $x . " (" . $info['Error'] . ")" : "<table class=\"flat\"><tr><td><img src=\"skins/$x/$x.png\" alt=\"$name\" /></td><td style=\"vertical-align:top;\"><input type=\"radio\" name=\"$name\" value=\"$x\" $checked> <strong>" . $info['Name'] . "</strong><br />&nbsp;<br />Version : " . $info['Version'] . "<br />Updated : " . $info['Updated'] . "<br />Author : " . $info['Author'] . "</td></tr></table>";
	}

	return ($result);
}

/* sed_selectbox_users() moved to modules/users/inc/users.functions.php */

/**
 * Sends standard HTTP headers with response code, content type, smart caching and extra headers
 *
 * @param string $content_type Content-Type MIME (default 'text/html')
 * @param string|int $response_code HTTP response code or Seditio message code (default '200 OK')
 * @param bool|int $cache Cache behavior: FALSE for no-cache (default), TRUE to allow browser cache, INT for max-age seconds
 * @param array|string $extra_headers Extra headers associative array, or string filename for Content-Disposition attachment
 * @param string|bool $charset Custom charset (default auto-detect: UTF-8 for text, none for binary streams, FALSE to disable)
 * @return bool Always returns TRUE
 */
function sed_sendheaders($content_type = 'text/html', $response_code = '200 OK', $cache = false, $extra_headers = array(), $charset = '')
{
	global $cfg, $sys;

	// 1. Determine HTTP status code and text via $cfg['msg_status']
	if (is_numeric($response_code)) {
		$code_int = (int)$response_code;
		$status_str = isset($cfg['msg_status'][$code_int]) ? $cfg['msg_status'][$code_int] : ($code_int . ' Unknown');
	} else {
		$status_str = (string)$response_code;
	}

	$protocol = (isset($_SERVER['SERVER_PROTOCOL']) && !empty($_SERVER['SERVER_PROTOCOL'])) ? $_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.1';
	header($protocol . ' ' . $status_str);

	// 2. Cache headers management
	if ($cache === false || $cache === 0) {
		// Strict no-cache (default, full backwards compatibility)
		header('Expires: Mon, 01 Apr 1974 00:00:00 GMT');
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
		header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
		header('Pragma: no-cache');
	} elseif (is_numeric($cache) && (int)$cache > 0) {
		// Public cache with max-age in seconds
		$max_age = (int)$cache;
		header('Expires: ' . gmdate('D, d M Y H:i:s', time() + $max_age) . ' GMT');
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
		header('Cache-Control: public, max-age=' . $max_age);
	}

	// 3. Smart Content-Type & Charset handling
	$append_charset = '';
	if ($charset === false) {
		$append_charset = '';
	} elseif (!empty($charset)) {
		$append_charset = '; charset=' . $charset;
	} else {
		// Auto-detect: only add charset for text and text-like formats
		$text_types = array('text/', 'application/json', 'application/xml', 'application/javascript', 'application/xhtml+xml', 'application/rss+xml', 'image/svg+xml');
		$is_text = false;
		foreach ($text_types as $prefix) {
			if (strpos($content_type, $prefix) !== false) {
				$is_text = true;
				break;
			}
		}
		if ($is_text) {
			$def_charset = !empty($cfg['charset']) ? $cfg['charset'] : 'UTF-8';
			$append_charset = '; charset=' . $def_charset;
		}
	}

	header('Content-Type: ' . $content_type . $append_charset);

	// 4. Security headers
	header('X-Frame-Options: SAMEORIGIN');
	header('X-Content-Type-Options: nosniff');
	header('Referrer-Policy: strict-origin-when-cross-origin');
	if (!empty($sys['secure'])) {
		header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
	}

	// 5. Extra headers or download attachment filename
	if (is_string($extra_headers) && !empty($extra_headers)) {
		$safe_filename = str_replace(array("\r", "\n", '"'), '', $extra_headers);
		header('Content-Disposition: attachment; filename="' . $safe_filename . '"');
	} elseif (is_array($extra_headers)) {
		foreach ($extra_headers as $h_name => $h_val) {
			if (is_int($h_name)) {
				$clean_h = str_replace(array("\r", "\n"), '', $h_val);
				header($clean_h);
			} else {
				$clean_name = str_replace(array("\r", "\n", ':'), '', $h_name);
				$clean_val = str_replace(array("\r", "\n"), '', $h_val);
				header($clean_name . ': ' . $clean_val);
			}
		}
	}

	return TRUE;
}

/** 
 * Set cookie with optional HttpOnly flag
 *   
 * @param string $name The name of the cookie 
 * @param string $value The value of the cookie 
 * @param int $expire The time the cookie expires in unixtime 
 * @param string $path The path on the server in which the cookie will be available on. 
 * @param string $domain The domain that the cookie is available. 
 * @param bool $secure Indicates that the cookie should only be transmitted over a secure HTTPS connection. When set to TRUE, the cookie will only be set if a secure connection exists. 
 * @param bool $httponly HttpOnly flag 
 * @param string $samesite SameSite attribute: 'Lax', 'Strict', 'None' or empty (defaults to $cfg['cookiesamesite'] or 'Lax')
 * @return bool 
 */
function sed_setcookie($name, $value, $expire = '', $path = '/', $domain = '', $secure = false, $httponly = true, $samesite = '')
{
	global $cfg;

	$samesite = empty($samesite) ? (isset($cfg['cookiesamesite']) ? $cfg['cookiesamesite'] : 'Lax') : $samesite;

	// local domains cookie support
	if (mb_strpos($domain, '.') === FALSE) {
		$domain = '';
	}

	if (!empty($domain)) {
		if (mb_strtolower(mb_substr($domain, 0, 4)) == 'www.') {
			$domain = mb_substr($domain, 4);
		}
		// Add the dot prefix for subdomain support on some browsers
		if (mb_substr($domain, 0, 1) != '.') $domain = '.' . $domain;
	}

	if (PHP_VERSION_ID >= 70300) {
		$options = array(
			'expires' => (int)$expire,
			'path' => $path,
			'domain' => $domain,
			'secure' => (bool)$secure,
			'httponly' => (bool)$httponly,
			'samesite' => $samesite
		);
		return setcookie($name, $value, $options);
	} else {
		$cookie_path = empty($samesite) ? $path : $path . '; SameSite=' . $samesite;
		return setcookie($name, $value, (int)$expire, $cookie_path, $domain, (bool)$secure, (bool)$httponly);
	}
}

/** 
 * Set the session cookie parameters with optional HttpOnly flag and SameSite support
 *   
 * @param int $expire The time the cookie expires in unixtime 
 * @param string $path The path on the server in which the cookie will be available on. 
 * @param string $domain The domain that the cookie is available. 
 * @param bool $secure Indicates that the cookie should only be transmitted over a secure HTTPS connection. When set to TRUE, the cookie will only be set if a secure connection exists. 
 * @param bool $httponly HttpOnly flag 
 * @param string $samesite SameSite attribute: 'Lax', 'Strict', 'None' or empty (defaults to $cfg['cookiesamesite'] or 'Lax')
 * @return bool 
 */
function sed_setcookie_params($expire = 0, $path = '/', $domain = '', $secure = false, $httponly = true, $samesite = '')
{
	global $cfg;

	$samesite = empty($samesite) ? (isset($cfg['cookiesamesite']) ? $cfg['cookiesamesite'] : 'Lax') : $samesite;

	// local domains cookie support
	if (mb_strpos($domain, '.') === FALSE) {
		$domain = '';
	}

	if (!empty($domain)) {
		if (mb_strtolower(mb_substr($domain, 0, 4)) == 'www.') {
			$domain = mb_substr($domain, 4);
		}
		// Add the dot prefix for subdomain support on some browsers
		if (mb_substr($domain, 0, 1) != '.') $domain = '.' . $domain;
	}

	if (PHP_VERSION_ID >= 70300) {
		return session_set_cookie_params(array(
			'lifetime' => (int)$expire,
			'path' => $path,
			'domain' => $domain,
			'secure' => (bool)$secure,
			'httponly' => (bool)$httponly,
			'samesite' => $samesite
		));
	} else {
		$cookie_path = empty($samesite) ? $path : $path . '; SameSite=' . $samesite;
		return session_set_cookie_params((int)$expire, $cookie_path, $domain, (bool)$secure, (bool)$httponly);
	}
}

/** 
 * Set the doctype
 *   
 * @param int $type The number doctype from settings 
 * @return string 
 */
function sed_setdoctype($type)
{
	switch ($type) {
		case '0': // HTML 4.01
			return ("<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.01//EN\" \"http://www.w3.org/TR/html4/strict.dtd\">");
			break;

		case '1': // HTML 4.01 Transitional
			return ("<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.01 Transitional//EN\" \"http://www.w3.org/TR/html4/loose.dtd\">");
			break;

		case '2': // HTML 4.01 Frameset
			return ("<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.01 Frameset//EN\" \"http://www.w3.org/TR/html4/frameset.dtd\">");
			break;

		case '3': // XHTML 1.0 Strict
			return ("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">");
			break;

		case '4': // XHTML 1.0 Transitional
			return ("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
			break;

		case '5': // XHTML 1.0 Frameset
			return ("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Frameset//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-frameset.dtd\">");
			break;

		case '6': // XHTML 1.1
			return ("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.1//EN\" \"http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd\">");
			break;

		case '7': // XHTML 2 
			return ("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 2//EN\" \"http://www.w3.org/TR/xhtml2/DTD/xhtml2.dtd\">");
			break;

		case '8': // HTML 5
			return ("<!DOCTYPE html>");
			break;

		default: // ...
			return ("<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">");
			break;
	}
}

/** 
 * Check and set $_SERVER['HTTP_HOST']
 *   
 * @param string $default_host Default host 
 * @return string 
 */
function sed_set_host($default_host)  // New in 175
{
	if (isset($_SERVER['HTTP_HOST'])) {
		$_SERVER['HTTP_HOST'] = mb_strtolower($_SERVER['HTTP_HOST']);
		if (!preg_match('/^\[?(?:[a-z0-9-:\]_]+\.?)+$/', $_SERVER['HTTP_HOST'])) {
			sed_sendheaders('text/html', 400);
			exit;
		}
	} else {
		$_SERVER['HTTP_HOST'] = $default_host;
	}
	return $_SERVER['HTTP_HOST'];
}

/** 
 * Clears current user action in Shield. 
 * 
 */
function sed_shield_clearaction()
{
	global $db_shield, $usr;

	$sql = sed_sql_query("UPDATE $db_shield SET shield_action='' WHERE shield_ip='" . sed_sql_prep($usr['ip']) . "'");
	return;
}

/** 
 * Anti-hammer protection 
 * 
 * @param int $hammer Hammer rate 
 * @param string $action Action type 
 * @param int $lastseen User last seen timestamp 
 * @return int 
 */
function sed_shield_hammer($hammer, $action, $lastseen)
{
	global $cfg, $sys, $usr;

	if ($action == 'Hammering') {
		sed_shield_protect();
		sed_shield_clearaction();
		sed_stat_inc('totalantihammer');
	}

	if (($sys['now'] - $lastseen) < 4) {
		$hammer++;
		if ($hammer > $cfg['shieldzhammer']) {
			sed_shield_update(180, 'Hammering');
			sed_log('IP banned 3 mins, was hammering', 'sec');
			$hammer = 0;
		}
	} else {
		if ($hammer > 0) {
			$hammer--;
		}
	}
	return ($hammer);
}

/** 
 * Warn user of shield protection 
 * 
 */
function sed_shield_protect()
{
	global $cfg, $sys, $shield_limit, $shield_action;

	if ($cfg['shieldenabled'] && !empty($shield_limit) && $shield_limit > $sys['now']) {
		sed_diefatal('Shield protection activated, please retry in ' . ($shield_limit - $sys['now']) . ' seconds...<br />After this duration, you can refresh the current page to continue.<br />Last action was : ' . $shield_action);
	}
	return;
}

/** 
 * Updates shield state 
 * 
 * @param int $shield_add Hammer 
 * @param string $shield_newaction New action type 
 */
function sed_shield_update($shield_add, $shield_newaction)
{
	global $cfg, $usr, $sys, $db_shield;
	if ($cfg['shieldenabled']) {
		$shield_newlimit = $sys['now'] + floor($shield_add * $cfg['shieldtadjust'] / 100);
		$shield_newaction = sed_sql_prep($shield_newaction);
		$sql = sed_sql_query("INSERT INTO $db_shield (shield_ip, shield_lastseen, shield_hammer, shield_limit, shield_action)
			VALUES ('" . sed_sql_prep($usr['ip']) . "', " . (int)$sys['now'] . ", 0, " . (int)$shield_newlimit . ", '" . $shield_newaction . "')
			ON DUPLICATE KEY UPDATE shield_limit = " . (int)$shield_newlimit . ", shield_action = '" . $shield_newaction . "'");
	}
	return;
}

/**
 * Returns path to lang file for plugin or module.
 * Tries {code}.{lang}.lang.php, then {code}.en.lang.php as fallback.
 *
 * @param string $code Plugin or module code (thanks, comments, pm, page, etc.)
 * @param string $type 'plugin' | 'module'
 * @param string|null $lang Lang code; if null uses $usr['lang'] or $cfg['defaultlang']
 * @return string Full path to file, or empty string if not found
 */
function sed_langfile($code, $type = 'plugin', $lang = null)
{
	global $cfg, $usr;

	$code = preg_replace('/[^a-z0-9_]/i', '', $code);
	if ($code === '') {
		return '';
	}

	if ($lang === null) {
		$lang = isset($usr['lang']) ? $usr['lang'] : null;
	}
	if ($lang === null) {
		$lang = isset($cfg['defaultlang']) ? $cfg['defaultlang'] : 'en';
	}
	$lang = preg_replace('/[^a-z0-9_-]/i', '', $lang);

	if ($type === 'module') {
		$base = SED_ROOT . '/modules/' . $code . '/lang/' . $code;
	} else {
		$base = SED_ROOT . '/plugins/' . $code . '/lang/' . $code;
	}

	$target_file = '';
	$path = $base . '.' . $lang . '.lang.php';
	if (file_exists($path)) {
		$target_file = $path;
	} else {
		$path_en = $base . '.en.lang.php';
		if (file_exists($path_en)) {
			$target_file = $path_en;
		}
	}

	if ($target_file === '') {
		return '';
	}

	// If compiled language cache is loaded, check if the file participates in translations DB/cache
	if (!empty($cfg['lang_cache_compiled'])) {
		$info = sed_infoget($target_file, 'SED');
		if (!empty($info['Translations']) && ($info['Translations'] == '1' || strtolower($info['Translations']) === 'true')) {
			return '';
		}
	}

	return $target_file;
}

/** 
 * Returns skin file path 
 * 
 * @param mixed $base Item name (string), or base names (array) 
 * @return string 
 */
function sed_skinfile($base, $plugskin = false, $adminskin = false)
{
	global $usr, $cfg;

	$base = (is_string($base) && mb_strpos($base, '.') !== false) ? explode('.', $base) : $base;
	$bname = is_array($base) ? $base[0] : $base;

	if ($plugskin) {
		$scan_prefix[] = SED_ROOT . '/skins/' . $usr['skin'] . '/';
		$scan_prefix[] = SED_ROOT . '/skins/' . $usr['skin'] . '/plugin.standalone.';
		$scan_prefix[] = SED_ROOT . '/skins/' . $usr['skin'] . '/plugins/';
		$scan_prefix[] = SED_ROOT . '/plugins/' . $bname . '/tpl/';
		$scan_prefix[] = SED_ROOT . '/plugins/' . $bname . '/';
		if ($usr['skin'] != $cfg['defaultskin']) {
			$scan_prefix[] = SED_ROOT . '/skins/' . $cfg['defaultskin'] . '/';
			$scan_prefix[] = SED_ROOT . '/skins/' . $cfg['defaultskin'] . '/plugin.standalone.';
			$scan_prefix[] = SED_ROOT . '/skins/' . $cfg['defaultskin'] . '/plugins/';
		}
	}

	if ($adminskin) {
		$scan_prefix[] = SED_ROOT . '/system/adminskin/' . $cfg['adminskin'] . '/';
		if ($plugskin) {
			$scan_prefix[] = SED_ROOT . '/system/adminskin/' . $cfg['adminskin'] . '/plugins/';
		}
	}

	if (!$plugskin) {
		$scan_prefix[] = SED_ROOT . '/skins/' . $usr['skin'] . '/';
		if ($usr['skin'] != $cfg['defaultskin']) {
			$scan_prefix[] = SED_ROOT . '/skins/' . $cfg['defaultskin'] . '/';
		}
	}

	/* Module tpl fallback: if the base name matches a module, add its tpl/ dir */
	if (is_dir(SED_ROOT . '/modules/' . $bname . '/tpl/')) {
		$scan_prefix[] = SED_ROOT . '/modules/' . $bname . '/tpl/';
	}
	/* page.print, page.alias, pfs.edit etc.: compound names -> modules/{firstpart}/tpl/ */
	$dot = mb_strpos($bname, '.');
	if ($dot !== false) {
		$mod_from_compound = mb_substr($bname, 0, $dot);
		if (is_dir(SED_ROOT . '/modules/' . $mod_from_compound . '/tpl/')) {
			$scan_prefix[] = SED_ROOT . '/modules/' . $mod_from_compound . '/tpl/';
		}
	}
	/* List skin fallback: list was merged into page module, so list.tpl etc. live in modules/page/tpl/ */
	if ($bname === 'list' && is_dir(SED_ROOT . '/modules/page/tpl/')) {
		$scan_prefix[] = SED_ROOT . '/modules/page/tpl/';
	}
	/* Admin skin fallback for modules: admin.{module} -> modules/{module}/tpl/ */
	/* Admin skin fallback for plugins: admin.{plugin} -> plugins/{plugin}/tpl/ */
	if ($adminskin && is_array($base) && count($base) >= 2) {
		$adm_name = $base[1];
		if (is_dir(SED_ROOT . '/modules/' . $adm_name . '/tpl/')) {
			$scan_prefix[] = SED_ROOT . '/modules/' . $adm_name . '/tpl/';
		}
		if (is_dir(SED_ROOT . '/plugins/' . $adm_name . '/tpl/')) {
			$scan_prefix[] = SED_ROOT . '/plugins/' . $adm_name . '/tpl/';
		}
	}

	if (is_array($base)) {
		$base_depth = count($base);
		for ($i = $base_depth; $i > 0; $i--) {
			$levels = array_slice($base, 0, $i);
			$skinfile = implode('.', $levels) . '.tpl';
			foreach ($scan_prefix as $pfx) {
				if (file_exists($pfx . $skinfile)) {
					return $pfx . $skinfile;
				}
			}
		}
	} else {
		foreach ($scan_prefix as $pfx) {
			if (file_exists($pfx . $base . '.tpl')) {
				return $pfx . $base . '.tpl';
			}
		}
	}
	return "";
}

/**
 * Builds relative template path for display.
 *
 * @param string $path Full path
 * @param array $prefixes Prefixes to strip
 * @return string
 */
function sed_tpl_relpath($path, $prefixes)
{
	$path = str_replace('\\', '/', (string)$path);

	if (!is_array($prefixes)) {
		$prefixes = array((string)$prefixes);
	}

	$normalized = array();
	foreach ($prefixes as $prefix) {
		$normalized[] = str_replace('\\', '/', (string)$prefix);
	}

	return str_replace($normalized, '', $path);
}

/** 
 * Parses smilies in text 
 * 
 * @param string $res Source text 
 * @return string 
 */
function sed_smilies($res)
{
	global $sed_smilies;

	if (is_array($sed_smilies)) {
		foreach ($sed_smilies as $k => $v) {
			$res = str_replace($v['smilie_code'], "<img src=\"" . $v['smilie_image'] . "\" alt=\"\" />", $res);
		}
	}
	return ($res);
}

/** 
 * Gets XSS protection code 
 * 
 * @return string 
 */
function sed_sourcekey()
{
	global $usr;

	$sourcekey = mb_strtoupper(mb_substr($usr['sourcekey'], 0, 6));
	$result = ($usr['id'] > 0) ? $sourcekey : 'GUEST_' . $sourcekey;
	return ($result);
}

/** 
 * Creates new stats parameter 
 * 
 * @param string $name Parameter name 
 */
function sed_stat_create($name, $value = 1)
{
	global $db_stats;

	$sql = sed_sql_query("INSERT INTO $db_stats (stat_name, stat_value) VALUES ('" . sed_sql_prep($name) . "', '" . sed_sql_prep($value) . "')");
	return;
}

/** 
 * Returns statistics parameter 
 * 
 * @param string $name Parameter name 
 * @return int 
 */
function sed_stat_get($name)
{
	global $db_stats;

	$sql = sed_sql_query("SELECT stat_value FROM $db_stats where stat_name='$name' LIMIT 1");
	$result = (sed_sql_numrows($sql) > 0) ? sed_sql_result($sql, 0, 'stat_value') : FALSE;
	return ($result);
}

/** 
 * Increments stats 
 * 
 * @param string $name Parameter name 
 */
function sed_stat_inc($name)
{
	global $db_stats;

	$sql = sed_sql_query("UPDATE $db_stats SET stat_value=stat_value+1 WHERE stat_name='$name'");
	return;
}

/** 
 * Set stats 
 * 
 * @param string $name Parameter name
 * @param string $value Parameter value  
 */
function sed_stat_set($name, $value)
{
	global $db_stats;

	$sql = sed_sql_query("UPDATE $db_stats SET stat_value='$value' WHERE stat_name='$name'");
	return;
}

/**
 * Apply schema patches for version upgrades.
 * Called early in common.php, before modules/plugins loading.
 * Patches are stored in system/upgrade/patch/ as patch_{FROM}_{TO}_{NN}.php
 * and tracked in sed_stats to run only once.
 */
function sed_apply_patches()
{
	global $cfg;

	if (empty($cfg['patchmode'])) {
		return;
	}

	$patch_dir = SED_ROOT . '/system/upgrade/patch';
	if (!is_dir($patch_dir)) {
		return;
	}

	$sql_version = (int)sed_stat_get('version');
	if (!$sql_version) {
		return;
	}
	$code_version = (int)$cfg['version'];

	/* Skip when DB is already at or ahead of code version (no patches needed) */
	if ($sql_version >= $code_version) {
		return;
	}

	$files = glob($patch_dir . '/patch_*.php');
	if (empty($files)) {
		return;
	}
	sort($files);

	foreach ($files as $file) {
		$basename = basename($file, '.php');
		if (!preg_match('/^patch_(\d+)_(\d+)_(\d+)$/', $basename, $m)) {
			continue;
		}
		$from = (int)$m[1];
		$to = (int)$m[2];

		if ($sql_version != $from || $code_version < $to) {
			continue;
		}

		$stat_key = $basename;
		if (sed_stat_get($stat_key)) {
			continue;
		}

		include($file);

		sed_stat_create($stat_key, '1');
		sed_cache_clearall();  /* Clear stale cache (sed_modules, sed_plugins) after schema change */
	}
}

/** 
 * Returns substring position in file 
 * 
 * @param string $file File path 
 * @param string $str Needle 
 * @param int $maxsize Search limit 
 * @return int 
 */
function sed_stringinfile($file, $str, $maxsize = 32768)
{
	if ($fp = @fopen($file, 'r')) {
		$data = fread($fp, $maxsize);
		$pos = mb_strpos($data, $str);
		$result = ($pos === FALSE) ? FALSE : TRUE;
		fclose($fp);
	} else {
		$result = FALSE;
		sed_log('sed_stringinfile: unable to open file: ' . $file . (file_exists($file) ? ' (exists, check permissions)' : ' (file not found)'), 'sys');
	}
	return ($result);
}

/** 
 * Returns a String afterbeing processed by a sprintf mask for titles 
 * 
 * @param string $mask maskname or actual mask 
 * @param array $tags Tag Masks 
 * @param array $data title options 
 * @return string 
 */
function sed_title($mask, $tags, $data)
{
	global $cfg;

	$mask = (empty($cfg[$mask])) ? '{MAINTITLE} - {TITLE}' : $cfg[$mask];

	$mask = str_replace($tags[0], $tags[1], $mask);

	$cnt = count($data);
	for ($i = 0; $i < $cnt; $i++) {
		$data_val = is_null($data[$i]) ? '' : $data[$i];
		$data[$i] = htmlspecialchars($data_val, ENT_COMPAT, 'UTF-8', false);
	}
	$title = vsprintf($mask, $data);
	return $title;
}

/** 
 * Generates random string 
 * 
 * @param int $l Length 
 * @return string 
 */
function sed_unique($l = 16)
{
	return (substr(md5(uniqid(mt_rand(), true)), 0, $l));
}

/** 
 * Splits a query string into keys and values array. In comparison with built-in 
 * parse_str() function, this doesn't apply addslashes and urldecode to parameters 
 * and does not support arrays and complex parameters. 
 * 
 * @param string $str Query string 
 * @return array 
 */
function sed_parse_str($str)
{
	$res = array();
	foreach (explode('&', $str) as $item) {
		if ($item !== '') {
			$parts = explode('=', $item, 2);
			$key = $parts[0];
			$val = isset($parts[1]) ? $parts[1] : '';
			$res[$key] = $val;
		}
	}
	return $res;
}

/** 
 * Putting a string without empty parameters. 
 * 
 * @param array $params Params 
 * @return string 
 */
function sed_build_str($params)
{
	$res = array();
	foreach ($params as $key => $val) {
		$res[] = $key . "=" . $val;
	}
	return implode("&", $res);
}

/** 
 * Check and cut off empty parameters 
 * 
 * @param array $params Params 
 * @return array 
 */
function sed_check_params($params)
{
	$res = array();
	foreach ($params as $key => $val) {
		if ($val !== '' && $val !== null && $val !== false) {
			$res[$key] = $val;
		}
	}
	return $res;
}

/** 
 * Debug var
 * 
 * @param mixed $v Array or Object
 * @param string $mode Mode: 'print_r' for array use print_r() OR object and other use var_dump()    
 * @return string 
 */
function sed_vardump($v, $mode = '')
{
	ob_start();
	unset($v['devmode'], $v['auth_log']);
	if ($mode == 'print_r') print_r($v);
	else var_dump($v);
	$res = "<pre style=\"white-space:pre-wrap; word-wrap: break-word;\">" . htmlspecialchars(ob_get_clean(), ENT_QUOTES) . "</pre>";
	return $res;
}

/* sed_get_pagepath, sed_get_listpath moved to modules/page/inc/page.functions.php */

/**
 * Get section name for URL translation
 */
function sed_get_section(&$args, &$section)
{
	return $section;
}

/**
 * Transforms parameters into URL by following user-defined rules in $sed_urltrans
 *
 * @param string $section Site area or script name
 * @param mixed $params URL parameters as array or parameter string
 * @param string $anchor URL postfix, e.g., anchor
 * @param bool $header Set this TRUE if the URL will be used in HTTP header rather than body output
 * @param bool $enableamp Set this TRUE to disable the replacement of & with &amp;
 * @return string
 */
function sed_url($section, $params = '', $anchor = '', $header = false, $enableamp = true)
{
	global $cfg, $sys, $sed_urltrans, $sed_cat;

	// Remove trailing '&' from params string (fixes issues in PFS)
	$params = preg_replace('/&$/', '', $params);
	// Set default URL rewrite rule
	$url = $sed_urltrans['*'][0]['rewrite'];
	// Convert params to array if passed as string
	$params = is_array($params) ? $params : sed_parse_str($params);
	// Remove empty parameters from the array
	$args = sed_check_params($params);

	// Check if SEO-friendly URLs are enabled
	if ($cfg['sefurls']) {
		$rule = array();
		// If rules exist for the specified section
		if (!empty($sed_urltrans[$section])) {
			// Iterate through each rule in the section
			foreach ($sed_urltrans[$section] as $rule) {
				$matched = true; // Assume the rule matches by default
				// Parse rule parameters into an array
				$rule['params'] = sed_parse_str($rule['params']);
				// Check if all required parameters match
				foreach ($rule['params'] as $key => $val) {
					if (
						!array_key_exists($key, $args)
						|| $args[$key] === ''
						|| $args[$key] === null
						|| ($val != '*' && $args[$key] != $val)
					) {
						$matched = false;
						break;
					}
				}
				// If the rule matches, use its rewrite template
				if ($matched) {
					$url = $rule['rewrite'];
					break;
				}
			}
		}
	}

	// Find and process all {placeholders} in the rewrite template
	if (preg_match_all('#\{(.+?)\}#', $url, $matches, PREG_SET_ORDER)) {
		foreach ($matches as $m) {
			$match = $m[1];
			// Handle new syntax: {param|callback}
			if (preg_match('/^(.+?)\|(.+)$/', $match, $pipe_match)) {
				$param = $pipe_match[1]; // Parameter name (e.g., 'al')
				$callback = $pipe_match[2]; // Callback function name (e.g., 'sed_get_forums_urltrans')
				// If the callback exists and the parameter is set, call the callback
				if (function_exists($callback) && isset($args[$param])) {
					$result = $callback($args, $section);
					$url = str_replace($m[0], $result, $url);
					// Remove the processed parameter from args
					unset($args[$param]);
				} else {
					// Replace with empty string if callback or param is missing
					$url = str_replace($m[0], '', $url);
				}
			}
			// Handle new syntax: {callback(param)}
			elseif (preg_match('/^(.+)\((.+)\)$/', $match, $func_match)) {
				$callback = $func_match[1]; // Callback function name
				$param = $func_match[2]; // Parameter name
				// If the callback exists and the parameter is set, call the callback
				if (function_exists($callback) && isset($args[$param])) {
					$result = $callback($args, $section);
					$url = str_replace($m[0], $result, $url);
					// Remove the processed parameter from args
					unset($args[$param]);
				} else {
					// Replace with empty string if callback or param is missing
					$url = str_replace($m[0], '', $url);
				}
			}
			// Handle old syntax: callback without parameters {callback()}
			elseif ($p = mb_strpos($match, '(')) {
				$callback = mb_substr($match, 0, $p); // Extract callback name
				if (function_exists($callback)) {
					$url = str_replace($m[0], $callback($args, $section), $url);
				} else {
					// Replace with empty string if callback is missing
					$url = str_replace($m[0], '', $url);
				}
			}
			// Handle simple variable replacement: {var}
			else {
				$var = $match; // Variable name
				if (isset($args[$var])) {
					$url = str_replace($m[0], urlencode($args[$var]), $url);
					// Remove the processed parameter from args
					unset($args[$var]);
				} else {
					// Replace with empty string if variable is missing
					$url = str_replace($m[0], '', $url);
				}
			}
		}
	}

	// Append any remaining parameters as a query string
	if (!empty($args)) {
		$qs = (strpos($url, '?') !== false) ? '&' : '?'; // Use & if URL already has query string
		foreach ($args as $key => $val) {
			if (isset($rule['params'][$key])) {
				if ($rule['params'][$key] != $val) {
					$qs .= $key . '=' . urlencode($val) . '&';
				}
			} else {
				$qs .= $key . '=' . urlencode($val) . '&';
			}
		}
		// Remove trailing '&' from query string
		$qs = mb_substr($qs, 0, -1);
		$url .= $qs;
	}

	// Replace '&' with '&' unless used in header or enableamp is false
	$url = ($header || ($enableamp == false)) ? $url : str_replace('&', '&amp;', $url);
	// Add absolute path if required
	$path = ($header || (isset($cfg['absurls']) && $cfg['absurls'] && $enableamp)) ? $sys['abs_url'] : '';
	// Clean up multiple slashes and append anchor
	$result_url = preg_replace('~(^|[^:])//+~', '\\1/', $path . $url . $anchor);
	return $result_url;
}

/** 
 * Redirect on SEFUrls (The function is in the status of revision)
 * 
 */
function sed_sefurlredirect()
{
	global $sys, $db_pages;

	if ($findphp = mb_strpos($sys['request_uri'], '.php')) {
		$params = $_SERVER['QUERY_STRING'];
		$params_arr = sed_parse_str($params);

		$section = mb_substr($sys['request_uri'], 1, $findphp - 1);
		$pos_sl = mb_strrpos($section, "/");

		if ($pos_sl > 1) {
			$section = mb_substr($section, $pos_sl + 1);
		}

		if ($section == 'list' && isset($params_arr['c'])) {
			$sys['catcode'] = $params_arr['c'];
			$section = 'page';
		}
		if ($section == 'page') {
			if (isset($params_arr['c'])) {
				$sys['catcode'] = $params_arr['c'];
			} elseif (isset($params_arr['al']) && !empty($params_arr['al'])) {
				$pal = sed_import($params_arr['al'], 'D', 'ALP');
				$sql = sed_sql_query("SELECT page_cat FROM $db_pages WHERE page_alias='$pal' LIMIT 1");
				$pag = sed_sql_fetchassoc($sql);
				$sys['catcode'] = $pag['page_cat'];
			} elseif (isset($params_arr['id']) && !empty($params_arr['id'])) {
				$pid = sed_import($params_arr['id'], 'D', 'ALP');
				$sql = sed_sql_query("SELECT page_cat FROM $db_pages WHERE page_id='$pid'");
				$pag = sed_sql_fetchassoc($sql);
				$sys['catcode'] = $pag['page_cat'];
			}
		}
		$redirect301 = sed_url($section, $params, "", true);

		sed_sendheaders('text/html', 301, false, array('Location' => $redirect301));
		exit;
	}
}

/** 
 * Replace all spaces on separator
 * 
 * @param string $text Data text 
 * @param bool $separator Separator
 * @return string   
 */
function sed_replacespace($text, $separator = '_')
{
	if ($text === null || $text === '') {
		return '';
	}
	$text = preg_replace('|\s+|', $separator, (string)$text);
	return ($text);
}

/* sed_userinfo() moved to modules/users/inc/users.functions.php */

/* sed_userisonline() moved to modules/users/inc/users.functions.php */

/** 
 * Check valid base64 string
 * 
 * @param string $string Text encode base64
 * @return bool 
 */
function sed_valid_base64($s)
{
	if ($s === null || $s === '') {
		return false;
	}
	// Check if there are valid base64 characters
	if (!preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $s)) return false;

	// Decode the string in strict mode and check the results
	$decoded = base64_decode($s, true);
	if (false === $decoded) return false;

	// if string returned contains not printable chars
	if (0 < preg_match('/((?![[:graph:]])(?!\s)(?!\p{L}))./', $decoded, $matched)) return false;

	// Encode the string again
	if (base64_encode($decoded) != $s) return false;

	return true;
}

/** 
 * Wraps text 
 * 
 * @param string $str Source text 
 * @param int $wrap Wrapping boundary 
 * @return string 
 */
function sed_wraptext($str, $wrap = 128)
{
	if (!empty($str)) {
		$str = preg_replace("/([^\n\r ?&\.\/<>\"\\-]{80})/i", " \\1\n", $str);
	}
	return ($str);
}

/** 
 * Returns XSS protection variable for GET URLs 
 * 
 * @return unknown 
 */
function sed_xg()
{
	return ('x=' . sed_sourcekey());
}

/** 
 * Returns XSS protection field for POST forms 
 * 
 * @return string 
 */
function sed_xp()
{
	return ("<div><input type=\"hidden\" id=\"x\" name=\"x\" value=\"" . sed_sourcekey() . "\" /></div>");
}

/* ============== EXTRA FIELD FUNCTION =============== */

/** 
 * Get extra field for table 
 * 
 * @param string $sql_table SQL Table name
 * @return array 
 */
function sed_extrafield_get($sql_table)
{
	global $sed_dic, $cfg;
	$res = array();
	if (!empty($sed_dic)) {
		foreach ($sed_dic as $key => $row) {
			if (empty($row['extra_location'])) {
				continue;
			}
			if ($row['extra_location'] == $sql_table) {
				$res[$key] = $row;
			}
		}
	}
	return $res;
}

/** 
 * Build vars if data is ARRAY? convert to type TXT 
 * 
 * @param array $data Array 
 * @return array 
 */
function sed_array_buildvars($data)
{
	$res = array();
	foreach ($data as $k => $v) {
		$res[] = sed_import($v, 'D', 'TXT');
	}
	return $res;
}


/** 
 * Build extra field variable 
 * 
 * @param array $extrafields Extra fields array
 * @param string $var_prefix Variable prefix in POST (e.g. 'ruser', 'rpage')
 * @param string $table_prefix Table prefix (e.g. 'user', 'page')
 * @return array Processed extra fields values or null for unsubmitted fields
 */
function sed_extrafield_buildvar($extrafields, $var_prefix, $table_prefix)
{
	$res = array();
	if (count($extrafields) > 0) {
		foreach ($extrafields as $row) {
			$post_name = $var_prefix . $row['code'];
			$present_name = $post_name . '_present';
			$field_key = $table_prefix . '_' . $row['code'];

			if (isset($_POST[$post_name])) {
				$import = sed_import($post_name, 'P', $row['vartype']);
				$import = (is_array($import)) ? implode(',', sed_array_buildvars($import)) : $import;
				$res[$field_key] = $import;
			} elseif (isset($_POST[$present_name])) {
				// Form field was present (e.g. multi-checkbox or multi-select), but no options selected
				$res[$field_key] = '';
			} else {
				// Field was not submitted in the form
				$res[$field_key] = null;
			}
		}
	}
	return $res;
}

/**
 * Add an extra field to a database table — extended version with support for advanced MySQL types
 *
 * Creates a new column for the extrafield. Fully backward compatible with old 4-parameter calls.
 *
 * @param string $sql_table       Table name (without sed_ prefix, e.g. 'pages', 'users')
 * @param string $name            Unique field code (dic_code)
 * @param string $type            Field type (case-insensitive):
 *                                varchar, text, mediumtext, longtext,
 *                                int, tinyint, bigint, boolean,
 *                                decimal/numeric, date, datetime, timestamp
 * @param mixed  $size            Size parameter (default 255):
 *                                - integer for length (VARCHAR, INT, BIGINT, etc.)
 *                                - string like '10,2' for DECIMAL(10,2)
 *                                - ignored for TEXT types, DATE, etc.
 * @param mixed  $default         Default value ('' by default for backward compatibility)
 *                                - '' → legacy behavior ('' for strings, 0 for numbers)
 *                                - any value → explicit DEFAULT
 *                                - null → no DEFAULT clause
 * @param bool   $allow_null      Allow NULL values (false = NOT NULL by default)
 * @param string $extra           Optional additional SQL modifiers (e.g. 'UNSIGNED', 'ON UPDATE CURRENT_TIMESTAMP')
 *
 * @return bool                   True on success, false on failure
 */
function sed_extrafield_add($sql_table, $name, $type, $size = 255, $default = '', $allow_null = false, $extra = '')
{
	global $db_dic, $cfg;

	$table_prefix = $cfg['sqldbprefix'];
	$type = strtolower($type);

	if (!preg_match('/^[a-zA-Z0-9_]+$/', $name) || !preg_match('/^[a-zA-Z0-9_]+$/', $sql_table)) {
		return false;
	}

	/* === Checks: already exists === */
	$res = sed_sql_query("SELECT dic_code FROM $db_dic WHERE dic_extra_location = '" . sed_sql_prep($sql_table) . "'");
	while ($row = sed_sql_fetchassoc($res)) {
		if ($row['dic_code'] === $name) {
			return false;
		}
	}

	if (sed_sql_numrows(sed_sql_query("SHOW COLUMNS FROM " . $table_prefix . $sql_table . " LIKE '%\_" . sed_sql_prep($name) . "'")) > 0) {
		return false;
	}

	/* === Column prefix === */
	$res = sed_sql_query("SELECT * FROM " . $table_prefix . $sql_table . " LIMIT 1");
	if (sed_sql_numrows($res) == 0) {
		return false;
	}

	$column_prefix = '';
	$i = 0;
	while ($i < sed_sql_numfields($res)) {
		$field = sed_sql_fetchfield($res, $i);
		if ($i === 0) {
			$column_prefix = substr($field->name, 0, strpos($field->name, "_"));
		}
		if (preg_match('#.*?_' . preg_quote($name) . '$#', $field->name)) {
			return false;
		}
		$i++;
	}

	$normalized_size = 0;

	switch ($type) {
		case 'varchar':
			$normalized_size = ((int)$size > 0) ? (int)$size : 255;
			$sqltype = 'VARCHAR(' . max(1, $normalized_size) . ')';
			break;

		case 'text':
			$sqltype = 'TEXT';
			break;

		case 'mediumtext':
			$sqltype = 'MEDIUMTEXT';
			break;

		case 'longtext':
			$sqltype = 'LONGTEXT';
			break;

		case 'int':
			$normalized_size = ((int)$size > 0) ? (int)$size : 11;
			$sqltype = 'INT(' . $normalized_size . ')';
			break;

		case 'tinyint':
			$normalized_size = ((int)$size > 0) ? (int)$size : 4;
			$sqltype = 'TINYINT(' . $normalized_size . ')';
			break;

		case 'bigint':
			$normalized_size = ((int)$size > 0) ? (int)$size : 20;
			$sqltype = 'BIGINT(' . $normalized_size . ')';
			break;

		case 'boolean':
			$sqltype = 'TINYINT(1)';
			break;

		case 'decimal':
		case 'numeric':
			$normalized_size = preg_replace('/[^\d,]/', '', $size);
			$normalized_size = $normalized_size ? $normalized_size : '10,2';
			$sqltype = "DECIMAL($normalized_size)";
			break;

		case 'date':
			$sqltype = 'DATE';
			break;

		case 'datetime':
			$sqltype = 'DATETIME';
			break;

		case 'timestamp':
			$sqltype = 'TIMESTAMP';
			break;

		default:
			$sqltype = 'VARCHAR(255)';
			$normalized_size = 255;
			break;
	}

	if (!empty($extra)) {
		$extra_clean = trim($extra);
		if (!preg_match('/^(UNSIGNED|ZEROFILL|AUTO_INCREMENT|BINARY|ON UPDATE CURRENT_TIMESTAMP|\s+)+$/i', $extra_clean)) {
			return false;
		}
		$sqltype .= ' ' . $extra_clean;
	}

	/* === Attributes: NULL/NOT NULL + DEFAULT === */
	$sqlattr = $allow_null ? 'NULL' : 'NOT NULL';

	if ($default !== '') {
		if (is_numeric($default)) {
			$sqlattr .= ' DEFAULT ' . floatval($default);
		} elseif (is_bool($default)) {
			$sqlattr .= ' DEFAULT ' . ($default ? 1 : 0);
		} elseif (strtoupper($default) === 'CURRENT_TIMESTAMP') {
			$sqlattr .= ' DEFAULT CURRENT_TIMESTAMP';
		} else {
			$sqlattr .= " DEFAULT '" . sed_sql_prep($default) . "'";
		}
	} elseif (!$allow_null) {
		$numeric_types = array('int', 'tinyint', 'bigint', 'boolean', 'decimal');
		$text_types = array('varchar', 'text', 'mediumtext', 'longtext');
		if (in_array($type, $numeric_types)) {
			$sqlattr .= ' DEFAULT 0';
		} elseif (in_array($type, $text_types)) {
			$sqlattr .= " DEFAULT ''";
		}
	}

	/* === Create column === */
	$column_name = $column_prefix . '_' . $name;
	$query = "ALTER TABLE " . $table_prefix . $sql_table . " ADD $column_name $sqltype $sqlattr";
	if (!sed_sql_query($query)) {
		return false;
	}

	/* === Update dictionary with normalized size === */
	$dic_default_sql = ($default === null) ? 'NULL' : "'" . sed_sql_prep($default) . "'";
	$size_for_db = ($type === 'decimal' || $type === 'numeric') ? $normalized_size : (int)$normalized_size;
	$extra_for_db = sed_sql_prep($extra);

	sed_sql_query("UPDATE $db_dic SET
        dic_extra_location = '" . sed_sql_prep($sql_table) . "',
        dic_extra_type = '" . sed_sql_prep($type) . "',
        dic_extra_size = '" . sed_sql_prep($size_for_db) . "',
        dic_extra_default = $dic_default_sql,
        dic_extra_allownull = " . ($allow_null ? 1 : 0) . ",
        dic_extra_extra = '" . $extra_for_db . "'
        WHERE dic_code = '" . sed_sql_prep($name) . "'");

	return true;
}

/**
 * Update an existing extra field — extended version with support for advanced types
 *
 * Modifies column type, size, default, nullability, and extra modifiers.
 * Fully backward compatible with old calls.
 *
 * @param string $sql_table       Table name (without sed_)
 * @param string $name            Field code (dic_code)
 * @param string $type            New field type (same list as in add function)
 * @param mixed  $size            New size
 * @param mixed  $default         New default value
 * @param bool   $allow_null      New nullability
 * @param string $extra           New extra modifiers
 *
 * @return bool
 */
function sed_extrafield_update($sql_table, $name, $type, $size = 255, $default = '', $allow_null = false, $extra = '')
{
	global $db_dic, $cfg;

	$table_prefix = $cfg['sqldbprefix'];
	$type = strtolower($type);

	if (!preg_match('/^[a-zA-Z0-9_]+$/', $name) || !preg_match('/^[a-zA-Z0-9_]+$/', $sql_table)) {
		return false;
	}

	/* === Existence checks === */
	$count_dic = sed_sql_query("SELECT COUNT(*) FROM $db_dic
        WHERE dic_code = '" . sed_sql_prep($name) . "'
        AND dic_extra_location = '" . sed_sql_prep($sql_table) . "'");
	$count_col = sed_sql_query("SHOW COLUMNS FROM " . $table_prefix . $sql_table . " LIKE '%\_" . sed_sql_prep($name) . "'");
	if (sed_sql_result($count_dic, 0, 0) == 0 || sed_sql_numrows($count_col) == 0) {
		return false;
	}

	/* === Column prefix === */
	$res = sed_sql_query("SELECT * FROM " . $table_prefix . $sql_table . " LIMIT 1");
	$first_field = sed_sql_fetchfield($res, 0);
	$column_prefix = substr($first_field->name, 0, strpos($first_field->name, "_"));

	$normalized_size = 0;

	switch ($type) {
		case 'varchar':
			$normalized_size = ((int)$size > 0) ? (int)$size : 255;
			$sqltype = 'VARCHAR(' . max(1, $normalized_size) . ')';
			break;

		case 'text':
			$sqltype = 'TEXT';
			break;

		case 'mediumtext':
			$sqltype = 'MEDIUMTEXT';
			break;

		case 'longtext':
			$sqltype = 'LONGTEXT';
			break;

		case 'int':
			$normalized_size = ((int)$size > 0) ? (int)$size : 11;
			$sqltype = 'INT(' . $normalized_size . ')';
			break;

		case 'tinyint':
			$normalized_size = ((int)$size > 0) ? (int)$size : 4;
			$sqltype = 'TINYINT(' . $normalized_size . ')';
			break;

		case 'bigint':
			$normalized_size = ((int)$size > 0) ? (int)$size : 20;
			$sqltype = 'BIGINT(' . $normalized_size . ')';
			break;

		case 'boolean':
			$sqltype = 'TINYINT(1)';
			break;

		case 'decimal':
		case 'numeric':
			$normalized_size = preg_replace('/[^\d,]/', '', $size);
			$normalized_size = $normalized_size ? $normalized_size : '10,2';
			$sqltype = "DECIMAL($normalized_size)";
			break;

		case 'date':
			$sqltype = 'DATE';
			break;

		case 'datetime':
			$sqltype = 'DATETIME';
			break;

		case 'timestamp':
			$sqltype = 'TIMESTAMP';
			break;

		default:
			$sqltype = 'VARCHAR(255)';
			$normalized_size = 255;
			break;
	}

	/* === Extra modifiers handling === */
	$current_res = sed_sql_query("SELECT dic_extra_extra FROM $db_dic
        WHERE dic_code = '" . sed_sql_prep($name) . "'
        AND dic_extra_location = '" . sed_sql_prep($sql_table) . "'");
	$current_row = sed_sql_fetchassoc($current_res);
	$current_extra = isset($current_row['dic_extra_extra']) ? $current_row['dic_extra_extra'] : '';

	if ($extra === '') {
		$extra_to_use = '';
	} elseif ($extra !== null) {
		$extra_to_use = trim($extra);
	} else {
		$extra_to_use = $current_extra;
	}

	if (!empty($extra_to_use)) {
		if (!preg_match('/^(UNSIGNED|ZEROFILL|AUTO_INCREMENT|BINARY|ON UPDATE CURRENT_TIMESTAMP|\s+)+$/i', $extra_to_use)) {
			return false;
		}
		$sqltype .= ' ' . $extra_to_use;
	}

	/* === Attributes === */
	$sqlattr = $allow_null ? 'NULL' : 'NOT NULL';

	if ($default !== '') {
		if (is_numeric($default)) {
			$sqlattr .= ' DEFAULT ' . floatval($default);
		} elseif (is_bool($default)) {
			$sqlattr .= ' DEFAULT ' . ($default ? 1 : 0);
		} elseif (strtoupper($default) === 'CURRENT_TIMESTAMP') {
			$sqlattr .= ' DEFAULT CURRENT_TIMESTAMP';
		} else {
			$sqlattr .= " DEFAULT '" . sed_sql_prep($default) . "'";
		}
	} elseif (!$allow_null) {
		$numeric_types = array('int', 'tinyint', 'bigint', 'boolean', 'decimal');
		$text_types = array('varchar', 'text', 'mediumtext', 'longtext');
		if (in_array($type, $numeric_types)) {
			$sqlattr .= ' DEFAULT 0';
		} elseif (in_array($type, $text_types)) {
			$sqlattr .= " DEFAULT ''";
		}
	}

	/* === Modify column === */
	$column_name = $column_prefix . '_' . $name;
	$query = "ALTER TABLE " . $table_prefix . $sql_table .
		" CHANGE $column_name $column_name $sqltype $sqlattr";
	if (!sed_sql_query($query)) {
		return false;
	}

	/* === Update dictionary === */
	$dic_default_sql = ($default === null) ? 'NULL' : "'" . sed_sql_prep($default) . "'";
	$size_for_db = ($type === 'decimal' || $type === 'numeric') ? $normalized_size : (int)$normalized_size;

	sed_sql_query("UPDATE $db_dic SET
        dic_extra_location = '" . sed_sql_prep($sql_table) . "',
        dic_extra_type = '" . sed_sql_prep($type) . "',
        dic_extra_size = '" . sed_sql_prep($size_for_db) . "',
        dic_extra_default = $dic_default_sql,
        dic_extra_allownull = " . ($allow_null ? 1 : 0) . ",
        dic_extra_extra = '" . sed_sql_prep($extra_to_use) . "'
        WHERE dic_code = '" . sed_sql_prep($name) . "'");

	return true;
}

/**
 * Delete extra field
 *
 * @param string $sql_table Table contains extrafield (without sed_)
 * @param string $name Name of extra field
 * @return bool
 */
function sed_extrafield_remove($sql_table, $name)
{
	global $db_dic, $cfg;

	$table_prefix = $cfg['sqldbprefix'];

	if ((int) sed_sql_result(sed_sql_query("SELECT COUNT(*) FROM $db_dic 
        WHERE dic_code = '$name' AND dic_extra_location='$sql_table'"), 0, 0) <= 0) {
		return FALSE; // Attempt to remove non-extra field 
	}

	$fieldsres = sed_sql_query("SELECT * FROM " . $table_prefix . $sql_table . " LIMIT 1");
	$column = sed_sql_fetchfield($fieldsres, 0);
	$column_prefix = substr($column->name, 0, strpos($column->name, "_"));

	$step1 = sed_sql_query("UPDATE $db_dic SET 
		dic_extra_location = '', 
		dic_extra_type = '', 
		dic_extra_size = '' 
		WHERE dic_code = '" . $name . "'");

	$step2 = sed_sql_query("ALTER TABLE " . $table_prefix . $sql_table . " DROP " . $column_prefix . "_" . $name);
	return TRUE;
}

/**
 * Build extra fields for a given row.
 *
 * This function processes extra fields data for a given row, handling different types of fields
 * such as text inputs, text areas, selects, checkboxes, radios, and multiple selects. It returns
 * an array of processed data.
 *
 * @param string $rowname The name of the row.
 * @param string $tpl_tag The template tag.
 * @param array $extrafields The extra fields data.
 * @param array $data The data to process.
 * @param string $importrowname The name used for importing row data.
 * @return array The processed extra fields data.
 */
function sed_build_extrafields($rowname, $tpl_tag, $extrafields, $data, $importrowname)
{
	global $sed_dic;

	$return_arr = [];

	foreach ($extrafields as $i => $row) {
		// Construct template tags
		$t1 = $tpl_tag . '_' . strtoupper($row['code']);
		$t3 = $tpl_tag . '_' . strtoupper($row['code'] . '_TITLE');
		$t4 = $tpl_tag . '_' . strtoupper($row['code'] . '_DESC');
		$t5 = $tpl_tag . '_' . strtoupper($row['code'] . '_MERA');

		// Get the field value or set a default if not present
		$field_value = isset($data[$rowname . '_' . $row['code']]) ? $data[$rowname . '_' . $row['code']] : '';
		if ($field_value == '' && $row['term_default'] != '') {
			$field_value = $row['term_default'];
		}

		$row['terms'] = (count($row['terms']) < 1 && !empty($row['values'])) ? explode(',', $row['values']) : $row['terms'];

		// Initialize $t2 based on the field type
		switch ($row['type']) {
			case 'textinput':
				$t2 = sed_textbox($importrowname . $row['code'], $field_value, $row['form_size'], $row['form_maxsize']);
				break;

			case 'textarea':
				$t2 = sed_textarea($importrowname . $row['code'], $field_value, $row['form_rows'], $row['form_cols'], $row['form_wysiwyg']);
				break;

			case 'select':
				$t2 = sed_selectbox($field_value, $importrowname . $row['code'], $row['terms']);
				break;

			case 'multipleselect':
				$t2_check = !empty($field_value) ? explode(',', $field_value) : $field_value;
				$t2 = '<input type="hidden" name="' . $importrowname . $row['code'] . '_present" value="1" />' . sed_selectbox($t2_check, $importrowname . $row['code'] . "[]", $row['terms'], true, true, true);
				break;

			case 'checkbox':
				if (empty($row['terms']) || !is_array($row['terms'])) {
					$t2 = sed_checkbox($importrowname . $row['code'], $row['terms'], $field_value, '', false, array('with_hidden' => true));
				} else {
					$t2 = '<input type="hidden" name="' . $importrowname . $row['code'] . '_present" value="1" />' . sed_checkbox($importrowname . $row['code'], $row['terms'], $field_value);
				}
				break;

			case 'radio':
				$t2 = sed_radiobox($importrowname . $row['code'], $row['terms'], $field_value);
				break;

			default:
				$t2 = '';
				break;
		}

		// Populate the return array
		$return_arr[$t1] = $t2;
		$return_arr[$t3] = !empty($row['form_title']) ? $row['form_title'] : $row['title'];
		$return_arr[$t4] = $row['form_desc'];
		$return_arr[$t5] = $row['mera'];
	}

	return $return_arr;
}

/**
 * Build extra fields data for a given row.
 *
 * This function processes extra fields data for a given row, handling different types of fields
 * such as text inputs, text areas, selects, checkboxes, radios, and multiple selects. It returns
 * an array of processed data.
 *
 * @param string $rowname The name of the row.
 * @param string $tpl_tag The template tag.
 * @param array $extrafields The extra fields data.
 * @param array $data The data to process.
 * @param bool $getvalue Whether to get the raw value or the processed value. Default is false.
 * @return array The processed extra fields data.
 */
function sed_build_extrafields_data($rowname, $tpl_tag, $extrafields, $data, $getvalue = false)
{
	global $sed_dic;

	$return_arr = [];

	foreach ($extrafields as $i => $row) {
		$t1 = $tpl_tag . '_' . strtoupper($row['code']);
		$t3 = $tpl_tag . '_' . strtoupper($row['code'] . '_TITLE');
		$t4 = $tpl_tag . '_' . strtoupper($row['code'] . '_DESC');
		$t5 = $tpl_tag . '_' . strtoupper($row['code'] . '_MERA');
		$t6 = $tpl_tag . '_' . strtoupper($row['code'] . '_VAL');

		// Use isset to check if the key exists and provide a default value if it does not
		$field_value = isset($data[$rowname . '_' . $row['code']]) ? $data[$rowname . '_' . $row['code']] : '';

		switch ($row['type']) {
			case 'textinput':
			case 'textarea':
				$t2 = $field_value;
				break;

			case 'select':
				$t2 = isset($row['terms'][$field_value]) ? $row['terms'][$field_value] : '';
				break;

			case 'checkbox':
			case 'multipleselect':
				if (!empty($field_value)) {
					$data_arr = explode(',', $field_value);
					$res_arr = [];
					foreach ($data_arr as $v) {
						if (isset($row['terms'][$v])) {
							$res_arr[] = $row['terms'][$v];
						}
					}
					$t2 = implode(', ', $res_arr);
				} else {
					$t2 = '';
				}
				break;

			case 'radio':
				$t2 = isset($row['terms'][$field_value]) ? $row['terms'][$field_value] : '';
				break;

			default:
				$t2 = '';
				break;
		}

		$return_arr[$t1] = $getvalue ? $field_value : $t2;
		$return_arr[$t3] = !empty($row['form_title']) ? $row['form_title'] : $row['title'];
		$return_arr[$t4] = $row['form_desc'];
		$return_arr[$t5] = $row['mera'];
		$return_arr[$t6] = $field_value;
	}

	return $return_arr;
}

/**
 * Universal CURL function for HTTP requests and file downloads
 *
 * @param string $url Source URL
 * @param array $options Configuration options:
 *   - post (array): POST data for requests
 *   - user_agent (string): User agent string
 *   - proxy (string): Proxy address
 *   - ssl_verifypeer (bool): Verify SSL peer
 *   - ssl_verifyhost (bool): Verify SSL host
 *   - output_file (string): Path to save downloaded file
 * @return mixed Response content, file path, or false on failure
 */
function sed_browser($url, $options = array())
{
	// Set default options
	$defaults = array(
		'post' => array(),
		'user_agent' => 'Mozilla/4.0 (compatible; MSIE 6.0; Windows NT 5.1;)',
		'proxy' => '',
		'ssl_verifypeer' => false,
		'ssl_verifyhost' => false,
		'output_file' => ''
	);
	$options = array_merge($defaults, $options);

	// Initialize CURL
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 60);
	curl_setopt($ch, CURLOPT_TIMEOUT, 200);
	curl_setopt($ch, CURLOPT_USERAGENT, $options['user_agent']);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, $options['ssl_verifypeer']);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, $options['ssl_verifyhost']);
	if (!empty($options['proxy'])) {
		curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5);
		curl_setopt($ch, CURLOPT_PROXY, $options['proxy']);
	}

	// Configure POST request if data is provided
	if (!empty($options['post'])) {
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $options['post']);
	}

	// Configure file download if output path is specified
	$fp = null;
	if (!empty($options['output_file'])) {
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
		$fp = fopen($options['output_file'], 'w');
		if ($fp === false) {
			return false;
		}
		curl_setopt($ch, CURLOPT_FILE, $fp);
	}

	// Execute CURL request
	$result = curl_exec($ch);

	// Check for CURL errors
	if ($result === false) {
		if ($fp) {
			fclose($fp);
		}
		return false;
	}

	// Close file pointer if opened (cURL session ends when $ch goes out of scope)
	if ($fp) {
		fclose($fp);
	}

	// Return response for non-file downloads or file path for downloads
	return !empty($options['output_file']) ? $options['output_file'] : $result;
}

/**
 * Generate URL cache file combining system rules, module rules and plugin rules.
 * Order is determined by numeric 'order' (lower = checked first). Base rules have
 * order in config.urlrewrite.php; modules set $mod_urlrewrite_order in .urls.php;
 * plugins set it in plugins/{code}/{code}.urls.php.
 * Ranges: see comment in system/config.urlrewrite.php.
 *
 * @return bool TRUE on success, FALSE on failure
 */
function sed_urls_generate()
{
	global $db_core, $db_plugins;

	$sed_urlrewrite = array();
	$sed_urltrans = array();

	$rewrite_file = SED_ROOT . '/system/config.urlrewrite.php';
	$trans_file = SED_ROOT . '/system/config.urltranslation.php';

	if (file_exists($rewrite_file)) {
		include($rewrite_file);
	}
	if (file_exists($trans_file)) {
		include($trans_file);
	}

	/* Collect all rewrite rules with order. Base rules already have 'order' from config. */
	$all_rules = array();
	foreach ($sed_urlrewrite as $r) {
		$all_rules[] = array(
			'order' => isset($r['order']) ? (int)$r['order'] : 500,
			'cond'  => $r['cond'],
			'rule'  => $r['rule']
		);
	}

	$default_order = 500;
	$sql_mods = sed_sql_query("SELECT ct_code, ct_path FROM $db_core WHERE ct_state=1");
	while ($row = sed_sql_fetchassoc($sql_mods)) {
		$urls_file = SED_ROOT . '/' . $row['ct_path'] . $row['ct_code'] . '.urls.php';
		if (file_exists($urls_file)) {
			$mod_urlrewrite = array();
			$mod_urltrans = array();
			$mod_urlrewrite_order = $default_order;
			include($urls_file);
			$order = isset($mod_urlrewrite_order) ? (int)$mod_urlrewrite_order : $default_order;
			if (!empty($mod_urlrewrite)) {
				foreach ($mod_urlrewrite as $r) {
					$r_order = isset($r['order']) ? (int)$r['order'] : $order;
					$all_rules[] = array('order' => $r_order, 'cond' => $r['cond'], 'rule' => $r['rule']);
				}
			}
			if (!empty($mod_urltrans)) {
				foreach ($mod_urltrans as $section => $rules) {
					if (isset($sed_urltrans[$section]) && is_array($sed_urltrans[$section]) && is_array($rules)) {
						$sed_urltrans[$section] = array_merge($rules, $sed_urltrans[$section]);
					} else {
						$sed_urltrans[$section] = $rules;
					}
				}
			}
		}
	}

	/* Plugins: load {pl_code}.urls.php for each active plugin */
	$sql_plugs = sed_sql_query("SELECT DISTINCT pl_code FROM $db_plugins WHERE pl_module=0 AND pl_active=1");
	while ($row = sed_sql_fetchassoc($sql_plugs)) {
		$urls_file = SED_ROOT . '/plugins/' . $row['pl_code'] . '/' . $row['pl_code'] . '.urls.php';
		if (file_exists($urls_file)) {
			$mod_urlrewrite = array();
			$mod_urltrans = array();
			$mod_urlrewrite_order = $default_order;
			include($urls_file);
			$order = isset($mod_urlrewrite_order) ? (int)$mod_urlrewrite_order : $default_order;
			if (!empty($mod_urlrewrite)) {
				foreach ($mod_urlrewrite as $r) {
					$r_order = isset($r['order']) ? (int)$r['order'] : $order;
					$all_rules[] = array('order' => $r_order, 'cond' => $r['cond'], 'rule' => $r['rule']);
				}
			}
			if (!empty($mod_urltrans)) {
				foreach ($mod_urltrans as $section => $rules) {
					if (isset($sed_urltrans[$section]) && is_array($sed_urltrans[$section]) && is_array($rules)) {
						/* Plugin-specific rules (e.g. e=contact) must be checked before generic (e=*) */
						$sed_urltrans[$section] = array_merge($rules, $sed_urltrans[$section]);
					} else {
						$sed_urltrans[$section] = $rules;
					}
				}
			}
		}
	}

	usort($all_rules, function ($a, $b) {
		return $a['order'] - $b['order'];
	});

	/* Cache stores only cond and rule for index.php */
	$sed_urlrewrite = array();
	foreach ($all_rules as $r) {
		$sed_urlrewrite[] = array('cond' => $r['cond'], 'rule' => $r['rule']);
	}

	$cache_dir = SED_ROOT . '/datas/cache';
	if (!is_dir($cache_dir)) {
		@mkdir($cache_dir, 0755, true);
		@file_put_contents($cache_dir . '/index.php', '<?php die(); ?>');
	}

	$cache_file = $cache_dir . '/sed_urls.php';
	$content = "<?php\n";
	$content .= "/* Auto-generated URL cache. Do not edit manually. */\n";
	$content .= "/* Generated: " . date('Y-m-d H:i:s') . " */\n\n";
	$content .= '$sed_urlrewrite = ' . var_export($sed_urlrewrite, true) . ";\n\n";
	$content .= '$sed_urltrans = ' . var_export($sed_urltrans, true) . ";\n";

	return (bool)@file_put_contents($cache_file, $content);
}

/**
 * Formats a translation key for readable display (e.g. $L['key'] or $sed_museum_countries['es']).
 *
 * @param string $key
 * @return string
 */
function sed_translations_format_display_key($key)
{
	if (preg_match('/^(sed_[a-zA-Z0-9_]*)((?:\[[^\]]+\])+)$/i', $key, $m)) {
		$var_name = $m[1];
		$brackets = $m[2];
		preg_match_all('/\[([^\]]+)\]/', $brackets, $matches);
		$accessor = '';
		foreach ($matches[1] as $part) {
			$accessor .= "['" . sed_cc($part) . "']";
		}
		return '$' . sed_cc($var_name) . $accessor;
	}
	return '$L[\'' . sed_cc($key) . '\']';
}

/**
 * Generates compiled single-file language cache for a given language or all active languages.
 * Follows the pattern of sed_urls_generate().
 *
 * @param string|null $lang Language code (e.g. 'ru', 'en') or null for all active
 * @return bool TRUE on success, FALSE on failure
 */
function sed_translations_generate($lang = null)
{
	global $db_languages, $db_translations, $cfg;

	$cache_dir = SED_ROOT . '/datas/cache';
	if (!is_dir($cache_dir)) {
		@mkdir($cache_dir, 0755, true);
		@file_put_contents($cache_dir . '/index.php', '<?php die(); ?>');
	}

	if ($lang === null) {
		$res = true;
		$langs = array();
		$sql_langs = @sed_sql_query("SELECT lang_code FROM $db_languages WHERE lang_active = 1");
		if ($sql_langs) {
			while ($row_l = sed_sql_fetchassoc($sql_langs)) {
				$langs[] = $row_l['lang_code'];
			}
		}
		if (empty($langs)) {
			$lang_dirs = glob(SED_ROOT . '/system/lang/*', GLOB_ONLYDIR);
			if (!empty($lang_dirs)) {
				foreach ($lang_dirs as $ld) {
					$code = basename($ld);
					if (file_exists($ld . '/main.lang.php')) {
						$langs[] = $code;
					}
				}
			}
		}
		foreach ($langs as $l_code) {
			if (!sed_translations_generate($l_code)) {
				$res = false;
			}
		}
		return $res;
	}

	$lang = preg_replace('/[^a-z0-9_-]/i', '', $lang);
	if (empty($lang)) {
		return false;
	}

	$chk_tbl = @sed_sql_query("SHOW TABLES LIKE '$db_translations'");
	if (!$chk_tbl || sed_sql_numrows($chk_tbl) == 0) {
		return false;
	}

	$sql = sed_sql_query("SELECT tra_key, tra_val FROM $db_translations 
		WHERE tra_lang = '" . sed_sql_prep($lang) . "' 
		ORDER BY tra_order ASC, tra_id ASC");

	$lines = array();
	while ($row = sed_sql_fetchassoc($sql)) {
		$k = $row['tra_key'];
		$v = $row['tra_val'];

		if (preg_match('/^(sed_[a-zA-Z0-9_]*)((?:\[[^\]]+\])+)$/i', $k, $m)) {
			$var_name = $m[1];
			$brackets = $m[2];
			preg_match_all('/\[([^\]]+)\]/', $brackets, $matches);
			$accessor = '';
			foreach ($matches[1] as $part) {
				$accessor .= '[' . var_export($part, true) . ']';
			}

			$lines[] = '$' . $var_name . $accessor . ' = ' . var_export($v, true) . ';';
			$lines[] = '$L[\'' . addcslashes($k, "'\\") . '\'] = ' . var_export($v, true) . ';';
		} else {
			$lines[] = '$L[\'' . addcslashes($k, "'\\") . '\'] = ' . var_export($v, true) . ';';
		}
	}

	if (count($lines) === 0) {
		sed_translations_import_all();
		$sql = sed_sql_query("SELECT tra_key, tra_val FROM $db_translations 
			WHERE tra_lang = '" . sed_sql_prep($lang) . "' 
			ORDER BY tra_order ASC, tra_id ASC");
		while ($row = sed_sql_fetchassoc($sql)) {
			$k = $row['tra_key'];
			$v = $row['tra_val'];

			if (preg_match('/^(sed_[a-zA-Z0-9_]*)((?:\[[^\]]+\])+)$/i', $k, $m)) {
				$var_name = $m[1];
				$brackets = $m[2];
				preg_match_all('/\[([^\]]+)\]/', $brackets, $matches);
				$accessor = '';
				foreach ($matches[1] as $part) {
					$accessor .= '[' . var_export($part, true) . ']';
				}

				$lines[] = '$' . $var_name . $accessor . ' = ' . var_export($v, true) . ';';
				$lines[] = '$L[\'' . addcslashes($k, "'\\") . '\'] = ' . var_export($v, true) . ';';
			} else {
				$lines[] = '$L[\'' . addcslashes($k, "'\\") . '\'] = ' . var_export($v, true) . ';';
			}
		}
	}

	$content = "<?php\n";
	$content .= "/* Auto-generated language cache for [" . $lang . "]. Do not edit manually. */\n";
	$content .= "/* Generated: " . date('Y-m-d H:i:s') . " */\n\n";
	$content .= implode("\n", $lines) . "\n\n";

	$f_main = SED_ROOT . '/system/lang/' . $lang . '/main.lang.php';
	if (file_exists($f_main)) {
		$sed_translit = array();
		$sed_months_list = array();
		$sed_daysweek_list = array();
		$sed_countries = array();
		@include($f_main);
		if (!empty($sed_translit) && is_array($sed_translit)) {
			$content .= "\$sed_translit = " . var_export($sed_translit, true) . ";\n\n";
		}
		if (!empty($sed_months_list) && is_array($sed_months_list)) {
			$content .= "\$sed_months_list = " . var_export($sed_months_list, true) . ";\n\n";
		}
		if (!empty($sed_daysweek_list) && is_array($sed_daysweek_list)) {
			$content .= "\$sed_daysweek_list = " . var_export($sed_daysweek_list, true) . ";\n\n";
		}
		if (!empty($sed_countries) && is_array($sed_countries)) {
			$content .= "\$sed_countries = " . var_export($sed_countries, true) . ";\n\n";
		}
	}

	$cache_file = $cache_dir . '/sed_lang.' . $lang . '.php';
	return (bool)@file_put_contents($cache_file, $content);
}

/**
 * Imports a .lang.php file into the sed_translations table.
 *
 * @param string $file Absolute path to the .lang.php file
 * @param string $lang Language code ('ru', 'en', etc.)
 * @param string $scope 'core' | 'module' | 'plugin'
 * @param string $code Component code ('main', 'page', 'thanks', etc.)
 * @param int $order Priority order
 * @param int $type 1 = System, 0 = Custom, 2 = Locked
 * @return int Number of imported rows
 */
function sed_translations_import_file($file, $lang, $scope, $code, $order = 500, $type = 1)
{
	global $db_translations;

	if (!file_exists($file)) {
		return 0;
	}

	// For modules and plugins, require Translations=1 flag in file header
	if ($scope === 'plugin' || $scope === 'module') {
		$info = sed_infoget($file, 'SED');
		if (empty($info['Translations']) || ($info['Translations'] != '1' && strtolower($info['Translations']) !== 'true')) {
			return 0;
		}
	}

	$before_vars = get_defined_vars();
	$L = array();
	include($file);
	$after_vars = get_defined_vars();

	$now = time();
	$count = 0;

	// 1. Process $L
	if (!empty($L) && is_array($L)) {
		foreach ($L as $k => $v) {
			if (is_array($v)) {
				if (isset($v[0]) || isset($v[1]) || empty($v)) {
					$title = isset($v[0]) ? (string)$v[0] : '';
					$hint  = isset($v[1]) ? (string)$v[1] : '';

					sed_sql_query("INSERT INTO $db_translations (tra_lang, tra_scope, tra_code, tra_key, tra_val, tra_type, tra_order, tra_updated)
						VALUES ('" . sed_sql_prep($lang) . "', '" . sed_sql_prep($scope) . "', '" . sed_sql_prep($code) . "', '" . sed_sql_prep($k) . "', '" . sed_sql_prep($title) . "', " . (int)$type . ", " . (int)$order . ", $now)
						ON DUPLICATE KEY UPDATE tra_val = IF(tra_type = 0, tra_val, VALUES(tra_val))");
					$count++;

					if ($hint !== '') {
						$hint_k = $k . '_hint';
						sed_sql_query("INSERT INTO $db_translations (tra_lang, tra_scope, tra_code, tra_key, tra_val, tra_type, tra_order, tra_updated)
							VALUES ('" . sed_sql_prep($lang) . "', '" . sed_sql_prep($scope) . "', '" . sed_sql_prep($code) . "', '" . sed_sql_prep($hint_k) . "', '" . sed_sql_prep($hint) . "', " . (int)$type . ", " . (int)$order . ", $now)
							ON DUPLICATE KEY UPDATE tra_val = IF(tra_type = 0, tra_val, VALUES(tra_val))");
						$count++;
					}
				} else {
					foreach ($v as $sub_k => $sub_v) {
						if (is_string($sub_v) || is_numeric($sub_v)) {
							$tra_k = $k . '[' . $sub_k . ']';
							sed_sql_query("INSERT INTO $db_translations (tra_lang, tra_scope, tra_code, tra_key, tra_val, tra_type, tra_order, tra_updated)
								VALUES ('" . sed_sql_prep($lang) . "', '" . sed_sql_prep($scope) . "', '" . sed_sql_prep($code) . "', '" . sed_sql_prep($tra_k) . "', '" . sed_sql_prep((string)$sub_v) . "', " . (int)$type . ", " . (int)$order . ", $now)
								ON DUPLICATE KEY UPDATE tra_val = IF(tra_type = 0, tra_val, VALUES(tra_val))");
							$count++;
						}
					}
				}
			} elseif (is_string($v) || is_numeric($v)) {
				sed_sql_query("INSERT INTO $db_translations (tra_lang, tra_scope, tra_code, tra_key, tra_val, tra_type, tra_order, tra_updated)
					VALUES ('" . sed_sql_prep($lang) . "', '" . sed_sql_prep($scope) . "', '" . sed_sql_prep($code) . "', '" . sed_sql_prep($k) . "', '" . sed_sql_prep((string)$v) . "', " . (int)$type . ", " . (int)$order . ", $now)
					ON DUPLICATE KEY UPDATE tra_val = IF(tra_type = 0, tra_val, VALUES(tra_val))");
				$count++;
			}
		}
	}

	// 2. Process additional auxiliary arrays (strictly only variables starting with sed_)
	foreach ($after_vars as $var_name => $var_val) {
		if (strpos($var_name, 'sed_') === 0 && is_array($var_val)) {
			foreach ($var_val as $ak => $av) {
				if (is_string($av) || is_numeric($av)) {
					$tra_k = $var_name . '[' . $ak . ']';
					sed_sql_query("INSERT INTO $db_translations (tra_lang, tra_scope, tra_code, tra_key, tra_val, tra_type, tra_order, tra_updated)
						VALUES ('" . sed_sql_prep($lang) . "', '" . sed_sql_prep($scope) . "', '" . sed_sql_prep($code) . "', '" . sed_sql_prep($tra_k) . "', '" . sed_sql_prep((string)$av) . "', " . (int)$type . ", " . (int)$order . ", $now)
						ON DUPLICATE KEY UPDATE tra_val = IF(tra_type = 0, tra_val, VALUES(tra_val))");
					$count++;
				}
			}
		}
	}

	return $count;
}

/**
 * Imports all existing translation files from core, active modules, and active plugins into database.
 *
 * @return bool TRUE on success
 */
function sed_translations_import_all()
{
	global $cfg, $db_languages, $db_translations, $db_core, $db_plugins;

	$langs = array();
	$sql = @sed_sql_query("SELECT lang_code FROM $db_languages WHERE lang_active = 1");
	if ($sql) {
		while ($row = sed_sql_fetchassoc($sql)) {
			$langs[] = $row['lang_code'];
		}
	}
	if (empty($langs)) {
		$lang_dirs = glob(SED_ROOT . '/system/lang/*', GLOB_ONLYDIR);
		if (!empty($lang_dirs)) {
			foreach ($lang_dirs as $ld) {
				$code = basename($ld);
				if (file_exists($ld . '/main.lang.php')) {
					$langs[] = $code;
				}
			}
		}
	}

	foreach ($langs as $lang) {
		// Only import from disk if the language folder exists in system/lang/
		if (!file_exists(SED_ROOT . '/system/lang/' . $lang . '/main.lang.php')) {
			continue;
		}

		// 1. Core
		$f_main = SED_ROOT . '/system/lang/' . $lang . '/main.lang.php';
		if (file_exists($f_main)) {
			sed_translations_import_file($f_main, $lang, 'core', 'main', 100);
		}
		$f_admin = SED_ROOT . '/system/lang/' . $lang . '/admin.lang.php';
		if (file_exists($f_admin)) {
			sed_translations_import_file($f_admin, $lang, 'core', 'admin', 110);
		}
		$f_msg = SED_ROOT . '/system/lang/' . $lang . '/message.lang.php';
		if (file_exists($f_msg)) {
			sed_translations_import_file($f_msg, $lang, 'core', 'message', 120);
		}

		// 2. Active modules
		$chk_core = @sed_sql_query("SHOW TABLES LIKE '$db_core'");
		if ($chk_core && sed_sql_numrows($chk_core) > 0) {
			$sql_mods = sed_sql_query("SELECT ct_code FROM $db_core WHERE ct_state = 1");
			while ($mod = sed_sql_fetchassoc($sql_mods)) {
				$m_code = $mod['ct_code'];
				$f_mod = SED_ROOT . '/modules/' . $m_code . '/lang/' . $m_code . '.' . $lang . '.lang.php';
				if (!file_exists($f_mod)) {
					$f_mod = SED_ROOT . '/modules/' . $m_code . '/lang/' . $m_code . '.en.lang.php';
				}
				if (file_exists($f_mod)) {
					sed_translations_import_file($f_mod, $lang, 'module', $m_code, 200);
				}
			}
		}

		// 3. Active plugins
		$chk_plug = @sed_sql_query("SHOW TABLES LIKE '$db_plugins'");
		if ($chk_plug && sed_sql_numrows($chk_plug) > 0) {
			$sql_plugs = sed_sql_query("SELECT DISTINCT pl_code FROM $db_plugins WHERE pl_module = 0 AND pl_active = 1");
			while ($pl = sed_sql_fetchassoc($sql_plugs)) {
				$p_code = $pl['pl_code'];
				$f_plug = SED_ROOT . '/plugins/' . $p_code . '/lang/' . $p_code . '.' . $lang . '.lang.php';
				if (!file_exists($f_plug)) {
					$f_plug = SED_ROOT . '/plugins/' . $p_code . '/lang/' . $p_code . '.en.lang.php';
				}
				if (file_exists($f_plug)) {
					sed_translations_import_file($f_plug, $lang, 'plugin', $p_code, 300);
				}
			}
		}

		// 4. Default skin & Admin skin
		$skin_code = !empty($cfg['defaultskin']) ? $cfg['defaultskin'] : 'sympfy';
		$f_skin = SED_ROOT . '/skins/' . $skin_code . '/' . $skin_code . '.' . $lang . '.lang.php';
		if (file_exists($f_skin)) {
			sed_translations_import_file($f_skin, $lang, 'skin', $skin_code, 400);
		}
		$adm_skin = !empty($cfg['adminskin']) ? $cfg['adminskin'] : 'sympfy';
		$f_admskin = SED_ROOT . '/system/adminskin/' . $adm_skin . '/' . $adm_skin . '.' . $lang . '.lang.php';
		if (file_exists($f_admskin)) {
			sed_translations_import_file($f_admskin, $lang, 'skin', $adm_skin, 410);
		}
	}

	return true;
}

/**
 * Fully re-imports translations from files for all disk-based languages into database.
 * Deletes only system translations (tra_type = 1) for languages having files on disk (system/lang/{lang}),
 * preserving custom added/edited translations (tra_type = 0) and unmanaged/remote languages.
 *
 * @return bool
 */
function sed_translations_reimport_all()
{
	global $cfg, $db_languages, $db_translations;

	$file_langs = array();
	$lang_dirs = glob(SED_ROOT . '/system/lang/*', GLOB_ONLYDIR);
	if (!empty($lang_dirs)) {
		foreach ($lang_dirs as $ld) {
			$code = basename($ld);
			if (file_exists($ld . '/main.lang.php')) {
				$file_langs[] = $code;
			}
		}
	}

	if (empty($file_langs)) {
		return false;
	}

	$in_langs = array();
	foreach ($file_langs as $fl) {
		$in_langs[] = "'" . sed_sql_prep($fl) . "'";
	}

	// Remove only system translations (tra_type = 1) for languages present on disk
	sed_sql_query("DELETE FROM $db_translations WHERE tra_type = 1 AND tra_lang IN (" . implode(',', $in_langs) . ")");

	// Re-import from disk files
	sed_translations_import_all();

	// Regenerate compiled cache
	sed_translations_generate();

	return true;
}

/**
 * Imports language files for a specific component (module or plugin) into database.
 *
 * @param string $scope 'module' | 'plugin'
 * @param string $code Component code
 * @return int Total imported translation rows
 */
function sed_translations_import_component($scope, $code)
{
	global $db_languages;

	$langs = array();
	$sql = @sed_sql_query("SELECT lang_code FROM $db_languages WHERE lang_active = 1");
	if ($sql) {
		while ($row = sed_sql_fetchassoc($sql)) {
			$langs[] = $row['lang_code'];
		}
	}
	if (empty($langs)) {
		$lang_dirs = glob(SED_ROOT . '/system/lang/*', GLOB_ONLYDIR);
		if (!empty($lang_dirs)) {
			foreach ($lang_dirs as $ld) {
				$langs[] = basename($ld);
			}
		}
	}
	if (empty($langs)) {
		$langs = array('en', 'ru');
	}

	$order = ($scope === 'module') ? 200 : 300;
	$count = 0;

	foreach ($langs as $lang) {
		if ($scope === 'module') {
			$f = SED_ROOT . '/modules/' . $code . '/lang/' . $code . '.' . $lang . '.lang.php';
			if (!file_exists($f)) {
				$f = SED_ROOT . '/modules/' . $code . '/lang/' . $code . '.en.lang.php';
			}
		} else {
			$f = SED_ROOT . '/plugins/' . $code . '/lang/' . $code . '.' . $lang . '.lang.php';
			if (!file_exists($f)) {
				$f = SED_ROOT . '/plugins/' . $code . '/' . $code . '.' . $lang . '.lang.php';
			}
			if (!file_exists($f)) {
				$f = SED_ROOT . '/plugins/' . $code . '/lang/' . $code . '.en.lang.php';
			}
			if (!file_exists($f)) {
				$f = SED_ROOT . '/plugins/' . $code . '/' . $code . '.en.lang.php';
			}
		}

		if (file_exists($f)) {
			$count += sed_translations_import_file($f, $lang, $scope, $code, $order);
		}
	}

	return $count;
}

/**
 * Deletes all translations belonging to a specific component (module or plugin) from database.
 *
 * @param string $scope 'module' | 'plugin'
 * @param string $code Component code
 * @return int Number of deleted rows
 */
function sed_translations_delete_component($scope, $code)
{
	global $db_translations;

	sed_sql_query("DELETE FROM $db_translations WHERE tra_scope = '" . sed_sql_prep($scope) . "' AND tra_code = '" . sed_sql_prep($code) . "'");
	return sed_sql_affectedrows();
}

/* ============== FLAGS AND COUNTRIES =============== */

$sed_languages['de'] = 'Deutsch';
$sed_languages['dk'] = 'Dansk';
$sed_languages['es'] = 'Español';
$sed_languages['fi'] = 'Suomi';
$sed_languages['fr'] = 'Français';
$sed_languages['it'] = 'Italiano';
$sed_languages['nl'] = 'Nederlands';
$sed_languages['ru'] = 'Русский';
$sed_languages['se'] = 'Svenska';
$sed_languages['en'] = 'English';
$sed_languages['pl'] = 'Polski';
$sed_languages['pt'] = 'Portugese';
$sed_languages['cn'] = '中文';
$sed_languages['gr'] = 'Greek';
$sed_languages['hu'] = 'Hungarian';
$sed_languages['jp'] = '日本語';
$sed_languages['kr'] = '한국어';
$sed_languages['tr'] = 'Türkçe';
$sed_languages['kz'] = 'Қазақша';

$sed_languages_titles = array(
	'en' => 'English',
	'ru' => 'Russian',
	'tr' => 'Turkish',
	'de' => 'German',
	'fr' => 'French',
	'es' => 'Spanish',
	'it' => 'Italian',
	'nl' => 'Dutch',
	'pl' => 'Polish',
	'pt' => 'Portuguese',
	'se' => 'Swedish',
	'dk' => 'Danish',
	'fi' => 'Finnish',
	'cn' => 'Chinese',
	'gr' => 'Greek',
	'hu' => 'Hungarian',
	'jp' => 'Japanese',
	'kr' => 'Korean',
	'kz' => 'Kazakh'
);

$sed_countries = array(
	'00' => '---',
	'af' => 'Afghanistan',
	'al' => 'Albania',
	'dz' => 'Algeria',
	'as' => 'American Samoa',
	'ad' => 'Andorra',
	'ao' => 'Angola',
	'ai' => 'Anguilla',
	'aq' => 'Antarctica',
	'ag' => 'Antigua And Barbuda',
	'ar' => 'Argentina',
	'am' => 'Armenia',
	'aw' => 'Aruba',
	'au' => 'Australia',
	'at' => 'Austria',
	'az' => 'Azerbaijan',
	'bs' => 'Bahamas',
	'bh' => 'Bahrain',
	'bd' => 'Bangladesh',
	'bb' => 'Barbados',
	'by' => 'Belarus',
	'be' => 'Belgium',
	'bz' => 'Belize',
	'bj' => 'Benin',
	'bm' => 'Bermuda',
	'bt' => 'Bhutan',
	'bo' => 'Bolivia',
	'ba' => 'Bosnia And Herzegovina',
	'bw' => 'Botswana',
	'bv' => 'Bouvet Island',
	'br' => 'Brazil',
	'io' => 'British Indian Ocean Territory',
	'bn' => 'Brunei Darussalam',
	'bg' => 'Bulgaria',
	'bf' => 'Burkina Faso',
	'bi' => 'Burundi',
	'kh' => 'Cambodia',
	'cm' => 'Cameroon',
	'ca' => 'Canada',
	'cv' => 'Cape Verde',
	'ky' => 'Cayman Islands',
	'cf' => 'Central African Republic',
	'td' => 'Chad',
	'cl' => 'Chile',
	'cn' => 'China',
	'cx' => 'Christmas Island',
	'cc' => 'Cocos Islands',
	'co' => 'Colombia',
	'km' => 'Comoros',
	'cg' => 'Congo',
	'ck' => 'Cook Islands',
	'cr' => 'Costa Rica',
	'ci' => 'Cote D\'ivoire',
	'hr' => 'Croatia',
	'cu' => 'Cuba',
	'cy' => 'Cyprus',
	'cz' => 'Czech Republic',
	'dk' => 'Denmark',
	'dj' => 'Djibouti',
	'dm' => 'Dominica',
	'do' => 'Dominican Republic',
	'tp' => 'East Timor',
	'ec' => 'Ecuador',
	'eg' => 'Egypt',
	'sv' => 'El Salvador',
	'en' => 'England',
	'gq' => 'Equatorial Guinea',
	'er' => 'Eritrea',
	'ee' => 'Estonia',
	'et' => 'Ethiopia',
	'eu' => 'Europe',
	'fk' => 'Falkland Islands',
	'fo' => 'Faeroe Islands',
	'fj' => 'Fiji',
	'fi' => 'Finland',
	'fr' => 'France',
	'gf' => 'French Guiana',
	'pf' => 'French Polynesia',
	'tf' => 'French Southern Territories',
	'ga' => 'Gabon',
	'gm' => 'Gambia',
	'ge' => 'Georgia',
	'de' => 'Germany',
	'gh' => 'Ghana',
	'gi' => 'Gibraltar',
	'gr' => 'Greece',
	'gl' => 'Greenland',
	'gd' => 'Grenada',
	'gp' => 'Guadeloupe',
	'gu' => 'Guam',
	'gt' => 'Guatemala',
	'gn' => 'Guinea',
	'gw' => 'Guinea-bissau',
	'gy' => 'Guyana',
	'ht' => 'Haiti',
	'hm' => 'Heard And Mc Donald Islands',
	'hn' => 'Honduras',
	'hk' => 'Hong Kong',
	'hu' => 'Hungary',
	'is' => 'Iceland',
	'in' => 'India',
	'id' => 'Indonesia',
	'ir' => 'Iran',
	'iq' => 'Iraq',
	'ie' => 'Ireland',
	'il' => 'Israel',
	'it' => 'Italy',
	'jm' => 'Jamaica',
	'jp' => 'Japan',
	'jo' => 'Jordan',
	'kz' => 'Kazakhstan',
	'ke' => 'Kenya',
	'ki' => 'Kiribati',
	'kp' => 'North Korea',
	'kr' => 'South Korea',
	'kw' => 'Kuwait',
	'kg' => 'Kyrgyzstan',
	'la' => 'Laos',
	'lv' => 'Latvia',
	'lb' => 'Lebanon',
	'ls' => 'Lesotho',
	'lr' => 'Liberia',
	'ly' => 'Libya',
	'li' => 'Liechtenstein',
	'lt' => 'Lithuania',
	'lu' => 'Luxembourg',
	'mo' => 'Macau',
	'mk' => 'Macedonia',
	'mg' => 'Madagascar',
	'mw' => 'Malawi',
	'my' => 'Malaysia',
	'mv' => 'Maldives',
	'ml' => 'Mali',
	'mt' => 'Malta',
	'mh' => 'Marshall Islands',
	'mq' => 'Martinique',
	'mr' => 'Mauritania',
	'mu' => 'Mauritius',
	'yt' => 'Mayotte',
	'mx' => 'Mexico',
	'fm' => 'Micronesia',
	'md' => 'Moldavia',
	'mc' => 'Monaco',
	'mn' => 'Mongolia',
	'ms' => 'Montserrat',
	'ma' => 'Morocco',
	'mz' => 'Mozambique',
	'mm' => 'Myanmar',
	'na' => 'Namibia',
	'nr' => 'Nauru',
	'np' => 'Nepal',
	'nl' => 'Netherlands',
	'an' => 'Netherlands Antilles',
	'nc' => 'New Caledonia',
	'nz' => 'New Zealand',
	'ni' => 'Nicaragua',
	'ne' => 'Niger',
	'ng' => 'Nigeria',
	'nu' => 'Niue',
	'nf' => 'Norfolk Island',
	'mp' => 'Northern Mariana Islands',
	'no' => 'Norway',
	'om' => 'Oman',
	'pk' => 'Pakistan',
	'pw' => 'Palau',
	'ps' => 'Palestine',
	'pa' => 'Panama',
	'pg' => 'Papua New Guinea',
	'py' => 'Paraguay',
	'pe' => 'Peru',
	'ph' => 'Philippines',
	'pn' => 'Pitcairn',
	'pl' => 'Poland',
	'pt' => 'Portugal',
	'pr' => 'Puerto Rico',
	'qa' => 'Qatar',
	're' => 'Reunion',
	'ro' => 'Romania',
	'ru' => 'Russia',
	'rw' => 'Rwanda',
	'kn' => 'Saint Kitts And Nevis',
	'lc' => 'Saint Lucia',
	'vc' => 'Saint Vincent',
	'ws' => 'Samoa',
	'sm' => 'San Marino',
	'st' => 'Sao Tome And Principe',
	'sa' => 'Saudi Arabia',
	'sx' => 'Scotland',
	'sn' => 'Senegal',
	'sc' => 'Seychelles',
	'sl' => 'Sierra Leone',
	'sg' => 'Singapore',
	'sk' => 'Slovakia',
	'si' => 'Slovenia',
	'sb' => 'Solomon Islands',
	'so' => 'Somalia',
	'za' => 'South Africa',
	'gs' => 'South Georgia',
	'es' => 'Spain',
	'lk' => 'Sri Lanka',
	'sh' => 'St. Helena',
	'pm' => 'St. Pierre And Miquelon',
	'sd' => 'Sudan',
	'sr' => 'Suriname',
	'sj' => 'Svalbard And Jan Mayen Islands',
	'sz' => 'Swaziland',
	'se' => 'Sweden',
	'ch' => 'Switzerland',
	'sy' => 'Syria',
	'tw' => 'Taiwan',
	'tj' => 'Tajikistan',
	'tz' => 'Tanzania',
	'th' => 'Thailand',
	'tg' => 'Togo',
	'tk' => 'Tokelau',
	'to' => 'Tonga',
	'tt' => 'Trinidad And Tobago',
	'tn' => 'Tunisia',
	'tr' => 'Turkiye',
	'tm' => 'Turkmenistan',
	'tc' => 'Turks And Caicos Islands',
	'tv' => 'Tuvalu',
	'ug' => 'Uganda',
	'ua' => 'Ukraine',
	'ae' => 'United Arab Emirates',
	'uk' => 'United Kingdom',
	'us' => 'United States',
	'uy' => 'Uruguay',
	'uz' => 'Uzbekistan',
	'vu' => 'Vanuatu',
	'va' => 'Vatican',
	've' => 'Venezuela',
	'vn' => 'Vietnam',
	'vg' => 'Virgin Islands (british)',
	'vi' => 'Virgin Islands (u.s.)',
	'wa' => 'Wales',
	'wf' => 'Wallis And Futuna Islands',
	'eh' => 'Western Sahara',
	'ye' => 'Yemen',
	'yu' => 'Yugoslavia',
	'zr' => 'Zaire',
	'zm' => 'Zambia',
	'zw' => 'Zimbabwe'
);


