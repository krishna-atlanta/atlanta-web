$(document).ready(function(){
	$(document).on('click', '.edit', function(){
		var id=$(this).val();
		var first=$('#name'+id).text();
		var last=$('#status'+id).text();

		$('#edit').modal('show');
		$('#ename').val(first);
		$('#estatus').val(last);
	});
});