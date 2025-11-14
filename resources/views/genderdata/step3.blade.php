@extends('layouts.webhead')

@section('content')
{{-- Initialize PHP variables for JavaScript --}}
@php
// Multi-dataset approach: accept dataset_ids[]
$selectedDatasets = $selectedDatasets ?? [];
$exportDataset = [
  'dataset_ids' => request('dataset_ids', []),
  'programs' => is_array($request->programs) ? $request->programs : []
];
$datasetTitle = 'Selected Datasets';
$datasetSubtitle = count($selectedDatasets) . ' files selected';
// Build $phpVars with campusProgramStats if available
// Calculate total counts including Grand Total
$totalGender = ($total_male_count ?? 0) + ($total_female_count ?? 0);
$totalGrandTotal = $total_grand_total ?? $totalGender;

$phpVars = [
  'metrics' => $request->metrics ?? [],
  'totalGender' => $totalGender,
  'total_male_count' => $total_male_count ?? 0,
  'total_female_count' => $total_female_count ?? 0,
  'total_grand_total' => $totalGrandTotal,
  'dataType' => $request->data_type ?? null,
  'exportData' => $exportDataset,
  'selectedDatasets' => $selectedDatasets,
  'programStats' => array_map(function($stat) use ($totalGender) {
    $grandTotal = is_array($stat) ? ($stat['total_grand_total'] ?? 0) : ($stat->total_grand_total ?? 0);
    if ($grandTotal == 0) {
        $grandTotal = (is_array($stat) ? ($stat['total_male_count'] ?? 0) : ($stat->total_male_count ?? 0)) + 
                     (is_array($stat) ? ($stat['total_female_count'] ?? 0) : ($stat->total_female_count ?? 0));
    }
    return [
      'program_name' => is_array($stat) ? ($stat['program_name'] ?? '') : ($stat->program_name ?? ''),
      'male_count' => is_array($stat) ? ($stat['total_male_count'] ?? 0) : ($stat->total_male_count ?? 0),
      'male_percentage' => is_array($stat) ? ($stat['avg_male_percentage'] ?? 0) : ($stat->avg_male_percentage ?? 0),
      'female_count' => is_array($stat) ? ($stat['total_female_count'] ?? 0) : ($stat->total_female_count ?? 0),
      'female_percentage' => is_array($stat) ? ($stat['avg_female_percentage'] ?? 0) : ($stat->avg_female_percentage ?? 0),
      'grand_total' => $grandTotal,
      'grand_percentage' => is_array($stat) ? ($stat['avg_grand_percentage'] ?? 100.00) : ($stat->avg_grand_percentage ?? 100.00)
    ];
  }, is_array($programStats) ? $programStats : $programStats->toArray())
];
if (isset($campusProgramStats)) {
  $phpVars['campusProgramStats'] = $campusProgramStats;
  // Also pass per-campus totals for correct percentage calculation in JS
  $phpVars['campusTotals'] = [];
  foreach ($campusProgramStats as $campus => $programs) {
    $grandTotalSum = array_sum(array_column($programs, 'total_grand_total'));
    $legacyTotal = array_sum(array_column($programs, 'total_male_count')) + array_sum(array_column($programs, 'total_female_count'));
    $phpVars['campusTotals'][$campus] = $grandTotalSum ?: $legacyTotal;
  }
}
if (isset($campusProgramStats)) {
  $phpVars['campusProgramStats'] = $campusProgramStats;
}
$phpVars['chartTitle'] = [
  'combined' => $datasetSubtitle
];
$phpVarsJson = json_encode($phpVars);
@endphp
<script>
    // Initialize global variables
    const phpVars = JSON.parse('{!! addslashes(json_encode($phpVars)) !!}');
    let isChartView = false; // Will be updated when switching views
// --- Robust session clearing for gender flow ---
(function() {
  const GENDER_SESSION_KEY = 'genderFlowActive';
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        const href = link.getAttribute('href') || '';
        if (!href.includes('/genderdata')) {
          sessionStorage.removeItem(GENDER_SESSION_KEY);
          localStorage.removeItem('selectedDatasetIds');
        }
      });
    });
  });
})();
</script>

{{-- Main content --}}

<!-- Styles -->
<style>
  :root {
    --pup-maroon: #800000;
    --pup-light: #fdf7f7;
    --maroon-light: #a03030;
  }

  body {
    font-family: 'Arial', sans-serif;
    background-color: #f8f9fa;
  }

  .page-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--pup-maroon);
    border-bottom: 2px solid var(--pup-maroon);
    padding-bottom: 6px;
    margin-bottom: 20px;
  }

  .step-navigation {
    display: flex;
    gap: 12px;
    margin-bottom: 30px;
    margin-top: 10px;
  }

  .step-navigation button.nav-link {
    background-color: white;
    color: var(--pup-maroon);
    padding: 8px 16px;
    font-size: 14px;
    border-radius: 4px;
    border: 2px solid var(--pup-maroon);
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.2s;
  }

  .step-navigation button.nav-link.active {
    background-color: var(--pup-maroon);
    color: white;
    font-weight: bold;
    border: none;
  }

  .step-navigation button.nav-link:hover {
    background-color: var(--maroon-light);
    color: white;
  }

  .data-controls {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }

  .controls-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
  }

  .control-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .control-label {
    font-size: 0.9rem;
    color: #555;
    font-weight: 500;
  }

  select, .btn-export {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    background-color: white;
  }

  select {
    cursor: pointer;
  }

  .btn-export {
    background-color: var(--pup-maroon);
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.2s;
  }

  .btn-export:hover {
    background-color: var(--maroon-light);
  }

  .data-view {
    background: white;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }

  .view-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
  }

  .view-title {
    font-size: 1.2rem;
    color: var(--pup-maroon);
    font-weight: 600;
  }

  .data-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }

  .data-table th,
  .data-table td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd;
  }

  .data-table th {
    background-color: #f8f8f8;
    font-weight: 600;
    color: var(--pup-maroon);
  }

  .data-table tr:nth-child(even) {
    background-color: #fafafa;
  }

  .data-table tr:hover {
    background-color: #f5f5f5;
  }

  .calculations {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
    margin-top: 20px;
  }

  .calc-card {
    background: #f8f8f8;
    padding: 15px;
    border-radius: 6px;
    display: flex;
    flex-direction: column;
    gap: 5px;
  }

  .calc-label {
    font-size: 0.9rem;
    color: #666;
  }

  .calc-value {
    font-size: 1.2rem;
    color: var(--pup-maroon);
    font-weight: 600;
  }

  .grand-total-card {
    background: #f8f8f8;
    color: inherit;
  }

  .grand-total-card .calc-label {
    color: #666;
    font-weight: inherit;
  }

  .grand-total-card .calc-value {
    color: var(--pup-maroon);
    font-size: 1.2rem;
    font-weight: 600;
  }

  .grand-total-cell {
    font-weight: 600;
  }

  .grand-percentage-cell {
    font-weight: 600;
  }

  #chartView {
    padding: 20px;
    background: white;
    border-radius: 8px;
    margin-top: 20px;
  }

  .chart-container {
    width: 100%;
    height: 400px;
    margin-top: 20px;
  }

  /* Add styles for cell selection */
  .data-table td.selected {
    background-color: rgba(128, 0, 0, 0.1) !important;
    position: relative;
  }

  .data-table td.selected::after {
    content: '✓';
    position: absolute;
    top: 2px;
    right: 2px;
    color: var(--pup-maroon);
    font-weight: bold;
  }

  .calculation-controls {
    margin-top: 20px;
    padding: 15px;
    background-color: #f8f8f8;
    border-radius: 6px;
    display: none;
  }

  .calculation-controls.active {
    display: block;
  }

  .selected-cells {
    margin: 10px 0;
    padding: 10px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    max-height: 100px;
    overflow-y: auto;
  }

  .calc-buttons {
    display: flex;
    gap: 10px;
    margin-top: 10px;
  }

  .calc-btn {
    padding: 8px 16px;
    background-color: var(--pup-maroon);
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .calc-btn:hover {
    background-color: var(--maroon-light);
  }

  .calc-result {
    margin-top: 10px;
    font-weight: bold;
    color: var(--pup-maroon);
  }

  .campus-controls {
    background: white;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
  }

  .campus-btn {
    padding: 8px 16px;
    background-color: white;
    color: var(--pup-maroon);
    border: 2px solid var(--pup-maroon);
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s;
  }

  .campus-btn:hover {
    background-color: var(--pup-light);
  }

  .campus-btn.active {
    background-color: var(--pup-maroon);
    color: white;
  }

  .campus-summary {
    margin-top: 20px;
  }

  .stats-header {
    background-color: var(--pup-maroon);
    color: white;
    padding: 1rem;
    border-radius: 8px 8px 0 0;
    margin-bottom: 0;
  }

  .stats-table {
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .stats-table th {
    background-color: #f4f4f4;
    color: var(--pup-maroon);
    font-weight: 600;
    text-align: left;
    padding: 12px;
    border-bottom: 2px solid var(--pup-maroon);
  }

  .stats-table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
  }

  .stats-table tr:last-child td {
    border-bottom: none;
  }

  .stats-table tr:hover {
    background-color: #f8f8f8;
  }

  .stats-footer {
    background-color: #f4f4f4;
    font-weight: 600;
  }

  .percentage-cell {
    color: var(--pup-maroon);
  }

  .count-cell {
    text-align: right;
    font-family: monospace;
    font-size: 1.1em;
  }

  /* Filter Controls Styling */
  .filter-controls {
    border: 1px solid #e0e0e0;
  }

  .filter-group label {
    font-size: 0.9rem;
    color: var(--pup-maroon);
  }

  .filter-group select {
    font-size: 0.9rem;
    transition: border-color 0.2s;
  }

  .filter-group select:focus {
    outline: none;
    border-color: var(--pup-maroon);
    box-shadow: 0 0 0 2px rgba(128, 0, 0, 0.1);
  }

  .filter-actions button {
    font-size: 0.9rem;
    transition: background-color 0.2s;
  }

  .filter-actions button:hover {
    background: #5a6268 !important;
    transform: translateY(-1px);
  }

  @media (max-width: 1200px) {
    .controls-grid {
      grid-template-columns: 1fr 1fr;
    }
  }
  @media (max-width: 992px) {
    .controls-grid {
      grid-template-columns: 1fr;
    }
    .step-navigation {
      flex-direction: column;
      gap: 8px;
    }
    .data-view, .dataset-info {
      padding: 10px;
    }
    .calculations {
      grid-template-columns: 1fr;
    }
    .chart-container {
      height: 300px;
    }
  }
  @media (max-width: 576px) {
    .controls-grid, .calculations {
      grid-template-columns: 1fr;
    }
    .step-navigation {
      flex-direction: column;
      gap: 6px;
    }
    .data-table th, .data-table td {
      padding: 6px;
      font-size: 12px;
    }
    .data-view, .dataset-info {
      padding: 5px;
    }
    .chart-container {
      height: 200px;
    }
    .modal-content {
      padding: 1rem;
      max-width: 98vw;
    }
  }
  .table-responsive {
    width: 100%;
    overflow-x: auto;
  }

  /* Modal Styles */
  .modal-container {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
  }

  .modal-container.show {
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .modal-content {
    background-color: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 90%;
    max-width: 500px;
    position: relative;
  }

  .modal-step h3 {
    color: var(--pup-maroon);
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
    border-bottom: 2px solid var(--pup-maroon);
    padding-bottom: 0.5rem;
  }

  .form-select, .form-control {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin-top: 5px;
    margin-bottom: 15px;
  }

  .btn-secondary {
    background-color: #6c757d;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    margin-left: 10px;
  }

  .btn-secondary:hover {
    background-color: #5a6268;
  }

  .modal-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
  }

  .export-controls {
    display: flex;
    gap: 10px;
    align-items: center;
  }

  .export-controls select {
    padding: 8px;
    border-radius: 4px;
    border: 1px solid #ddd;
    font-size: 14px;
    min-width: 150px;
  }

  .btn-export {
    background-color: var(--pup-maroon);
    color: white;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    transition: background-color 0.2s;
  }

  .btn-export:hover {
    background-color: var(--maroon-light);
  }
  
  /* Chart title styles */
  #chartTitle {
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
  }
  
  #chartTitleText {
    text-transform: capitalize;
  }
  
  #chartSubtitle {
    font-style: italic;
  }
