/* Archive filter (Show all / Musicians / Authors). Same behaviour as the live site's footer script:
 * each artist card has the .column class plus its type class, and cards get the .tadaa class when shown. */
function w3AddClass(element, name) {
	var arr1 = element.className.split(" ");
	var arr2 = name.split(" ");
	for (var i = 0; i < arr2.length; i++) {
		if (arr1.indexOf(arr2[i]) == -1) {
			element.className += " " + arr2[i];
		}
	}
}

function w3RemoveClass(element, name) {
	var arr1 = element.className.split(" ");
	var arr2 = name.split(" ");
	for (var i = 0; i < arr2.length; i++) {
		while (arr1.indexOf(arr2[i]) > -1) {
			arr1.splice(arr1.indexOf(arr2[i]), 1);
		}
	}
	element.className = arr1.join(" ");
}

function filterSelection(c) {
	var x = document.getElementsByClassName("column");
	if (c == "all") c = "";
	for (var i = 0; i < x.length; i++) {
		w3RemoveClass(x[i], "tadaa");
		if (x[i].className.indexOf(c) > -1) w3AddClass(x[i], "tadaa");
	}
}

(function () {
	function init() {
		filterSelection("all");
		var container = document.getElementById("myBtnContainer");
		if (!container) return;
		var btns = container.getElementsByClassName("btn");
		for (var i = 0; i < btns.length; i++) {
			btns[i].addEventListener("click", function () {
				var current = container.getElementsByClassName("active");
				for (var j = 0; j < current.length; j++) {
					current[j].className = current[j].className.replace(" active", "");
				}
				this.className += " active";
			});
		}
	}
	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", init);
	} else {
		init();
	}
})();
