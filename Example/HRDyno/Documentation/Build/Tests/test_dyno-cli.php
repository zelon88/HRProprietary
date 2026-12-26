<?php
// HRDyno v5.1.8. The suite that holds HRDyno to everything the library & the Engine hold.
//
//   bash Documentation/Build/Tests/assemble-example.sh /path/to/a/new/folder HRDyno
//   cd /path/to/a/new/folder
//   sudo bash Documentation/Build/Tests/contained.sh php Documentation/Build/Tests/test_dyno-cli.php
// Run it from the root of the assembled HRDyno. A tree named after it is tested instead, & must be that root.
//
// HRDyno accepts everything canon ships, so a release of canon is tried on what it ships. What canon adds & HRDyno does not accept is never
// tried, & an application says nothing of a folder its contract does not name. So this reads what the tree holds & asks HRDyno for each by name.
//   Pipelines, shared modules & gate programs    Each has its line in the contract, at the version it declares.
//   The kernel, the Engine & its cores           Each is pinned in dynoCore.php, at the version it declares.
//   Dependencies                                 Each one the library names is in the manifest, with the script that builds it in the tree.
//   Sandbox profiles & functions                 Each one the library asks an application for is in dynoCore.php.
// What is left out is named below, with why, & a name left out that the tree no longer holds, or that HRDyno has come to accept, fails as well.
// Last, it holds the landing page to answering this machine alone, only while what started it runs, & its buttons to handing on the name of a test
// & nothing else.
//
// What it cannot see: a profile a pipeline names through a variable, as Identify's & Metadata's are, & a dependency that no pipeline, shared
// module, approval record or manifest entry names.
//
// It reads files & writes nothing. It runs none of them but the landing page's program, which it hands a report of its own.

if (PHP_SAPI !== 'cli') { if (!headers_sent()) http_response_code(404); die(); }

if (!is_file('Documentation/Build/Tests/testlib-cli.php')) { fwrite(STDERR, 'Run this from the root of the application it tests. See Documentation/Build/Tests/README.txt.'.PHP_EOL); exit(64); }
require 'Documentation/Build/Tests/testlib-cli.php';

$tree = testTree(isset($argv[1]) ? $argv[1] : (string)getcwd());
requireContainment();
$library = $tree.'/Resources/Pipelines';
$entryText = (string)@file_get_contents($tree.'/dynoCore.php');
if ($entryText === '' or !is_file($tree.'/Resources/Contract/app-engine-config.php') or !is_file($tree.'/Resources/Contract/depends.php')) testStop($tree.' is not the assembled HRDyno. Assemble it with assemble-example.sh, naming HRDyno.');

// The folders beside the pipelines that are not one. The first two hold what a pipeline loads, & are held to lists of their own.
$notPipelines = array('Shared' => 'the shared modules', 'Gates' => 'the gate programs', 'UNAPPROVED' => 'pipelines canon parked, which nothing loads');
// The cores HRDyno does not pin. Take a line out when dynoCore.php pins the core.
$unpinnedCores = array('pageCore.php' => 'HRDyno serves no page through a web server yet', 'appCore.php' => 'an app is served into a page', 'environmentCore.php' => 'the Engine pins it itself');


// Gives back every value a file of the tree sets. Each file handed to it is data, which defines nothing & does nothing. One that is not there sets none.
function valuesOf($filePath) {
  global $tree;
  $CoreLoaded = TRUE;
  $InstLoc = $tree;
  if (is_file($filePath)) require $filePath;
  return get_defined_vars(); }

// Names everything in a folder of the tree but the page that keeps it from being listed.
function heldIn($folderPath) {
  $heldNames = @scandir($folderPath);
  if (!is_array($heldNames)) testStop($folderPath.' could not be read.');
  return array_values(array_diff($heldNames, array('.', '..', 'index.html'))); }

// Gives the version a file declares under a name, read without running it.
function versionIn($filePath, $versionName) {
  return (preg_match('/^\$'.preg_quote($versionName, '/').'\s*=\s*\'(v[^\']+)\';/m', (string)@file_get_contents($filePath), $found) === 1) ? $found[1] : 'no version'; }

// Gives the version dynoCore.php pins under a name.
function pinOf($pinName) {
  global $entryText;
  return (preg_match('/^\s*\$Required'.preg_quote($pinName, '/').'\s*=\s*\'(v[^\']+)\';/m', $entryText, $found) === 1) ? $found[1] : 'nothing'; }

