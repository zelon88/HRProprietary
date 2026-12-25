----------------------------------------------------------------------------------------------------------------------------------------------------------------
COPYRIGHT INFORMATION ...
HRProprietary Engine, Copyright on 9/4/2026 by Justin Grimes, www.github.com/zelon88

LICENSE INFORMATION ...
This project is protected by the GNU GPLv3 Open-Source license.
https://www.gnu.org/licenses/gpl-3.0.html

APPLICATION INFORMATION ...
The HRProprietary Engine provides a coherent application environment. It is bundled with an application rather than installed beside one.

FILE INFORMATION ...
v4.3.2.
This plain text file says what the Engine starter kit holds & what a new application supplies to run on it.

HARDWARE REQUIREMENTS ...
This application requires a 64 bit Debian or Ubuntu, on x86_64 or arm64.
It is developed & tested on x86_64, on Ubuntu 24.04.

DEPENDENCY REQUIREMENTS ...
What the Engine itself needs is Resources/Engine/depends.php, & --setup installs it with the application's own half. Run  php <entry point> -v  to see what an installation has.

<3 Open-Source
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--What This Kit Holds--

Every file here is from the HRConvert2 v4.3.0 release tree but those Documentation/ENGINE_CHANGELOG.txt
names under v4.3.1. ScanCore/ & Pipelines/ moved into Resources/, where an application keeps them.

  Resources/Kernel/              The kernel, v5.2.1. Copied into every application unchanged.
  Resources/Engine/              The Engine, v5.2.1. engine.php, engineConfig.php, the Engine's half
                                 of config.php in config-template.php, the Engine's half of the
                                 dependency manifest in depends.php, every Core, every Manager,
                                 Sandbox/, the passwd, group & machine-id a sandbox shows, & UI/, the
                                 protection page's template & the Engine's logo. Copied into every
                                 application unchanged. See --This Kit's Engine--.
  Resources/Pipelines/           Every pipeline HRConvert2 v4.3.0 ships, ClamAV & ScanCore as HRProtect
                                 mended them, HRProtect's Quarantine, & the shared modules they load.
                                 Copied into an application's Resources/Pipelines a folder at a time.
                                 The ScanCore pipeline's folder holds ScanCore/, the ScanCore program it
                                 runs, from v5.0.0, which was Resources/ScanCore until then. It is
                                 ScanCore v2.0.0, as tagged on GitHub, from v5.0.1. Gates/ holds the
                                 seven gate programs the Model pipeline names, from v5.1.6.
                                 See --The Pipeline Library--.
  Example/HRConvert2/            HRConvert2's entry point, version file, contract & bootstrap script,
                                 & the build scripts its manifest names. The worked example. Read it,
                                 & copy none of it whole. Its pins & its contract follow this kit.
  Example/Starter/               The smallest application the Engine runs, at app.php, from v4.3.2. Its
                                 contract, one setting & one command, & no web interface. Copy it whole
                                 & rename it to begin an application. Its pins follow this kit.
  Example/HRDyno/                The stand the Engine is run on, at dynoCore.php. It accepts every
                                 pipeline, shared module & gate program here, so a release is tried on
                                 what it ships. Copy none of it. Its hrdyno-start.sh opens it in memory
                                 & runs every test in this kit, & Documentation/ABOUT_HRDYNO.txt there
                                 says how.
  Documentation/                 The Engine's documents, the conventions the code is written to,
                                 ENGINE_CHANGELOG.txt, the record of every change made to the Engine
                                 itself, & each application's record of the changes it made to its
                                 copy, ENGINE_RECONCILIATION_HRCONVERT2.txt, _HRCLOUD3.txt &
                                 _HRPROTECT.txt.
  Documentation/Logos/           The logos README.md shows. An application does not copy them.
  Documentation/Build/           The two code checkers, the documentation & message checkers, the
                                 approvals tool, which writes & checks every dependency approval
                                 record, engine-plant-faults.py, which plants the faults that
                                 engine-faults.txt declares & says which test caught each, from
                                 v5.1.8, engine-changelog.py, which says whether a change to the code
                                 reached a changelog, from v5.1.8, engine-headers.txt, the headers every
                                 application must send while accounts are on, from v5.1.8,
                                 engine-release-fetch.sh, which fetches & checks the release binary
                                 a manifest entry names, as four pipeline tools' entries do, &
                                 bisect.sh, which shows which of a series of sandboxes a conversion
                                 still runs in, from v5.1.3.
  Documentation/Build/Tests/     The Engine's own tests, the library they share & the runners that
                                 keep them in bubblewrap, kept so an application's developer runs
                                 them rather than writing their own. Its README.txt says how.
  LICENSE                        The GNU GPLv3.
  README.md                      The repository's introduction.

Documentation/ABOUT_ENGINE_CONTRACT.txt is the authority on everything below. This file is the
order to do it in.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--This Kit's Engine--

THIS ENGINE IS CANON, v5.2.1, & IT RECONCILES EVERY APPLICATION'S COPY.
Every application carries its own copy of the Engine, & each may change its copy & record the change
in its own reconciliation file. The Engine's maintainer merges the copies into one Engine by hand.
This one is the v4.2.4 kit's Engine with HRConvert2's changes to its v4.3.0, which
ENGINE_RECONCILIATION_HRCONVERT2.txt records, & HRProtect's to its v0.0.7, which
ENGINE_RECONCILIATION_HRPROTECT.txt records. ENGINE_CHANGELOG.txt says what v4.3.1 made of them.
v4.3.2 changed the Setup Core's installer, let an application accept no pipeline, & added the Starter.
v4.3.3 names the account running the kernel without posix or another program, & refuses one it cannot.
v4.3.4 declares every program the Engine runs, the operating system's included, as Type system, &
strict contract mode stops an Engine whose contract leaves out a value the Engine cannot default.
v5.0.0 takes HRConvert2's changes to its v4.3.5 & HRCloud3's to its v1.0.0, which
ENGINE_RECONCILIATION_HRCONVERT2.txt & ENGINE_RECONCILIATION_HRCLOUD3.txt record. Every command has a
time limit, the Page & Storage Cores are the Engine's, & a user changes their own password & address.
The library keeps its own timeouts & retry rule until it is reconciled with HRConvert2's pipelines.
v5.0.1 changes no part of the Engine. It bundles ScanCore v2.0.0, corrects a comment in the kernel, &
has both code checkers hold the defaults a configuration model keeps to its templates.
v5.1.0 takes HRConvert2's changes to its v4.4.2 & HRCloud3's to its v1.1.0, & HRProtect's record to its
v0.0.8, whose Engine it had not changed. HRConvert2 brings the Gate Core & the Engine reading the
dependency approval records, & HRCloud3 the Encryption Core, encrypted libraries & sealed names, a
user's own key, search & rules that organize files, & a terms of service & a privacy policy.
v5.1.1 ends every sign in of an account that is disabled, & adds one more protection for signed in pages.
v5.1.2 has -u=edge fetch the default branch, whatever the repository names it, where it fetched master.
v5.1.3 changes no part of the Engine. It carries bisect.sh, which ABOUT_NETWORK_ISOLATION.txt cites, from HRConvert2.
v5.1.4 changes no part of the Engine. It renews the dependency approvals of Purple_Team's WO-0003, in 28 records.
v5.1.5 hardens the limit on attempts, answers a trade asked again with the same key & signs an upload in by a pass.
v5.1.6 shows /proc/sys read only to a tool in a sandbox root builds. The library carries seven gate programs, & the Model
pipeline names them.
v5.1.7 holds convention 22 to a check, sandbox, in both checkers, & every command that is not sandboxed says why.
v5.1.7 also takes HRConvert2 v4.4.8's library & help, & its Model pipeline runs trimesh in MeshLab's place. The
ModelBlender & Preview pipelines convert & draw models with Blender. Purple_Team WO-0012.
LibreOffice never runs without a sandbox, a password the command line hashes is one every PHP can check, the Example
pins Python, pip & NumPy, & the shared tools take the Engine's names, Purple_Team ASP-0005.
v5.1.7 also takes HRCloud3 v1.1.1 to v1.1.5's changes to the Engine: a library that compresses what it encrypts, an
administrator's page, the appearance a user keeps in their account, apps, through a new App Core, & a pass that keeps the
keys its sign in keeps.
v5.1.7 also takes HRConvert2 v4.4.9's OCR pipeline & its Image pipeline's pages. Every page of a PDF is read, or an error says
why none was, & a scan is read by itself alone. The Example builds ImageMagick 7.1.2-38, because 7.1.2-36 reads one page of a
PDF, & its manifest names Ghostscript. Purple_Team HOLD-0009. An iso_mbr-boot & an iso_gpt-boot image the Archive pipeline
makes boot by BIOS, & a UEFI one is made only of an archive that brings its loader. Purple_Team NCR-0062. The Example ships no boot files
of its own, so from v5.1.8 it makes an iso_mbr-boot image of an archive that brings ISOLINUX, & refuses an iso_gpt-boot one, which is
always given the application's own. Purple_Team NCR-0070. OpenSCAD is shown the
Engine's own accounts, as every other tool is. Purple_Team NCR-0063.
v5.2.1 is the first release since v5.1.7. v5.1.8 was finished & never released by itself, so what these documents call v5.1.8's is released
with v5.2.1. Six corrections come beside it, ENGINE_CHANGELOG.txt.

