<?php
// / -----------------------------------------------------------------------------------
// / This is HRDyno's half of the configuration template, & everything below the marker is a
// / real config.php at default values. Not a description of one.
// / It holds the header & the guard a config.php opens with, $ConfigVersion & every setting only
// / HRDyno reads, which are those the library asks an application for. Every setting the kernel or the
// / Engine reads is the Engine's, in its half, Resources/Engine/config-template.php, & config.php is
// / written from both halves.
// / The kernel reads the names in both to know which settings config.php must hold & which become
// / globals, so no list of them is kept anywhere else. See configurationTemplatePaths() in
// / Resources/Kernel/kernel.php.
// / A missing config.php is written from them, with the Engine's settings first in each section the
// / two share. A repair adds whatever either holds that a live configuration lacks.
// / An operator's value is never replaced by a default here.
// / Adding a setting to this application means adding it here & to applicationConfigModel() in
// / dynoCore.php, & raising $ConfigVersion below & $RequiredConfigVersion in dynoCore.php.
// / Resources/config.php is what --config --repair writes from both halves.
// / Everything below the marker is copied verbatim, including the header & the guard, because a
// / generated configuration needs both. This note is not copied, because a generated
// / configuration is not a template & should not claim to be.
// / -----------------------------------------------------------------------------------

// / Copy from here down.
// / This file is generated from Resources/Contract/config-template.php & Resources/Engine/config-template.php. Edit the values below, never the structure.
// / A repair adds whatever either template holds & keeps every value set here. A structural edit is lost when the file is generated again.
// / -----------------------------------------------------------------------------------
// / Copyright Information ...
// / HRProprietary Engine, Copyright on 12/23/2026 by Justin Grimes, www.github.com/zelon88
// /
// / License Information ...
// / This project is protected by the GNU GPLv3 Open-Source license.
// / https://www.gnu.org/licenses/gpl-3.0.html
// /
// / Application Information ...
// / HRDyno is the stand the HRProprietary Engine is run on, with no product around it.
// / It accepts everything the Engine's library holds, so a release of the Engine is tried on what it ships.
// /
// / File Information ...
// / v5.1.8.
// / This file contains the configuration information for HRDyno.
// / Fill out this file completely & accurately before running the application.
// / Serious filesystem damage could occur from incorrect directory settings.
// / Be careful to preserve all syntax & formatting.
// /
// / Hardware Requirements ...
// / See the application's README, where its requirements are kept & checked.
// /
// / Dependency Requirements ...
// / The authoritative list of dependencies is Resources/Engine/depends.php & Resources/Contract/depends.php, the Engine's half & the application's, & nothing else.
// / Run  php dynoCore.php -v  to see what this installation has.
// /
// / <3 Open-Source
// / -----------------------------------------------------------------------------------

// / -----------------------------------------------------------------------------------
// / Refuse direct execution. This file is a component & has no standalone context.
// / This halt cannot use quickDie. Reaching this line means dynoCore.php was never
// / loaded, so quickDie is not defined & calling it would replace a clear refusal with an
// / undefined function error.
if (!isset($CoreLoaded) or $CoreLoaded !== TRUE) die('ERROR!!! HRDyno-2: This file cannot process your request! Please submit your request to dynoCore.php instead!'.PHP_EOL);
// / -----------------------------------------------------------------------------------

// / ------------------------------
// /  --Config Version--
// /   The version of HRDyno in which this config file last gained or lost a setting.
// /   The core refuses to run against a config file that is missing settings it requires.
// /   Do not change this value by hand. An update & --config --repair keep it current.
$ConfigVersion = 'v5.1.8';
// / ------------------------------

