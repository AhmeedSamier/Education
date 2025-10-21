document.getElementById('login-form').addEventListener('submit', function(event) {
    event.preventDefault();

    var email = document.getElementById('email').value;
    var password = document.getElementById('password').value;

    // Check if email and password are not empty
    if (email === '' || password === '') {
      alert('Please enter your email and password.');
      return;
    }

    // Check if email and password match a user in the system
    // (This should be done on the server side in a real-world application)
    var users = [
      { email: 'ahmed473848@fci.bu.edu.eg', password: '123' },
      { email: 'ahmed473848@fci.bu.edu.eg', password: '123' },
      { email: 'as299357@gmail.com', password: '123' }
    ];
    var user = users.find(function(user) {
      return user.email === email && user.password === password;
    });

    if (!user) {
      alert('Invalid email or password.');
      return;
    }

    // If email and password are valid, redirect to the home page
    window.location.href = "index.html";//ظبط الدنيا انت بقي 
  });



  // Get all the checkboxes and the submit button
  // Get all the checkboxes
  const checkboxes = document.querySelectorAll('input[type="checkbox"]');
  
  // Add event listener to each checkbox
  checkboxes.forEach(checkbox => {
    checkbox.addEventListener('change', function() {
      const checkedCheckboxes = document.querySelectorAll('input[type="checkbox"]:checked');
      const submitBtn = document.getElementById('submitBtn');
      
      // Enable the submit button if at least 6 checkboxes are checked
      if (checkedCheckboxes.length >= 6) {
        submitBtn.disabled = false;
      } else {
        submitBtn.disabled = true;
      }
    });
  });