// Holds one list of the contract to what the tree holds, by name & both ways.
function holdList($listName, $heldVersions) {
  global $contract;
  $acceptedVersions = (isset($contract[$listName]) && is_array($contract[$listName])) ? $contract[$listName] : array();
  foreach ($heldVersions as $heldName => $heldVersion) check('$'.$listName.' accepts '.$heldName.' at the version it declares', $heldVersion !== 'no version' && field($acceptedVersions, $heldName) === $heldVersion,
    $heldName.' declares '.$heldVersion.', & the contract has '.(isset($acceptedVersions[$heldName]) ? $acceptedVersions[$heldName] : 'no line for it'));
  foreach ($acceptedVersions as $acceptedName => $acceptedVersion) if (!isset($heldVersions[$acceptedName])) check('$'.$listName.' accepts '.$acceptedName.', & the library holds it', FALSE); }

// Gives the names of the functions a file defines & of those it calls, in that order. A method is neither.
function functionsIn($filePath) {
  $defined = $called = $tokens = array();
  foreach (token_get_all((string)@file_get_contents($filePath)) as $token) if (!is_array($token) or !in_array($token[0], array(T_WHITESPACE, T_COMMENT, T_DOC_COMMENT), TRUE)) $tokens[] = is_array($token) ? $token : array(0, $token);
  for ($index = 1; $index < count($tokens) - 1; $index++) {
    if ($tokens[$index][0] !== T_STRING or $tokens[$index + 1][1] !== '(') continue;
    if ($tokens[$index - 1][0] === T_FUNCTION) $defined[] = $tokens[$index][1];
    else if (!in_array($tokens[$index - 1][0], array(T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_NEW), TRUE)) $called[] = $tokens[$index][1]; }
  return array(array_unique($defined), array_unique($called)); }

// Notes that something in the library asks an application for a name.
function noteAsked(&$askedFor, $askedNames, $askedBy) {
  foreach ($askedNames as $askedName) if (!isset($askedFor[$askedName])) $askedFor[$askedName] = $askedBy;
  return TRUE; }


// Part 1. The contract's three lists.
$contract = valuesOf($tree.'/Resources/Contract/app-engine-config.php');
$pipelineVersions = $moduleVersions = $gateVersions = array();
foreach (heldIn($library) as $folderName) if (!isset($notPipelines[$folderName])) $pipelineVersions[$folderName] = versionIn($library.'/'.$folderName.'/pipelineConfig.php', 'PipelineVersion');
foreach (heldIn($library.'/Shared') as $fileName) $moduleVersions[$fileName] = versionIn($library.'/Shared/'.$fileName, 'SharedModuleVersion');
foreach (heldIn($library.'/Gates') as $fileName) $gateVersions[$fileName] = versionIn($library.'/Gates/'.$fileName, 'GateProgramVersion');
holdList('EngineAcceptedPipelines', $pipelineVersions);
holdList('EngineAcceptedSharedModules', $moduleVersions);
holdList('EngineAcceptedGates', $gateVersions);
foreach ($notPipelines as $folderName => $reason) check($folderName.' is left out as '.$reason.', & the library holds it', is_dir($library.'/'.$folderName) && !isset($contract['EngineAcceptedPipelines'][$folderName]));


// Part 2. The pins. A core's version is named after its file, so a core canon adds is asked for by a name nobody has to write here.
$coreFolder = $tree.'/Resources/Engine/Cores';
$pinnedFiles = array('KernelVersion' => $tree.'/Resources/Kernel/kernel.php', 'EngineVersion' => $tree.'/Resources/Engine/engine.php');
foreach (heldIn($coreFolder) as $fileName) if (!isset($unpinnedCores[$fileName])) $pinnedFiles[ucfirst(basename($fileName, '.php')).'Version'] = $coreFolder.'/'.$fileName;
foreach ($pinnedFiles as $pinName => $filePath) check('$Required'.$pinName.' pins '.basename($filePath).' at the version it declares', pinOf($pinName) === versionIn($filePath, $pinName),
  basename($filePath).' declares '.versionIn($filePath, $pinName).', & dynoCore.php pins '.pinOf($pinName));
foreach ($unpinnedCores as $fileName => $reason) check($fileName.' is left unpinned because '.$reason.', & the Engine holds it', is_file($coreFolder.'/'.$fileName) && pinOf(ucfirst(basename($fileName, '.php')).'Version') === 'nothing');


