<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$r = App\Models\Respondent::with('district', 'village', 'aspiration')->first();
if ($r) {
    try {
        $rendered = view('admin.respondents.show', ['respondent' => $r])->render();
        echo "SUCCESS_RENDER_RESPONDENT length: " . strlen($rendered) . "\n";
        
        $renderedAspi = view('admin.aspirations.show', ['respondent' => $r, 'aspiration' => $r->aspiration])->render();
        echo "SUCCESS_RENDER_ASPIRATION length: " . strlen($renderedAspi) . "\n";
    } catch (\Throwable $e) {
        echo "ERROR: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
    }
} else {
    echo "NO_RESPONDENT_IN_DB\n";
}
