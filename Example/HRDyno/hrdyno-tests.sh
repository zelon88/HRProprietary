#!/bin/bash
# HRDyno v5.1.8. Runs the tests the kit holds, each as its own header says it is run, & says how each went.
#
#   sudo bash Example/HRDyno/hrdyno-start.sh --test
#   bash Example/HRDyno/hrdyno-tests.sh FOLDER [all | NAME ...]
#
# The first is how it is run. The second is what that runs, from the root of the kit, inside contained-install.sh. FOLDER is memory, with HRDyno
# assembled in it, & the other examples are assembled beside it as a test asks for one.
#
# NO TEST IS NAMED HERE, & no list of them is kept. A test is a file named test_*-cli.php in the assembled HRDyno's Documentation/Build/Tests,
# which holds canon's & HRDyno's own. Its header gives the command that runs it, the example it is run from, & in its first sentence what it holds.
# So a test canon adds is run without a line being written for it, & one whose header gives no command fails, so that none is passed over.
#
# A test whose header names no example is run from the Example, HRConvert2's, as the README.txt beside canon's suites says.
#
# A test passes where it exits with 0 & its last line counts its checks, as every suite's does. A line of its own that begins FAIL or SKIP is
# shown beneath it. Nothing here judges what a test checks.
#
# With the page open, how every test stands is written to 5 as -v writes a section, each time it changes, & a button's name is read from 6. The
# name is looked for among the tests, & is never made part of a command until it is found there. One test runs at a time.
#
# It exits with 0 where every test it ran passed, 1 where one did not, & 64 where it was asked for one there is not. It removes nothing.

set -u

trees="${1:-}"
folder="$trees/HRDyno/Documentation/Build/Tests"
if [ "${HRP_INSTALL:-}" != "1" ] || [ ! -f "$folder/testlib-cli.php" ] || [ ! -f Documentation/Build/Tests/assemble-example.sh ]; then
  echo "hrdyno-tests.sh: this is run by  sudo bash Example/HRDyno/hrdyno-start.sh --test  from the root of the kit, & nothing was run." >&2
  exit 64
fi
shift
has_page=""
if [ -e /proc/self/fd/5 ] && [ -e /proc/self/fd/6 ]; then has_page=yes; fi

declare -A about stands details
names=()
for file in "$folder"/test_*-cli.php; do
  name="${file##*/}"
  name="${name%-cli.php}"
  names+=("$name")
  about[$name]="$(sed -n '2,/^\/\/$/s/^\/\/ //p' "$file" | tr '\n' ' ' | sed -E 's/^[^.]* v[0-9.]+\. //; s/\. .*/./; s/ $//')"
  stands[$name]="NOT RUN"
  details[$name]=""
done

