// Corner Shelf Library
// These checks help the user. The real checks are in the PHP files.

// Register page: compare the two passwords before the form is sent
const registerForm = document.querySelector('#register-form');

if (registerForm) {
  registerForm.addEventListener('submit', function (event) {
    const password = document.querySelector('#password').value;
    const again = document.querySelector('#password-again').value;
    const message = document.querySelector('#register-message');

    if (password !== again) {
      event.preventDefault();
      message.textContent = 'The two passwords are not the same.';
      message.hidden = false;
    }
  });
}

// Admin page: ask before a book is deleted
const deleteForms = document.querySelectorAll('.delete-form');

deleteForms.forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (!confirm('Delete "' + form.dataset.title + '"?')) {
      event.preventDefault();
    }
  });
});
// Book form: show how many characters the title has
const titleInput = document.querySelector('#title');
const titleCount = document.querySelector('#title-count');

if (titleInput) {
  titleInput.addEventListener('input', function () {
    titleCount.textContent = titleInput.value.length + ' / 200';
  });
}