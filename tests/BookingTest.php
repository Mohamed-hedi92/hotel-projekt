<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class BookingTest extends TestCase
{
    private array $kategorie;

    protected function setUp() : void
    {
        db_query('DELETE FROM buchungen');
        $this->kategorie = db_first('SELECT * FROM zimmerkategorien WHERE name = ?', ['Luxus Zimmer']);
        self::assertSame(3, $this->kategorie['anzahl_zimmer']);
    }

    private function book(string $anreise, string $abreise, int $zimmer, int $id = 0) : ?int
    {
        return save_booking([
            'email' => "o'neil@example.com",
            'kategorie' => (string) $this->kategorie['id'],
            'anreise' => $anreise,
            'abreise' => $abreise,
            'zimmer' => (string) $zimmer,
            'erwachsene' => '1',
            'kinder' => '0',
        ], $id);
    }

    public function testPreisWirdAusNaechtenUndZimmernBerechnet() : void
    {
        $id = $this->book('2030-06-10', '2030-06-13', 2);
        $buchung = db_first('SELECT * FROM buchungen WHERE id = ?', [$id]);

        self::assertSame(18900 * 3 * 2, $buchung['gesamtpreis_cent']);
        self::assertSame("o'neil@example.com", $buchung['email']);
    }

    public function testAusgebuchteKategorieWirdAbgelehnt() : void
    {
        self::assertNotNull($this->book('2030-06-10', '2030-06-13', 3));
        self::assertNull($this->book('2030-06-12', '2030-06-14', 1));
        self::assertCount(1, db_select('SELECT id FROM buchungen'));
    }

    public function testAnreiseAmAbreisetagIstMoeglich() : void
    {
        self::assertNotNull($this->book('2030-06-10', '2030-06-13', 3));
        self::assertNotNull($this->book('2030-06-13', '2030-06-14', 3));
    }

    public function testBuchungenNacheinanderZaehlenNichtDoppelt() : void
    {
        $this->book('2030-06-10', '2030-06-12', 2);
        $this->book('2030-06-12', '2030-06-14', 2);

        self::assertNotNull($this->book('2030-06-10', '2030-06-14', 1));
        self::assertNull($this->book('2030-06-11', '2030-06-12', 1));
    }

    public function testBearbeitenZaehltDieEigeneBuchungNichtMit() : void
    {
        $id = $this->book('2030-06-10', '2030-06-13', 3);

        self::assertSame($id, $this->book('2030-06-11', '2030-06-14', 3, $id));
        self::assertSame('2030-06-14', db_first('SELECT abreise FROM buchungen WHERE id = ?', [$id])['abreise']);
    }

    public function testNaechteStimmenAuchBeiZeitumstellung() : void
    {
        self::assertSame(2, count_nights(parse_date('2030-03-30'), parse_date('2030-04-01')));
    }
}
