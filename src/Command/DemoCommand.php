<?php
declare(strict_types=1);
namespace App\Command;
use App\Service\Demonstration;
use GalacticShrine\Ender\Console\Command\CommandInterface;
use GalacticShrine\Ender\Console\Output\OutputInterface;
final readonly class DemoCommand implements CommandInterface
{
    public function __construct(private Demonstration $Demo) {}
    public function GetName(): string { return 'demo:run'; }
    public function GetDescription(): string { return 'Run this project demonstration.'; }
    public function Execute(array $Arguments, OutputInterface $Output): int
    {
        if ($Arguments !== []) { $Output->Writeln('demo:run takes no arguments.', true); return 2; }
        $Output->Write($this->Demo->Run());
        return 0;
    }
}