v5.1.8 draws what a running instance is doing, with --status --watch, Purple_Team WO-0017. Its configuration utility reads
config.php as PHP does, Purple_Team WO-0020, & the twelve functions every application copied are the Engine's & the library's own.
v5.1.8 also takes HRConvert2 v4.4.9's fallback, Purple_Team WO-0015 & WO-0016. A conversion one pipeline cannot do is one the next
gets a fair try at, inside one window of time. It takes HRCloud3 v1.1.6's Storage Core, which keeps a file whole on a share, & its
App Core, which hands an app the file its user opened. An upload & a copy are held to the disk as well. Purple_Team NCR-0065.
HRDyno, in Example/HRDyno, is an application the whole Engine is run in, Purple_Team WO-0014. Documentation/Build/engine-faults.txt
declares the faults the tests are held to, Purple_Team NCR-0010, & engine-headers.txt the headers a page must send, Purple_Team CAPA-0001.
Canon is stamped plainly. An application's copy is v4.3.1r where it is canon's unchanged, & v4.3.1ur
where the application has changed it. CODING_CONVENTIONS.txt says how a mark is compared.

A MARK TAKES THE CANON RELEASE THAT FIRST DID WHAT ITS LINE SAYS, FROM v5.1.7. Purple_Team NCR-0052.
An application marks a line with a release of its own, as from HRConvert2 v4.3.2, & canon never had that
release. When canon takes the line, ask what follows of the line, & not of the merge:
  1. Did canon do this already? The mark is the release that began it, which ENGINE_CHANGELOG.txt says.
     A correction both had, because one found it for the other, is the usual case.
  2. Does canon do it from this release? The mark is this release.
  3. Did the application change its mind between two of its releases? Canon has neither, so the sentence
     says what canon did before & what it does now, & what lay between is left out.
  4. Are the words around the mark true of canon? They may describe a version, a setting or a tool of the
     application's that canon never had. Read the sentence beside the file canon had before.
