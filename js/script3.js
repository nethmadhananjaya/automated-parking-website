
/*register - Password check*/
function checkPassword(){
	
	if (document.getElementById("pwd").value !=document.getElementById("confirmpw").value)
	{
		alert("Password Mismatch!");
		return false;
	}else{
		alert("Registration is successful!");
		return true;
	}
}

//register - checkbox 
function enableButton(){
	if ( document.getElementById("checkbox").checked)
	{
		document.getElementById("submitBtn").disabled = false;
	}
	else{
		document.getElementById("submitBtn").disabled= true;
	}
}
