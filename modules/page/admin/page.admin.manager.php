<?php

/* ====================
Seditio - Website engine
Copyright (c) Seditio Team
https://seditio.org

[BEGIN_SED]
File=modules/page/admin/page.admin.manager.php
Version=186
Updated=2026-dec-17
Type=Module.admin
Author=Seditio Team
Description=Page manager
[END_SED]
==================== */

if (!defined('SED_CODE') || !defined('SED_ADMIN')) {
	die('Wrong URL.');
}

$sm = sed_import('sm', 'G', 'ALP', 13);
$d = sed_import('d', 'G', 'INT');
$c = sed_import('c', 'G', 'TXT');
$wm = sed_import('wm', 'G', 'ALP', 4);

$id = sed_import('id', 'G', 'INT');
$a = sed_import('a', 'G', 'TXT');

// ---------- Breadcrumbs
$urlpaths = array();
$urlpaths[sed_url("admin", "m=page")] =  $L['Pages'];
$urlpaths[sed_url("admin", "m=page&s=manager")] =  $L['adm_pagemanager'];

$admintitle = $L['adm_pagemanager'];

if ($a == 'delete') {
	$sql = sed_sql_query("SELECT * FROM $db_pages WHERE page_id='$id' LIMIT 1");

	if ($row = sed_sql_fetchassoc($sql)) {

		list($usr['auth_read'], $usr['auth_write'], $usr['isadmin']) = sed_auth('page', $row['page_cat']);
		if (!$usr['isadmin']) {
			sed_redirect(sed_url("admin", "m=page&s=manager&c=" . $row['page_cat'], "", true), false, ['msg' => '403']);
			exit;
		}

		if (sed_plug_active('trashcan') && !empty($cfg['plugin']['trashcan']['trash_page'])) {
			sed_trash_put('page', (isset($L['Page']) ? $L['Page'] : 'Page') . " #" . $id . " " . $row['page_title'], $id, $row);
		} elseif (sed_plug_active('revisions')) {
			sed_revision_wipe_entity('page', $id);
		}

		/* === Hook === */
		foreach (sed_getextplugins('admin.page.delete.first') as $pl) {
		include $pl;
	}
		/* ===== */

		$id2 = "p" . $id;
		$sql = sed_sql_query("DELETE FROM $db_pages WHERE page_id='$id'");

		/* === Hook === */
		foreach (sed_getextplugins('admin.page.delete.done') as $pl) {
		include $pl;
	}
		/* ===== */

		sed_log("Deleted page #" . $id, 'adm');
		sed_page_clear_menu_cache();
		sed_redirect(sed_url("admin", "m=page&s=manager&c=" . $row['page_cat'], "", true), false, ['msg' => '302']);
		exit;
	}
}

if (empty($s) && !empty($c) && isset($sed_cat[$c])) {
	$sm = $sed_cat[$c]['order'];
	$wm = $sed_cat[$c]['way'];
}

$page_manager_sort_map = array(
	'id' => 'page_id',
	'title' => 'page_title',
	'date' => 'page_date',
	'owner' => 'page_ownerid',
);

if (empty($sm)) {
	$sm = 'title';
}
if (empty($wm)) {
	$wm = 'asc';
}
if ($wm != 'asc' && $wm != 'desc') {
	$wm = 'asc';
}
if (!isset($page_manager_sort_map[$sm])) {
	$sm = 'title';
}
$order_col = $page_manager_sort_map[$sm];

if (empty($d)) {
	$d = '0';
}

$t = new XTemplate(sed_skinfile('admin.page.manager', false, true));

$redirecturl = sed_url('admin', 'm=page&s=manager') . "&c=";
$additional = "<option value=\"" . $redirecturl . "\">" . $L['All'] . "</option>";

$sqlcat = (!empty($c)) ? " WHERE page_cat='" . $c . "' " : " WHERE 1 ";

$sql = sed_sql_query("SELECT COUNT(*) FROM $db_pages" . rtrim($sqlcat));
$totallines = sed_sql_result($sql, 0, "COUNT(*)");

