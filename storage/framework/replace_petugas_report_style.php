<?php

$file = 'resources/views/petugas/reports/index.blade.php';
$content = file_get_contents($file);
$content = preg_replace('/<style>.*?<\/style>/s', "<style>\n.report-page .report-kpi{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}\n.report-table-card table{min-width:980px}\n.report-table-card th,.report-table-card td{white-space:normal;overflow-wrap:anywhere}\n@media(max-width:899px){.report-page .report-kpi{grid-template-columns:repeat(2,minmax(0,1fr))}}\n@media(max-width:560px){.report-page .report-kpi{grid-template-columns:1fr}.report-table-card{padding:10px!important}}\n</style>", $content);
file_put_contents($file, $content);
