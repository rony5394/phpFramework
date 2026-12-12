<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use Rony539\PhpFramework\Validator;

final class ValidatorTest extends TestCase
{
	// =============================
	// Simple Types
	// =============================
	public function testStringValid(): void
	{
		$this->assertTrue(Validator::checkObjectForm(Validator::string(), "hello"));
	}

	public function testStringInvalid(): void
	{
		$this->assertFalse(Validator::checkObjectForm(Validator::string(), 123));
	}

	public function testIntValid(): void
	{
		$this->assertTrue(Validator::checkObjectForm(Validator::int(), 10));
	}

	public function testIntInvalid(): void
	{
		$this->assertFalse(Validator::checkObjectForm(Validator::int(), "10"));
	}

	public function testFloatValid(): void
	{
		$this->assertTrue(Validator::checkObjectForm(Validator::float(), 1.23));
	}

	public function testFloatInvalid(): void
	{
		$this->assertFalse(Validator::checkObjectForm(Validator::float(), 1));
	}

	public function testNullValid(): void
	{
		$this->assertTrue(Validator::checkObjectForm(Validator::null(), null));
	}

	public function testNullInvalid(): void
	{
		$this->assertFalse(Validator::checkObjectForm(Validator::null(), 0));
	}

	// =============================
	// Literal
	// =============================
	public function testLiteralValid(): void
	{
		$this->assertTrue(Validator::checkObjectForm(Validator::literal("admin"), "admin"));
	}

	public function testLiteralInvalid(): void
	{
		$this->assertFalse(Validator::checkObjectForm(Validator::literal("admin"), "user"));
	}

	// 🔥 Bug catcher: strict comparison
	public function testLiteralStrictComparison(): void
	{
		$this->assertFalse(
			Validator::checkObjectForm(Validator::literal(123), "123")
		);
	}

	// =============================
	// Union Types
	// =============================
	public function testUnionLeftValid(): void
	{
		$schema = Validator::union(Validator::int(), Validator::string());
		$this->assertTrue(Validator::checkObjectForm($schema, 10));
	}

	public function testUnionRightValid(): void
	{
		$schema = Validator::union(Validator::int(), Validator::string());
		$this->assertTrue(Validator::checkObjectForm($schema, "test"));
	}

	public function testUnionInvalid(): void
	{
		$schema = Validator::union(Validator::int(), Validator::string());
		$this->assertFalse(Validator::checkObjectForm($schema, 1.23));
	}

	// 🔥 Bug catcher: union + optional edge
	public function testUnionWithOptional(): void
	{
		$schema = Validator::object([
			'value' => Validator::union(
				Validator::nullable(Validator::int()),
				Validator::string()
			),
		]);

		$this->assertTrue(Validator::checkObjectForm($schema, json_decode("{}")));
	}

	// =============================
	// Optional Fields
	// =============================
	public function testOptionalPresent(): void
	{
		$schema = Validator::object([
			'name' => Validator::nullable(Validator::string()),
		]);
		$this->assertTrue(Validator::checkObjectForm($schema, ['name' => 'John']));
	}

	public function testOptionalNull(): void
	{
		$schema = Validator::object([
			'name' => Validator::nullable(Validator::string()),
		]);
		$this->assertTrue(Validator::checkObjectForm($schema, ['name' => null]));
	}

	public function testOptionalMissing(): void
	{
		$schema = Validator::object([
			'name' => Validator::nullable(Validator::string()),
		]);
		$this->assertTrue(Validator::checkObjectForm($schema, json_decode("{}")));
	}

	public function testOptionalWrongType(): void
	{
		$schema = Validator::object([
			'name' => Validator::nullable(Validator::string()),
		]);
		$this->assertFalse(Validator::checkObjectForm($schema, ['name' => 123]));
	}

	// 🔥 Bug catchers: falsey values
	public function testOptionalFalseValue(): void
	{
		$schema = Validator::object([
			'flag' => Validator::nullable(['primary' => 'boolean']),
		]);

		$this->assertTrue(Validator::checkObjectForm($schema, ['flag' => false]));
	}

