<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ValidationTest extends TestCase
{
    private const KATEGORIE = ['id' => 2, 'max_personen' => 2];

    private const GUELTIG = [
        'email' => 'gast@example.com',
        'kategorie' => '2',
        'anreise' => '2030-06-10',
        'abreise' => '2030-06-12',
        'zimmer' => '1',
        'erwachsene' => '2',
        'kinder' => '0',
    ];

    private function errors(array $changes) : array
    {
        return validate_booking([...self::GUELTIG, ...$changes], self::KATEGORIE, new DateTimeImmutable('2030-06-01'));
    }

    public function testGueltigeBuchungHatKeineFehler() : void
    {
        self::assertSame([], $this->errors([]));
    }

    public function testAnreiseHeuteIstErlaubt() : void
    {
        self::assertSame([], $this->errors(['anreise' => '2030-06-01', 'abreise' => '2030-06-02']));
    }

    public static function ungueltigeEingaben() : array
    {
        return [
            'E-Mail ohne Domain' => ['email', ['email' => 'gast@']],
            'Anreise vorbei' => ['anreise', ['anreise' => '2030-05-31']],
            'Datum gibt es nicht' => ['anreise', ['anreise' => '2030-02-31']],
            'Abreise vor Anreise' => ['abreise', ['abreise' => '2030-06-09']],
            'keine Nacht' => ['abreise', ['abreise' => '2030-06-10']],
            'zu viele Nächte' => ['abreise', ['abreise' => '2030-07-11']],
            'null Zimmer' => ['zimmer', ['zimmer' => '0']],
            'Text statt Zahl' => ['zimmer', ['zimmer' => '1 OR 1=1']],
            'nur Kinder' => ['erwachsene', ['erwachsene' => '0', 'kinder' => '1']],
            'negative Kinder' => ['kinder', ['kinder' => '-1']],
            'zu viele Personen' => ['zimmer', ['kinder' => '1']],
        ];
    }

    #[DataProvider('ungueltigeEingaben')]
    public function testFehlerStehtAmRichtigenFeld(string $field, array $changes) : void
    {
        self::assertSame([$field], array_keys($this->errors($changes)));
    }

    public function testUnbekannteKategorieWirdAbgelehnt() : void
    {
        self::assertArrayHasKey('kategorie', validate_booking(self::GUELTIG, null, null));
    }

    public function testLeereNachrichtMeldetAlleFelder() : void
    {
        $input = ['vorname' => '', 'nachname' => '', 'email' => '', 'anliegen' => '', 'nachricht' => ''];

        self::assertSame(array_keys($input), array_keys(validate_message($input)));
    }
}
