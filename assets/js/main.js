// for lazy load in images
const images = document.querySelectorAll('img');
images.forEach(img => {
  img.setAttribute('loading', 'lazy');
});

// mobile menu
let navs = document.querySelector('.primary-navs');
let menuIcon = document.querySelectorAll('.menu-toggle');
console.log(navs, menuIcon);
menuIcon.forEach(function (e) {
  e.addEventListener('click', function () {
    navs.classList.toggle('active');
  });
});


$('.featured-services-slider').slick({
  dots: false,
  infinite: false,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  arrows: true,
  prevArrow: $('.fs-arrow-left'),
  nextArrow: $('.fs-arrow-right'),
  responsive: [
    {
      breakpoint: 1200,
      settings: {
        slidesToShow: 3,
        infinite: true,
      }
    },
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 1,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
      }
    }
  ]
});
$('.find-locals-slider').slick({
  dots: false,
  infinite: false,
  speed: 300,
  slidesToShow: 2,
  slidesToScroll: 1,
  arrows: true,
  prevArrow: $('.find-local-arrow-left'),
  nextArrow: $('.find-local-arrow-right'),

  responsive: [
    {
      breakpoint: 1200,
      settings: {
        slidesToShow: 2,
        infinite: true,
      }
    },
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 1,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
      }
    }
  ]
});
$('.your-home-slider').slick({
  dots: false,
  infinite: false,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  arrows: true,
  prevArrow: $('.your-home-arrow-left'),
  nextArrow: $('.your-home-arrow-right'),

  responsive: [
    {
      breakpoint: 1200,
      settings: {
        slidesToShow: 2,
        infinite: true,
      }
    },
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 1,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
      }
    }
  ]
});
$(document).ready(function () {
  $('.testimonials-slider').slick({
    dots: true,
    infinite: false,
    speed: 300,
    slidesToShow: 1,
    slidesToScroll: 1,
    arrows: false,
    // prevArrow: $('.your-home-arrow-left'),
    // nextArrow: $('.your-home-arrow-right'),
  });

  $('.testimonials-slider .slick-dots li:nth-child(1)').html('<button style="background: url(https://i.ibb.co/JQ18QKW/asd.jpg);"></button>');
  $('.testimonials-slider .slick-dots li:nth-child(2)').html('<button style="background: url(https://i.ibb.co/hKgs8gm/profile.jpg);"></button>');
  $('.testimonials-slider .slick-dots li:nth-child(3)').html('<button style="background: url(https://i.ibb.co/Q8zzbCR/profile1.jpg);"></button>');
  $('.testimonials-slider .slick-dots li:nth-child(4)').html('<button style="background: url(https://i.ibb.co/tPFqymw/profile2.jpg);"></button>');
});