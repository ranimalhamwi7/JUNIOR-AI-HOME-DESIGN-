@props([
    'title' => 'Client Workspace — ARCHORA',
    'description' => 'Manage your projects, properties, estimates, and offers in ARCHORA.',
    'pageHeading' => 'Client Workspace',
    'pageSubtitle' => null,
    'initialSection' => 'overview',
])

@include('layouts.dashboard', [
    'title' => $title,
    'description' => $description,
    'pageHeading' => $pageHeading,
    'pageSubtitle' => $pageSubtitle,
    'initialSection' => $initialSection,
    'slot' => $slot,
])
