<?php
// / -----------------------------------------------------------------------------------
// / Copyright information ...
// / HRProprietary Engine, Copyright on 12/23/2026 by Justin Grimes, www.github.com/zelon88
// /
// / License information ...
// / This project is protected by the GNU GPLv3 Open-Source license.
// / https://www.gnu.org/licenses/gpl-3.0.html
// /
// / Application information ...
// / HRDyno is the stand the HRProprietary Engine is run on, with no product around it.
// / It accepts everything the Engine's library holds, so a release of the Engine is tried on what it ships.
// /
// / File information ...
// / v5.1.8.
// / HRDyno's entry point. It was begun from Example/Starter, & boots through the kernel as every application on the Engine does.
// / It supplies what the kit's README.txt asks of an application that accepts the whole library, & no more.
// / What it accepts is listed in Resources/Contract/app-engine-config.php, & the cores it pins are listed in verifyInstallation() below.
// / Documentation/Build/Tests/test_dyno-cli.php fails, by name, where the library or the Engine holds something HRDyno does not accept.
// / Documentation/ABOUT_HRDYNO.txt says how HRDyno is installed & taken away, & what it does not do yet.
// /
// / Hardware requirements ...
// / See the application's README, where its requirements are kept & checked.
// /
// / Dependency requirements ...
// / The authoritative list of dependencies is Resources/Engine/depends.php & Resources/Contract/depends.php, the Engine's half & the application's, & nothing else.
// / Run  php dynoCore.php -v  to see what this installation has.
// /
// / <3 Open-Source
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / A function to verify that this installation is complete, current & usable.
// / Accepts nothing. Returns a verification boolean, the path of the config file, the version
// / versionInfo.php reports & the core loaded flag, in that order.
// / The pins below are this application's. Each Engine component is pinned exactly, at the version it declares, & config.php at the
// / oldest one this file accepts. Everything else is the kernel's verifyInstallationState(), which every application on the Engine boots through.
// / Every core the Engine ships is pinned here but three. The Engine pins its own Environment Core. The Page Core draws pages & the
// / App Core serves apps into one, & HRDyno serves none through a web server yet, so both are pinned when it does.
function verifyInstallation() {
  // / Set variables.
  global $DynoVersion, $EngineApplicationVersion, $RequiredConfigVersion, $RequiredSetupCoreVersion, $RequiredDependencyCoreVersion, $RequiredDependsVersion, $RequiredPipelineCoreVersion, $RequiredGateCoreVersion, $RequiredWorkflowCoreVersion, $RequiredAuthenticationCoreVersion, $RequiredEmailCoreVersion, $RequiredEventCoreVersion, $RequiredStorageCoreVersion, $RequiredEncryptionCoreVersion, $RequiredEngineVersion, $RequiredConfigScript, $RequiredSecretVersion, $CoreLoaded, $Version, $EnableMemoryProtection;
  $InstallationIsVerified = FALSE;
  $ConfigFile = '';
  // / Every file of this application's own refuses to run unless this is set, so it is set before the kernel reads one.
  $CoreLoaded = TRUE;
  // / This application's own version, which Resources/versionInfo.php must report as well.
  // / It is handed to the Engine here, where it is defined, so there is only ever one copy.
  $DynoVersion = 'v5.1.8';
  $DynoVersion = ltrim($DynoVersion, 'vV');
  $EngineApplicationVersion = $DynoVersion;
  // / The oldest config.php this file accepts. Raise it when either half of the template gains or loses a setting, with $ConfigVersion in HRDyno's half.
  $RequiredConfigVersion = 'v5.1.8';
  $RequiredConfigVersion = ltrim($RequiredConfigVersion, 'vV');
  // / The Engine's cores, one line for each. A core canon adds is one line here.
  // / php dynoCore.php --build --pins --write writes each of these from the file it names, so none is moved by hand.
  $RequiredSetupCoreVersion = 'v5.1.8';
  $RequiredSetupCoreVersion = ltrim($RequiredSetupCoreVersion, 'vV');
  $RequiredDependencyCoreVersion = 'v5.1.8';
  $RequiredDependencyCoreVersion = ltrim($RequiredDependencyCoreVersion, 'vV');
  $RequiredPipelineCoreVersion = 'v5.1.8';
  $RequiredPipelineCoreVersion = ltrim($RequiredPipelineCoreVersion, 'vV');
  $RequiredGateCoreVersion = 'v5.1.0';
  $RequiredGateCoreVersion = ltrim($RequiredGateCoreVersion, 'vV');
  $RequiredWorkflowCoreVersion = 'v5.2.1';
  $RequiredWorkflowCoreVersion = ltrim($RequiredWorkflowCoreVersion, 'vV');
  $RequiredAuthenticationCoreVersion = 'v5.1.8';
  $RequiredAuthenticationCoreVersion = ltrim($RequiredAuthenticationCoreVersion, 'vV');
  $RequiredEmailCoreVersion = 'v5.0.0';
  $RequiredEmailCoreVersion = ltrim($RequiredEmailCoreVersion, 'vV');
  $RequiredEventCoreVersion = 'v4.3.1';
  $RequiredEventCoreVersion = ltrim($RequiredEventCoreVersion, 'vV');
  $RequiredStorageCoreVersion = 'v5.1.8';
  $RequiredStorageCoreVersion = ltrim($RequiredStorageCoreVersion, 'vV');
  $RequiredEncryptionCoreVersion = 'v5.1.7';
  $RequiredEncryptionCoreVersion = ltrim($RequiredEncryptionCoreVersion, 'vV');
  // / This application's half of the dependency manifest, an exact match as each core is.
  $RequiredDependsVersion = 'v5.1.8';
  $RequiredDependsVersion = ltrim($RequiredDependsVersion, 'vV');
  // / The Engine is an exact match as well. The build runs inside it & cannot write this pin, so it is moved by hand, with the version engine.php declares.
  $RequiredEngineVersion = 'v5.2.1';
  $RequiredEngineVersion = ltrim($RequiredEngineVersion, 'vV');
  // / The bootstrap script & the install secret, each an exact match. HRDyno ships no bootstrap script, which is no fault.
  // / The secret's is the format of a file the kernel writes, so no shipped file declares it & it is moved by hand.
  $RequiredConfigScript = 'v4.0.1';
  $RequiredConfigScript = ltrim($RequiredConfigScript, 'vV');
  $RequiredSecretVersion = 'v3.7.7';
  $RequiredSecretVersion = ltrim($RequiredSecretVersion, 'vV');
  // / The kernel verifies the installation against the pins above.
  list ($InstallationIsVerified, $ConfigFile) = verifyInstallationState(__FILE__, $DynoVersion, $RequiredConfigVersion);
  // / Manually clean up sensitive memory. Helps to keep track of variable assignments.
  // / $InstallationIsVerified, $ConfigFile & $CoreLoaded are not purged, because they are return values.
  purgeSensitiveMemory($EnableMemoryProtection);
  return array($InstallationIsVerified, $ConfigFile, $Version, $CoreLoaded); }
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / A function to list the formats the library's pipelines of one kind & one family declare.
// / Accepts the kind, the family & the list to read, which is Input or Output, in that order. An empty kind or an empty family is every one.
// / Returns each format once, less any extensionIsDangerous() refuses.
// / The lists are the pipelines' own, as the Pipeline Core verified them, so a format the library gains needs no line here.
function libraryFormats($pipelineKind, $pipelineFamily, $formatList) {
  // / Set variables.
  global $Pipelines, $EnableMemoryProtection;
  $LibraryFormats = $pipelineRecord = array();
  $formatName = '';
  foreach ((array)$Pipelines as $pipelineRecord) {
    if (($pipelineKind !== '' && $pipelineRecord['Kind'] !== $pipelineKind) or ($pipelineFamily !== '' && $pipelineRecord['Family'] !== $pipelineFamily)) continue;
    foreach ($pipelineRecord[$formatList] as $formatName) if (!extensionIsDangerous($formatName)) $LibraryFormats[] = $formatName; }
  $LibraryFormats = array_values(array_unique($LibraryFormats));
  // / Manually clean up sensitive memory. Helps to keep track of variable assignments.
  // / $LibraryFormats is not purged, because it is the return value.
  purgeSensitiveMemory($EnableMemoryProtection, $pipelineRecord, $formatName, $pipelineKind, $pipelineFamily, $formatList);
  return $LibraryFormats; }
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / A function to set this application's own global variables, which are those the library reads & the Engine does not set.
// / Accepts nothing. Returns a validity boolean, which is TRUE once every one has been set.
// / The Engine has started by the time this runs, so every pipeline is verified & what each declares is known.
// / A product reads what it converts from lists its administrator keeps in config.php. HRDyno offers whatever the library declares, so it
// / keeps no such list & reads the pipelines instead.
function verifyGlobals() {
  // / Set variables.
  global $InstLoc, $DirSep, $Pipelines, $SleepTimer, $DangerousFiles, $BootableIsoArray, $BootloadersDir, $StreamBaseURL, $SupportedConversionTypes, $StreamArray, $MediaOutputArray, $VideoOutputArray, $DearchiveArray, $Allowed, $EnableMemoryProtection;
  $GlobalsAreVerified = FALSE;
  $pipelineRecord = array();
  // / How long a pipeline waits, in seconds, before it asks a converter a second time. Each wait after it is a second longer.
  $SleepTimer = 0;
  // / What this application never handles, whatever a pipeline declares. It is the Example's list, & the contract maps DangerousFiles to it.
  $DangerousFiles = array(NULL, '.js', '.php', '.html', '.css', '.phar', '.recipe', '.opf', '..', 'index.php', 'index.html', '--');
  // / The bootable images the Archive pipeline makes. It declares none of them, so they are named here.
  // / Each needs the folder named beneath them, which the kit does not ship, so the pipeline refuses every one until it is there.
  $BootableIsoArray = array('iso_mbr-boot', 'iso_gpt-boot', 'iso_gpt-boot-x86', 'iso_gpt-boot-x86-64', 'iso_gpt-boot-arm32', 'iso_gpt-boot-arm64');
  $BootloadersDir = $InstLoc.$DirSep.'Resources'.$DirSep.'Bootloaders';
  // / The address a playlist's relative links are read against. An empty one means a playlist must carry whole addresses.
  $StreamBaseURL = '';
  // / Every family the library converts.
  $SupportedConversionTypes = array();
  foreach ((array)$Pipelines as $pipelineRecord) if ($pipelineRecord['Kind'] === 'conversion' && !in_array($pipelineRecord['Family'], $SupportedConversionTypes, TRUE)) $SupportedConversionTypes[] = $pipelineRecord['Family'];
  // / What the Stream pipeline fetches & writes, & what the Extractor opens.
  $StreamArray = libraryFormats('conversion', 'Stream', 'Input');
  $MediaOutputArray = libraryFormats('conversion', 'Audio', 'Output');
  $VideoOutputArray = libraryFormats('conversion', 'Video', 'Output');
  $DearchiveArray = libraryFormats('operation', 'Extract', 'Input');
  // / Every format anything here reads or writes, which verifyFile() & placeSessionFile() judge a file by.
  $Allowed = array_values(array_unique(array_merge(libraryFormats('', '', 'Input'), libraryFormats('', '', 'Output'), $BootableIsoArray)));
  $GlobalsAreVerified = TRUE;
  // / Manually clean up sensitive memory. Helps to keep track of variable assignments.
  // / $GlobalsAreVerified is not purged, because it is the return value.
  purgeSensitiveMemory($EnableMemoryProtection, $pipelineRecord);
  return array($GlobalsAreVerified); }
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / A function to describe this application's own half of config.php to the configuration utility.
// / Accepts nothing. Returns the model, keyed by section, which the contract names in $EngineConfigModelProvider.
// / The Engine models its own half in engineConfigModel(), & --config reads the two as one.
// / This array changes when this application's half of the template, Resources/Contract/config-template.php, changes.
// / A section the Engine's half shares is one section, & its name must match config.php exactly, the spelling of Security Informations included.
// / Each variable carries its Type, the variable it Depends on, & the Description config.php gives it.
function applicationConfigModel() {
  // / Set variables.
  global $EnableMemoryProtection;
  $ConfigModel = array();
  $ConfigModel = array(
    // / $ConfigVersion is declared above the first section header, so it belongs to no section.
    // / It is modelled here as read only, so no reset & no edit touches it.
    'Unsectioned' => array('Writable' => FALSE, 'Variables' => array(
      'ConfigVersion' => array('Type' => 'version', 'Depends' => '', 'Description' => 'Config Version. Read only. Raised by an update & by a repair.'))),
    'Security Informations' => array('Writable' => TRUE, 'Variables' => array(
      'VirusScan' => array('Type' => 'bool', 'Depends' => '', 'Description' => 'Virus Scanning'),
      'ScanCoreMemoryLimit' => array('Type' => 'int', 'Depends' => '', 'Description' => 'ScanCore Memory Limit'),
      'ScanCoreChunkSize' => array('Type' => 'int', 'Depends' => '', 'Description' => 'ScanCore Chunk Size'),
      'ScanCoreDebug' => array('Type' => 'bool', 'Depends' => '', 'Description' => 'ScanCore Debug Mode'),
      'ScanCoreVerbose' => array('Type' => 'bool', 'Depends' => '', 'Description' => 'ScanCore Enhanced Verbosity'),
      'StreamInspectionLayers' => array('Type' => 'int', 'Depends' => '', 'Description' => 'Stream Inspection Layers'),
      'StreamInspectionFilesPerLayer' => array('Type' => 'int', 'Depends' => 'StreamInspectionLayers', 'Description' => 'Stream Inspection Files Per Layer'),
      'DefaultStreamInspectionForfeitAction' => array('Type' => 'string', 'Depends' => '', 'Description' => 'Default Stream Inspection Forfeit Action'),
      'AllowSCADIncludeResolution' => array('Type' => 'bool', 'Depends' => '', 'Description' => 'Allow SCAD Include Resolution'),
      'MaxExtractedSize' => array('Type' => 'int', 'Depends' => '', 'Description' => 'Maximum Extracted Size'),
      'MaxExtractedFiles' => array('Type' => 'int', 'Depends' => '', 'Description' => 'Maximum Extracted Files'))),
    'General Information' => array('Writable' => TRUE, 'Variables' => array(
      'AllowBootableIsoImage' => array('Type' => 'bool', 'Depends' => '', 'Description' => 'Allow Creation Of Bootable ISO Images'),
      'Libraries' => array('Type' => 'array', 'Depends' => 'EnableAuthentication', 'Description' => 'Libraries'),
      'TrashLifetime' => array('Type' => 'int', 'Depends' => 'EnableAuthentication', 'Description' => 'Trash Lifetime'))));
  // / Manually clean up sensitive memory. Helps to keep track of variable assignments.
  // / $ConfigModel is not purged, because it is the return value.
  purgeSensitiveMemory($EnableMemoryProtection);
  return $ConfigModel; }
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / A function to give the help -h prints what only this application knows.
// / Accepts nothing. Returns the description, the arguments, the sections & the address the Engine's showHelpInfo() prints, keyed by those names.
// / The help is the Engine's, so it lists the Engine's commands itself. HRDyno has one command of its own.
function applicationHelpInfo() {
  // / Set variables.
  $HelpInfo = array(
    'Description' => 'The stand the HRProprietary Engine is run on. It accepts everything the Engine\'s library holds.',
    'Arguments' => array(
      '  --app-convert <IN> <OUT>    Convert one file with the first pipeline here that declares it.',
      '  --app-convert-<PIPELINE> <IN> <OUT>',
      '                              Convert it with the pipeline whose folder is named, such as markup.'),
    'Sections' => array(
      'Documentation' => array(
        '  Documentation/ABOUT_HRDYNO.txt              What HRDyno accepts, & how it is tried, inspected, installed & taken away.',
        '  Documentation/ABOUT_ENGINE_CONTRACT.txt     What an application supplies, & what the Engine works out itself.',
        '  Documentation/ERROR_DESCRIPTIONS.txt        Every warning & numbered error, its cause & its fix.')),
    'Address' => 'https://github.com/zelon88/HRProprietary');
  return $HelpInfo; }
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / A function to handle every argument beginning --app, which the kernel hands it.
// / Accepts the command, its first target & its second, in that order. Returns the exit status the command earned.
// / HRDyno has one command. It converts one file with the library's own code in its own sandbox, so that a person, or a test, can see a
// / pipeline work.  --app-convert  takes the first pipeline offered here that declares the conversion, &  --app-convert-markup  the one named.
// / What a pipeline declares is what decides, because the Engine lets a product's lists in config.php decide & HRDyno keeps none.
// / Status 0 is a file that was written, 1 a conversion that failed, 2 something this cannot be asked & 3 a pipeline that is not offered here.
// / Root converts nothing, because a converter reads what somebody else made. The web server's account does, as it does for a page.
function applicationArgumentHandler($cliCommand, $appTarget, $appSecondTarget) {
  // / Set variables.
  global $Lol, $DirSep, $Pipelines, $LogFile, $RunningAsRoot, $ApacheUser, $ConvertDir, $EnableMemoryProtection;
  $CommandStatus = 2;
  $answerText = $inputExtension = $outputExtension = $pipelineName = $chosenName = $newLines = '';
  $commandMatch = $pipelineRecord = $unmetRequirements = $lackingApprovals = $linesFound = array();
  $isDeclared = $isOffered = $recordWasRead = $wasConverted = $hadErrors = FALSE;
  $logLength = 0;
  $inputExtension = getExtension((string)$appTarget);
  $outputExtension = getExtension((string)$appSecondTarget);
  if (preg_match('/^--app-convert(?:-([a-z0-9]+))?$/D', (string)$cliCommand, $commandMatch) !== 1) $answerText = 'HRDyno accepts no '.printableText((string)$cliCommand, TRUE).' command. Run  php '.basename(__FILE__).' -h  for the one it does.';
  else if ($RunningAsRoot) $answerText = 'Root converts nothing. Run it as the web server\'s account, with  runuser -u '.$ApacheUser.' --  before it.';
  else if (preg_match('/^(?:\/[A-Za-z0-9._-]+)+$/D', $appTarget) !== 1 or preg_match('/^(?:\/[A-Za-z0-9._-]+)+$/D', $appSecondTarget) !== 1) $answerText = 'Name both files from the filesystem root, in letters, digits, dots, dashes & underscores.';
  else if (!is_file($appTarget) or is_link($appTarget) or !is_readable($appTarget)) $answerText = $appTarget.' is not a file this account can read.';
  else if (file_exists($appSecondTarget) or is_link($appSecondTarget) or !is_writable(dirname($appSecondTarget))) $answerText = $appSecondTarget.' is there already, or this account cannot write it.';
  else {
    foreach ((array)$Pipelines as $pipelineName => $pipelineRecord) {
      if ($pipelineRecord['Kind'] !== 'conversion' or (isset($commandMatch[1]) && strtolower($pipelineName) !== $commandMatch[1])) continue;
      if (!in_array($inputExtension, $pipelineRecord['Input'], TRUE) or !in_array($outputExtension, $pipelineRecord['Output'], TRUE) or in_array($inputExtension.'>'.$outputExtension, $pipelineRecord['Exclude'], TRUE)) continue;
      $isDeclared = TRUE;
      list ($isOffered, $unmetRequirements, $lackingApprovals, $recordWasRead) = pipelineMayBeOffered($pipelineName);
      $chosenName = $pipelineName;
      if ($isOffered) break; }
    if (!$isDeclared) $answerText = 'No pipeline '.(isset($commandMatch[1]) ? 'named '.$commandMatch[1].' ' : '').'declares '.$inputExtension.' to '.$outputExtension.'.';
    else if (!$isOffered) {
      $CommandStatus = 3;
      $answerText = 'The '.$chosenName.' pipeline is not offered here. '.(count($unmetRequirements) > 0 ? 'Not installed: '.implode(', ', $unmetRequirements).'.' : 'Its approvals do not let it run.'); }
    else {
      // / The folder the file is in stands for a session's, because a pipeline may look there for what the file names, as an OpenSCAD source does.
      $ConvertDir = dirname($appTarget).$DirSep;
      // / What the conversion logs is read back where it failed, so the reason is said here & not only in a file.
      clearstatcache();
      $logLength = (int)@filesize((string)$LogFile);
      list ($wasConverted, $hadErrors) = runConversion($Pipelines[$chosenName]['Family'], $appTarget, $appSecondTarget, $outputExtension, 0, 0, 0, 'auto');
      $CommandStatus = $wasConverted ? 0 : 1;
      $answerText = 'The '.$chosenName.' pipeline '.($wasConverted ? 'wrote' : 'did not write').' '.$appSecondTarget.'.';
      if (!$wasConverted) {
        $newLines = (string)@file_get_contents((string)$LogFile, FALSE, NULL, $logLength);
        preg_match_all('/^(?:WARNING|ERROR)!!![^:]*:[^:]*: (.+)$/m', $newLines, $linesFound);
        $answerText = $answerText.' '.implode(' ', $linesFound[1]); } } }
  print($answerText.$Lol);
  // / Manually clean up sensitive memory. Helps to keep track of variable assignments.
  // / $CommandStatus is not purged, because it is the return value.
  purgeSensitiveMemory($EnableMemoryProtection, $answerText, $inputExtension, $outputExtension, $pipelineName, $chosenName, $newLines, $commandMatch, $pipelineRecord, $unmetRequirements, $lackingApprovals, $linesFound, $isDeclared, $isOffered, $recordWasRead, $wasConverted, $hadErrors, $logLength, $cliCommand, $appTarget, $appSecondTarget);
  return $CommandStatus; }
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / getSandboxProfiles(), from here to the main logic, is the Example's, byte for byte, because it holds the profile of every tool the library runs.
// / Checks & corrections rest on its exact lines, so a change to one is made in Example/HRConvert2/convertCore.php & copied here whole.
// / Twelve functions the library calls stood beside it, each a copy too, until v5.1.8 made them the Engine's & the library's own.
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / A function to declare every sandbox profile this application uses.
// / Accepts nothing. Returns an array of profile name to a record describing it.
// /
// / This is CODE rather than configuration & it is never shown to an administrator.
// / Every entry below was arrived at by bisection rather than by reading documentation.
// / Documentation/Build/bisect.sh runs a conversion through stages that each add to a narrow base,
// / & each stage's own line says whether the conversion worked there. The stages are not in order of
// / width, so the least permissive profile that still runs is read from those lines, never from the
// / first stage that passed. It is written for LibreOffice, & another tool needs a copy edited for it.
// / An administrator has nothing to decide here. A looser profile is less safe & a tighter
// / one does not work, so there is no third option worth offering anybody.
// /
// / The Engine asks for this array as it starts, through $EngineSandboxProvider in the contract,
// / & assembles the sandbox from it. It knows nothing about LibreOffice or MeshLab & it does
// / not need to, because a profile is data.
// / An application with different tools declares different profiles & the Engine is
// / unchanged. That is the whole reason this is an array rather than a run of branches.
// /
// / Every field is optional except OperationType. A profile that needs nothing declares
// / nothing, which is why archive & poppler are one line each.
// /
// /   OperationType   What the per operation resource limit is looked up under.
// /   ReadOnlyPaths   Bound read only if present. A missing path is skipped rather than
// /                   refused, because a tool may be installed without its data.
// /   Tmpfs           An empty writable directory created inside the namespace.
// /   Environment     Set inside the namespace. NEVER prefixed onto the command, because
// /                   bwrap execs without a shell & would read NAME=value as a program.
// /   MapToRoot       Maps this process to root INSIDE the namespace & nowhere else.
// /                   An unprivileged user namespace, so it confers nothing on the host.
// /   MemoryVariables  Variables that tell the tool how much memory it may use, from v5.1.7, keyed by name, each
// /                   a whole percentage of the memory its type is allowed. The Engine sets each in mebibytes,
// /                   as 870MiB, wherever that figure applies. For a tool that holds itself to it, stops & says so.
// /   Overlays        Host files a calling pipeline's own file covers inside the namespace,
// /                   keyed by the host path & naming the file within the read only resource
// /                   the call carries. The host file is never touched. A host path that is
// /                   not a plain file here, or that is reached through a link, is skipped.
// /   AddressSpaceLimit  TRUE where the Engine holds each process of the tool to an address space of the
// /                   memory its type is allowed, with prlimit, from v5.0.0, wherever a scope can be made &
// /                   wherever it cannot. Only a tool measured under it says TRUE, because one that reserves
// /                   far more address space than it uses, as a JVM does, would be stopped by it.
// /   RequireSandbox  TRUE where the tool reads a file an upload names, or runs code one carries, &
// /                   nothing passed with its command stops it. The Engine never runs such a tool
// /                   without a sandbox, whatever --Require Sandbox-- & --Require Sandbox On Docker--
// /                   say, from v4.2.7. Pandoc, TeX & Graphviz are stopped with their commands instead,
// /                   by --sandbox, paranoid TeX & SERVER_NAME. ImageMagick, Tesseract & mat2 are
// /                   stopped by their policy or their command too, & are TRUE from v5.1.7 all the same,
// /                   for the reason each of their profiles gives.
// /   Reason          Why this profile is not empty. Read this before changing anything.
// /
// / Adding a profile.
// / Run bisect.sh, or a copy edited for the tool, against the conversion, add the entry, write the Reason & stop.
// / Nothing else in this application needs to know the profile exists.
function getSandboxProfiles() {
  // / Set variables.
  global $EnableMemoryProtection;
  $SandboxProfiles = array();
  $SandboxProfiles = array(

    // / LibreOffice starts a display server & probes OpenCL unless it is told not to.
    // / Both fail inside a namespace & both are slow before they fail.
    // / It draws an image a document links to by a relative or an absolute path, an image an HTML page saved as a doc names, & the
    // / picture an RTF's INCLUDEPICTURE names. sanitizeDocumentLinks() catches none of the three, so it is never run without a sandbox.
    'libreoffice' => array(
      'OperationType' => 'Document',
      'RequireSandbox' => TRUE,
      'ReadOnlyPaths' => array('/etc/libreoffice', '/etc/java'),
      'Environment' => array('SAL_USE_VCLPLUGIN' => 'svp', 'SAL_DISABLE_OPENCL' => '1'),
      'Reason' => 'Headless rendering with no display server & no OpenCL probing.'),

    // / Both major versions are bound, because a host may carry either.
    // / The delegate list & the rest of the configuration are the host's, & the policy is the calling pipeline's own, which covers the host's wherever a package or a build keeps one.
    // / ImageMagick is never run without a sandbox, from v5.1.7, whatever the settings say, because its approval record says so. The
    // / policy keeps it from reading a file an upload names, & the sandbox bounds what an exploit of one of its decoders could reach.
    // / Image, Trace & Identify run it under this profile.
    // / It keeps a picture whole in its own memory or whole in a file in /tmp, which is memory as well, so nearly all of its share is for
    // / those files, which it counts against its disk limit whether it maps them or not. What is left over is for what else it & Ghostscript
    // / write there. At its limit it says its cache resources are exhausted & exits 1. These variables can lower its policy & never raise it.
    'imagemagick' => array(
      'OperationType' => 'Image',
      'RequireSandbox' => TRUE,
      'MemoryVariables' => array('MAGICK_MEMORY_LIMIT' => 3, 'MAGICK_MAP_LIMIT' => 85, 'MAGICK_DISK_LIMIT' => 85),
      'ReadOnlyPaths' => array('/etc/ImageMagick-7', '/etc/ImageMagick-6', '/usr/share/ImageMagick-7', '/usr/share/ImageMagick-6'),
      'Overlays' => array(
        '/etc/ImageMagick-7/policy.xml' => 'policy.xml',
        '/etc/ImageMagick-6/policy.xml' => 'policy.xml',
        '/usr/local/etc/ImageMagick-7/policy.xml' => 'policy.xml',
        '/usr/local/etc/ImageMagick-6/policy.xml' => 'policy.xml'),
      'Reason' => 'The delegate list is read from these directories, & the calling pipeline\'s policy covers the host\'s.'),

    // / Language data lives in one of two places depending on how it was installed.
    // / The OCR page split runs ImageMagick under this profile too, & carries its own policy. A
    // / build from source keeps its policy below /usr, which every sandbox shows, so the carried one
    // / covers each place a policy is kept, as it does for the imagemagick profile. Its share of the memory is that profile's as well.
    // / Tesseract & the page split are never run without a sandbox, from v5.1.7, because the approval records of both say so, & because
    // / the page split is ImageMagick, which this profile would otherwise run without one where the imagemagick profile never does.
    'tesseract' => array(
      'OperationType' => 'OCR',
      'RequireSandbox' => TRUE,
      'MemoryVariables' => array('MAGICK_MEMORY_LIMIT' => 3, 'MAGICK_MAP_LIMIT' => 85, 'MAGICK_DISK_LIMIT' => 85),
      'ReadOnlyPaths' => array('/usr/share/tesseract-ocr', '/usr/share/tessdata'),
      'Overlays' => array(
        '/etc/ImageMagick-7/policy.xml' => 'policy.xml',
        '/etc/ImageMagick-6/policy.xml' => 'policy.xml',
        '/usr/local/etc/ImageMagick-7/policy.xml' => 'policy.xml',
        '/usr/local/etc/ImageMagick-6/policy.xml' => 'policy.xml'),
      'Reason' => 'Recognition fails with no language data & the failure names no cause. The page split\'s policy covers the host\'s.'),

    // / Inkscape draws an image an SVG names by a relative path, an absolute path or a file URL, & a shape from another SVG it names.
    'inkscape' => array(
      'OperationType' => 'SVG',
      'RequireSandbox' => TRUE,
      'ReadOnlyPaths' => array('/usr/share/inkscape', '/etc/inkscape'),
      'Reason' => 'Templates & the default preferences are read from these directories.'),

    // / Dia draws an image a diagram names by a relative or an absolute path.
    'dia' => array(
      'OperationType' => 'Drawing',
      'RequireSandbox' => TRUE,
      'ReadOnlyPaths' => array('/usr/share/dia'),
      'Reason' => 'Shape libraries are read from this directory.'),

    // / calibre runs the Python a recipe carries, & copies into the book it writes any file an OPF or an EPUB's own manifest names.
    // / A recipe & an OPF are refused before they reach it, & an EPUB cannot be.
    // / From v5.1.7 calibre is this application's own copy, the whole of it beneath /usr/local/libexec, which the base sandbox shows
    // / with the rest of /usr, so the profile shows nothing more. /usr/share/calibre & /opt/calibre, where a distribution's & Calibre's
    // / own installer put it, are no longer shown, because nothing run from either is this application's.
    'calibre' => array(
      'OperationType' => 'Ebook',
      'RequireSandbox' => TRUE),

    // / TeX Live keeps its configuration in /etc/texmf, & its formats, font maps & file database in /var/lib/texmf, & XeLaTeX cannot start
    // / without either. A document that names a system font has fontconfig find it, & with no cache fontconfig reads every font on the
    // / server first, which more than doubles the time a short document takes, so the cache is shown as well.
    // / TeX is a programming language, so a document is a program. The settings that keep it inside its folder & stop it running a command
    // / are set by the LaTeX pipeline rather than here, because they must hold where no sandbox could be built too.
    'xelatex' => array(
      'OperationType' => 'LaTeX',
      'ReadOnlyPaths' => array('/etc/texmf', '/var/lib/texmf', '/var/cache/fontconfig'),
      'Reason' => 'TeX Live\'s configuration, formats & font maps are read from these directories, & the font cache spares a document a read of every font.'),

    // / Pandoc writes a PDF by running XeLaTeX itself, in a folder of its own on the tmpfs, so it needs what the xelatex profile shows.
    // / The Markup pipeline sets TeX's settings for the reason given above.
    'pandoc' => array(
      'OperationType' => 'Markup',
      'ReadOnlyPaths' => array('/etc/texmf', '/var/lib/texmf', '/var/cache/fontconfig'),
      'Reason' => 'Pandoc runs XeLaTeX to write a PDF, so it reads what the xelatex profile reads.'),

    // / Graphviz lays a graph's text out with the fonts the base sandbox shows it, & the font cache spares a graph a read of every font.
    // / The Graph pipeline sets SERVER_NAME for it with the command, so it reads no image or shape file a graph names, for the reason given there.
    'graphviz' => array(
      'OperationType' => 'Graph',
      'ReadOnlyPaths' => array('/var/cache/fontconfig'),
      'Reason' => 'The font cache spares a graph a read of every font.'),

    // / trimesh reads a model an upload holds, from v5.1.7, & writes into a folder of the conversion's own. Its readers are Python, & its
    // / wheel holds no compiled code, so a file it reads meets Python's & NumPy's checks & no reader of its own in C. It renders nothing,
    // / so it is shown no display & no Mesa, & runs as the Engine's own account rather than as root. It never runs without a sandbox,
    // / because a glTF names other files by a path, & each of its processes is held to the memory a model is allowed, because what it
    // / holds grows with the model, & a binary stl of 66 MB took 758 MiB. MeshLab & PyMeshLab ran under a meshlab profile until
    // / v5.1.7, as root of its namespace & with an X server. The meshlab profile is kept with its pipeline, in
    // / Resources/Pipelines/UNAPPROVED/ModelMeshLab.
    'trimesh' => array(
      'OperationType' => 'Model',
      'RequireSandbox' => TRUE,
      'AddressSpaceLimit' => TRUE,
      'Reason' => 'A model read by trimesh, with no display & as no root, its address space held to the memory a model is allowed.'),

    // / Blender reads a scene an upload holds, from v5.1.7, & writes a scene, a model or a picture into a folder of the conversion's own,
    // / for the ModelBlender & Preview pipelines. It runs in the background from its factory settings, with no audio & with auto-execution
    // / off, & draws with Workbench through Mesa's EGL with no display & no GPU, or with Cycles on the processor. A render runs a blend's
    // / Freestyle style modules whatever auto-execution says, which is one reason blend input is refused. Every path & every library it
    // / needs is in the base sandbox, so it is given nothing more. Its readers of obj & ply are its own, in C++, & its others are Python,
    // / & it never runs without a sandbox, because a scene names other files by a path.
    // / Its Python is given an empty PYTHONPATH & PYTHONNOUSERSITE, so it takes no module from the caller's environment or an account's
    // / own folder.
    // / Its address space is not held, because Blender reserves far more than it uses, which limitCommand() says such a tool must not be.
    // / The data limit holds its memory, to the Model figure, & Blender needs more than 256 MiB of it to start.
    'blender' => array(
      'OperationType' => 'Model',
      'RequireSandbox' => TRUE,
      'Environment' => array('PYTHONPATH' => '', 'PYTHONNOUSERSITE' => '1'),
      'Reason' => 'A scene read by Blender, in the background & from its factory settings, with no module from the caller\'s environment.'),

    // / Assimp reads a model an upload holds, from v5.1.7 with HRConvert2's own build & its three importers, & writes into a folder of the
    // / conversion's own. It needs no display, no Mesa & nothing of MeshLab's, so it is shown none of them, & runs as the Engine's own
    // / account rather than as root. Its glTF importer reads a buffer from a path the glTF names, so it never runs without a sandbox.
    // / A 20 byte glb asked for 4.1 GiB before it failed, so each of its processes is held to the memory a model is allowed. A scope's
    // / ceiling kills only once memory is used, & holds nowhere a scope cannot be made. Assimp was measured under the limit.
    'assimp' => array(
      'OperationType' => 'Model',
      'RequireSandbox' => TRUE,
      'AddressSpaceLimit' => TRUE,
      'Reason' => 'A model read with no display & as no root, with its address space held to the memory a model is allowed.'),

    'openscad' => array(
      'OperationType' => 'Scad',
      'ReadOnlyPaths' => array('/usr/share/openscad'),
      'Reason' => 'The standard library is read from this directory.'),

    // / clamscan cannot start without its signature database, & ClamAV 1.5 & later also refuses without the certificates it verifies that database against.
    // / Both are read only, & both are where every Debian & Ubuntu package puts them.
    'clamav' => array(
      'OperationType' => 'Scan',
      'ReadOnlyPaths' => array('/var/lib/clamav', '/etc/clamav'),
      'Reason' => 'The signature database & the certificates that verify it are read from these directories.'),

    // / ScanCore ships inside this application, so its directory is handed to the sandbox by
    // / the pipeline as a read only resource rather than named here.
    // / ScanCore is a PHP program, & PHP loads its extensions from the files under /etc/php.
    // / Without them ctype is missing & ScanCore dies loading its classifiers.
    'scancore' => array(
      'OperationType' => 'Scan',
      'ReadOnlyPaths' => array('/etc/php'),
      'Reason' => 'PHP reads the configuration that loads its extensions from this directory.'),

    // / mat2 is a Python program reading what the base sandbox shows, & renders a PDF with the fonts it shows too.
    // / The Metadata pipeline keeps it from starting a sandbox of its own, because this one allows no namespace inside it.
    // / mat2 chooses how to read a file by the type Python names for its extension, & Python names docx, xlsx, pptx, OpenDocument,
    // / EPUB, FLAC, Ogg & WMV extensions, & an EPUB's XHTML parts, only from /etc/mime.types. Without it mat2 says the format of each
    // / is None & makes nothing. Python alone names Opus audio/opus, which mat2 does not read, where this file names it audio/ogg.
    // / mat2 is never run without a sandbox, from v5.1.7. It reads a PDF with Poppler, a photo with ExifTool & a document's parts with
    // / Python's own readers, & a crafted file reaches every one of them. It ran FFMPEG for a video, a WAV & an AIFF until then, with no
    // / demuxer named & outside the sandbox FFMPEG is never run without, & the Metadata pipeline now runs FFMPEG for those itself, under
    // / the ffmpeg profile.
    'mat2' => array(
      'OperationType' => 'Document',
      'RequireSandbox' => TRUE,
      'ReadOnlyPaths' => array('/etc/mime.types'),
      'Reason' => 'Python names the type of docx, xlsx, pptx, OpenDocument, EPUB, FLAC, Ogg, Opus & WMV files from this file.'),

    // / Everything below needs nothing beyond the base sandbox.
    // / A profile that declares only its operation type is not an oversight.
    // / Resvg finds fonts by reading the font folders below /usr itself, & msgconvert is a Perl program reading only what is below /usr.
    // / msgconvert asks for the server's full name while it writes a message, & finds none in here, which changes nothing it writes.
    // / FFmpeg reads a DASH manifest whatever an upload is called, & fetches each segment it names, & FFprobe, which Identify asks, does too.
    // / From v4.3.0 every command names the demuxers it may use, & leaves out those that open a file another names, as
    // / ffmpegDemuxers.php says. The profile still sets RequireSandbox, because the Stream pipeline's FFmpeg follows a playlist by design &
    // / runs under it too. A profile of its own for streams would let the rest run where no sandbox can be built, & is left for a later release.
    // / The Metadata pipeline strips the metadata of a video, a WAV & an AIFF under it, from v5.1.7, rather than leaving FFMPEG to mat2.
    // / Resvg draws an image an SVG names by a relative or an absolute path. Neither is run without a sandbox.
    'ffmpeg' => array('OperationType' => 'Video', 'RequireSandbox' => TRUE),
    'archive' => array('OperationType' => 'Archive'),
    'poppler' => array('OperationType' => 'Document'),
    // / xpstopdf reads an XPS or OXPS file, a ZIP of XML, fonts & images, in C, under a profile of its own from v5.1.7 that never runs
    // / it without a sandbox, as GXPS Utils became a dependency --install-depends installs. It ran under Poppler's profile until then.
    'gxps' => array(
      'OperationType' => 'Document',
      'RequireSandbox' => TRUE,
      'Reason' => 'An XPS or OXPS file read by GXPS Utils, which is never run without a sandbox.'),
    'resvg' => array('OperationType' => 'SVG', 'RequireSandbox' => TRUE),
    'potrace' => array('OperationType' => 'Trace'),
    'dasel' => array('OperationType' => 'Data'),
    'yq' => array('OperationType' => 'Data'),
    'msgconvert' => array('OperationType' => 'Email'),
    'generic' => array('OperationType' => 'Generic'));
  // / Manually clean up sensitive memory. Helps to keep track of variable assignments.
  // / $SandboxProfiles is not purged, because it is the return value.
  purgeSensitiveMemory($EnableMemoryProtection);
  return $SandboxProfiles; }
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / The main logic of the program that makes use of the functions above.

