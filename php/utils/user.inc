<?php

class User {
  private $id;
  private $name;
  private $username;
  private $role_id;
  private $email;
  private $passwd;

  public function __construct( $id, $name, $username, $role_id, $email, $passwd) {
    $this->id = $id;
    $this->name = $name;
    $this->username = $username;
    $this->role_id = $role_id;
    $this->email = $email;
    $this->passwd = $passwd;
  }

  public function __destruct() {
  }

  public function print_data() {
    echo "<br/>User $this->name atributes:";
    echo "<br/>id.........: $this->id;";
    echo "<br/>role_id.....: $this->role_id;";
    echo "<br/>email......: $this->email;";
    echo "<br/>passwd.....: $this->passwd."; 
  }

  //getters
  public function get_id() {
    return $this->id;
  }
  public function get_name() {
    return $this->name;
  }
  public function get_role_id() {
    return $this->role_id;
  }
  public function get_email() {
    return $this->email;
  }
  public function get_passwd() {
    return $this->passwd;
  }

  //setters
  public function set_id($id) {
    $this->id = $id;
  }
  public function set_name($name) {
    $this->name = $name;
  }
  public function set_role_id($role_id) {
    $this->role_id = $role_id;
  }
  public function set_email($email) {
    $this->email = $email;
  }
  public function set_passwd($passwd) {
    $this->passwd = $passwd;
  }
}

?>
