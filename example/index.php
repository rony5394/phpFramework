<?php
declare(strict_types=1);

namespace Rony539\PhpFramework\example;

use Rony539\PhpFramework\Router;

use Rony539\PhpFramework\Toolkit;
use Rony539\PhpFramework\Validator as V;

require_once __DIR__."/../vendor/autoload.php";

Toolkit::init();

Router::route(httpMethod: "GET", httpPath: "/ping", handler: function(){
	echo "Pong!";
	return 200;
});

Router::route(httpMethod: "POST", httpPath: "/test", handler: function(){
	if(!V::checkBodyForm(V::object([
		"id"=> V::int(),
		"username"=> V::string(),
		"roles"=> V::arrayOf(
			V::string()
		),
		"password"=> V::object([
			"algo"=> V::string(),
			"hash"=> V::string(),
		]),
		"country"=> V::union(V::literal("AU"), V::literal("UK")),
		"zipcode"=> V::optional(V::int()),
		]))) return 400;


	//Just Imagine there is some logic

	return 200;
});


Router::dispatch(requestedHttpMethod: Toolkit::$requestedHttpMethod, requestedHttpPath: Toolkit::$requestedHttpRoute);
