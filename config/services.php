<?php
declare(strict_types=1);
use App\Command\DemoCommand;
use App\Service\Demonstration;
use GalacticShrine\Ender\Application\Configuration;
use GalacticShrine\Ender\Console\Application;
use GalacticShrine\Ender\DependencyInjection\Container;
return static function (Container $Services, Configuration $Configuration): void {
    $Services->Factory(Demonstration::class, static fn () => new Demonstration($Configuration->ProjectDirectory));
    $Services->Get(Application::class)->Add(new DemoCommand($Services->Get(Demonstration::class)));
};
