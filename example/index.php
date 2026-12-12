<?php
declare(strict_types=1);
namespace Rony539\PhpFramework\Example;

use Rony539\PhpFramework\Router;
use Rony539\PhpFramework\Toolkit;
use Rony539\PhpFramework\Validator as V;

require_once __DIR__ . "/../vendor/autoload.php";

Router::route(httpMethod: "GET", httpPath: "/ping", handler: function() {
	echo "pong!";
	return 200;
});

Router::route(httpMethod: "GET", httpPath: "/whoami", handler: function(Toolkit $toolkit){
	echo "You are: " .
	$toolkit->remoteAddr
	. "\n";
	return 200;
});

Router::route(httpMethod: "GET", httpPath: "/wrong", handler: function() {
	echo "hello!";
	// Notice the missing return.
});

Router::route(httpMethod: "GET", httpPath: "/cookie", handler: function(Toolkit $toolkit) {
	if(!$cookies = $toolkit->requestCookie){
		echo "Not a single cookie found.";
		$toolkit->setCookie(key: "csrf", value: uniqid(), expire: time() + 300);
		return 200;
	}

	$output = "Found following cookies\n";
	foreach($cookies as $name => $value){
		$output .= "$name = $value";
	}

	echo $output;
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
		"zipcode"=> V::nullable(V::int()),
		]))) return 400;


	//Just Imagine there is some logic
	return 200;
});

Router::server(ip: "127.0.0.1", port: 6969, settings: []);
/* You can enable ssl by:
 Router::server(ip: "127.0.0.1", port: 6969, settings: [
 	"ssl_cert_file"=> "/path/to/cert.pem",
	"ssl_key_file"=> "/path/to/key.pem"]);
*/
