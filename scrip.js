const inputValue = document.getElementById('fullname');
const clear = document.getElementById('clear');
const form = document.querySelector('form');
const regi = document.getElementById('regi');

regi.addEventListener('click', (e) => {
  // ✅ Check subjects
  const selectedSubjects = document.querySelectorAll('input[name="subject[]"]:checked');
  if (selectedSubjects.length < 8) {
    e.preventDefault();
    alert("❌ Please select at least 8 subjects.");
    return;
  }

  // ✅ Check full name
  if (!inputValue.value.includes(" ")) {
    e.preventDefault();
    alert("Please enter your full name (include first and last name).");
    return;
  }

  // ✅ Check date of birth validity
  const selectedDate = new Date(document.getElementById("dob").value);
  const today = new Date();
  today.setHours(0, 0, 0, 0);

  if (selectedDate >= today) {
    e.preventDefault();
    alert("Date of birth cannot be today or in the future.");
    document.getElementById("dob").value = "";
    return;
  }

  const minAge = new Date();
  minAge.setFullYear(minAge.getFullYear() - 14);
  if (selectedDate > minAge) {
    e.preventDefault();
    alert("Age must be at least 14 years.");
    document.getElementById("dob").value = "";
    return;
  }
});

// ✅ Clear form button works properly
clear.addEventListener('click', (e) => {
  form.reset();
});




