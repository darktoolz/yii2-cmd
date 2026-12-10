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

  public function printWarning($msg, $header = null, $prefix = '') { return $this->print('warning', $msg, $header, $prefix); }
  public function printNotice($msg, $header = null, $prefix = '') { return $this->print('notice', $msg, $header, $prefix); }
  public function printOk($msg, $header = null, $prefix = '') { return $this->print('ok', $msg, $header, $prefix); }
  public function printFailed($msg, $header = null, $prefix = '') { return $this->print('failed', $msg, $header, $prefix); }

  public function out($s, $stderr = false) { return ($stderr) ? $this->stderr($s) : $this->stdout($s); }
  public function print($level, $msg, $header = null, $prefix = '') {
    assert(static::$print[$level], sprintf('bad level: %s', $level));
    $print = static::$print[$level];
    $stderr = @$print['stderr'];
    $signconf = @$print['v'] ?? ['',[]];
    $plus = @$print['+'];
    if ($prefix !== '') $this->out($prefix, $stderr);
    $sign = Console::ansiFormat($signconf[0], $signconf[1]);
    $this->out($sign, $stderr);
    if (isset($header)) $this->out(implode('', array_filter([$header,($msg) ? ' ' : null])), $stderr);
    if ($msg) {
      if ($header && $plus) $msg = Console::ansiFormat($msg, $plus);
      $this->out($msg, $stderr);
    }
    $this->out("\n", $stderr);
    return true;
  }
}
