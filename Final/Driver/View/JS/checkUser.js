function checkUser()
{
    let username = document.getElementById("DrvUsername").value;
    let response = document.getElementById("DrvUsernameError");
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
    xhttp.open("POST", "../../Controller/driverregistercontroller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" +encodeURIComponent(username));


}