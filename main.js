// Vanilla JavaScript: subtle scroll-reveal & live field helpers
(function () {
  var revealItems = document.querySelectorAll('.reveal');

  function showAllReveals() {
    revealItems.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  if ('IntersectionObserver' in window && revealItems.length) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
    );

    revealItems.forEach(function (el, idx) {
      el.style.transitionDelay = Math.min(idx * 60, 180) + 'ms';
      observer.observe(el);
    });
  } else {
    showAllReveals();
  }

  var reasonField = document.getElementById('reason');
  var reasonCount = document.getElementById('reason-count');

  function updateReasonCount() {
    if (!reasonField || !reasonCount) return;
    var len = reasonField.value.trim().length;
    reasonCount.textContent = len + ' / 500 characters (min 10)';
    if (len > 0 && len < 10) {
      reasonCount.style.color = '#be123c';
    } else if (len >= 10) {
      reasonCount.style.color = '#065f46';
    } else {
      reasonCount.style.color = '';
    }
  }

  if (reasonField) {
    reasonField.addEventListener('input', updateReasonCount);
    updateReasonCount();
  }

  var usnField = document.getElementById('usn');
  if (usnField) {
    usnField.addEventListener('input', function () {
      var pos = usnField.selectionStart;
      usnField.value = usnField.value.toUpperCase();
      if (typeof pos === 'number') {
        usnField.setSelectionRange(pos, pos);
      }
    });
  }
})();

