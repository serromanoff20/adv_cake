<?php namespace App\Unitests;

require_once "collectionmodelstr.php";
require_once "helpers.php";

use App\Collections\CollectionModelStr;
use App\Helpers;

/**
 * 
 */
class UnitTest
{
    private int $passed = 0;
    private int $failed = 0;
    private array $failures = [];    
    
    public function runTests()
    {
        $this->testReverseValueParams();
        $this->testSevedRegister();
        $this->testSavedPunctuation();

        $this->printResults();
    }

    private function testReverseValueParams()
    {
        echo "\n=== Тетирование функции reverseValueParams() ===\n";

        $this->assertEqual(["Tac", "Ьшым"], (new CollectionModelStr())->reverseValueParams(["Cat", "Мышь"]), 'reverseValueParams() - тест 1');
        $this->assertEqual(["esuOh", "кимОД", "tnAhPele", "йЕгрес"], (new CollectionModelStr())->reverseValueParams(["houSe", "домИК", "elEpHant", "сЕргей"]), 'reverseValueParams() - тест с заглавными буквами в середине слова');
        $this->assertEqual(["Olleh Dlrow", "Тевирп Рим"], (new CollectionModelStr())->reverseValueParams(["Hello World", "Привет Мир"]), 'reverseValueParams() - тест с несколькими словами и каждое слово начинается с заглавной');
        $this->assertEqual(["отэ «Кат» отсорп", "si 'dloc' won", "Тевирп, Рим!"], (new CollectionModelStr())->reverseValueParams(["это «Так» просто", "is 'cold' now", "Привет, Мир!"]), 'reverseValueParams() - тест со знаками припенания и кавычками');
        $this->assertEqual(["driht-trap", "nac`t"], (new CollectionModelStr())->reverseValueParams(["third-part", "can`t"]), 'reverseValueParams() - тест с апострофами и дефисами');
    }

    private function testSevedRegister()
    {
        echo "\n=== Тетирование функции sevedRegister() ===\n";

        $this->assertEqual("Tac", Helpers::sevedRegister("Cat", "taC"), 'sevedRegister() - тест 1');
        $this->assertEqual("tnAhPele", Helpers::sevedRegister("elEpHant", "tnaHpEle"), 'sevedRegister() - тест с заглавными буквами в середине слова');
        $this->assertEqual("Тевирп Рим", Helpers::sevedRegister("Привет Мир", "тевирП риМ"), 'sevedRegister() - тест с несколькими словами и каждое слово начинается с заглавной');
        $this->assertEqual("Driht-tRap", Helpers::sevedRegister("Third-pArt", "drihT-trAp"), 'sevedRegister() - тест с дефисом');
        $this->assertEqual("Nac`T", Helpers::sevedRegister("Can`T", "naC`T"), 'sevedRegister() - тест с апострофом');
    }

    private function testSavedPunctuation()
    {
        echo "\n=== Тетирование функции savedPunctuation() ===\n";

        $this->assertEqual("si 'dloc' won", Helpers::savedPunctuation("is 'cold' now", "si dloc won"), 'savedPunctuation() - тест с одиночными ковычками');
        $this->assertEqual("'Ksat' 'Saw' 'Detilpmoc' 'Yllufsseccus'", Helpers::savedPunctuation("'Task' 'Was' 'Complited' 'Successfully'", "Ksat Saw Detilpmoc Yllufsseccus"), 'savedPunctuation() - тест одиночными ковычками в каждом слове и все слова ничинаются с заглавной буквы');
        $this->assertEqual("«Отэ» «Кат» «Отсорп»", Helpers::savedPunctuation("«Это» «Так» «Просто»", "Отэ Кат Отсорп"), 'savedPunctuation() - тест с парными ковычками в каждом слове и все слова ничинаются с заглавной буквы');
        $this->assertEqual("Driht-tRap", Helpers::savedPunctuation("Third-pArt", "Driht-tRap"), 'savedPunctuation() - тест с дефисом');
        $this->assertEqual("nac`t", Helpers::savedPunctuation("can`t", "nac`t"), 'savedPunctuation() - тест с апострофом');
    }


    private function assertEqual($expected, $actual, string $testName): void
    {
        if ($expected === $actual) {
            $this->passed++;
            echo "SUCCESS: $testName\n";
        } else {
            $this->failed++;
            $this->failures[] = [
                'test' => $testName,
                'expected' => (gettype($expected) === 'array') ? implode(", ", $expected) : $expected,
                'actual' => (gettype($actual)  === 'array') ? implode(", ", $actual) : $actual
            ];
            echo "FAIL: $testName\n";
        }
    }

    private function printResults(): void
    {
        echo "\n" . str_repeat('=', 50) . "\n";
        echo "Результат тестирования:\n";
        echo "Прошедшие тест: {$this->passed}\n";
        echo "Провалившие тест: {$this->failed}\n";
        echo "Всего тестов:  " . ($this->passed + $this->failed) . "\n";

        if ($this->failed > 0) {
            echo "\nПровалы:\n";

            foreach ($this->failures as $failure) {
                echo "Ожидается: {$failure['expected']}\n";
                echo "Передатся:   {$failure['actual']}\n";
            }
        }

        if ($this->failed === 0) {
            echo "\nВсе тесты успешно пройдены!\n";
        }
    }
}


echo "Запуск тестов...";

(new UnitTest())->runTests();
