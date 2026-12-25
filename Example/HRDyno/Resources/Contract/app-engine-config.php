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
// / HRDyno's Engine settings, loaded after engineConfig.php, so anything it sets wins.
// / It accepts every pipeline, shared module & gate program the library holds, one line for each, so what canon adds next is one line here.
// / test_dyno-cli.php fails, by name, on anything in the library this file does not accept.
// / No product begins from this file. An application accepts only what it uses, & begins from Example/Starter.
// / It sets only what differs from engineConfig.php. ABOUT_ENGINE_CONTRACT.txt says what each name does.
// /
// / <3 Open-Source
// / -----------------------------------------------------------------------------------


// / -----------------------------------------------------------------------------------
// / A component may only be loaded by the core.
if (!isset($CoreLoaded) or $CoreLoaded !== TRUE) die('ERROR!!! HRDyno-35000, An engine configuration cannot be loaded directly!');
// / -----------------------------------------------------------------------------------


// / -----------------------------------------------------------------------------------
// / What this application is called, & the file it is started through.
// / The Engine uses the name in log entries & error numbers, & the slug wherever a name has
// / to survive a filesystem or a socket path.
$EngineApplicationName = 'HRDyno';
$EngineEntryPoint = 'dynoCore.php';
$EngineApplicationSlug = 'hrdyno';
// / -----------------------------------------------------------------------------------


// / -----------------------------------------------------------------------------------
// / Which way work moves through this application.
// / Root starts whatever HRDyno runs, & nothing asks root for permission, so no listening socket is opened.
$EngineDispatchDirection = 'work-downward';

// / Accounts & libraries. Both are offered, so the Engine loads & reports the Storage & Encryption Cores this application pins.
// / An installation has neither until its administrator sets --Enable Authentication-- to TRUE in config.php.
$EngineEnableAuthentication = TRUE;
$EngineEnableStorage = TRUE;
// / -----------------------------------------------------------------------------------


// / -----------------------------------------------------------------------------------
// / The providers. Every one names a function, & the Engine calls what it is given without knowing anything else about it.
// / HRDyno names no host policy. The Example's two take back what an earlier HRConvert2 wrote into the host, which is not HRDyno's to change.

// /   Returns the configuration model for this application's own half of config.php. What a config file cannot say about itself.
$EngineConfigModelProvider = 'applicationConfigModel';

// /   Returns what only this application knows for the help -h prints.
$EngineHelpProvider = 'applicationHelpInfo';

// /   Handles every argument beginning --app, & sets the exit status of each. HRDyno has one, --app-convert.
$EngineApplicationArgumentHandler = 'applicationArgumentHandler';

// /   Returns the sandbox profile of every tool the library runs.
$EngineSandboxProvider = 'getSandboxProfiles';

// /   Moves a manager that has run for a while on to the logfile it should be writing now. It is the kernel's own.
$EngineLogProvider = 'refreshLogFile';

// /   The defaults this application gives the Engine's settings, where the Engine's own would not do.
// /   Each value is written as config.php writes it, so a string carries its quotes.
// /   HRDyno names itself & its folders. What it does not offer is off, as the Starter's is, & so is the log a terminal would be filled with.
// /   A host's restriction on namespaces is never lifted for it, because that changes what every other program on the host may do.
$EngineSettingDefaults = array(
  'InstLoc' => "'/var/www/html/HRProprietary/HRDyno'",
  'ConvertLoc' => "'/DATA/HRDyno'",
  'ApplicationName' => "'HRDyno'",
  'ApplicationTitle' => "'HRDyno'",
  'Verbose' => 'FALSE',
  'AllowUnprivilegedNamespaces' => 'FALSE',
  'EnableWorkflows' => 'FALSE',
  'EnableWorkflowBuilder' => 'FALSE',
  'EnableWorkflowImportExport' => 'FALSE',
  'EnableResourceAwareness' => 'FALSE',
  'EnablePerConversionLimits' => 'FALSE');