# Says how many passed & failed, how many are still to run & how many were not asked for.
tally() {
  local name passed=0 failed=0 waiting=0 left
  for name in "${names[@]}"; do
    case "${stands[$name]}" in
      OK*) passed=$((passed + 1)) ;;
      FAILED*) failed=$((failed + 1)) ;;
      RUNNING | WAITING) waiting=$((waiting + 1)) ;;
    esac
  done
  left=$((${#names[@]} - passed - failed))
  if [ "$waiting" -gt 0 ]; then echo "RUNNING. $passed passed, $failed failed & $waiting to go."
  elif [ "$failed" -gt 0 ]; then echo "FAILED, $failed of ${#names[@]}. $passed passed$([ "$left" -eq 0 ] || echo ", & $left have not run")."
  elif [ "$passed" -eq "${#names[@]}" ]; then echo "OK, all $passed passed."
  elif [ "$left" -eq "${#names[@]}" ]; then echo "NOT RUN. There are $left."
  else echo "$passed of ${#names[@]} passed & none failed."; fi
}

# Writes how every test stands for the page.
show() {
  local name
  [ -n "$has_page" ] || return 0
  { printf 'Tests\n  %-34s%s\n' all "$(tally)"
    for name in "${names[@]}"; do printf '  %-34s%s. %s\n%s' "$name" "${stands[$name]}" "${about[$name]}" "${details[$name]}"; done
    printf '\0'; } >&5
}

# Runs one test, & keeps how it went.
run_test() {
  local name="$1" file="$folder/$1-cli.php" began=$SECONDS runner example output="" status=0 counted checks failed lines
  stands[$name]="RUNNING"
  details[$name]=""
  show
  runner="$(sed -nE "s#^//   sudo bash Documentation/Build/Tests/(contained|contained-install)\.sh php Documentation/Build/Tests/$name-cli\.php( .*)?\$#\1#p" "$file" | head -1)"
  example="$(sed -nE 's#^//   bash Documentation/Build/Tests/assemble-example\.sh /[^ ]+ ([A-Za-z0-9]+)$#\1#p' "$file" | head -1)"
  example="${example:-HRConvert2}"
  if [ -z "$runner" ]; then stands[$name]="FAILED, its header gives no command that runs it"
  else
    [ -d "$trees/$example" ] || bash Documentation/Build/Tests/assemble-example.sh "$trees/$example" "$example" >/dev/null 5>&- 6<&-
    output="$(cd "$trees/$example" && { bash "Documentation/Build/Tests/$runner.sh" php "Documentation/Build/Tests/$name-cli.php" </dev/null 2>&1 5>&- 6<&-; echo "status $?"; } | LC_ALL=C tr -d '\000-\010\013-\037\177')"
    status="${output##*status }"
    output="${output%status *}"
    counted="$(grep -E '^[A-Za-z0-9_]+: [0-9]+ checks, [0-9]+ passed, [0-9]+ failed\.$' <<< "$output" | tail -1)"
    checks="$(sed -E 's/^[^:]*: ([0-9]+) .*/\1/' <<< "$counted")"
    failed="$(sed -E 's/.* ([0-9]+) failed\.$/\1/' <<< "$counted")"
    if [ -z "$counted" ]; then stands[$name]="FAILED, it stopped with status $status after $((SECONDS - began)) s"
    elif [ "$status" = "0" ] && [ "$failed" = "0" ] && [ "$checks" != "0" ]; then stands[$name]="OK, $checks checks in $((SECONDS - began)) s"
    else stands[$name]="FAILED, $failed of $checks checks in $((SECONDS - began)) s"; fi
    if [ -n "$counted" ]; then lines="$(grep -E '^(FAIL|SKIP)  ' <<< "$output")"; else lines="$(grep . <<< "$output" | tail -4)"; fi
    [ -z "$lines" ] || details[$name]="$(head -40 <<< "$lines" | cut -c1-400 | sed -E 's/  +/ /g; s/^/                                    /')"$'\n'
  fi
  printf '  %-34s%s\n%s' "$name" "${stands[$name]}" "${details[$name]}"
  show
}

# Runs what a button or the command line asks for. A name is compared with each test's, & nothing else is done with it until one is the same.
run_asked() {
  local asked="$1" name
  if [ "$asked" = "all" ]; then
    for name in "${names[@]}"; do stands[$name]="WAITING"; details[$name]=""; done
    for name in "${names[@]}"; do run_test "$name"; done
    echo
    echo "HRDyno ran every test of HRProprietary $(sed -nE "s/^\\\$EngineVersion = '(v[^']+)';.*/\1/p" Resources/Engine/engine.php | head -1) on $(. /etc/os-release && echo "$PRETTY_NAME"), $(uname -m), with PHP $(php -r 'echo PHP_VERSION;'). $(tally)"
    return 0
  fi
  for name in "${names[@]}"; do if [ "$name" = "$asked" ]; then run_test "$name"; return 0; fi; done
  echo "hrdyno-tests.sh: there is no test of that name, & nothing was run. They are: ${names[*]}" >&2
  return 64
}

show
if [ -n "$has_page" ] && read -r where <&6; then echo "$where"; fi
for asked in "$@"; do run_asked "$asked" || exit 64; done
if [ -n "$has_page" ]; then
  echo "Press a button on the page to run a test. Ctrl+C ends this, & the page with it."
  while read -r asked <&6; do run_asked "$asked"; show; done
fi
case "$(tally)" in FAILED*) exit 1 ;; esac
exit 0
