#!/bin/bash
# HRDyno v5.1.8. Installs HRDyno in memory, from the kit it is in, & opens a shell where it is installed.
#
#   sudo bash Example/HRDyno/hrdyno-start.sh [--page] [--persist[=/path/to/a/new/folder]] [--test[=NAME] | COMMAND [ARGUMENT ...]]
#
# Run it from the root of the kit. Inside contained-install.sh it assembles HRDyno, copies it to where a web server would serve it, & runs
# --config --repair & -fp there, as an administrator would. Then it runs the command in the installation, or a shell where none is named, & exits
# with its status. In there whatever is written is memory, nothing this machine has can be written, & there is no network. All of it is
# forgotten as the command ends.
#
# --page shows what -v prints as a page, to a browser on this machine, for as long as the command runs. hrdyno-page-cli.php shows it, out here.
# The report is handed out to it through a pipe of its own, & the command begins once the page is there.
#
# --test runs hrdyno-tests.sh in place of a command, which runs every test the kit holds, or the one named, & exits with 1 where one failed.
# With --page the page has a button for each & shows how each went, & where none is named nothing runs until one is pressed. The name of a test
# is all a button hands in, through a second pipe. What it starts runs in there, so it can write nothing on this machine either.
#
# --persist keeps what was in memory, so HRDyno itself can be inspected. As the command ends, or where HRDyno could not be installed, everything
# in /DATA & /var/www/html is copied into the folder named, each file at its own path beneath it, with its owner & its mode. Where no folder is
# named it is the kit's name with -kept after it. It must not exist yet, so nothing that was there is ever written over.
# Nothing inside can write there either. It hands an archive out through one pipe, & this script, outside, unpacks it. A run that is killed
# keeps nothing.
#
# It needs PHP & what contained-install.sh needs, & says so & runs nothing where one is missing.
# It removes nothing. It holds no rm, rmdir, unlink or mv.

set -u

runner=Documentation/Build/Tests/contained-install.sh
persist=""
page=""
tests=""
usage() {
  echo "Usage: sudo bash Example/HRDyno/hrdyno-start.sh [--page] [--persist[=/path/to/a/new/folder]] [--test[=NAME] | COMMAND [ARGUMENT ...]]" >&2
  exit 64
}
while [ "$#" -gt 0 ]; do
  case "$1" in
    --page) page=yes ;;
    --persist) persist="$(pwd -P)-kept" ;;
    --persist=/?*) persist="${1#--persist=}"; persist="${persist%/}" ;;
    --test) tests=all ;;
    --test=?*) tests="named ${1#--test=}" ;;
    -*) usage ;;
    *) break ;;
  esac
  shift
done
if [ -n "$tests" ] && [ "$#" -gt 0 ]; then usage; fi

if [ ! -f Example/HRDyno/dynoCore.php ] || [ ! -f "$runner" ]; then
  echo "hrdyno-start.sh: run this from the root of the kit, which holds Example/HRDyno, & nothing was run." >&2
  exit 64
fi

if ! command -v php >/dev/null 2>&1; then
  echo "hrdyno-start.sh: PHP is not installed, & nothing was run. HRDyno is written in it: apt install php-cli" >&2
  exit 69
fi

# The runner is started once only to look, so it says what it is missing before a folder is made. It hides some folders, & a command started
# from one of those begins somewhere else, so this folder is looked for as well.
bash "$runner" bash -c '[ -f Example/HRDyno/dynoCore.php ] || exit 65'
looked=$?
if [ "$looked" = "65" ]; then
  echo "hrdyno-start.sh: this folder is hidden in there, & nothing was run. Keep the kit outside /mnt, /tmp, /sys, /run, /DATA & /var/www/html." >&2
fi
[ "$looked" = "0" ] || exit "$looked"

# A kernel that lets root alone make a namespace refuses the Engine's sandbox to the web server's account, & with it every conversion.
if [ "$(cat /proc/sys/kernel/apparmor_restrict_unprivileged_userns 2>/dev/null)" = "1" ] && grep -q '^unconfined' /proc/self/attr/current 2>/dev/null; then
  echo "hrdyno-start.sh: this machine's kernel lets no account but root build a sandbox, so in there every conversion is refused & -v says why." >&2
  echo "Under an AppArmor profile that allows it, such as flatpak's, this run alone may: sudo systemd-run --scope --quiet -- aa-exec -p flatpak -- bash Example/HRDyno/hrdyno-start.sh" >&2
fi