// / -----------------------------------------------------------------------------------


// / -----------------------------------------------------------------------------------
// / The pipelines this application accepts & the exact version each must report, which is every one the library holds.
// / A folder beneath Resources/Pipelines that is not named here is never loaded, so nothing canon adds is tried until it has its line.
// / They are in the order the library lists them. Which of two pipelines is asked first is decided by the priority each declares.
$EngineAcceptedPipelines = array(
  'Archive' => 'v5.1.8',
  'Archiver' => 'v5.1.8',
  'Audio' => 'v5.1.8',
  'ClamAV' => 'v4.3.1',
  'Data' => 'v5.1.7',
  'Document' => 'v5.1.8',
  'Drawing' => 'v5.1.8',
  'Ebook' => 'v5.1.8',
  'Email' => 'v5.1.7',
  'Extractor' => 'v5.1.8',
  'Files' => 'v5.1.7',
  'Graph' => 'v5.1.8',
  'Identify' => 'v5.1.8',
  'Image' => 'v5.1.8',
  'LaTeX' => 'v5.1.7',
  'Markup' => 'v5.1.7',
  'Metadata' => 'v5.1.8',
  'Model' => 'v5.1.8',
  'ModelBlender' => 'v5.1.8',
  'OCR' => 'v5.1.8',
  'PDF' => 'v5.1.8',
  'Preview' => 'v5.1.8',
  'Quarantine' => 'v4.3.1',
  'SVG' => 'v5.1.8',
  'Scad' => 'v5.2.1',
  'Scan' => 'v5.1.8',
  'ScanCore' => 'v5.1.8',
  'Stream' => 'v5.1.8',
  'Subtitle' => 'v5.1.8',
  'Trace' => 'v5.1.8',
  'Video' => 'v5.1.8');

// / The shared modules a pipeline may load & the exact version each must report, which is every one in Resources/Pipelines/Shared.
$EngineAcceptedSharedModules = array(
  'archiveExtraction.php' => 'v5.1.7',
  'blender.php' => 'v5.1.7',
  'ffmpegDemuxers.php' => 'v5.1.7',
  'imageMagickDecoders.php' => 'v5.1.8',
  'libreOffice.php' => 'v5.1.7',
  'workFolder.php' => 'v5.1.7');

// / The gate programs a pipeline may name & the exact version each must report, which is every one in Resources/Pipelines/Gates.
$EngineAcceptedGates = array(
  '3ds.php' => 'v5.1.6',
  'dae.php' => 'v5.1.6',
  'gltf.php' => 'v5.1.6',
  'obj.php' => 'v5.1.6',
  'off.php' => 'v5.1.6',
  'ply.php' => 'v5.1.6',
  'stl.php' => 'v5.1.6');

// / Where each of this application's own pins reads its version from.
// / php dynoCore.php --build --pins --write writes every pin in this file & in dynoCore.php but the kernel's & the Engine's, which are moved by hand.
$EnginePinSources = array(
  'ConfigVersion' => 'Resources/Contract/config-template.php',
  'DependsVersion' => 'Resources/Contract/depends.php');
// / -----------------------------------------------------------------------------------


// / -----------------------------------------------------------------------------------
// / Every location this application keeps on disk, by the setting that holds it, & its role.
// / The Engine decides what a role means for a location's owner & its mode, as ABOUT_MANAGED_LOCATIONS.txt says.
// / Accounts, users' files & libraries are the web server account's, as they are where a product offers them.
$EngineManagedLocations = array(
  'ProprietaryLoc' => 'shared',
  'InstLoc' => 'code',
  'DataRootLoc' => 'data-root',
  'SecretLoc' => 'secret',
  'SessionLoc' => 'web',
  'CacheLoc' => 'web',
  'LogDir' => 'web',
  'ManagerSocketDir' => 'web',
  'AccountLoc' => 'web',
  'UserLoc' => 'web',
  'LibraryLoc' => 'web',
  'EngineDir' => 'root-only',
  'BackupLoc' => 'root-only',
  'EventLoc' => 'root-only');

