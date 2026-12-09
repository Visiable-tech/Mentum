  // search-box open close js code
  let navbar = document.querySelector(".navbar");
  // let searchBox = document.querySelector(".search-box .bx-search");
  // let searchBoxCancel = document.querySelector(".search-box .bx-x");

  //   searchBox.addEventListener("click", () => {
  //       navbar.classList.toggle("showInput");
  //       if (navbar.classList.contains("showInput")) {
  //           searchBox.classList.replace("bx-search", "bx-x");
  //       } else {
  //           searchBox.classList.replace("bx-x", "bx-search");
  //       }
  //   });

  // sidebar open close js code
  let navLinks = document.querySelector(".nav-links");
  let menuOpenBtn = document.querySelector(".navbar .bx-menu");
  let menuCloseBtn = document.querySelector(".nav-links .bx-x");
  menuOpenBtn.onclick = function() {
      navLinks.style.left = "0";
  }
  menuCloseBtn.onclick = function() {
      navLinks.style.left = "-100%";
  }


  // sidebar submenu open close js code
  let htmlcssArrow = document.querySelector(".htmlcss-arrow");
  htmlcssArrow.onclick = function() {
      navLinks.classList.toggle("show1");
  }
  let moreArrow = document.querySelector(".more-arrow");
  moreArrow.onclick = function() {
      navLinks.classList.toggle("show2");
  }
  /*let moreArrow2 = document.querySelector(".more-arrow2");
  moreArrow2.onclick = function() {
      navLinks.classList.toggle("show4");
  }
  let moreArrow3 = document.querySelector(".more-arrow3");
  moreArrow3.onclick = function() {
      navLinks.classList.toggle("show5");
  }*/
  let jsArrow = document.querySelector(".js-arrow");
  jsArrow.onclick = function() {
      navLinks.classList.toggle("show3");
  }

  // counter

  document.addEventListener("DOMContentLoaded", () => {
      function counter(id, start, end, duration) {
          const obj = document.getElementById(id);
          if (!obj || start === end) return;

          let current = start;
          const range = end - start;
          const increment = end > start ? 1 : -1;
          const step = Math.abs(Math.floor(duration / Math.abs(range)));

          const timer = setInterval(() => {
              current += increment;
              obj.textContent = current;
              if (current === end) {
                  clearInterval(timer);
              }
          }, step);
      }

      counter("count1", 50, 10, 1000);
      counter("count2", 9911, 10000, 1000);
      counter("count3", 100, 625, 1000);
      counter("count4", 100, 585, 1000);
  });


  $(function() {
      // Owl Carousel
      var owl = $(".hero-slider");
      owl.owlCarousel({
          items: 1,
          margin: 10,
          loop: true,
          nav: false,
          autoplay: true,
          dots: true,
          touchDrag: false,
          mouseDrag: false,
          responsive: {
              0: {
                  items: 1,
              },
              600: {
                  items: 1,
              },
              1000: {
                  items: 1,
              }
          }
      });
  });
  $(function() {
      // Owl Carousel
      var owl = $(".whymotion-slider");
      owl.owlCarousel({
          items: 3,
          margin: 10,
          loop: true,
          nav: false,
          autoplay: true,
          dots: true,
          touchDrag: false,
          mouseDrag: false,
          responsive: {
              0: {
                  items: 1,
              },
              600: {
                  items: 2,
              },
              1000: {
                  items: 3,
              }
          }
      });
  });

  $(".review-slider").owlCarousel({
      loop: true,
      autoplay: true,
      items: 1,
      nav: false,
      dots: true,
      autoplayHoverPause: true,
      animateOut: 'slideOutUp',
      animateIn: 'slideInUp',
      touchDrag: false,
      mouseDrag: false,
      navText: ["<span class='icon icon-arrow-left7'><i class='fas fa-chevron-left'></i></span>", "<span class='icon icon-arrow-right7'><i class='fas fa-chevron-right'></i></span>"],
  });

  $(function() {
      // Owl Carousel
      var owl = $(".result-slider");
      owl.owlCarousel({
          items: 2,
          margin: 10,
          loop: true,
          nav: false,
          autoplay: true,
          dots: true,
          responsive: {
              0: {
                  items: 1,
              },
              600: {
                  items: 2,
              },
              1000: {
                  items: 2,
              }
          }
      });
  });

  $('.section-tab li').on('click', function() {
      $(this).addClass('active').siblings().removeClass('active');
  });
  $(".section-tab a[href^='#']").click(function(e) {
      e.preventDefault();

      var position = $($(this).attr("href")).offset().top - 170;

      $("body, html").animate({
          scrollTop: position
      } /* speed */ );
  });

  $(".jee_result_testimonial").owlCarousel({
      loop: true,
      autoplay: true,
      items: 1,
      nav: true,
      dots: false,
      autoplayHoverPause: true,
      touchDrag: false,
      mouseDrag: false,
      navText: ["<span class='icon icon-arrow-left7'><i class='fas fa-arrow-left'></i></span>", "<span class='icon icon-arrow-right7'><i class='fas fa-arrow-right'></i></span>"],
  });
  $(".access_testimonial").owlCarousel({
      loop: true,
      autoplay: true,
      items: 1,
      nav: true,
      dots: false,
      autoplayHoverPause: true,
      touchDrag: false,
      mouseDrag: false,
      navText: ["<span class='icon icon-arrow-left7'><i class='fas fa-arrow-left'></i></span>", "<span class='icon icon-arrow-right7'><i class='fas fa-arrow-right'></i></span>"],
  });

  $(function() {
      // Owl Carousel
      var owl = $(".testimonial_result");
      owl.owlCarousel({
          items: 2,
          margin: 10,
          loop: true,
          nav: true,
          autoplay: true,
          dots: true,
          navText: ["<span class='icon icon-arrow-left7'><i class='fas fa-arrow-left'></i></span>", "<span class='icon icon-arrow-right7'><i class='fas fa-arrow-right'></i></span>"],
          responsive: {
              0: {
                  items: 1,
              },
              600: {
                  items: 1,
              },
              1000: {
                  items: 2,
              }
          }
      });
  });

$(function() {
      // Owl Carousel
      var owl = $(".performance_slider");
      owl.owlCarousel({
          items: 3,
          margin: 30,
          loop: true,
          nav: true,
          autoplay: true,
          dots: false,
          navText: ["<span class='icon icon-arrow-left7'><i class='fas fa-arrow-left'></i></span>", "<span class='icon icon-arrow-right7'><i class='fas fa-arrow-right'></i></span>"],
          responsive: {
              0: {
                  items: 1,
              },
              600: {
                  items: 2,
              },
              1000: {
                  items: 3,
              }
          }
      });
  });