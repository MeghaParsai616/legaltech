/**
 * @file
 * Set session variables for facility conpare view.

(function ($, Drupal) {
  $(document).on('click', '.set-session', function(e) {
    e.preventDefault();
    var selectButton = $(this);
    var sbData = selectButton.data();
    var fid = sbData.fid;
    var loc = sbData.loc;
    var action = sbData.action;
    var dataSubmit = { "fid":fid, "loc":loc, "action":action };
    $.ajax({
      url: '/set-compare',
      dataType: 'json',
      type: 'post',
      contentType: 'application/json',
      data: JSON.stringify(dataSubmit),
      processData: false,
      success: function(data) {
        console.log(data);
        session_facilities = JSON.parse(data);
        console.log(session_facilities);
        processSetSession(session_facilities);
      }
    });

    function processSetSession(session_facilities) {
      console.log('in processSetSession');
      console.log(session_facilities);
    }
  });
})(jQuery, Drupal);
 */