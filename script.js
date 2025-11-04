// script.js (requires jQuery)
$(function () {
  const $form = $('#registrationForm');
  const $submit = $('#submitBtn');

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  $form.on('submit', function (e) {
    // if form element not present (we're on success page), do nothing
    if (!$form.length) return;

    e.preventDefault();
    $('.errorBox').remove();

    const name = $.trim($('#name').val() || '');
    const email = $.trim($('#email').val() || '');
    const phone = $.trim($('#phone').val() || '');
    const DOB = $.trim($('#DOB').val() || '');
    const address = $.trim($('#address').val() || '');

    // client validation
    if (!name) return $('<div class="errorBox">Please enter your name.</div>').insertBefore($form);
    if (!email || !isValidEmail(email)) return $('<div class="errorBox">Please enter a valid email.</div>').insertBefore($form);

    // disable button
    $submit.prop('disabled', true).text('Submitting...');

    // send via AJAX
    $.ajax({
      url: $form.attr('action'),
      method: $form.attr('method') || 'POST',
      data: $form.serialize(),
      dataType: 'html', // expecting the server can return the success HTML block
      success: function (responseHtml) {
        // Try to detect if server returned the success block. If so, replace page with returned HTML.
        // We'll parse the returned HTML and attempt to find "Registration Successful"
        if (responseHtml && responseHtml.indexOf('Registration Successful') !== -1) {
          // Replace entire body content with returned HTML response (so the success markup displays)
          $('body').html(responseHtml);
          // optional: scroll to top
          window.scrollTo(0, 0);
        } else {
          // If server did not return success markup, show a client-side success area
          const $success = $('<div class="successBox"><h2>Registration Submitted</h2></div>');
          $success.append(`<p><strong>Name:</strong> ${name}</p>`);
          $success.append(`<p><strong>Email:</strong> ${email}</p>`);
          $success.append(`<p><strong>Phone:</strong> ${phone}</p>`);
          $success.append(`<p><strong>DOB:</strong> ${DOB}</p>`);
          $success.append(`<p><strong>Address:</strong> ${address}</p>`);
          $form.replaceWith($success);
        }
      },
      error: function (xhr, status, err) {
        $('<div class="errorBox">There was an error submitting the form. Please try again.</div>').insertBefore($form);
      },
      complete: function () {
        $submit.prop('disabled', false).text('Register');
      }
    });
  });
});
