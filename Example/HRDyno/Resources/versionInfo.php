<?php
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
// / This file contains the current HRDyno version for update verification purposes.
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

// / -----------------------------------------------------------------------------------
// / The version of this HRDyno installation. dynoCore.php defines the same version & the kernel refuses an installation where the two differ.
$Version = 'v5.1.8';
$Version = ltrim($Version, 'vV');
// / -----------------------------------------------------------------------------------
