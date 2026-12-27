<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Utils\Pagination;

final class PaginationTest extends TestCase
{
    public function testCalculeLeNombreDePagesEtLeDecalage(): void
    {
        $pagination = new Pagination(23, 5, 3);

        $this->assertSame(5, $pagination->getTotalPages());
        $this->assertSame(3, $pagination->getCurrentPage());
        $this->assertSame(5, $pagination->getPerPage());
        $this->assertSame(23, $pagination->getTotalItems());
        $this->assertSame(10, $pagination->getOffset());
    }

    public function testUneListeVideADejaUnePage(): void
    {
        $pagination = new Pagination(0, 5);

        $this->assertSame(1, $pagination->getTotalPages());
        $this->assertSame(1, $pagination->getCurrentPage());
        $this->assertSame(0, $pagination->getOffset());
    }

    public function testUnePageInvalideRevientEntrePremiereEtDerniere(): void
    {
        $cas = [
            'abc' => 1,   // pas un nombre
            '-5'  => 1,   // négatif
            '0'   => 1,
            '999' => 3,   // trop grand -> dernière page
            '2'   => 2,
        ];

        foreach ($cas as $demande => $attendu) {
            $pagination = new Pagination(12, 5, $demande);
            $this->assertSame($attendu, $pagination->getCurrentPage(), "page demandée : $demande");
        }
    }

    public function testNombreParPageAuMoinsUn(): void
    {
        $pagination = new Pagination(10, 0);

        $this->assertSame(1, $pagination->getPerPage());
        $this->assertSame(10, $pagination->getTotalPages());
    }

    public function testPasDeLiensQuandUneSeulePage(): void
    {
        $this->assertSame('', (new Pagination(3, 5))->render('/'));
    }

    public function testLiensAvecAncreEtPageCourante(): void
    {
        $html = (new Pagination(12, 5, 2))->render('/', 'ranking');

        $this->assertStringContainsString('href="/?page=1#ranking"', $html);
        $this->assertStringContainsString('href="/?page=3#ranking"', $html);
        $this->assertStringContainsString('aria-current="page"', $html);
        $this->assertStringContainsString('rel="prev"', $html);
        $this->assertStringContainsString('rel="next"', $html);
    }

    public function testPrecedentGriseSurLaPremierePage(): void
    {
        $html = (new Pagination(12, 5, 1))->render('/');

        $this->assertStringNotContainsString('rel="prev"', $html);
        $this->assertStringContainsString('pagination-prev is-disabled', $html);
    }

    public function testLadresseEstEchappee(): void
    {
        $html = (new Pagination(12, 5, 1))->render('/"><script>');

        $this->assertStringNotContainsString('<script>', $html);
    }
}
