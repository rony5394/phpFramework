<?php

namespace Rony539\PhpFramework;

use OpenSwoole\Http\Request;
use OpenSwoole\Http\Response;

class Toolkit{

	public string $requestedHttpMethod;
	public string $requestedHttpRoute;
	public string $remoteAddr;
	public string $remotePort;
	public ?object $requestJsonBodyParsed;
	/** @var array<string, string> $requestHeaders */
	public array $requestHeaders;
	/** @var array<string, string> $cookie */
	public ?array $requestCookie;
	public ?array $queryParameters;
	//TODO: find a better name
	public ?array $post;
	private Response $response;

	function __construct(Request $request, Response $response)
	{
		$this->requestedHttpRoute = $request->server["request_uri"];
		$this->requestedHttpMethod = $request->getMethod();
		$this->remoteAddr = $request->server["remote_addr"];
		$this->remotePort = $request->server["remote_port"];
		$this->requestJsonBodyParsed = json_decode($request->getContent());
		$this->requestCookie = $request->cookie;
		$this->requestHeaders = $request->header;
		$this->queryParameters = $request->get;
		$this->post = $request->post;
		$this->response = $response;
	}

	public function setHeader(string $key, string $value): void{
		$this->response->header($key, $value);
	}
	
	public function setCookie(string $key, string $value = "", int $expire = 0, bool $secure = true, bool $onlyForRequests = false, string $ss = ""): void{
		$this->response->cookie(key: $key, value: $value, expire: $expire, path: "", domain: "", secure: $secure, httpOnly: $onlyForRequests, sameSite: $ss, priority: "");
	}

/* 	static function init(): void { */
/* 		self::$requestedHttpRoute = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); */
/* 		self::$requestedHttpMethod = $_SERVER['REQUEST_METHOD']; */
/**/
/* 		$body = json_decode(file_get_contents("php://input")); */
/**/
/* 		self::$requestJsonBodyParsed = isset($body) ? $body : null; */
/* 	} */
/**/
/* 	public function checkBodyForm(array | object $requiredKeys): bool { */
/* 		$body = []; */
/* 		if(isset($_REQUEST))$body = $_REQUEST; */
/* 		if(isset(self::$requestJsonBodyParsed))$body = self::$requestJsonBodyParsed; */
/**/
/* 		return self::checkObjectForm($requiredKeys, $body); */
/* 	} */
/**/
/* 	static function checkObjectForm(array | object $requiredKeys, array | object $data): bool { */
/* 		$requiredKeys = (array) $requiredKeys; */
/* 		$data = (array) $data; */
/**/
/* 		foreach ($requiredKeys as $requiredKey => $requiredType) { */
/**/
/* 			if(!isset($data[$requiredKey]))return false; */
/**/
/* 			if(is_array($data[$requiredKey])){ */
/* 				if(!self::checkObjectForm($requiredType, $data[$requiredKey])) return false; */
/* 				continue; */
/* 			} */
/**/
/* 				if(str_starts_with($requiredType, "!")){ */
/* 					if(gettype($data[$requiredKey]) == substr($requiredType,1)) return false; */
/* 				} */
/* 				elseif(gettype($data[$requiredKey]) != $requiredType) return false; */
/* 		} */
/* 		return true; */
/* 	} */
/**/
}