// Part 3. The manifest. What the library names is read from each pipeline's declarations, its approval record & every call that asks for a tool.
$applicationHalf = field(valuesOf($tree.'/Resources/Contract/depends.php'), 'DependsManifest');
$engineHalf = field(valuesOf($tree.'/Resources/Engine/depends.php'), 'EngineDependsManifest');
if (!is_array($applicationHalf) or !is_array($engineHalf)) testStop('A half of the dependency manifest could not be read.');
$declaredNames = array_column(array_merge($engineHalf, $applicationHalf), 'Name');
$askedDependencies = $askedProfiles = $askedFunctions = $libraryFunctions = $libraryFiles = array();
foreach (array_keys($pipelineVersions) as $folderName) {
  $libraryFiles[$folderName] = $library.'/'.$folderName.'/pipeline.php';
  $declarations = valuesOf($library.'/'.$folderName.'/pipelineConfig.php');
  foreach (array('PipelineDependencies', 'PipelineRequiredDependencies') as $listName) if (isset($declarations[$listName]) && is_array($declarations[$listName]))
    array_walk_recursive($declarations[$listName], function ($dependencyName) use (&$askedDependencies, $folderName) { noteAsked($askedDependencies, array($dependencyName), 'the '.$folderName.' pipeline declares'); });
  preg_match_all('/^--(?!About This Record--|-)(.+)--$/m', (string)@file_get_contents($library.'/'.$folderName.'/DEPENDENCY_APPROVALS.txt'), $found);
  noteAsked($askedDependencies, $found[1], 'the '.$folderName.' pipeline\'s approval record names'); }
foreach (array('Shared' => $moduleVersions, 'Gates' => $gateVersions) as $folderName => $heldVersions) foreach (array_keys($heldVersions) as $fileName) $libraryFiles[$folderName.'/'.$fileName] = $library.'/'.$folderName.'/'.$fileName;
foreach ($libraryFiles as $fileLabel => $filePath) {
  $fileText = is_file($filePath) ? php_strip_whitespace($filePath) : '';
  preg_match_all('/\bverifiedTool(?:Path|Verdict)\(\'([^\']+)\'/', $fileText, $found);
  noteAsked($askedDependencies, $found[1], $fileLabel.' runs');
  preg_match_all('/\bsandboxCommand\([^;]*?, (?:TRUE|FALSE), \'([^\']+)\'/', $fileText, $found);
  noteAsked($askedProfiles, $found[1], $fileLabel);
  list ($definedFunctions, $calledFunctions) = functionsIn($filePath);
  $libraryFunctions = array_merge($libraryFunctions, $definedFunctions);
  noteAsked($askedFunctions, $calledFunctions, $fileLabel); }
foreach (array_merge($engineHalf, $applicationHalf) as $manifestEntry) noteAsked($askedDependencies, (array)field($manifestEntry, 'Requires'), $manifestEntry['Name'].' requires');
foreach ($askedDependencies as $dependencyName => $askedBy) check('the manifest declares '.$dependencyName.', which '.$askedBy, in_array($dependencyName, $declaredNames, TRUE));
foreach (array_column($applicationHalf, 'Name') as $dependencyName) check('something in the library names '.$dependencyName.', which HRDyno\'s half of the manifest declares', isset($askedDependencies[$dependencyName]));
foreach ($applicationHalf as $manifestEntry) {
  preg_match_all('#/Documentation/Build/([A-Za-z0-9._-]+)#', var_export($manifestEntry, TRUE), $found);
  foreach (array_unique($found[1]) as $scriptName) check('the tree holds '.$scriptName.', which '.$manifestEntry['Name'].' is built or fetched with', is_file($tree.'/Documentation/Build/'.$scriptName)); }


// Part 4. The sandbox profiles & the functions the library asks an application for.
preg_match('/^function getSandboxProfiles\(.*?^\/\/ \/ -/ms', $entryText, $found);
preg_match_all('/^    \'([^\']+)\' => array\(/m', isset($found[0]) ? $found[0] : '', $found);
$profileNames = $found[1];
foreach ($askedProfiles as $profileName => $askedBy) check('getSandboxProfiles() holds the profile '.$profileName.', which '.$askedBy.' runs a tool under', in_array($profileName, $profileNames, TRUE));
$engineFunctions = array();
foreach (array_merge(array($tree.'/Resources/Kernel/kernel.php', $tree.'/Resources/Engine/engine.php'), (array)glob($coreFolder.'/*.php')) as $filePath) $engineFunctions = array_merge($engineFunctions, functionsIn($filePath)[0]);
$applicationFunctions = functionsIn($tree.'/dynoCore.php')[0];
foreach (array_diff(array_keys($askedFunctions), $libraryFunctions, $engineFunctions, get_defined_functions()['internal']) as $functionName) check('dynoCore.php defines '.$functionName.'(), which '.$askedFunctions[$functionName].' calls', in_array($functionName, $applicationFunctions, TRUE));

