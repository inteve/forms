<?php

declare(strict_types=1);

use Inteve\Types\Decimal;
use Tests\FormAssert;

require __DIR__ . '/../bootstrap.php';


test(function () {
	$input = new Inteve\Forms\DecimalInput;
	FormAssert::blank($input);
	FormAssert::render($input, '<input type="text" name="test" id="frm-test" value="" style="width:auto">');
});


test(function () {
	$input = new Inteve\Forms\DecimalInput;
	FormAssert::setEmptyValue($input, NULL);
	FormAssert::setValidValue($input, $value = Decimal::from('10.25'), $value, '10,25');

	$input = new Inteve\Forms\DecimalInput;
	FormAssert::setInvalidValue(
		$input,
		'10.25',
		Inteve\Forms\InvalidArgumentException::class,
		'Value of type string is not supported.'
	);
});


test(function () {
	$input = new Inteve\Forms\DecimalInput(NULL, 2);

	FormAssert::setValidHttpValue($input, '', NULL);
	FormAssert::setValidHttpValue($input, '10,25', Decimal::from(10.25, 2));
	FormAssert::setValidHttpValue($input, '1 000.5', Decimal::from(1000.5, 2));
	FormAssert::setInvalidHttpValue($input, 'invalid', ['Invalid value.']);
});
