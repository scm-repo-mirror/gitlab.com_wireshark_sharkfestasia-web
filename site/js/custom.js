$(window).scroll(function() {
  if ($(document).scrollTop() > 200) {
    $('header').addClass('shrink');
  } else {
    $('header').removeClass('shrink');
  }
});