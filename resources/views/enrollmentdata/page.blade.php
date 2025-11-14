@extends('layouts.webhead')
@section('content')

<!-- Content Header and Total Datasets found -->

<h1 class="page-title">
  Statistical Datasets
  <small class="step1-header">
    ({{ $importedFiles->total() }} {{ $importedFiles->total() == 1 ? 'dataset' : 'datasets' }} found)
  </small>
</h1>

<!-- Step-by-step navigation -->

<div class="step-navigation">
  <a href="{{ url('/enrollmentdata') }}"
     class="{{ request()->is('enrollmentdata') ? 'active' : '' }}">
    Step 1: Select Dataset
  </a>

  @php $step1Complete = isset($selectedDataset) && $selectedDataset; @endphp
  <a href="#" 
     class="{{ $step1Complete ? (request()->is('enrollmentdata/variable*') ? 'active' : '') : 'disabled-step' }}"
     @if(!$step1Complete) style="pointer-events:none; color:#aaa; background:#eee;" @endif>
    Step 2: Select Variable
  </a>

 <a href="{{ $step1Complete ? url('/enrollmentdata/step3') : '#' }}"
     class="{{ $step1Complete ? (request()->routeIs('enrollmentdata.step3') ? 'active' : '') : 'disabled-step' }}"
     @if(!$step1Complete) style="pointer-events:none; color:#aaa; background:#eee;" @endif>
    Step 3: Show Output
  </a>
</div>

<!-- Search and Filter Section -->
<div class="search-section">
  
  <!-- Filter Section - Always Visible -->
  <div class="filter-section">

    <!-- Active Filters Display -->
<div id="active-filters-display">
  @if(request('school_years') || request('semesters'))
  <div class="active-filters-display">
    <div class="active-filters-content">
      <h5><i style="color: var(--maroon);">🔍</i> Active Filters:</h5>
      <div class="active-filter-tags">
        @if(request('school_years'))
          @foreach(request('school_years') as $schoolYearId)
            @php
              $schoolYear = $availableSchoolYears->firstWhere('school_year_id', $schoolYearId);
            @endphp
            @if($schoolYear)
              <span class="filter-tag school-year-tag">{{ $schoolYear->school_year }}</span>
            @endif
          @endforeach
        @endif
        
        @if(request('semesters'))
          @foreach(request('semesters') as $semesterId)
            @php
              $semester = $availableSemesters->firstWhere('semester_id', $semesterId);
            @endphp
            @if($semester)
              <span class="filter-tag semester-tag">{{ $semester->semester_type }}</span>
            @endif
          @endforeach
        @endif
      </div>
      <a href="javascript:void(0)" onclick="resetFilters()" class="clear-filters-link" style="background: #800000; color: #fff;">
        Clear All Filters
      </a>
    </div>
  </div>
  @endif
</div>


    <form id="filterForm" onsubmit="return false;">
      <!-- Preserve existing search parameter -->
      @if(request('search'))
        <input type="hidden" name="search" value="{{ request('search') }}">
      @endif
      
      <div class="cont-filter-dropdown">
        <label for="schoolYearDropdown" class="filter-label">School Year:</label>
        <select name="school_years" id="schoolYearDropdown" class="filter-dropdown">
        <option value="">All School Years</option>
            @foreach($availableSchoolYears as $schoolYear)
        <option value="{{ $schoolYear->school_year_id }}" {{ request('school_years') && request('school_years')[0] == $schoolYear->school_year_id ? 'selected' : '' }}>
            {{ $schoolYear->school_year }}
        </option>
          @endforeach
        </select>
        <label for="semesterDropdown" class="filter-label">Semester:</label>
        <select name="semesters" id="semesterDropdown" class="filter-dropdown">
        <option value="">All Semesters</option>
            @foreach($availableSemesters as $semester)
        <option value="{{ $semester->semester_id }}" {{ request('semesters') && request('semesters')[0] == $semester->semester_id ? 'selected' : '' }}>
            {{ $semester->semester_type }}
        </option>
          @endforeach
        </select>
      </div>
    </form>
  </div>
</div>

<!-- Dataset Table with Multi-Select (Checkbox UI) -->
<form id="dataset-select-form" method="GET" action="{{ route('enrollmentdata.variable') }}">
  <div style="max-width:1200px;margin:0 auto;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <div style="font-weight:600;font-size:1.1em;color:#800000;">Datasets</div>
  <input type="text" id="dataset-search" placeholder="Search datasets..." style="padding:7px 12px;border:1px solid #ddd;border-radius:5px;width:260px;" autocomplete="off" value="{{ request('search') ?? '' }}" />
    </div>
    <div class="variable-box" style="padding:0;">
      <div class="selection-box" style="border:none;max-height:none;overflow:visible;">
        
        <table id="dataset-table">
          <thead>
            <tr>
              <th style="text-align:left; padding-left:16px;">
                <label style="cursor:pointer;display:flex;align-items:center;gap:8px;">
                  <input type="checkbox" id="select-all-datasets" style="margin-left:0;">
                  <span id="select-all-label">Select All</span>
                </label>
              </th>
            </tr>
          </thead>
          <tbody id="dataset-table-body">
            @if (isset($importedFiles) && count($importedFiles) > 0)
              @foreach ($importedFiles as $dataset)
                <tr class="selection-item">
                  <td style="text-align:center;"><input type="checkbox" class="dataset-checkbox" name="dataset_ids[]" value="{{ $dataset->upload_id }}"></td>
                  <td>{{ $dataset->school_year ?? '-' }}</td>
                  <td>{{ $dataset->semester_name ?? '-' }}</td>
                  <td>{{ $dataset->campus_name ?? '-' }}</td>
                  <td>{{ $dataset->file_name }}</td>
                </tr>
              @endforeach
            @else
              <tr><td colspan="5" style="text-align:center;padding:30px;color:#888;">No datasets found.</td></tr>
            @endif
          </tbody>
        </table>
      </div>
      <!-- Pagination Controls -->
      <div class="d-flex justify-content-center mt-4" id="dataset-pagination">
        {{ $importedFiles->appends(request()->query())->links() }}
      </div>
    </div>
    <div class="cont-continue-btn">
      <button type="submit" id="continue-btn" class="dataset-view custom-continue-btn" disabled>Continue →</button>
    </div>
  </div>
</form>

<!-- Pagination (handled by JS for table) -->

@endsection

@vite('resources/js/enrollment/main.js')
