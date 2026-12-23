# Bringing back the Model pipeline with MeshLab

This is the Model pipeline HRProprietary v5.1.6 shipped in the library, version v5.1.6, kept whole. It converted 3D models with the distribution's Assimp, which carried every importer Assimp has, & with MeshLab, through meshlabserver under Xvfb or through PyMeshLab where `--Use PyMeshLab Python Bindings--` said so. v5.1.7 retired it, because the Owner did not renew MeshLab or PyMeshLab, Purple_Team MN-0003, & their approvals end on 01/01/2027. The Model pipeline of v5.1.7 is HRConvert2 v4.4.8's, with trimesh in MeshLab's place.

**Bringing it back runs dependencies that hold no current approval.** Read `../README.md` first.

## What it did that v5.1.7 does not

- It read obj, stl, ply, dae, fbx, 3ds, blend, gltf, glb, x3d, off, lwo, ms3d, ac, b3d, q3d, irr, md2, md3, md5mesh, smd, ase, dxf, raw, 3mf, x & ctm, & wrote obj, stl, ply, dae, fbx, gltf, glb, x3d, off, 3ds, assbin, json, 3mf, x, ctm, dxf & wrl.
- v5.1.7's Model pipeline reads obj, fbx, gltf & glb with the Example's own build of Assimp, & stl, ply & off with trimesh. Its ModelBlender pipeline reads & writes several of the rest through Blender.

## What it last ran on

- HRProprietary v5.1.6, with the Engine v5.1.6, the kit's Example at its manifest v5.0.1, & the gate programs of v5.1.6, which v5.1.7 keeps in `Resources/Pipelines/Gates`.
- The distribution's Assimp, `assimp-utils`, & MeshLab's `meshlabserver` 2020.09 or later under `xvfb-run`, or PyMeshLab, installed by pip, with Python 3.14, pip & NumPy, which v5.1.7 keeps for trimesh.
- Its record, `DEPENDENCY_APPROVALS.txt`, & its `README.md` are v5.1.6's.

## Bringing it back, on an installation of v5.1.7

It replaces the Model pipeline of v5.1.7. Both are named Model & both define `convertModels()`, so only one may be in place. Every step is a root's.

1. Move `Resources/Pipelines/Model` out of `Resources/Pipelines`, & keep it to put back.
2. Copy this folder to `Resources/Pipelines/Model`, & take `.parked` off `pipeline.php.parked` & `pipelineConfig.php.parked`.
3. In `Resources/Contract/app-engine-config.php`, pin it at its own version: `'Model' => 'v5.1.6',`.
4. In `Resources/Contract/depends.php`, put the three entries below into the 3D Models section, as they were. The entries of v5.1.7 may stay, & nothing will ask for trimesh.
5. In `convertCore.php`, put the meshlab profile below into the sandbox profiles, the UsePyMeshLab row below into the settings model, & -v's four lines below in place of the lines that ask after trimesh.
6. In `config.php`, put the setting below back, & the formats above back into `--Supported Model Formats--` & `--Supported Model Input Formats--`.
7. Run `sudo php convertCore.php --setup --install-depends --subsystem="3D Models"`, then `sudo php convertCore.php -fp`.

To undo it, put the v5.1.7 folder back in place of this one, & `'Model' => 'v5.1.7',` back in the pin.

## The three manifest entries, as v5.1.6 held them

