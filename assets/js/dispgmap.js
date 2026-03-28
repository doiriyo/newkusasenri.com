/*
 update 2010.11.29
 H.Nishioka
*/

var Asobi = {
	map: null,
	infoWindow: null
};
var markers = [];
Asobi.makeMarker = function(location) {
	var markerOptions = {
		map: Asobi.map,
		position: new google.maps.LatLng(location.lat, location.lng),
		icon: icon
	};
	var marker = new google.maps.Marker(markerOptions);
	markers.push(marker);

	Asobi.infoWindow = new google.maps.InfoWindow({
		maxWidth:500
	});

	google.maps.event.addListener(marker, 'click', function() {
		var content;
		content = '<div class="content">' +
			'<h3>' + location.name + '</h3>' +
		'</div>';
		Asobi.infoWindow.setContent(content);
		Asobi.infoWindow.open(Asobi.map, marker);
	});

}
Asobi.centerMap = function() {
	Asobi.map.setCenter(markers[markers.length-1].getPosition());
}
Asobi.closeInfoWindow = function() {
	Asobi.infoWindow.close();
};
Asobi.initialize = function() {
	var options = {
		zoom: zoomNum,
		center: new google.maps.LatLng(32.975453,131.042041),
		mapTypeId: google.maps.MapTypeId.ROADMAP,
		scrollwheel: false,
                styles: [{
			stylers: [
				{hue: "#f3d7c0"},//カラーコード
				{gamma: 1.0},//ガンマ値
				{saturation:0.5}//輝度
			]
		}]//彩度
	}
	Asobi.map = new google.maps.Map(document.getElementById("map_canvas"), options);
	for (var i = 0; i < locations.length; i++) {
		Asobi.makeMarker(locations[i]);
	}
	Asobi.centerMap();
	google.maps.event.addListener(Asobi.map, 'click', Asobi.closeInfoWindow);
}
window.onload = Asobi.initialize


