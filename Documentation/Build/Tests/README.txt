The HRProprietary Engine's own tests, the library they share & the two runners that contain them, from v4.3.1.

None of this is part of an installation's work. Nothing here is loaded by the Engine or by an application, & the code
checkers do not lint it, because a harness is not application code. Documentation/ABOUT_QUALITY_CONTROL.txt says why,
& --About The Engine's Tests-- there says how a suite is kept from ever touching a machine that matters.


HOW TO RUN THEM.

As root, from the root of the application under test, inside bubblewrap, which is one of the Engine's own dependencies.

  cd /path/to/the/application
  sudo bash Documentation/Build/Tests/contained.sh php Documentation/Build/Tests/test_events-cli.php

Every suite is run the same way. Each tests the tree it is run from, & stops before it runs anything where that tree, or
anything else this machine has, could be written. A suite handed the path of a tree tests that tree instead, & it must be
the root it is run from, because a suite finds its library by the folder it is run in.

The kit is not an application, so assemble the Example first, from the root of the kit, & run the suites from there.

  bash Documentation/Build/Tests/assemble-example.sh /path/to/a/new/folder

test_starter-cli.php is the Engine's acceptance test, from v4.3.2. It installs the Starter, so it is run from the Starter's
assembly, & inside contained-install.sh rather than contained.sh.

  bash Documentation/Build/Tests/assemble-example.sh /path/to/another/new/folder Starter
  cd /path/to/another/new/folder
  sudo bash Documentation/Build/Tests/contained-install.sh php Documentation/Build/Tests/test_starter-cli.php

An application built on the Engine carries this folder with the rest of Documentation, so its developer runs these rather
than writing their own.


