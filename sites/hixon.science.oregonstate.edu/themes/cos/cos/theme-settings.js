$(document).ready( function() {
  // Hide the breadcrumb details, if no breadcrumb.
  $('#edit-cos-breadcrumb').change(
    function() {
      div = $('#div-cos-breadcrumb-collapse');
      if ($('#edit-cos-breadcrumb').val() == 'no') {
        div.slideUp('slow');
      } else if (div.css('display') == 'none') {
        div.slideDown('slow');
      }
    }
  );
  if ($('#edit-cos-breadcrumb').val() == 'no') {
    $('#div-cos-breadcrumb-collapse').css('display', 'none');
  }
  $('#edit-cos-breadcrumb-title').change(
    function() {
      checkbox = $('#edit-cos-breadcrumb-trailing');
      if ($('#edit-cos-breadcrumb-title').attr('checked')) {
        checkbox.attr('disabled', 'disabled');
      } else {
        checkbox.removeAttr('disabled');
      }
    }
  );
  $('#edit-cos-breadcrumb-title').change();
} );
