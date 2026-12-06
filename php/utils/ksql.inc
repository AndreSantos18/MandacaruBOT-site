<?php
abstract class KSQL {
  public static function connect($host, $user, $passwd, $database) {
    $connection = mysqli_connect($host, $user, $passwd, $database);
    return $connection;
  }

  public static function get_rows($connection, $table) {
    $response = mysqli_query($connection,"SELECT * FROM $table;");
    $tb_rows = mysqli_num_rows($response);
    return $tb_rows;
  }

  public static function affected_rows($connection) {
    return mysqli_affected_rows($connection);
  }

  public static function insert_into($connection, $table, $camps, $values) {
    $sql = "INSERT INTO $table $camps VALUES ($values);";
    $response = mysqli_query($connection, $sql);

    if(KSQL::affected_rows($connection) == 1) {
      return true;
    }
    else {
      return false;
    }
  }

  public static function delete_from($connection, $table, $id) {
    $sql = "DELETE FROM $table WHERE id='$id';";
    $response = mysqli_query($connection, $sql);

    if(KSQL::affected_rows($connection) == 1) {
      return true;
    }
    else {
      return false;
    }
  }

  public static function update($connection, $table, $args, $id) {
    $sql = "UPDATE $table SET $args WHERE id=$id;";
    $response = mysqli_query($connection, $sql);

    if(KSQL::affected_rows($connection) == 1) {
      return true;
    }
    else {
      return false;
    }
  }

  public static function select_from($connection, $table, $comparision) {
    $sql = "SELECT * FROM $table WHERE $comparision";
    $response = mysqli_query($connection, $sql);

    if(KSQL::affected_rows($connection) >= 1) {
      return true;
    }
    else {
      return false;
    }
  }

  public static function element_exists($connection, $table, $colum, $element) {
    $sql = "SELECT 1 FROM $table WHERE $colum = '$element' LIMIT 1";
    $response = mysqli_query($connection, $sql);

    if(KSQL::affected_rows($connection) >= 1) {
      return true;
    }
    else {
      return false;
    }
  }

  public static function get_element($connection, $table, $colum, $comparision) {
    $sql = "SELECT * FROM $table WHERE $colum = '$comparision'   LIMIT 1";
    $response = mysqli_query($connection, $sql);

    if($response && $response->num_rows > 0) {
      return $response->fetch_assoc();
    }
  }

  public static function get_select_from_response($connection, $table, $args) {
    $sql = "SELECT * FROM $table $args";
    $response = mysqli_query($connection, $sql);

    return $response;
  }

  public static function close($connection) {
    if(isset($connection)) {
      mysqli_close($connection);
    }
  }
}
?>
