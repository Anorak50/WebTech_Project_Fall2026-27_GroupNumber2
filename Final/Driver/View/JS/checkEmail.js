function checkEmail()
{
    let email = document.getElementById("DriverEmail").value;
    let response = document.getElementById("DriverEmailError");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4  && this.status ==200)
        {
            response.innerHTML=this.responseText;
        }
        else if (this.readyState==4)
        {
            response.innerHTML ="Error"+this.responseText;
        }
    }
    xhttp.open("POST", "../../Controller/leavescontroller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" +encodeURIComponent(email));


}