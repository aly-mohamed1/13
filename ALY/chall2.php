<?php
namespace ALY;
class chall2 extends chall1
{
public static array $female = [
            "Noureen",
            "Mariam",
            "Jomana",
            "Hana"
    ];
public static function add()
{
    self::$female['title'] = 'Miss.';
    
    self::$female = array_map(function ($name, $key) {
        if (is_int($key)){
            return self::$female['title'] . '' . $name;
        }
        return $name;
    }, self::$female, array_keys(self::$female));
    dump(self::$female);
}

}