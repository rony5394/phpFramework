<?php

namespace Rony539\PhpFramework;

use Error;
use OpenSwoole\Http\Server as HttpServer;
use OpenSwoole\Http\Request;
use OpenSwoole\Http\Response;
use OpenSwoole\Constant;

class Router {
	/** @var array<string, array<string, array{"handler": callable(Toolkit): int, "middlewares": string[]}>> */
	static protected array $routes = [];
	/** @var array<string, callable> */
	static protected $middlewares = [];

	/** 
	 * @param string[] $middlewares
	 * @param callable(Toolkit): int $handler
	 */
	static public function route(string $httpMethod, string $httpPath, callable $handler, array $middlewares = []): void {
		self::$routes[$httpPath][$httpMethod] = [
			"handler" => $handler,
			"middlewares" => $middlewares
		];
	}

	/**
	 * @param callable(): ?int $handler
	 * TODO: add the request stuff
	 */
	static public function middleware(string $name, callable $handler): void {
		self::$middlewares[$name] = $handler;
	}

	static public function dispatch(Request $request, Response $response):void {
		$requestedUri = $request->server["request_uri"];
		$requestedMethod = $request->getMethod();

		if(!is_string($requestedUri) || !is_string($requestedMethod)){
			$response->status(500, "Internal Server Error");
			// TODO: Add log
			$response->end("Internal Server Error");
			return;
		}

		if(!isset(self::$routes[$requestedUri])){
			$response->status(404, "Not Found");
			$response->end("Not Found");
			return;
		}

		if(!isset(self::$routes[$requestedUri][$requestedMethod])){
			$response->status(405, "Method Not Allowed");
			$response->end("Method Not Allowed");
			return;
		}

		ob_start();

		$toolkit = new Toolkit($request, $response);

		$requestedMiddlewares = self::$routes[$requestedUri][$requestedMethod]["middlewares"];
		foreach($requestedMiddlewares as $requestedMiddlewareName){
			if(!isset(self::$middlewares[$requestedMiddlewareName])){
				$response->status(500, "Internal Server Error");
				// TODO: Add Log
				ob_end_clean();
				$response->end("Internal Server Error");
				return;
			}
			$middlewareRes = self::$middlewares[$requestedMiddlewareName]();
			if(!is_integer($middlewareRes) && !is_null($middlewareRes)){
				$response->status(500, "Internal Server Error");
				// TODO: Add log
				ob_end_clean();
				$response->end();
				return;
			}

			if($middlewareRes != null){
				$output = ob_get_clean();
				if($output !== false){
					$response->status($middlewareRes);
					$response->end($output);
					return;
				}
				$response->status(500, "Internal Server Error");
				// TODO: Add log
				$response->end();
				return;
			}
		};

		$responseCode = self::$routes[$requestedUri][$requestedMethod]["handler"]($toolkit);

		// This is here for the case when user returns something else that int.
		if(gettype($responseCode) != "integer"){
			$response->status(500, "Internal Server Error");
			// TODO: Add log
			$response->end("Internal Server Error");
			ob_end_clean();
			return;
		}
		$response->status($responseCode);


		$output = ob_get_clean();
		if($output === false){
			$response->status(500, "Internal Server Error");;
			// TODO: Add log
			$response->end("Internal Server Error");
			ob_end_clean();
			return;
		}
		$response->end($output);
	}

	static public function server(string $ip, int $port, array $settings){
		/* if(!extension_loaded("openswoole")) */
		/* 	throw new Error("Openswoole extension is not loaded and required for calling Router::server if you want to use normal http router call Router::dispatch."); */


		$additionalFlags = 0;
		if(isset($settings["ssl_cert_file"])){
			if(Constant::SSL === null)
				throw new Error("SSL insn't supported on this runtime. Try recompiling openswoole with --enable-openssl.");
			$additionalFlags |= Constant::SSL;
		}

		$server = new HttpServer($ip, $port, sockType: Constant::TCP | $additionalFlags);
		$server->on("Request", function (Request $request, Response $response)
		{
			Router::dispatch($request, $response);
		});

		$server->set($settings);
		$server->start();
	}
}
