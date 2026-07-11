<?php
// #ddev-generated
// Unit tests for suite-manifest.php. Run: php tests/suite-manifest.test.php
define('SUITE_MANIFEST_NO_MAIN', TRUE);
require __DIR__ . '/../scripts/suite-manifest.php';

$failures = 0;
function check(string $label, $actual, $expected): void {
  global $failures;
  if ($actual === $expected) { echo "ok - {$label}\n"; return; }
  $failures++;
  echo "NOT OK - {$label}\n  expected: " . var_export($expected, TRUE) . "\n  actual:   " . var_export($actual, TRUE) . "\n";
}

$tmp = tempnam(sys_get_temp_dir(), 'suite');

$data = suite_manifest_read($tmp);
check('empty read has core+modules', [array_key_exists('core', $data), array_key_exists('modules', $data)], [TRUE, TRUE]);

$data = suite_manifest_set_core($data, '11.4.2', 'standard');
suite_manifest_write($tmp, $data);
$data = suite_manifest_read($tmp);
check('core version', $data['core']['version'], '11.4.2');
check('core profile', $data['core']['profile'], 'standard');

$data = suite_manifest_set_module($data, 'cloudflare_api', '1.0.x');
suite_manifest_write($tmp, $data);
$data = suite_manifest_read($tmp);
check('module version', $data['modules']['cloudflare_api']['version'], '1.0.x');
check('module has no fork', isset($data['modules']['cloudflare_api']['fork']), FALSE);

$data = suite_manifest_set_module($data, 'some_dep', '2.0.x', 'https://git.drupalcode.org/issue/some_dep-3456789.git', '3456789-fix');
suite_manifest_write($tmp, $data);
$data = suite_manifest_read($tmp);
check('fork url', $data['modules']['some_dep']['fork']['url'], 'https://git.drupalcode.org/issue/some_dep-3456789.git');
check('fork branch', $data['modules']['some_dep']['fork']['branch'], '3456789-fix');

$out = suite_manifest_format_modules($data);
check('list line api (blank fork)', strpos($out, "cloudflare_api\t1.0.x\t\t") !== FALSE, TRUE);
check('list line some_dep (fork)', strpos($out, "some_dep\t2.0.x\thttps://git.drupalcode.org/issue/some_dep-3456789.git\t3456789-fix") !== FALSE, TRUE);

$data = suite_manifest_remove_module($data, 'some_dep');
suite_manifest_write($tmp, $data);
$data = suite_manifest_read($tmp);
check('module removed', isset($data['modules']['some_dep']), FALSE);
check('other module remains', isset($data['modules']['cloudflare_api']), TRUE);

unlink($tmp);
echo $failures === 0 ? "\nAll tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