engine-doccheck.py's marks check finds a line that gives one release as the start & the end of something, &
one that dates a correction by a release that did not make it. It finds no other wrong mark, so read them.

  The kernel                 v5.2.1     HRProtect's sanitizePath(), printableText() &
                                        enterFolderWithoutFollowing(). An --app handler sets the exit
                                        status, & a file the kernel opens is never handed to a command.
                                        From v4.3.3 identifyRunningAccount() names the account running
                                        it, by ID & without another program, & 28010 halts one it cannot.
                                        v5.0.1 corrects a comment, & changes nothing it does.
                                        From v5.1.0 it keeps the folder a command was started in, &
                                        works from / where that folder is gone, as HRConvert2 made it.
                                        From v5.1.7 every command it runs unsandboxed says why, &
                                        copyFileWithoutFollowing() copies a file as
                                        readFileWithoutFollowing() reads one.
                                        createFileWithoutFollowing() makes one only where
                                        nothing has its name.
                                        From v5.1.8 a call that drops objects says so in one line.
  The Engine                 v5.2.1     HRConvert2's sandbox, to v4.3.0. HRProtect's worker & timers of
                                        an application's own. One protection page, built from UI/. From
                                        v4.3.2 -v says NONE for an application that accepts no pipeline.
                                        From v4.3.3 a sweep that cannot identify its account sweeps
                                        nothing, & every curl it runs starts with -q. From v4.3.4 strict
                                        contract mode stops it starting, with 31027, where the contract
                                        leaves out one of the six values that mode requires.
                                        From v5.0.0 a profile may hold its tool's address space, one
                                        mapping to root names one account, every command has a time
                                        limit, & a conversion no scope can hold has a data limit, as
                                        HRConvert2 made them. It loads the Page & Storage Cores an
                                        application pins, sweeps nothing where --File Deletion Age
                                        Threshold-- is 0, & sandboxWasBuilt() says whether
                                        sandboxCommand() built a sandbox.
                                        From v5.1.0 it loads a Gate Core an application pins, counts
                                        only lines saying FAILED in -v & reports the approval records
                                        there, moves a command that moves the installation to /, keeps
                                        BY HAND settings in config.php, & says when a timer last ran &
                                        how its service ended. It loads the Encryption Core where a
                                        library keeps its files encrypted, & -fp fails where the install
                                        secret or a data key is unsettled. --build --pins passes a
                                        bootstrap script the application does not ship.
                                        From v5.1.6 a sandbox root builds shows its tool /proc/sys read
                                        only, as HRProtect made it.
                                        From v5.1.7 it reads the newest warnings & errors back for an
                                        administrator's page, & loads the App Core where an application
                                        pins it, as HRCloud3 made them.
                                        From v5.1.8 it verifies an upload, places a session's files &
                                        judges their names, which the Example did. It runs the looking
                                        glass, & has each job say which pipeline it runs & how it ended.
  The Setup Core             v5.1.8     HRConvert2's repair of a displayed section, & HRProtect's
                                        timers & the folders an application declares. From v4.3.2 -fp
                                        removes the installation it replaces only once the new one is
                                        in place, & puts it back where the new one cannot be. From
                                        v4.3.3 the loader it writes identifies root without posix, &
                                        refuses an account it cannot identify. From v5.0.0 a repair
                                        adds a section a release adds, as HRCloud3 found it must.
                                        From v5.1.0 it says where a command left the shell, writes an
                                        expression as it is typed, takes a second backup in one second,
                                        & installs over an installation that holds what the contract
                                        retires.
                                        From v5.1.8 it reads config.php as PHP does, writes no change it
                                        has not proved, & -u installs a release that ships none.
  The Workflow Core          v5.2.1     HRProtect's printing of text nobody vetted. From v5.1.7 what it
                                        keeps about a workflow is beside the session's folder.
  The Event Core             v4.3.1     HRProtect's, & the Engine's from here. It keeps the record of
                                        what an application did & found.
  The Dependency Core        v5.1.8     A Fallback may fetch a release binary, & a program that cannot
                                        say its version is given its own copy. From v4.3.3 it asks the
                                        kernel who is running, & not id. From v4.3.4 it knows Type
                                        system & Programs, & its report counts a problem as its verdict
                                        does.
                                        From v5.0.0 a Fallback may be used always, as HRConvert2 made
                                        it. From v5.1.0 it asks APT what it offers first, installs what a
                                        subsystem requires with it, & reads & judges every dependency
                                        approval record. From v5.1.8 it judges one on the date in UTC,
                                        & --subsystem names whole words.
  The Environment Core       v5.2.1     Pinned by the Engine, which does not start without it. Its copies
                                        of three kernel functions, which never loaded, are gone, & it
                                        builds no protection page of its own. From v4.3.3 it reads the
                                        web server account's group without id, & its curl reads no
                                        .curlrc. From v5.1.2 -u=edge fetches the default branch, whatever
                                        its name. From v5.1.8 PHP's time limit is two minutes longer than
                                        the longest stream, & nothing is warned of for an application
                                        that serves no folder.
  The Pipeline Core          v5.1.8     An application that accepts no pipeline converts nothing, & that
                                        is no failure. From v5.0.0 a pipeline may ask a converter again
                                        only where KILL or TERM stopped it & keep nothing a command left
                                        when it was interrupted, as HRConvert2's pipelines do. The
                                        library's do not ask yet. From v5.1.0 it asks the gate at
                                        dispatch, & offers & runs a pipeline only while its record
                                        approves what it runs, where an administrator asks for that.
                                        From v5.1.8 every attempt at a conversion shares one window of
                                        time & leaves nothing behind it, as HRConvert2 made it, & the
                                        lists of formats a page offers are drawn up here.
  The Gate Core              v5.1.0     New, & HRConvert2's. It judges what a file holds
                                        before a pipeline that names a gate program for its format is
                                        handed it. ABOUT_THE_GATE.txt describes it. From v5.1.6
                                        Example/HRConvert2 pins it, because the Model pipeline names
                                        gate programs.
  The Authentication Core    v5.1.8     From v5.0.0 a user changes their own password & address, & an
                                        application names the file lifetimes it offers. From v5.1.0 it
                                        keeps each user's own encryption key, & the recovery key an
                                        administrator allows, & offers a terms of service & a privacy
                                        policy a user may be asked to agree to, as HRCloud3 made it.
                                        From v5.1.5 an attempt is counted before it is judged.
                                        From v5.1.7 a password the command line hashes is one
                                        every PHP can check. An administrator's page may confirm,
                                        disable, enable or sign out an account, a user keeps the
                                        appearance of their pages in their account, & a pass keeps
                                        the keys its sign in keeps, as HRCloud3 made them.
                                        v5.1.8 changed only its comments, which name the list of headers.
  The Email Core             v5.0.0     From v5.0.0 it sends an address change & a notice.
  The Page Core              v5.1.7     HRCloud3's. It draws every page from an interface's components.
                                        From v5.1.7 a signed in user's pages are drawn with what their
                                        account keeps. No example pins it yet.
  The Storage Core           v5.1.8     HRCloud3's. It keeps each user's files in libraries, each with
                                        a trash. From v5.1.0 a library may keep its files & its names
                                        encrypted, at the install or the user level, & a user may search
                                        & organize files by rules. From v5.1.7 a library may compress
                                        what it keeps encrypted, & a page may write a file in a personal
                                        space, new or over one it names. From v5.1.8 a write over leaves
                                        the old file or the new one on a share too, & nobody is told a
                                        file was kept before the disk has said so. Example/HRDyno pins it.
  The Encryption Core        v5.1.7     New, & HRCloud3's. It encrypts what a library keeps & seals its
                                        names, with PHP's sodium. ABOUT_ENCRYPTION.txt describes it.
                                        Example/HRDyno pins it. From v5.1.7 it compresses each chunk where a
                                        library asks, with PHP's zlib, as the format's second version.
  The App Core               v5.1.8     New, & HRCloud3's. It serves the apps an application accepts,
                                        each a folder of files a browser runs, held in a sandbox.
                                        From v5.1.8 an app may be handed the one file its user opened.
                                        ABOUT_APPS.txt describes it. No example pins it.
  The Authentication Manager v5.1.7     From v5.0.0 an account an administrator removes takes its
                                        libraries with it, from v5.1.0 its encryption keys, & from
                                        v5.1.7 what is kept about its workflow. A new password an
                                        administrator gives locks its keys.
  The Resource Manager       v5.1.8     From v5.0.0 its scheduled sweep keeps files forever where --File
                                        Deletion Age Threshold-- is 0. From v5.1.8 it keeps which pipeline
                                        each job runs & how every job ended, & answers a look.
  The Core Manager           v5.1.7     From v5.1.7 it says a manager did not answer, & refuses nothing
                                        for it, so the job's own rule decides.
  The Request Manager        v5.1.8     The same, & from v5.1.8 it hands a job's notice of its pipeline on.
  The Worker Manager         v5.1.7     From v5.1.7 the command it runs unsandboxed says why.
  The Environment Manager    v4.2.4     As the v4.2.4 kit's.
  The looking glass          v5.1.8     New. It draws what a running instance is doing, for --status --watch.
                                        ABOUT_MANAGERS.txt gives the rules it holds to.
  engineConfig.php           v5.1.8. --Engine Strict Contract-- is read, & names the six values it
                             requires. v4.3.1 added $EngineTimerProvider & $EngineProtectionLogo, &
                             removed five gates nothing read. v5.0.0 added $EngineEnableStorage,
                             $EngineFileLifetimes, the five values the Page Core reads, & the texts
                             of the address & notice emails. v5.1.8 added $EngineLookingGlassRows.
  The Engine's settings      config-template.php v5.1.8. --Record Events-- moved into it from
                             HRProtect's half. v4.2.7 changed only the comments on --Require Sandbox--
                             & --Require Sandbox On Docker--. From v5.0.0 it holds --Maximum Per
                             Conversion Runtime--, --Default Per Conversion Runtime-- & four email
                             settings, & an application takes them with --config --repair.
                             From v5.1.0 it holds --Require Current Dependency Approvals-- &
                             --Recovery Keys--, & an application takes them with --config --repair.
                             v5.1.7 changed only the comment on --Enable Per Conversion Limits--.
                             From v5.1.8 it holds --Maximum Fallback Runtime--, & an application takes
                             it with --config --repair.
  The Engine's manifest      v5.1.7. Every program the Engine runs, the shell, coreutils, findutils,
                             util-linux, procps, e2fsprogs, systemd, the package managers & tar
                             among them. Git is the application's, where ScanCore is. From v5.0.0
                             it declares Prlimit, which is not required. From v5.1.0 it names
                             apt-cache among APT's programs, declares PHP Sodium for encryption, &
                             requires PHP 8.1, which the Encryption Core's fsync() needs. From v5.1.7
                             it declares PHP Zlib for encryption, which the Example declared for
                             ScanCore until then.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--The Three Tiers--

  The kernel        Loaded first, by the entry point, & pinned exactly. It logs, halts, shreds memory,
                    sanitizes input, keeps the install secret & a visitor's session, & boots the
                    installation. verifyInstallationState() finds who runs the process, reads
                    versionInfo.php & config.php, derives the data locations & every account's home, &
                    reads the install secret. loadEngine() loads the Engine & has it start,
                    runCommandLine() reads the command line & admitWebRequest() admits a web request.
                    It names no application.
  The Engine        Loaded once the installation is verified, & pinned exactly. The environment every
                    application needs. Its start, a session's folders, its settings, its command line,
                    its repair (-fp & --setup), its report (-v) & its help (-h), the sandbox, the
                    listener & its managers, its own dependencies & the application's, pipelines,
                    workflows, accounts, the configuration utility & updates.
  The application   Its version pins, its own settings & its logic. What the Engine calls in it is named
                    in its contract, Resources/Contract/app-engine-config.php, & nowhere else.