</style>

<h1 class="page-title">Data Analysis</h1>

<!-- Multi-dataset Information -->
<div class="dataset-info" style="background: white; border-radius: 8px; padding: 15px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
  <div style="display: flex; flex-direction: column; gap: 10px;">
    <div>
      <span style="font-weight: 600; color: var(--pup-maroon);">Selected Datasets:</span>
      <ul style="margin:0; padding-left:18px;">
        @foreach($selectedDatasets as $ds)
          <li>{{ $ds->school_year }} {{ $ds->semester_name }} - {{ $ds->campus_name }} ({{ $ds->file_name }})</li>
        @endforeach
      </ul>
    </div>
    @if(!empty($request->programs))
      <div>
        <span style="font-weight: 600; color: var(--pup-maroon);">Programs:</span>
        <span>{{ count($request->programs) }} selected</span>
      </div>
    @endif
    <div>
      <span style="font-weight: 600; color: var(--pup-maroon);">Total Files:</span>
      <span>{{ count($selectedDatasets) }}</span>
    </div>
  </div>
</div>

<!-- Step-by-step navigation -->
<div class="step-navigation">
  <form action="{{ route('genderdata.page') }}" method="GET" style="display: inline;">
    <input type="hidden" name="dataset_id" value="{{ isset($selectedDatasets[0]) ? $selectedDatasets[0]->upload_id : '' }}">
    @if($request->campuses)
      @foreach($request->campuses as $campus)
        <input type="hidden" name="campuses[]" value="{{ $campus }}">
      @endforeach
    @endif
    @if($request->school_years)
      @foreach($request->school_years as $year)
        <input type="hidden" name="school_years[]" value="{{ $year }}">
      @endforeach
    @endif
    @if($request->programs)
      @foreach($request->programs as $program)
        <input type="hidden" name="programs[]" value="{{ $program }}">
      @endforeach
    @endif
    @if($request->metrics)
      @foreach($request->metrics as $metric)
        <input type="hidden" name="metrics[]" value="{{ $metric }}">
      @endforeach
    @endif
    <input type="hidden" name="data_type" value="{{ $request->data_type }}">
    <button type="submit" class="nav-link {{ request()->routeIs('genderdata.page') ? 'active' : '' }}">
      Step 1: Datasets
    </button>
  </form>

  <form action="{{ route('genderdata.variable') }}" method="GET" style="display: inline;">
    <input type="hidden" name="dataset_id" value="{{ isset($selectedDatasets[0]) ? $selectedDatasets[0]->upload_id : '' }}">
    @if($request->campuses)
      @foreach($request->campuses as $campus)
        <input type="hidden" name="campuses[]" value="{{ $campus }}">
      @endforeach
    @endif
    @if($request->school_years)
      @foreach($request->school_years as $year)
        <input type="hidden" name="school_years[]" value="{{ $year }}">
      @endforeach
    @endif
    @if($request->programs)
      @foreach($request->programs as $program)
        <input type="hidden" name="programs[]" value="{{ $program }}">
      @endforeach
    @endif
    @if($request->metrics)
      @foreach($request->metrics as $metric)
        <input type="hidden" name="metrics[]" value="{{ $metric }}">
      @endforeach
    @endif
    <input type="hidden" name="data_type" value="{{ $request->data_type }}">
    <button type="submit" class="nav-link {{ request()->routeIs('genderdata.variable') ? 'active' : '' }}">
      Step 2: Select Variable
    </button>
  </form>

  <form action="{{ route('genderdata.step3') }}" method="GET" style="display: inline;">
    <input type="hidden" name="dataset_id" value="{{ isset($selectedDatasets[0]) ? $selectedDatasets[0]->upload_id : '' }}">
    @if($request->campuses)
      @foreach($request->campuses as $campus)
        <input type="hidden" name="campuses[]" value="{{ $campus }}">
      @endforeach
    @endif
    @if($request->school_years)
      @foreach($request->school_years as $year)
        <input type="hidden" name="school_years[]" value="{{ $year }}">
      @endforeach
    @endif
    @if($request->programs)
      @foreach($request->programs as $program)
        <input type="hidden" name="programs[]" value="{{ $program }}">
      @endforeach
    @endif
    @if($request->metrics)
      @foreach($request->metrics as $metric)
        <input type="hidden" name="metrics[]" value="{{ $metric }}">
      @endforeach
    @endif
    <input type="hidden" name="data_type" value="{{ $request->data_type }}">
    <button type="submit" class="nav-link {{ request()->routeIs('genderdata.step3') ? 'active' : '' }}">
      Step 3: Show Output
    </button>
  </form>
</div>

<input type="hidden" id="campuses-data" value="{{ json_encode($request->campuses ?? []) }}">
<input type="hidden" id="school-years-data" value="{{ json_encode($request->school_years ?? []) }}">
<input type="hidden" id="programs-data" value="{{ json_encode($request->programs ?? []) }}">
<input type="hidden" id="dataset-id" value="{{ isset($selectedDatasets[0]) ? $selectedDatasets[0]->upload_id : '' }}">

<div class="data-controls">
  <div class="controls-grid">
    <div class="control-group">
      <label class="control-label">Display Mode</label>
      <select id="displayMode" onchange="switchDisplayMode(this.value)">
        <option value="table">Table View</option>
        <option value="chart">Chart View</option>
      </select>
    </div>

    <div class="control-group">
      <label class="control-label">Calculate</label>
      <select id="calculation" onchange="handleCalculationChange(this.value)">
        <option value="none">Select Operation</option>
        <option value="add">Add Program Values</option>
        <option value="subtract">Subtract Program Values</option>
      </select>
    </div>

    <div class="control-group">
      <label class="control-label">Export Format</label>
      <div class="export-controls">
        <select id="exportFormat" class="form-select" onchange="handleExportFormatChange(this.value)">
          <option value="pdf" id="pdfOption">Export as PDF</option>
          <option value="xlsx" id="xlsxOption">Export as Excel</option>
          <option value="doc" id="docOption">Export as DOC</option>
          <option value="jpg" id="jpgOption" style="display: none;">Save Chart as JPG Image</option>
        </select>
        <button type="button" onclick="handleExport()" class="btn-export">Export</button>
      </div>
    </div>
    <!-- Add CSRF token for AJAX requests -->
    <input type="hidden" name="_token" id="csrf_token" value="{{ csrf_token() }}"
  </div>
</div>



<div id="tableView" class="data-view">
  <div class="view-header">
    <h2 class="view-title">Gender Statistics</h2>
  </div>

  {{-- Filter Controls for Multiple Campuses/Metrics --}}
  @if((isset($isGroupedView) && $isGroupedView && ((count($request->campuses ?? []) > 1) || (count($request->metrics ?? []) > 1))) || (!isset($isGroupedView) && ((count($request->campuses ?? []) > 1) || (count($request->metrics ?? []) > 1))))
  <div class="filter-controls" style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
    <div style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
      @if(isset($selectedDatasets) && count($selectedDatasets) > 1)
      <div class="filter-group" style="min-width: 200px;">
        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: var(--pup-maroon);">Filter by Campus:</label>
        <select id="campusFilter" onchange="applyFilters()" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
          <option value="all">All Campuses</option>
          @php
            $campusNames = collect($selectedDatasets)->pluck('campus_name')->unique()->sort()->values();
          @endphp
          @foreach($campusNames as $campus)
            <option value="{{ $campus }}">{{ $campus }}</option>
          @endforeach
        </select>
      </div>
      @endif

      @if(count($request->metrics ?? []) > 1)
      <div class="filter-group" style="min-width: 200px;">
        <label style="display: block; margin-bottom: 5px; font-weight: 600; color: var(--pup-maroon);">Show Metric:</label>
        <select id="metricFilter" onchange="applyFilters()" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
          <option value="all">All Metrics</option>
          @if(in_array('male_count', $request->metrics ?? []))
            <option value="male_count">Male Count</option>
          @endif
          @if(in_array('male_percentage', $request->metrics ?? []))
            <option value="male_percentage">Male Percentage</option>
          @endif
          @if(in_array('female_count', $request->metrics ?? []))
            <option value="female_count">Female Count</option>
          @endif
          @if(in_array('female_percentage', $request->metrics ?? []))
            <option value="female_percentage">Female Percentage</option>
          @endif
        </select>
      </div>
      @endif

      <div class="filter-actions" style="margin-left: auto;">
        <button type="button" onclick="resetFilters()" style="padding: 8px 16px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer;">
          Reset Filters
        </button>
      </div>

    </div>
  </div>
  @endif

  {{-- Dynamic summary cards based on selected metrics --}}
<div class="calculations" style="margin-bottom: 20px;" id="summaryCardsContainer">
  {{-- Summary cards will be rendered by JS for campus filtering --}}
</div>

<script>
// --- CAMPUS FILTER TABLE/SUMMARY RENDERING PATCH ---
// Helper: get current campus filter value
function getSelectedCampus() {
  const campusFilter = document.getElementById('campusFilter');
  return campusFilter ? campusFilter.value : 'all';
}

// Helper: get metrics
function getSelectedMetrics() {
  return phpVars.metrics || [];
}

// Helper: get data for current campus selection
function getCurrentProgramStats() {
  const campus = getSelectedCampus();
  if (campus !== 'all' && phpVars.campusProgramStats && phpVars.campusProgramStats[campus]) {
    // campusProgramStats[campus] is likely an object keyed by program name, convert to array
    const statsObj = phpVars.campusProgramStats[campus];
    return Object.keys(statsObj).map(program_name => {
      return {
        program_name,
        male_count: statsObj[program_name].total_male_count || statsObj[program_name].male_count || 0,
        male_percentage: statsObj[program_name].avg_male_percentage || statsObj[program_name].male_percentage || 0,
        female_count: statsObj[program_name].total_female_count || statsObj[program_name].female_count || 0,
        female_percentage: statsObj[program_name].avg_female_percentage || statsObj[program_name].female_percentage || 0
      };
    });
  }
  // Fallback: all campuses
  return phpVars.programStats || [];
}