WHAT IS HERE.

  testlib-cli.php                    The library every suite loads first. It refuses to run anywhere but inside contained.sh,
                                     or contained-install.sh for a suite that installs, hands a suite every path it writes, &
                                     lifts real functions out of the tree under test.
  contained.sh                       Runs a command in bubblewrap, with everything this machine has mounted bound read only,
                                     two scratch filesystems in memory & no network. Root inside, because what is tested is root's.
                                     From v5.0.1 its /tmp is open to every account, as a real one is, so ScanCore's own test,
                                     which scans as nobody, runs inside it too.
  contained-install.sh               contained.sh with an installation's folders in memory as well, /DATA & /var/www/html, for
                                     a test that installs & runs a whole application. Both folders must exist on this machine,
                                     & an empty one is enough. Nothing is ever written to either.
  assemble-example.sh                Assembles one of the kit's examples, the Example or the Starter, into an application. It
                                     copies & removes nothing.
  test_events-cli.php                The Event Core, held to every rule it has. It loads the tree's own core.
  test_events_load-cli.php           What engine.php does where the Event Core is not ready, with the kernel's loader a stand-in.
  test_events_engine-cli.php         The kernel loads the real Event Core by the path engine.php names, & events are kept & read back.
  test_kernel-cli.php                An application's argument, sanitizePath(), printableText(), a worker of the application's own
                                     & a file the kernel opens, makes, writes & copies, by a name as long as a disk keeps & with a
                                     link at it. Handed an earlier Engine's tree as well, it holds sanitize(), sanitizeString() & the
                                     Workflow Core's printableWorkflowText() to that Engine's.
  test_kernel_without_engine-cli.php What the kernel says where the Engine cannot run, & where an installation is beside it.
  test_install-cli.php               -fp installing a release into Application, with a rename, a removal or a mode failing where a
                                     check needs one to. Nothing is removed from Application before the new one is in place.
  test_schedule-cli.php              A command an application puts on a schedule: what a timer may be named, the record it is
                                     held to, the two units written for it, how they are installed, & what systemd is asked.
  test_quarantine-cli.php            The Quarantine pipeline & the kernel's enterFolderWithoutFollowing(), with a race or a fault
                                     made to happen where a check needs one.
  test_starter-cli.php               The Engine's acceptance test. It installs the Starter, the smallest application the Engine
                                     runs, & runs --config --repair, -v, -h, -fp & its command, its Environment Core gone as well.
                                     From v4.3.4 it runs the Starter in strict contract mode, & with two values left out.
  test_identity-cli.php              How the kernel names the account running it, & what decides about root by that: the tree
                                     check, root's home, the folders root holds, the sweep, the Dependency Core's scratch folder &
                                     the loader -fp writes. A second PHP runs without posix & without /proc, & the tree's entry
                                     point is run as root that way. No whoami, id or getent may run.
  test_depends-cli.php               The dependency manifest, read by the Dependency Core's own functions, & every program
                                     the Engine runs by name, which its half must declare. Every program a pipeline runs,
                                     itself, through a shared module, an Engine function or ScanCore, which it must declare.
                                     Type system & Programs, through the Dependency Core's own functions, with a stand-in
                                     saying what is installed. Nothing is installed or removed & no package manager runs.
                                     From v5.1.0, what an install of a subsystem covers from another.
  test_approvals-cli.php             The dependency approval records, from v5.1.0, as the Dependency Core reads &
                                     judges each, held to the approvals tool's --states on records written to be hard to read
                                     & on every record in the tree, & to its labels, its dates & Python's whitespace. What a
                                     record lets the Pipeline Core offer & run, with --Require Current Dependency Approvals--
                                     TRUE & FALSE, the warnings, --setup --check-depends' table & -v's section.
  test_gate-cli.php                  The Gate Core, from v5.1.0: each block alone, at the edge of each rule & past
                                     the budget, what a gate program declares, the allowlist, loading, refusing & what -v reports,
                                     & gateUpload() with each verdict, over programs it writes. The Pipeline Core's
                                     readPipelineGates(), judgeInputAtGate() with & without a Gate Core, & runConversion() handing
                                     a candidate the copy a program rewrote, refusing, trying the next & raising 34011.
  test_gate_programs-cli.php         The gate programs the library carries, from v5.1.6, each loaded by the Gate Core at the
                                     version it reports. The OBJ program handed OBJ files as gateUpload() hands the Model
                                     pipeline its input: the OBJ's own name, in any case, quoted or percent encoded, white space
                                     up to 0x20 before mtllib & after it, a plain name kept, & a path, a drive, a scheme & the
                                     folder above left out, with the count the gate gives. The Model pipeline's $PipelineGates,
                                     & each program opened directly, which names the application as an error does.
  test_sandbox_root-cli.php          The sandbox root builds, from v5.1.6, inside contained-install.sh, where a sandbox makes a
                                     /proc of its own. sandboxCommand() run as root binds /proc/sys read only straight after
                                     --proc, & a tool in it is refused a setting opened to write, & still reads it. Built by
                                     another account it is built as before, & the same open is refused, as it is in root's
                                     sandbox run by that account. It needs a host where nobody, 65534, may build a user
                                     namespace with bubblewrap inside the runner, which Ubuntu 24.04's default does not
                                     allow. There its three checks run as nobody fail with bubblewrap's own error, loopback:
                                     Failed RTM_NEWADDR, & it does not stop to say why. On such a host it is run under an
                                     AppArmor profile that lets an account make one, as REL-HRProprietary-v5.1.6 records:
                                     sudo systemd-run --scope --quiet -- aa-exec -p flatpak -- bash
                                     Documentation/Build/Tests/contained-install.sh php
                                     Documentation/Build/Tests/test_sandbox_root-cli.php. Said here from v5.1.7. Purple_Team
                                     NCR-0034.
  test_contract-cli.php              Strict contract mode: the six values, what sets one in a contract's text, & an Engine that
                                     does not start without one. Each code checker's check named strict, run as a program from
                                     folders the suite writes, must name exactly what the Engine names.
  test_pages-cli.php                 The Page Core, from v5.0.0, against interfaces it writes: names, the contract's pages &
                                     assets, the interface, language & color ladders, inheritance from the base, exact versions,
                                     building a page, the interfaces a page offers, the provenance log, component markers & what
                                     -v reports. From v5.1.7, the interface, the language & the color a signed in account
                                     keeps, on the request's rung of each ladder, & the colors an interface offers.
  test_storage-cli.php               The Storage Core, from v5.0.0, against libraries it makes:
                                     names, folders, ranges, the libraries an administrator lists & every one refused, spaces &
                                     who may write them, links that lead out of a space, nothing replaced, copies, the quota &
                                     the reserve, the trash & a tampered record, who added what to a shared library & who
                                     may delete it forever, sweeps, removals, a request's fields & -v. From v5.1.0,
                                     libraries at the install level: the record of the keys each needs, an upload encrypted,
                                     a file read & copied in & out, & --storage --encrypt, with a page changing, taking,
                                     swapping or deleting a file at the moment it is encrypted, a run killed or stopped at
                                     each moment that matters, & what it left put back by the next run & by a sweep.
                                     Personal libraries at the user level: the record of each space's keys,
                                     a file written, read, listed & copied in & out with a user's keys, locked &
                                     sign-in-again, each space's own lock held against a page & a sweep, & what a space held
                                     sealed with its user's key a little at a time, in folders & in the trash, by a walk in
                                     the order of the bytes of its names that stops when its time runs out & goes on after a
                                     name that is gone, begun again by a write at another level, & --storage --encrypt keeping
                                     what a user's key sealed. A level each user chooses: EncryptionUpTo
                                     read & refused, each space's Level held between its library's Encryption & its
                                     EncryptionUpTo, a record that cannot be read or is a link read as the highest, every record
                                     written whole, the level action & the levels a library offers, writes held where a recovery
                                     key is required, a space converted at the level its user chose, & --storage --encrypt by
                                     space. A listing that finds a plain file in a space recorded as
                                     converted: the record let go & warned of once, & the space converted again, the folder
                                     listed the only one looked in, & nothing let go for a file with a second name, a damaged
                                     file, a folder on another disk, writes held, a record of keys that cannot be read, a space
                                     at none or a shared library, or where the record cannot be let go, which is warned of.
                                     Sealed names: each sealed under its folder's IV, which no listing shows, a
                                     name of more than 127 bytes refused, a copy, a rename, a move, the trash & a restore each
                                     sealing anew, a search that finds a name as its user sees it, an IV that is damaged or was
                                     never whole made anew & a whole one never replaced, a name a locked key sealed listed as it
                                     is on the disk & neither moved, copied nor put back until the key is unlocked, the walk
                                     & --storage --encrypt sealing what was plain, in the trash & its records too, a listing
                                     that finds a plain name, a space lowered to none, & a space unavailable while the data key
                                     its names need is missing. The rules for organizing files: each kept as its folder's names
                                     on the disk, the first that matches deciding, a file moved or copied & trashed, a rule whose
                                     folder is gone, rules that are not whole, & each new field read whole or not at all.
                                     Compression, from v5.1.7: a library's Compression read & refused, a space
                                     compressing where its library says on & where its user chose it, an upload & a copy
                                     compressed, a name that says a file is compressed already never tried, a compressed file
                                     copied as its bytes, decrypted & sealed again, the compress action, a choice that cannot be
                                     read, --storage --encrypt & a user's page compressing what each encrypts, what a copy is
                                     measured as, -v, & a PHP without its zlib extension, where error 53008 is raised.
  test_encryption-cli.php            The Encryption Core, from v5.1.0: the format, read back by an opener of the
                                     suite's own, files of every length that matters, ranges, a file damaged, cut, spliced or
                                     swapped, what a stored file is taken for, short reads, shredding, & the data key made,
                                     kept, repaired & refused in a Secrets the suite makes, with another command taking the
                                     name, or a group or a mode not given, at the moment that matters. A user's key
                                     wrapped under a password & refused under any other, a cost below the floor
                                     refused, recovery keys written & read back typed every way a user might, sealed boxes, a
                                     sign in's ring of keys, & a file encrypted again from one key to another. A ring
                                     holding a key whose identifier is only digits. Sealed names, each opened with sodium
                                     alone & a base32 reader of the suite's own: RFC 4648's own
                                     examples, every spelling that is not the core's refused, a name key's halves, a name sealed
                                     the same way each time under one IV & another way under another, its length, the longest,
                                     what is never taken for a sealed name, & a folder's IV. The compressed format, from
                                     v5.1.7, read back by an opener of the suite's own written from ABOUT_ENCRYPTION.txt:
                                     which version each file is written at, each chunk deflated or kept, only every sixteenth
                                     chunk tried after four that did not shrink, ranges, each part of the index & the footer
                                     damaged, chunks the suite seals that the core never writes, a chunk that would inflate to
                                     16 MiB, a file encrypted again uncompressed & compressed, & a PHP without zlib.
  test_userkeys-cli.php              Each user's own key, from v5.1.0, through the Authentication Core's own functions
                                     against accounts it makes: a key given as a user signs in, & only where a library is at
                                     the user level, kept by the sign in & by each exchange of its key, wrapped again by a new
                                     password & by a change cut short, locked by a reset & by --account --password, a recovery
                                     key made, refused & used, & a record of keys that cannot be read, never written over.
                                     Every key it is handed is opened again with sodium alone.
                                     --Recovery Keys-- read, required & forbidden, what a sign in lets go & when it mails its
                                     user, & a key whose identifier is only digits kept by a sign in & an exchange. The terms
                                     of service & the privacy policy: each document read, refused or offered,
                                     the hash a user agrees to, an account made & signed in only once it agrees, agreeing again
                                     once a document changes or once only, a document that cannot be read, what root's -v judges
                                     the web server account may read, & what a wrong password learns, which is nothing new.
                                     From v5.1.5, the limit on attempts, what an attempt that did not fail takes back, & an
                                     attempt whose record cannot be opened, which is refused. From v5.1.5, a trade asked again
                                     with its number, & a pass for an upload, each request's $_FILES & start made up. From
                                     v5.1.7, a pass given before its account is disabled or takes a new password,
                                     which signs nothing in, & a pass that keeps the keys its sign in keeps, which open with the pass
                                     alone once the page's key is spent, & a pass whose keys did not wrap or were changed, & the
                                     limit on attempts for the password a signed in page gives again, as for signing in, & how
                                     long a wrong password takes to refuse, by the work each check does, with a PHP that has
                                     Argon2id & as one without it, & by the clock.
  test_administration-cli.php        What the Engine gives an administrator's page, from v5.1.7, through the Authentication Core's
                                     own functions against accounts it makes: the four account actions & SignInAccount, the password
                                     a page gives again for keys & for administration, refused for a user before it is checked or
                                     counted, counted & limited for an administrator, each change & each refusal, a record made an
                                     administrator's between two looks, one that cannot be opened or written, every account described
                                     & nothing more of one, 1000 at most, --account's disable & enable ending sign ins, the newest
                                     warnings & errors read back out of logfiles it writes, links, a FIFO & a file with two names
                                     among them, & the policy that keeps every page out of a frame of another site, beside its opener
                                     policy, & the appearance a user's own page keeps in their account, with its key alone, each
                                     choice it may send, & a record that cannot be read or written. An account the Authentication
                                     Manager removes takes its folder & what is kept about its workflow with it.
  test_apps-cli.php                  The App Core, from v5.1.7, against apps it writes: what may name an app's file, the allowlist,
                                     what a folder may hold & every way it may not, the manifest & every way it is refused, an app
                                     refused once a request with a warning, what a page is told of each app, the app a request names,
                                     every status, header & body a browser is sent for an app's file, through stand-ins for header()
                                     & the rest, the policy the page that frames an app is sent, & what -v reports.
  test_limits-cli.php                The limits a command runs under, from v5.0.0: a command a user scope holds, run for real
                                     through a stand-in systemd-run, & the time limit, whether sandboxCommand() built a
                                     sandbox & what sandboxWasBuilt() keeps, the LibreOffice module's command with & without
                                     one, the OCR page split refused, Identify's watchdog leaving nothing running, & the three
                                     sweeps --File Deletion Age Threshold-- decides, which sweep nothing at 0.
  test_pipeline_output-cli.php       What the LaTeX & OCR pipelines take from a converter & hand on, from v5.1.7, with a stand-in for
                                     each converter writing what it would: the PDF TeX writes, the line its log says it stopped at &
                                     a second pass, with the user's folder on the conversion's filesystem & on another, the pages of
                                     a scanned PDF by each OCR method, in the order of their numbers, a PDF that holds its text & a
                                     selection of both, Purple_Team NCR-0040, the name a scan's text is given, & the copy the shared
                                     LibreOffice module reads.
  test_outputs-cli.php               How the OCR & LaTeX pipelines take what their tools leave, & the pages of a PDF OCR & Image
                                     hand over, from v5.1.7: a scan by each method, eleven pages in order, two scans in one request,
                                     a second scan of one name, a PDF that holds its text, a page or a count that does not come, the
                                     most pages & the time a scan may take, & what each step takes, with the user's folder on the
                                     same filesystem & on another, what has the name a typeset PDF is given, how the pages of a gif
                                     are kept apart & given room for the largest, & a picture ImageMagick could not finish, as the
                                     Image, Trace & Identify pipelines take it. It holds a webp to the policy, the pages & the room
                                     it is made with, & the two policies Image carries to each other. Its tools are made up, & write
                                     what pdftotext, PDFInfo, ImageMagick, Tesseract & XeLaTeX do.
  test_session_files-cli.php         What the pipelines & a workflow's scan read & write by a name they know beforehand, from
                                     v5.1.7: a file placed, a scan's logs & report, an OpenSCAD source, the folder it is rendered in
                                     & whose accounts its render is shown, the JSON one data tool leaves for the next, the names
                                     data, a model, a gltf's buffer, a workflow's report, Identify's report & a file the core places
                                     are given, on one filesystem & on two, a file an archive holds under two names, a stream's
                                     playlist & what was fetched for it, & what the PDF, Metadata, Preview & Archive pipelines copy
                                     for a tool to read, each with something else at its name. It runs each of the eight pipelines
                                     given a folder of their own from end to end, & looks where that is. It makes each kind of
                                     bootable image, with boot files it writes where the tree ships none, has mkisofs & isohybrid
                                     fail part way, & asks for a UEFI one with no loader to start from. Its launcher & its tools are
                                     made up.
  test_pdf_pages-cli.php             Every page of a PDF, from v5.1.7, inside contained-install.sh: the application installed & served,
                                     sent scans of 3, 11, 127, 128 & 130 pages & two of one name, & asked for their text & for
                                     pictures of them, with the ImageMagick, Ghostscript, PDFInfo & Tesseract this machine has. A gif
                                     & a webp of a PDF whose pages are ink alone, of three sizes, are read as a viewer shows them. It
                                     says which ImageMagick ran, & fails on 7.1.2-36 with a pipeline that reads a PDF whole. Purple_Team
                                     HOLD-0009. It is run from the Example's assembly, because the Starter converts nothing.
  test_folders-cli.php               The folders a request is served from & works in, & what a sandbox's scratch folders may hold, from
                                     v5.1.7, inside contained-install.sh: the rules a web server is given, asked of an Apache of the
                                     suite's own where one is installed, a session's folders & the tally of what it fetched, a tool
                                     writing more than its conversion is allowed, with this machine's bubblewrap & with an older one,
                                     & where a workflow's status & job are kept, how each is written, let go & swept, & how one is stopped.
  test_update-cli.php                What an update keeps of an administrator's settings, resets & drops, from v5.1.7, against
                                     configuration files it writes, with a setting of each shape, each merged file read by PHP
                                     itself, & the Engine's own template. Purple_Team NCR-0043.
  test_listener-cli.php              The listener, from v5.1.7, inside contained-install.sh: the application installed & its listener
                                     started as an administrator would, each manager held up in turn while a job asks for a budget,
                                     with --Require Resource Awareness-- off & on, Purple_Team NCR-0037, & -k stopping it. It gives
                                     the installation it makes the poll interval its last held row rests on, whatever the tree's own
                                     config.php says. It is run from the Example's assembly, because the Starter hands its work
                                     downward & opens no listener.

