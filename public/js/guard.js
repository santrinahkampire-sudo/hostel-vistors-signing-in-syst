// guard.js - the gate page: check visitors in and out

var visits = [];

// Fill the "Visiting" dropdown with residents from Laravel
function loadResidents() {
  sendRequest("/residents", "GET").then(function (residents) {
    var html = '<option value="">Choose a resident</option>';
    for (var i = 0; i < residents.length; i++) {
      html += '<option value="' + residents[i].id + '">' + escapeHtml(residents[i].name) + " - " + escapeHtml(residents[i].room) + "</option>";
    }
    document.getElementById("residentSelect").innerHTML = html;
  }).catch(showError);
}

// Get all visits from Laravel, then show the ones still inside
function loadVisits() {
  sendRequest("/visits", "GET").then(function (result) {
    visits = result;
    showVisitorsInside();
  }).catch(showError);
}

// Show every visit that has no time out yet
function showVisitorsInside() {
  var html = "";
  var count = 0;

  for (var i = 0; i < visits.length; i++) {
    var v = visits[i];
    if (v.time_out === null) {
      count++;
      var rowClass = isOverstaying(v) ? "overstay" : "";
      html += '<tr class="' + rowClass + '">';
      html += "<td>" + escapeHtml(v.name) + '<br><span class="phone">' + escapeHtml(v.phone) + "</span></td>";
      html += "<td>" + escapeHtml(getResidentLabel(v)) + "</td>";
      html += "<td>" + formatTime(v.time_in) + "</td>";
      html += "<td>" + getDuration(v.time_in, null) + "</td>";
      html += '<td><button class="small outline" onclick="checkOut(' + v.id + ')">Check out</button></td>';
      html += "</tr>";
    }
  }

  if (count === 0) {
    html = '<tr><td colspan="5" class="empty">No visitors inside. New check-ins will appear here.</td></tr>';
  }
  document.getElementById("insideTable").innerHTML = html;
  document.getElementById("insideCount").textContent = count;
}

// Called when the guard presses "Check out"
function checkOut(visitId) {
  sendRequest("/visits/" + visitId + "/checkout", "POST").then(function (visit) {
    showMessage("Checked out " + visit.name + " after " + getDuration(visit.time_in, visit.time_out) + ".");
    loadVisits();
  }).catch(showError);
}

// Called when the check in form is submitted
document.getElementById("checkinForm").addEventListener("submit", function (event) {
  event.preventDefault();
  var form = event.target;

  var newVisit = {
    name: document.getElementById("visitorName").value.trim(),
    phone: document.getElementById("visitorPhone").value.trim(),
    resident_id: document.getElementById("residentSelect").value,
    purpose: document.getElementById("purpose").value
  };

  sendRequest("/visits", "POST", newVisit).then(function (visit) {
    showMessage("Checked in " + visit.name + ". Visiting " + visit.resident.name + ".");
    form.reset();
    loadVisits();
  }).catch(showError);
});

loadResidents();
loadVisits();
setInterval(showVisitorsInside, 60000); // refresh the "Inside for" times every minute