The Engine never calls application code except through a name the contract gives it, & the kernel
never calls the Engine without asking whether it is loaded. Checks eight & nineteen of the Python
checker hold both.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--What A New Application Supplies--

Example/Starter supplies the least of each of these, from v4.3.2, & is the copy to begin from.

1. AN ENTRY POINT at the application root. Its boot is calls, in this order, as convertCore.php's main logic is.
  a. $DefaultApplicationName names the application until config.php does, & $RequiredKernelVersion pins
     the kernel. The kernel's version is read from the file without running it, a missing or mismatched
     kernel is refused with a plain print & exit(1), & the kernel is required.
  b. verifyCodeIsTrustedByRoot(dirname(__FILE__), basename(__FILE__)).
  c. setTimeLimit() & verifyTime().
  d. Its own verifyInstallation(). It sets $CoreLoaded TRUE, declares every pin below & calls
     verifyInstallationState(__FILE__, its version, the oldest config.php it accepts).
  e. Its own input handling, with sanitize() on every input, then verifySession(), verifyTokens() &
     verifySesHash().
  f. Resources/Engine/engineConfig.php, required at global scope. It loads the contract last.
  g. verifyLogs().
  h. loadEngine(). The Engine starts itself & establishes the request's session, its folders & its address.
  i. Its own globals, which are its own & nothing the Engine reads.
  j. runCommandLine(basename(__FILE__)). Where that is not a command line, admitWebRequest(basename(__FILE__)),
     then its own logic, & finishWebRequest() once everything it serves has been printed.
     An application with no pages refuses every web request. The Starter does so here, which is enough
     while it offers no accounts. loadEngine() in step h answers a sign in itself, so one that offers
     accounts & has no pages refuses the request before step h, as Example/HRDyno does.

2. RESOURCES/VERSIONINFO.PHP holding $Version, the application's version. The kernel refuses an entry
   point whose version differs, error 28001. This file & the contract each begin with a guard that
   refuses to be loaded by itself, under the application's own name, as Starter-2 & Starter-35000 do.
   Each needs its entry in Documentation/ERROR_DESCRIPTIONS.txt, or both code checkers fail.

3. RESOURCES/CONTRACT, which the kernel finds through contractPath().
  config-template.php     The application's half of config.php. The header & the guard a config.php
                          opens with, $ConfigVersion & every setting only the application reads, each
                          documented above its line. Copy HRConvert2's opening & replace its settings.
  app-engine-config.php   Its identity, $EngineApplicationName, $EngineEntryPoint & $EngineApplicationSlug.
                          The providers the Engine calls, the pipelines, shared modules & gate programs it
                          accepts at which versions, its managed locations, its layout, the folders every session
                          holds, the map from the Engine's names for settings to its own in
                          $EngineSettingNames, & in $EngineSettingDefaults the defaults it gives the
                          Engine's settings, its name, its title, its folders & where its updates come from.
  depends.php             The application's half of the dependency manifest, what its own pipelines run.
                          The Engine's half ships with the Engine, & an entry here may name one of its
                          entries in Requires, as HRConvert2's PHP Zip names PHP.

4. A CONFIGURATION MODEL, a function named in $EngineConfigModelProvider that models each setting of the
   application's half, as applicationConfigModel() does. The kernel reads the names in both halves of
   the template, makes each a global & refuses a config.php without one, so nothing else lists them.
   php <entry point> --config --repair writes config.php from both halves the first time.

5. THE PINS, declared in verifyInstallation(), except the kernel's, which is declared before the kernel loads.
  $RequiredKernelVersion & $RequiredEngineVersion       Exact. Moved by hand, because the build runs inside both.
  $RequiredSetupCoreVersion, $RequiredDependencyCoreVersion, $RequiredPipelineCoreVersion,
  $RequiredWorkflowCoreVersion, $RequiredAuthenticationCoreVersion, $RequiredEmailCoreVersion
  & $RequiredEventCoreVersion                           Exact. Every application pins these seven, whether or not it
                                                        uses them, & -v reports each.
  $RequiredGateCoreVersion                              Exact, where it accepts a pipeline that names a gate
                                                        program, in $PipelineGates.
  $RequiredStorageCoreVersion                           Exact, where it offers libraries.
  $RequiredEncryptionCoreVersion                        Exact, where it keeps a library encrypted.
  $RequiredPageCoreVersion                              Exact, where the Page Core draws its pages.
  $RequiredAppCoreVersion                               Exact, where it offers apps. -v says nothing of one of these
                                                        five that is not pinned. The Environment Core is the
                                                        thirteenth, & the Engine pins it itself.
  $RequiredDependsVersion                               Exact, its own half of the manifest's. The Engine pins
                                                        its half itself.
  $RequiredConfigVersion                                The oldest config.php accepted. Raised when either half
                                                        of the template gains or loses a setting.
  $RequiredSecretVersion                                The install secret file it writes & accepts. Exact.
                                                        HRConvert2's is v3.7.7.
  $RequiredConfigScript                                 The bootstrap script, Documentation/Build/<slug>-setup.sh,
                                                        if it ships one. One that is absent is not a fault.
  $EngineApplicationVersion                             Its own version, handed to the Engine where it is defined.

6. WHAT IT ADDS TO THE ENGINE, each optional & each named in its contract.
  $EngineHelpProvider               What -h prints of its own, as applicationHelpInfo() returns it.
  $EngineReportProvider             Rows & sections -v prints in the places it leaves, as applicationVersionReport().
  $EngineSandboxProvider            The sandbox profile of each tool it runs, as getSandboxProfiles(). A profile
                                    sets RequireSandbox TRUE where its tool reads a file an upload names.
  $EngineSessionFolders             The folders every session holds. Each is a global of its
                                    own name holding its path. HRConvert2 names none from v4.4.9.
  $EngineApplicationArgumentHandler Every command beginning --app. HRConvert2 names none.
  $EnginePolicyChecks               The policies it keeps on the host, each checked & repaired with the Engine's.
  $EngineRepairProvider             A repair of anything else it keeps.
  $EngineOperatorPrompt             How it asks its operator, where the terminal will not do.
  $EngineLogProvider                How a long running manager moves on to the logfile it should be writing.
  $EngineOperationProvider          The operations a workflow may run, if it offers workflows.
  $EngineEnableAuthentication       Accounts, where it is TRUE. An administrator still turns them on.
  $EngineEnableStorage              Libraries, where it is TRUE & accounts are on. ABOUT_STORAGE.txt says what else
                                    one needs, & ABOUT_ENCRYPTION.txt what an encrypted one does.
  $EngineTimerProvider              Its commands systemd runs on a schedule, each written by --setup
                                    --install-service. An administrator enables each.
  $EngineLookingGlassRows           Rows of its own in --status --watch, from v5.1.8, each a label, a kind of value &
                                    the function that gives it. ABOUT_MANAGERS.txt says how each is drawn.
  $EngineDispatchDirection          work-downward where one program hands work to its own workers & no page asks for
                                    a budget, so it needs no listener. Work moves upward to a listener otherwise.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--What Is No Longer Copied--

