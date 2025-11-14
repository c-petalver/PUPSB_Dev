@extends('layouts.webhead')

@section('content')

<h1 class="page-title">Select Variables</h1>

<div class="step-navigation">
  <a href="{{ url('/enrollmentdata') }}" class="{{ request()->is('enrollmentdata') ? 'active' : '' }}">Step 1: Datasets</a>
  <a href="#" class="{{ request()->is('enrollmentdata/variable*') ? 'active' : '' }}">Step 2: Select Variable</a>
  <a href="#" class="disabled-step">Step 3: Show Output</a>
</div>

<form id="variable-form" method="GET" action="{{ route('enrollmentdata.step3') }}">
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
            <li><strong>{{ $ds->school_year }} {{ $ds->semester_name }}</strong> - {{ $ds->campus_name }} {{ $ds->file_name ? '(' . $ds->file_name . ')' : '' }}</li>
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
                    <small>({{ $program->file_count }} files, {{ number_format($program->total_enrollment) }} enrollment)</small>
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
      <a href="{{ route('enrollmentdata.page') }}" class="btn-navigation btn-back">← Back</a>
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
        const url = `{{ route('enrollmentdata.programs-by-campus') }}?school_year_id=${schoolYearId}&semester_id=${semesterId}&campus_ids=${selectedCampuses.join(',')}`;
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
                <small>(${program.file_count} files, ${Number(program.total_enrollment).toLocaleString()} enrollment)</small>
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
// --- Robust session clearing for enrollment flow ---
(function() {
  const ENROLLMENT_SESSION_KEY = 'enrollmentFlowActive';
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', function(e) {
        const href = link.getAttribute('href') || '';
        if (!href.includes('/enrollmentdata')) {
          sessionStorage.removeItem(ENROLLMENT_SESSION_KEY);
          localStorage.removeItem('selectedDatasetIds');
        }
      });
    });
  });
})();
</script>
@endsection