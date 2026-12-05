<?php
/** Documentation-only safe updater for PR #12; run in GitHub repository root on a feature branch. */
error_reporting(E_ALL);
$files = ['docs/02-process.md','docs/03-requirements.md','docs/06-implementation-reuse.md','docs/08-maintenance.md'];
function nope(string $why): void { fwrite(STDERR, "ERROR: $why\nNo documents changed.\n"); exit(1); }
function exact(string $source,string $old,string $new,string $tag):string {
    $old=str_replace('\\n',"\n",$old);
    $new=str_replace('\\n',"\n",$new);
    $count=substr_count($source,$old);
    if($count!==1)throw new RuntimeException("Expected 1 occurrence of $tag; found $count.");
    return str_replace($old,$new,$source);
}
function insertBefore(string $source,string $needle,string $content,string $tag):string {
    $count=substr_count($source,$needle);
    if($count!==1)throw new RuntimeException("Expected 1 location for $tag; found $count.");
    return str_replace($needle,rtrim($content)."\n\n".$needle,$source);
}
if(!is_dir('.git') && !is_file('.git'))nope('Run from your Git repository root, beside README.md.');
if(is_file('.git/HEAD')){
    $branch=trim((string)file_get_contents('.git/HEAD'));
    if($branch==='ref: refs/heads/main'||$branch==='ref: refs/heads/master')nope('Create and switch to docs/professor-template-final before applying.');
}
$src=[];$updated=[];$newline=[];
foreach($files as $f){
    if(!is_file($f))nope("Cannot locate $f");
    $raw=file_get_contents($f);if($raw===false)nope("Cannot read $f");
    $src[$f]=$raw;
    $newline[$f]=strpos($raw,"\r\n")!==false?"\r\n":"\n";
    $updated[$f]=str_replace(["\r\n","\r"],"\n",$raw);
}
if(str_contains($updated['docs/03-requirements.md'],'Implemented in PR #9; manually tested'))nope('This update already appears to be applied.');
try {
    // Sync the historical PR count after the previously merged modeling update.
    $k='docs/02-process.md';$s=$updated[$k];
    $s=exact($s,
      'The team used Pull Requests to track and integrate changes. Ten PRs were merged into `main`. The repository history shows the changed files and merge events; a separate formal automated review pipeline was not established.',
      'As of December 5, 2026, eleven PRs (#1–#11) had been merged into `main`. The repository history shows changed files and merge events; a separate formal automated review pipeline was not established. This report-preparation update, when merged, will appear as a later PR.',
      'process PR count');
    $s=exact($s,
      '| #10 | Update testing and maintenance documentation after new features |',
      '| #10 | Update testing and maintenance documentation after new features |\n| #11 | Align process, implementation, README and UML/database models with implemented features |',
      'process PR table');
    $s=exact($s,
      'PRs #1 through #10 were merged into `main` by December 4, 2026. Eight covered documentation; PRs #8 and #9 introduced the two substantive code improvements. This later consistency update can be tracked as a separate documentation PR.',
      'PRs #1 through #11 were merged into `main` by December 5, 2026. Nine PRs covered documentation; PRs #8 and #9 introduced the two substantive code improvements. Later report-preparation changes should be tracked separately.',
      'process PR narrative');
    $updated[$k]=$s;
    $k='docs/03-requirements.md';$s=$updated[$k];
    $s=exact($s,
      '| FR-13 | The system shall reject missing, negative, or otherwise invalid stock quantities. | Improved; requires testing |',
      '| FR-13 | The system shall reject missing, negative, or otherwise invalid stock quantities. | Implemented; original validation tests passed on latest verification |','FR13 status');
    $s=exact($s,
      '| FR-14 | The system shall maintain a record of stock adjustments and their reasons. | Planned improvement |',
      '| FR-14 | The system shall maintain a record of stock adjustments and their reasons. | Implemented in PR #9; manually tested |','FR14 status');
    $s=exact($s,
      'The statuses are based on our source-code review and must be confirmed through functional testing.',
      'Statuses reflect the merged source code and the manually reported test results in `docs/07-testing.md`. FR-14 covers manual updates and deductions from approved requests; broader audit reporting and export remain future enhancements.','requirement status explanation');
    $s=exact($s,
      'Some requirements are already supported by the application, while others represent improvements planned for this Software Engineering project.\n\nFor example, the existing request approval implementation uses a database transaction, while CSRF protection and local configuration management still need improvement.',
      'The original application already used a database transaction for approving requests. During this semester, PR #8 added CSRF protection to administrator stock updates and request approval/cancellation, while PR #9 added stock adjustment history. NFR-03 is **partially satisfied** because other state-changing forms are not yet protected. Local configuration management (NFR-08), stronger password recovery, and comprehensive automated testing remain future work.','nfr implementation status');
    $updated[$k]=$s;
    $k='docs/06-implementation-reuse.md';$s=$updated[$k];
    $lic=<<<'MD'
### 6.6.4 Component License Audit (December 2026)

The team uses these tools in the local development stack. This audit records published upstream licensing information; **the exact versions and license files installed in XAMPP must still be checked before redistributing binaries**.

| Component | Role in project | Upstream license / status | Source and team action |
|---|---|---|---|
| PHP runtime | Runs server-side PHP code | PHP License; historically version 3.01, with version-specific terms | https://www.php.net/license/ — retain applicable notices and check the installed version |
| Apache HTTP Server | Runs the local web server | Apache License 2.0 (current Apache HTTP Server distribution) | https://www.apache.org/licenses/LICENSE-2.0 — retain license/notice if distributing its binaries |
| MariaDB Server | Local SQL database bundled with XAMPP | GNU GPL version 2 | https://mariadb.org/about/ — check distribution obligations if bundling or redistributing the server |
| XAMPP | Local development distribution | Bundle of separately licensed software; individual component notices apply | https://www.apachefriends.org/about.html — review included component licenses before redistribution |
| MySQL Community Edition | Alternative compatible database engine, if used | GNU GPL (Community Edition) | https://www.mysql.com/downloads/ — verify which database engine is installed; do not label MariaDB as Oracle MySQL |
| HTML, CSS and JavaScript | Web formats and application code | Language/format standards, not third-party libraries by themselves | Review any separately imported frontend packages if they are introduced later |

The current repository uses PHP/MySQLi and local XAMPP rather than documenting bundled third-party PHP frameworks or external APIs. We did **not** identify a separate vendored dependency manifest from the project documentation; this is not a full software-bill-of-materials audit.

**Compliance decision for this course:** We do not redistribute PHP, Apache, MariaDB, or the XAMPP installer inside our GitHub project. We provide original application code and setup instructions instead. The repository itself has **no project-level `LICENSE` file**, so its source must not be presented as open-source licensed merely because its development tools are open-source. Before public redistribution under a license, the team should choose a license for its own code and preserve notices for any third-party components it actually distributes.
MD;
    $s=insertBefore($s,'## 6.7 Version Control and Team Collaboration',$lic,'license audit section');
    $updated[$k]=$s;
    $k='docs/08-maintenance.md';$s=$updated[$k];
    $ref=<<<'MD'
### Refactoring Strategy: Completed Work vs. Proposed Work

The professor's template asks for examples of **refactoring**: internal code restructuring that preserves observable behavior. It is important not to describe every improvement as refactoring.

**Completed work supported by merged commits:**

- The stock adjustment history implementation (PR #9) introduced the shared helper `includes/stock_audit.php` so manual stock changes and approved-request deductions can reuse the same audit insertion operation. This is an **extraction/reuse and feature implementation** change, not pure behavior-preserving refactoring, because it adds audit records and a history page.
- PR #8 introduced shared CSRF helper functions in `includes/functions.php` and applied them to selected administrator workflows. Reusing these helpers reduces duplicated token-handling logic, but CSRF checks **also change observable behavior** by rejecting invalid requests.
- The quantity-validation correction (commit `7ae2eb24`) changes how invalid input is handled; it is a **bug fix**, not refactoring.

**Refactoring proposed but not yet completed:**

1. Extract database access from mixed PHP/HTML pages into consistent service/helper functions without changing outputs.
2. Remove repeated input-validation code by adopting common reusable validators while preserving existing validation rules.
3. Separate environment-specific database settings from the tracked source files.
4. Make each behavior-preserving change in its own branch, compare behavior before and after, run the recorded regression cases, and review the diff before merging.

We have not claimed a full Model-View-Controller redesign, formal test-driven development, or automated regression pipeline. Those remain future work.
MD;
    $s=insertBefore($s,'## 8.8 Configuration and Database Maintenance',$ref,'refactoring strategy');
    $updated[$k]=$s;
} catch(Throwable $e){ nope($e->getMessage()); }
$backup = sys_get_temp_dir().DIRECTORY_SEPARATOR.'bloodbank-professor-docs-backup-'.date('Ymd-His');
if(!mkdir($backup,0777,true))nope('Could not create backup folder.');
foreach($files as $f){$target=$backup.DIRECTORY_SEPARATOR.str_replace('/','__',$f);if(file_put_contents($target,$src[$f])===false)nope('Backup failed: '.$f);}
foreach($files as $f){$target=str_replace("\n",$newline[$f],$updated[$f]);if(file_put_contents($f,$target)===false){foreach($files as $r)file_put_contents($r,$src[$r]);nope('Write failed; rolled back all documents.');}}
echo "SUCCESS: Updated four Markdown documentation files.\n";
foreach($files as $f) echo "- $f\n";
echo "Backup: $backup\n";
echo "Delete updater files before committing. Do NOT include includes/config.php.\n";
