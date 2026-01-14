console.log('Welcome !');

const ajax = new XMLHttpRequest();

ajax.onreadystatechange = function(){
  if(this.readyState === 4 && this.status === 200){
    // console.log(this.responseText);
  }
}

ajax.open("GET", "/login", true);
ajax.send();
//console.log(ajax);
