@props(['selectedDataset'])

@php
$step1Complete = isset($selectedDataset) && $selectedDataset;
@endphp

<div class="step-navigation">
    <a href="{{ url('/enrollmentdata') }}" @class(['active' => request()->is('enrollmentdata')])>
        Step 1: Select Dataset
    </a>

    <a href="#" @class(['disabled-step' => !$step1Complete, 'active' => $step1Complete && request()->is('enrollmentdata/variable*')])>
        Step 2: Select Variable
    </a>

    <a href="{{ $step1Complete ? url('/enrollmentdata/step3') : '#' }}" @class(['disabled-step' => !$step1Complete, 'active' => $step1Complete && request()->routeIs('enrollmentdata.step3')])>
        Step 3: Show Output
    </a>
</div>
