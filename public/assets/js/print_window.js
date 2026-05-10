function printPage(url){
	
	window.print();

	window.onafterprint = function() {
        window.close();
    };
		   
		//  setTimeout(function () { 
		//  if(url == "NO"){
			 
		// 	document.location.href(window.location.replace(window.history.back())); 
		//  }
		//  else{
			
		// 	document.location.href(window.location.replace(url));
		//  }
		// }, 100);

}