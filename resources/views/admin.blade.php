@extends('layouts.app')
@section('title', 'Users and residents')

@section('content')
  <h1>Users and residents</h1>
  <p class="subtitle">Manage who can sign in and which residents can be visited.</p>

  <div class="two-columns">

    <div>
      <div class="card">
        <h2>Add a staff account</h2>
        <form id="userForm">
          <label for="userName">Full name</label>
          <input type="text" id="userName" required>
          <label for="userEmail">Email</label>
          <input type="email" id="userEmail" required>
          <label for="userPassword">Password (at least 6 characters)</label>
          <input type="password" id="userPassword" minlength="6" required>
          <label for="userRole">Role</label>
          <select id="userRole">
            <option value="guard">Security guard</option>
            <option value="manager">Hostel manager</option>
            <option value="admin">Administrator</option>
          </select>
          <button type="submit">Add account</button>
        </form>
      </div>

      <div class="card">
        <h2>Add a resident</h2>
        <form id="residentForm">
          <label for="residentName">Full name</label>
          <input type="text" id="residentName" required>
          <label for="residentRoom">Room</label>
          <input type="text" id="residentRoom" required>
          <label for="residentPhone">Phone number</label>
          <input type="tel" id="residentPhone" required>
          <button type="submit">Add resident</button>
        </form>
      </div>
    </div>

    <div>
      <div class="card">
        <h2>Staff accounts</h2>
        <div class="table-box">
          <table>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th></th></tr></thead>
            <tbody id="userTable"></tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h2>Residents</h2>
        <div class="table-box">
          <table>
            <thead><tr><th>Name</th><th>Room</th><th>Phone</th><th></th></tr></thead>
            <tbody id="residentTable"></tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
@endsection

@section('scripts')
  <script src="{{ asset('js/admin.js') }}"></script>
@endsection
