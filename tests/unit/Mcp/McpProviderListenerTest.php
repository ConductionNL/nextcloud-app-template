<?php

/**
 * Unit tests for McpProviderListener.
 *
 * The app announces its tool provider on OpenRegister's
 * RegisterMcpToolProvidersEvent. Rename / extend this alongside the listener.
 *
 * @category Test
 * @package  OCA\AppTemplate\Tests\Unit\Mcp
 *
 * @author    Conduction Development Team <info@conduction.nl>
 * @copyright 2026 Conduction B.V.
 * @license   EUPL-1.2 https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12
 *
 * @version GIT: <git-id>
 *
 * @link https://conduction.nl
 */

declare(strict_types=1);

namespace OCA\AppTemplate\Tests\Unit\Mcp;

use OCA\AppTemplate\AppInfo\Application;
use OCA\AppTemplate\Mcp\ExampleToolProvider;
use OCA\AppTemplate\Mcp\McpProviderListener;
use OCA\OpenRegister\Mcp\RegisterMcpToolProvidersEvent;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\EventDispatcher\Event;
use PHPUnit\Framework\TestCase;

/**
 * Tests for McpProviderListener.
 */
class McpProviderListenerTest extends TestCase {

	/**
	 * The listener puts the provider on the collector.
	 *
	 * @return void
	 */
	public function testTheProviderIsRegisteredOnTheEvent(): void {
		$provider = $this->createMock(ExampleToolProvider::class);
		$event = new RegisterMcpToolProvidersEvent();

		(new McpProviderListener($provider))->handle($event);

		$this->assertSame([$provider], $event->getProviders());
	}//end testTheProviderIsRegisteredOnTheEvent()

	/**
	 * Another event is ignored.
	 *
	 * @return void
	 */
	public function testAnotherEventIsIgnored(): void {
		(new McpProviderListener($this->createMock(ExampleToolProvider::class)))->handle(new Event());

		$this->addToAssertionCount(1);
	}//end testAnotherEventIsIgnored()

	/**
	 * The application wires the listener and registers no container alias.
	 *
	 * @return void
	 */
	public function testTheApplicationAnnouncesThroughTheEvent(): void {
		$listeners = [];
		$builder = $this->getMockBuilder(IRegistrationContext::class);
		if (method_exists(IRegistrationContext::class, 'registerRepairStep') === false) {
			// The vendored OCP predates registerRepairStep(), which the server has.
			$builder->addMethods(['registerRepairStep']);
		}

		$context = $builder->getMockForAbstractClass();
		$context->method('registerEventListener')->willReturnCallback(
			static function (string $event, string $listener) use (&$listeners): void {
				$listeners[$event] = $listener;
			}
		);
		$context->expects($this->never())->method('registerServiceAlias');

		// The App constructor needs a running server; register() does not.
		$application = (new \ReflectionClass(Application::class))->newInstanceWithoutConstructor();
		$application->register($context);

		$this->assertSame(McpProviderListener::class, $listeners[RegisterMcpToolProvidersEvent::class] ?? null);
	}//end testTheApplicationAnnouncesThroughTheEvent()
}//end class
