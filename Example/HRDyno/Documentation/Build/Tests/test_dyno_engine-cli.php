<?php
// HRDyno v5.1.8. The suite that runs the whole Engine in an installed HRDyno, & sends a real file through each pipeline that converts.
//
//   bash Documentation/Build/Tests/assemble-example.sh /path/to/a/new/folder HRDyno
//   cd /path/to/a/new/folder
//   sudo bash Documentation/Build/Tests/contained-install.sh php Documentation/Build/Tests/test_dyno_engine-cli.php
// Run it from the root of the assembled HRDyno, inside contained-install.sh, where /DATA & /var/www/html are memory made for the run.
//
// Canon's suites hold the Engine's rules a function at a time, nearly all of them with a stand-in for each tool. This one runs the real tools
// this machine has, through the Engine, as an application does.
// Part 1 installs HRDyno as an administrator would, & asks the Engine for what it can say of a library that is loaded whole.
// Part 2 sends a small sample to another format & back, once for each pipeline that converts, as the web server's account, with --app-convert.
// The sample carries a mark, & what comes back must carry it too. Where there is no way back the mark is looked for in what was written.
//
// NO PIPELINE & NO FORMAT IS LISTED HERE. What each pipeline declares says which sample it can read, what to ask it for & whether there is a
// way back. Only the samples are kept here, & a pipeline canon adds is tried where it reads one of them.
// A conversion that fails is a failure where this machine has everything the pipeline declares, as --setup --check-depends says. Where it lacks
// something the machine may be why, so that is a line that begins SKIP & names what is missing, & another conversion is tried once.
// A SKIP line is also a pipeline that is not offered here or reads none of the samples, & an output nothing here can look into. None is counted.
//
// What it cannot see: any other format, an operation such as OCR, a scanner, & whether what was written looks right. HRConvert2's own
// hrconvert2-test-e2e.py asks for every format.
//
// It removes nothing. What it wrote is memory that is gone when the contained run ends.

if (PHP_SAPI !== 'cli') { if (!headers_sent()) http_response_code(404); die(); }

if (!is_file('Documentation/Build/Tests/testlib-cli.php')) { fwrite(STDERR, 'Run this from the root of the application it tests. See Documentation/Build/Tests/README.txt.'.PHP_EOL); exit(64); }
require 'Documentation/Build/Tests/testlib-cli.php';

$tree = testTree((string)getcwd());
requireContainment();
if (getenv('HRP_INSTALL') !== '1') testStop('This suite installs HRDyno, so it runs only inside contained-install.sh. See Documentation/Build/Tests/README.txt.');
if (!is_file($tree.'/dynoCore.php')) testStop($tree.' is not the assembled HRDyno. Assemble it with assemble-example.sh, naming HRDyno.');
// What converts here is a sandbox the web server's account builds, so where that account can build none the suite says so & stops.
$webName = (preg_match('/^\$ApacheUser = \'([a-z_][a-z0-9_-]*)\';/m', (string)@file_get_contents($tree.'/Resources/Engine/config-template.php'), $webMatch) === 1) ? $webMatch[1] : 'www-data';
$webNumbers = posix_getpwnam($webName);
if ($webNumbers === FALSE) testStop('This machine has no account for the web server, which is who converts.');
requireSandboxAs($webNumbers['uid'], $webNumbers['gid'], $webName);
$hosted = mustBeInstallFolder('/var/www/html/HRProprietary/HRDyno');
$installed = mustBeInstallFolder('/DATA/HRDyno/Application');

// Says something was not tried or not judged.
function skipped($reason) { fwrite(STDOUT, 'SKIP  '.$reason.PHP_EOL); }

// Gives back every value a pipeline declares. Its pipelineConfig.php is data, which defines nothing & does nothing.
function declaredIn($filePath) {
  global $tree;
  $CoreLoaded = TRUE;
  $InstLoc = $tree;
  require $filePath;
  return get_defined_vars(); }

// Says whether a pipeline declares a conversion.
function declares($pipeline, $from, $to) {
  return ($from !== $to && in_array($from, $pipeline['Capabilities']['Input'], TRUE) && in_array($to, $pipeline['Capabilities']['Output'], TRUE) && !in_array($from.'>'.$to, $pipeline['PipelineExclude'], TRUE)); }

// Asks a pipeline for a conversion, as the web server's account. Returns the exit status & the last line it said, in that order.
function convert($pipelineName, $from, $to) {
  global $installed, $webAccount;
  list ($status, $said) = runCommand(array('setpriv', '--reuid='.$webAccount['uid'], '--regid='.$webAccount['gid'], '--clear-groups', '--', PHP_BINARY, $installed.'/dynoCore.php', '--app-convert-'.strtolower($pipelineName), $from, $to));
  $lines = explode(PHP_EOL, trim($said));
  return array($status, (string)end($lines)); }

