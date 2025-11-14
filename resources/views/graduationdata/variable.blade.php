@extends('layouts.webhead')

@section('content')
<style>
  :root {
    --maroon: #800000;
    --maroon-light: #a03030;
    --pup-light: #fdf7f7;
    --gray-border: #ddd;
    --blue-btn: #1a73e8;
  }

  body {
    font-family: Arial, sans-serif;
    background: #fafafa;
    color: #333;
  }

  .page-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--maroon);
    border-bottom: 2px solid var(--maroon);
    padding-bottom: 6px;
    margin-bottom: 20px;
    margin-top: 20px;
  }

  .step-navigation {
    display: flex;
    gap: 12px;
    margin-bottom: 30px;
    margin-top: 10px;
  }

  .step-navigation a {
    background-color: white !important;
    color: var(--maroon) !important;
    padding: 10px 18px;
    font-size: 14px;
    border-radius: 6px;
    border: 2px solid var(--maroon);
    text-decoration: none !important;
    transition: all 0.2s ease;
    font-weight: 500;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .step-navigation a.active {
    background-color: var(--maroon) !important;
    color: white !important;
    font-weight: bold;
    border-color: var(--maroon);
    box-shadow: 0 3px 6px rgba(128, 0, 0, 0.2);
  }

  .step-navigation a:hover:not(.disabled-step) {
    background-color: var(--maroon-light) !important;
    color: white !important;
    border-color: var(--maroon-light);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(128, 0, 0, 0.15);
  }

  .step-navigation a.disabled-step {
    background-color: #f8f9fa !important;
    color: #6c757d !important;
    border-color: #dee2e6 !important;
    cursor: not-allowed !important;
    pointer-events: none !important;
    opacity: 0.6;
  }

  #variable-selection {
    max-width: 1200px;
    margin: 0 auto;
    padding: 24px;
    background: var(--pup-light);
    border-radius: 8px;
    box-shadow: 0 0 12px rgba(0,0,0,0.06);
  }

  .variable-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
  }

  .variable-box {
    background: white;
    border: 1px solid var(--gray-border);
    border-radius: 8px;
    padding: 20px;
  }

  .variable-box header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    border-bottom: 2px solid var(--maroon);
    padding-bottom: 10px;
  }

  .variable-box header h2 {
    font-size: 1.1rem;
    color: var(--maroon);
    margin: 0;
  }

  .selection-box {
    border: 1px solid #ddd;
    border-radius: 6px;
    max-height: 250px;
    overflow-y: auto;
  }

  .selection-item {
    padding: 10px 15px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .selection-item:last-child {
    border-bottom: none;
  }

  .selection-item:hover {
    background-color: #f5f5f5;
  }

  .selection-item.selected {
    background-color: var(--maroon);
    color: white;
  }

  .selection-item input[type="checkbox"] {
    accent-color: var(--maroon);
  }

  .selection-controls {
    display: flex;
    justify-content: space-between;
    margin-top: 10px;
  }

  .selection-count {
    color: #666;
    font-size: 0.9rem;
  }

  .selection-actions {
    display: flex;
    gap: 10px;
  }

  .selection-button {
    background: var(--maroon);
    color: white;
    border: 1px solid var(--maroon);
    font-size: 0.85rem;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 4px;
    font-weight: 500;
    transition: all 0.2s ease;
  }

  .selection-button:hover {
    background: var(--maroon-light);
    border-color: var(--maroon-light);
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .selection-button:active {
    transform: translateY(0);
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
  }

  .navigation-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
  }

  .btn-navigation {
    padding: 12px 28px;
    font-weight: bold;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    cursor: pointer;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .btn-back {
    background-color: #f8f9fa;
    color: #495057;
    border-color: #dee2e6;
  }

  .btn-back:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    text-decoration: none;
    color: #495057;
  }

  .btn-continue {
    background-color: var(--maroon);
    color: white;
    border-color: var(--maroon);
  }

  .btn-continue:hover:not(:disabled) {
    background-color: var(--maroon-light);
    border-color: var(--maroon-light);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(128, 0, 0, 0.25);
  }

  .btn-continue:disabled {
    background-color: #6c757d;
    border-color: #6c757d;
    cursor: not-allowed;
    opacity: 0.6;
    transform: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  .mandatory-note {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 20px;
    padding: 10px;
    background: #f8f8f8;
    border-radius: 4px;
  }

    .mandatory-marker {
    color: var(--maroon);
    font-weight: bold;
  }

  /* Loading and transition styles */
  .programs-loading {
    opacity: 0.6;
    pointer-events: none;
  }

  .selection-item {
    transition: opacity 0.2s ease;
  }

  .programs-hidden {
    opacity: 0.5;
  }

  .loading-spinner {
    display: inline-block;
    width: 16px;
    height: 16px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid var(--maroon);
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  .dataset-info {
    background: #f8f8f8;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
  }

  .dataset-info h3 {
    color: var(--maroon);
    margin-bottom: 10px;
    font-size: 1.1rem;
  }

  .dataset-info p {
    margin: 5px 0;
    color: #444;
  }

  .dataset-info strong {
    color: #333;
  }

  .dataset-type {
    font-size: 1.1rem;
    padding: 10px;
    background: #fff;
    border-radius: 4px;
    text-align: center;
  }

  .dataset-type strong {
    color: var(--maroon);
  }
</style>

<h1 class="page-title">Select Variables</h1>

<div class="step-navigation">
  <a href="{{ url('/graduationdata') }}" class="{{ request()->is('graduationdata') ? 'active' : '' }}">Step 1: Datasets</a>
  <a href="#" class="{{ request()->is('graduationdata/variable*') ? 'active' : '' }}">Step 2: Select Variable</a>
  <a href="#" class="disabled-step">Step 3: Show Output</a>
</div>

<form id="variable-form" method="GET" action="{{ route('graduationdata.step3') }}">
  <!-- Accept multiple dataset_ids from Step 1 -->
  @if(request('dataset_ids'))
    @foreach(request('dataset_ids') as $id)
      <input type="hidden" name="dataset_ids[]" value="{{ $id }}">
    @endforeach
  @endif
  <div id="variable-selection">
    <!-- Dataset Info -->
    <div class="dataset-info">
      <h3>Selected Datasets</h3>
      @if(isset($selectedDatasets) && count($selectedDatasets) > 0)
        <ul style="margin:0; padding-left:18px;">
          @foreach($selectedDatasets as $ds)
            <li><strong>{{ $ds->school_year }} {{ $ds->semester_name }}</strong> - {{ $ds->campus_name }} ({{ $ds->file_name }})</li>
          @endforeach
        </ul>
      @else
        <p>No datasets selected.</p>
      @endif
    </div>
    <div class="mandatory-note">
      Items marked with <span class="mandatory-marker">*</span> require at least one selection.
    </div>
    <div class="variable-section">
      <!-- Metrics -->
      <div class="variable-box">
        <header>
          <h2>Metrics <span class="mandatory-marker">*</span></h2>
        </header>
        <div class="selection-box" id="metrics-selections">
          @foreach($metrics as $metric)
            <div class="selection-item" data-value="{{ $metric['id'] }}">
              <input type="checkbox" name="metrics[]" value="{{ $metric['id'] }}" id="metric-{{ $metric['id'] }}">
              <label for="metric-{{ $metric['id'] }}">{{ $metric['name'] }}</label>
            </div>
          @endforeach
        </div>
        <div class="selection-controls">
          <span class="selection-count">0 selected</span>
          <div class="selection-actions">
            <button type="button" class="selection-button select-all" data-target="metrics">Select All</button>
            <button type="button" class="selection-button clear-all" data-target="metrics">Clear</button>
          </div>
        </div>
      </div>

      <!-- Programs (filtered by selected datasets) -->
      <div class="variable-box">
        <header>
          <h2>Programs <span class="mandatory-marker">*</span></h2>
          <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 4px;">
            <small id="programs-count" style="color: #888; font-weight: normal;">
              @if(isset($programs))
                {{ count($programs) }} items available
              @else
                0 items available
              @endif
            </small>
          </div>
        </header>
        <div class="selection-box" id="program-selections">
          @if(isset($programs) && count($programs) > 0)
            @foreach($programs as $program)
              <div class="selection-item" data-value="{{ $program->Id }}">
                <input type="checkbox" name="programs[]" value="{{ $program->Id }}" id="program-{{ $program->Id }}">
                <label for="program-{{ $program->Id }}">
                  {{ $program->program_name }}
                  @if(isset($program->file_count))
                    <small>({{ $program->file_count }} files, {{ number_format($program->total_graduate) }} graduate)</small>
                  @endif
                </label>
              </div>
            @endforeach
          @else
            <div style="padding: 20px; text-align: center; color: #999;">
              <i>No programs available for the selected datasets.</i>
            </div>
          @endif
        </div>
        <div class="selection-controls">
          <span class="selection-count">0 selected</span>
          <div class="selection-actions">
            <button type="button" class="selection-button select-all" data-target="program">Select All</button>
            <button type="button" class="selection-button clear-all" data-target="program">Clear</button>
          </div>
        </div>
      </div>
    </div>

    <div class="navigation-buttons">
      <a href="{{ route('graduationdata.page') }}" class="btn-navigation btn-back">← Back</a>
      <button type="submit" class="btn-navigation btn-continue" disabled>Continue →</button>
    </div>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('variable-form');
  if (!form) {
    console.error('Form not found');
    return;
  }
  const continueButton = form.querySelector('.btn-continue');
  if (!continueButton) {
    console.error('Continue button not found');
    return;
  }

  function updateSelectionCount(boxId) {
    const box = document.getElementById(boxId);
    if (!box) {
      console.error('Box not found:', boxId);
      return;
    }
    const checkboxes = box.querySelectorAll('input[type="checkbox"]:checked');
    const count = checkboxes.length;
    const countDisplay = box.parentElement.querySelector('.selection-count');
    if (countDisplay) {
      countDisplay.textContent = `${count} selected`;
    }
    
    // Debug info
    console.log(`${boxId} selections:`, {
      count: count,
      values: Array.from(checkboxes).map(cb => cb.value)
    });
    
    validateForm();
  }

  function validateForm() {
    const metricsCheckboxes = document.querySelectorAll('#metrics-selections input[type="checkbox"]:checked');
    const programCheckboxes = document.querySelectorAll('#program-selections input[type="checkbox"]:checked');
    
    const metricsSelected = metricsCheckboxes.length > 0;
    const programSelected = programCheckboxes.length > 0;
    
    // Debug info
    console.log('Validation state:', {
      metricsSelected: metricsSelected,
      metricsCount: metricsCheckboxes.length,
      programSelected: programSelected,
      programCount: programCheckboxes.length
    });
    
    continueButton.disabled = !(metricsSelected && programSelected);
  }

  // Handle selection item clicks
  const selectionItems = document.querySelectorAll('.selection-item');
  if (selectionItems) {
    selectionItems.forEach(item => {
      const checkbox = item.querySelector('input[type="checkbox"]');
      if (!checkbox) {
        console.error('Checkbox not found in selection item');
        return;
      }
      
      item.addEventListener('click', function(e) {
        // Only handle clicks that are not directly on the checkbox or label
        if (e.target !== checkbox && e.target.tagName !== 'LABEL') {
          e.preventDefault();
          e.stopPropagation();
          
          // Toggle checkbox state
          checkbox.checked = !checkbox.checked;
          
          // Update the visual selection state
          if (checkbox.checked) {
            item.classList.add('selected');
          } else {
            item.classList.remove('selected');
          }
          
          // Trigger change event manually
          const changeEvent = new Event('change', { bubbles: true });
          checkbox.dispatchEvent(changeEvent);
        }
      });
      
      checkbox.addEventListener('change', () => {
        // Update visual selection state
        if (checkbox.checked) {
          item.classList.add('selected');
        } else {
          item.classList.remove('selected');
        }
        
        const parentId = item.parentElement ? item.parentElement.id : null;
        if (parentId) {
          updateSelectionCount(parentId);
          
          // If this is a campus selection, update programs
          if (parentId === 'campus-selections') {
            console.log('Campus checkbox changed:', checkbox.value, checkbox.checked);
            updateProgramsByCampus();
          }
        }
      });
    });
  }

  // Handle select all/clear buttons
  const selectionButtons = document.querySelectorAll('.selection-button');
  if (selectionButtons) {
    selectionButtons.forEach(button => {
      button.addEventListener('click', function() {
        const target = this.dataset.target;
        if (!target) {
          console.error('No target specified for selection button');
          return;
        }
        
        const box = document.getElementById(`${target}-selections`);
        if (!box) {
          console.error(`Selection box not found: ${target}-selections`);
          return;
        }
        
        const checkboxes = box.querySelectorAll('input[type="checkbox"]');
        if (!checkboxes.length) {
          console.error(`No checkboxes found in ${target}-selections`);
          return;
        }
        
        const selectAll = this.classList.contains('select-all');
        const selectionItems = box.querySelectorAll('.selection-item');
        
        checkboxes.forEach((cb, index) => {
          cb.checked = selectAll;
          // Update visual selection state
          if (selectionItems[index]) {
            if (selectAll) {
              selectionItems[index].classList.add('selected');
            } else {
              selectionItems[index].classList.remove('selected');
            }
          }
        });
        
        updateSelectionCount(`${target}-selections`);
        
        // If campus selection changed, update programs
        if (target === 'campus') {
          console.log('Campus select all/clear triggered, updating programs...');
          updateProgramsByCampus();
        }
      });
    });
  }

  // Function to update programs based on selected campuses
  async function updateProgramsByCampus() {
    console.log('updateProgramsByCampus called');
    
    const campusCheckboxes = document.querySelectorAll('#campus-selections input[type="checkbox"]:checked');
    const selectedCampuses = Array.from(campusCheckboxes).map(cb => cb.value);
    
    console.log('Selected campuses:', selectedCampuses);
    
    const programSelections = document.getElementById('program-selections');
    const programsNotice = document.getElementById('programs-notice');
    
    if (!programSelections) {
      console.error('Program selections element not found');
      return;
    }
    
    // Always clear existing program selections first
    const existingProgramCheckboxes = programSelections.querySelectorAll('input[type="checkbox"]');
    existingProgramCheckboxes.forEach(cb => cb.checked = false);
    
    // Update programs based on campus selection
    if (selectedCampuses.length > 0) {
      if (programsNotice) programsNotice.style.display = 'none';
      
      // Show loading state
      programSelections.innerHTML = '<div style="padding: 20px; text-align: center; color: #666;"><span class="loading-spinner"></span> Loading programs...</div>';
      
      try {
        // Get current form parameters
        const schoolYearId = document.querySelector('input[name="school_year_id"]')?.value;
        const semesterId = document.querySelector('input[name="semester_id"]')?.value;
        
        if (!schoolYearId || !semesterId) {
          throw new Error('Missing school year or semester information');
        }
        
        console.log('Fetching programs for:', { schoolYearId, semesterId, selectedCampuses });
        
        // Fetch programs for selected campuses
        const url = `{{ route('graduationdata.programs-by-campus') }}?school_year_id=${schoolYearId}&semester_id=${semesterId}&campus_ids=${selectedCampuses.join(',')}`;
        console.log('Fetch URL:', url);
        
        const response = await fetch(url);
        
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Received programs data:', data);
        
        // Update programs list
        if (data.programs && data.programs.length > 0) {
          programSelections.innerHTML = data.programs.map(program => `
            <div class="selection-item" data-value="${program.Id}">
              <input type="checkbox" name="programs[]" value="${program.Id}" id="program-${program.Id}">
              <label for="program-${program.Id}">
                ${program.program_name}
                <small>(${program.file_count} files, ${Number(program.total_graduate).toLocaleString()} graduate)</small>
              </label>
            </div>
          `).join('');
          
          // Update programs count
          updateProgramsCount(data.programs.length);
          
          // Re-attach event listeners to new checkboxes
          attachProgramEventListeners();
          console.log('Programs updated successfully');
        } else {
          programSelections.innerHTML = '<div style="padding: 20px; text-align: center; color: #666;">No programs found for selected campuses</div>';
          // Update programs count
          updateProgramsCount(0);
          console.log('No programs found for selected campuses');
        }
        
      } catch (error) {
        console.error('Error fetching programs:', error);
        programSelections.innerHTML = '<div style="padding: 20px; text-align: center; color: #ff6b6b;">Error loading programs. Please try again.</div>';
        updateProgramsCount(0);
      }
    } else {
      // Show empty state when no campus selected
      if (document.querySelectorAll('#campus-selections input[type="checkbox"]').length > 0) {
        programSelections.innerHTML = '<div style="padding: 20px; text-align: center; color: #999;"><i>No programs to display. Please select a campus first.</i></div>';
        updateProgramsCount(0);
        if (programsNotice) programsNotice.style.display = 'block';
        console.log('No campus selected, showing empty state');
      }
    }
    
    // Update validation
    validateForm();
  }

  // Function to update the programs count display
  function updateProgramsCount(count) {
    const programsCountElement = document.getElementById('programs-count');
    if (programsCountElement) {
      programsCountElement.textContent = `${count} items available`;
    }
  }

  // Function to attach event listeners to program checkboxes
  function attachProgramEventListeners() {
    const programItems = document.querySelectorAll('#program-selections .selection-item');
    programItems.forEach(item => {
      const checkbox = item.querySelector('input[type="checkbox"]');
      if (checkbox) {
        // Remove existing listeners
        checkbox.removeEventListener('change', handleProgramChange);
        // Add new listener
        checkbox.addEventListener('change', handleProgramChange);
        
        // Handle item click
        item.removeEventListener('click', handleProgramItemClick);
        item.addEventListener('click', handleProgramItemClick);
      }
    });
  }

  function handleProgramChange() {
    updateSelectionCount('program-selections');
  }

  function handleProgramItemClick(e) {
    if (e.target.type !== 'checkbox') {
      const checkbox = this.querySelector('input[type="checkbox"]');
      if (checkbox) {
        checkbox.checked = !checkbox.checked;
        updateSelectionCount('program-selections');
      }
    }
  }

  // Initial validation
  validateForm();
  
  // For grouped views, check if we should show programs initially
  const isGroupedView = document.querySelector('input[name="school_year_id"]') !== null;
  const hasCampusSelections = document.querySelectorAll('#campus-selections input[type="checkbox"]').length > 0;
  
  if (isGroupedView && hasCampusSelections) {
    console.log('Grouped view detected, checking initial campus selections...');
    // Check if any campuses are pre-selected and update programs accordingly
    const preSelectedCampuses = document.querySelectorAll('#campus-selections input[type="checkbox"]:checked');
    if (preSelectedCampuses.length > 0) {
      console.log('Pre-selected campuses found, updating programs...');
      updateProgramsByCampus();
    }
  }
});
// --- Robust session clearing for graduate flow ---
(function() {
  const GRADUATE_SESSION_KEY = 'graduateFlowActive';
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        const href = link.getAttribute('href') || '';
        if (!href.includes('/graduationdata')) {
          sessionStorage.removeItem(GRADUATE_SESSION_KEY);
          localStorage.removeItem('selectedDatasetIds');
        }
      });
    });
  });
})();
</script>
@endsection