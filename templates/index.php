<?php

declare(strict_types=1);

use OCP\Util;

Util::addScript(OCA\FinderTagSupport\AppInfo\Application::APP_ID, OCA\FinderTagSupport\AppInfo\Application::APP_ID . '-main');
Util::addStyle(OCA\FinderTagSupport\AppInfo\Application::APP_ID, OCA\FinderTagSupport\AppInfo\Application::APP_ID . '-main');

?>

<div id="findertagsupport"></div>
