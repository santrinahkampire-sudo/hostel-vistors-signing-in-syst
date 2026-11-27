// common.js
// Helper functions used by every page. This file talks to Laravel with sendRequest().

var OVERSTAY_MINUTES = 120; // a visitor inside longer than this is marked as overstaying

// Stops special characters in names from breaking the page
function escapeHtml(text) {
  var div = document.createElement("div");
  div.textContent = text;
  return div.innerHTML;
}

// Turns a date from Laravel into something like 02:30 PM
function formatTime(dateString) {
  return new Date(dateString).toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
}

// Shows how long a visit lasted, e.g. "1h 20m". If timeOut is null the visitor is still inside.
function getDuration(timeIn, timeOut) {
  var start = new Date(timeIn);
  var end = timeOut ? new Date(timeOut) : new Date();
  var minutes = Math.round((end - start) / 60000);
  if (minutes >= 60) {
    return Math.floor(minutes / 60) + "h " + (minutes % 60) + "m";
  }
  return minutes + " min";
}

// True if the visitor is still inside after the allowed time
function isOverstaying(visit) {
  var minutesInside = (new Date() - new Date(visit.time_in)) / 60000;
  return visit.time_out === null && minutesInside > OVERSTAY_MINUTES;
}

// True if the date is today
function isToday(dateString) {
  return new Date(dateString).toDateString() === new Date().toDateString();
}

// Returns "Name (Room)" for the resident of a visit
function getResidentLabel(visit) {
  if (visit.resident) {
    return visit.resident.name + " (" + visit.resident.room + ")";
  }
  return "Unknown resident";
}

// Shows a small message at the bottom of the screen for 3 seconds
function showMessage(text) {
  var box = document.createElement("div");
  box.className = "message";
  box.textContent = text;
  document.body.appendChild(box);
  setTimeout(function () { box.remove(); }, 3000);
}

// Shows the error message when a request to Laravel fails
function showError(error) {
  showMessage(error.message);
}

// Sends a request to Laravel and gives back the JSON answer.
// url: e.g. "/visits"   method: "GET", "POST" or "DELETE"   body: an object to send (optional)
function sendRequest(url, method, body) {
  var token = document.querySelector('meta[name="csrf-token"]').content;

  var options = {
    method: method,
    headers: {
      "Content-Type": "application/json",
      "Accept": "application/json",
      "X-CSRF-TOKEN": token
    }
  };
  if (body) {
    options.body = JSON.stringify(body);
  }

  return fetch(url, options).then(function (response) {
    return response.json().then(function (result) {
      if (!response.ok) {
        // Laravel sends a "message" when something is wrong (for example a validation error)
        throw new Error(result.message || "Something went wrong. Please try again.");
      }
      return result;
    });
  });
}
