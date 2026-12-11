<?php

declare(strict_types=1);

namespace Nextcloud\DevCli\Tests;

use Nextcloud\DevCli\Generator\Changelog;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ChangelogTest extends TestCase {
	public static function titles(): array {
		return [
			'merge commit' => ['Merge pull request #123 from user/branch', '123'],
			'squash commit' => ['feat: add thing (#45)', '45'],
			'plain commit' => ['chore: plain commit', null],
			'reference in the middle' => ['fix: mentions (#7) in middle', null],
			'revert of a merge' => ['Revert "Merge pull request #9 from a/b"', null],
		];
	}

	#[DataProvider('titles')]
	public function testPullRequestNumber(string $title, ?string $expected): void {
		$this->assertSame($expected, Changelog::pullRequestNumber($title));
	}
}
