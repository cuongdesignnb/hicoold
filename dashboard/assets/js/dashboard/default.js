function startTime() {
  var today = new Date();
  var h = today.getHours();
  var m = today.getMinutes();
  var s = today.getSeconds();
  var dd = today.getDay();
  var mm = today.getMonth();
  var yy = today.getFullYear();
  // var s = today.getSeconds();
  var ampm = h >= 12 ? "Chiều" : "Sáng";
  h = h % 12;
  h = h ? h : 12;
  m = checkTime(m);
  // s = checkTime(s);
  document.getElementById("txt").innerHTML = dd + "/"+mm+"/"+ yy+ "<br>" + h + ":" + m + ":" + s + " " + ampm;
  var t = setTimeout(startTime, 500);
}
function checkTime(i) {
  if (i < 10) {
    i = "0" + i;
  } // add zero in front of numbers < 10
  return i;
}
