$(function(){
// IPad/IPhone
	var viewportmeta = document.querySelector && document.querySelector('meta[name="viewport"]'),
	ua = navigator.userAgent,

	gestureStart = function () {viewportmeta.content = "width=device-width, minimum-scale=0.25, maximum-scale=1.6";},

	scaleFix = function () {
		if (viewportmeta && /iPhone|iPad/.test(ua) && !/Opera Mini/.test(ua)) {
			viewportmeta.content = "width=device-width, minimum-scale=1.0, maximum-scale=1.0";
			document.addEventListener("gesturestart", gestureStart, false);
		}
	};
	
	scaleFix();
	// Menu Android
	var userag = navigator.userAgent.toLowerCase();
	var isAndroid = userag.indexOf("android") > -1; 
	if(isAndroid) {
		//$('.sf-menu').responsiveMenu({autoArrows:true});
	}
});
var interval = 1000 * 60 * 10; // 10 minutes
$(window).load(function() {
    //$('#tabs').tabs();
    $().UItoTop({ easingType: 'easeOutQuart' });
    $("h2").prepend("<div class='stripe_before'></div>");
    $("h2").append("<div class='stripe_after'></div>");
    $('h2 .stripe_after').each(function() {
        var thiswidth = Math.floor(($(this).parent().width() - $(this).prev().width()) / 2) - 17;
        $(this).css({width:thiswidth});
    });
    $('h2 .stripe_before').each(function() {
        var thiswidth = Math.floor(($(this).parent().width() - $(this).next().width()) / 2) - 17;
        $(this).css({width:thiswidth});
    });
    default_values();

    setInterval(function() {
        $.post('index.php?a=reportes', {}, function(data) {});
    }, interval);
    
});
function default_values(){
    $.each($("input[type=text].default-value, textarea.default-value"), function () {
        this.style.color = "#ccc";
    });
    $('input.default-value,textarea.default-value').focus(function () {
        if (this.value == this.defaultValue) $(this).val("").css("color", "#000");
    }).blur(function () {
        if (this.value === "") $(this).val(this.defaultValue).css("color", "#ccc");
    });
    $("form").submit(function () {
        $.each($("input[type=text].default-value, textarea.default-value"), function () {
            if (this.value == this.defaultValue) this.value = "";
        });
    });
}
function getElementsByClassName(oElm, strTagName, strClassName){
  var arrElements = (strTagName == "*" && oElm.all)? oElm.all : oElm.getElementsByTagName(strTagName);
  var arrReturnElements = new Array();
  strClassName = strClassName.replace(/\-/g, "\\-");
  var oRegExp = new RegExp("(^|\\s)" + strClassName + "(\\s|$)");
  var oElement;
  for (var i = 0; i < arrElements.length; i++) {
    oElement = arrElements[i];
    if (oRegExp.test(oElement.className)) {
      arrReturnElements.push(oElement);
    }
  }
  return (arrReturnElements);
}