<?php
// / -----------------------------------------------------------------------------------
// / Copyright Information ...
// / HRProprietary Engine, Copyright on 12/23/2026 by Justin Grimes, www.github.com/zelon88
// /
// / License Information ...
// / This project is protected by the GNU GPLv3 Open-Source license.
// / https://www.gnu.org/licenses/gpl-3.0.html
// /
// / File Information ...
// / v5.1.8.
// / HRDyno's landing page. It shows what -v prints as a page, to a browser on this machine. Where it is handed the tests as well, they have a
// / tab of their own with a button for each, & the report has the other.
// /   php dynoCore.php -v | php Documentation/Build/hrdyno-page-cli.php
// / Run that as root from /DATA/HRDyno/Application where HRDyno is installed, & end it with Ctrl+C.
// / hrdyno-start.sh --page  runs this for an HRDyno that is in memory, & with --test hands it the tests.
// /
// / IT IS HANDED TEXT, & SHOWS IT. The first text is the report. A second, after a zero byte, says how each test stands, as hrdyno-tests.sh
// / writes it, & each one after that takes its place. A request changes neither, & nothing a request holds is printed or put into the page.
// / A BUTTON SENDS THE NAME OF A TEST, & NOTHING ELSE. The name is looked for among those it was handed, & printed on a line of its own for
// / hrdyno-tests.sh to run. A button works only on the page opened at the whole address this prints, because that holds a key made for this run,
// / so no other page a browser has open can press one. Nothing can be pressed while a test runs.
// / IT ANSWERS THIS MACHINE ALONE. It listens on 127.0.0.1 & nowhere else. A request that came through a proxy, or that names
// / another host, is refused.
// / IT ANSWERS ONLY WHILE ROOT RUNS IT. Root starts it, & it gives root up before it reads anything. Before each answer it looks for
// / the process that started it, & ends where that is gone, however that one ended.
// / It listens on port 8017, or on one the system picks where another program has that, & prints the address.
// /
// / It needs PHP's posix extension, as the Engine does. It exits 64 where root did not start it or it was handed no report, & 69 where
// / the extension is missing, root could not be given up or it could not listen.
// / It writes no file, removes nothing & runs no command.
// / It is a PHP build tool, so it is gated three ways. See --About Where They Live-- in Documentation/ABOUT_QUALITY_CONTROL.txt.
// /
// / <3 Open-Source
// / -----------------------------------------------------------------------------------

if (PHP_SAPI !== 'cli') { if (!headers_sent()) http_response_code(404); die(); }

// / A request carries a method, a host, a gateway, a server name or a remote address, & a tool run from a terminal carries none of them.
foreach (array('REQUEST_METHOD', 'HTTP_HOST', 'GATEWAY_INTERFACE', 'SERVER_NAME', 'REMOTE_ADDR') as $requestVariable) if (getenv($requestVariable) !== FALSE or isset($_SERVER[$requestVariable])) die();

// / Says why there is no page, & stops.
function pageStop($status, $reason) { fwrite(STDERR, 'hrdyno-page-cli.php: '.$reason.', & no page was shown.'.PHP_EOL); exit($status); }

// / Root is given up at once, because this listens. Root's other groups go first, then the group, then the user.
// / SUDO_UID names whoever ran sudo. Where that is root itself, or nobody ran sudo, this lands on nobody.
if (!function_exists('posix_geteuid')) pageStop(69, 'PHP has no posix extension, which the Engine needs as well');
if (posix_geteuid() !== 0) pageStop(64, 'this must be started by root, because HRDyno answers only while root runs it');
$startedBy = posix_getppid();
$landingUser = ctype_digit((string)getenv('SUDO_UID')) ? (int)getenv('SUDO_UID') : 0;
$landingGroup = ctype_digit((string)getenv('SUDO_GID')) ? (int)getenv('SUDO_GID') : 0;
if ($landingUser === 0 or $landingGroup === 0) $landingUser = $landingGroup = 65534;
if (!posix_initgroups('nobody', $landingGroup) or !posix_setgid($landingGroup) or !posix_setuid($landingUser) or posix_geteuid() === 0) pageStop(69, 'root could not be given up');

$style = <<<'STYLE'

