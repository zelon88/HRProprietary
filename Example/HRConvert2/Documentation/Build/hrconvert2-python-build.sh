#!/bin/bash
# / -----------------------------------------------------------------------------------
# / Copyright Information ...
# / HRConvert2, Copyright on 9/8/2026 by Justin Grimes, www.github.com/zelon88
# /
# / License Information ...
# / This project is protected by the GNU GPLv3 Open-Source license.
# / https://www.gnu.org/licenses/gpl-3.0.html
# /
# / File Information ...
# / v5.1.7.
# / Builds a versioned CPython & installs it beside the system one.
# /
# / It lives here rather than inside depends.php because FFMPEG & ImageMagick already build
# / this way & Python was the only source dependency carrying its build inline. Eight
# / hundred characters of shell inside a quoted php string cannot be read, tested or run on
# / its own, & this can.
# /
# / The manifest declares no version source from v5.1.7, so the Dependency Core sets no DEPENDENCY_VERSION, & the
# / pin below is built. A DEPENDENCY_VERSION other than the pin is refused.
# / Running this by hand with nothing set builds the pin below, so the script works
# / outside the application as well as inside it.
# /
# / Usage:
# /   bash hrconvert2-python-build.sh
# / -----------------------------------------------------------------------------------

set -e

# / -----------------------------------------------------------------------------------
# / The version to build, & the line it must stay inside.
# / A compiled extension loads under ONE python minor version & under no other, so a build
# / that wandered to 3.15 would leave every compiled module in this application unloadable
# / while reporting a successful install.
# / The guard is here as well as in the manifest because this script can be run by hand.
PYTHON_LINE='3.14'
# / THE VERSION IS PINNED, & SO IS THE SHA-256 OF ITS SOURCE, from v5.1.7, by the Owner's word. python.org publishes the hash
# / on the release's page. Until v5.1.7 the newest 3.14 on the day of the install was built, & its tarball was checked by nothing.
# / A pin moved to a new release names its version & its hash here, & the manifest's MinimumVersion with them.
PYTHON_PIN='3.14.11'
PYTHON_SHA256='f5ef0f2eee3292c1f4bc08318f5325fa1fbb050d1f1182ec44f261492281a1c4'
PYTHON_VERSION="${DEPENDENCY_VERSION:-$PYTHON_PIN}"

if [ "$PYTHON_VERSION" != "$PYTHON_PIN" ]; then
  echo "Refusing to build $PYTHON_VERSION. This application builds Python $PYTHON_PIN, the release whose source it pins by its SHA-256."
  exit 1
fi

case "$PYTHON_VERSION" in
  "$PYTHON_LINE".*) ;;
  *)
    echo "Refusing to build $PYTHON_VERSION. This application builds the $PYTHON_LINE line only."
    echo "A compiled extension loads under one python minor version & under no other."
    exit 1 ;;
esac

echo "Building Python $PYTHON_VERSION."
# / -----------------------------------------------------------------------------------


# / -----------------------------------------------------------------------------------
# / What CPython needs to build with every module this application uses.
# / A missing header does not fail the build. It silently produces an interpreter without
# / that module, & the failure arrives later as an ImportError naming ssl or lzma rather
# / than naming a missing package here.
DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
  build-essential wget libssl-dev zlib1g-dev libbz2-dev libreadline-dev \
  libsqlite3-dev libffi-dev liblzma-dev
# / -----------------------------------------------------------------------------------


# / -----------------------------------------------------------------------------------
# / Fetch, build & install.
# /
# / make altinstall is the whole reason this is safe & it is not optional.
# / A plain make install would overwrite /usr/bin/python3 & break the package manager,
# / which on a Debian host breaks apt itself.
# / altinstall writes python3.14 & leaves every unversioned name exactly as it was.
# /
# / --enable-shared builds libpython so a compiled module can link against it.
# / ldconfig then tells the loader about /usr/local/lib, which the sandbox reads from
# / /etc/ld.so.cache rather than searching for itself.
# /
# / IT BUILDS IN A FOLDER OF ITS OWN, made new under /var/tmp or TMPDIR, that only root can
# / open & that is removed however the build ends. Until v4.0.6 it unpacked into whatever
# / folder it was started in, & left the source there when the build failed.
WORK="$(mktemp -d "${TMPDIR:-/var/tmp}/hrconvert2-python.XXXXXXXX")"
trap 'rm -rf "$WORK"' EXIT
cd "$WORK"
wget -q "https://www.python.org/ftp/python/$PYTHON_VERSION/Python-$PYTHON_VERSION.tgz"
# / Nothing is unpacked or built from a tarball that is not the one pinned.
if ! printf '%s  %s\n' "$PYTHON_SHA256" "Python-$PYTHON_VERSION.tgz" | sha256sum -c --quiet -; then
  echo "Refusing to build Python $PYTHON_VERSION, because its source is not the tarball whose SHA-256 this script pins."
  exit 1
fi
tar -xf "Python-$PYTHON_VERSION.tgz"
cd "Python-$PYTHON_VERSION"
./configure --enable-shared --prefix=/usr/local
make -j"$(nproc)"
make altinstall
ldconfig

echo "Python $PYTHON_VERSION installed as python${PYTHON_LINE}."
# / -----------------------------------------------------------------------------------