The library, both runners, test_events-cli.php & test_kernel-cli.php were HRProtect's, from its v0.0.7. test_events_load-cli.php
is HRProtect's suite of that name for the Engine's copy of its functions. The rest are the Engine's own, from v4.3.1.
test_install-cli.php is from v4.3.2. So are test_schedule-cli.php, the Engine's half of HRProtect's suite of that name, &
test_quarantine-cli.php, HRProtect's suite of that name with a section of the Engine's own. test_starter-cli.php is the
Engine's own, from v4.3.2. test_identity-cli.php is the Engine's own, from v4.3.3. test_depends-cli.php &
test_contract-cli.php are the Engine's own, from v4.3.4. test_pages-cli.php & test_storage-cli.php are the Engine's own, from
v5.0.0, HRCloud3's suites for the Page & Storage Cores, & no example of the kit carries either core yet. test_limits-cli.php is
the Engine's own, from v5.0.0. test_approvals-cli.php is the Engine's own, from v5.1.0. So is test_gate-cli.php, written for
the Gate Core from the parts of HRConvert2's own gate suite that need none of its gate programs. test_encryption-cli.php &
test_userkeys-cli.php are the Engine's own, from v5.1.0, HRCloud3's suites for the Encryption Core & for each user's own key.
test_gate_programs-cli.php is the Engine's own, from v5.1.6, for the gate programs canon took from HRConvert2 v4.4.8. Its OBJ
part holds the program to what parts 3.20 & 3.21 of HRConvert2's hrconvert2-test-e2e.py show through Blender, without Blender.
test_sandbox_root-cli.php is the Engine's own, from v5.1.6, for Change 16 of HRProtect v1.0.0. It holds what part 25 of HRProtect's
hrprotect-e2e.sh holds, without an installation.
test_administration-cli.php is the Engine's own, from v5.1.7, for what HRCloud3 v1.1.2 & v1.1.3 changed the Engine to give
an administrator's page & a user's. test_apps-cli.php is the Engine's own, from v5.1.7, for the App Core canon took from HRCloud3
v1.1.4. test_pipeline_output-cli.php, test_pdf_pages-cli.php, test_folders-cli.php, test_update-cli.php & test_listener-cli.php are the
Engine's own, from v5.1.7. The last is the first suite that starts a listener. test_outputs-cli.php & test_session_files-cli.php are
HRConvert2's, from its v4.4.9, taken with the pipelines they test.