$perpage = (int)$cfg['maxrowsperpage'] * 2;
$sql = sed_sql_query("SELECT p.*, u.user_name, u.user_maingrp 
					  FROM $db_pages as p 
					  LEFT JOIN $db_users AS u 
					  ON u.user_id=p.page_ownerid" . $sqlcat . "
					  ORDER BY p." . $order_col . " " . $wm . " 
					  LIMIT $d," . $perpage);

$totalpages = ceil($totallines / $perpage);
$currentpage = ceil($d / $perpage) + 1;
$pagination = sed_pagination(sed_url("admin", "m=page&s=manager" . "&c=" . $c . "&sm=" . $sm . "&wm=" . $wm), $d, $totallines, $perpage);
list($pageprev, $pagenext) = sed_pagination_pn(sed_url("admin", "m=page&s=manager" . "&c=" . $c . "&sm=" . $sm . "&wm=" . $wm), $d, $totallines, $perpage, TRUE);

while ($pag = sed_sql_fetchassoc($sql)) {
	if (sed_auth('page', $pag['page_cat'], 'W')) {
		$sys['catcode'] = $pag['page_cat'];
		$pag['page_date'] = sed_build_date($cfg['formatyearmonthday'], $pag['page_date']);
		$pag['page_pageurl'] = (empty($pag['page_alias'])) ? sed_url("page", "id=" . $pag['page_id']) : sed_url("page", "al=" . $pag['page_alias']);

		if ($pag['page_state'] > 0) {
			$t->parse("ADMIN_PAGE_MANAGER.PAGE_LIST.PAGE_VALIDATE");
		} else {
			$t->parse("ADMIN_PAGE_MANAGER.PAGE_LIST.PAGE_UNVALIDATE");
		}

		if (sed_auth('page', $pag['page_cat'], 'A')) {
			if ($pag['page_state'] > 0) {
				$t->assign(array(
					"PAGE_VALIDATE_URL" => sed_url("admin", "m=page&a=validate&id=" . $pag['page_id'] . "&" . $sys['url_redirect'] . "&" . sed_xg()),
				));

				$t->parse("ADMIN_PAGE_MANAGER.PAGE_LIST.ADMIN_ACTIONS.PAGE_VALIDATE");
			}

			if ($pag['page_state'] <= 0) {
				$t->assign(array(
					"PAGE_UNVALIDATE_URL" => sed_url("admin", "m=page&a=unvalidate&id=" . $pag['page_id'] . "&" . $sys['url_redirect'] . "&" . sed_xg()),
				));

				$t->parse("ADMIN_PAGE_MANAGER.PAGE_LIST.ADMIN_ACTIONS.PAGE_UNVALIDATE");
			}

			$t->assign(array(
				"PAGE_DELETE_URL" => sed_url("admin", "m=page&s=manager&a=delete&id=" . $pag['page_id']),
				"PAGE_EDIT_URL" => sed_url("admin", "m=page&s=edit&id=" . $pag['page_id']),
				"PAGE_CLONE_URL" => sed_url("admin", "m=page&s=add&id=" . $pag['page_id'] . "&a=clone")
			));
			$t->parse("ADMIN_PAGE_MANAGER.PAGE_LIST.ADMIN_ACTIONS");
		}

		$t->assign(array(
			"PAGE_ID" => $pag['page_id'],
			"PAGE_STATE" => $pag['page_state'],
			"PAGE_URL" => $pag['page_pageurl'],
			"PAGE_TITLE" => $pag['page_title'],
			"PAGE_CAT" => $pag['page_cat'],
			"PAGE_OWNER" => sed_build_user($pag['page_ownerid'], sed_cc($pag['user_name']), $pag['user_maingrp']),
			"PAGE_DATE" => $pag['page_date'],
			"PAGE_COUNT" => $pag['page_count']
		));

		$t->parse("ADMIN_PAGE_MANAGER.PAGE_LIST");
	}
}

if (!empty($pagination)) {

	$t->assign(array(
		"PAGE_PAGINATION" => $pagination,
		"PAGE_PAGEPREV" => $pageprev,
		"PAGE_PAGENEXT" => $pagenext
	));

	$t->parse("ADMIN_PAGE_MANAGER.PAGE_PAGINATION_TP");
	$t->parse("ADMIN_PAGE_MANAGER.PAGE_PAGINATION_BM");
}

$t->assign(array(
	"PAGE_MANAGER_CATEGORY" => sed_selectbox_categories($c, "rpagecat", TRUE, $redirecturl, $additional),
	"PAGE_MANAGER_COUNT" => $totallines,
	"PAGE_TOP_ID" => sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=id&wm=asc"), $out['ic_arrow_down']) . sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=id&wm=desc"), $out['ic_arrow_up']) . " #ID",
	"PAGE_TOP_TITLE" => sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=title&wm=asc"), $out['ic_arrow_down']) . sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=title&wm=desc"), $out['ic_arrow_up']) . " " . $L['Title'],
	"PAGE_TOP_DATE" => sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=date&wm=asc"), $out['ic_arrow_down']) . sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=date&wm=desc"), $out['ic_arrow_up']) . " " . $L['Date'],
	"PAGE_TOP_OWNER" => sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=owner&wm=asc"), $out['ic_arrow_down']) . sed_link(sed_url("admin", "m=page&s=manager&c=" . $c . "&sm=owner&wm=desc"), $out['ic_arrow_up']) . " " . $L['Owner'],
));

$t->assign("ADMIN_PAGE_MANAGER_TITLE", $admintitle);

$t->parse("ADMIN_PAGE_MANAGER");
$adminmain .= $t->text("ADMIN_PAGE_MANAGER");
