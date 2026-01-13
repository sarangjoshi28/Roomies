function validateForm() {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;
  
    
    if (/\d/.test(name)) {
      alert("Name should not contain numbers");
      return false;
    }
  
   
    if (!email.includes("@") || !email.includes(".")) {
      alert("Enter a valid email address");
      return false;
    }
  
    
    if (password.length < 6) {
      alert("Password must be at least 6 characters");
      return false;
    }
  
    
    alert("Form submitted successfully!");
    return true;
  }
  