<?php

declare(strict_types=1);

namespace App\Tests\Service;


use App\Service\LegacyBoxOfficeService;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LegacyBoxOfficeServiceTest  extends TestCase
{
    public function testBadgeFormat(): void
    {
        // Arrange
        $Badging = new LegacyBoxOfficeService;
        // Act 
        $finalBadge = $Badging->formatBadge(['tag' => "test", 'title' => 'Titre']);
        $errorBadge = $Badging->formatBadge(['tag' => null, 'title' => 'Titre']);
        // Assert
        $this->assertSame('[TEST] Titre', $finalBadge);
        $this->assertSame('[STANDARD] Titre', $errorBadge);
    }
    public function testcalculateAverageRating()
    {
        $calculator = new LegacyBoxOfficeService;

        $partial = $calculator->calculateAverageRating([5, null, 4]);
        $null = $calculator->calculateAverageRating([]);

        $this->assertSame(3.0, $partial);
        $this->assertSame(0.0, $null);
    }
    public function testPriceTicketReduction()
    {
        $calculator = new LegacyBoxOfficeService;

        $old_reduct = $calculator->calculateTicketPrice(10, 65, true);

        $this->assertSame(6.0, $old_reduct);
    }
}
