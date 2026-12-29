<?php

namespace Tests\Unit;

use App\Http\Controllers\ReaderController;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

class ReadingSelectionTest extends TestCase
{
    public function test_reading_variants_are_selected_once_in_mondai_order(): void
    {
        $reader = new ReaderController();
        $select = new ReflectionMethod($reader, 'selectSectionPages');
        $pages = [];
        foreach (range(29, 14) as $number) {
            $pages[] = (object) ['question' => "[Q$number] first"];
            $pages[] = (object) ['question' => "[$number] second"];
        }

        foreach ([
            'Q4' => [3 => range(18, 21), 4 => range(22, 24), 5 => range(25, 27), 6 => [28, 29]],
            'Q5' => [3 => range(14, 17), 4 => [18, 19], 5 => [20, 21]],
        ] as $level => $sections) {
            $type = (object) ['type' => "$level Read"];
            foreach ($sections as $mondai => $expected) {
                $section = (object) ['name' => "mondai $mondai", 'count' => $mondai === 3 ? 4 : 2];
                foreach ([$pages, array_reverse($pages)] as $index => $ordered) {
                    $result = $select->invoke($reader, collect($ordered), $type, $section, 0);
                    self::assertSame($expected, $result->pluck('reading_number')->all());
                    foreach ($expected as $position => $number) {
                        self::assertSame($index ? "[$number] second" : "[Q$number] first", $result[$position]->question);
                    }
                }
            }
        }
    }
}
