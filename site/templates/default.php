<?php

/**
 * completion IDE
 *
 * @var \Kirby\Cms\App   $kirby
 * @var \Kirby\Cms\Site  $site
 * @var \Kirby\Cms\Page  $page
 * @var \Kirby\Cms\Pages $pages
 */

/**
 * Headless : retour vers le Panel pour toutes les routes
 */
go($kirby->url('panel'));
