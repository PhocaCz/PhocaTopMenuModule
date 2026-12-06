<?php

/**
 * @package     Joomla.Administrator
 * @subpackage  mod_phocatopmenu
 *
 * @copyright   Copyright (C) 2005 - 2019 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Helper\ModuleHelper;
use Joomla\Module\Phocatopmenu\Administrator\Phocatopmenu\CssPhocatopmenu;

/** @var \Joomla\CMS\Application\AdministratorApplication $app */
$app  = Factory::getApplication();
$doc  = $app->getDocument();
$wa   = $doc->getWebAssetManager();
$lang = $app->getLanguage();

$lang->load('mod_menu.sys');
$lang->load('mod_menu');

$open_menu     = (int) $params->get('open_menu', 2);
$theme_style   = (string) $params->get('theme_style', 'black');
$custom_css    = (string) $params->get('custom_css', '');
$sticky_navbar = (int) $params->get('sticky_navbar', 0);
$hide_jsidemenu = (int) $params->get('hide_jsidemenu', 0);
$open_left_at_edge = (int) $params->get('open_left_at_edge', 0);

$wa->useScript('core');
// $wa->useScript('jquery');

$wa->registerAndUseStyle('mod_phocatopmenu.main', 'media/mod_phocatopmenu/css/main.css');

if ($open_menu === 2) {
    $wa->registerAndUseStyle('mod_phocatopmenu.main-hover', 'media/mod_phocatopmenu/css/main-hover.css');
}

$wa->registerAndUseStyle('mod_phocatopmenu.theme', 'media/mod_phocatopmenu/css/theme.css');

if ($open_left_at_edge === 1) {
    $wa->registerAndUseScript('mod_phocatopmenu.menu-near-right-edge', 'media/mod_phocatopmenu/js/menu-near-right-edge.js', [], ['defer' => true]);
}

$cssOutput = '';

if ($sticky_navbar === 1) {
    $cssOutput .= <<<CSS
.ph-topmenu-navbar {
    position: sticky;
    top: 0;
    min-height: 3rem;
}

.subhead {
    top: 3rem;
}
CSS;
}

if ($hide_jsidemenu === 1) {
    $cssOutput .= <<<CSS
@media (width >= 768px) {
    #sidebar-wrapper {display: none;}
}
CSS;
}

$enabled     = !$app->getInput()->getBool('hidemainmenu');
$menu        = new CssPhocatopmenu($app);
$root        = $menu->load($params, $enabled);
$root->level = 0;

if (trim($custom_css) !== '') {
    $safeCss = sanitizeCustomCss($custom_css);

    if ($safeCss !== '') {
        $cssOutput .= "\n" . $safeCss;
    }
}

if (trim($cssOutput) !== '') {
    $wa->addInlineStyle($cssOutput, ['name' => 'mod_phocatopmenu.inline']);
}

require ModuleHelper::getLayoutPath('mod_phocatopmenu', $params->get('layout', 'default'));

/**
 * Strip potentially dangerous CSS constructs while keeping standard rules and media queries.
 */
function sanitizeCustomCss(string $css): string
{
    $cleaned = str_replace("\0", '', $css);
    $cleaned = preg_replace('#</?[a-z][^>]*>#i', '', $cleaned) ?? '';

    $dangerousPatterns = [
        '#expression\s*\(#i',
        '#javascript\s*:#i',
        '#vbscript\s*:#i',
        '#data\s*:\s*text/html#i',
        '#-moz-binding\s*:#i',
        '#behavior\s*:#i',
        '#@import\b[^;]*;?#i',
        '#@charset\b[^;]*;?#i',
    ];

    $cleaned = preg_replace($dangerousPatterns, '/* blocked */ ', $cleaned) ?? '';

    return trim($cleaned);
}