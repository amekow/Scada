function myLoadHeader() 
{ 
	$(document).ready(function()
	{ 
		$('#myHeader').load("header.php"); 
	}); 
}

function loadStatus() {
    
    $('#status').load("ajax/stan_uslug.php");
    setInterval(status,10000);
}
let i = 0;
function status(){
    $('#status').load("ajax/stan_uslug.php");
}