<?php

namespace Rony539\PhpFramework;

class Toolkit{
	// I like this syntax :D
	static public string $requestedHttpMethod;
	static public string $requestedHttpRoute;

	static public ?object $requestJsonBodyParsed;

	static function init(): void {
		self::$requestedHttpRoute = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
		self::$requestedHttpMethod = $_SERVER['REQUEST_METHOD'];
	}

}