:root { color-scheme: light dark; --sheet: #eef1f3; --ink: #23282c; --quiet: #56616a; --rule: #c5cdd3; --ok: #3b6d0f; --said: #1a5e92; --failed: #ad1f17; }
@media (prefers-color-scheme: dark) { :root { --sheet: #1f2427; --ink: #e8ecef; --quiet: #a3aeb6; --rule: #414a51; --ok: #a5d045; --said: #7fc4f3; --failed: #ff8f85; } }
body { margin: 0 auto; max-width: 80rem; padding: 2.5rem 1.5rem 3rem; background: var(--sheet); color: var(--ink); font: 1rem/1.45 system-ui, sans-serif; }
header { display: flex; flex-wrap: wrap; align-items: end; gap: 1.5rem 3rem; margin-bottom: 2.75rem; }
header div { flex: 1 1 22rem; }
header table { flex: 1 1 22rem; }
img { display: block; width: 14.5rem; height: auto; margin-bottom: 1.5rem; }
h1 { margin: 0; font-size: 2.75rem; line-height: 1.1; }
header p { margin: .4rem 0 0; font-size: 1.35rem; font-weight: 600; }
main { columns: 2 30rem; column-gap: 3rem; }
section { break-inside: avoid; margin-bottom: 2.25rem; }
h2 { margin: 0; padding-bottom: .35rem; border-bottom: 3px solid var(--ink); font-size: 1.15rem; line-height: 1.3; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: .35rem 0; border-bottom: 1px solid var(--rule); text-align: start; vertical-align: top; overflow-wrap: anywhere; }
th { width: 40%; padding-inline-end: 1rem; color: var(--quiet); font-weight: 400; }
.ok { color: var(--ok); }
.said { color: var(--said); }
.failed { color: var(--failed); }
nav { display: flex; gap: .5rem; margin-bottom: 1.75rem; border-bottom: 3px solid var(--ink); }
nav a { padding: .45rem 1.25rem; border: 2px solid var(--rule); border-bottom: 0; border-radius: .4rem .4rem 0 0; color: var(--ink); font-weight: 600; text-decoration: none; }
nav a:hover, nav a:focus-visible { border-color: var(--ink); }
nav a[aria-current] { border-color: var(--ink); background: var(--ink); color: var(--sheet); }
.tests th, .tests td { vertical-align: baseline; }
.tests th { width: 15rem; color: var(--ink); }
.tests td:last-child { width: 5rem; text-align: end; }
.tests small { display: block; color: var(--quiet); font-size: .9rem; }
button { padding: .15rem .9rem; border: 2px solid var(--said); border-radius: .3rem; background: none; color: var(--said); font: inherit; font-weight: 600; cursor: pointer; }
button:hover, button:focus-visible { background: var(--said); color: var(--sheet); }
@media (max-width: 45rem) {
.tests tr { display: grid; grid-template-columns: 1fr auto; gap: .25rem 1rem; padding: .6rem 0; border-bottom: 1px solid var(--rule); }
.tests th, .tests td { width: auto; padding: 0; border: 0; }
.tests td:nth-child(2) { grid-area: 2 / 1 / 3 / 3; } }
footer { margin-top: 1rem; max-width: 46rem; color: var(--quiet); }

STYLE;

// / Gives text as it may stand in the page, whatever it holds.
function shown($text) { return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE | ENT_DISALLOWED | ENT_HTML5, 'UTF-8'); }

// / Reads the report into its blocks, in order. A block is the line at the left edge that begins it & the rows set in beneath it.
// / A row is a label & what is said of it. The two are a gap apart, or one space where a long label filled its column.
function blocksOf($report) {
  $blocks = array();
  foreach (explode("\n", $report) as $line) {
    $line = rtrim($line);
    if ($line === '') continue;
    if ($line[0] !== ' ' or $blocks === array()) $blocks[] = array(trim($line), array());
    else $blocks[count($blocks) - 1][1][] = (preg_match('/^ +(\S.*?)(?: {2,}| (?=(?:OK|FAILED|NOT [A-Z]{2,})\b))(\S.*)$/D', $line, $found) === 1) ? array($found[1], $found[2]) : array('', trim($line)); }
  return $blocks; }

// / Draws what is said of one thing. The words written in capitals say how it stands, so they are what is colored.
function stateShown($said) {
  $standing = (strpos($said, 'FAILED') === 0) ? 'failed' : ((preg_match('/^OK\b|\bOK$/D', $said) === 1) ? 'ok' : 'said');
  return preg_replace('/^[A-Z]{2,}(?: [A-Z]{2,})*\b|\bOK$/D', '<b class="'.$standing.'">$0</b>', shown($said)); }

// / Draws the rows of one block.
function rowsShown($rows) {
  $drawn = '';
  foreach ($rows as list ($label, $said)) $drawn .= '<tr><th scope="row">'.shown($label).'</th><td>'.stateShown($said).'</td></tr>'."\n";
  return ($drawn === '') ? '' : '<table>'."\n".$drawn.'</table>'."\n"; }

// / Reads how the tests stand. Gives each test's name with what is said of it & the lines beneath it, & whether one is running, in that order.
// / A test's line is set in by two spaces, & a line beneath it further. Nothing else is read as a name.
function testsIn($tests) {
  $standing = array();
  $lastName = '';
  foreach (explode("\n", $tests) as $line) {
    if (preg_match('/^  ([A-Za-z0-9_]+) +(\S.*)$/D', $line, $found) === 1) $standing[$lastName = $found[1]] = array($found[2]);
    else if ($lastName !== '' && trim($line) !== '') $standing[$lastName][] = trim($line); }
  return array($standing, preg_match('/^  [A-Za-z0-9_]+ +(?:RUNNING|WAITING)\b/m', $tests) === 1); }

// / Draws the tests, with a button for each where one may be pressed.
function testsShown($standing, $isRunning, $key) {
  $drawn = '<table class="tests">'."\n";
  foreach ($standing as $name => $lines) {
    $drawn .= '<tr><th scope="row">'.shown($name).'</th><td>'.stateShown(array_shift($lines));
    foreach ($lines as $line) $drawn .= '<small>'.shown($line).'</small>';
    $drawn .= '</td><td>'.(($isRunning or $key === '') ? '' : '<form method="post" action="/run/'.shown($name).'?key='.$key.'"><button aria-label="Run '.shown($name).'">Run</button></form>').'</td></tr>'."\n"; }
  return $drawn.'</table>'."\n".($key === '' ? '<p>To run one, open the whole address HRDyno printed as it started.</p>'."\n" : ''); }

// / Makes the page. The first block with rows is the application & what it runs on, & every other line of the report follows it in order.
// / -v counts what failed near its end & closes with one line it always prints, so a report without that line was cut short & is said to be.
// / Where there are tests they are the tab the page opens on, & the report is the other. How all of them stand is said above both. While one
// / runs, their tab asks for itself again every two seconds.
function pageOf($report, $style, $standing, $isRunning, $key, $isReport) {
  $blocks = blocksOf($report);
  $top = 0;
  foreach ($blocks as $position => $block) if ($block[1] !== array()) { $top = $position; break; }
  if (preg_match('/^([0-9]+) check\(s\) failed\./m', $report, $found) === 1) $verdict = 'FAILED, '.$found[1].($found[1] === '1' ? ' check.' : ' checks.');
  else if (preg_match('/^Core version .* reported the above\.$/m', $report) === 1) $verdict = 'OK, no check failed.';
  else $verdict = 'FAILED, it was cut short.';
  $isReport = ($isReport or $standing === array());
  $tabs = ($standing === array()) ? '' : '<nav>'."\n".'<a href="/'.($key === '' ? '' : '?key='.$key).'"'.($isReport ? '' : ' aria-current="page"').'>Tests</a>'."\n".'<a href="/report'.($key === '' ? '' : '?key='.$key).'"'.($isReport ? ' aria-current="page"' : '').'>Report</a>'."\n".'</nav>'."\n";
  $logo = (string)@file_get_contents('Resources/Engine/UI/HRProprietary_logo.png');
  $page = '<!DOCTYPE html>'."\n".'<html lang="en">'."\n".'<head>'."\n".'<meta charset="utf-8">'."\n".'<meta name="viewport" content="width=device-width, initial-scale=1">'."\n"
    .'<title>'.shown($blocks[$top][0]).'</title>'."\n".(($isRunning && !$isReport) ? '<meta http-equiv="refresh" content="2">'."\n" : '').'<link rel="icon" href="data:,">'."\n".'<style>'.$style.'</style>'."\n".'</head>'."\n".'<body>'."\n".'<header>'."\n".'<div>'."\n"
    .($logo === '' ? '' : '<img src="data:image/png;base64,'.base64_encode($logo).'" alt="HRProprietary">'."\n")
    .'<h1>'.shown($blocks[$top][0]).'</h1>'."\n".'<p>Report: '.stateShown($verdict).'</p>'."\n".(isset($standing['all']) ? '<p>Tests: '.stateShown($standing['all'][0]).'</p>'."\n" : '').'</div>'."\n".rowsShown($blocks[$top][1]).'</header>'."\n".$tabs;
  if (!$isReport) return $page.testsShown($standing, $isRunning, $key).'</body>'."\n".'</html>'."\n";
  $page .= '<main>'."\n";
  foreach ($blocks as $position => $block) if ($position !== $top) $page .= ($block[1] === array()) ? '<p>'.shown($block[0]).'</p>'."\n" : '<section>'."\n".'<h2>'.shown($block[0]).'</h2>'."\n".rowsShown($block[1]).'</section>'."\n";
  return $page.'</main>'."\n".'<footer>This is what <code>php dynoCore.php -v</code> printed as HRDyno was started. The page closes when the command that started it does. <code>php dynoCore.php -h</code> lists every command.</footer>'."\n".'</body>'."\n".'</html>'."\n"; }

// / Answers one request, which is everything a browser sent up to the first empty line. Every refusal is one sentence.
// / A button that may be pressed has its test's name printed, & the browser is sent back to the page.
function answerTo($request) {
  global $report, $style, $tests, $pressed, $key;
  $lines = explode("\r\n", (string)strstr($request, "\r\n\r\n", TRUE));
  $requestLine = array_shift($lines);
  $hosts = array();
  $isProxied = FALSE;
  foreach ($lines as $line) {
    $headerName = strtolower(trim((string)strstr($line, ':', TRUE)));
    if ($headerName === 'host') $hosts[] = strtolower(trim(substr((string)strstr($line, ':'), 1)));
    if (preg_match('/^(?:via|forwarded|x-forwarded.*|x-real-ip)$/D', $headerName) === 1) $isProxied = TRUE; }
  $askedFor = (string)(explode(' ', $requestLine)[1] ?? '');
  // / The page has two addresses, one for each tab, each with the key or without it.
  $isReport = (strpos($askedFor, '/report') === 0);
  $askedKey = (string)substr($askedFor, $isReport ? 7 : 1);
  $hasKey = ($key !== '' && hash_equals('?key='.$key, $askedKey));
  list ($standing, $isRunning) = testsIn($tests);
  // / A test whose button was pressed is waiting until something is heard of it.
  if ($pressed !== '') list ($standing[$pressed], $isRunning) = array(array('WAITING'), TRUE);
  $extraHeader = '';
  $contentType = 'plain';
  if (preg_match('/^[A-Z]+ \S+ HTTP\/1\.[01]$/D', $requestLine) !== 1) list ($status, $answer) = array('400 Bad Request', 'This is not a request a browser makes.');
  else if (count($hosts) !== 1 or preg_match('/^(?:127\.0\.0\.1|localhost)(?::[0-9]{1,5})?$/D', $hosts[0]) !== 1) list ($status, $answer) = array('403 Forbidden', 'HRDyno answers to 127.0.0.1 & localhost alone.');
  else if ($isProxied) list ($status, $answer) = array('403 Forbidden', 'HRDyno answers no request that came through a proxy.');
  else if ($key !== '' && preg_match('/^POST \/run\/([^\/?]*)\?key=([^&]*) HTTP/', $requestLine, $found) === 1) {
    if (!hash_equals($key, $found[2])) list ($status, $answer) = array('403 Forbidden', 'This button does not hold the key HRDyno printed as it started.');
    else if (!isset($standing[$found[1]])) list ($status, $answer) = array('404 Not Found', 'HRDyno has no test of that name.');
    else {
      if (!$isRunning) print(($pressed = $found[1]).PHP_EOL);
      list ($status, $answer) = array('303 See Other', 'The page says how it goes.');
      $extraHeader = 'Location: /?key='.$key."\r\n"; } }
  else if (preg_match('/^(?:GET|HEAD) /', $requestLine) !== 1) list ($status, $answer, $extraHeader) = array('405 Method Not Allowed', 'HRDyno\'s page can be read, & its buttons pressed, & nothing else.', 'Allow: GET, HEAD'."\r\n");
  else if (strpos($askedFor, '/') !== 0 or ($askedKey !== '' && !$hasKey)) list ($status, $answer) = array('404 Not Found', 'HRDyno has one page, at the address it printed as it started.');
  else {
    list ($status, $contentType) = array('200 OK', 'html');
    $answer = pageOf($report, $style, $standing, $isRunning, $hasKey ? $key : '', $isReport); }
  return 'HTTP/1.1 '.$status."\r\n".$extraHeader.'Content-Type: text/'.$contentType.'; charset=utf-8'."\r\n".'Content-Length: '.strlen($answer)."\r\n".'Connection: close'."\r\n".'Cache-Control: no-store'."\r\n"
    .'Content-Security-Policy: default-src \'none\'; img-src data:; style-src \'sha256-'.base64_encode(hash('sha256', $style, TRUE)).'\'; base-uri \'none\'; form-action '.($hasKey ? '\'self\'' : '\'none\'').'; frame-ancestors \'none\''."\r\n"
    .'X-Content-Type-Options: nosniff'."\r\n".'Referrer-Policy: no-referrer'."\r\n".'Cross-Origin-Resource-Policy: same-origin'."\r\n"."\r\n".(strpos($requestLine, 'HEAD ') === 0 ? '' : $answer); }

// / Takes each text that is whole out of what has arrived, & leaves the rest there. A zero byte ends one.
function textsIn(&$arrived) {
  $texts = explode("\0", $arrived);
  $arrived = array_pop($texts);
  return $texts; }

if ($argc > 1 or stream_isatty(STDIN)) pageStop(64, 'it takes a report & no argument, as  php dynoCore.php -v | php Documentation/Build/hrdyno-page-cli.php  does');
// / The tests come after the report where there are any, so this waits for them or for the pipe to close. A plain pipe holds a report & no zero byte.
$arrived = $pressed = '';
$texts = array();
while (count($texts) < 2 && !feof(STDIN) && strlen($arrived) < 1048576) {
  $arrived .= (string)fread(STDIN, 65536);
  $texts = array_merge($texts, textsIn($arrived)); }
$report = (string)($texts[0] ?? $arrived);
$tests = (count($texts) > 1) ? (string)end($texts) : '';
if (trim($report) === '') pageStop(64, 'it was handed no report');
$key = ($tests === '') ? '' : bin2hex(random_bytes(16));

$listener = @stream_socket_server('tcp://127.0.0.1:8017');
if ($listener === FALSE) $listener = @stream_socket_server('tcp://127.0.0.1:0');
if ($listener === FALSE) pageStop(69, 'it could not listen on 127.0.0.1');
print('HRDyno\'s page is at http://'.stream_socket_get_name($listener, FALSE).'/'.($key === '' ? '' : '?key='.$key).' on this machine. It closes when this command does.'.PHP_EOL);

// / Each connection is held with what it has sent, what it is still owed & the second it is let go at. None is ever waited for, & the
// / oldest is let go where there are more than 32, so one that says nothing, or reads nothing, keeps nobody else waiting.
$connections = array();
while (TRUE) {
  $readable = array($listener);
  $writable = $excepted = array();
  if ($key !== '' && !feof(STDIN)) $readable[] = STDIN;
  foreach ($connections as list ($stream, , $owed)) if ($owed === '') $readable[] = $stream; else $writable[] = $stream;
  if (@stream_select($readable, $writable, $excepted, 1) === FALSE) $readable = $writable = array();
  // / What started this is looked for here, below the wait & above every answer.
  if (posix_getppid() !== $startedBy) exit(0);
  // / How the tests stand is read above every answer as well, so an answer is never older than what has arrived.
  if (in_array(STDIN, $readable, TRUE)) {
    $arrived .= (string)fread(STDIN, 65536);
    foreach (textsIn($arrived) as $text) list ($tests, $pressed) = array($text, ''); }
  if (in_array($listener, $readable, TRUE) && ($stream = @stream_socket_accept($listener, 0)) !== FALSE) {
    stream_set_blocking($stream, FALSE);
    $connections[] = array($stream, '', '', time() + 5);
    if (count($connections) > 32) @fclose(array_shift($connections)[0]); }
  foreach ($connections as $position => list ($stream, $sent, $owed, $letGoAt)) {
    $isDone = (time() >= $letGoAt);
    if (in_array($stream, $readable, TRUE)) {
      $connections[$position][1] = $sent = $sent.(string)@fread($stream, 8192);
      if (strpos($sent, "\r\n\r\n") !== FALSE) $connections[$position][2] = answerTo($sent);
      else if (feof($stream) or strlen($sent) > 16384) $isDone = TRUE; }
    else if (in_array($stream, $writable, TRUE)) {
      $written = @fwrite($stream, $owed);
      $connections[$position][2] = $owed = substr($owed, (int)$written);
      if ($written === FALSE or $owed === '') $isDone = TRUE; }
    if ($isDone) { @fclose($stream); unset($connections[$position]); } } }
