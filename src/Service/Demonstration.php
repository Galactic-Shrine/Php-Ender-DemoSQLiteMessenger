<?php
declare(strict_types=1);
namespace App\Service;

use GalacticShrine\Ender\Bridge\GsId\GsIdFactory;
use GalacticShrine\Ender\Bridge\SQLiteMessenger\SqliteTransport;
use GalacticShrine\Ender\Messenger\EnvelopeFactory;
use GalacticShrine\Ender\Messenger\Serialization\JsonMessageCodec;
use PDO;
use stdClass;
use RuntimeException;
use App\Message\QueueDemoMessage;

final readonly class Demonstration
{
    public function __construct(private string $ProjectDirectory) {}
    public function Run(): string
    {
        ob_start();
        try {
            // Requires ender/messenger-sqlite, galactic-shrine/gsid, ext-pdo_sqlite, Composer autoload.
            
            $Codec = new JsonMessageCodec();
            $Codec->Register('demo.text', QueueDemoMessage::class,
                static fn (QueueDemoMessage $Message): array => ['text' => $Message->Text],
                static fn (array $Data): QueueDemoMessage => new QueueDemoMessage($Data['text']));
            $Ids = new GsIdFactory();
            $Directory = $this->ProjectDirectory . '/var/storage';
            if (!is_dir($Directory) && !mkdir($Directory, 0700, true) && !is_dir($Directory)) {
                throw new RuntimeException('Cannot create application data directory.');
            }
            $Database = new PDO('sqlite:' . $Directory . '/ender-queue.sqlite');
            $Queue = new SqliteTransport($Database, $Ids, $Codec);
            $Queue->Send((new EnvelopeFactory($Ids))->Wrap(new QueueDemoMessage('Hello from Ender')));
            $Message = $Queue->Receive();
            if ($Message !== null) {
                echo $Message->Message->Text . "\n";
                $Queue->Acknowledge($Message);
            }
            
            return (string) ob_get_contents();
        } finally { ob_end_clean(); }
    }
}