// Render summary cards for current campus selection
function renderSummaryCards() {
  const stats = getCurrentProgramStats();
  const metrics = getSelectedMetrics();
  const hasMaleCount = metrics.includes('male_count');
  const hasFemaleCount = metrics.includes('female_count');
  const hasMalePercent = metrics.includes('male_percentage');
  const hasFemalePercent = metrics.includes('female_percentage');
  const hasGrandTotal = metrics.includes('grand_total');
  const hasGrandPercent = metrics.includes('grand_percentage');
  const hasCount = hasMaleCount || hasFemaleCount || hasGrandTotal;
  const hasPercent = hasMalePercent || hasFemalePercent || hasGrandPercent;
  const container = document.getElementById('summaryCardsContainer');
  if (!container) return;

  let html = '';
  if (hasCount) {
    const totalMale = stats.reduce((sum, s) => sum + (parseInt(s.male_count) || 0), 0);
    const totalFemale = stats.reduce((sum, s) => sum + (parseInt(s.female_count) || 0), 0);
    const totalGrand = stats.reduce((sum, s) => sum + (parseInt(s.grand_total) || parseInt(s.male_count) + parseInt(s.female_count) || 0), 0);
    const totalCount = totalMale + totalFemale;
    const programCount = stats.length;
    const avg = programCount > 0 ? Math.round(totalCount / programCount) : 0;
    
    if (hasMaleCount) {
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Total Male</span><span class=\"calc-value\">${totalMale.toLocaleString()}</span></div>`;
    }
    if (hasFemaleCount) {
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Total Female</span><span class=\"calc-value\">${totalFemale.toLocaleString()}</span></div>`;
    }
    if (hasGrandTotal) {
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Grand Total</span><span class=\"calc-value\">${totalGrand.toLocaleString()}</span></div>`;
    }
    html += `<div class=\"calc-card\"><span class=\"calc-label\">Programs</span><span class=\"calc-value\">${programCount}</span></div>`;
    if (!hasGrandTotal) {
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Average per Program</span><span class=\"calc-value\">${avg.toLocaleString()}</span></div>`;
    }
  } else if (hasPercent) {
    // Calculate separate totals for Male and Female
    const totalMale = stats.reduce((sum, s) => sum + (parseInt(s.male_count) || 0), 0);
    const totalFemale = stats.reduce((sum, s) => sum + (parseInt(s.female_count) || 0), 0);
    
    // Calculate max percentages for individual programs (separate calculation)
    const maxMalePercent = stats.length > 0 && totalMale > 0 ? Math.max(...stats.map(s => {
      const maleCount = parseInt(s.male_count) || 0;
      return ((maleCount / totalMale) * 100);
    })) : 0;
    const maxFemalePercent = stats.length > 0 && totalFemale > 0 ? Math.max(...stats.map(s => {
      const femaleCount = parseInt(s.female_count) || 0;
      return ((femaleCount / totalFemale) * 100);
    })) : 0;
    
    // Show separate percentage information
    if (hasMalePercent) {
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Total Male</span><span class=\"calc-value\">${totalMale.toLocaleString()}</span></div>`;
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Highest Male %</span><span class=\"calc-value\">${maxMalePercent.toFixed(2)}%</span></div>`;
    }
    if (hasFemalePercent) {
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Total Female</span><span class=\"calc-value\">${totalFemale.toLocaleString()}</span></div>`;
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Highest Female %</span><span class=\"calc-value\">${maxFemalePercent.toFixed(2)}%</span></div>`;
    }
    if (hasGrandPercent) {
      const totalGrandCount = stats.reduce((sum, s) => sum + (parseInt(s.grand_total) || parseInt(s.male_count) + parseInt(s.female_count) || 0), 0);
      html += `<div class=\"calc-card\"><span class=\"calc-label\">Grand Total</span><span class=\"calc-value\">${totalGrandCount.toLocaleString()}</span></div>`;
      html += `<div class=\"calc-card\"><span class=\"calc-label\">All Programs</span><span class=\"calc-value\">100%</span></div>`;
    }
    html += `<div class=\"calc-card\"><span class=\"calc-label\">Programs</span><span class=\"calc-value\">${stats.length}</span></div>`;
  } else {
    html += `<div class=\"calc-card\"><span class=\"calc-label\">Programs</span><span class=\"calc-value\">${stats.length}</span></div>`;
  }
  container.innerHTML = html.replace(/\\"/g, '"');
}

// Render table rows for current campus selection
function renderTableRows() {
  const stats = getCurrentProgramStats();
  const metrics = getSelectedMetrics();
  const tbody = document.querySelector('#statisticsTable tbody');
  if (!tbody) return;
  let html = '';
  // Get campus total for percentage calculation
  const campus = getSelectedCampus();
  let campusTotal = 0;
  if (campus !== 'all' && phpVars.campusTotals && phpVars.campusTotals[campus]) {
    campusTotal = phpVars.campusTotals[campus];
  } else {
    campusTotal = (phpVars.total_male_count || 0) + (phpVars.total_female_count || 0);
  }
  // Calculate total counts separately for Male and Female from selected programs only
  const totalMaleFromSelectedPrograms = stats.reduce((sum, s) => sum + (parseInt(s.male_count) || 0), 0);
  const totalFemaleFromSelectedPrograms = stats.reduce((sum, s) => sum + (parseInt(s.female_count) || 0), 0);
  
  stats.forEach(stat => {
    html += '<tr>';
    html += `<td><strong>${stat.program_name || stat.Name || 'Unknown Program'}</strong></td>`;
    
    const maleCount = parseInt(stat.male_count) || 0;
    const femaleCount = parseInt(stat.female_count) || 0;
    
    if (metrics.includes('male_count')) {
      html += `<td class=\"text-center count-cell\">${maleCount.toLocaleString()}</td>`;
    }
    if (metrics.includes('male_percentage')) {
      // Calculate male percentage as (male count / grand total) * 100
      const grandTotal = parseInt(stat.grand_total) || (maleCount + femaleCount);
      const malePercent = grandTotal > 0 ? ((maleCount / grandTotal) * 100).toFixed(2) : '0.00';
      html += `<td class=\"text-center percentage-cell\">${malePercent}%</td>`;
    }
    if (metrics.includes('female_count')) {
      html += `<td class=\"text-center count-cell\">${femaleCount.toLocaleString()}</td>`;
    }
    if (metrics.includes('female_percentage')) {
      // Calculate female percentage as (female count / grand total) * 100
      const grandTotal = parseInt(stat.grand_total) || (maleCount + femaleCount);
      const femalePercent = grandTotal > 0 ? ((femaleCount / grandTotal) * 100).toFixed(2) : '0.00';
      html += `<td class=\"text-center percentage-cell\">${femalePercent}%</td>`;
    }
    if (metrics.includes('grand_total')) {
      const grandTotal = parseInt(stat.grand_total) || (maleCount + femaleCount);
      html += `<td class=\"text-center count-cell\">${grandTotal.toLocaleString()}</td>`;
    }
    if (metrics.includes('grand_percentage')) {
      const grandPercent = stat.grand_percentage || 100.00;
      html += `<td class=\"text-center percentage-cell\">${parseFloat(grandPercent).toFixed(2)}%</td>`;
    }
    html += '</tr>';
  });
  tbody.innerHTML = html;
}

// Patch applyFilters to re-render table and summary
const _origApplyFilters = window.applyFilters;
window.applyFilters = function() {
  renderTableRows();
  renderSummaryCards();
  if (_origApplyFilters) _origApplyFilters();
};

// Debug function to check table headers
function debugTableHeaders() {
  const table = document.getElementById('statisticsTable');
  if (!table) return;
  
  const headers = table.querySelectorAll('thead th');
  console.log('=== TABLE HEADERS DEBUG ===');
  headers.forEach((header, index) => {
    console.log(`Header ${index}: "${header.textContent.toLowerCase().trim()}"`);
  });
  console.log('=== END HEADERS DEBUG ===');
}

// Initial render on page load
document.addEventListener('DOMContentLoaded', function() {
  renderTableRows();
  renderSummaryCards();
  debugTableHeaders(); // Add debugging on page load
});
</script>

  <div class="table-responsive">
    <table class="data-table" id="statisticsTable">
      <thead>
        <tr>
          <th>Name</th>
          @if(in_array('male_count', $request->metrics ?? []))
            <th class="text-center">Male Count</th>
          @endif
          @if(in_array('male_percentage', $request->metrics ?? []))
            <th class="text-center">Male %</th>
          @endif
          @if(in_array('female_count', $request->metrics ?? []))
            <th class="text-center">Female Count</th>
          @endif
          @if(in_array('female_percentage', $request->metrics ?? []))
            <th class="text-center">Female %</th>
          @endif
          @if(in_array('grand_total', $request->metrics ?? []))
            <th class="text-center">Grand Total</th>
          @endif
          @if(in_array('grand_percentage', $request->metrics ?? []))
            <th class="text-center">Grand %</th>
          @endif
        </tr>
      </thead>
      <tbody>
        {{-- Table rows will be rendered by JS for campus filtering --}}
      </tbody>
    </table>
  </div>

</div>

<div id="chartView" class="data-view" style="display: none;">
  <div class="view-header">
    <h2 class="view-title">Data Visualization</h2>
  </div>
  
  <!-- Chart Controls -->
  <div class="chart-controls" style="margin-bottom: 20px; display: flex; gap: 20px; align-items: center; justify-content: flex-start;">
    <div class="control-group" style="min-width: 150px;">
      <label class="control-label" style="display: block; margin-bottom: 5px; font-weight: 500;">Chart Type</label>
      <select id="chartType" onchange="updateChart(this.value)" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        <option value="bar">Bar Chart</option>
        <option value="horizontalBar">Horizontal Bar Chart</option>
        <option value="line">Line Chart</option>
        <option value="pie">Pie Chart</option>
        <option value="doughnut">Doughnut Chart</option>
        <option value="polarArea">Polar Area Chart</option>
        <option value="radar">Radar Chart</option>
        <option value="scatter">Scatter Plot</option>
        <option value="bubble">Bubble Chart</option>
      </select>
    </div>

    <div class="control-group" id="chartMetricGroupInView" style="min-width: 150px;">
      <label class="control-label" style="display: block; margin-bottom: 5px; font-weight: 500;">Chart Metric</label>
      <select id="chartMetricInView" onchange="updateChartMetric(this.value)" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        @if(in_array('male_count', $request->metrics ?? []))
          <option value="male_count">Male Count</option>
        @endif
        @if(in_array('male_percentage', $request->metrics ?? []))
          <option value="male_percentage">Male Percentage</option>
        @endif
        @if(in_array('female_count', $request->metrics ?? []))
          <option value="female_count">Female Count</option>
        @endif
        @if(in_array('female_percentage', $request->metrics ?? []))
          <option value="female_percentage">Female Percentage</option>
        @endif
      </select>
    </div>
  </div>
  
  <!-- Dynamic Chart Title -->
  <div id="chartTitle" style="text-align: center; margin-bottom: 15px;">
    <h3 style="color: var(--pup-maroon); margin: 0; font-size: 1.3rem; font-weight: 600;">
      <span id="chartTitleText">
        @php
          // Debug: Let's see what data we have
          $campusText = '';
          $schoolYearText = '';
          
          // Try to get campus information from multiple possible sources
          if (!empty($request->campuses)) {
              $campusText = implode(', ', $request->campuses);
          } elseif (isset($dataset->campus_id)) {
              // Try to get campus through relationship
              try {
                  if ($dataset->campus) {
                      $campusText = $dataset->campus->campus_name ?? '';
                  }
              } catch (Exception $e) {
                  // Relationship might not be loaded, try direct lookup
                  $campus = \App\Models\Campus::find($dataset->campus_id);
                  $campusText = $campus ? $campus->campus_name : '';
              }
          }
          
          // Try to get school year information from multiple possible sources
          if (!empty($request->school_years)) {
              $schoolYearText = implode(', ', $request->school_years);
          } elseif (isset($dataset->school_year_id)) {
              // Try to get school year through relationship
              try {
                  if ($dataset->schoolYear) {
                      $schoolYearText = $dataset->schoolYear->school_year ?? '';
                  } elseif ($dataset->school_year) {
                      $schoolYearText = $dataset->school_year->school_year ?? $dataset->school_year;
                  }
              } catch (Exception $e) {
                  // Relationship might not be loaded, try direct lookup
                  $schoolYear = \App\Models\SchoolYear::find($dataset->school_year_id);
                  $schoolYearText = $schoolYear ? $schoolYear->school_year : '';
              }
          }
          
          // Combine campus and school year
          $titleParts = array_filter([$campusText, $schoolYearText]);
          $combinedTitle = !empty($titleParts) ? implode(' • ', $titleParts) : '';
        @endphp
        
        @if(!empty($combinedTitle))
          {{ $combinedTitle }}
        @else
          Gender Data Visualization
        @endif
      </span>
    </h3>
    <p style="margin: 5px 0 0 0; color: #666; font-size: 0.9rem;">
      <span id="chartSubtitle">
        @if(!empty($combinedTitle))
          Bar Chart
        @else
          All Data • Bar Chart
        @endif
      </span>
    </p>
  </div>
  
  <div class="chart-container">
    <canvas id="dataChart"></canvas>
    <div id="chartLabelTip" style="display:none; color:#800000; font-size:0.95em; margin-top:8px; text-align:center;">
      Tip: Hover segments or use the legend to view values for large datasets.
    </div>
  </div>
</div>

<!-- Calculation Modal -->
<div id="calculationModal" class="modal-container">
    <div class="modal-content">
        <div class="modal-step">
            <h3>Program Calculation</h3>
            <div class="form-group">
                <label for="baseProgram">Base Program:</label>
                <select id="baseProgram" class="form-select">
                    <option value="">Select base program</option>
                    @foreach($programStats as $stat)
                        @php
                            $programName = is_array($stat) ? ($stat['program_name'] ?? '') : ($stat->program_name ?? '');
                            $maleCount = is_array($stat) ? ($stat['total_male_count'] ?? 0) : ($stat->total_male_count ?? 0);
                            $femaleCount = is_array($stat) ? ($stat['total_female_count'] ?? 0) : ($stat->total_female_count ?? 0);
                            $count = $maleCount + $femaleCount;
                            $percentage = $totalGender > 0 ? ($count / $totalGender * 100) : 0;
                        @endphp
                        <option value="{{ $programName }}"
                                data-count="{{ $count }}"
                                data-percentage="{{ $percentage }}"
                                data-male-count="{{ $maleCount }}"
                                data-female-count="{{ $femaleCount }}"
                                data-male-percentage="{{ is_array($stat) ? ($stat['avg_male_percentage'] ?? 0) : ($stat->avg_male_percentage ?? 0) }}"
                                data-female-percentage="{{ is_array($stat) ? ($stat['avg_female_percentage'] ?? 0) : ($stat->avg_female_percentage ?? 0) }}">
                            {{ $programName }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label for="metricType">Metric:</label>
                <select id="metricType" class="form-select">
                    <option value="">Select a metric</option>
                    @if(in_array('male_count', $request->metrics ?? []))
                        <option value="male_count">Male Count</option>
                    @endif
                    @if(in_array('male_percentage', $request->metrics ?? []))
                        <option value="male_percentage">Male Percentage</option>
                    @endif
                    @if(in_array('female_count', $request->metrics ?? []))
                        <option value="female_count">Female Count</option>
                    @endif
                    @if(in_array('female_percentage', $request->metrics ?? []))
                        <option value="female_percentage">Female Percentage</option>
                    @endif
                </select>
            </div>
            
            <div class="form-group">
                <label for="resultName">Result Name:</label>
                <input type="text" id="resultName" class="form-control" placeholder="Enter a name for the calculation result">
            </div>
            
            <div class="form-group">
                <label for="comparisonProgram">Comparison Program:</label>
                <select id="comparisonProgram" class="form-select">
                    <option value="">Select comparison program</option>
                    @foreach($programStats as $stat)
                        @php
                            $programName = is_array($stat) ? ($stat['program_name'] ?? '') : ($stat->program_name ?? '');
                            $maleCount = is_array($stat) ? ($stat['total_male_count'] ?? 0) : ($stat->total_male_count ?? 0);
                            $femaleCount = is_array($stat) ? ($stat['total_female_count'] ?? 0) : ($stat->total_female_count ?? 0);
                            $count = $maleCount + $femaleCount;
                            $percentage = $totalGender > 0 ? ($count / $totalGender * 100) : 0;
                        @endphp
                        <option value="{{ $programName }}"
                                data-count="{{ $count }}"
                                data-percentage="{{ $percentage }}"
                                data-male-count="{{ $maleCount }}"
                                data-female-count="{{ $femaleCount }}"
                                data-male-percentage="{{ is_array($stat) ? ($stat['avg_male_percentage'] ?? 0) : ($stat->avg_male_percentage ?? 0) }}"
                                data-female-percentage="{{ is_array($stat) ? ($stat['avg_female_percentage'] ?? 0) : ($stat->avg_female_percentage ?? 0) }}">
                            {{ $programName }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="modal-buttons">
                <button class="btn btn-secondary" onclick="hideCalculationModal()">Cancel</button>
                <button class="btn btn-primary" onclick="performCalculation()">Calculate</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts at bottom -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<script>
// Register the datalabels plugin globally
Chart.register(ChartDataLabels);

// Test if plugin is properly loaded
console.log('Chart.js version:', Chart.version);
console.log('ChartDataLabels plugin:', ChartDataLabels);
console.log('Registered plugins:', Chart.registry.plugins.items);
</script>
<script>
// Initialize variables
let allData = {
    programStats: [],
    metrics: [],
    totalGender: 0,
    dataType: '',
    exportData: {
        dataset_id: '',
        campuses: [],
        school_years: [],
        programs: []
    }
};
let dataChart = null;
let currentOperation = '';

document.addEventListener('DOMContentLoaded', function() {
    try {
        const phpData = '{!! $phpVarsJson !!}';
        if (phpData) {
            allData = JSON.parse(phpData);
            console.log('Loaded data:', allData);
            
            // Create campus-program mapping for filtering
            createCampusProgramMapping();
        } else {
            console.warn('No PHP data available');
        }
        
        // Initialize selected chart metric to the first available metric
        const chartMetricSelect = document.getElementById('chartMetricInView');
        if (chartMetricSelect && chartMetricSelect.options.length > 0) {
            window.selectedChartMetric = chartMetricSelect.value;
        }
        
        switchDisplayMode('table');
    } catch (e) {
        console.error('Error parsing PHP data:', e);
    }
});

// Create campus-program mapping based on selected campuses and programs
function createCampusProgramMapping() {
  // Build a real mapping from selectedDatasets (from PHP)
  if (!allData.selectedDatasets || !allData.programStats) {
    console.log('No selected dataset or program data available for mapping');
    return;
  }
  const campusToPrograms = {};
  // For each campus, collect only the programs that belong to its datasets
  allData.selectedDatasets.forEach(ds => {
    if (!campusToPrograms[ds.campus_name]) campusToPrograms[ds.campus_name] = [];
    // Find all programs for this dataset/campus
    if (ds.programs && Array.isArray(ds.programs)) {
      ds.programs.forEach(prog => {
        if (!campusToPrograms[ds.campus_name].includes(prog)) {
          campusToPrograms[ds.campus_name].push(prog);
        }
      });
    }
  });
  allData.campusProgramMapping = campusToPrograms;
  console.log('Campus-Program Mapping:', allData.campusProgramMapping);
}

// Switch between table and chart views
function switchDisplayMode(mode) {
    document.getElementById('tableView').style.display = mode === 'table' ? 'block' : 'none';
    document.getElementById('chartView').style.display = mode === 'chart' ? 'block' : 'none';
    
    // Show/hide metric selector in chart view based on available metrics
    const chartMetricGroupInView = document.getElementById('chartMetricGroupInView');
    const chartMetricInView = document.getElementById('chartMetricInView');
    if (chartMetricGroupInView && chartMetricInView) {
        const hasMultipleMetrics = chartMetricInView.options.length > 1;
        chartMetricGroupInView.style.display = (mode === 'chart' && hasMultipleMetrics) ? 'block' : 'none';
    }
    
    // Handle export options visibility based on view mode
    const jpgOption = document.getElementById('jpgOption');
    const pdfOption = document.getElementById('pdfOption');
    const xlsxOption = document.getElementById('xlsxOption');
    const docOption = document.getElementById('docOption');
    const exportFormat = document.getElementById('exportFormat');
    
    if (mode === 'chart') {
        // Chart view: show only Save Chart as Image
        if (jpgOption) jpgOption.style.display = '';
        if (pdfOption) pdfOption.style.display = 'none';
        if (xlsxOption) xlsxOption.style.display = 'none';
        if (docOption) docOption.style.display = 'none';
        // Switch to jpg if currently selected option is not available
        if (exportFormat && ['pdf', 'xlsx', 'doc'].includes(exportFormat.value)) {
            exportFormat.value = 'jpg';
        }
    } else {
        // Table view: show PDF, Excel, DOC but hide Save Chart as Image
        if (jpgOption) jpgOption.style.display = 'none';
        if (pdfOption) pdfOption.style.display = '';
        if (xlsxOption) xlsxOption.style.display = '';
        if (docOption) docOption.style.display = '';
        // Switch to pdf if currently selected option is not available
        if (exportFormat && exportFormat.value === 'jpg') {
            exportFormat.value = 'pdf';
        }
    }
    
    if (mode === 'chart') {
        const chartType = document.getElementById('chartType').value;
        // Update chart title when switching to chart view
        updateChartTitle();
        updateChart(chartType);
    }
}

// Process data for charts
function processTableData() {
    try {
        // Get data directly from the table
        const table = document.getElementById('statisticsTable');
        if (!table) {
            console.error('Statistics table not found');
            return null;
        }

        const headerCells = table.querySelectorAll('thead th');
        const headers = Array.from(headerCells).map(th => th.textContent.trim().toLowerCase());
        console.log('Table headers:', headers);
        
        const rows = table.querySelectorAll('tbody tr');
        if (rows.length === 0) {
            console.error('No data rows found in table');
            return null;
        }

        // Initialize arrays
        const labels = [];
        const counts = [];
        const percentages = [];
        const datasets = [];

        // Find column indices based on headers
        const countIndex = headers.findIndex(h => h.includes('count'));
        const percentageIndex = headers.findIndex(h => h.includes('percentage') || h.includes('%'));

        // Process each data row
        rows.forEach((row, index) => {
            try {
                const cells = row.cells;
                const programName = cells[0].textContent.trim();
                
                if (programName) {
                    labels.push(programName);
                    
                    if (countIndex !== -1) {
                        // Remove commas and convert to number
                        const countText = cells[countIndex].textContent.replace(/[,\s]/g, '');
                        const count = parseInt(countText);
                        if (isNaN(count)) {
                            console.warn(`Invalid count value for ${programName}:`, cells[countIndex].textContent);
                            counts.push(0);
                        } else {
                            counts.push(count);
                        }
                    }
                    
                    if (percentageIndex !== -1) {
                        // Remove % symbol and convert to number
                        const percentText = cells[percentageIndex].textContent.replace(/[%\s]/g, '');
                        const percent = parseFloat(percentText);
                        if (isNaN(percent)) {
                            console.warn(`Invalid percentage value for ${programName}:`, cells[percentageIndex].textContent);
                            percentages.push(0);
                        } else {
                            percentages.push(percent);
                        }
                    }
                }
            } catch (err) {
                console.error(`Error processing row ${index}:`, err);
            }
        });

        // Create datasets based on selected metric
        const selectedMetric = window.selectedChartMetric || document.getElementById('chartMetricInView')?.value || 'male_count';
        
        // Generate colors for each data point
        const generateColors = (count, alpha = 0.7) => {
            return Array.from({length: count}, (_, i) => 
                `hsla(${(i * 360 / count)}, 70%, 50%, ${alpha})`
            );
        };
        
        if ((selectedMetric === 'male_count' || selectedMetric === 'female_count') && countIndex !== -1 && counts.length > 0) {
            datasets.push({
                label: selectedMetric === 'male_count' ? 'Male Count' : 'Female Count',
                data: counts,
                backgroundColor: generateColors(counts.length, 0.7),
                borderColor: generateColors(counts.length, 1),
                borderWidth: 1,
                yAxisID: 'count'
            });
        } else if ((selectedMetric === 'male_percentage' || selectedMetric === 'female_percentage') && percentageIndex !== -1 && percentages.length > 0) {
            datasets.push({
                label: selectedMetric === 'male_percentage' ? 'Male Percentage' : 'Female Percentage',
                data: percentages,
                backgroundColor: generateColors(percentages.length, 0.7),
                borderColor: generateColors(percentages.length, 1),
                borderWidth: 1,
                yAxisID: 'percentage'
            });
        }

        // Only return data if we have at least one valid dataset
        if (datasets.length === 0) {
            console.error('No valid datasets could be created from table data');
            return null;
        }

        console.log('Processed table data:', {
            labels,
            counts,
            percentages,
            countIndex,
            percentageIndex,
            datasets: datasets.map(ds => ({
                label: ds.label,
                dataPoints: ds.data.length
            }))
        });

        return {
            labels: labels,
            datasets: datasets
        };
    } catch (error) {
        console.error('Error processing table data:', error);
        return null;
    }
}

// Update chart based on selected metric
function updateChartMetric(metric) {
    console.log('Chart metric changed to:', metric);
    // Store the selected metric for use in chart generation
    window.selectedChartMetric = metric;
    // Update chart title
    updateChartTitle();
    // Update the chart with current type
    const chartType = document.getElementById('chartType').value;
    updateChart(chartType);
}

// Update chart title dynamically
function updateChartTitle() {
    const chartType = document.getElementById('chartType')?.value || 'bar';
    
    // Chart type display names
    const chartTypeNames = {
        'bar': 'Bar Chart',
        'horizontalBar': 'Horizontal Bar Chart',
        'line': 'Line Chart', 
        'pie': 'Pie Chart',
        'doughnut': 'Doughnut Chart',
        'polarArea': 'Polar Area Chart',
        'radar': 'Radar Chart',
        'scatter': 'Scatter Plot',
        'bubble': 'Bubble Chart'
    };
    
    const chartTitleText = document.getElementById('chartTitleText');
    const chartSubtitle = document.getElementById('chartSubtitle');
    
    if (chartTitleText && chartSubtitle) {
        const chartName = chartTypeNames[chartType] || 'Chart';
        
        // Try to get campus and school year from PHP data
        let campusSchoolYear = '';
        if (typeof phpVars !== 'undefined' && phpVars.chartTitle && phpVars.chartTitle.combined) {
            campusSchoolYear = phpVars.chartTitle.combined;
        } else {
            // Fallback: get from the current title if it contains the info
            const currentTitle = chartTitleText.textContent.trim();
            if (currentTitle && 
                currentTitle !== 'Gender Data Visualization' && 
                !Object.values(chartTypeNames).includes(currentTitle)) {
                campusSchoolYear = currentTitle;
            }
        }
        
        // Set the title and subtitle
        if (campusSchoolYear) {
            chartTitleText.textContent = campusSchoolYear;
            chartSubtitle.textContent = chartName;
        } else {
            // Fallback if no campus/school year data available
            chartTitleText.textContent = 'Gender Data Visualization';
            chartSubtitle.textContent = chartName;
        }
        
        console.log('Chart title updated:', {
            title: chartTitleText.textContent,
            subtitle: chartSubtitle.textContent,
            chartType: chartType,
            phpData: typeof phpVars !== 'undefined' ? phpVars.chartTitle : 'not available'
        });
    }
}

// Update or create chart
function updateChart(type = 'bar') {
    try {
        console.log('Updating chart with type:', type);
        
        // Update chart title
        updateChartTitle();
        
        const canvas = document.getElementById('dataChart');
        if (!canvas) {
            console.error('Canvas element not found');
            return;
        }
        
        const ctx = canvas.getContext('2d');
        const chartData = processTableData();
        
        console.log('Chart data received:', chartData);
        
        if (!chartData || !chartData.datasets || chartData.datasets.length === 0) {
            console.error('Invalid chart data:', chartData);
            alert('No data available for chart. Please ensure the table has data.');
            return;
        }

        // Destroy existing chart if it exists
        if (dataChart) {
            dataChart.destroy();
        }

    // Configure chart options based on type and data
    // Show/hide tip for pie/doughnut/polarArea with too many segments
    const tipDiv = document.getElementById('chartLabelTip');
    if (['pie', 'doughnut', 'polarArea'].includes(type) && chartData.labels.length > 10) {
      if (tipDiv) tipDiv.style.display = '';
    } else {
      if (tipDiv) tipDiv.style.display = 'none';
    }
        const options = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        font: {
                            size: 12
                        },
                        boxWidth: 20
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            const label = context.dataset.label || '';
                            const value = context.parsed.y;
                            if (label.toLowerCase().includes('percentage')) {
                                return `${label}: ${value.toFixed(2)}%`;
                            }
                            return `${label}: ${value.toLocaleString()}`;
                        }
                    }
                },
                datalabels: {
                    display: function(context) {
                        // Smart display logic based on data count and chart type
                        const dataCount = context.chart.data.labels.length;
                        const chartType = context.chart.config.type;
                        
            // For pie/doughnut/polarArea, use dataset-specific configuration instead
            if (['pie', 'doughnut', 'polarArea'].includes(chartType)) {
              return false; // Use dataset-specific datalabels configuration
            }
                        
            // For bar charts, always show labels (font size will auto-adjust)
            if (chartType === 'bar' || chartType === 'horizontalBar') {
              return true;
            }
                        
                        // For line charts, show every nth label to avoid clutter
                        if (chartType === 'line') {
                            if (dataCount <= 6) return true;
                            if (dataCount <= 12) return context.dataIndex % 2 === 0; // Every 2nd
                            return context.dataIndex % 3 === 0; // Every 3rd
                        }
                        
                        // For scatter and bubble, limit to prevent overlap
                        if (['scatter', 'bubble'].includes(chartType)) {
                            return dataCount <= 10;
                        }
                        
                        // For radar, always show (usually not too many points)
                        if (chartType === 'radar') {
                            return dataCount <= 12;
                        }
                        
                        // Default: show if reasonable number of data points
                        return dataCount <= 6;
                    },
                    color: function(context) {
            // Always use black for bar charts for readability on white background
            const chartType = context.chart.config.type;
            if (chartType === 'bar' || context.chart.config.options.indexAxis === 'y') {
              return '#000';
            }
            // For pie/doughnut charts with labels outside, use black for better readability
            if (['pie', 'doughnut', 'polarArea'].includes(chartType)) {
              return '#000';
            }
            // Use white for other charts with many segments
            const dataCount = context.chart.data.labels.length;
            if (dataCount > 10) {
              return '#fff';
            }
            return '#000';
                    },
                    font: function(context) {
                        // Adjust font size based on data count
                        const dataCount = context.chart.data.labels.length;
                        let size = 14;
                        
                        if (dataCount > 15) size = 10;
                        else if (dataCount > 10) size = 12;
                        else if (dataCount > 6) size = 13;
                        
                        return {
                            weight: 'bold',
                            size: size
                        };
                    },
                    formatter: function(value, context) {
                        // For scatter and bubble charts, value is an object with x, y, r properties
                        if (value && typeof value === 'object' && 'y' in value) {
                            const yValue = value.y;
                            if (typeof yValue === 'number') {
                                // More aggressive formatting for complex charts
                                if (yValue >= 1000000) {
                                    return (yValue / 1000000).toFixed(0) + 'M';
                                } else if (yValue >= 1000) {
                                    return (yValue / 1000).toFixed(0) + 'K';
                                } else {
                                    return yValue.toString();
                                }
                            }
                            return yValue;
                        }
                        // For regular charts, value is a number
                        if (typeof value === 'number') {
                            const dataCount = context.chart.data.labels.length;
                            
                            // More aggressive abbreviation for charts with many data points
                            if (dataCount > 10) {
                                if (value >= 1000000) {
                                    return (value / 1000000).toFixed(0) + 'M';
                                } else if (value >= 1000) {
                                    return (value / 1000).toFixed(0) + 'K';
                                } else {
                                    return value.toString();
                                }
                            } else {
                                // Standard formatting for fewer data points
                                if (value >= 1000000) {
                                    return (value / 1000000).toFixed(1) + 'M';
                                } else if (value >= 1000) {
                                    return (value / 1000).toFixed(1) + 'K';
                                } else {
                                    return value.toString();
                                }
                            }
                        }
                        return value;
                    },
                    anchor: function(context) {
                        // Adjust label position based on chart type and data count
                        const chartType = context.chart.config.type;
                        const dataCount = context.chart.data.labels.length;
                        
                        if (['pie', 'doughnut', 'polarArea'].includes(chartType)) {
                            // Place labels outside the pie chart for better readability
                            return 'end';
                        }
                        
                        // For bar charts with many data points, place labels at the end
                        if ((chartType === 'bar' || context.chart.config.options.indexAxis === 'y') && dataCount > 6) {
                            return 'end';
                        }
                        
                        return 'center';
                    },
                    align: function(context) {
                        const chartType = context.chart.config.type;
                        
                        if (['pie', 'doughnut', 'polarArea'].includes(chartType)) {
                            // Position labels outside and align properly
                            return 'start';
                        }
                        
                        if (chartType === 'bar' || context.chart.config.options.indexAxis === 'y') {
                            return 'center';
                        }
                        
                        return 'top';
                    },
                    offset: function(context) {
                        // Add some offset for better spacing
                        const chartType = context.chart.config.type;
                        const dataCount = context.chart.data.labels.length;
                        
                        if (['pie', 'doughnut', 'polarArea'].includes(chartType)) {
                            // Increase offset for pie charts to move labels further outside
                            return 25;
                        }
                        
                        return dataCount > 10 ? 2 : 4;
                    }
                }
            },
            scales: {}
        };

        // Configure scales based on available metrics
        if (chartData.datasets.some(ds => ds.yAxisID === 'count')) {
            options.scales.count = {
                type: 'linear',
                position: 'left',
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Gender Count',
                    font: {
                        size: 12,
                        weight: 'bold'
                    }
                },
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString();
                    }
                }
            };
        }

        if (chartData.datasets.some(ds => ds.yAxisID === 'percentage')) {
            options.scales.percentage = {
                type: 'linear',
                position: 'right',
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Percentage (%)',
                    font: {
                        size: 12,
                        weight: 'bold'
                    }
                },
                min: 0,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value.toFixed(1) + '%';
                    }
                }
            };
        }

        // Special configurations for different chart types
        if (type === 'pie' || type === 'doughnut' || type === 'polarArea') {
            // For pie-like charts, only use one metric (prefer percentage if available)
            const preferredDataset = chartData.datasets.find(ds => ds.yAxisID === 'percentage') 
                                   || chartData.datasets[0];
            chartData.datasets = [{
                ...preferredDataset,
                backgroundColor: chartData.labels.map((_, i) => 
                    `hsla(${(i * 360 / chartData.labels.length) + 0}, 70%, 50%, 0.7)`
                ),
                borderColor: chartData.labels.map((_, i) => 
                    `hsla(${(i * 360 / chartData.labels.length) + 0}, 70%, 50%, 1)`
                ),
                // Override datalabels configuration specifically for pie charts
                datalabels: {
                    display: true,
                    anchor: 'end',
                    align: 'start',
                    offset: 30,
                    color: '#000',
                    font: {
                        weight: 'bold',
                        size: 12
                    },
                    formatter: function(value, context) {
                        if (typeof value === 'number') {
                            if (value >= 1000000) {
                                return (value / 1000000).toFixed(1) + 'M';
                            } else if (value >= 1000) {
                                return (value / 1000).toFixed(1) + 'K';
                            } else if (value % 1 === 0) {
                                return value.toString();
                            } else {
                                return value.toFixed(1);
                            }
                        }
                        return value;
                    }
                }
            }];
            delete options.scales; // Scales not needed for pie-like charts
            
            // Special tooltip for pie-like charts
            options.plugins.tooltip.callbacks = {
                label: function(context) {
                    const value = context.parsed;
                    const label = chartData.labels[context.dataIndex];
                    const metric = preferredDataset.yAxisID === 'percentage' ? '%' : '';
                    return `${label}: ${value.toLocaleString()}${metric}`;
                }
            };
        } else if (type === 'radar') {
            // For radar charts, modify the data structure and add colors
            delete options.scales; // Remove standard scales
            options.scales = {
                r: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Values'
                    }
                }
            };
            
            // Ensure datasets have proper radar chart styling with colors
            chartData.datasets.forEach((dataset, index) => {
                const hue = (index * 120) % 360; // Different hues for multiple datasets
                dataset.fill = true;
                dataset.backgroundColor = `hsla(${hue}, 70%, 50%, 0.2)`;
                dataset.borderColor = `hsla(${hue}, 70%, 50%, 1)`;
                dataset.pointBackgroundColor = `hsla(${hue}, 70%, 50%, 1)`;
                dataset.pointBorderColor = '#fff';
                dataset.pointHoverBackgroundColor = '#fff';
                dataset.pointHoverBorderColor = `hsla(${hue}, 70%, 50%, 1)`;
            });
        } else if (type === 'scatter' || type === 'bubble') {
            // For scatter/bubble charts, transform data to x,y coordinates
            console.log('Processing scatter/bubble chart data:', chartData);
            
            if (chartData.datasets.length >= 1) {
                // Use the first dataset for scatter plot data
                const dataset = chartData.datasets[0];
                const maxValue = Math.max(...dataset.data);
                const minValue = Math.min(...dataset.data);
                
                const dataPoints = chartData.labels.map((label, i) => {
                    const value = dataset.data[i] || 0;
                    let radius = 5;
                    
                    if (type === 'bubble') {
                        // Calculate radius based on data value (normalized between 5 and 25)
                        if (maxValue > minValue) {
                            radius = 5 + ((value - minValue) / (maxValue - minValue)) * 20;
                        } else {
                            radius = 10; // Default radius if all values are the same
                        }
                        radius = Math.max(5, Math.min(25, radius));
                    }
                    
                    return {
                        x: i + 1, // Use index as x-coordinate
                        y: value,
                        r: radius,
                        label: label
                    };
                });
                
                console.log('Data processing for', type, ':', {
                    originalData: dataset.data.slice(0, 3),
                    processedPoints: dataPoints.slice(0, 3),
                    maxValue,
                    minValue
                });
                
                chartData.datasets = [{
                    label: dataset.label || 'Data Points',
                    data: dataPoints,
                    backgroundColor: type === 'bubble' 
                        ? dataPoints.map((_, i) => `hsla(${(i * 360 / dataPoints.length)}, 70%, 60%, 0.6)`)
                        : dataPoints.map((_, i) => `hsla(${(i * 360 / dataPoints.length)}, 70%, 60%, 0.8)`),
                    borderColor: dataPoints.map((_, i) => `hsla(${(i * 360 / dataPoints.length)}, 70%, 50%, 1)`),
                    borderWidth: 2,
                    pointRadius: type === 'scatter' ? 6 : undefined,
                    pointHoverRadius: type === 'scatter' ? 8 : undefined
                }];
                
                // Update scales for scatter/bubble
                options.scales = {
                    x: {
                        type: 'linear',
                        position: 'bottom',
                        title: {
                            display: true,
                            text: 'Program Index',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        },
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            callback: function(value, index) {
                                const label = chartData.labels[value - 1];
                                return label ? label.substring(0, 10) + '...' : value;
                            }
                        }
                    },
                    y: {
                        type: 'linear',
                        title: {
                            display: true,
                            text: dataset.label || 'Values',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        },
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString();
                            }
                        }
                    }
                };
                
                // Custom tooltip for scatter/bubble
                options.plugins.tooltip = {
                    mode: 'nearest',
                    intersect: false,
                    callbacks: {
                        title: function(context) {
                            const dataPoint = context[0].raw;
                            return dataPoint.label || `Point ${context[0].dataIndex + 1}`;
                        },
                        label: function(context) {
                            const point = context.raw;
                            if (type === 'bubble') {
                                return `${context.dataset.label}: ${point.y.toLocaleString()} (Size: ${point.r.toFixed(1)})`;
                            }
                            return `${context.dataset.label}: ${point.y.toLocaleString()}`;
                        }
                    }
                };
                
                console.log('Scatter/Bubble chart data processed:', {
                    type: type,
                    dataPoints: dataPoints.length,
                    samplePoint: dataPoints[0]
                });
            } else {
                console.warn('Not enough datasets for scatter/bubble chart, falling back to bar chart');
                type = 'bar';
            }
        }

        // Special configuration for bubble charts
        if (type === 'bubble') {
            // Ensure we have the right data structure for bubble charts
            options.plugins.legend.display = true;
            options.plugins.tooltip.mode = 'point';
            options.plugins.tooltip.intersect = true;
            
            // Add specific bubble chart options
            options.elements = {
                bubble: {
                    backgroundColor: 'rgba(128, 0, 0, 0.6)',
                    borderColor: 'rgba(128, 0, 0, 1)',
                    borderWidth: 2,
                    hoverBackgroundColor: 'rgba(128, 0, 0, 0.8)',
                    hoverBorderColor: 'rgba(128, 0, 0, 1)',
                    hoverBorderWidth: 3
                }
            };
            
            console.log('Bubble chart configuration applied', {
                datasets: chartData.datasets,
                sampleData: chartData.datasets[0]?.data?.slice(0, 3)
            });
        }

        // Create new chart
        console.log('Creating chart with type:', type);
        console.log('Chart data structure:', {
            type: type,
            datasets: chartData.datasets.length,
            labels: chartData.labels.length,
            sampleDataset: chartData.datasets[0]
        });
        console.log('DataLabels plugin available:', typeof ChartDataLabels !== 'undefined');
        console.log('Chart.js version:', Chart.version);
        
        // Add the plugin directly to options if global registration fails
        if (!options.plugins) {
            options.plugins = {};
        }
        
        // Handle horizontal bar chart configuration
        let chartType = type;
        let chartOptions = JSON.parse(JSON.stringify(options)); // Deep copy of options
        let modifiedChartData = JSON.parse(JSON.stringify(chartData)); // Deep copy of chart data
        
        if (type === 'horizontalBar') {
            console.log('Setting up horizontal bar chart');
            chartType = 'bar';
            chartOptions.indexAxis = 'y';
            
            // For horizontal bars, simplify the axis configuration
            // Remove custom yAxisID and let Chart.js handle the axes automatically
            modifiedChartData.datasets.forEach(dataset => {
                delete dataset.yAxisID; // Remove custom axis IDs for horizontal bars
            });
            
            // Simplify scales for horizontal bars
            if (chartOptions.scales) {
                chartOptions.scales = {
                    x: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: modifiedChartData.datasets[0]?.label === 'Gender Percentage' ? 'Percentage (%)' : 'Count'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Programs'
                        }
                    }
                };
            }
            
            console.log('Horizontal bar chart configured:', {
                type: chartType,
                indexAxis: chartOptions.indexAxis,
                dataLength: modifiedChartData.datasets[0]?.data?.length,
                labelLength: modifiedChartData.labels?.length
            });
        }
        
        const finalData = type === 'horizontalBar' ? modifiedChartData : chartData;
        
        console.log('Final chart configuration:', {
            type: chartType,
            originalType: type,
            indexAxis: chartOptions.indexAxis,
            hasData: finalData.datasets.length > 0,
            datasetSample: finalData.datasets[0],
            labelsCount: finalData.labels.length
        });
        
        dataChart = new Chart(ctx, {
            type: chartType,
            data: finalData,
            options: chartOptions,
            plugins: [ChartDataLabels] // Explicitly add plugin
        });

        console.log('Chart created successfully:', {
            type: chartType,
            originalType: type,
            datasetCount: chartData.datasets.length,
            labelCount: chartData.labels.length,
            indexAxis: chartOptions.indexAxis,
            scales: Object.keys(chartOptions.scales || {}),
            plugins: dataChart.config.plugins
        });
    } catch (error) {
        console.error('Error updating chart:', error);
        const errorMessage = error.message || error.toString() || 'Unknown error occurred';
        alert('Error creating chart: ' + errorMessage);
    }
}

