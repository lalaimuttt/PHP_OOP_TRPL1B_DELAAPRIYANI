<?php
class Goodbye {
  const MESSAGE = "Bye guyss, thankyou ";

  public function bye() {
    echo self::MESSAGE; // Access constant
  }
}

$goodbye = new Goodbye();
$goodbye->bye();
?>