<?php
class CookieCooker {
  public static $cname;
  public static $cnumb;

  public static function cookiefy($name, $min, $max) {
    self::$cname = $name;
    self::$cnumb = rand($min, $max);

    setcookie(self::$cname, self::$cnumb);
  }
}
?>
