<?php

namespace ALY;

class chall1
{
    public static array $male = [
            "Aly",
            "Mohamed",
            "Hassan",
            "Adham",
    ];
public static function male()
{
    self::$male['title'] = 'Mr.';
    
    // Update using array_map

    self::$male = array_map(function ($name, $key) {
        if (is_int($key)){
            return self::$male['title'] . '' . $name;

            }    
            return $name;
        }, self::$male, array_keys(self::$male));
        dump(self::$male);
}
    }

