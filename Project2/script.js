document.getElementById('togglePassword').addEventListener('click', function () {
  const pwdField = document.getElementById('password');
  if (pwdField.type === 'password') {
    pwdField.type = 'text';
    this.textContent = '🔒';
  } else {
    pwdField.type = 'password';
    this.textContent = '👁️';
  }
});

document.getElementById('loginForm').addEventListener('submit', function (event) {
  event.preventDefault();
  validateForm();
});

function validateForm() {
  const firstName = document.getElementById('firstName');
  const lastName = document.getElementById('lastName');
  const password = document.getElementById('password');
  const repId = document.getElementById('repId');
  const phone = document.getElementById('phone');
  const email = document.getElementById('email');
  const emailConfirm = document.getElementById('emailConfirm');

  [firstName, lastName, password, repId, phone, email].forEach(el => el.classList.remove('highlight-error'));

  // 1. Validating First Name
  const nameRegex = /^[A-Za-z\s'-]+$/;
  if (!firstName.value.trim() || !nameRegex.test(firstName.value.trim())) {
    alert("First Name is required and must contain valid alphabetic characters.");
    return handleError(firstName);
  }

  // 2. Validating Lasr
  if (!lastName.value.trim() || !nameRegex.test(lastName.value.trim())) {
    alert("Last Name is required and must contain valid alphabetic characters.");
    return handleError(lastName);
  }

  // 3. Password Validation
  const passwordValue = password.value;
  const startsWithSpecial = /^[^A-Za-z0-9]/.test(passwordValue);
  const hasUppercase = /[A-Z]/.test(passwordValue);
  const hasDigit = /[0-9]/.test(passwordValue);
  const hasSpecial = /[^A-Za-z0-9]/.test(passwordValue);

  if (!passwordValue || passwordValue.length > 7 || !startsWithSpecial || !hasUppercase || !hasDigit || !hasSpecial) {
    alert("Password must be maximum 7 characters long, start with a special character, contain at least 1 uppercase letter, 1 special character, and 1 digit.");
    return handleError(password);
  }

  // 4. Rep ID Validation
  const idRegex = /^\d{4}$/;
  if (!idRegex.test(repId.value.trim())) {
    alert("Moving Representative's ID should consist of only numbers and be 4 digits in length.");
    return handleError(repId);
  }

  // 5. Phone Validating
  const phoneRegex = /^\d{3}[-\s]\d{3}[-\s]\d{4}\s+(ext|ext\.|x)?\s*\d+$/i;
  if (!phoneRegex.test(phone.value.trim())) {
    alert("Phone number must have 10 digits delineated by spaces or dashes, followed by an extension (e.g., 111-111-1111 ext 123).");
    return handleError(phone);
  }

  // 6. Email Validation 
  if (emailConfirm.checked) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,5}$/;
    if (!emailRegex.test(email.value.trim())) {
      alert("Please enter a valid email containing '@', a domain, and an extension of 2 to 5 characters.");
      return handleError(email);
    }
  }

 
  document.getElementById('loginForm').submit();
}

function handleError(inputElement) {
  inputElement.classList.add('highlight-error');
  inputElement.focus();
}