WHAT HAS BEEN RUN.

Each has been run from the root of the Example, assembled from the v5.1.7 kit at candidate 13, inside contained.sh, with PHP 8.3.6.

  test_events-cli.php                440 checks, every one passed. From v5.1.7 Part 15 passes over an empty line, as the Event Core's
                                     reader does. Until then it failed one run in four of candidate 5, where the writer that made the
                                     day's file wrote a line break before its event.
  test_events_load-cli.php           27 checks, every one passed. Four planted faults in engine.php, each failed it.
  test_events_engine-cli.php         17 checks, every one passed.
  test_kernel-cli.php                170 checks, every one passed. 172 with the v4.3.0 kit named as the earlier Engine.
                                     From v5.1.7, 197 from the Example's assembly & 191 from the Starter's, whose tree holds no
                                     convertCore.php. Eleven planted faults, ten in the kernel & one in the Example's, each failed
                                     it. With candidate 8 named 9 failed, & with candidate 11 named 9.
  test_kernel_without_engine-cli.php 11 checks, every one passed. Two planted faults in the kernel, each failed it.
  test_install-cli.php               69 checks, every one passed. Five planted faults in the Setup Core, each failed it. From
                                     v5.1.0 two more, a retired path looked for, & a name that only begins like one left out,
                                     each failed it. From v5.1.2, 72, & two planted faults in Part 17, edge fetching master &
                                     a tag that lost its v, each failed it.
  test_schedule-cli.php              201 checks, every one passed. Four planted faults in the timer functions, each failed it.
                                     From v5.1.0 four more, a last run of n/a kept, a result longer than systemd writes kept, a
                                     status of four digits kept, & the service asked under the timer's name, each failed it.
  test_quarantine-cli.php            176 checks, every one passed. Four planted faults in the pipeline, each failed it. Three
                                     survived HRProtect's checks, & its section 21 holds what kills each.
  test_starter-cli.php               36 checks, every one passed, from the Starter's assembly inside contained-install.sh.
                                     Three planted faults, two in the Engine & one in the Starter, each failed it. Five more
                                     in strict contract mode, from v4.3.4, each failed it. Its first run at v5.0.1 found
                                     ScanCore v2.0.0's files writable by root's group, as GitHub's tarball of the tag holds
                                     them, & root refused the copy with 28008 until each was given the mode the rest have.
                                     From v5.1.0 three more, a bootstrap script that is not shipped refused, or counted as a
                                     pin that failed, & --check-depends said to be --pipeline's, each failed it. From v5.1.2
                                     two more, an Engine pin & an application pin each left behind, each failed it.
                                     From v5.1.7, 41, & with --pipeline asking whether a pipeline loaded before it reads the option,
                                     1 failed it, the check of an option it does not know.
  test_identity-cli.php              50 checks, every one passed, from the Example's assembly & from the Starter's. Twenty
                                     planted faults in the kernel, engine.php & the Setup, Dependency & Environment Cores, each
                                     failed it. Its Part 9, repeated by hand on v4.3.2, found root without posix running a tree
                                     another account could change.
  test_depends-cli.php               97 checks, every one passed, from the Example's assembly, & 94 from the Starter's, which
                                     ships no ScanCore. Twenty six planted faults in the Dependency Core, both halves of the
                                     manifest, six pipelines & engine.php, each failed it. Its first run found the Document
                                     pipeline running xpstopdf, which nothing declared. From v5.0.0 two more, the ScanCore
                                     pipeline & the manifest each looking where ScanCore was, each failed it, & its first run
                                     at v5.0.0 found Identify starting its command with exec, which the Shell's entry did not
                                     name among its builtins. From v5.0.1 four more, ScanCore's pipeline leaving out Git &
                                     then Curl, the manifest losing PHP Zlib, & the suite not knowing runShellCommand(), each
                                     failed it. The last is how ScanCore v2.0.0 first failed it. From v5.1.0 HRConvert2 ran it
                                     from its own root, & thirty planted faults in the Dependency Core, the Engine's half & what
                                     an install of a subsystem covers each failed it, one of them a list of missing programs
                                     named as before. Its first run there found the Dependency Core running apt-cache, which the
                                     Engine's half did not declare. From v5.1.7, 99 from the Example's assembly & 96 from the
                                     Starter's, & with candidate 7's Dependency Core put back, part 12's first check failed it.
  test_contract-cli.php              34 checks, every one passed, from the Example's assembly & from the Starter's. Nineteen
                                     planted faults, ten in engine.php & nine in the two code checkers, each failed it.
  test_pages-cli.php                 54 checks, every one passed, from the Example's assembly & from the Starter's. From
                                     v5.1.7, 67 from each.
  test_storage-cli.php               237 checks, every one passed, from the Example's assembly & from the Starter's. One
                                     planted fault, the trash lifetime's warning naming HRCloud3's label again, failed it.
                                     From v5.1.7, 255 from each.
  test_limits-cli.php                31 checks, every one passed, from the Example's assembly & from the Starter's. Fifteen
                                     planted faults in engine.php, the Resource Manager, the LibreOffice module & the OCR &
                                     Identify pipelines, each failed it. The first, a user scope's variables written after
                                     timeout, is the fault HRConvert2's copy carries, & it failed with 127.
                                     From v5.1.7, 41 from the Example's assembly & 38 from the Starter's, whose tree holds no
                                     profiles of the Example's. With LibreOffice's refusal of a command no sandbox was built for
                                     taken out, with v5.1.6's attempt loop put back in the Audio pipeline, with RequireSandbox taken
                                     out of the Example's imagemagick profile, with OCR running a command the sandbox refused & with
                                     its page split going on though it was refused, each failed it.
  test_approvals-cli.php             102 checks, every one passed, from the Example's assembly & from the Starter's, with
                                     Python 3.13 running the approvals tool. HRConvert2 ran it from its own root, & thirty seven
                                     planted faults, in the Dependency Core, the Pipeline Core, engine.php & the approvals tool,
                                     each failed it, three of them the tool's. A short year read as a date survived its first
                                     run, because no date it tried was short, & one now is. -v, read by eye, showed a name as
                                     long as its column run into what followed it, & the suite holds that too. Its check 3.4
                                     reads the approvals tool's own plan of each record, because the Starter's records hold
                                     sections its manifest does not plan, which --check is not asked about, & a --check that
                                     said nothing of one record failed it. From v5.1.0 two more, a refresh & a --readme each
                                     writing over what the manifest does not hold, each failed it.
  test_gate-cli.php                  149 checks, every one passed, from the Example's assembly & from the Starter's.
                                     HRConvert2 ran it from its own root, & sixteen planted faults, ten in the Gate Core & six in
                                     the Pipeline Core, each failed it. They are the faults of those two files HRConvert2's own
                                     gate suite was held to.
  test_encryption-cli.php            94 checks, every one passed, from the Example's assembly & from the Starter's. From
                                     v5.1.7, 115 from each.
  test_userkeys-cli.php              60 checks, every one passed, from the Example's assembly & from the Starter's. From
                                     v5.1.1, 65 from the Example's, & three planted faults in its two new parts each failed it.
                                     From v5.1.2, 65 from the Starter's as well. From v5.1.5, 83 from each, & five planted
                                     faults in Parts 13 & 14 each failed it. From v5.1.7, 85 from each in HRConvert2 v4.4.8's
                                     run. A pass path that ignores the account's Generation failed it once, & one that ignores
                                     whether the account is disabled as well failed it twice, each in Part 14's two new checks
                                     alone. v5.1.5's 83 checks passed with either. In canon's, 103 from each, with HRCloud3
                                     v1.1.5's Parts 15 & 16 & canon's Part 17, & with the Generation left alone in the password
                                     branch of changeAccountByAdministrator(), NCR-0014's check failed it. Five planted faults
                                     in how a password is hashed & checked each failed it.
  test_gate_programs-cli.php         45 checks, every one passed, from the Example's assembly & from the Starter's.
                                     HRConvert2's faults F34 & F35, planted in obj.php, failed it with 11 & 4 checks, the
                                     OBJ's own name kept, & only a space or a tab taken after mtllib. From v5.1.7, 44 from
                                     each, with the Model pipeline's six inputs, & every program opened directly.
  test_administration-cli.php        61 checks, every one passed, from the Example's assembly & from the Starter's, v5.1.7. One
                                     planted fault in the Authentication Manager failed it.
  test_apps-cli.php                  80 checks, every one passed, from the Example's assembly & from the Starter's, v5.1.7,
                                     each with a Notes the suite writes, because neither carries one.
  test_sandbox_root-cli.php          8 checks, every one passed, from the Example's assembly & from the Starter's, inside
                                     contained-install.sh. With the flag taken out of sandboxCommand(), as HRProtect's
                                     F100-17 takes it, 2 failed, 1.1 & 1.2, the tool's open let through, & nothing written.
  test_pipeline_output-cli.php       36 checks, every one passed, from the Example's assembly & from the Starter's, v5.1.7.
                                     With candidate 6's LaTeX pipeline put back 4 failed, & with its shared LibreOffice module 2.
                                     With a PDF TeX left taken whatever it is 2 failed, with one page counted of every scan 16, with
                                     no line's end after a page's text 15, with a page that could not be read passed over 2, & with
                                     a scan's text renamed, or copied by copy(), into its place 2.
  test_outputs-cli.php               126 checks, every one passed, from the Example's assembly, & 120 from the Starter's, whose tree
                                     holds no convertCore.php, v5.1.7. With candidate 8 named 56 failed, two scans in one request
                                     & a second scan of one name among them, & with candidate 12 named 16. A picture of a PDF
                                     handed over whatever ImageMagick held of it, one handed over however it ended, & a selection
                                     read in one folder, each planted, failed it, & so did HRConvert2's F50 to F64, F74 to F77,
                                     F86, F94 to F96, F105, F114 & F127 to F133.
  test_session_files-cli.php         198 checks, every one passed, from the Example's assembly, v5.1.7. From the Starter's it stops
                                     & says why, because that tree holds no convertCore.php. With candidate 8 named 123 failed &
                                     with candidate 12 named 26. HRConvert2's F66 to F73, F82 to F85, F87 to F93, F98 to F104,
                                     F107, F109 to F113, F115 to F118, F120 to F125 & F134 each failed it.
  test_pdf_pages-cli.php             19 checks, every one passed, from the Example's assembly inside contained-install.sh, in three
                                     minutes, with ImageMagick 7.1.2-38, again with 7.1.2-36, & on a clean Ubuntu 24.04 where the
                                     Example's own --setup --install-depends had put each tool, & 1 from the Starter's, v5.1.7.
                                     On candidate 8 with the 7.1.2-36 it builds 17 failed. Three planted faults in how the
                                     pages of a gif & a webp are kept apart & given room each failed 2.
  test_folders-cli.php               77 checks, every one passed, from the Example's assembly & from the Starter's, inside
                                     contained-install.sh, with Ubuntu's Apache there, v5.1.7. With candidate 8 named 46 failed &
                                     with candidate 11 named 9. Thirteen planted faults, in the Engine, the Setup Core & the
                                     Workflow Core, each failed it, & so did HRConvert2's F79, F80, F137 & F139.
  test_update-cli.php                20 checks, every one passed, from the Example's assembly & from the Starter's, v5.1.7. With
                                     candidate 8 named 13 failed. A dropped setting that is not named, & HRConvert2's F81, an
                                     array put back to its default & not named, each failed it.
  test_listener-cli.php              15 checks, every one passed, from the Example's assembly inside contained-install.sh, in
                                     38 seconds, & 1 from the Starter's, v5.1.7. With v5.1.6's Core Manager put back 2 failed,
                                     the Resource Manager held up, & with its Request Manager 4, the Core Manager held up & a
                                     silent connection to it, each job refused in 4 seconds, as NCR-0037's table has it.

ScanCore's own scancore-check-cli.php & scancore-test-cli.php have been run from its folder in the Example's assembly,
inside contained.sh, from v5.0.1. Every check passed, & all 98 cases. With /tmp writable by root alone, as contained.sh left it
until v5.0.1, the test could not make its scratch folder & stopped.

Run anywhere but inside contained.sh, each stops before it runs anything, & says why.


WHAT IS NOT CHECKED.

Nothing here has run under a systemd that is running, & no unit has been loaded, enabled or started by one.
Nothing here reaches a network. A test that would need one is a test this folder does not hold.
Nothing here has been run on a machine that matters.