// Modal functions
function showCalculationModal() {
    document.getElementById('calculationModal').style.display = 'flex';
}

function hideCalculationModal() {
    const modal = document.getElementById('calculationModal');
    modal.classList.remove('show');
    // Reset the calculation dropdown
    document.getElementById('calculation').value = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('calculationModal');
    if (event.target === modal) {
        hideCalculationModal();
    }
}

const closeModalBtn = document.querySelector('.btn-secondary');
if (closeModalBtn) {
    closeModalBtn.addEventListener('click', hideCalculationModal);
}

// Function to clear calculation results
function clearCalculationResults() {
    const table = document.getElementById('statisticsTable');
    if (!table) return;
    
    const rows = table.getElementsByTagName('tr');
    // Start from the end to avoid issues with index changing during removal
    for (let i = rows.length - 1; i > 0; i--) { // Start from last row, stop before header
        const firstCell = rows[i].cells[0];
        // Only remove rows that were added by calculations (those with result names)
        if (firstCell && firstCell.hasAttribute('data-calculated')) {
            table.deleteRow(i);
        }
    }
    
    // Update the chart if it's visible
    if (document.getElementById('chartView').style.display === 'block') {
        updateChart(document.getElementById('chartType').value);
    }
}

// Function to handle calculation mode changes
function handleCalculationChange(value) {
    clearCalculationResults();
    if (value !== 'none') {
        showCalculationModal(value);
    }
}

