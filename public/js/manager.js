// manager.js - summary numbers, chart and visit history

var visits = [];

// Get all visits from Laravel, then draw the page
function loadVisits() {
  sendRequest("/visits", "GET").then(function (result) {
    visits = result;
    showStats();
    showChart();
    showHistory();
  }).catch(showError);
}

// Summary cards at the top
function showStats() {
  var today = 0;
  var inside = 0;
  var overstaying = 0;
  var totalMinutes = 0;
  var finished = 0;

  for (var i = 0; i < visits.length; i++) {
    var v = visits[i];
    if (isToday(v.time_in)) {
      today++;
    }
    if (v.time_out === null) {
      inside++;
    } else {
      finished++;
      totalMinutes += (new Date(v.time_out) - new Date(v.time_in)) / 60000;
    }
    if (isOverstaying(v)) {
      overstaying++;
    }
  }

  var average = finished > 0 ? Math.round(totalMinutes / finished) : 0;

  var html = "";
  html += '<div class="stat"><div class="number">' + today + '</div><div class="label">Visits today</div></div>';
  html += '<div class="stat"><div class="number">' + inside + '</div><div class="label">Inside now</div></div>';
  html += '<div class="stat"><div class="number">' + overstaying + '</div><div class="label">Overstaying</div></div>';
  html += '<div class="stat"><div class="number">' + average + ' min</div><div class="label">Average visit</div></div>';
  document.getElementById("stats").innerHTML = html;
}

// Bar chart: how many visitors checked in during each hour today (8am to 7pm)
function showChart() {
  var counts = [];
  var biggest = 1;

  for (var hour = 8; hour <= 19; hour++) {
    var count = 0;
    for (var i = 0; i < visits.length; i++) {
      if (isToday(visits[i].time_in) && new Date(visits[i].time_in).getHours() === hour) {
        count++;
      }
    }
    counts.push(count);
    if (count > biggest) {
      biggest = count;
    }
  }

  var html = "";
  for (var j = 0; j < counts.length; j++) {
    var height = (counts[j] / biggest) * 100;
    html += '<div class="bar" style="height:' + height + '%" title="' + counts[j] + ' check-ins"><span>' + (j + 8) + "</span></div>";
  }
  document.getElementById("chart").innerHTML = html;
}

// Visit history table, using the search box and status filter
function showHistory() {
  var search = document.getElementById("searchBox").value.toLowerCase();
  var status = document.getElementById("statusFilter").value;
  var html = "";
  var shown = 0;

  for (var i = 0; i < visits.length; i++) {
    var v = visits[i];
    var text = (v.name + " " + getResidentLabel(v)).toLowerCase();

    if (text.indexOf(search) === -1) continue;
    if (status === "inside" && v.time_out !== null) continue;
    if (status === "left" && v.time_out === null) continue;
    if (status === "overstay" && !isOverstaying(v)) continue;

    var timeOut;
    if (v.time_out !== null) {
      timeOut = formatTime(v.time_out);
    } else if (isOverstaying(v)) {
      timeOut = '<span class="badge warning">Overstaying</span>';
    } else {
      timeOut = '<span class="badge">Inside</span>';
    }

    shown++;
    html += '<tr class="' + (isOverstaying(v) ? "overstay" : "") + '">';
    html += "<td>" + escapeHtml(v.name) + "</td>";
    html += "<td>" + escapeHtml(v.phone) + "</td>";
    html += "<td>" + escapeHtml(getResidentLabel(v)) + "</td>";
    html += "<td>" + escapeHtml(v.purpose) + "</td>";
    html += "<td>" + formatTime(v.time_in) + "</td>";
    html += "<td>" + timeOut + "</td>";
    html += "<td>" + getDuration(v.time_in, v.time_out) + "</td>";
    html += "</tr>";
  }

  if (shown === 0) {
    html = '<tr><td colspan="7" class="empty">No visits match. Clear the search or change the filter.</td></tr>';
  }
  document.getElementById("historyTable").innerHTML = html;
}

// Update the table whenever the manager types or changes the filter
document.getElementById("searchBox").addEventListener("input", showHistory);
document.getElementById("statusFilter").addEventListener("change", showHistory);

loadVisits();