// Counts how one conversion went, or says it was not judged where this machine lacks something the pipeline declares. Returns whether it worked,
// & whether it may have failed for want of a tool, in that order.
function judge($pipelineName, $label, $isGood, $said) {
  global $pipelines, $standing;
  $lacking = $declaredTools = array();
  // What it runs is optional to declare, & what it cannot run without is declared apart, so both are asked. A group of the second is any one of which will do.
  // One that is installed & too old stands as outdated, & a pipeline is offered with it, because only running it could say.
  foreach (array('PipelineDependencies', 'PipelineRequiredDependencies') as $declaration) foreach ((array)field($pipelines[$pipelineName], $declaration) as $toolNames) $declaredTools = array_merge($declaredTools, (array)$toolNames);
  foreach (array_unique($declaredTools) as $toolName) if (!in_array(isset($standing[$toolName]) ? $standing[$toolName] : 'ok', array('ok', 'not needed'), TRUE)) $lacking[] = $toolName;
  if ($isGood or $lacking === array()) check($label, $isGood, $said);
  else skipped($label.' did not work, & this machine lacks '.implode(' & ', $lacking).', which it declares. '.$said);
  return array($isGood, !$isGood && $lacking !== array()); }

// Makes a tar of one short file.
function tarSample() {
  $body = "HRDyno says one line.\n";
  $header = str_pad('HRDyno.txt', 100, "\0")."0000644\0"."0000000\0"."0000000\0".sprintf('%011o', strlen($body))."\0".sprintf('%011o', 1000000000)."\0".'        0'.str_repeat("\0", 100)."ustar\0".'00'.str_repeat("\0", 247);
  return substr_replace($header, sprintf('%06o', array_sum(unpack('C*', $header)))."\0 ", 148, 8).str_pad($body, 512, "\0").str_repeat("\0", 1024); }

// Makes a second of a tone.
function wavSample() {
  $sound = '';
  for ($index = 0; $index < 8000; $index++) $sound .= pack('v', (int)(8000 * sin($index / 8)) & 0xFFFF);
  return 'RIFF'.pack('V', 36 + strlen($sound)).'WAVEfmt '.pack('VvvVVvv', 16, 1, 1, 8000, 16000, 2, 16).'data'.pack('V', strlen($sound)).$sound; }

// Makes a second of a picture 64 wide & 48 high, ten times over, with nothing compressed.
function aviSample() {
  $chunk = function ($chunkName, $chunkData) { return $chunkName.pack('V', strlen($chunkData)).$chunkData; };
  $streamHeader = $chunk('strh', 'vids'.str_repeat("\0", 16).pack('V7', 1, 10, 0, 10, 9216, 0, 0).str_repeat("\0", 8)).$chunk('strf', pack('V3v2V6', 40, 64, 48, 1, 24, 0, 9216, 0, 0, 0, 0));
  $header = $chunk('avih', pack('V14', 100000, 0, 0, 0, 10, 0, 1, 9216, 64, 48, 0, 0, 0, 0)).$chunk('LIST', 'strl'.$streamHeader);
  return $chunk('RIFF', 'AVI '.$chunk('LIST', 'hdrl'.$header).$chunk('LIST', 'movi'.str_repeat($chunk('00db', str_repeat("\x20\x60\xC8", 3072)), 10))); }

// Each sample, by the format it is in, with the mark that must come back.
$samples = array(
  'txt' => array("HRDyno says one line.\n", '/HRDyno says one line/'),
  'md' => array("# HRDyno\n\nOne line.\n", '/HRDyno/'),
  'json' => array('[{"name": "HRDyno", "speed": 1}]'."\n", '/HRDyno/'),
  'srt' => array("1\n00:00:01,000 --> 00:00:02,000\nHRDyno\n\n", '/HRDyno/'),
  'gv' => array("digraph { HRDyno -> Engine }\n", '/HRDyno/'),
  'tex' => array("\\documentclass{article}\n\\begin{document}\nHRDyno\n\\end{document}\n", '/HRDyno/'),
  'svg' => array('<svg xmlns="http://www.w3.org/2000/svg" width="80" height="60"><rect width="40" height="30"/><text x="5" y="50">HRDyno</text></svg>'."\n", '/HRDyno/'),
  'scad' => array("cube(10);\n", '/cube/'),
  'obj' => array("o HRDyno\nv 0 0 0\nv 1 0 0\nv 0 1 0\nv 0 0 1\nf 1 3 2\nf 1 2 4\nf 2 3 4\nf 3 1 4\n", '/^v\s/m'),
  'dxf' => array("0\nSECTION\n2\nENTITIES\n0\nLINE\n8\n0\n10\n0\n20\n0\n11\n10\n21\n10\n0\nENDSEC\n0\nEOF\n", '/LINE/'),
  'ppm' => array("P3\n8 6\n255\n".str_repeat("200 60 20\n", 24).str_repeat("20 60 200\n", 24), '/^P[36]\s+8\s+6\s/'),
  'tar' => array(tarSample(), '/HRDyno\.txt/'),
  'wav' => array(wavSample(), '/^RIFF.{4}WAVE/s'),
  'avi' => array(aviSample(), '/^RIFF.{4}AVI /s'));