# What runs inside. It is handed the command & its arguments. Only the archive is ever written to 3 & only what the page shows to 5, so nothing
# else in there is given either. Examples are assembled in a folder canon's runners do not hide, because a test starts one of them in there.
# Each application on this Engine keeps the tools it builds in a folder of its own, & HRDyno has built none. So what another has built on this
# machine is lent to it, read only. The Engine still decides whether it trusts each one & whether it is new enough.
# A command has the terminal to itself, so Ctrl+C ends the command & not what keeps what it made.
inside='set -m
kit=$PWD
for trees in /srv /media /opt; do [ -d "$trees" ] || continue; case "$kit/" in "$trees"/*) ;; *) break ;; esac; done
hosted=/var/www/html/HRProprietary/HRDyno
built=/usr/local/libexec
if [ -d "$built" ] && [ ! -d "$built/hrdyno" ] && mkdir /tmp/built && mount --rbind "$built" /tmp/built && mount -t tmpfs -o mode=0755 tmpfs "$built"; then
  for held in /tmp/built/* /tmp/built/*/builds/*; do
    case "$held" in */builds/*) place="$built/hrdyno/builds/${held##*/}" ;; *) place="$built/${held##*/}" ;; esac
    [ ! -d "$held" ] || [ -d "$place" ] || { mkdir -p "$place" && mount --rbind "$held" "$place"; }
  done
fi
{ mount -t tmpfs -o mode=0755 tmpfs "$trees" && bash Documentation/Build/Tests/assemble-example.sh "$trees/HRDyno" HRDyno && mkdir -p "${hosted%/*}" && cp -r "$trees/HRDyno" "$hosted" \
  && cd "$hosted" && php dynoCore.php --config --repair && php dynoCore.php -fp && cd /DATA/HRDyno/Application; } 3>&- 5>&- 6<&- \
  || { echo "hrdyno-start.sh: HRDyno could not be installed in there, & its command was not run." >&2; exit 70; }
'
if [ -n "$page" ]; then inside="$inside"'{ php dynoCore.php -v; printf "\0"; } >&5 3>&- 6<&-
'; fi
if [ -n "$tests" ]; then
  # With the page open & no test named, it waits for a button.
  case "$tests" in
    all) if [ -n "$page" ]; then set --; else set -- all; fi ;;
    *) set -- "${tests#named }" ;;
  esac
  inside="$inside"'cd "$kit" && bash Example/HRDyno/hrdyno-tests.sh "$trees" "$@" 3>&-'
else
  # The page's program answers on 6 with where the page is. Where it cannot show one it has said why, & the command runs without it.
  if [ -n "$page" ]; then inside="$inside"'exec 5>&-
read -r where <&6 && echo "$where"
exec 6<&-
'; fi
  inside="$inside"'"$@" 3>&-'
  [ "$#" -gt 0 ] || set -- bash
fi

# Becomes the runner. The page's program is started first & by the same process, so it is the runner's child, & ends once the runner is gone.
become_runner() {
  if [ -n "$page" ]; then
    coproc PAGE { exec php Example/HRDyno/Documentation/Build/hrdyno-page-cli.php 3>&-; }
    # Bash closes a coprocess's pipes, & any copy of them, as it becomes another program. So each is opened again by its own path.
    exec 5>"/dev/fd/${PAGE[1]}" 6<"/dev/fd/${PAGE[0]}"
  fi
  exec bash "$runner" bash -c "$inside" hrdyno-start "$@"
}

if [ -z "$persist" ]; then become_runner "$@"; fi

if [ -e "$persist" ] || [ -L "$persist" ]; then
  echo "hrdyno-start.sh: $persist already exists, & nothing was run. Name a folder that does not exist yet." >&2
  exit 73
fi
mkdir -m 0755 "$persist" || { echo "hrdyno-start.sh: $persist could not be made, & nothing was run." >&2; exit 73; }

# However it ends, the last thing done inside is to hand everything out.
inside='hand_out() {
  status=$?
  tar -C / -c --numeric-owner -f - DATA var/www/html >&3 || { echo "hrdyno-start.sh: not everything could be handed out to be kept." >&2; status=74; }
  exit "$status"; }
trap hand_out EXIT
'"$inside"

# The command keeps this terminal, by way of 4, & the archive has the pipe, as 3.
exec 4>&1
become_runner "$@" 3>&1 >&4 4>&- | tar -C "$persist" -x -p --numeric-owner -f - 4>&-
statuses=("${PIPESTATUS[@]}")

if [ "${statuses[1]}" != "0" ]; then
  echo "hrdyno-start.sh: $persist holds part of what was made, or nothing." >&2
  exit 74
fi
if [ -f "$persist/DATA/HRDyno/Application/dynoCore.php" ]; then echo "Kept in $persist. HRDyno is at $persist/DATA/HRDyno/Application."
else echo "HRDyno was not installed. What there was of it is kept in $persist."; fi
exit "${statuses[0]}"