// / The kernel is checked, then loaded, before anything else runs.
// / Everything below calls into it, quickDie included, so this is the one place in the
// / application allowed to halt without quickDie, because a missing kernel takes quickDie with
// / it. Each halt prints its message & exits with status one.
// / It is found beside this file rather than through $InstLoc, which comes from a
// / configuration that has not been read yet & may name a different installation entirely.
// / The version is read with the same pattern readComponentVersion uses, because that
// / function lives in the kernel & so cannot be asked before it is loaded. A mismatched
// / kernel is never executed, the same guarantee a mismatched Engine gets.
// / The build cannot write this pin or the Engine's, because it runs inside both. Move them
// / by hand, with the version each file declares.
// / The name this application goes by until config.php names it. The kernel labels whatever it reports with it before config.php is read.
$DefaultApplicationName = 'HRDyno';
$RequiredKernelVersion = 'v5.2.1';
$KernelFile = dirname(__FILE__).DIRECTORY_SEPARATOR.'Resources'.DIRECTORY_SEPARATOR.'Kernel'.DIRECTORY_SEPARATOR.'kernel.php';
$KernelVersionMatch = array();
if (!is_readable($KernelFile)) {
  print('ERROR!!! '.$DefaultApplicationName.'-28006, The kernel is missing or unreadable at '.$KernelFile.'! Nothing can be loaded or logged without it.'.PHP_EOL);
  exit(1); }
