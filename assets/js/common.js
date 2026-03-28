/*
 update 2011.08.16
 H.Nishioka
*/

/* loading
--------------------------------------------------------------------------*/
$(window.onload = function(){
    setTimeout(function(){
        $("#loading").fadeOut();
    },500);
});


/* rollover
--------------------------------------------------------------------------*/
var w = $(window).width();
var x = 800;
if (w > x) {
	$(document).ready(function(){
		$("a:not(#home a,.pageTop > a)").hover(function(){
			$(this).fadeTo("fast", 0.75);
		},function(){
			$(this).fadeTo("fast", 1.0);
		});
	});
}


/*scroll
--------------------------------------------------------------------------*/
$(function(){
	$('a[href^=#]').click(function(){
		var speed = 500;
		var href= $(this).attr("href");
		var target = $(href == "#" || href == "" ? 'html' : href);
		var position = target.offset().top;
		//var position = target.offset().top-72;
		$("html, body").animate({scrollTop:position}, speed, "swing");
		return false;
	});
});


/* scrollfade
--------------------------------------------------------------------------*/
(function(){var a,b=function(a,b){return function(){return a.apply(b,arguments)}};a=function(){function a(){}return a.prototype.extend=function(a,b){var c,d;for(c in a)d=a[c],null!=d&&(b[c]=d);return b},a.prototype.isMobile=function(a){return/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(a)},a}(),this.ANI=function(){function c(a){null==a&&(a={}),this.scrollCallback=b(this.scrollCallback,this),this.scrollHandler=b(this.scrollHandler,this),this.start=b(this.start,this),this.scrolled=!0,this.config=this.util().extend(a,this.defaults)}return c.prototype.defaults={boxClass:"ani",animateClass:"animated",offset:0,mobile:!0},c.prototype.init=function(){var a;return this.element=window.document.documentElement,"interactive"===(a=document.readyState)||"complete"===a?this.start():document.addEventListener("DOMContentLoaded",this.start)},c.prototype.start=function(){var a,b,c,d;if(this.boxes=this.element.getElementsByClassName(this.config.boxClass),this.boxes.length){if(this.disabled())return this.resetStyle();for(d=this.boxes,b=0,c=d.length;c>b;b++)a=d[b],this.applyStyle(a,!0);return window.addEventListener("scroll",this.scrollHandler,!1),window.addEventListener("resize",this.scrollHandler,!1),this.interval=setInterval(this.scrollCallback,50)}},c.prototype.stop=function(){return window.removeEventListener("scroll",this.scrollHandler,!1),window.removeEventListener("resize",this.scrollHandler,!1),null!=this.interval?clearInterval(this.interval):void 0},c.prototype.show=function(a){return this.applyStyle(a),a.className=""+a.className+" "+this.config.animateClass},c.prototype.applyStyle=function(a,b){var c,d,e;return d=a.getAttribute("ani-duration"),c=a.getAttribute("ani-delay"),e=a.getAttribute("ani-iteration"),a.setAttribute("style",this.customStyle(b,d,c,e))},c.prototype.resetStyle=function(){var a,b,c,d,e;for(d=this.boxes,e=[],b=0,c=d.length;c>b;b++)a=d[b],e.push(a.setAttribute("style","visibility: visible;"));return e},c.prototype.customStyle=function(a,b,c,d){var e;return e=a?"visibility: hidden; -webkit-animation-name: none; -moz-animation-name: none; animation-name: none;":"visibility: visible;",b&&(e+="-webkit-animation-duration: "+b+"; -moz-animation-duration: "+b+"; animation-duration: "+b+";"),c&&(e+="-webkit-animation-delay: "+c+"; -moz-animation-delay: "+c+"; animation-delay: "+c+";"),d&&(e+="-webkit-animation-iteration-count: "+d+"; -moz-animation-iteration-count: "+d+"; animation-iteration-count: "+d+";"),e},c.prototype.scrollHandler=function(){return this.scrolled=!0},c.prototype.scrollCallback=function(){var a;return this.scrolled&&(this.scrolled=!1,this.boxes=function(){var b,c,d,e;for(d=this.boxes,e=[],b=0,c=d.length;c>b;b++)a=d[b],a&&(this.isVisible(a)?this.show(a):e.push(a));return e}.call(this),!this.boxes.length)?this.stop():void 0},c.prototype.offsetTop=function(a){var b;for(b=a.offsetTop;a=a.offsetParent;)b+=a.offsetTop;return b},c.prototype.isVisible=function(a){var b,c,d,e,f;return c=a.getAttribute("ani-offset")||this.config.offset,f=window.pageYOffset,e=f+this.element.clientHeight-c,d=this.offsetTop(a),b=d+a.clientHeight,e>=d&&b>=f},c.prototype.util=function(){return this._util||(this._util=new a)},c.prototype.disabled=function(){return!this.config.mobile&&this.util().isMobile(navigator.userAgent)},c}()}).call(this);

