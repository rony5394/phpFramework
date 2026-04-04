<?php

declare(strict_types=1);
namespace Rony539\PhpFramework;

require_once __DIR__."/../vendor/autoload.php";


class Validator {

	static public function checkBodyForm(array | object $requiredKeys): bool {
		$body = json_decode(file_get_contents("php://input"));

		return self::checkObjectForm($requiredKeys, $body);
	}
	static public function checkObjectForm(array $schema, $data): bool {

		if($schema["primary"] === "literal"){
			if($data !== $schema["secondary"]) return false;
			return true;
		};

		if($schema["primary"] === "union"){
			return self::checkObjectForm($schema["secondary"], $data) || self::checkObjectForm($schema["teriary"], $data);
		}

		$type = gettype($data);
		if(is_object($data)) $data = (array) $data;

		// For the case someone passed {"idk": null} as ["idk"=> null]
		if($type === "array" && !array_is_list($data)) $type = "object";
		if($schema["primary"] !== "optional" && $type !== self::normalizeTypes($schema["primary"])) return false;

		switch($type){
		case "object":
			foreach($schema["secondary"] as $skey => $svalue){
				if($svalue["primary"] === "NULL" && @$data[$skey] == null) continue;

				if($svalue["primary"] === "optional"){
					if(@$data[$skey] === null) continue;

					if(self::checkObjectForm($svalue["secondary"], $data[$skey])) continue;
					return false;
				}

				if(!array_key_exists($skey, $data)) return false;
				if(!self::checkObjectForm($svalue, $data[$skey])) return false;
			}
		break;
		case "array":
			foreach($data as $value){
				if(!self::checkObjectForm($schema["secondary"], $value)) return false;
			}
		break;
		}

		return true;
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