// A list read as empty would pass everything above without a check, so each is held to having been read.
foreach (array('pipelines' => $pipelineVersions, 'shared modules' => $moduleVersions, 'gate programs' => $gateVersions, 'dependencies' => $askedDependencies, 'sandbox profiles' => $askedProfiles, 'functions' => $askedFunctions) as $readName => $readList) check('the library\'s '.$readName.' were read', count($readList) > 0);


// Part 5. The landing page. Its program is started beneath a shell & handed a report made here, with markup in it & a label that fills its column.
// Sends a request, a line for each value handed to it, & gives back everything that was answered. Nothing is answered where nothing listens.
function askPage($pagePort, $requestLines) {
  $connection = @stream_socket_client('tcp://127.0.0.1:'.$pagePort, $errorNumber, $errorText, 2);
  if ($connection === FALSE) return '';
  stream_set_timeout($connection, 3);
  @fwrite($connection, implode("\r\n", $requestLines)."\r\n\r\n");
  $answer = (string)@stream_get_contents($connection);
  fclose($connection);
  return $answer; }

$pageProgram = 'Documentation/Build/hrdyno-page-cli.php';
$pageReport = "\nHRDyno 1.2.3\n  Kernel     <b>4.5.6</b>, requires 4.5.6\n\nA section\n  A label longer than its column FAILED, reports 7.8.9\n\n1 check(s) failed. See a document.\n\nCore version 1.2.3 reported the above.\n";
$pageTests = "Tests\n  all         NOT RUN. There are 2.\n  test_one    NOT RUN. The first.\n  test_two    FAILED, 1 of 2 checks. The second.\n              FAIL <i>one</i>\n";
$pageShell = startCommand(array('bash', '-c', '{ printf "%s\0%s\0" "$1" "$2"; sleep 60; } 2>/dev/null | php '.$pageProgram.'; :', 'page', $pageReport, $pageTests));
$pageSaid = (string)fgets($pageShell[1]);
list ($pagePort, $pageKey) = (preg_match('#^HRDyno\'s page is at http://127\.0\.0\.1:([0-9]+)/\?key=([0-9a-f]{32}) #', $pageSaid, $found) === 1) ? array((int)$found[1], $found[2]) : array(0, '');
check('the landing page\'s program says where on 127.0.0.1 the page is, with a key', $pagePort > 0, $pageSaid);
$silentConnection = @stream_socket_client('tcp://127.0.0.1:'.$pagePort, $errorNumber, $errorText, 2);
$pageAnswer = askPage($pagePort, array('GET /report?key='.$pageKey.' HTTP/1.1', 'Host: 127.0.0.1:'.$pagePort));
check('a browser on this machine is shown the report, while another connection says nothing', $silentConnection !== FALSE && strpos($pageAnswer, 'HTTP/1.1 200 ') === 0 && strpos($pageAnswer, '<h1>HRDyno 1.2.3</h1>') !== FALSE && strpos($pageAnswer, '<p>Report: <b class="failed">FAILED</b>, 1 check.</p>') !== FALSE);
check('a label that fills its column is told from what is said of it', strpos($pageAnswer, '<th scope="row">A label longer than its column</th><td><b class="failed">FAILED</b>, reports 7.8.9</td>') !== FALSE);
$pageAnswer .= askPage($pagePort, array('GET /?key='.$pageKey.' HTTP/1.1', 'Host: localhost'));
check('markup in what it is handed is text on the page', strpos($pageAnswer, '&lt;b&gt;4.5.6&lt;/b&gt;') !== FALSE && strpos($pageAnswer, '&lt;i&gt;one&lt;/i&gt;') !== FALSE && preg_match('/<b>4|<i>/', $pageAnswer) !== 1);
check('there is a button for each test & one for all of them', substr_count($pageAnswer, '<button ') === 3 && strpos($pageAnswer, 'action="/run/test_two?key='.$pageKey.'"') !== FALSE);
$pageAnswer = askPage($pagePort, array('GET / HTTP/1.1', 'Host: localhost'));
check('without the key the page has no button, & does not hold the key', strpos($pageAnswer, 'HTTP/1.1 200 ') === 0 && strpos($pageAnswer, '<button ') === FALSE && $pageKey !== '' && strpos($pageAnswer, $pageKey) === FALSE);
// Each of these is refused. None may be shown the report or have a name handed on, & the first name that is handed on is read further down.
$press = 'POST /run/test_one?key='.$pageKey.' HTTP/1.1';
foreach (array('for another host name' => array('403', 'GET / HTTP/1.1', 'Host: example.org'), 'that names no host' => array('403', 'GET / HTTP/1.1'), 'that came through a proxy' => array('403', 'GET / HTTP/1.1', 'Host: localhost', 'X-Forwarded-For: 192.0.2.1'),
  'for another page' => array('404', 'GET /dynoCore.php HTTP/1.1', 'Host: localhost'), 'with another key' => array('404', 'GET /?key='.str_repeat('0', 32).' HTTP/1.1', 'Host: localhost'), 'that only reads a button\'s address' => array('404', 'GET /run/test_one?key='.$pageKey.' HTTP/1.1', 'Host: localhost'),
  'to press for another host name' => array('403', $press, 'Host: example.org'), 'to press that came through a proxy' => array('403', $press, 'Host: localhost', 'Via: 1.1 proxy'), 'to press without the key' => array('405', 'POST /run/test_one HTTP/1.1', 'Host: localhost'),
  'to press with an empty key' => array('403', 'POST /run/test_one?key= HTTP/1.1', 'Host: localhost'), 'to press with another key' => array('403', 'POST /run/test_one?key='.str_repeat('0', 32).' HTTP/1.1', 'Host: localhost'), 'to press a name that is no test' => array('404', 'POST /run/test_three?key='.$pageKey.' HTTP/1.1', 'Host: localhost'),
  'to press a test with something added' => array('404', 'POST /run/test_one;id?key='.$pageKey.' HTTP/1.1', 'Host: localhost'), 'to press what stands beneath a test' => array('404', 'POST /run/FAIL?key='.$pageKey.' HTTP/1.1', 'Host: localhost')) as $requestKind => $requestLines) {
  $pageAnswer = askPage($pagePort, array_slice($requestLines, 1));
  check('a request '.$requestKind.' is refused with '.$requestLines[0].' & shown nothing', strpos($pageAnswer, 'HTTP/1.1 '.$requestLines[0].' ') === 0 && strpos($pageAnswer, '4.5.6') === FALSE, substr($pageAnswer, 0, 40)); }