ani = new ANI({
	boxClass: 'ani',
	animateClass: 'animated',
	offset:0
});ani.init();

/* dropdown
--------------------------------------------------------------------------

$(function() {
	jQuery(document).ready(function($) {
		$(document).click(function() {
			$('.secondMenu > li > ul').slideUp("fast");
			$('.secondMenu > li').removeClass("selected");
		});
		$('.secondMenu > li').click(function(ev) {
			$(this).addClass("selected");
			var sub = $(this).children('ul');
			if ($(sub).is(':hidden')) {
				ev.stopPropagation();
				$('.secondMenu > li > ul:visible').slideUp("fast");
				$(sub).slideDown("fast");
			}
		});
		$('.secondMenu > li.page_item_has_children > a').click(function(ev) {
			ev.preventDefault();
			$('.secondMenu > li').removeClass("selected");
		});
	});
});
*/
/*
$(function() {
	var topBtn = $('.pageTop');
	//opBtn.hide();
	$(window).scroll(function () {
		var winTop = $(this).scrollTop();
		if (winTop >= 200) {
			//topBtn.fadeIn();
			topBtn.animate({bottom: "-90px" }, 400);
		} else if (winTop <= 200) {
			//topBtn.fadeOut();
			topBtn.animate({bottom: "-203px" }, 400);
		}
	});
});
*/

$(function() {
	var nav = $('.pageTop');
	//var navTop = nav.offset().top+200;
	var navTop = 300;
	var navHeight = nav.height();
	//nav.css('bottom', -navHeight+'px');
	$(window).scroll(function () {
		var winTop = $(this).scrollTop();
		if (winTop >= navTop) {
			nav.stop().animate({'bottom' : '-90px'}, 400);
		} else if (winTop <= navTop) {
			nav.stop().animate({'bottom' : '-203px'}, 400);
		}
	});
});



// add icon
/*

$(document).ready(function(){
	$('a[href$=".pdf"]').addClass('pdfLink');
	$('a[href$=".pdf\n"]').addClass('pdfLink');

	$('a[href$=".doc"]').addClass('docLink');
	$('a[href$=".doc\n"]').addClass('docLink');

	$('a[href$=".docx"]').addClass('docLink');
	$('a[href$=".docx\n"]').addClass('docLink');

	$('a[href$=".xls"]').addClass('xlsLink');
	$('a[href$=".xls\n"]').addClass('xlsLink');

	$('a[href$=".xlsx"]').addClass('xlsLink');
	$('a[href$=".xlsx\n"]').addClass('xlsLink');

	$('a[href$=".zip"]').addClass('zipLink');
	$('a[href$=".zip\n"]').addClass('zipLink');

	$('a[href$=".rtf"]').addClass('rtfLink');
	$('a[href$=".rtf\n"]').addClass('rtfLink');
});
*/


/* zebra table
--------------------------------------------------------------------------
var objectTag = "tr";

window.onload = function() {
	if(document.getElementsByTagName) {
		var el = document.getElementsByTagName(objectTag);
		for(var i=0; i<el.length; i++) {
			if(el[i].childNodes[0].tagName != "th") {
				if(i%2 == 1) {
					el[i].className = "odd";
				} else {
					el[i].className = "even";
				}
			}
		}
	}
}
*/


/* smart device
--------------------------------------------------------------------------*/

$(function(){
var menu = $('#globalNavigation'), // ?X?‰?C?h?C?“?・?e???j?…?[?d?w’e
    menuBtn = $('#smToggle'), // ???j?…?[?{?^?“?d?w’e
    header = $('#header'), // ???j?…?[?{?^?“?d?w’e
    body = $(document.body),
    menuHeight = menu.outerHeight();
	//menu.css('top', -menuHeight);


    // ???j?…?[?{?^?“?d?N???b?N?μ?????I“R?≪
    menuBtn.on('click', function(){
	    // body ?E open ?N?‰?X?d?t?^?・?e
	    body.toggleClass('open');
	        if(body.hasClass('open')){
	            // open ?N?‰?X?a body ?E?A?￠?A?￠???c???j?…?[?d?X?‰?C?h?C?“?・?e
	            //body.animate({'top' : menuHeight }, 200);
	            //header.animate({'top' : menuWidth }, 200);


	            //menu.animate({'top' : 0 }, 200);
menu.fadeIn();
	            menuBtn.addClass("selected");
	        } else {
	            // open ?N?‰?X?a body ?E?A?￠?A?￠?E?c?A???c?X?‰?C?h?A?E?g?・?e
	            //menu.animate({'top' : -menuHeight }, 200);
	            //body.animate({'top' : 0 }, 200);



	            //header.animate({'top' : 0 }, 200);
menu.fadeOut();
	            menuBtn.removeClass("selected");
	        }
	    });
});


/* google analytics
--------------------------------------------------------------------------*/


