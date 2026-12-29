// jQuery checks that the name contains at least two characters.
$(document).ready(function () {
  $("#regForm").on("submit", function (event) {
    const studentName = $("#name").val().trim();
    if (studentName.length < 2) {
      alert("Please enter your full name (at least 2 characters).");
      event.preventDefault();
    }
  });
});