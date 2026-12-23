# 🔐 HRProprietary Engine Security Policy

The HRProprietary Engine is bundled inside every HonestRepair application, so a way into the Engine is a way into all of them. If you have found one, we want to hear about it.

> [!IMPORTANT]
> **Never report a vulnerability in a public issue, pull request or discussion.** A public report puts every installation at risk before a fix exists. Use the private channel below.

---

## ✅ Supported Versions

Security fixes are made for these two, and nothing else.

| Version | What it is | Supported |
| :--- | :--- | :---: |
| **The latest tagged release** | The newest `vX.Y.Z` tag of the Engine, & the newest tagged release of each application that bundles it. | ✅ |
| **Bleeding Edge** | The `main` branch of the Engine, & the default branch of each application that bundles it. | ✅ |
| **Any older tagged release** | Fixes are never backported. Update to the latest tagged release to receive them. | ❌ |

Each application pins an exact Engine version. A copy of the Engine that an application bundles is covered by this policy & by that application's. Report it to either.

---

## 📬 Reporting A Vulnerability

1. Open the **Security** tab of [zelon88/HRProprietary](https://github.com/zelon88/HRProprietary).
2. Choose **Report a vulnerability**.
3. Describe it in the private advisory that opens. Only the maintainer and you can read it.

**Every report is accepted and read**, whatever its severity, and whether or not it carries a proof of concept.

Every part of this repository is covered: the Kernel, the Cores, the Managers, the pipelines, the bundled ScanCore, the Example applications, the tools in `Documentation/Build` and the documentation. A vulnerability in a third party dependency is covered too when the Engine is how it is reached. Please report it upstream as well.

### 📝 A useful report says

| | |
| :--- | :--- |
| **Version** | The Engine tag or commit on `main`, and the application and its version if you found it through one. |
| **Installation** | The output of `php yourApp.php -v`, where there is one. |
| **Configuration** | The settings involved, by their labels in `config.php`. |
| **Reproduction** | The steps, and a proof of concept if you have one. |
| **Impact** | What an attacker gains. |

---

## 🔄 How A Report Is Handled

1. The report is acknowledged in its private advisory.
2. It is reproduced against every supported version.
3. A fix is made in the Engine first, then ships in the next tagged release of the Engine and of every application that bundles it.
4. The advisory is published once the fix has shipped in every affected application. `ENGINE_CHANGELOG.txt` records the fix with the advisory's GHSA number.

Nothing about a vulnerability is made public before it is patched.

---

## 🏆 Credit

**Every reporter is credited publicly once the vulnerability is patched**, in the published advisory and in the changelog, under the name or handle you choose. If you would rather not be named, say so and you will not be.

---

## 🧱 The Security Model

> [!NOTE]
> **The sandbox is the security boundary.** Every dependency that parses a file a stranger supplied is assumed to be exploitable, so the Engine runs it inside bubblewrap with no network. Sanitizers, filters and lint checks are convenience layers and are never relied on as a boundary.

The Engine sets no cookie, keeps no database and makes no third party connection unless you ask for one. A signed in page holds a short lived key in its memory, never in a cookie.

A way past a convenience layer is still a vulnerability, and is still credited, even when the sandbox contains it.

| Read more | About |
| :--- | :--- |
| [ABOUT_NETWORK_ISOLATION.txt](ABOUT_NETWORK_ISOLATION.txt) | How a pipeline is kept off the network. |
| [ABOUT_AUTHENTICATION.txt](ABOUT_AUTHENTICATION.txt) | How accounts, sign ins and keys work. |
| [ABOUT_ENCRYPTION.txt](ABOUT_ENCRYPTION.txt) | How a user's files are encrypted. |
| [ABOUT_DATA_DIRECTORY_PROTECTION.txt](ABOUT_DATA_DIRECTORY_PROTECTION.txt) | How stored files are kept from being browsed. |
| [ABOUT_MANAGED_LOCATIONS.txt](ABOUT_MANAGED_LOCATIONS.txt) | How root is kept from trusting anything the web server account can change. |
| [ABOUT_THE_GATE.txt](ABOUT_THE_GATE.txt) | How a dependency is refused when its approval is missing or out of date. |
| [ABOUT_DEPENDENCIES.txt](ABOUT_DEPENDENCIES.txt) | How every dependency is audited before it is adopted. |

The plain text source of truth for this policy is [SECURITY.txt](SECURITY.txt).
