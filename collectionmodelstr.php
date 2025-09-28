<?php namespace App\Collections;

require_once "modelstr.php";
require_once "helpers.php";

use App\Model\ModelStr;
use App\Helpers;

/**
 * Коллекция для работы с моделью ModelStr
 */
class CollectionModelStr extends ModelStr
{
	
	public function reverseValueParams(array $params)
	{
		$result = array();

		foreach ($params as $param) {
			$reversedWord = $this->str_reverse($param);
	
			$savedRegistr = Helpers::sevedRegister($param, $reversedWord);		

			$savedPunctuation = Helpers::savedPunctuation($param, $savedRegistr);
	
			$result[] = $savedPunctuation;
		}

		return $result;
	}
}