<?php

declare(strict_types=1);

namespace Nextcloud\DevCli\Tests;

use Nextcloud\DevCli\Commands\Version;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class VersionTest extends TestCase {
	public static function bumps(): array {
		return [
			'patch' => ['1.2.3', 'patch', '1.2.4'],
			'minor resets patch' => ['1.2.3', 'minor', '1.3.0'],
			'major resets minor and patch' => ['1.2.3', 'major', '2.0.0'],
			'two part minor' => ['1.2', 'minor', '1.3'],
			'explicit version is returned as is' => ['1.2.3', '2.0.0', '2.0.0'],
		];
	}

	#[DataProvider('bumps')]
	public function testIncreaseVersion(string $current, string $level, string $expected): void {
		$increase = new ReflectionMethod(Version::class, 'increaseVersion');
		$this->assertSame($expected, $increase->invoke(new Version(), $current, $level));
	}
}
