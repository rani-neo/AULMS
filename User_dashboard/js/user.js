// User_dashboard/js/user.js

document.addEventListener('DOMContentLoaded', function () {
  // 1) Validate "Borrow Selected Books" on Browse Books page
  const browseForm = document.querySelector('form[action="borrow_book.php"]');

  if (browseForm) {
    browseForm.addEventListener('submit', function (e) {
      const checked = browseForm.querySelectorAll('input[name="selected_books[]"]:checked');

      if (checked.length === 0) {
        e.preventDefault();
        alert('Please select at least one book to borrow.');
      }
    });
  }

  
});
