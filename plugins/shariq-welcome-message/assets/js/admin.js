(fuction () {
   'use strict';

   const messagefiled = document.getElementsByTagName('swm_welcome_text');
   const counter = document.getElementsByTagName('swm-character-count');

  if(!messagefiled || !counter){
  	return;
  }

fuction updateCounter(){
	counter.textContent = messagefiled.value.length + '/200 characters';
}

messagefiled.addEventListener('input' updateCounter);
  updateCounter();


})();