// Enhance form selection behavior
function updateMetricOptions() {
    const baseProgram = document.getElementById('baseProgram').value;
    const comparisonProgram = document.getElementById('comparisonProgram').value;
    const metricSelect = document.getElementById('metric');
    
    // Clear existing options
    metricSelect.innerHTML = '';
    
    // Add default option
    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.text = 'Select a metric';
    metricSelect.appendChild(defaultOption);
    
    // Add available metrics based on program data
    if (baseProgram && comparisonProgram) {
        const metrics = Object.keys(programStats[baseProgram]);
        metrics.forEach(metric => {
            if (typeof programStats[baseProgram][metric] === 'number') {
                const option = document.createElement('option');
                option.value = metric;
                option.text = metric.replace(/_/g, ' ').toUpperCase();
                metricSelect.appendChild(option);
            }
        });
    }
}

// Update event listeners for program selects
document.getElementById('baseProgram').addEventListener('change', updateMetricOptions);
document.getElementById('comparisonProgram').addEventListener('change', updateMetricOptions);

// Modal functions
function showCalculationModal(operation) {
    currentOperation = operation;
    const modal = document.getElementById('calculationModal');
    if (!modal) return;
    
    modal.classList.add('show');
    
    // Initialize program dropdowns
    const baseProgram = document.getElementById('baseProgram');
    const comparisonProgram = document.getElementById('comparisonProgram');
    const metricType = document.getElementById('metricType');
    
    // Get data from the table
    const table = document.getElementById('statisticsTable');
    if (table && baseProgram && comparisonProgram) {
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim().toLowerCase());
        const countIndex = headers.findIndex(h => h.includes('count'));
        const percentageIndex = headers.findIndex(h => h.includes('percentage') || h.includes('%'));
        
        // Get all rows except the header
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        
        // Create options from table data
        const options = rows.map(row => {
            const cells = row.cells;
            const programName = cells[0].textContent.trim();
            let count = 0;
            let percentage = 0;
            
            if (countIndex !== -1) {
                count = parseInt(cells[countIndex].textContent.replace(/[,\s]/g, '')) || 0;
            }
            
            if (percentageIndex !== -1) {
                percentage = parseFloat(cells[percentageIndex].textContent.replace(/[%\s]/g, '')) || 0;
            }
            
            return `<option value="${programName}" 
                data-count="${count}" 
                data-percentage="${percentage}">
                ${programName}
            </option>`;
        }).join('');
        
        baseProgram.innerHTML = '<option value="">Select base program</option>' + options;
        comparisonProgram.innerHTML = '<option value="">Select comparison program</option>' + options;
    }

    // Reset metric type to default
    if (metricType) {
        metricType.selectedIndex = 0;
    }

    // Auto-generate result name
    const resultName = document.getElementById('resultName');
    if (resultName) {
        resultName.value = '';
    }
}

