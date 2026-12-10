<?php

declare(strict_types=1);

namespace SPC\builder\linux\library;

use SPC\builder\linux\LinuxBuilder;
use SPC\exception\WrongUsageException;

class libamd_embedded extends LinuxLibraryBase
{
    public const NAME = 'libamd-embedded';

    public const ARCHIVE = 'libamd_embedded.a';

    public function __construct(LinuxBuilder $builder)
    {
        parent::__construct($builder);
        $this->source_dir = SOURCE_PATH . '/libamd';
    }

    public function getPackagePath(): string
    {
        // PHP's make clean removes archives under its extracted source tree.
        return $this->source_dir . '/amd-native-final';
    }

    public function getArchivePath(): string
    {
        return BUILD_LIB_PATH . '/' . self::ARCHIVE;
    }

    public function setup(bool $force = false): int
    {
        // Build from the approved package selected for this invocation.
        return $this->tryBuild(true);
    }

    protected function build(): void
    {
        if (!in_array(getenv('SPC_LIBC'), ['musl', 'glibc'], true) || getenv('GNU_ARCH') !== 'x86_64') {
            throw new WrongUsageException('The frozen AMD requires musl or glibc on Linux x86-64.');
        }

        $package = $this->getPackagePath();
        $manifest = $package . '/SHA256SUMS';
        if (!is_file($manifest) || hash_file('sha256', $manifest) !== 'be9e1ff555f293e83fb3db3edd88f810ca3d5822e4be349fd4b95e91d80f240d') {
            throw new WrongUsageException('The libamd source is missing the approved AMD package. Refresh the libamd download and use a fresh source tree.');
        }
        shell()->cd($package)->exec('sha256sum --check --strict --quiet SHA256SUMS', check: true);

        $command = ['python3', $this->source_dir . '/amd-embedded/build.py', $package, $this->getArchivePath(),
            '--cc', getenv('CC'), '--cxx', getenv('CXX'), '--ar', getenv('AR')];
        shell()->cd($this->source_dir)->exec(implode(' ', array_map('escapeshellarg', $command)), check: true);
    }
}
