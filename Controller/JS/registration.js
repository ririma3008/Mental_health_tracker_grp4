function validateForm() {

    let name = document.getElementsByName("name")[0].value;
    let age = document.getElementsByName("age")[0].value;
    let password = document.getElementsByName("password")[0].value;

    // Check name
    if (name.length < 3) {
        alert("Name must be at least 3 characters.");
        return false;
    }

    // Check age
    if (age < 18 || age > 100) {
        alert("Age must be between 18 and 100.");
        return false;
    }

    // Check password
    if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
    }

    return true;
}