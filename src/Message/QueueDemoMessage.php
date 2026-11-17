<?php
declare(strict_types=1);
namespace App\Message;
final readonly class QueueDemoMessage
{
    public function __construct(public string $Text) {}
}
