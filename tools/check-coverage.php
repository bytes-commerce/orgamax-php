<?php

declare(strict_types=1);

$file = $argv[1] ?? 'build/coverage.xml';
$minLines = (float) ($argv[2] ?? 90);
$minMethods = (float) ($argv[3] ?? 90);

if (! is_file($file)) {
    fwrite(STDERR, sprintf("Coverage file not found: %s\n", $file));
    exit(1);
}

$xml = new DOMDocument();
$loaded = $xml->load($file);
if (! $loaded) {
    fwrite(STDERR, "Could not parse coverage XML\n");
    exit(1);
}

$xpath = new DOMXPath($xml);
$metrics = $xpath->query('/coverage/project/metrics')->item(0);
if (! $metrics instanceof DOMElement) {
    fwrite(STDERR, "Coverage metrics not found\n");
    exit(1);
}

$statements = (int) $metrics->getAttribute('statements');
$coveredStatements = (int) $metrics->getAttribute('coveredstatements');
$methods = (int) $metrics->getAttribute('methods');
$coveredMethods = (int) $metrics->getAttribute('coveredmethods');

$linePercent = $statements > 0 ? 100 * $coveredStatements / $statements : 0.0;
$methodPercent = $methods > 0 ? 100 * $coveredMethods / $methods : 0.0;

printf("Line coverage: %.2f%% (%d/%d)\n", $linePercent, $coveredStatements, $statements);
printf("Method coverage: %.2f%% (%d/%d)\n", $methodPercent, $coveredMethods, $methods);

if ($linePercent < $minLines || $methodPercent < $minMethods) {
    fwrite(STDERR, sprintf("Coverage below threshold: require >= %.0f%% lines and >= %.0f%% methods\n", $minLines, $minMethods));
    exit(1);
}