function hideCalculationModal() {
    const modal = document.getElementById('calculationModal');
    if (modal) {
        modal.classList.remove('show');
        document.getElementById('calculation').value = 'none';
    }
}

function performCalculation() {
    const baseProgram = document.getElementById('baseProgram');
    const comparisonProgram = document.getElementById('comparisonProgram');
    const metricType = document.getElementById('metricType');
    const resultName = document.getElementById('resultName');
    
    if (!baseProgram || !comparisonProgram || !metricType || !resultName) {
        alert('Please select all required fields');
        return;
    }
    
    if (!baseProgram.value || !comparisonProgram.value || !metricType.value || !resultName.value.trim()) {
        alert('Please fill in all fields including the result name');
        return;
    }

    if (baseProgram.value === comparisonProgram.value) {
        alert('Please select different programs for comparison');
        return;
    }
    
    try {
        const metric = metricType.value;
        const isCount = metric === 'male_count' || metric === 'female_count';
        
        const baseOption = baseProgram.options[baseProgram.selectedIndex];
        const compareOption = comparisonProgram.options[comparisonProgram.selectedIndex];
        
        if (!baseOption || !compareOption || !baseOption.dataset || !compareOption.dataset) {
            throw new Error('Invalid program selection');
        }
        
        const firstValue = parseFloat(isCount ? (baseOption.dataset[metric] || baseOption.dataset.count) : (baseOption.dataset[metric] || baseOption.dataset.percentage)) || 0;
        const secondValue = parseFloat(isCount ? (compareOption.dataset[metric] || compareOption.dataset.count) : (compareOption.dataset[metric] || compareOption.dataset.percentage)) || 0;
        
        console.log('Calculation values:', {
            operation: currentOperation,
            metric,
            firstValue,
            secondValue,
            baseProgram: baseOption.value,
            compareProgram: compareOption.value
        });
        
        const result = currentOperation === 'add' ? firstValue + secondValue : firstValue - secondValue;
        
        const table = document.getElementById('statisticsTable');
        if (!table) return;
        
        // Get table structure
        const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim().toLowerCase());
        const hasCount = headers.some(h => h.includes('count'));
        const hasPercentage = headers.some(h => h.includes('percentage') || h.includes('%'));
        
        const newRow = table.insertRow(-1);
        
        // Add name cell with calculation marker
        const nameCell = newRow.insertCell();
        const operation = currentOperation === 'add' ? '+' : '-';
        nameCell.textContent = resultName.value;
        nameCell.setAttribute('data-calculated', 'true');
        nameCell.setAttribute('title', `${baseOption.value} ${operation} ${compareOption.value}`);
        
        // Add metric cells based on table structure
        if (hasCount) {
            const countCell = newRow.insertCell();
            if (isCount) {
                countCell.textContent = Math.round(result).toLocaleString();
            } else {
                countCell.textContent = '-';
            }
        }
        
        if (hasPercentage) {
            const percentCell = newRow.insertCell();
            if (!isCount) {
                percentCell.textContent = result.toFixed(2) + '%';
            } else {
                // Calculate percentage based on total from the table
                const totalCell = document.getElementById('totalGender');
                const total = totalCell ? parseInt(totalCell.textContent.replace(/[,\s]/g, '')) : 0;
                const percentage = total > 0 ? (result / total * 100) : 0;
                percentCell.textContent = percentage.toFixed(2) + '%';
            }
        }
        
        // Update charts if visible
        if (document.getElementById('chartView').style.display === 'block') {
            updateChart(document.getElementById('chartType').value);
        }
        
        // Close modal and reset form
        hideCalculationModal();
        baseProgram.selectedIndex = 0;
        comparisonProgram.selectedIndex = 0;
        metricType.selectedIndex = 0;
        resultName.value = '';
    } catch (error) {
        console.error('Error performing calculation:', error);
        const errorMessage = error.message || error.toString() || 'Unknown error occurred';
        alert('There was an error performing the calculation: ' + errorMessage);
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    switchDisplayMode('table');
});

