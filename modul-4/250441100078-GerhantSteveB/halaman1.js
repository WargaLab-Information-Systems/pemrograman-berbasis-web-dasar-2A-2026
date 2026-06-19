document.getElementById("loginForm").addEventListener("submit", function(e) {
    e.preventDefault()

    const email = document.getElementById("email")
    const password = document.getElementById("password")
    const emailPattern = /^[^ ]+@gmail\.com$/

    const emailError = document.getElementById("emailError")
    const passwordError = document.getElementById("passwordError")

    emailError.textContent = ""
    passwordError.textContent = ""

    if (email.value === "") {
        emailError.textContent = "email tidak boleh kosong"
    }

    else if (!emailPattern.test(email.value)) {
        emailError.textContent = "format email tidak valid"
    }

    if (password.value === "") {
        passwordError.textContent = "password tidak boleh kosong"
    }

    else if (password.value.length < 8) {
        passwordError.textContent = "password harus 8 karakter"
    }

    if (emailError.textContent === "" && passwordError.textContent === "")
    {alert("login berhasil")}
})