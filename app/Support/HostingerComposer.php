<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\ComposerScripts;
use Illuminate\Foundation\PackageManifest;
use Throwable;

class HostingerComposer
{
    /**
     * Run Laravel's postAutoloadDump and package discovery in-process without
     * spawning a shell subprocess (so Composer succeeds when proc_open is disabled).
     */
    public static function postAutoloadDump(Event $event): void
    {
        ComposerScripts::postAutoloadDump($event);

        try {
            $basePath = getcwd();
            $vendorPath = $event->getComposer()->getConfig()->get('vendor-dir');
            $manifest = new PackageManifest(
                new Filesystem(),
                $basePath,
                $basePath.'/bootstrap/cache/packages.php'
            );
            $manifest->vendorPath = $vendorPath;
            $manifest->build();
        } catch (Throwable) {
            // Package discovery falls back cleanly at runtime if skipped
        }
    }
}
