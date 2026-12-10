<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Dropbox\Tests\AuditLog;

use OCA\Dropbox\AuditLog\Operation;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use Test\TestCase;

class OperationTest extends TestCase {
	public function testOperationIdsMatchServerFormat(): void {
		foreach (Operation::cases() as $operation) {
			$this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $operation->value);
		}
	}

	public function testEventCarriesMessageParametersAndOperation(): void {
		$event = Operation::AccountConnected->event('Message %s', ['userId' => 'alice']);

		$this->assertSame('Message %s', $event->getLogMessage());
		$this->assertSame(['userId' => 'alice'], $event->getParameters());
		$this->assertFalse($event->getObfuscateParameters());
		$this->assertOperation(Operation::AccountConnected, $event);
	}

	public function testNullParameterBecomesEmptyString(): void {
		$event = Operation::AccountConnected->event('Message %s', ['userId' => null]);

		$this->assertSame(['userId' => ''], $event->getParameters());
	}

	private function assertOperation(Operation $operation, CriticalActionPerformedEvent $event): void {
		if (method_exists($event, 'getOperation')) {
			$this->assertSame($operation->value, $event->getOperation());
		}
	}
}
