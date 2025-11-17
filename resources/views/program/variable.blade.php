@extends('layouts.webhead')

@section('content')
<style>
  /* Reset and base */
  #variable-selection {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f9fafb;
    color: #333;
    max-width: 480px;
    margin: 20px auto;
    padding: 16px 24px;
    border-radius: 8px;
    box-shadow: 0 0 12px rgba(0,0,0,0.05);
  }

  .variable-selector p {
    margin: 0 0 12px;
    font-size: 14px;
    color: #555;
  }

  .marking-tips a {
    color: #1a73e8;
    text-decoration: none;
    font-weight: 600;
    margin-left: 8px;
  }

  .marking-tips a:hover {
    text-decoration: underline;
  }

  .elimination-info p {
    font-size: 13px;
    color: #d93025; /* error red */
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .mandatory {
    color: #d93025;
    font-weight: bold;
    margin-left: 4px;
  }

  .variable-box-container {
    margin-top: 16px;
  }

  .variable-value-select {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 16px;
  }

  .variable-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
  }

  .variable-header h2 {
    font-weight: 700;
    font-size: 18px;
    margin: 0;
    color: #222;
  }

  .variable-controls .btn {
    background: none;
    border: none;
    color: #1a73e8;
    font-weight: 600;
    cursor: pointer;
    margin-left: 8px;
    font-size: 14px;
    padding: 4px 8px;
    border-radius: 4px;
    transition: background-color 0.2s ease;
  }

  .variable-controls .btn:hover {
    background-color: #e8f0fe;
  }

  .selection-info {
    font-size: 13px;
    color: #666;
    margin-bottom: 12px;
    display: flex;
    gap: 20px;
    align-items: center;
  }

  .selection-info strong {
    color: #111;
  }

  .selection-info input {
    width: 40px;
    border: 1px solid #ccc;
    border-radius: 4px;
    text-align: center;
    font-size: 14px;
    background-color: #f5f5f5;
    cursor: default;
    pointer-events: none;
  }

  /* Custom listbox styles */
  .variable-listbox {
    width: 100%;
    max-height: 180px; /* fixed max height for scrolling */
    border: 1px solid #ccc;
    border-radius: 6px;
    overflow-y: auto;
    background: white;
  }

  .variable-listbox:focus {
    border-color: #1a73e8;
    box-shadow: 0 0 4px #1a73e8;
  }

  .variable-listbox .option {
    padding: 6px 12px;
    cursor: pointer;
  }

  .variable-listbox .option:hover,
  .variable-listbox .option:focus {
    background-color: #e8f0fe;
    color: #1a73e8;
    outline: none;
  }

  .variable-listbox .option.selected {
    background-color: #1a73e8;
    color: white;
  }
</style>

<div id="variable-selection" role="tabpanel" aria-labelledby="ui-id-1" aria-expanded="true" aria-hidden="false">
  <div class="variable-selector" data-viewpageurl="Table.aspx">

    <div class="marking-tips">
      <p>
        Mark your selections and choose between table on screen and file format.
        <a href="/PXWeb/pxweb/en/DB/DB__1A__PO/0011A6DPHH0.px/tips/?rxid=71227051-cefd-4ab8-a342-74dba4f9157b" target="_blank" rel="noopener">Marking tips</a>
      </p>
    </div>

    <div class="elimination-info" role="alert">
      <p>
        For variables marked <img src="mandatory.gif" alt="Select at least one value" /> you need to select at least one value.
      </p>
    </div>

    <div class="variable-box-container">

      <section class="variable-value-select" aria-labelledby="variable-title">

        <header class="variable-header">
          <h2 id="variable-title">Geographic Location <span class="mandatory">*</span></h2>
          <div class="variable-controls">
            <button type="button" class="btn select-all" title="Select all">Select all</button>
            <button type="button" class="btn deselect-all" title="Deselect all">Deselect all</button>
            <button type="button" class="btn sort-asc" title="Sort ascending">↑</button>
            <button type="button" class="btn sort-desc" title="Sort descending">↓</button>
          </div>
        </header>

        <div class="selection-info">
          <span>Total: <strong>135</strong></span>
          <span>Selected: <input type="text" value="0" readonly aria-live="polite" aria-atomic="true" /></span>
        </div>

        <div tabindex="0" class="variable-listbox" role="listbox" aria-multiselectable="false" aria-labelledby="variable-title" id="geo-location-listbox" aria-label="Select geographic locations">
          <div class="option" role="option" aria-selected="false" data-value="0">PHILIPPINES /a</div>
          <div class="option" role="option" aria-selected="false" data-value="1">NATIONAL CAPITAL REGION (NCR)</div>
          <div class="option" role="option" aria-selected="false" data-value="2">City of Manila</div>
          <div class="option" role="option" aria-selected="false" data-value="3">City of Mandaluyong</div>
          <div class="option" role="option" aria-selected="false" data-value="4">City of Marikina</div>
          <div class="option" role="option" aria-selected="false" data-value="5">City of Pasig</div>
          <div class="option" role="option" aria-selected="false" data-value="6">Quezon City</div>
          <div class="option" role="option" aria-selected="false" data-value="7">City of San Juan</div>
          <div class="option" role="option" aria-selected="false" data-value="8">City of Caloocan</div>
          <!-- Add more options as needed -->
        </div>

      </section>
    </div>
  </div>