// jQuery: client-side validation, effects, and UI interactions
$(document).ready(function () {
  var $form = $('#registration-form');
  var $formCard = $('#form-card');
  var $profile = $('#profile-card');
  var $notice = $('#form-notice');
  var $cancel = $('#cancel-button');
  var $submitBtn = $('#submit-button');
  var isSubmitting = false;

  function getTrimmed(id) {
    return ($('#' + id).val() || '').trim();
  }

  function validateField(name) {
    var val = '';
    var error = '';

    switch (name) {
      case 'name':
        val = getTrimmed('name');
        if (!val || val.length < 2) {
          error = 'Please enter your full name (at least 2 characters).';
        }
        break;
      case 'email':
        val = getTrimmed('email');
        if (!val) {
          error = 'Please enter your email address.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          error = 'Enter a valid email address.';
        }
        break;
      case 'phone':
        val = getTrimmed('phone');
        if (!val) {
          error = 'Please enter your phone number.';
        } else if (!/^[0-9+()\-\s]{7,20}$/.test(val)) {
          error = 'Enter a valid phone number (7–20 digits/symbols).';
        }
        break;
      case 'dob':
        val = getTrimmed('dob');
        if (val) {
          var selected = new Date(val + 'T00:00:00');
          var today = new Date();
          today.setHours(0, 0, 0, 0);
          if (isNaN(selected.getTime()) || selected >= today) {
            error = 'Enter a valid past date of birth.';
          }
        }
        break;
      case 'college':
        if (!getTrimmed('college')) {
          error = 'Please enter your college name.';
        }
        break;
      case 'department':
        if (!getTrimmed('department')) {
          error = 'Select your department.';
        }
        break;
      case 'year':
        if (!getTrimmed('year')) {
          error = 'Select your year of study.';
        }
        break;
      case 'usn':
        if (!getTrimmed('usn')) {
          error = 'Please enter your USN / Student ID.';
        }
        break;
      case 'semester':
        if (!getTrimmed('semester')) {
          error = 'Choose your current semester (1–8).';
        }
        break;
      case 'interests':
        if (!$('input[name="interests[]"]:checked').length) {
          error = 'Choose at least one area of interest.';
        }
        break;
      case 'experience':
        if (!$('input[name="experience"]:checked').length) {
          error = 'Choose your programming experience level.';
        }
        break;
      case 'skills':
        val = getTrimmed('skills');
        if (!val || val.length < 2) {
          error = 'List at least one technical skill (e.g., Python, HTML, Git).';
        }
        break;
      case 'past_experience':
        val = getTrimmed('past_experience');
        if (val.length > 300) {
          error = 'Keep previous experience under 300 characters.';
        }
        break;
      case 'github':
        val = getTrimmed('github');
        if (val && !/^https?:\/\/\S+$/i.test(val)) {
          error = 'Enter a valid URL starting with http:// or https://.';
        }
        break;
      case 'availability':
        if (!$('input[name="availability"]:checked').length) {
          error = 'Select your availability for club activities.';
        }
        break;
      case 'reason':
        val = getTrimmed('reason');
        if (!val || val.length < 10) {
          error = 'Tell us why you want to join (at least 10 characters).';
        } else if (val.length > 500) {
          error = 'Motivation statement must be 500 characters or fewer.';
        }
        break;
    }

    var $errorEl = $('[data-error="' + name + '"]');
    var $inputEl = $('#' + name);
    var optionalFields = ['dob', 'gender', 'past_experience', 'github'];

    if (error) {
      $errorEl.hide().text(error).fadeIn(180);
      if ($inputEl.length) {
        $inputEl.removeClass('is-valid').addClass('is-invalid');
      }
    } else {
      $errorEl.text('');
      if ($inputEl.length) {
        $inputEl.removeClass('is-invalid');
        if (optionalFields.indexOf(name) === -1 || getTrimmed(name) !== '') {
          $inputEl.addClass('is-valid');
        } else {
          $inputEl.removeClass('is-valid');
        }
      }
    }

    return error;
  }

  var textFields = [
    'name',
    'email',
    'phone',
    'dob',
    'college',
    'department',
    'year',
    'usn',
    'semester',
    'skills',
    'past_experience',
    'github',
    'reason'
  ];

  $.each(textFields, function (_, fieldName) {
    $('#' + fieldName).on('blur change', function () {
      validateField(fieldName);
    });
  });

  $('input[name="interests[]"]').on('change', function () {
    validateField('interests');
  });

  $('input[name="experience"]').on('change', function () {
    validateField('experience');
  });

  $('input[name="availability"]').on('change', function () {
    validateField('availability');
  });

  $form.on('submit', function (event) {
    if (isSubmitting) {
      event.preventDefault();
      return;
    }

    var allFields = [
      'name',
      'email',
      'phone',
      'dob',
      'college',
      'department',
      'year',
      'usn',
      'semester',
      'interests',
      'experience',
      'skills',
      'past_experience',
      'github',
      'availability',
      'reason'
    ];
    var firstErrorField = null;

    $.each(allFields, function (_, fieldName) {
      var err = validateField(fieldName);
      if (err && !firstErrorField) {
        firstErrorField = fieldName;
      }
    });

    if (firstErrorField) {
      event.preventDefault();
      $notice.removeClass('hidden').hide().fadeIn(200).addClass('shake');
      window.setTimeout(function () {
        $notice.removeClass('shake');
      }, 420);

      var $target = $('#' + firstErrorField);
      if (!$target.length) {
        $target = $('[data-error="' + firstErrorField + '"]').closest('.field');
      }
      if ($target.length) {
        $('html, body').animate({ scrollTop: $target.offset().top - 90 }, 320);
        if ($target.is('input, select, textarea')) {
          $target.trigger('focus');
        }
      }
      return;
    }

    // Valid client-side: lock button to prevent accidental double submission
    isSubmitting = true;
    $notice.addClass('hidden');
    $submitBtn.prop('disabled', true).addClass('is-submitting');
    $submitBtn.find('.button-label').text('Submitting...');
  });

  $('#edit-button').on('click', function () {
    $profile.fadeOut(180, function () {
      $profile.addClass('hidden');
      $cancel.removeClass('hidden');
      $('.reveal').addClass('is-visible');
      $formCard.removeClass('hidden').hide().fadeIn(220);
      $('#name').trigger('focus');
    });
  });

  $cancel.on('click', function () {
    $formCard.fadeOut(180, function () {
      $formCard.addClass('hidden');
      $profile.removeClass('hidden').hide().fadeIn(220);
    });
  });

  $('#print-button, #pdf-button').on('click', function () {
    window.print();
  });

  $form.on('reset', function (event) {
    var hasValues =
      $form.find('input[type="text"], input[type="email"], input[type="tel"], input[type="url"], input[type="date"], select, textarea').filter(function () {
        return ($(this).val() || '').trim() !== '';
      }).length > 0 ||
      $form.find('input[type="checkbox"]:checked, input[type="radio"]:checked').length > 0;

    if (hasValues && !window.confirm('Are you sure you want to clear all entered details?')) {
      event.preventDefault();
      return;
    }

    window.setTimeout(function () {
      $('.error').text('');
      $('.is-invalid, .is-valid').removeClass('is-invalid is-valid');
      $notice.addClass('hidden');
      var countEl = document.getElementById('reason-count');
      if (countEl) {
        countEl.textContent = '0 / 500 characters (min 10)';
        countEl.style.color = '';
      }
    }, 0);
  });
});