```php
  // / PyMeshLab publishes wheels & no source distribution. Its wheels for Python 3.14 need glibc 2.35
  // / or newer, which means Ubuntu 22.04, Debian 12 or later. On an older host pip finds nothing it
  // / can install & this entry fails. The Model pipeline then falls back to the MeshLab binary.
  array('Name' => 'PyMeshLab', 'Binary' => '', 'Type' => 'source', 'Package' => '',
    // / It is installed with pip, as a wheel.
    // / PyMeshLab 2025.07 publishes native arm64 linux wheels, so a Raspberry Pi & a NAS get the same PyMeshLab a desktop does, from the same command.
    // / The wheel places its own Qt libraries where python looks for them, so none of the QT_PLUGIN_PATH & LD_LIBRARY_PATH handling a bundle needs applies to it.
    // / A bundled copy still works, because resolvePyMeshLabInterpreter tries an installed one first & falls back to Resources/PyMeshLab.
    // / libGL.so.1 is required at runtime & is not in the wheel, so a slim container needs libgl1, or the import fails with a message that names a library rather than a cause.
    'BuildCommand' => 'python3.14 -m pip install --prefer-binary --upgrade pymeshlab',
  // / The probe names the bundled shared objects on the loader path, because the compiled module links libraries inside the bundle that the loader has no reason to look for.
  // / Without this the module is found & then fails to load, which reports as absent.
  // / A prefix works here because this command is run through a shell, & would not work inside the sandbox, where bwrap execs without one.
  // / Qt is given a platform plugin & rendering is forced through Mesa software, because Qt refuses to start without a platform plugin.
  // / The meshlab sandbox profile sets the same three variables & records the reasons, & this probe runs unsandboxed, so it sets them as a prefix.
  // / Three things must be true before this import works, & PyMeshLab reports each as ImportError: initialization failed, which names none of them.
  // / An interpreter matching the cpython tag on the bundled object must be installed.
  // / NumPy must be installed against that interpreter, because PyMeshLab imports it first.
  // / Qt must be told where its platform plugin is, because the bundle's plugins directory holds MeshLab's filters rather than Qt's.
  // / Import pmeshlab directly to see the exception that was actually raised.
  // / QT_PLUGIN_PATH points Qt at the plugins beside the bundled Qt5 libraries, & QT_QPA_PLATFORM names which plugin to load.
  // /
  // / The platforms directory in the bundle was added by hand, because no PyMeshLab wheel ships a Qt platform plugin.
  // / It was copied from /usr/lib/x86_64-linux-gnu/qt5/plugins/platforms, & a bundle refresh drops it again.
  // / Copy the directory back after replacing the bundle, or PyMeshLab reports absent with the message above.
  // /
  // / The plugin & the bundled libQt5Core must be the same Qt minor version, & Qt refuses a plugin built against another & says so.
  // / Run the probe with QT_DEBUG_PLUGINS=1 to see every path searched & every rejection.
    'MinimumVersion' => '', 'VersionCommand' => 'QT_QPA_PLATFORM=offscreen QT_PLUGIN_PATH='.$InstLoc.DIRECTORY_SEPARATOR.'Resources'.DIRECTORY_SEPARATOR.'PyMeshLab'.DIRECTORY_SEPARATOR.'pymeshlab'.DIRECTORY_SEPARATOR.'lib'.DIRECTORY_SEPARATOR.'plugins'.' LIBGL_ALWAYS_SOFTWARE=1 __EGL_VENDOR_LIBRARY_FILENAMES=/usr/share/glvnd/egl_vendor.d/50_mesa.json LD_LIBRARY_PATH='.$InstLoc.DIRECTORY_SEPARATOR.'Resources'.DIRECTORY_SEPARATOR.'PyMeshLab'.DIRECTORY_SEPARATOR.'pymeshlab'.DIRECTORY_SEPARATOR.'lib'.' python3.14 -c "import sys; sys.path.insert(0, \''.$InstLoc.DIRECTORY_SEPARATOR.'Resources'.DIRECTORY_SEPARATOR.'PyMeshLab\'); import pymeshlab; print(\'bundled\')"', 'VersionPattern' => '',
    'Required' => FALSE, 'Subsystem' => '3D Models', 'Requires' => array('Assimp', 'Python 3.14', 'pip 3.14', 'NumPy 3.14'),
    'License' => 'GPL-3.0', 'Source' => 'Bundled at Resources/PyMeshLab', 'Purpose' => 'Repairs & simplifies meshes. Replaces MeshLab. Ships with HRConvert2.'),
  // / meshlabserver is a Qt program & aborts where there is no display, which is every web request & every listener, so its version is asked through Qt's offscreen platform.
  array('Name' => 'MeshLab', 'Binary' => 'meshlabserver', 'Type' => 'apt', 'Package' => 'meshlab',
    'MinimumVersion' => '2020.09', 'VersionCommand' => 'QT_QPA_PLATFORM=offscreen meshlabserver --version', 'VersionPattern' => '/(\d+\.\d+)/',
    'Required' => FALSE, 'Subsystem' => '3D Models', 'Requires' => array('Assimp'),
    'License' => 'GPL-3.0', 'Source' => 'https://www.meshlab.net', 'Purpose' => 'Mesh processing. Only needed when PyMeshLab is disabled.'),
  // / meshlabserver needs an OpenGL context even to convert a format, so the Model pipeline runs it under xvfb-run, from v4.3.4 on the record.
  // / It is manual until it is approved, because the package brings an X server & is not one to install without that decision.
  array('Name' => 'Xvfb', 'Binary' => 'xvfb-run', 'Type' => 'manual', 'Package' => 'xvfb',
    'MinimumVersion' => '', 'VersionCommand' => '', 'VersionPattern' => '',
    'Required' => FALSE, 'Subsystem' => '3D Models', 'Requires' => array(),
    'License' => 'MIT', 'Source' => 'https://gitlab.freedesktop.org/xorg/xserver', 'Purpose' => 'Gives MeshLab the display it needs to start, inside the sandbox & without a network.'),
```