// Get the chart image data
async function getChartImageData() {
    if (!dataChart) {
        console.error('No chart available for export');
        return null;
    }
    
    try {
        // Get the chart canvas
        const canvas = dataChart.canvas;
        if (!canvas) return null;
        
        // Create a new canvas with white background for JPEG export
        const exportCanvas = document.createElement('canvas');
        exportCanvas.width = canvas.width;
        exportCanvas.height = canvas.height;
        const exportCtx = exportCanvas.getContext('2d');
        
        // Fill with white background (essential for JPEG format)
        exportCtx.fillStyle = 'white';
        exportCtx.fillRect(0, 0, exportCanvas.width, exportCanvas.height);
        
        // Draw the chart canvas on top
        exportCtx.drawImage(canvas, 0, 0);
        
        // Return as JPEG data URL with high quality
        return exportCanvas.toDataURL('image/jpeg', 0.95);
        
    } catch (error) {
        console.error('Chart export failed:', error);
        return null;
    }
}

// Direct chart image export (client-side only)
async function exportChartImageDirectly() {
    if (!dataChart) {
        console.error('No chart available for export');
        alert('No chart is currently displayed. Please switch to Chart View first.');
        return;
    }
    
    try {
        console.log('Starting direct chart export...');
        
        // Get the chart canvas
        const canvas = dataChart.canvas;
        if (!canvas) {
            throw new Error('Chart canvas not available');
        }
        
        // Create a temporary canvas with white background for JPEG
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;
        const tempCtx = tempCanvas.getContext('2d');
        
        // Fill with white background (important for JPEG since it doesn't support transparency)
        tempCtx.fillStyle = 'white';
        tempCtx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
        
        // Draw the chart on top of white background
        tempCtx.drawImage(canvas, 0, 0);
        
        // Convert to JPEG with high quality
        const imageData = tempCanvas.toDataURL('image/jpeg', 0.95);
        
        if (!imageData) {
            throw new Error('Failed to generate image data');
        }
        
        console.log('✓ Chart export successful');
        
        // Create download link
        const link = document.createElement('a');
        link.download = `gender_chart_${new Date().toISOString().split('T')[0]}.jpg`;
        link.href = imageData;
        
        // Trigger download
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        console.log('✓ Chart image downloaded successfully as JPG!');
        
    } catch (error) {
        console.error('Chart export failed:', error);
        const errorMessage = error.message || error.toString() || 'Unknown error occurred';
        alert('Failed to export chart: ' + errorMessage);
    }
}