</div>

<script>
  const listbox = document.getElementById('geo-location-listbox');
  const selectedCountInput = document.querySelector('.selection-info input');
  let options = Array.from(listbox.querySelectorAll('.option'));

  // Make options focusable for keyboard navigation
  options.forEach(option => {
    option.setAttribute('tabindex', '-1');
  });

  // Update selected count display
  function updateSelectedCount() {
    const selected = listbox.querySelectorAll('.option.selected').length;
    selectedCountInput.value = selected;
  }

  // Single selection toggle on click + redirect to show page
  listbox.addEventListener('click', (e) => {
    if (e.target.classList.contains('option')) {
      // Deselect others and select clicked option
      options.forEach(opt => {
        if(opt !== e.target) {
          opt.classList.remove('selected');
          opt.setAttribute('aria-selected', 'false');
        }
      });
      e.target.classList.add('selected');
      e.target.setAttribute('aria-selected', 'true');
      updateSelectedCount();

      // Redirect to show page with selected locationId
      const locationId = e.target.getAttribute('data-value');
      window.location.href = `/show/${locationId}`;
    }
  });

  // Keyboard support (space/enter to select + redirect)
  listbox.addEventListener('keydown', (e) => {
    const focused = document.activeElement;
    if (!focused.classList || !focused.classList.contains('option')) return;

    if (e.key === ' ' || e.key === 'Enter') {
      e.preventDefault();

      options.forEach(opt => {
        if(opt !== focused) {
          opt.classList.remove('selected');
          opt.setAttribute('aria-selected', 'false');
        }
      });

      focused.classList.add('selected');
      focused.setAttribute('aria-selected', 'true');
      updateSelectedCount();

      // Redirect on keyboard selection
      const locationId = focused.getAttribute('data-value');
      window.location.href = `/show/${locationId}`;
    }

    let idx = options.indexOf(focused);

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      if (idx < options.length - 1) options[idx + 1].focus();
      else options[0].focus();
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      if (idx > 0) options[idx - 1].focus();
      else options[options.length - 1].focus();
    }
  });

  // Select All button
  document.querySelector('.select-all').addEventListener('click', () => {
    options.forEach(opt => {
      opt.classList.add('selected');
      opt.setAttribute('aria-selected', 'true');
    });
    updateSelectedCount();
  });

  // Deselect All button
  document.querySelector('.deselect-all').addEventListener('click', () => {
    options.forEach(opt => {
      opt.classList.remove('selected');
      opt.setAttribute('aria-selected', 'false');
    });
    updateSelectedCount();
  });

  // Sort ascending button
  document.querySelector('.sort-asc').addEventListener('click', () => {
    options.sort((a, b) => a.textContent.localeCompare(b.textContent));
    options.forEach(opt => listbox.appendChild(opt));
  });

  // Sort descending button
  document.querySelector('.sort-desc').addEventListener('click', () => {
    options.sort((a, b) => b.textContent.localeCompare(a.textContent));
    options.forEach(opt => listbox.appendChild(opt));
  });

  // Initialize selected count
  updateSelectedCount();
</script>
@endsection