The Engine pass left four things in HRConvert2's convertCore.php that a new application would have
copied. v4.2.4 moved each, so none is copied & ENGINE_MIGRATION_STATUS.txt, step eighteen, says how.

  The Engine's load & what follows it      The kernel's loadEngine() & the Engine's startEngine().
  The globals verifyGlobals() set for it   The Engine's establishEngineSession(), & the kernel's
                                           $DirSep, $Lol, $Lolol, $Append & $ManagerSocketDir.
  The command line                         The kernel's runCommandLine() & the Engine's
                                           runEngineCommandLine(), -u & -h included.
  The Engine's own dependencies            Resources/Engine/depends.php.

The Engine reads no global the application alone sets but its pins. The allowed formats are read
through $EngineSettingNames as AllowedExtensions, & --File Operation Retry Count-- is the Engine's.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--The Pipeline Library--

Resources/Pipelines/ holds 31 pipelines, Shared/, the six modules several of them load, workFolder.php,
libreOffice.php, ffmpegDemuxers.php, imageMagickDecoders.php, archiveExtraction.php & blender.php, &
Gates/, the seven programs that judge an input before a pipeline's own tool reads it.
A pipeline is adopted whole. Its folder carries its code, its declarations in pipelineConfig.php, a
README.md written from them & its approval record, DEPENDENCY_APPROVALS.txt. pipelineConfig.php
declares its version, its kind, its entry point, its subsystem, its shared modules, its tools & the
block of error numbers that belongs to it. Documentation/ABOUT_PIPELINE_COMPONENTS.txt says what each
declaration means.

ClamAV is v4.3.1 & ScanCore v5.0.1, as HRProtect mended them. ClamAV returns a verdict for every path, &
both read what they need through applicationSetting(), so an application maps ScannerScratchFolder,
ScanCoreMemoryLimit, ScanCoreChunkSize, ScanCoreVerbose & ScanCoreDebug in $EngineSettingNames, as
the Example's contract does. ScannerScratchFolder is a folder the account that scans may write in. The
Example maps it to $ConvertTempDir, a session's folder, which only a web request makes, so an application
that scans from the command line maps a folder of its own there. Quarantine is HRProtect's, v4.3.1. It is handed its folder, names no
application & runs from the command line alone.

Every Engine function a pipeline calls is in this kit's Engine. The library began as HRConvert2 v4.3.0's,
but for those three, which were HRProtect v0.0.7's. What each has changed to since is below.
Thirteen are v4.3.4 because each now declares every dependency that runs on its behalf, which is
all that changed in them: Data, Document, Email, Graph, LaTeX, Markup, Metadata, Model, OCR, Scad,
ScanCore, Stream & SVG. Each folder's DEPENDENCY_APPROVALS.txt & README.md were written again from it.
ScanCore was v5.0.0 because the ScanCore program moved into its folder, & it runs the copy beside it.
It is v5.0.1 because it names PHP Zlib, which the ScanCore v2.0.0 it carries reads compressed members
& png chunks with, & reports them as incomplete without.
Stream is v5.0.0. Its comments name timeout, which is bubblewrap's parent from v5.0.0, & HRConvert2 v4.4.8's
differs from it in stamps & marks alone.
From v5.1.7 every other conversion & operation pipeline in the library, & the FFMPEG demuxer, LibreOffice
& archive extraction modules, are HRConvert2 v4.4.8's, with canon's own lines kept, & each is v5.1.7. A
converter that ran to its end & left nothing is asked once, every converter runs through
runPipelineCommand(), & no pipeline carries a timeout of its own. Purple_Team WO-0012.
Model reads obj, fbx, gltf & glb with Assimp's own build, & stl, ply & off with trimesh. Its v5.1.6, which
ran MeshLab & PyMeshLab, is parked in Resources/Pipelines/UNAPPROVED/ModelMeshLab, & nothing loads it.
ModelBlender converts scenes & models with Blender, & Preview, an operation, draws a picture of each
model of a selection. Both use the shared module blender.php. Model, ModelBlender & Preview name a gate
program for each input they judge, in $PipelineGates. The seven programs are in Resources/Pipelines/Gates,
each v5.1.6, from HRConvert2 v4.4.8, with comments that name no application. ABOUT_THE_GATE.txt
describes each.
From v5.1.8 twenty three pipelines & imageMagickDecoders.php are v5.1.8. ModelBlender stands behind Model on
the 22 pairs it had given up, & each says what its result may lack. Archive refuses only an image that needs
boot files the application does not ship. Stream hardens how a fetched file is kept, & ScanCore how a scan's
log is read. Ten lost a setting nothing read, & the rest name the Engine's functions where they named the
core's. Data, Email, Files, LaTeX, Markup, Scad & the five other shared modules are v5.1.7, & ClamAV &
Quarantine v4.3.1.

An application adopts a pipeline in seven steps.

  1. Copy its folder into the application's Resources/Pipelines, with Resources/Pipelines/index.html,
     every module its $PipelineSharedModules names from Resources/Pipelines/Shared, &
     Shared/index.html. Every gate program its $PipelineGates names comes from Resources/Pipelines/Gates,
     with Gates/index.html, from v5.1.6. Scan runs the scanner pipelines, so it is adopted with ClamAV,
     ScanCore or both. ScanCore's folder carries the ScanCore program in ScanCore/, from v5.0.0, so it
     comes with it.
  2. Pin it. The folder's name & its $PipelineVersion go in $EngineAcceptedPipelines, & each shared
     module & its $SharedModuleVersion in $EngineAcceptedSharedModules. A folder the contract does not
     name is never loaded. Each gate program & its $GateProgramVersion go in $EngineAcceptedGates, &
     the entry point pins the Gate Core in $RequiredGateCoreVersion, or the pipeline converts no input
     it names a program for.
  3. Declare its tools. Each name in $PipelineDependencies is an entry in Resources/Contract/depends.php,
     under the subsystem $PipelineSubsystem names, or in the Engine's half, which holds the parts of the
     operating system a pipeline runs, from v4.3.4. Example/HRConvert2's depends.php holds every other entry.
     An entry built by a script is adopted with the script. 7-Zip's, FFMPEG's & FFprobe's,
     ImageMagick's, Python's & Assimp's are in Example/HRConvert2/Documentation/Build, where
     ffmpeg-build.sh runs ffmpeg-build2.sh beside it & build-assimp.sh applies the ten patches in
     patches/assimp. Calibre's, Dasel's, yq's, Pandoc's & Resvg's run
     Documentation/Build/engine-release-fetch.sh, which is the Engine's.
  4. Give it its sandbox profiles, below, in the function $EngineSandboxProvider names.
     Example/HRConvert2's getSandboxProfiles() holds every one. libreoffice, calibre, inkscape, resvg,
     dia, ffmpeg, assimp, trimesh, blender & gxps set RequireSandbox, because each tool reads a file an
     upload names, & imagemagick, tesseract & mat2 because their approval records ask for a sandbox
     always, so a conversion that runs one is refused where no sandbox can be built. From v5.1.7
     calibre is the application's own copy, beneath /usr/local/libexec, which the base sandbox shows.
  5. Name its lists in the contract's $EngineSettingNames: AllowedExtensions, every extension it handles, DangerousFiles, the names &
     extensions it never does, & ModelInputFormats, the models a user may hand over, which Preview alone reads. What it maps nothing to
     has the Engine's own rule, as ABOUT_ENGINE_CONTRACT.txt says.
     One that accepts Image, OCR, Identify or Trace may take the Example's verifyImageMagickPolicy() as well & name it in
     $EnginePolicyChecks, so -v & -fp say where a pipeline has lost the ImageMagick policy it carries. It
     also takes back what HRConvert2 before v4.0.5 wrote over the host's own, so HRDyno does without it.
     A pipeline calls no function of an application's, from v5.1.8. Twelve were each application's to copy from the Example until then, &
     are the Engine's, the Pipeline Core's & the shared module imageMagickDecoders.php's now. One that still defines any of them stops PHP
     as it loads the Engine, so they are taken out as this Engine is taken.
  6. Declare the application's settings it reads, below, in config-template.php & the configuration
     model, & set the globals it reads, below, as convertCore.php sets them.
  7. Add its errors to ERROR_DESCRIPTIONS.txt, as the Engine's catalogue is extended. The catalogue in
     this kit documents every block.

