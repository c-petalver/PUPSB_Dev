@extends('layouts.webhead')

@section('content')
<style>
  body {
    font-family: 'Arial', sans-serif;
    background-color: #f8f9fa;
    padding: 40px;
  }

  .controls-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
  }

  select, .export-button {
    padding: 8px 12px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: white;
    cursor: pointer;
  }

  .export-button {
    background-color: #007bff;
    color: white;
    border: none;
  }

  .export-button:hover {
    background-color: #0056b3;
  }

  .section-header {
    background-color: #e7f0fa;
    padding: 12px;
    margin-top: 15px;
    font-weight: bold;
    cursor: pointer;
    border: 1px solid #c3d9ec;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background-color: white;
  }

  th, td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: left;
    font-size: 14px;
  }

  th {
    background-color: #f2f2f2;
    font-weight: bold;
  }

  #chartView {
    display: none;
    margin-top: 20px;
    background: white;
    padding: 20px;
    border: 1px solid #ccc;
  }

  #chartImage {
    max-width: 100%;
    height: auto;
  }

  .footer-note {
    margin-top: 40px;
    font-size: 12px;
    color: #777;
    text-align: center;
  }

  /* Responsive Media Queries */
  @media (max-width: 768px) {
    body {
      padding: 20px;
    }

    .controls-row {
      flex-direction: column;
      align-items: stretch;
    }

    select, .export-button {
      width: 100%;
      font-size: 16px;
    }

    th, td {
      font-size: 13px;
      padding: 8px;
    }

    .section-header {
      font-size: 16px;
    }

    h2, h4 {
      font-size: 18px;
      text-align: center;
    }
  }

  @media (max-width: 480px) {
    select, .export-button {
      font-size: 15px;
      padding: 10px;
    }

    th, td {
      font-size: 12px;
    }

    h2 {
      font-size: 16px;
    }
  }
</style>

<h2>Enrollment Data</h2>

<div class="controls-row">
  <select>
    <option selected="selected" value="Edit and Calculate">Edit and Calculate</option>
    <option value="Addition">Add variable values</option>
    <option value="subtract">Subtract variable values</option>
  </select>

  <select onchange="switchLayout(this.value)">
    <option value="table">View as Table</option>
    <option value="pie">View as Pie Chart</option>
    <option value="bar">View as Bar Chart</option>
  </select>

  <select>
    <option disabled selected>Save table as</option>
    <option value="pdf">PDF</option>
    <option value="excel">Excel</option>
    <option value="csv">CSV</option>
  </select>

  <button class="export-button" onclick="exportData()">Export</button>
</div>

<div class="section-header" onclick="toggleSection(this)">+ Table settings</div>
<div class="section-header" onclick="toggleSection(this)">+ Save your retrieval</div>

<h4>Total Population, Household Population, and Number of Households by Region and Province/Highly Urbanized City: Philippines, 2020</h4>

<div id="tableView">
  <table id="populationTable">
    <thead>
      <tr>
        <th>Province</th>
        <th>Household Population</th>
        <th>Number of Households</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>...Aurora</td>
        <td>234,991</td>
        <td>57,037</td>
      </tr>
      <!-- More rows can be added here -->
    </tbody>
  </table>
</div>

<div id="chartView">
  <h4 id="chartTitle">Chart Preview</h4>
  <img id="chartImage" src="https://via.placeholder.com/600x300?text=Chart+View" alt="Chart Placeholder">
</div>

<div class="footer-note">
  2025 Philippine Statistics Authority. All content is public domain unless otherwise stated.
</div>

<script>
  function switchLayout(type) {
    const table = document.getElementById('tableView');
    const chart = document.getElementById('chartView');
    const chartImage = document.getElementById('chartImage');
    const chartTitle = document.getElementById('chartTitle');

    if (type === 'table') {
      table.style.display = 'block';
      chart.style.display = 'none';
    } else {
      table.style.display = 'none';
      chart.style.display = 'block';

      if (type === 'pie') {
        chartImage.src = 'https://via.placeholder.com/600x300?text=Pie+Chart';
        chartTitle.textContent = 'Pie Chart Preview';
      } else if (type === 'bar') {
        chartImage.src = 'https://via.placeholder.com/600x300?text=Bar+Chart';
        chartTitle.textContent = 'Bar Chart Preview';
      }
    }
  }

  function toggleSection(elem) {
    elem.textContent = elem.textContent.startsWith('+')
      ? elem.textContent.replace('+', '–')
      : elem.textContent.replace('–', '+');
  }

  function exportData() {
    alert('Exporting data...');
    // Add actual export logic here later if needed
  }
</script>
@endsection
