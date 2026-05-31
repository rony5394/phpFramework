<?php

declare(strict_types=1);
namespace Rony539\PhpFramework;

require_once __DIR__."/../vendor/autoload.php";


class Validator {

	static public function checkBodyForm(array | object $requiredKeys): bool {
		$body = json_decode(file_get_contents("php://input"));

		return self::checkObjectForm($requiredKeys, $body);
	}
	static public function checkObjectForm(array $schema, mixed $data): bool {
		switch($schema["primary"]){
			case 'literal':
				if($data !== $schema["secondary"]) return false;
				return true;
			case 'union':
				return self::checkObjectForm($schema["secondary"], $data) || self::checkObjectForm($schema["teriary"], $data);
			case 'object':
				foreach($schema["secondary"] as $skey => $svalue){
					if(!self::checkObjectForm($svalue, @((array)$data)[$skey])) return false;
				}
				return true;

			case 'array':
				foreach($data as $item){
					if(!self::checkObjectForm($schema["secondary"], $item)) return false;
				}
				return true;
			case 'optional':
				return gettype($data) == "NULL" || self::checkObjectForm($schema["secondary"], $data);
		}

		if (gettype($data) === self::normalizeTypes($schema["primary"])) return true;

		return false;
	}

	static private function normalizeTypes(string $type): string{
			return match($type){
				"bool" => "boolean",
				"int" => "integer",
				"float" => "double",
				"map" => "object",
				default => $type
			};
	}

	static public function string(): array{return ["primary"=>"string"];}
	static public function int(): array{return ["primary"=>"integer"];}
	static public function float(): array{return ["primary"=>"double"];}
	static public function null(): array{return ["primary"=>"NULL"];}
	static public function object(array $object): array{return ["primary"=>"object", "secondary"=>$object];}
	static public function arrayOf(array $array): array{return ["primary"=>"array", "secondary"=>$array];} 
	static public function literal(int | float | string | bool $literal): array{return ["primary"=> "literal", "secondary"=> $literal];}
	static public function union(array $left, array $right): array{return ["primary"=>"union", "secondary"=>$left, "teriary"=>$right];}
	static public function optional(array $type): array{return ["primary"=>"optional", "secondary"=>$type];}
}