How an application offers a pipeline to its users is its own logic. HRConvert2 routes its conversion
families in applicationConversionFamilies(), whose kinds conversionFamilyClaims() reads, & its
operations in applicationOperations(), which its contract names in $EngineOperationProvider.

What each pipeline needs of the application, with its shared modules' needs counted as its own. A setting
is named as config.php names it, a global the application sets carries its $, & a blank needs nothing.
Every one of the seventeen that runs a converter once a file, & retries it, reads $SleepTimer too, the
seconds it waits before it asks again. They are Archive, Audio, Data, Document, Drawing, Ebook, Email,
Graph, Image, LaTeX, Markup, Model, ModelBlender, SVG, Subtitle, Trace & Video. The Example sets it to 0.

  Pipeline      Profiles                      Settings & globals
  Archive       archive                       AllowBootableIsoImage, MaxExtractedSize, MaxExtractedFiles, $BootableIsoArray & $BootloadersDir
  Archiver      archive                       VirusScan
  Audio         ffmpeg
  ClamAV        clamav
  Data          dasel yq
  Document      gxps libreoffice
  Drawing       dia
  Ebook         calibre
  Email         msgconvert
  Extractor     archive                       VirusScan, MaxExtractedSize, MaxExtractedFiles & $DearchiveArray
  Files
  Graph         graphviz
  Identify      imagemagick ffmpeg archive
                poppler generic
  Image         imagemagick poppler
  LaTeX         xelatex
  Markup        pandoc
  Metadata      mat2 ffmpeg                   VirusScan
  Model         assimp trimesh
  ModelBlender  blender
  OCR           tesseract libreoffice
                poppler                       VirusScan
  PDF           poppler                       VirusScan, MaxExtractedSize, MaxExtractedFiles
  Preview       blender                       VirusScan
  Quarantine
  SVG           inkscape resvg
  Scad          openscad                      AllowSCADIncludeResolution
  Scan                                        VirusScan
  ScanCore      scancore                      ScanCoreChunkSize, ScanCoreMemoryLimit, ScanCoreDebug & ScanCoreVerbose
  Stream        ffmpeg                        StreamInspectionLayers, StreamInspectionFilesPerLayer, DefaultStreamInspectionForfeitAction,
                                              SupportedConversionTypes, $StreamArray, $StreamBaseURL, $MediaOutputArray & $VideoOutputArray
  Subtitle      ffmpeg
  Trace         imagemagick potrace
  Video         ffmpeg
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--What Still Reads As HRConvert2's--

Nothing a new application copies but the pipelines it adopts. Three things it will notice.

THE ENGINE'S HALF OF config.php IS WRITTEN IN HRCONVERT2'S WORDS WHERE A SETTING WAS FIRST WRITTEN FOR IT.
The stream settings, the default virus scanner & the per conversion limits, whose default names
HRConvert2's conversion families. An application gives its own value in $EngineSettingDefaults, a setting
written across several lines included, & the prose is shared.

SIX WRAPPERS CARRY HRCONVERT2'S NAME, UNTIL EVERY APPLICATION RUNS THE NEW ONES. The shared tools took
names of the Engine's own at v5.1.7, engine-check.py among them, & each old name, as hrconvert2-check.py,
runs the new tool. A new application copies the engine- tools & leaves the six wrappers. The
checkers check whichever application the contract describes. See --The Checkers--.

THE PIPELINES ARE HRCONVERT2'S. Each file's header names HRConvert2, & each guard dies with
HRConvert2-34000, or HRConvert2-2 in the Files pipeline, when a file is loaded directly. Their code names
no application, & an error one raises carries the adopting application's name, as every error does. An
application keeps the headers, & may give the guards its own name with the same numbers.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--The Checkers--

Each is run from the application root, & each says what it cannot see above the function that checks.

  python3 -I Documentation/Build/engine-check.py     The checks of the code. Authoritative.
  bash Documentation/Build/engine-check.sh           The second opinion, written in shell & awk.
  python3 -I Documentation/Build/engine-doccheck.py  The documents, in the house layout.
  php Documentation/Build/engine-messages-cli.php    Each warning & error, held to its line in the catalogue.

Each reads the entry point & the application's model from the contract, $EngineEntryPoint &
$EngineConfigModelProvider, so a new application runs them unchanged. The documentation checker holds
the kit's documents to the Example's code, so it is run from the Example's assembly. The other three
pass from the Starter's as well.
--no-scancore leaves out the bundled ScanCore program, Resources/Pipelines/ScanCore/ScanCore, which a
new application has only where it adopts the ScanCore pipeline. From v5.0.1 it is ScanCore v2.0.0,
which carries a consistency check & a behaviour test of its own in its Documentation/Build. Its
ABOUT_QUALITY_CONTROL.txt says how each is run, & contained.sh keeps either in bubblewrap.
Documentation/ABOUT_QUALITY_CONTROL.txt says what each check is for & which fault it was written after.
The Engine's tests are in Documentation/Build/Tests, & its README.txt says how to run them.
engine-plant-faults.py plants a declared fault for a suite or a checker to catch, from v5.1.8, so it is
seen to fail as well as to pass. ABOUT_QUALITY_CONTROL.txt says how, & what an application does with it.
Two tools ship beside the checkers from v4.3.2. engine-approvals.py writes the approval record &
the README beside every pipeline from the dependency manifest, & --check reports what a person has
still to audit, as ABOUT_DEPENDENCIES.txt says. add_to_engine_documents.py writes an application's
own lines into its copies of the Engine's documents from an additions file, so an application adds
to them & takes nothing away, & a later kit's documents take the same lines unchanged.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--Upgrading The Engine Later--

