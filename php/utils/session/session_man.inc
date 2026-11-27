<?php
class SessionMan {
  public static $cname;
  public static $cnumb;

  public static function create_session($name, $email, $min, $max) {
    self::$cname = $name;
    self::$cnumb = rand($min, $max);

    session_start();
    $_SESSION['numLogin'] = $cnumb;
    $_SESSION['userEmail'] = $email;
  }
}
?>
