<?php

namespace yii\console\controllers;

class ErrorHandler extends \yii\console\ErrorHandler {
  public static function printException($e) { return (new static())->renderException($e); }
}
