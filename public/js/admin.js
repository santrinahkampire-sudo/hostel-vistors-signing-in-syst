// admin.js - add and remove staff accounts and residents

// ---------- Staff accounts ----------
function loadUsers() {
  sendRequest("/users", "GET").then(function (users) {
    var html = "";
    for (var i = 0; i < users.length; i++) {
      var u = users[i];
      html += "<tr>";
      html += "<td>" + escapeHtml(u.name) + "</td>";
      html += "<td>" + escapeHtml(u.email) + "</td>";
      html += '<td><span class="badge">' + escapeHtml(u.role) + "</span></td>";
      html += '<td><button class="small danger" onclick="removeUser(' + u.id + ')">Remove</button></td>';
      html += "</tr>";
    }
    document.getElementById("userTable").innerHTML = html;
  }).catch(showError);
}

function removeUser(id) {
  if (!confirm("Remove this account?")) return;
  sendRequest("/users/" + id, "DELETE").then(function () {
    showMessage("Account removed.");
    loadUsers();
  }).catch(showError);
}

document.getElementById("userForm").addEventListener("submit", function (event) {
  event.preventDefault();
  var form = event.target;

  var newUser = {
    name: document.getElementById("userName").value.trim(),
    email: document.getElementById("userEmail").value.trim(),
    password: document.getElementById("userPassword").value,
    role: document.getElementById("userRole").value
  };

  sendRequest("/users", "POST", newUser).then(function () {
    showMessage("Account added.");
    form.reset();
    loadUsers();
  }).catch(showError);
});

// ---------- Residents ----------
function loadResidents() {
  sendRequest("/residents", "GET").then(function (residents) {
    var html = "";
    for (var i = 0; i < residents.length; i++) {
      var r = residents[i];
      html += "<tr>";
      html += "<td>" + escapeHtml(r.name) + "</td>";
      html += "<td>" + escapeHtml(r.room) + "</td>";
      html += "<td>" + escapeHtml(r.phone) + "</td>";
      html += '<td><button class="small danger" onclick="removeResident(' + r.id + ')">Remove</button></td>';
      html += "</tr>";
    }
    document.getElementById("residentTable").innerHTML = html;
  }).catch(showError);
}

function removeResident(id) {
  if (!confirm("Remove this resident?")) return;
  sendRequest("/residents/" + id, "DELETE").then(function () {
    showMessage("Resident removed.");
    loadResidents();
  }).catch(showError);
}

document.getElementById("residentForm").addEventListener("submit", function (event) {
  event.preventDefault();
  var form = event.target;

  var newResident = {
    name: document.getElementById("residentName").value.trim(),
    room: document.getElementById("residentRoom").value.trim(),
    phone: document.getElementById("residentPhone").value.trim()
  };

  sendRequest("/residents", "POST", newResident).then(function () {
    showMessage("Resident added.");
    form.reset();
    loadResidents();
  }).catch(showError);
});

loadUsers();
loadResidents();
