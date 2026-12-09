@props([
    'title',
    'description' => null,
])

<x-page-header :title="$title" :description="$description" />