// Part 1. HRDyno installed, & what the Engine says of it.
runCommand(array('mkdir', '-p', dirname($hosted)));
list ($copyStatus, $copySaid) = runCommand(array('cp', '-r', $tree, $hosted));
if ($copyStatus !== 0) testStop('HRDyno could not be copied to '.$hosted.'. '.$copySaid);
foreach (array($hosted => array('--config --repair', '-fp'), $installed => array('-v', '-h', '--help-all', '--pipeline --verify', '--pipeline --check-depends', '--build --pins', '--setup --output-supply-chain')) as $folderPath => $commands) foreach ($commands as $command) {
  list ($status, $said) = runCommand(array_merge(array(PHP_BINARY, $folderPath.'/dynoCore.php'), explode(' ', $command)));
  check($command.' exits with 0 & PHP raises nothing', $status === 0 && preg_match('/^(?:PHP )?(?:Fatal error|Warning|Notice|Deprecated|Parse error): /m', $said) !== 1, 'status '.$status.', '.substr(trim($said), -300));
  if ($command === '-v') check('-v counts no failed check', strpos($said, 'check(s) failed.') === FALSE, implode(' ', preg_grep('/FAILED/', explode(PHP_EOL, $said)))); }
if (!is_file($installed.'/dynoCore.php')) testStop('HRDyno could not be installed.');


// Part 2. A sample there & back through each pipeline that converts.
$webAccount = posix_getpwnam((preg_match('/^\$ApacheUser = \'([a-z_][a-z0-9_-]*)\';/m', (string)@file_get_contents($installed.'/Resources/config.php'), $found) === 1) ? $found[1] : 'www-data');
if ($webAccount === FALSE) testStop('This machine has no account for the web server, which is who converts.');
$work = makeFolder(scratchPath('converted'), 0777);
$pipelines = array();
foreach (glob($tree.'/Resources/Pipelines/*/pipelineConfig.php') as $configFile) $pipelines[basename(dirname($configFile))] = declaredIn($configFile);
$pipelines = array_filter($pipelines, function ($pipeline) { return $pipeline['PipelineKind'] === 'conversion'; });
check('the library\'s pipelines that convert were read', count($pipelines) > 0);
list ($standingStatus, $said) = runCommand(array(PHP_BINARY, $installed.'/dynoCore.php', '--setup', '--check-depends'));
// It prints a table of the tools & then one of their approvals, with the same names, so the first line a tool has is the one that is read.
$standing = array();
foreach (explode(PHP_EOL, $said) as $line) if (preg_match('/^(\S.{18}) (\S+(?: \S+)*) {2,}/', $line, $found) === 1 && !isset($standing[trim($found[1])])) $standing[trim($found[1])] = $found[2];
check('--setup --check-depends says how the tools stand here', isset($standing['Bubblewrap']), substr(trim($said), -300));
foreach ($pipelines as $pipelineName => $pipeline) {
  // Of every sample it reads & format it writes, one with a way back is worth most, & of those one no other pipeline of its family writes.
  $routes = array();
  foreach (array_keys($samples) as $from) foreach ($pipeline['Capabilities']['Output'] as $to) if (declares($pipeline, $from, $to)) {
    $isAlone = TRUE;
    foreach ($pipelines as $otherName => $other) if ($otherName !== $pipelineName && $other['PipelineFamily'] === $pipeline['PipelineFamily'] && in_array($to, $other['Capabilities']['Output'], TRUE)) $isAlone = FALSE;
    $routes[] = array((declares($pipeline, $to, $from) ? 2 : 0) + ($isAlone ? 1 : 0), $from, $to); }
  usort($routes, function ($one, $other) { return $other[0] - $one[0]; });
  if ($routes === array()) skipped($pipelineName.' reads none of the samples here. It reads '.implode(', ', $pipeline['Capabilities']['Input']).'.');
  foreach (array_slice($routes, 0, 2) as list ($worth, $from, $to)) {
    list ($bytes, $mark) = $samples[$from];
    $sample = scratchPath('converted/'.$pipelineName.'.'.$from);
    if (!is_file($sample)) writeScratchFile($sample, $bytes, 0644);
    $there = $work.'/'.$pipelineName.'-'.$to.'.'.$to;
    $back = $work.'/'.$pipelineName.'-'.$to.'-back.'.$from;
    list ($status, $said) = convert($pipelineName, $sample, $there);
    if ($status === 3) { skipped($said); break; }
    list ($hasWorked, $isForWant) = judge($pipelineName, $pipelineName.' turning '.$from.' into '.$to, $status === 0, $said);
    if ($hasWorked && $worth >= 2) {
      list ($status, $said) = convert($pipelineName, $there, $back);
      list ($hasWorked, $isForWant) = judge($pipelineName, $pipelineName.' turning that '.$to.' back into '.$from.' with the sample\'s mark in it', $status === 0 && preg_match($mark, (string)@file_get_contents($back)) === 1, $said); }
    else if ($hasWorked && preg_match($mark, (string)@file_get_contents($there)) === 1) check('the '.$to.' '.$pipelineName.' wrote holds the sample\'s mark', TRUE);
    else if ($hasWorked) skipped($pipelineName.' wrote a '.$to.' that is not empty, & nothing here can look into it.');
    if (!$isForWant) break; } }

finish('test_dyno_engine');