The Engine is a drop in replacement for itself. Resources/Kernel & Resources/Engine are replaced whole,
& Resources/Contract & the application's half of config.php are the application's & stay. The pins are
raised to what the new files declare. A setting a newer Engine adds arrives in its half of the template,
so $RequiredConfigVersion is raised & php <entry point> --config --repair adds it to every config.php,
keeping every value an administrator set. A dependency a newer Engine needs arrives in its half of the
manifest, which it pins itself. An adopted pipeline is upgraded the same way, its folder replaced whole &
its pin raised to the $PipelineVersion the new folder declares.
----------------------------------------------------------------------------------------------------------------------------------------------------------------

----------------------------------------------------------------------------------------------------------------------------------------------------------------
--For The Engine's Maintainer--

WHAT THIS KIT CHANGES IN zelon88/HRProprietary AT d2cf436, & WHERE EACH CHANGE IS RECORDED.
d2cf436 is the v4.2.4 kit with v4.2.6's pipeline library beside it. HRConvert2's v4.3.0 kit, unpacked
over it, added 12 files, changed 64 & removed none. v4.3.1 then moved ScanCore/ & Pipelines/ into
Resources/. Unpacking a kit cannot move a folder, so both are moved before this kit is unpacked:

  git mv ScanCore Resources/ScanCore
  git mv Pipelines Resources/Pipelines

Documentation/ENGINE_CHANGELOG.txt records every change v4.3.1 made, HRProtect's merge among them.
v4.3.2 changed the Setup Core, the Pipeline Core & engine.php. An application already on v4.3.1 takes
all three from here & pins each at v4.3.2, the Engine's by hand.
v4.3.3 changed the kernel, engine.php & the Setup, Dependency & Environment Cores. An application on
v4.3.2 takes Resources/Kernel & Resources/Engine whole, & pins the kernel, the Engine & the Setup &
Dependency Cores at v4.3.3, the kernel's & the Engine's by hand. -fp writes each loader again.
v4.3.4 changed engine.php, engineConfig.php, the Dependency Core & the Engine's half of the manifest.
An application on v4.3.3 takes Resources/Engine whole, & pins the Engine & the Dependency Core at
v4.3.4, the Engine's by hand. Tar is the Engine's & Git is not, so an application removes Tar from its
own half, & one that ships ScanCore adds Git to it, as the Example's does. Thirteen pipelines are
v4.3.4, & an application that adopted one takes its folder & raises its pin.
Documentation/DEPENDENCY_APPROVALS.txt is new, & records what the Engine's half declares. A contract
sets the six values strict contract mode requires, which both code checkers now report on every build.
An application adopts v4.3.4 by taking Resources/Kernel & Resources/Engine whole & pinning what they
report. One that runs the scanners maps their five settings & pins them at v4.3.1, as the Example's
contract does. Every application pins the Event Core at v4.3.1 & gives EventLoc the root-only role,
as the Example does. The Engine's half of the template gained --Record Events--, so
$RequiredConfigVersion is raised & php <entry point> --config --repair adds it to config.php.
HRProtect, whose Event Core it was, removes its own copy of the core & of claimPrivateFolder(),
eventCoreStanding(), loadEventCore() & noteEvent(), & --Record Events-- from its half of the
template, because each is the Engine's now. A function defined twice stops PHP, & a setting in both
halves is one the checkers report.
v5.0.0 changed engine.php, engineConfig.php, the Engine's halves of the template & the manifest, the
Setup, Dependency, Pipeline, Authentication & Email Cores & the Authentication & Resource Managers, &
added the Page & Storage Cores. An application on v4.3.4 takes Resources/Engine whole, pins the Engine,
the Setup, Dependency, Pipeline, Authentication & Email Cores & its configuration at v5.0.0, the
Engine's by hand, & runs php <entry point> --config --repair, which adds --Maximum Per Conversion
Runtime--, --Default Per Conversion Runtime-- & four email settings. Identify, OCR, Stream & the
shared LibreOffice module are v5.0.0, & an application that adopted one takes its folder & raises its
pin. One that adopts the Page or the Storage Core follows ABOUT_PAGES.txt or ABOUT_STORAGE.txt.
The ScanCore program moved from Resources/ScanCore into the ScanCore pipeline's folder. A drop-in cannot
move a folder, so it is moved first, & an application that ships ScanCore takes the pipeline's folder,
raises its pin & its manifest's, & names Resources/ScanCore in $EngineRetiredPaths, as the Example does.

  git mv Resources/ScanCore Resources/Pipelines/ScanCore/ScanCore

2c576bb still holds a top level Pipelines/ that v4.3.1 moved into Resources/, & nothing reads it.

  git rm -r Pipelines

v5.0.1 changed the kernel, the ScanCore pipeline & the ScanCore program in its folder, the Example's
half of the manifest, both code checkers & contained.sh. An application on v5.0.0 takes Resources/Kernel
whole & pins it at v5.0.1 by hand. One that ships ScanCore takes the ScanCore pipeline's folder whole &
pins it at v5.0.1, raises its manifest's ScanCore minimum to 2.0, declares PHP Zlib & raises its
manifest's pin, as the Example does. 1f5e243 holds two folders ScanCore v2.0.0 does not, a copy of v1.9
the move nested inside the folder it moved into, & v1.9's Logs, which v2.0.0 makes when it first writes
a report. A drop-in cannot remove a folder, so both are removed before this kit is unpacked.

  git rm -r Resources/Pipelines/ScanCore/ScanCore/ScanCore Resources/Pipelines/ScanCore/ScanCore/Logs

v5.1.0 changed the kernel, the Engine, the Setup, Dependency, Pipeline, Authentication & Storage Cores,
the Authentication Manager, the Engine's settings & its half of the manifest, & added the Gate &
Encryption Cores. An application on v5.0.1 takes Resources/Kernel & Resources/Engine whole, & pins the
kernel, the Engine & every core it pins of those at v5.1.0 by hand. Then --config --repair adds
--Require Current Dependency Approvals-- & --Recovery Keys--, because a config.php without them stops
every request with 28000. The Engine needs PHP 8.1 from v5.1.0. An application whose own copy changed
a file v5.1.0 changed merges the two, as its reconciliation file says it changed it. The approvals
tool writes v5.1.0 into each record, so --refresh rewrites them, & leaves alone a record that names a
dependency the application's manifest does not hold.

v5.1.1 changed the Engine, the Authentication Core & the Authentication Manager. An application on v5.1.0 takes all three &
pins the Engine & the Authentication Core at v5.1.1 by hand. Nothing in config.php changed.

v5.1.2 changed the Engine, the Environment & Setup Cores & the Engine's settings. An application on v5.1.1 takes all four &
pins the Engine & the Setup Core at v5.1.2 by hand. Nothing in config.php changed.

v5.1.3 changes no part of the Engine. An application takes Documentation/Build/bisect.sh & ABOUT_NETWORK_ISOLATION.txt,
& pins nothing new.

v5.1.4 changes no part of the Engine. An application takes the renewed sections into its own approval records at its canon
sync, never a whole record, & pins nothing new.

v5.1.5 changed the Engine, the Authentication Core & the Engine's settings. An application on v5.1.4 takes all three, pins the
Engine & the Authentication Core at v5.1.5 by hand, maps SignInUploadPassWindow in its contract where it lets it be set, & runs
--config --repair once.

v5.1.6 changed the Engine. An application on v5.1.5 takes engine.php & pins the Engine at v5.1.6 by hand. One that accepts the
Model pipeline also takes its folder & Resources/Pipelines/Gates, accepts the seven programs at v5.1.6 in $EngineAcceptedGates,
pins the Gate Core at v5.1.0 where it does not, & raises the Model pipeline's pin to v5.1.6.

