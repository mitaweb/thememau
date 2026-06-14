//https://www.cambiaresearch.com/articles/15/javascript-char-codes-key-codes
jQuery(document).keydown(function(e){
    if(e.which === 16 || e.which === 17  || e.which === 18 || e.which === 121 || e.which === 123) {
        e.preventDefault();
        //alert("lêu lêu");
        return false;
    }else if( e.ctrlKey === true && e.which === 85 ) return false; //ctrl u
    else if( e.ctrlKey === true && e.which === 65 ) return false; //ctrl a
    else if( e.ctrlKey === true && e.which === 67 ) return false; //ctrl c
    else if( e.ctrlKey === true && e.which === 88 ) return false; //ctrl x
    else if( e.ctrlKey === true && e.which === 83 ) return false; //ctrl s
    console.log(e.which);
});

// right click code
var isNS = (navigator.appName == "Netscape") ? 1 : 0;
if(navigator.appName == "Netscape") document.captureEvents(Event.MOUSEDOWN||Event.MOUSEUP);
function mischandler(){
    //alert('This is Function Disabled');
    return false;
}
document.oncontextmenu = mischandler;
function mousehandler(e){
    var myevent = (isNS) ? e : event;
    var eventbutton = (isNS) ? myevent.which : myevent.button;
    if((eventbutton==2)||(eventbutton==3)) return false;
}

document.onmousedown = mousehandler;
document.onmouseup = mousehandler;


