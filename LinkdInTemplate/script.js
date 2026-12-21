const email =document.getElementById("email");
const password = document.getElementById("password");




const showPass = document.getElementById("pass-icon");

showPass.addEventListener("click", function () {

  if (password.type == "password") {
    password.type = "text";

    showPass.classList.remove("fa-eye");
    showPass.classList.add("fa-eye-slash")
  }else{
    password.type = "password";

    showPass.classList.remove("fa-eye-slash");
    showPass.classList.add("fa-eye")
  }
});



const loginform = document.getElementById("login-form");

loginform.addEventListener("submit", function(){

  const emai = email.value;
  const pass = password.value;


  console.log("Email: ",emai);
  console.log("Password: ",pass);

  const result = document.getElementById("result");
  result.innerText = `Email: ${emai} \nPassword: ${pass}`;

  result.innerText = "Email: " + emai +
                    "\nPassword: " + pass;

                    


});














