(function($){
	$dataTable = $(".datatable").dataTable( {
		bAutoWidth: true
	});

	$dataTable.on("change", "input[type=checkbox]", function() {
		var $t = $(this);
		var stampId = $t.data("id");
		var $form = $("#print-by-id");
		$form.find("input#print_stamp_" + stampId).remove();
		if($t.is(":checked")) {
			$form.append('<input type="hidden" name="ids[' + stampId + ']" id="print_stamp_' + stampId + '" value="on" />');
		}
	});

})(jQuery);