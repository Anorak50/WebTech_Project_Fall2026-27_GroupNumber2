function checkUser()
{
    let userEmail = document.getElementById("AdmEmail").value;
    let response = document.getElementById("AdmEmailError");

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Error" + this.responseText;
        }
    };

    xhttp.open("POST", "../../Controller/adminRegisterController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&AdmEmail=" + encodeURIComponent(userEmail));
}
function checkAddUser()
{ 
    //console.log("AJAX function called");
    let userEmail = document.getElementById("addUserEmail").value;
    let response = document.getElementById("addUserEmailError");

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if (this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if (this.readyState == 4)
        {
            response.innerHTML = "Error" + this.responseText;
        }
    };

    xhttp.open("POST", "../../Controller/adminAddUserController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&addUserEmail=" + encodeURIComponent(userEmail));
}
