@props([
    'title' => 'Dashboard — ARCHORA',
    'description' => 'ARCHORA workspace dashboard for managing properties, design projects, proposals, and messages.',
    'pageHeading' => 'Client Dashboard',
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
