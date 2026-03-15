<?php
declare(strict_types=1);

namespace Rony539\PhpFramework\example;

use Rony539\PhpFramework\Router;

use Rony539\PhpFramework\Toolkit;

require_once __DIR__."/../vendor/autoload.php";

Toolkit::init();

Router::route(httpMethod: "GET", httpPath: "/ping", handler: function(){
	echo "Pong!";
	return 200;
});

Router::route(httpMethod: "POST", httpPath: "/test", handler: function(){
	if(!Toolkit::checkBodyForm(requiredKeys: ["id"=>"integer", "username"=>"string"]))return 400;

	//Just Imagine there is some logic
	
	return 200;
});

Router::dispatch(requestedHttpMethod: Toolkit::$requestedHttpMethod, requestedHttpPath: Toolkit::$requestedHttpRoute);
