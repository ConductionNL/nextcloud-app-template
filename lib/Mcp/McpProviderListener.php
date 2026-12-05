<?php

/**
 * AppTemplate McpProviderListener
 *
 * Announces AppTemplate's MCP tool provider to OpenRegister's tool catalogue.
 *
 * @category Mcp
 * @package  OCA\AppTemplate\Mcp
 *
 * @author    Conduction Development Team <info@conduction.nl>
 * @copyright 2026 Conduction B.V.
 * @license   EUPL-1.2 https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12
 *
 * SPDX-FileCopyrightText: 2026 Conduction B.V. <info@conduction.nl>
 * SPDX-License-Identifier: EUPL-1.2
 *
 * @version GIT: <git-id>
 *
 * @link https://conduction.nl
 */

declare(strict_types=1);

namespace OCA\AppTemplate\Mcp;

use OCA\OpenRegister\Mcp\RegisterMcpToolProvidersEvent;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;

/**
 * Contributes ExampleToolProvider when OpenRegister collects MCP tool providers.
 *
 * OpenRegister dispatches `RegisterMcpToolProvidersEvent` once, when its tool
 * catalogue is first read. This is the same listener idiom as
 * DeepLinkRegistrationListener: an app announces what it offers, OpenRegister
 * does not go looking for it. Register this listener in
 * lib/AppInfo/Application.php and pass your own provider here.
 *
 * @implements IEventListener<Event>
 */
class McpProviderListener implements IEventListener {

	/**
	 * Constructor.
	 *
	 * @param ExampleToolProvider $provider The app's tool provider.
	 */
	public function __construct(
		private readonly ExampleToolProvider $provider,
	) {
	}//end __construct()

	/**
	 * Register the provider on the collector.
	 *
	 * @param Event $event The event to handle
	 *
	 * @return void
	 */
	public function handle(Event $event): void {
		if ($event instanceof RegisterMcpToolProvidersEvent === false) {
			return;
		}

		$event->registerProvider($this->provider);
	}//end handle()
}//end class
