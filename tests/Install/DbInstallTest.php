<?php

namespace Install;

use App\Install\DbInstall;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DbInstallTest extends TestCase
{

	public static function versions() : array {
		return [
			'the version the table already has' => ['0.1.0', '0.1.0', false],
			'an older version'                  => ['0.2', '0.1', false],
			'a newer version'                   => ['0.1', '0.2', true],
			'a fresh table'                     => ['0.0', '0.1.0', true],
			'always'                            => ['9.9', 'always', true],
			'an integer NEON key, applied'      => ['1', 1, false],
			'an integer NEON key, pending'      => ['0.0', 1, true],
		];
	}

	#[DataProvider('versions')]
	public function testModificationRunsOnlyWhileTheTableVersionIsLower(string $current, string|int $version, bool $pending) : void {
		self::assertSame($pending, DbInstall::isModificationPending($current, $version));
	}

}