## The meshlab profile, as v5.1.6 held it

```php
    // / This profile is the most complicated one here & every line of it was earned.
    // / meshlabserver links Qt & initializes GLEW whatever it has been asked to do, so a
    // / format conversion that renders nothing still requires an OpenGL context.
    // / The offscreen platform plugin starts Qt & supplies no GL, so an X server is needed.
    // / Xvfb will only create /tmp/.X11-unix as root & then checks that it is root owned,
    // / which is what MapToRoot & the Tmpfs below are for.
    // / The vendor file keeps glvnd away from a GPU driver that crashes while enumerating
    // / devices this namespace deliberately does not expose.
    // / Assimp, which runs under this profile too, reads a glTF's buffer from a path the glTF names & writes it into the model it makes.
    'meshlab' => array(
      'OperationType' => 'Model',
      'RequireSandbox' => TRUE,
      'ReadOnlyPaths' => array('/usr/share/meshlab', '/usr/share/pymeshlab'),
      'Tmpfs' => array('/tmp/.X11-unix'),
      'MapToRoot' => TRUE,
      'Environment' => array(
        'LIBGL_ALWAYS_SOFTWARE' => '1',
        'GALLIUM_DRIVER' => 'llvmpipe',
        '__EGL_VENDOR_LIBRARY_FILENAMES' => '/usr/share/glvnd/egl_vendor.d/50_mesa.json'),
      'Reason' => 'An X server inside the namespace, rendering in software, with no GPU driver loaded.'),
```

## The setting, as v5.1.6 held it

```php
// /  --Use PyMeshLab Python Bindings--
// /   MeshLab replaced its legacy server application with a Python library package.
// /   Enabling this toggle forces the core to pass geometry repairs to a local Python script.
// /   This bypasses the need for an active X11 virtual frame display buffer on your host.
// /   When enabled, it completely bypasses the legacy binary year-month version validation check.
// /   When disabled, standard Meshlab is used instead.
// /   Requires 'python3' and the 'pymeshlab' package to be manually installed via pip on the server.
// /   True runs the modern Python script route, False defaults to the standard meshlabserver binary.
// /   Default is TRUE.
$UsePyMeshLab = TRUE;
      'UsePyMeshLab' => array('Type' => 'bool', 'Depends' => '', 'Description' => 'Use PyMeshLab Python Bindings'),
```

## What -v asked, as v5.1.6 asked it

```php
  $meshlabBinary = toolPath('MeshLab');
  $modelsAreValid = ($assimpBinary !== FALSE && ($UsePyMeshLab or $meshlabBinary !== FALSE));
    'Meshlab, models' => array($meshlabBinary !== FALSE, toolRequirement('MeshLab'), FALSE),
  $ReportSections['DependencyNotes'][] = array('Label' => 'PyMeshLab, models', 'Text' => ($UsePyMeshLab ? 'enabled, Meshlab not required' : 'disabled, Meshlab required'), 'Failed' => FALSE);
```