if (!preg_match('/\$KernelVersion\s*=\s*\'([^\']+)\'/', (string)@file_get_contents($KernelFile), $KernelVersionMatch) or ltrim($KernelVersionMatch[1], 'vV') !== ltrim($RequiredKernelVersion, 'vV')) {
  print('ERROR!!! '.$DefaultApplicationName.'-28007, The kernel at '.$KernelFile.' reports '.(isset($KernelVersionMatch[1]) ? $KernelVersionMatch[1] : 'no version').' & this application requires '.$RequiredKernelVersion.'!'.PHP_EOL);
  exit(1); }
$KernelVersionMatch = array();
require_once ($KernelFile);

// / Root runs nothing an account other than root could have changed. The tree this file is in
// / is read as soon as the kernel that reads it is loaded, & before anything else in it runs.
// / The check is consumed & not acted on further here. verifyCodeIsTrustedByRoot halts every
// / command but a repair itself, says so, & a repair reads the tree again as it finishes, so
// / FALSE reaching this line means a repair that has already been warned about is running.
// / This file names itself, so a refusal names the command that gives the tree back to root.
$CodeIsTrusted = verifyCodeIsTrustedByRoot(dirname(__FILE__), basename(__FILE__));

// / The following code resets PHP's time limit for execution.
$TimeReset = setTimeLimit();
if (!$TimeReset) quickDie('Could not set the execution timer!', 3);

