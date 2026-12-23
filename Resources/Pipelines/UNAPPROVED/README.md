# UNAPPROVED pipelines

Nothing in this folder runs. Each folder here holds a pipeline that has no current approval: one that shipped & was retired, or one that was built & never approved. It is kept whole, with what it last ran on & what brings it back, so its code is never lost & anyone may try it.

The library keeps this folder from v5.1.7, as a convention of the Engine's. HRConvert2 began it in its v4.4.6, & canon took it from HRConvert2 v4.4.8. `Documentation/ABOUT_PIPELINE_COMPONENTS.txt` says what a parked pipeline is.

## Why nothing here can load

- The Pipeline Core loads only the pipelines `$EngineAcceptedPipelines` names, in `Resources/Contract/app-engine-config.php`, & refuses a name with a slash in it. So a pipeline in this folder cannot load, even if it is named there by mistake.
- Each parked file of PHP ends in `.parked`, so no tool reads it as PHP & nothing includes it by its usual name.
- The code checkers, the message checker, the documentation checker & the approvals tool pass over this folder by name, from v5.1.7. So a parked pipeline's functions are not reported as defined twice, its version as one nothing pins, or its record as lapsed, & `-v` never reports it.

## The rules

1. **Frozen, not maintained.** Each pipeline is kept as it last ran, & says which release & which Engine that was. It drops into that Engine. A later Engine may need it ported first.
2. **Bringing one back does not skip its approval.** Its `REACTIVATE.md` puts back its folder, its pin, its manifest entries & its sandbox profile, & nothing else. `-v` still reports its dependencies as lapsed or never audited, & `--Require Current Dependency Approvals--` still refuses it. A pipeline brought back to run in a release is approved first, by Purple_Team's SOP-008.
3. **Nothing here is embargoed.** Only what is already public is kept. A finding still under coordinated disclosure stays out, & is written in only once it is disclosed.

## What is here

| Folder | Pipeline | Status | Last shipped in |
| :--- | :--- | :--- | :--- |
| `ModelMeshLab` | The Model pipeline with the distribution's Assimp & MeshLab, or PyMeshLab, version v5.1.6 | Retired in v5.1.7. The Owner did not renew MeshLab or PyMeshLab, Purple_Team MN-0003, & their approvals end on 01/01/2027 | HRProprietary v5.1.6, with the Engine v5.1.6 |

To add one, move its folder here whole, end each of its PHP files in `.parked`, write its `REACTIVATE.md` from what it took out of the contract, the manifest & the profiles, & add a row above. A pipeline built & never approved has an `ACTIVATE.md` instead, from what it would add to them.
