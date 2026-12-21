--TEST--
Unserialize rejects references to restricted properties and preserves ordinary references
--FILE--
<?php
class Example {
    public readonly int $id;
    public private(set) int $limited;
    public $hooked {
        set { $this->hooked = $value; }
    }
    public int $ordinary;
}

foreach (['id', 'limited', 'hooked'] as $name) {
    $key = serialize($name);
    var_dump(@unserialize('a:2:{i:0;O:7:"Example":1:{' . $key . 'i:1;}i:1;R:3;}'));
    var_dump(@unserialize('a:2:{i:0;i:1;i:1;O:7:"Example":1:{' . $key . 'R:2;}}'));
}

$obj = new Example;
$obj->ordinary = 1;
$copy = unserialize(serialize([$obj, &$obj->ordinary]));
$copy[1] = 2;
var_dump($copy[0]->ordinary);
?>
--EXPECT--
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)
int(2)
