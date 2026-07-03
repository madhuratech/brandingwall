function getBoolean(value){
    switch(value) {
        case true:
        case "true":
        case 1:
        case "1":
        case "on":
        case "yes":
            return true;
        default:
            return false;
    }
}

$(document).ready(function() {

    $.ajaxSetup({
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		}
    });

    $('[data-toggle="tooltip"]').tooltip();

	/** https://flatpickr.js.org/ */
	$(".datepicker-here").flatpickr({
		dateFormat: "Y-m-d",
	});

	const currentDate = new Date();
	currentDate.setDate(currentDate.getDate() - 7);
	$(".datepicker-week").flatpickr({
		minDate: currentDate,
    	maxDate: new Date().fp_incr(7),
		dateFormat: "Y-m-d",
	});

    $('[data-parsley-validate]').parsley({
		focus: 'first',
		errorClass: 'is-invalid',
		successClass: 'is-valid',
		errorsWrapper: '<p class="parsley-error-list"></p>',
		errorTemplate: '<span class="parsley-error text-danger"></span>',
		classHandler: function (el) {

			let classes = el.element.className;
			if (classes.indexOf("select2-hidden-accessible") >= 0) {
				if (el.parent.validateResult === true) {
					return el.$element.closest('.form-group').find('.select2-selection').addClass('is-invalid').removeClass('is-valid');
				} else {
					return el.$element.closest('.form-group').find('.select2-selection').addClass('is-valid').removeClass('is-invalid');
				}
			}
		},
	});


	toastr.options = {
		"closeButton": true,
		"debug": false,
		"newestOnTop": true,
		"progressBar": true,
		"positionClass": "toast-top-right",
		//"preventDuplicates": true,
		"onclick": null,
		"showDuration": "300",
		"hideDuration": "1000",
		"timeOut": "5000",
		"extendedTimeOut": "1000",
		"showEasing": "swing",
		"hideEasing": "linear",
		"showMethod": "fadeIn",
		"hideMethod": "fadeOut"
	}

	var lgViewModal = [
		'/admin/customer',
		'/admin/article'
	]

	$('body').on('click', '.table_action_show', function () {
		$.ajax({
			type: 'GET',
			url: $(this).data('route'),
			success: function (response) {
				$('#viewModal #viewModalLabel').html(response.title)
				$('#viewModal .modal-body').html(response.htmlContent);
				toggleViewTableSerials();
				if(lgViewModal.includes(window.location.pathname)) {
					$('#viewModal .modal-dialog').addClass('modal-xl');
				}
				$('#viewModal').modal('toggle');
			},
			error: function (data) {
				console.log('Error:', data);
			}
		});
	});

	$('body').on('change', '#customCheck-dt_select_all', function() {
		let checkedState = $(this).is(':checked'); 
		if(checkedState) {
			$('.dt-checkbox').prop('checked', true);
		} else {
			$('.dt-checkbox').prop('checked', false);
		}

		if($('.dt-checkbox:checked').length > 0) {
			$('#toggle-status').show();
			$('#toggle-approval').show();
		} else {
			$('#toggle-status').hide();
			$('#toggle-approval').hide();
		}
	});

	$('body').on('change', '.dt-checkbox', function() {
		let checkedState = $(this).is(':checked'); 
		if(checkedState === false) {
			$('#customCheck-dt_select_all').prop('checked', false);
		} else {
			if($('.dt-checkbox').length === $('.dt-checkbox:checked').length) {
				$('#customCheck-dt_select_all').prop('checked', true);
			}                
		}
		if($('.dt-checkbox:checked').length > 0) {
			$('#toggle-status').show();
			$('#toggle-approval').show();
		} else {
			$('#toggle-status').hide();
			$('#toggle-approval').hide();
		}
	});

	$('#toggle-status .dropdown-item').click(function() {
		let checkedArray = [];
		$(".dt-checkbox:checked").each(function(){
			checkedArray.push($(this).val());
		});
		$.ajax({
			type: 'POST',
			url: $('#dropdownStatusButton').data('action'),
			data: {
				action: $(this).data('status'),
				id: checkedArray 
			},
			success: function (response) {
				let tableId = $('.table-responsive .dataTable').attr('id');
				window.LaravelDataTables[tableId].ajax.reload();
				$(".dt-checkbox").prop('checked', false);
				$('#customCheck-dt_select_all').prop('checked', false);
				toastr.success(response.message, 'Yor are done!');
			},
			error: function (data) {
				console.log('Error:', data);
			}
		});
	});

	$('#toggle-approval .dropdown-item').click(function() {
		let checkedArray = [];
		$(".dt-checkbox:checked").each(function(){
			checkedArray.push($(this).val());
		});
		$.ajax({
			type: 'POST',
			url: $('#dropdownApprovalButton').data('action'),
			data: {
				action: $(this).data('status'),
				id: checkedArray 
			},
			success: function (response) {
				let tableId = $('.table-responsive .dataTable').attr('id');
				window.LaravelDataTables[tableId].ajax.reload();
				$(".dt-checkbox").prop('checked', false);
				$('#customCheck-dt_select_all').prop('checked', false);
				toastr.success(response.message, 'Yor are done!');
			},
			error: function (data) {
				console.log('Error:', data);
			}
		});
	});

	$('table').on('draw.dt', function() {
		$('[data-toggle="tooltip"]').tooltip();
	})

	$('body').on('change', '.switch_status', function () {
		let data = {
			checked: this.checked ? 1 : 0
		};
		let checked = this.checked;
		let uuid = $(this).data('uuid');
		$.ajax({
			type: 'GET',
			url: $(this).data('route'),
			data: data,
			success: function (response) {
				$("#status_" + uuid).prop("checked", checked);
				toastr.success(response.message, 'Yor are done!');
			},
			error: function (data) {
				console.log('Error:', data);
			}
		});
	});
	$('body').on('change', '.dropdown_status', function () {

		$.ajax({
			type: 'GET',
			url: $(this).data('route'),
			data: { status: $(this).val() },
			success: function (response) {
                table.ajax.reload();
				toastr.success(response.message, 'Yor are done!');
			},
			error: function (data) {
				console.log('Error:', data);
			}
		});
	});

	$('body').on('click', '.table_action_delete', function () {
		let route = $(this).data('route');		
		let confirm = $.confirm({
			icon: 'fa fa-question',
			theme: 'material',
			title: 'Are you sure to continue?',
			content: 'We can not recover this data.',
			closeIcon: true,
			animation: 'scale',
			type: 'red',
			//autoClose: 'proceedButton|10000',
			buttons: {
				proceedButton: {
					text: 'Proceed',
					btnClass: 'btn-dark', 
					action: function () {
						$.ajax({
							type: 'DELETE',
							url: route,
							success: function (response) {
								//$('#viewModal').modal('hide');
								confirm.close();
								let tableId = $('.table-responsive .dataTable').attr('id');	
								if (tableId && window.LaravelDataTables[tableId]) {
									window.LaravelDataTables[tableId].ajax.reload(); // Reload DataTable
									toastr.success(response.message, 'You are done!');
								} else {
									console.error('Table ID not found or DataTable instance is missing.');
								}
							},
							error: function (data) {
								console.log('Error:', data);
							}
						});
					}
				}
			}
		});
	});

	$('body').on('click', '.previewImage', function () {
		$('#imagePreviewModal').modal('toggle');
	});
	$('body').on('change', 'input[type="file"]', function () {
		if (this.files && this.files[0]) {
			var reader = new FileReader();
			reader.onload = function (e) {
				$('#imagePreviewModal .modal-body img').attr('src', e.target.result);
				$('#imagePreviewModal').modal('toggle');
			}
			reader.readAsDataURL(this.files[0]);
		}
	});

	$('.selectpicker').select2({
		placeholder: 'Select an option'
	});

	$('body').on('click', '.passwordVisibleToggle', function () {
		let currentType = $(this).closest("form").find('.password_input').attr('type')
		$(this).closest("form").find('.password_input').attr('type', (currentType === "text") ? 'password' : 'text');
		if (currentType === 'text') {
			$(this).find('i').addClass('fa-eye').removeClass('fa-eye-slash');
		} else {
			$(this).find('i').addClass('fa-eye-slash').removeClass('fa-eye');
		}
	});
	$('body').on('click', '.generatePassword', function () {

		$(this).closest("form").find('.password_input').val(generateP())
	});

	/*
	Not needed - I kept for backup
	$('.tamilConvert').focus(function() {
		let selector = $(this).attr('name');
		let currentValue = getEnglishChars($(this).val());
		let currentUnicode = $(this).attr('unicode');

		$('#selected_input').val(selector);
		$('#tamil_text').val(currentValue);
		$('#tamil_unicode').val(currentUnicode);

		$('#tamilKeyModal').modal('toggle');
	});

	$('#tamil_unicode').keyup(function() {
		let unicode = $(this).val();
		let convertedText = getEnglishChars(unicode);
		$('#tamil_text').val(convertedText);
	});

	$('#acceptTamilText').click(function() {
		let unicode = $('#tamil_unicode').val();
		let convertedText = getEnglishChars(unicode);
		let selector = $('#selected_input').val();
		$(`[name="${selector}"]`).val(convertedText);
		$(`[name="${selector}"]`).attr('unicode', unicode);
		$('#tamilKeyModal').modal('toggle');
	});

	$('.application-form').submit( async function(e) {
		e.preventDefault();
		await $('.tamilConvert').each(function() {
			$(this).val($(this).attr('unicode'));
		});
		$('.application-form').off('submit').submit();
	})

	$('.tamilConvert').each(function() {
		let unicode = $(this).val();
		let convertedText = getEnglishChars(unicode);
		$(this).attr('unicode', unicode);
		$(this).val(convertedText);
	});
	*/


	$('body').on('change', '.application_status', function() {
		$.ajax({
			type: 'GET',
			url: $(this).attr('route'),
			data: { status: $(this).val() },
			success: function (response) {
                table.ajax.reload();
				toastr.success(response.message, 'Yor are done!');
			},
			error: function (data) {
				console.log('Error:', data);
			}
		});
	});


	$('#jstree_demo_div').jstree({
		"checkbox": {
			real_checkboxes: true,
			two_state: true,
			real_checkboxes_names: function (n) {
				var nid = 0;
				console.log(n);
				/*
				$(n).each(function (data) {
					//nid = $(this).attr("nodeid");
				});
				return (["check_" + nid, nid]);
				*/
			},
		},
		"plugins": ["themes", "json_data", "ui", "checkbox"]
	});

	$("#jstree_demo_div").bind("changed.jstree", function (e, data) {
		console.log(data.node.parent, data.node.id);
	});

	$('#role_form').submit(function(e) {
		$('#permission_text').val(JSON.stringify($('#jstree_demo_div').jstree('get_selected')));
	})

});

function toggleViewTableSerials()
{
	$('.view_table tbody tr').each(function(index) {
		$(this).find('th:first-child').html(index + 1);
	});
}


function generateP() {
	var pass = '';
	var str = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ' +
		'abcdefghijklmnopqrstuvwxyz0123456789@#$';

	for (i = 0; i <= 8; i++) {
		var char = Math.floor(Math.random() *
			str.length + 1);

		pass += str.charAt(char)
	}

	return pass;
}