// / The following code sets date & time related variables.
list ($TimeIsSet, $Date, $Time, $EpochTime) = verifyTime();
if (!$TimeIsSet or !$Date or !$Time) quickDie('Could not verify timezone!', 4);

// / The following code verifies that the installation is valid.
list ($InstallationIsVerified, $ConfigFile, $Version, $CoreLoaded) = verifyInstallation();
if (!$InstallationIsVerified) quickDie('Could not verify installation!', 5);

// / The following code verifies enough user information to generate a unique session identifier.
list ($SessionIsVerified, $IP, $HashedUserAgent) = verifySession();
if (!$SessionIsVerified) quickDie('Could not verify session!', 7);

// / The following code has the kernel make the session's tokens. HRDyno reads no input of any kind, so it is handed none.
list ($TokensAreValid, $Token1, $Token2) = verifyTokens('', '');

// / The following code generates a series of unique session identifiers.
list ($SesHashIsVerified, $SesHash, $SesHash2, $SesHash3, $SesHash4) = verifySesHash($Token1);
if (!$SesHashIsVerified) quickDie('Could not verify unique session identifier!', 8);

// / The following code reads the Engine configuration, which is data rather than code.
// / It is read here, before the logging environment, & the Engine itself is verified &
// / loaded later. verifyLogs() decides the name of the logfile & some of that decision belongs to
// / the Engine, so the settings have to exist before it runs.
// / An absent configuration is not an error. Every setting it carries has a local fallback
// / & the Engine reports its own absence when it is verified.
$EngineConfigPath = $InstLoc.DIRECTORY_SEPARATOR.'Resources'.DIRECTORY_SEPARATOR.'Engine'.DIRECTORY_SEPARATOR.'engineConfig.php';
if (file_exists($EngineConfigPath)) require_once ($EngineConfigPath);

