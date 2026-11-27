@extends('layouts.app')
@section('title', 'Gate')

@section('content')
  <h1>Gate</h1>
  <p class="subtitle">Check visitors in when they arrive and out when they leave.</p>

  <div class="two-columns">

    <div class="card">
      <h2>Check in a visitor</h2>
      <form id="checkinForm">
        <label for="visitorName">Visitor name</label>
        <input type="text" id="visitorName" required>

        <label for="visitorPhone">Phone number</label>
        <input type="tel" id="visitorPhone" placeholder="0772 123 456" pattern="0[0-9 ]{9,12}" title="Enter a Ugandan number, e.g. 0772 123 456" required>

        <label for="residentSelect">Visiting</label>
        <select id="residentSelect" required></select>

        <label for="purpose">Purpose</label>
        <select id="purpose">
          <option>Friend</option>
          <option>Family</option>
          <option>Study group</option>
          <option>Delivery</option>
          <option>Other</option>
        </select>

        <button type="submit">Check in visitor</button>
      </form>
    </div>

    <div class="card">
      <h2>Inside now <span class="badge" id="insideCount"></span></h2>
      <p class="subtitle">Rows turn amber after 2 hours inside.</p>
      <div class="table-box">
        <table>
          <thead>
            <tr><th>Visitor</th><th>Visiting</th><th>Time in</th><th>Inside for</th><th></th></tr>
          </thead>
          <tbody id="insideTable"></tbody>
        </table>
      </div>
    </div>

  </div>
@endsection

@section('scripts')
  <script src="{{ asset('js/guard.js') }}"></script>
@endsection
