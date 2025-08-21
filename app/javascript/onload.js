(function($){
	// jQuery code here

	$(".datepicker").datepicker();

	$("#shipping_insurance_method").change(function() {
		$('.is-form-dirty').attr('data-dirty-form', 'true');
	});

	$(".confirm").click(function() {
		var text = $(this).data("confirm");
		if(!text.length) text = "Are you sure?";
		return confirm(text);
	});

	$('#fontsizer').jfontsizer({
		applyTo: '#wrapper', changesmall: '2', changelarge: '1', expire: 30
	});

	$("#country-stamp-list tbody").sortable({
		stop: function(event, ui) {
			var order = $("#country-stamp-list tbody").sortable('serialize');
			$.get("/admin/countries/ajax/reorder-stamps/?" + order, function(data) {
				if(data != "true") {
					alert(data);
				}
			});
		}
	});

 $(".checkout.button").click(function(event) {
		event.preventDefault();
		if ($('.is-form-dirty').attr('data-dirty-form') == "true") {
			alert("You must fill out and save your shipping information and mail insurance before completing your order");
		} else {
			var $this = $(this);
			var data = { "user_id" : $this.data("user_id"), "order_id" : $this.data("order_id") };
			$.post("/cart/ajax/check-shipping-information/", data, function(result) {
				if(result == "true") {
					window.location = "/cart/checkout/";
				} else {
					alert("You must fill out and save your shipping information and mail insurance before completing your order");
				}
			});
		}
	});

	$(".active-stamp-checkbox").on("change", function() {
		var $this = $(this);
		$this.hide(1).before("<img src='/app/media/images/ajax-loader.gif' class='loading-icon' />");
		if($this.attr("checked") == undefined) {
			var $val = 0;
		} else {
			var $val = 1;
		}
		var $id = $this.attr("id");
		$.get("/admin/stamps/ajax/update_status/", {id : $id, val : $val}, function(response){
			if(response == 1) {
				$this.show(1);
				$(".loading-icon").remove();
			} else {
				console.log($id + ":" + $val);
			}
		});
	});

})(window.jQuery);



window.log = function(){
  log.history = log.history || [];
  log.history.push(arguments);
  if(this.console){
    console.log( Array.prototype.slice.call(arguments) );
  }
};

jQuery.fn.exists = function(){return jQuery(this).length>0;} // Usage: if($(".element").exists()) { /* do something */ }
