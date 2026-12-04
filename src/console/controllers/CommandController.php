<?php

namespace yii\console\controllers;

use yii\console\Exception;
use yii\helpers\Console;
use yii\console\ExitCode;
use Yii;

class CommandController extends \yii\console\Controller {
  public static $cmdhelp = [
    'index' => [
      'options' => [],
    ],
    'help'  => 'default help',
    'h'     => '-h',
  ];
  public static $print = [
    'ok'      => ['v' => [" ✔ ", [Console::FG_GREEN,   Console::BOLD]],    '+' => [Console::FG_GREY,    Console::BOLD]],
    'failed'  => ['v' => [" ✘ ", [Console::FG_RED,     Console::BOLD]],    '+' => [Console::FG_YELLOW,  Console::BOLD]],
    'warning' => ['v' => [" ! ", [Console::FG_YELLOW,  Console::NORMAL]],  '+' => [Console::FG_PURPLE,  Console::BOLD]],
    'notice'  => ['v' => [" * ", [Console::FG_BLUE,    Console::BOLD]],    '+' => [Console::FG_GREY,    Console::BOLD]],
  ];
  public $color = true;
//  public $help  = false;
// $helpSummary = ''

  public function getCmdHelp($id, $t, $alt = []) {
    if (!$id || !isset(static::$cmdhelp)) return $alt;
    if (is_object($id) && isset($id->id)) $id = $id->id;
    $cmd = static::$cmdhelp;
    if (!isset($cmd[$id])) return $alt;
    if (is_null($t)) return $cmd[$id];
    if (!isset($cmd[$id][$t])) return $alt;
    return $cmd[$id][$t];
//    if (isset($cmd[$id]) && is_null($t)) return $cmd[$id];
//    return (($id=$a->id) && ($cmd = static::$cmd) && isset($cmd[$id]) && isset($cmd[$id]['options'])) ? $cmd[$id]['options'] : [];
  }
  public function options($a) { return $this->getCmdHelp($a, 'options', []); }
  public function optionAliases() { return $this->getCmdHelp('alias', null, []); }
  public function getHelp() { return $this->getCmdHelp('help', null, ''); }
  public function getHelpSummary() { return $this->getCmdHelp('h', null, ''); }

//  public function getActionArgsHelp($a) { return $this->getCmdHelp($a, 'args', []); }
//  public function getActionHelp($a) { return $this->getCmdHelp($a, 'help', ''); }
//  public function getActionHelpSummary($a) { return $this->getCmdHelp($a, 'h', ''); }
//  public function getActionOptionsHelp($a) { return $this->getCmdHelp($a, '', []); }

  public function renderException($e) { return ErrorHandler::printException($e); }
  public function runAction($id, $params = []) {
    try {
      $r = parent::runAction($id, $params);
      if (is_bool($r)) $r = ($r) ? ExitCode::OK : ExitCode::UNSPECIFIED_ERROR;
      if (is_null($r)) $r = ExitCode::OK;
      return exit($r);
    } catch (\Throwable $e) {
      $this->renderException($e);
    }
    return exit(ExitCode::UNSPECIFIED_ERROR);
  }
  public function printWarning($msg, $header = null, $prefix = '', $color = Console::FG_PURPLE, $style = Console::BOLD) {
//    $print = $this->print['warning'];
    if ($prefix !== '') $this->stdout($prefix);
    $this->stdout(Console::ansiFormat(" ! ", [Console::FG_YELLOW, Console::NORMAL]));
    if (isset($header)) $this->stdout(implode('', array_filter([$header,($msg) ? ' ' : null])));
    if ($msg) {
      if ($header) $msg = Console::ansiFormat($msg, [$color, $style]);
      $this->stdout($msg);
    }
    $this->stdout("\n");
    return true;
  }
  public function printNotice($msg, $header = null, $prefix = '', $color = Console::FG_GREY, $style = Console::BOLD) {
//    $print = $this->print['notice'];
    if ($prefix !== '') $this->stdout($prefix);
    $this->stdout(Console::ansiFormat(" * ", [Console::FG_BLUE, Console::BOLD]));
    if (isset($header)) $this->stdout(implode('', array_filter([$header,($msg) ? ' ' : null])));
    if ($msg) {
      if ($header) $msg = Console::ansiFormat($msg, [$color, $style]);
      $this->stdout($msg);
    }
    $this->stdout("\n");
    return true;
  }
  public function printOk($msg, $header = null, $prefix = '', $color = Console::FG_YELLOW, $style = Console::BOLD) {
//    $print = $this->print['ok'];
    if ($prefix !== '') $this->stdout($prefix);
    $this->stdout(Console::ansiFormat(" ✔ ", [Console::FG_GREEN, Console::BOLD]));
    if (isset($header)) $this->stdout(implode('', array_filter([$header,($msg) ? ' ' : null])));
    if ($msg) {
      if ($header) $msg = Console::ansiFormat($msg, [$color, $style]);
      $this->stdout($msg);
    }
    $this->stdout("\n");
    return true;
  }
  public function printFailed($msg, $header = null, $prefix = '', $color = Console::FG_YELLOW, $style = Console::BOLD) {
//    $print = $this->print['failed'];
    if ($prefix !== '') $this->stderr($prefix);
    $this->stderr(Console::ansiFormat(" ✘ ", [Console::FG_RED, Console::BOLD]));
    if (isset($header)) $this->stderr(implode('', array_filter([$header,($msg) ? ' ' : null])));
    if ($msg) {
      if ($header) $msg = Console::ansiFormat($msg, [$color, $style]);
      $this->stderr($msg);
    }
    $this->stderr("\n");
    return true;
  }
}