$pageAnswer = askPage($pagePort, array($press, 'Host: localhost'));
check('a button hands on the name of its test, the first name handed on, & sends the browser back to the page', strpos($pageAnswer, 'HTTP/1.1 303 ') === 0 && strpos($pageAnswer, 'Location: /?key='.$pageKey."\r\n") !== FALSE && fgets($pageShell[1]) === "test_one\n");
$pageAnswer = askPage($pagePort, array('GET /?key='.$pageKey.' HTTP/1.1', 'Host: localhost'));
check('nothing can be pressed until that test is heard of', strpos($pageAnswer, '<b class="said">WAITING</b>') !== FALSE && strpos($pageAnswer, '<button ') === FALSE);
askPage($pagePort, array('POST /run/all?key='.$pageKey.' HTTP/1.1', 'Host: localhost'));
$pageStatus = '';
foreach ((array)glob('/proc/[0-9]*/cmdline') as $processFile) if (strpos((string)@file_get_contents($processFile), "php\0".$pageProgram."\0") === 0) $pageStatus = (string)@file_get_contents(dirname($processFile).'/status');
check('the program that answers has given up root & root\'s groups', preg_match('/^Uid:(?:\t[1-9][0-9]*){4}$/m', $pageStatus) === 1 && preg_match('/^Gid:(?:\t[1-9][0-9]*){4}$/m', $pageStatus) === 1 && preg_match('/^Groups:\t(?:[1-9][0-9]* ?)*$/m', $pageStatus) === 1, $pageStatus);
proc_terminate($pageShell[0], 9);
$isOver = FALSE;
for ($attempt = 0; $attempt < 50 && !$isOver; $attempt++) { usleep(20000); $isOver = !proc_get_status($pageShell[0])['running']; }
check('nothing is answered once what started the page is killed', $isOver && askPage($pagePort, array('GET / HTTP/1.1', 'Host: localhost')) === '');
// What was handed on is there already, so this is not waited for. A page that outlived what started it would hold it open.
stream_set_blocking($pageShell[1], FALSE);
check('a button pressed while a test ran handed nothing on', stream_get_contents($pageShell[1]) === '');
fclose($pageShell[1]);
proc_close($pageShell[0]);
list ($pageExit, $pageSaid) = runCommand(array('php', $pageProgram));
check('the page\'s program stops with a reason where it is handed no report', $pageExit === 64 && strpos($pageSaid, 'it was handed no report') !== FALSE, $pageSaid);

finish('test_dyno');
