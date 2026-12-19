(function ($) {
 "use strict";
	$('#summernote1').summernote({
		height: 200,
		callbacks: {
      onInit: function() {
        // Apply Bootstrap table style to existing tables
        $('.note-editable table').addClass('table table-bordered table-striped');
      },
      onChange: function() {
        // Automatically add Bootstrap classes to newly created tables
        $('.note-editable table').not('.table').addClass('table table-bordered table-striped');
      }
    }
	});
	$('#summernote2').summernote({
		height: 200,
		callbacks: {
      onInit: function() {
        // Apply Bootstrap table style to existing tables
        $('.note-editable table').addClass('table table-bordered table-striped');
      },
      onChange: function() {
        // Automatically add Bootstrap classes to newly created tables
        $('.note-editable table').not('.table').addClass('table table-bordered table-striped');
      }
    }
	});
	$('#summernote3').summernote({
		height: 200,
	});
	$('#summernote4').summernote({
		height: 200,
	});
	$('#summernote5').summernote({
		height: 200,
	});
	$('.summernote6').summernote({
		height: 200,
	});
 
})(jQuery); 