// / The entries at the top of a release that make up the application, & nothing else. -fp installs exactly these.
$EngineApplicationLayout = array('dynoCore.php', 'README.md', 'LICENSE', 'Documentation', 'Resources');

// / An Apache configuration a dependency's package turns on for every site the host serves. An install that turned it on turns it off again.
$EngineUnwantedApacheConfs = array('javascript-common');

// / The settings in config.php that each shared name reads, & the values the kernel, the Engine & verifyGlobals() work out as they start.
// / A shared name that is not mapped reads the shared layer's own default. No workflow setting is mapped, so HRDyno has no workflows.
$EngineSettingNames = array(
  'HostedLocation' => 'HostedLoc',
  'ServerURL' => 'FullURL',
  'DocumentRoot' => 'ServerRootDir',
  'MaintainProtectionFile' => 'MaintainHTAccess',
  'LiftNamespaceRestriction' => 'AllowUnprivilegedNamespaces',
  // / The pipelines & the scanners.
  'AllowedExtensions' => 'Allowed',
  'DangerousFiles' => 'DangerousFiles',
  'FormatDetectionType' => 'SupportedFormatDetectionType',
  'WarnOnCapabilityMismatch' => 'WarnOnCapabilityMismatch',
  'DefaultScanner' => 'DefaultVirusScanner',
  'ScannerScratchFolder' => 'ConvertTempDir',
  'ScanCoreMemoryLimit' => 'ScanCoreMemoryLimit',
  'ScanCoreChunkSize' => 'ScanCoreChunkSize',
  'ScanCoreVerbose' => 'ScanCoreVerbose',
  'ScanCoreDebug' => 'ScanCoreDebug',
  // / Accounts & the email they send.
  'EnableAuthentication' => 'EnableAuthentication',
  'AllowAnonymousVisitors' => 'AllowAnonymousVisitors',
  'AllowRegistration' => 'AllowRegistration',
  'RequireEmailConfirmation' => 'RequireEmailConfirmation',
  'SignInKeyLifetime' => 'SignInKeyLifetime',
  'SignInExchangeInterval' => 'SignInExchangeInterval',
  'SignInUploadPassWindow' => 'SignInUploadPassWindow',
  'SignInMaximumLifetime' => 'SignInMaximumLifetime',
  'MinimumPasswordLength' => 'MinimumPasswordLength',
  'SignInAttemptLimit' => 'SignInAttemptLimit',
  'SignInAttemptWindow' => 'SignInAttemptWindow',
  'UnconfirmedAccountLifetime' => 'UnconfirmedAccountLifetime',
  'RecoveryCodeLifetime' => 'RecoveryCodeLifetime',
  'RecoveryKeys' => 'RecoveryKeys',
  'EmailSender' => 'EmailSender',
  'EmailConfirmationSubject' => 'EmailConfirmationSubject',
  'EmailConfirmationBody' => 'EmailConfirmationBody',
  'EmailRecoverySubject' => 'EmailRecoverySubject',
  'EmailRecoveryBody' => 'EmailRecoveryBody',
  'EmailAddressSubject' => 'EmailAddressSubject',
  'EmailAddressBody' => 'EmailAddressBody',
  'EmailNoticeSubject' => 'EmailNoticeSubject',
  'EmailNoticeBody' => 'EmailNoticeBody',
  'AccountLocation' => 'AccountLoc',
  'UserLocation' => 'UserLoc',
  'ApplicationTitle' => 'ApplicationTitle',
  'ServerName' => 'URL',
  // / Libraries.
  'LibraryLocation' => 'LibraryLoc',
  'StorageLibraries' => 'Libraries',
  'TrashLifetime' => 'TrashLifetime',
  'UserStorageQuota' => 'UserStorageQuota',
  'StorageReserveMegabytes' => 'StorageReserve');
// / -----------------------------------------------------------------------------------
