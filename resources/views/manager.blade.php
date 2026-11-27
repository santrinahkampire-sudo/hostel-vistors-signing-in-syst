@extends('layouts.app')
@section('title', 'Visits and reports')

@section('content')
  <h1>Visits and reports</h1>
  <p class="subtitle">See who has visited, who is inside now and when the gate is busiest.</p>

  <div class="stats" id="stats"></div>

  <div class="card">
    <h2>Check-ins by hour today</h2>
    <div class="chart" id="chart"></div>
  </div>

  <div class="card">
    <h2>Visit history</h2>
    <div class="filters">
      <input type="text" id="searchBox" placeholder="Search by visitor or resident">
      <select id="statusFilter">
        <option value="all">All visits</option>
        <option value="inside">Inside now</option>
        <option value="left">Checked out</option>
        <option value="overstay">Overstaying</option>
      </select>
    </div>
    <div class="table-box">
      <table>
        <thead>
          <tr><th>Visitor</th><th>Phone</th><th>Visiting</th><th>Purpose</th><th>Time in</th><th>Time out</th><th>Duration</th></tr>
        </thead>
        <tbody id="historyTable"></tbody>
      </table>
    </div>
  </div>
@endsection

@section('scripts')
  <script src="{{ asset('js/manager.js') }}"></script>
@endsection
