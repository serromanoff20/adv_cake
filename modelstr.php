<?php namespace App\Model;

/**
 * Модель ModelStr
 */
class ModelStr 
{
	
	protected function str_reverse(string $param): string
	{
		$result = '';

		$countCharsets = mb_strlen($param);

		if ($countCharsets <= 1) {
			return $param;
		}
		
		$someWords = [];

		if (preg_match('/\\s/', $param)) {
			$someWords = explode(" ", $param);
		}

		if (str_contains($param, "-")) {
			$someWords = explode("-", $param);
		}

		if (str_contains($param, "`")) {
			$someWords = explode("`", $param);
		}

		if ($someWords !== []) {

			$counter = 0;
			$countWords = count($someWords);
			foreach ($someWords as $word) {
				$counter++;

				$countCharsets = mb_strlen($word);

				for ($i = $countCharsets - 1; $i >= 0; $i--) {
					if (
						($i===$countCharsets - 1 && !preg_match_all('/^\p{L}+$/u', $word))
						|| ($i===$countCharsets - 1 && strpos($word, '«'))
						|| ($i===0 && !preg_match_all('/^\p{L}+$/u', $word) && str_contains($word, "'") || str_contains($word, '"'))
						|| ($i===0 && strpos($word, '»'))
					) {						
						continue;
					}

					$result .= mb_substr($word, $i, 1);
				}

				if (str_contains($param, "-")) {
					if ($counter !== $countWords) $result .= "-";
				} else if (str_contains($param, "`")) {
					if ($counter !== $countWords) $result .= "`";
				} else {
					if ($counter !== $countWords) $result .= " ";
				}
			}

		} else {
			for ($i = $countCharsets - 1; $i >= 0; $i--) {
				$result .= mb_substr($param, $i, 1);
			}
		}

		return $result;
	}
}