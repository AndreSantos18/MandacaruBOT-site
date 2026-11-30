<?php
abstract class SessionMan {
  public static $cname;
  public static $cnumb;

  public static function start() {
    session_start();
  }

  public static function close() {
    if(isset($_SESSION['numLogin'])) {
      //session_unregister('numLogin');
      unset($_SESSION['numLogin']);
    }
    if(isset($_SESSION['userEmail'])) {
      //session_unregister('userEmail');
      unset($_SESSION['userEmail']);
    }
  }

  public static function create_session($name, $email, $min, $max) {
    self::$cname = $name;
    self::$cnumb = rand($min, $max);

    session_start();
    $_SESSION['numLogin'] = $cnumb;
    $_SESSION['userEmail'] = $email;
  }

  public static function exists() {
    if(isset($_SESSION['numLogin']) or isset($_SESSION['userEmail'])) {
      return true;
    }
    else {
      return false;
    }
  }

  public static function get_error() {
    return $_SESSION['error'];
  }
}
?>
