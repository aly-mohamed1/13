<?php
namespace ALY;
class chall3
{
    public static array $num = [
        5,
        4,
        9,
        2,
        10
    ];
public static function calc()
    {
        // Square each number using array_map
        self::$num = array_map(function ($value) {
            return $value ** 2;
        }, self::$num);

        dump(self::$num);
    }
}





