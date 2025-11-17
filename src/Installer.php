<?php

namespace Symfony1\Composer;

use Composer\Installer\LibraryInstaller;
use Composer\Package\PackageInterface;

class Installer extends LibraryInstaller
{
    public function getInstallPath(PackageInterface $package): string
    {
        $prettyName = $package->getPrettyName();
        if (str_contains($prettyName, '/')) {
            $name = explode('/', $prettyName)[1];
        } else {
            $name = $prettyName;
        }

        $camelCaseName = preg_replace_callback('/-([a-z])/', static fn($m) => strtoupper($m[1]), $name);

        return 'plugins/'.$camelCaseName;
    }

    public function supports($packageType): bool
    {
        return 'symfony1-plugin' === $packageType;
    }
}
