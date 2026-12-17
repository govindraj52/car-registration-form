$(function () {
  const $form = $('#registrationForm');

  // Smooth reveal for section cards.
  $('.form-card').each(function (index) {
    const $card = $(this);
    window.setTimeout(function () { $card.addClass('is-visible'); }, 90 * index);
  });

  // Client-side validation gives quick feedback; PHP validates again on the server.
  $form.on('submit', function (event) {
    let valid = true;
    $form.find('[required]').each(function () {
      const el = this;
      if (el.type === 'checkbox' && !el.checked) {
        valid = false;
        el.closest('.declaration-card').classList.add('field-error');
      } else if (el.type !== 'checkbox' && !el.value.trim()) {
        valid = false;
        el.classList.add('invalid');
      } else {
        el.classList.remove('invalid');
      }
    });
    const email = document.getElementById('email_address');
    if (email && email.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
      email.classList.add('invalid');
      valid = false;
    }
    const price = document.getElementById('vehicle_price');
    if (price && price.value && Number(price.value) <= 0) {
      price.classList.add('invalid');
      valid = false;
    }
    if (!valid) {
      event.preventDefault();
      const first = $form.find('.invalid').first();
      if (first.length) first.trigger('focus');
      $('.client-error').remove();
      $('<p class="client-error" role="alert">Please complete all required fields and check the highlighted entries.</p>').insertBefore($form);
    } else {
      $('.submit-btn').addClass('is-loading').prop('disabled', true).find('span').text('…');
    }
  });

  $form.find('input, select').on('input change', function () {
    $(this).removeClass('invalid');
    $('.client-error').remove();
    $('.declaration-card').removeClass('field-error');
  });

  $form.on('reset', function () {
    window.setTimeout(function () {
      $form.find('.invalid').removeClass('invalid');
      $('.client-error').remove();
      $('.declaration-card').removeClass('field-error');
    }, 0);
  });

  $('#printButton').on('click', function () {
    window.print();
  });
});
