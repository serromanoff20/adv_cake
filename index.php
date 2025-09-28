<?php namespace App;

require_once "collectionmodelstr.php";

use App\Collections\CollectionModelStr;

/**
 * 
 */
class Main
{
	private array $params = [];
	
	public function __construct(array $argv)
	{
		$args = $argv ?? [];

		$this->prepareParams($args);
	}

	private function prepareParams(array $args): void
	{
		foreach ($args as $index => $arg) {
			if ($index === 0) continue;

			$this->params[] = $arg;
		}
	}

	public function getReverseValueParams(): array
	{
		return (new CollectionModelStr())->reverseValueParams($this->params);
	}

	public function getParams(): array
	{
		return $this->params;
	}
}


$result = (new Main($argv))->getReverseValueParams();

var_dump($result);

exit;
