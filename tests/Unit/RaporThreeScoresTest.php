<?php

namespace Tests\Unit;

use App\Models\RaporPagelaran;
use Illuminate\Events\Dispatcher;
use PHPUnit\Framework\TestCase;

class RaporThreeScoresTest extends TestCase
{
    public function test_three_scores_use_equal_weights_and_ignore_legacy_scores(): void
    {
        $previous = RaporPagelaran::getEventDispatcher();
        RaporPagelaran::setEventDispatcher(new Dispatcher());
        RaporPagelaran::clearBootedModels();

        try {
            $rapor = new RaporPagelaran([
                'nilai_wiraga' => 90, 'nilai_wirama' => 80, 'nilai_wirasa' => 70,
                'nilai_kehadiran' => 0, 'nilai_penampilan' => 0,
            ]);
            $fire = new \ReflectionMethod($rapor, 'fireModelEvent');
            $fire->invoke($rapor, 'saving');
            self::assertEquals(80, $rapor->nilai_akhir);
            self::assertSame('Sangat Baik', $rapor->predikat);
            self::assertTrue($rapor->lulus);

            $rapor->fill(['nilai_wiraga' => 59, 'nilai_wirama' => 60, 'nilai_wirasa' => 60]);
            $fire->invoke($rapor, 'saving');
            self::assertEquals(59.67, $rapor->nilai_akhir);
            self::assertFalse($rapor->lulus);

            $legacy = new RaporPagelaran(['nilai_akhir' => 85, 'predikat' => 'Sangat Baik', 'lulus' => true]);
            $fire->invoke($legacy, 'saving');
            self::assertEquals(85, $legacy->nilai_akhir);
        } finally {
            RaporPagelaran::clearBootedModels();
            if ($previous) {
                RaporPagelaran::setEventDispatcher($previous);
            } else {
                RaporPagelaran::unsetEventDispatcher();
            }
        }
    }
}