v5.1.7 changed the kernel, the Engine & its half of the manifest, the Setup, Dependency, Environment, Workflow, Authentication, Page,
Storage & Encryption Cores, the Core, Request, Worker & Authentication Managers & every shared tool, & added the App Core, with HRCloud3's changes.
An application on v5.1.6 takes Resources/Kernel, Resources/Engine & Documentation/Build whole, & by hand raises to v5.1.7 its pins of
the kernel, the Engine & each core named here that it pins. The Pipeline, Gate, Event & Email Cores did not move, so their pins stay
as they are, & the Engine pins its managers, its manifest & the Environment Core itself.
Every pipeline in the library is v5.1.7 but ClamAV, ScanCore & Quarantine, & so is every shared module. An application takes the folder
or the file of each it accepts, & raises its pin. Archive, Extractor, Identify, Metadata, OCR, PDF, Preview & Scad load workFolder.php
now, so one that accepts any of them accepts it too. One that accepts Archive, Extractor, Metadata, PDF or Preview takes the Example's
placeSessionFile() whole, & one that accepts Scad takes ScadTemp out of $EngineSessionFolders.
One that accepts Image or OCR also takes the Example's entries for Ghostscript, PDFInfo & ImageMagick, & its build script. Its
installations run --setup --install-depends --subsystem=Images, or OCR, where -v misses Ghostscript or PDFInfo, & the script once
where magick -version says 7.1.2-36, because the manifest counts that one as current. Ghostscript has to be 10.0 or later, which
Debian 12 & Ubuntu 24.04 have, & Debian 11 & Ubuntu 22.04 do not. One that accepts Image takes the Example's
verifyImageMagickPolicy() too, which looks for both of the policies that pipeline carries.
What they ask of the application is in the Example: the sandbox profiles in convertCore.php, the entries in depends.php, & the
settings that left config-template.php. One that names PHP Zlib in its own half of the manifest takes it out, because a name is in one
half only. One that offers apps pins the App Core at v5.1.7 in $RequiredAppCoreVersion & names each app in $EngineAcceptedApps, as
ABOUT_APPS.txt says. Nothing in the Engine's settings changed.

v5.1.8 changed the kernel, the Engine, its settings & its half of the template, the Setup, Dependency, Environment, Pipeline, Authentication,
Storage & App Cores, the Request & Resource Managers & every shared tool, & added Resources/Engine/Managers/lookingGlass.php. An application
on v5.1.7 takes Resources/Kernel, Resources/Engine & Documentation/Build whole, & by hand raises to v5.1.8 its pins of the kernel, the Engine
& each core named here that it pins. The Workflow, Gate, Event, Email, Page & Encryption Cores did not move, & the Engine pins its managers itself.
Twelve functions an application copied from the Example are the Engine's & the library's own now: verifyFile(), placeSessionFile(),
findFreeOutputName(), getFiles(), extensionIsDangerous(), loadFilesPipeline(), pipelineIsOffered(), operationFamilyFormats(),
metadataOperationFormats(), previewOperationFormats(), resolveImageMagickConfigDir() & coverResolvedImageMagickPolicy(). It takes its own out
in the same change, because PHP stops at a function defined twice. It maps DangerousFiles & ModelInputFormats in $EngineSettingNames to the
settings those functions read of it until now, & asks the Pipeline Core for a page's lists as the Example's pipelineCoreList() does.
Of the library, Archive, Archiver, Audio, Document, Drawing, Ebook, Extractor, Graph, Identify, Image, Metadata, Model, ModelBlender, OCR, PDF,
Preview, Scan, ScanCore, Stream, Subtitle, SVG, Trace, Video & imageMagickDecoders.php are v5.1.8. An application takes the folder or the file of
each it accepts, with this Engine & not without it, & raises its pin. One that accepts Identify or Trace accepts imageMagickDecoders.php too.
Its --config --repair adds --Maximum Fallback Runtime--, because a config.php without it stops every request with 28000. -fp is run once, which
writes PHP's own time limit again, & a listener that is running is restarted once, so --status --watch can see into it. An application shows rows
of its own there by naming them in $EngineLookingGlassRows. Its own suite hands the headers of its pages to headersLacking() in testlib-cli.php.

The rest of what follows is HRConvert2's.

  Resources/Engine/              engine.php, config-template.php, the Setup & Dependency Cores, & the
                                 new Sandbox/. ENGINE_RECONCILIATION_HRCONVERT2.txt records each, with
                                 why it changed & how another copy takes it.
  Resources/Pipelines/           Thirteen pipelines & the shared LibreOffice module, & two new shared
                                 modules. Archive, Drawing, Ebook & SVG are v4.2.8's, Trace v4.2.7's,
                                 & Audio, Document, Identify, Image, OCR, Stream, Subtitle & Video
                                 v4.3.0's. Each change is HRConvert2's, recorded in its CHANGELOG.txt.
  Resources/ScanCore/            Unchanged.
  Example/HRConvert2/            HRConvert2 v4.3.0's, & the five build scripts new to the kit.
  Documentation/                 Eleven documents changed, & the reconciliation file is new.

The reconciliation file lists the documents v4.2.5 & v4.2.7 changed, but for two of v4.2.5's. The
rest are below. Three describe the Engine in part, & every other change is HRConvert2's.

  v4.2.5  ENGINE_MIGRATION_STATUS.txt          Engine. A Fallback that fetches a release binary, & a
                                               program that cannot say its version. HRConvert2. Its
                                               count of settings.
          ABOUT_DATA_DIRECTORY_PROTECTION.txt  HRConvert2. xml became a conversion format.
  v4.2.6  ABOUT_DATA_DIRECTORY_PROTECTION.txt  HRConvert2. The links in a graph the Graph pipeline draws.
          ABOUT_PIPELINE_COMPONENTS.txt        HRConvert2. Where the Graph family sits.
          ERROR_DESCRIPTIONS.txt               HRConvert2. The Graph pipeline's block & warnings.
          DEVELOPMENT_NOTES.txt                HRConvert2. The Graph pipeline & the language packs.
  v4.2.8  ABOUT_PIPELINE_COMPONENTS.txt        HRConvert2. A request names its family, & what the shared
                                               LibreOffice module returns.
          ABOUT_WORKFLOWS.txt                  HRConvert2. A workflow's step names no family.
          CREATING_CONVERSION_PIPELINES.txt    HRConvert2. Step 9f, a menu names its family.
          ERROR_DESCRIPTIONS.txt               HRConvert2. Choosing a family, a refusal asked once &
                                               ImageMagick told the format it writes.
          DEVELOPMENT_NOTES.txt                HRConvert2. Six notes on formats & families.
  v4.3.0  ERROR_DESCRIPTIONS.txt               Engine. The warning for an identity file that could not
                                               be read. HRConvert2. Its pipelines' errors.
          DEVELOPMENT_NOTES.txt                Engine. A TOOL SEES THE ENGINE'S OWN ACCOUNT & NONE OF THE
                                               HOST'S IDENTITY. HRConvert2. Eleven other notes.
          ABOUT_NETWORK_ISOLATION.txt          HRConvert2. A stream segment a user uploads.
          ABOUT_PIPELINE_COMPONENTS.txt        HRConvert2. The fourth & fifth shared modules.
----------------------------------------------------------------------------------------------------------------------------------------------------------------