// / ------------------------------
// / ---Security Informations---
// /
// /  --Virus Scanning--
// /   Whether an operation that reads a file has it scanned first, with --Default Virus Scanner--.
// /   Valid options are TRUE or FALSE.
// /   Default is FALSE.
$VirusScan = FALSE;
// /  --ScanCore Memory Limit--
// /   The number of bytes of memory ScanCore may use for one file. A larger file is read in chunks.
// /   Default is 268435456.
$ScanCoreMemoryLimit = 268435456;
// /  --ScanCore Chunk Size--
// /   The number of bytes in each chunk of a file larger than the memory limit.
// /   ScanCore holds about three chunks at once, so one larger than a quarter of the memory limit is reduced to a quarter, with a warning.
// /   Default is 67108864.
$ScanCoreChunkSize = 67108864;
// /  --ScanCore Debug Mode--
// /   Whether ScanCore writes everything it does into its report.
// /   Valid options are TRUE or FALSE.
// /   Default is FALSE.
$ScanCoreDebug = FALSE;
// /  --ScanCore Enhanced Verbosity--
// /   Whether ScanCore says everything it does as it scans.
// /   Valid options are TRUE or FALSE.
// /   Default is TRUE.
$ScanCoreVerbose = TRUE;
// /  --Stream Inspection Layers--
// /   How many playlists deep a stream is inspected before FFMPEG may fetch it. The playlist itself is always inspected.
// /   0 inspects no playlist it names.
// /   Valid options are integers 0 and larger.
// /   Default is 3.
$StreamInspectionLayers = 3;
// /  --Stream Inspection Files Per Layer--
// /   How many of the playlists named in each layer are inspected.
// /   Valid options are integers 0 and larger.
// /   Default is 7.
$StreamInspectionFilesPerLayer = 7;
// /  --Default Stream Inspection Forfeit Action--
// /   What becomes of a stream that names more than the two settings above allow to be inspected.
// /   DENY refuses it. ALLOW lets FFMPEG fetch it where nothing inspected was at fault.
// /   Valid options are 'DENY' or 'ALLOW'.
// /   Default is 'DENY'.
$DefaultStreamInspectionForfeitAction = 'DENY';
// /  --Allow SCAD Include Resolution--
// /   Whether an OpenSCAD source may include another source of the same session, by its name alone.
// /   Every call that reads any other file is taken out of a source whatever this says.
// /   Valid options are TRUE or FALSE.
// /   Default is TRUE.
$AllowSCADIncludeResolution = TRUE;
// /  --Maximum Extracted Size--
// /   The most one archive may hold once it is extracted, in megabytes. It holds the pages of a PDF that is split as well.
// /   0 means no ceiling.
// /   Valid options are integers 0 and larger.
// /   Default is 1024, which is one gigabyte.
$MaxExtractedSize = 1024;
// /  --Maximum Extracted Files--
// /   The most files & folders one archive may hold once it is extracted, counted together. A PDF with more pages than this is not split.
// /   0 means no limit.
// /   Valid options are integers 0 and larger.
// /   Default is 1000.
$MaxExtractedFiles = 1000;
// / ------------------------------

// / ------------------------------
// / ---General Information---
// /
// /  --Allow Creation Of Bootable ISO Images--
// /   Whether an archive that holds a bootloader may be converted into a bootable image.
// /   HRDyno ships no boot files of its own. An iso_mbr-boot image is made of an archive that brings isolinux/isolinux.bin, & each of the
// /   four for UEFI of one that brings boot/grub/efi.img. An iso_gpt-boot image needs HRDyno's own, so it is refused.
// /   Valid options are TRUE or FALSE.
// /   Default is TRUE.
$AllowBootableIsoImage = TRUE;
// /  --Libraries--
// /   The libraries signed in users keep files in, each by its name, with its settings. Libraries need --Enable Authentication--.
// /   Documentation/ABOUT_STORAGE.txt says what each setting of a library does, & Documentation/ABOUT_ENCRYPTION.txt its Encryption.
// /   Default is one personal library & one shared library, neither encrypted.
$Libraries = array(
  'Drive' => array('Kind' => 'personal', 'Location' => '', 'Encryption' => 'none'),
  'Shared' => array('Kind' => 'shared', 'Location' => '', 'Writers' => 'admins', 'Encryption' => 'none'));
// /  --Trash Lifetime--
// /   How many days a library's trash keeps what was deleted.
// /   0 keeps it until the trash is emptied.
// /   Valid options are integers from 0 to 3650.
// /   Default is 30.
$TrashLifetime = 30;
// / ------------------------------
