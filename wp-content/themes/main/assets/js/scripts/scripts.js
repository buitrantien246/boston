/**
 * js all site
 */
const wow = new WOW({
  boxClass: "wow", // animated element css class (default is wow)
  animateClass: "animated", // animation css class (default is animated)
  offset: 0, // distance to the element when triggering the animation (default is 0)
  mobile: false, // trigger animations on mobile devices (default is true)
  live: true, // act on asynchronously loaded content (default is true)
  callback: function (box) {
    // the callback is fired every time an animation is started
    // the argument that is passed in is the DOM node being animated
  },
  scrollContainer: null, // optional scroll container selector, otherwise use window,
  resetAnimation: true, // reset animation on end (default is true)
});
wow.init();
$ = jQuery;
$('.nav-tabs .nav-item').click(function (e) {
  e.preventDefault();
  let $this = $(this);
  const dataTab = $(this).attr('data-tab');
  const tab = $(`[tab-content=${dataTab}]`);
  if (tab.length > 0) {
    $this.addClass('active');
    $this.siblings('.nav-item').removeClass('active');
    tab.show();
    tab.siblings('.tab-panel').hide();
  }
});

// check if scroll down or up
let lastScrollTop = 0;
$(window).scroll(function (event) {
  let st = $(this).scrollTop();
  if (st > lastScrollTop) {
    // downscroll
    $('.header-main').addClass('scroll-down');
  } else {
    // upscroll
    $('.header-main').removeClass('scroll-down');
  }
  if (st > 100) {
    $('.header-main').addClass('scroll');
  } else {
    $('.header-main').removeClass('scroll');
  }
  lastScrollTop = st;
});
if ($(window).scrollTop() > 100) {
  $('.header-main').addClass('scroll');
}
// menu toggle
$('.toggle-menu').click(function (e) {
  e.preventDefault();
  const $this = $(this);
  $this.toggleClass('active');
  $('.header-main').toggleClass('active');
  $('.header-main .header-nav').toggleClass('active');
  if ($this.hasClass('active')) {
    $('body').addClass('hidden');
  } else {
    $('body').removeClass('hidden');
  }
});
$('.overlay').click(function (e) {
  e.preventDefault();
  $('.header-main .header-nav').removeClass('active');
  $('.toggle-menu').removeClass('active');
  $('body').removeClass('hidden');
});
$('.header-main .header-nav a').click(function (e) {
  $('.header-main .header-nav').removeClass('active');
  $('.toggle-menu').removeClass('active');
  $('body').removeClass('hidden');
});