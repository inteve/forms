<?php

declare(strict_types=1);

use Inteve\Types\HexColor;
use Tests\FormAssert;

require __DIR__ . '/../bootstrap.php';


test(function () {
	$input = new Inteve\Forms\ColorInput;
	FormAssert::blank($input);
	FormAssert::render($input, '<input type="color" name="test" id="frm-test" maxlength="7" value="">');
});


test(function () {
	$input = new Inteve\Forms\ColorInput;
	FormAssert::setEmptyValue($input, NULL);
	FormAssert::setValidValue($input, $value = new HexColor('0088ff'), $value, '#0088ff');

	$input = new Inteve\Forms\ColorInput;
	FormAssert::setInvalidValue(
		$input,
		'#0088ff',
		Inteve\Forms\InvalidArgumentException::class,
		'Value of type string is not supported.'
	);
});


test(function () {
	$input = new Inteve\Forms\ColorInput;

	FormAssert::setValidHttpValue($input, '#0088ff', new HexColor('0088ff'));
	FormAssert::setInvalidHttpValue($input, 'invalid', ['Invalid value.']);
});
