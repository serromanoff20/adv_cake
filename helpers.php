<?php namespace App;

/**
 * Класс-помощник. Содержит в себе только статичные функции.
 */
class Helpers
{
	
	public static function sevedRegister(string $word, string $reversedWord): string
	{
		$result = array();

		$arrayWord = mb_str_split($word);

		preg_match_all('/[\p{P}\p{S}]/u', $word, $matches);
		$countSymbols = count($matches[0]);		

		$arrayReversedWord = mb_str_split($reversedWord);

		$counter = $countSymbols;
		$arrKeysWithUpperCharset = [];
		foreach ($arrayWord as $index => $value) {
			if (preg_match('/[\p{P}\p{S}]/u', $value) && !str_contains($value, "-") && !str_contains($value, "`")) $counter--;

			if (preg_match('/[A-Z]/', $value) === 1 || preg_match('/[А-ЯЁ]/u', $value) === 1) {
				$arrKeysWithUpperCharset[] = ($countSymbols === 0 || $index === 0) ? $index : $index - $countSymbols + $counter;
			}
		}

		array_map(function($key, $value) use (&$result) {
			$result[$key] = isset($value) ? mb_strtolower($value) : null;
		}, array_keys($arrayWord), array_values($arrayReversedWord));

		foreach ($arrKeysWithUpperCharset as $key) {		
			if (isset($result[$key])) {
				$result[$key] = mb_strtoupper($result[$key]);
			}
		}
		return implode($result);
	}

	public static function savedPunctuation(string $word, string $reversedWord): string
	{
		$arrayWord = mb_str_split($word);

		$arrayReversedWord = mb_str_split($reversedWord);

		$symbols = [];
		foreach ($arrayWord as $index => $value) {
			if (!preg_match('/^\p{L}+$/u', $value) && !preg_match('/\\s/', $value) && !str_contains($value, "-") && !str_contains($value, "`")) {

				$symbols[$index] = $value;
			}
		}

		foreach ($symbols as $index => $symbol) {	
			if (isset($arrayWord[$index])) {
				array_splice(
					$arrayReversedWord,
					$index,
					0,
					$symbol
				);
			}

		}

		return implode($arrayReversedWord);
	}
}

?>