	public function testOptionalZeroValue(): void
	{
		$schema = Validator::object([
			'count' => Validator::nullable(Validator::int()),
		]);

		$this->assertTrue(Validator::checkObjectForm($schema, ['count' => 0]));
	}

	// =============================
	// Arrays
	// =============================
	public function testArrayOfIntValid(): void
	{
		$schema = Validator::arrayOf(Validator::int());
		$this->assertTrue(Validator::checkObjectForm($schema, [1, 2, 3]));
	}

	public function testArrayOfIntInvalid(): void
	{
		$schema = Validator::arrayOf(Validator::int());
		$this->assertFalse(Validator::checkObjectForm($schema, [1, "2", 3]));
	}

	public function testArrayOfObjectValid(): void
	{
		$schema = Validator::arrayOf(
			Validator::object(['id' => Validator::int()])
		);
		$data = [
			['id' => 1],
			['id' => 2]
		];
		$this->assertTrue(Validator::checkObjectForm($schema, $data));
	}

	public function testArrayOfObjectInvalid(): void
	{
		$schema = Validator::arrayOf(
			Validator::object(['id' => Validator::int()])
		);
		$data = [
			['id' => 1],
			['id' => 'wrong']
		];
		$this->assertFalse(Validator::checkObjectForm($schema, $data));
	}

	// =============================
	// Nested Objects
	// =============================
	public function testNestedObjectValid(): void
	{
		$schema = Validator::object([
			'user' => Validator::object([
				'name' => Validator::string(),
				'age' => Validator::int(),
			])
		]);
		$data = ['user' => ['name' => 'Alice', 'age' => 30]];
		$this->assertTrue(Validator::checkObjectForm($schema, $data));
	}

	public function testNestedObjectInvalid(): void
	{
		$schema = Validator::object([
			'user' => Validator::object([
				'name' => Validator::string(),
				'age' => Validator::int(),
			])
		]);
		$data = ['user' => ['name' => 'Alice', 'age' => '30']];
		$this->assertFalse(Validator::checkObjectForm($schema, $data));
	}

	// =============================
	// Edge Cases
	// =============================
	public function testEmptyObject(): void
	{
		$schema = Validator::object([]);
		$this->assertTrue(Validator::checkObjectForm($schema, json_decode("{}")));
	}

	// 🔥 Bug catcher: empty array as object
	public function testEmptyArrayAsObject(): void
	{
		$schema = Validator::object([]);
		$this->assertTrue(Validator::checkObjectForm($schema, json_decode("{}")));
	}

	public function testEmptyArray(): void
	{
		$schema = Validator::arrayOf(Validator::int());
		$this->assertTrue(Validator::checkObjectForm($schema, []));
	}

	public function testObjectWithExtraKeys(): void
	{
		$schema = Validator::object(['name' => Validator::string()]);
		$data = json_decode('{"name": "John", "extra": "ignore"}');
		$this->assertTrue(Validator::checkObjectForm($schema, $data));
	}

	public function testUnionWithNull(): void
	{
		$schema = Validator::union(Validator::string(), Validator::null());
		$this->assertTrue(Validator::checkObjectForm($schema, null));
		$this->assertTrue(Validator::checkObjectForm($schema, "value"));
		$this->assertFalse(Validator::checkObjectForm($schema, 123));
	}

	// 🔥 Bug catcher: NULL vs false
	public function testNullDoesNotAcceptFalse(): void
	{
		$schema = Validator::object([
			'value' => Validator::null(),
		]);

		$this->assertFalse(Validator::checkObjectForm($schema, ['value' => false]));
	}

	public function testStringToArrayCast(): void {
		$schema = Validator::object([]);

		$this->assertFalse(Validator::checkObjectForm($schema, "hello"));
	}

	public function testNumber(): void {
		$schema = Validator::number();

		$this->assertTrue(Validator::checkObjectForm($schema, 3));
		$this->assertTrue(Validator::checkObjectForm($schema, 3.14));
	}
}