// Debug function to test chart export (you can call this from browser console)
async function testChartExport() {
    console.log('Testing chart export...');
    console.log('DataChart exists:', !!dataChart);
    
    if (!dataChart) {
        console.error('No chart available. Make sure you are in Chart View.');
        return;
    }
    
    console.log('Chart canvas:', dataChart.canvas);
    console.log('Chart config:', dataChart.config);
    
    try {
        const imageData = await getChartImageData();
        if (imageData) {
            console.log('✓ Chart export successful!');
            console.log('Image data length:', imageData.length);
            
            // Download the test image
            const link = document.createElement('a');
            link.download = 'test_chart_export.jpg';
            link.href = imageData;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            console.log('✓ Test image downloaded as JPG!');
        } else {
            console.error('✗ Failed to get chart image data');
        }
    } catch (error) {
        console.error('✗ Chart export test failed:', error);
    }
}

// Get table data as array
function getTableData() {
    const table = document.getElementById('statisticsTable');
    if (!table) return null;

    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
    const rows = Array.from(table.querySelectorAll('tbody tr')).map(row => 
        Array.from(row.cells).map(cell => cell.textContent.trim())
    );

    return { headers, rows };
}

// Handle export format change
function handleExportFormatChange(format) {
    const jpgOption = document.getElementById('jpgOption');
    const pdfOption = document.getElementById('pdfOption');
    const xlsxOption = document.getElementById('xlsxOption');
    const docOption = document.getElementById('docOption');
    const chartView = document.getElementById('chartView');
    const exportFormat = document.getElementById('exportFormat');
    
    const isChartView = chartView && chartView.style.display === 'block';
    
    if (isChartView) {
        // Chart view: show only Save Chart as Image
        if (jpgOption) jpgOption.style.display = '';
        if (pdfOption) pdfOption.style.display = 'none';
        if (xlsxOption) xlsxOption.style.display = 'none';
        if (docOption) docOption.style.display = 'none';
        // Switch to jpg if currently selected option is not available
        if (exportFormat && ['pdf', 'xlsx', 'doc'].includes(format)) {
            exportFormat.value = 'jpg';
        }
    } else {
        // Table view: show PDF, Excel, DOC but hide Save Chart as Image
        if (jpgOption) jpgOption.style.display = 'none';
        if (pdfOption) pdfOption.style.display = '';
        if (xlsxOption) xlsxOption.style.display = '';
        if (docOption) docOption.style.display = '';
        // Switch to pdf if currently selected option is not available
        if (exportFormat && format === 'jpg') {
            exportFormat.value = 'pdf';
        }
    }
}

// Main export function
async function handleExport() {
    try {
        const format = document.getElementById('exportFormat').value;
        const viewType = document.getElementById('chartView').style.display === 'block' ? 'chart' : 'table';
        
        console.log('Export called with format:', format, 'viewType:', viewType);
        
        // Handle chart image export directly without server
        if (viewType === 'chart' && format === 'jpg') {
            console.log('Exporting chart image directly...');
            await exportChartImageDirectly();
            return;
        }
        
        // Get table data for other export types
        const tableData = getTableData();
        if (!tableData) {
            throw new Error('No table data available');
        }

        // Prepare export data for server-side exports (PDF, Excel, DOC)
        const exportData = {
            dataset_id: document.getElementById('dataset-id').value,
            export_type: format,
            data_type: phpVars.dataType,
            metrics: phpVars.metrics,
            programs: phpVars.exportData.programs,
            campuses: phpVars.exportData.campuses,
            school_years: phpVars.exportData.school_years,
            table_data: tableData,
            view_type: viewType
        };

        console.log('Sending export data:', {
            ...exportData,
            chart_image: 'none'
        });

        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!token) {
            throw new Error('CSRF token not found');
        }

        // Send POST request
        const response = await fetch('/genderdata/export', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify(exportData)
        });

        if (!response.ok) {
            // Check if response is JSON (error) or file
            const contentType = response.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                const errorData = await response.json();
                throw new Error(errorData.error || `Export failed: ${response.statusText}`);
            } else {
                throw new Error(`Export failed: ${response.statusText}`);
            }
        }

        // Check if response is JSON (error) or actual file
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            const errorData = await response.json();
            throw new Error(errorData.error || 'Export failed with unknown error');
        }

    // Only download if response is a valid file (not JSON)
    if (contentType && (contentType.includes('application/pdf') || contentType.includes('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet') || contentType.includes('application/msword') || contentType.includes('image/jpeg'))) {
      const blob = await response.blob();
      // Check if blob size is reasonable (not a tiny error file)
      if (blob.size < 100) {
        const errorText = await blob.text();
        let errorMessage = 'Export failed: Invalid file response.';
        try {
          const errorJson = JSON.parse(errorText);
          errorMessage = errorJson.error || errorMessage;
        } catch (e) {
          errorMessage += '\n' + errorText;
        }
        throw new Error(errorMessage);
      }
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.style.display = 'none';
      a.href = url;
      // Set appropriate file extension
      const extension = format === 'xlsx' ? 'xlsx' : format;
      a.download = `gender_data_${new Date().toISOString().split('T')[0]}.${extension}`;
      document.body.appendChild(a);
      a.click();
      window.URL.revokeObjectURL(url);
      a.remove();
    } else {
      // If not a valid file, show error
      const errorText = await response.text();
      let errorMessage = 'Export failed: Invalid file response.';
      try {
        const errorJson = JSON.parse(errorText);
        errorMessage = errorJson.error || errorMessage;
      } catch (e) {
        errorMessage += '\n' + errorText;
      }
      throw new Error(errorMessage);
    }

    } catch (error) {
        console.error('Export error:', error);
        const errorMessage = error.message || error.toString() || 'Unknown error occurred';
        alert('Failed to export data: ' + errorMessage);
    }
}

// Filter functionality for campus and metrics
function applyFilters() {
    const campusFilter = document.getElementById('campusFilter');
    const metricFilter = document.getElementById('metricFilter');
    const table = document.getElementById('statisticsTable');
    
    if (!table) return;
    
    console.log('=== APPLYING FILTERS DEBUG ===');
    
    const selectedCampus = campusFilter ? campusFilter.value : 'all';
    const selectedMetric = metricFilter ? metricFilter.value : 'all';
    
    console.log('Applying filters:', { campus: selectedCampus, metric: selectedMetric });
    
    // Get all table rows (excluding header)
    const rows = table.querySelectorAll('tbody tr');
    const headers = table.querySelectorAll('thead th');
    
    // Show/hide metric columns
    if (selectedMetric !== 'all') {
        headers.forEach((header, index) => {
            const headerText = header.textContent.toLowerCase().trim();
            if (index === 0) return; // Keep program name column
            
            let showColumn = false;
            // Very precise matching for metric filtering to avoid showing both columns
            if (selectedMetric === 'male_count' && headerText === 'male count') {
                showColumn = true;
            } else if (selectedMetric === 'male_percentage' && headerText === 'male %') {
                showColumn = true;
            } else if (selectedMetric === 'female_count' && headerText === 'female count') {
                showColumn = true;
            } else if (selectedMetric === 'female_percentage' && headerText === 'female %') {
                showColumn = true;
            }
            
            console.log(`Header ${index}: "${headerText}", selectedMetric: "${selectedMetric}", showColumn: ${showColumn}`, header);
            
            header.style.display = showColumn ? '' : 'none';
            
            // Hide corresponding data cells
            rows.forEach(row => {
                const cell = row.cells[index];
                if (cell) {
                    cell.style.display = showColumn ? '' : 'none';
                }
            });
        });
    } else {
        // Show all columns
        headers.forEach(header => header.style.display = '');
        rows.forEach(row => {
            Array.from(row.cells).forEach(cell => cell.style.display = '');
        });
    }
    
    // Filter rows by campus
    if (selectedCampus !== 'all') {
        rows.forEach((row, index) => {
            const programName = row.cells[0].textContent.trim();
            let showRow = false;
            
            // Check if this program belongs to the selected campus
            if (allData && allData.campusProgramMapping && allData.campusProgramMapping[selectedCampus]) {
                showRow = allData.campusProgramMapping[selectedCampus].includes(programName);
            }
            
            // For calculated rows (those with data-calculated attribute), always show them
            if (row.cells[0].hasAttribute('data-calculated')) {
                showRow = true;
            }
            
            row.style.display = showRow ? '' : 'none';
            
            console.log(`Program: ${programName}, Campus: ${selectedCampus}, Show: ${showRow}`);
        });
    } else {
        // Show all rows
        rows.forEach(row => {
            row.style.display = '';
        });
    }
    
    // Update summary cards based on visible data
    updateSummaryCards();
}

function resetFilters() {
    const campusFilter = document.getElementById('campusFilter');
    const metricFilter = document.getElementById('metricFilter');
    
    if (campusFilter) campusFilter.value = 'all';
    if (metricFilter) metricFilter.value = 'all';
    
    applyFilters();
}

function updateSummaryCards() {
    const table = document.getElementById('statisticsTable');
    if (!table) return;
    
    const rows = table.querySelectorAll('tbody tr');
    const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.toLowerCase());
    
    let totalGender = 0;
    let totalPercentage = 0;
    let visiblePrograms = 0;
    
    rows.forEach(row => {
        if (row.style.display !== 'none') {
            visiblePrograms++;
            
            Array.from(row.cells).forEach((cell, index) => {
                if (cell.style.display !== 'none' && index > 0) {
                    const header = headers[index];
                    const value = parseFloat(cell.textContent.replace(/[,%]/g, '')) || 0;
                    
                    if (header.includes('gender count')) {
                        totalGender += value;
                    } else if (header.includes('gender %')) {
                        totalPercentage += value;
                    }
                }
            });
        }
    });
    
    // Update summary card values
    const totalGenderElement = document.getElementById('totalGender');
    if (totalGenderElement) {
        totalGenderElement.textContent = totalGender.toLocaleString();
    }
    
    // Update other summary cards if they exist
    const programCountElements = document.querySelectorAll('.calc-card .calc-value');
    programCountElements.forEach(element => {
        if (element.parentElement.textContent.includes('Programs')) {
            element.textContent = visiblePrograms;
        }
    });
}
</script>
@endsection


