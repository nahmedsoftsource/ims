
    var ib = null;
    var theMap = null; 
function initialize() {
    var latlng = new google.maps.LatLng(55.672962361614566, 12.56587028503418);

    var myMapOptions = {
         zoom: 15
        ,center: latlng
        ,mapTypeId: google.maps.MapTypeId.ROADMAP
        ,streetViewControl: false
    };
    theMap = new google.maps.Map(document.getElementById("map_canvas"), myMapOptions);
// namn
var name=[];
name.push('Test 1');
name.push('Test 2');

// positioner
var position=[];
position.push(new google.maps.LatLng(55.667093265894245,12.581255435943604));
position.push(new google.maps.LatLng(55.66453963191134, 12.584795951843262));
position.push(new google.maps.LatLng(55.66453963191134, 12.6000000));

// infoboxes
var infobox = [];
infobox.push("<div class='grid'><div class='listing_p height'><a href='/buy/detail.aspx' class='prop_img' title=''> <img src='/tmp/map_view.jpg' alt='' /></a><a title='View Details' class='offer_map' href='/buy/detail.aspx'>View Details >></a><div class='listing_detail'><h3>Arabian Ranches, Palm Era, Type C</h3>  <div class='fleft1'> <div class='prop_s'><dd> Property Type:</dd><dl>Apartment</dl></div><div class='prop_s'><dd>Property Size:</dd><dl>656 Sq.Ft</dl></div><div class='prop_s prop_r'><dd>Ref No.:</dd><dl>AP776</dl></div></div><div class='icons_area'><span class='bed'>1</span><span class='bath'>2</span><span class='parking'>1</span></div></div></div></div>");
infobox.push("<div class='grid'><div class='listing_p height'><a href='/buy/detail.aspx' class='prop_img' title=''> <img src='/tmp/map_view.jpg' alt='' /></a><a title='View Details' class='offer_map' href='/buy/detail.aspx'>View Details >></a><div class='listing_detail'><h3>Arabian Ranches, Palm Era, Type C</h3>  <div class='fleft1'> <div class='prop_s'><dd> Property Type:</dd><dl>Apartment</dl></div><div class='prop_s'><dd>Property Size:</dd><dl>656 Sq.Ft</dl></div><div class='prop_s prop_r'><dd>Ref No.:</dd><dl>AP776</dl></div></div><div class='icons_area'><span class='bed'>1</span><span class='bath'>2</span><span class='parking'>1</span></div></div></div></div>");

  ib = new InfoBox({});

for (i = 0; i < position.length; i += 1) {
// Call function
createMarkers(position[i], infobox[i], name[i]);
}

function createMarkers(position,content,name) {
    // alert("createMarkers("+position+","+content+","+name+")");
    var marker = new google.maps.Marker({
        map: theMap,
        draggable: false,
        position: position,
        visible: true,

		icon:'/images/ico.png'
    });

    var boxText = document.createElement("div");
    boxText.style.cssText = "width: 219px !important; padding: 0px; margin:0px;";
    boxText.innerHTML = content;

    var myOptions = {
         content: boxText
        ,disableAutoPan: false
        ,maxWidth: 0
        ,pixelOffset: new google.maps.Size(-37, -120)
        ,zIndex: null
        ,boxStyle: { 
            opacity: 1
          
         }
        //,closeBoxMargin: "-222px 59px 0 37px"
        ,closeBoxURL: "http://www.google.com/intl/en_us/mapfiles/close.gif"
        ,infoBoxClearance: new google.maps.Size(1, 1)
        ,isHidden: false
        ,pane: "floatPane"
        ,enableEventPropagation: false
    };

    google.maps.event.addListener(marker, "click", function (e) {
    // alert("click");
        ib.setOptions(myOptions);
        ib.open(theMap, this);
    });

    ib.open(theMap, marker);
    ib.hide();

    }

}

