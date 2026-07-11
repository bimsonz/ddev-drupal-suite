#!/usr/bin/env php
<?php
// #ddev-generated
// Read/write the declarative suite manifest (.ddev/drupal-suite.json).
// Dependency-free: must run before Drupal's vendor/ exists (rebuild time),
// so it cannot use symfony/yaml. JSON gives robust round-trips with core PHP.

function suite_manifest_read(string $path): array {
  $data = [];
  if (is_file($path)) {
    $decoded = json_decode((string) file_get_contents($path), TRUE);
    if (is_array($decoded)) {
      $data = $decoded;
    }
  }
  $data += ['core' => [], 'modules' => []];
  if (!is_array($data['core'] ?? NULL)) { $data['core'] = []; }
  if (!is_array($data['modules'] ?? NULL)) { $data['modules'] = []; }
  return $data;
}

function suite_manifest_write(string $path, array $data): void {
  if (isset($data['modules']) && is_array($data['modules'])) {
    ksort($data['modules']);
  }
  file_put_contents(
    $path,
    json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n"
  );
}

function suite_manifest_set_core(array $data, string $version, string $profile): array {
  $data['core'] = ['version' => $version, 'profile' => $profile];
  return $data;
}

function suite_manifest_set_module(array $data, string $name, string $version, ?string $forkUrl = NULL, ?string $forkBranch = NULL): array {
  $entry = ['version' => $version];
  if ((string) $forkUrl !== '' && (string) $forkBranch !== '') {
    $entry['fork'] = ['url' => $forkUrl, 'branch' => $forkBranch];
  }
  $data['modules'][$name] = $entry;
  return $data;
}

function suite_manifest_remove_module(array $data, string $name): array {
  unset($data['modules'][$name]);
  return $data;
}

function suite_manifest_format_modules(array $data): string {
  $lines = [];
  foreach (($data['modules'] ?? []) as $name => $entry) {
    $lines[] = implode("\t", [
      $name,
      $entry['version'] ?? '',
      $entry['fork']['url'] ?? '',
      $entry['fork']['branch'] ?? '',
    ]);
  }
  return implode("\n", $lines);
}

if (!defined('SUITE_MANIFEST_NO_MAIN')) {
  $path = $argv[1] ?? '';
  $cmd = $argv[2] ?? '';
  if ($path === '' || $cmd === '') {
    fwrite(STDERR, "Usage: suite-manifest.php <path> <read|get-core|list-modules|set-core|set-module|remove-module> [args]\n");
    exit(1);
  }
  $data = suite_manifest_read($path);
  switch ($cmd) {
    case 'read':
      echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
      break;

    case 'get-core':
      echo ($data['core']['version'] ?? '') . "\t" . ($data['core']['profile'] ?? '') . "\n";
      break;

    case 'list-modules':
      $out = suite_manifest_format_modules($data);
      if ($out !== '') { echo $out . "\n"; }
      break;

    case 'set-core':
      suite_manifest_write($path, suite_manifest_set_core($data, $argv[3] ?? '', $argv[4] ?? 'standard'));
      break;

    case 'set-module':
      suite_manifest_write($path, suite_manifest_set_module($data, $argv[3] ?? '', $argv[4] ?? '', $argv[5] ?? NULL, $argv[6] ?? NULL));
      break;

    case 'remove-module':
      suite_manifest_write($path, suite_manifest_remove_module($data, $argv[3] ?? ''));
      break;

    default:
      fwrite(STDERR, "Unknown command: {$cmd}\n");
      exit(1);
  }
}
