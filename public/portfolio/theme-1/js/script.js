$(document).ready(function () {
  // Smooth Scroll for Section Links
  $('.mobile-nav-link').on('click', function (e) {
    e.preventDefault();
    const target = $(this).attr('href');
    $('html, body').animate(
      {
        scrollTop: $(target).offset().top,
      },
      600
    );

    // Update Active Link
    $('.mobile-nav-link').removeClass('active-link');
    $(this).addClass('active-link');
  });

  // Set Active Link on Scroll
  $(window).on('scroll', function () {
    const scrollPos = $(window).scrollTop();
    $('section').each(function () {
      const sectionTop = $(this).offset().top - 50;
      const sectionHeight = $(this).outerHeight();
      const id = $(this).attr('id');

      if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
        $('.mobile-nav-link').removeClass('active-link');
        $(`a[href="#${id}"]`).addClass('active-link');
      }
    });
  });
});