// / The following code verifies the logging environment.
list ($LogFileExists, $LogFile) = verifyLogs();
if (!$LogFileExists) quickDie('Could not verify logging environment!', 9);
if ($Verbose) logEntry('Verified logging environment.');

// / HRDyno serves no page through a web server yet, so every web request is refused in one sentence, before the Engine is loaded.
// / Its landing page is Documentation/Build/hrdyno-page-cli.php's, which answers this machine alone & only while root's command runs.
// / The Starter refuses one after the Engine has started, & an Engine that has started may have answered the request already, as it answers a
// / visitor who signs in. This application offers accounts, so it never starts the Engine for a request at all.
// / The refusal is a warning rather than an error, because a request this application handled correctly is not a fault.
$CommandLineHandled = FALSE;
$CommandLineStatus = 0;
if (!$RunningFromCLI) {
  warningEntry('A web request was refused, because this application has no web interface.');
  if (!headers_sent()) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8'); }
  print('This server offers no web interface. Run  php '.basename(__FILE__).' -h  on the server.'.PHP_EOL); }
else {
  // / The following code verifies & loads the Engine, which provides the environment this application runs in rather than anything it does.
  // / The kernel's loadEngine() verifies it, loads it & has it start, & the Engine's startEngine() builds everything a request hangs off it.
  // / It is loaded before this application's own globals, & that position is not negotiable, because they are read from the pipelines it verifies.
  // / An Engine that is missing or mismatched is a warning, & what is lost is named while everything that does not depend on it carries on.
  list ($EngineActive, $EngineVersion) = loadEngine();

  // / The following code sets this application's own global variables for the session.
  list ($GlobalsAreVerified) = verifyGlobals();
  if (!$GlobalsAreVerified) errorEntry('Could not verify globals!', 11, TRUE);
  else if ($Verbose) logEntry('Verified globals.');

  // / The kernel's runCommandLine() reads the command line, answers -v & -h, & hands every other command to the Engine.
  // / An argument beginning --app is handed to applicationArgumentHandler() above. The kernel names this file in what it prints.
  list ($CommandLineHandled, $UserType, $CommandLineStatus) = runCommandLine(basename(__FILE__)); }

// / Stop execution of the application, with the status a command line earned.
// / A web request never sees a status, so it exits 0.
// / A handled command line exits with the status its command set.
exit($CommandLineHandled ? (int)$CommandLineStatus : 0);
// / -----------------------------------------------------------------------------------
