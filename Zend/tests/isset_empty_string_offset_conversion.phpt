--TEST--
isset() and empty() use the original string if an error handler changes it during offset conversion
--FILE--
<?php
$s = 'abc';
set_error_handler(static function () use (&$s) {
    $s = 'a0';
    return true;
}, E_DEPRECATED);

/* Only the original string has a byte at offset 2. */
$offset = 2.5;
var_dump(isset($s[$offset]));
var_dump($s);

/* Both strings have the same length, but only the replacement ends in '0'. */
$s = 'ab';
$offset = -1.5;
var_dump(empty($s[$offset]));
var_dump($s);

restore_error_handler();
?>
--EXPECT--
bool(true)
string(2) "a0"
bool(false)
string(2) "a0"
