
$(document).ready(function() {
    // Smooth scrolling for navigation links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 1000, 'easeInOutCubic');
        }
    });

    // Animate on scroll
    function animateOnScroll() {
        $('.animate-on-scroll').each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();

            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('animated');
            }
        });
    }

    // Trigger animation on load and scroll
    animateOnScroll();
    $(window).on('scroll', animateOnScroll);

    // Navbar background change on scroll
    $(window).scroll(function() {
        if ($(window).scrollTop() > 50) {
            $('.navbar').addClass('scrolled');
        } else {
            $('.navbar').removeClass('scrolled');
        }
    });

    // Add easing function for smooth scrolling
    $.easing.easeInOutCubic = function(x, t, b, c, d) {
        if ((t /= d / 2) < 1) return c / 2 * t * t * t + b;
        return c / 2 * ((t -= 2) * t * t + 2) + b;
    };
});







$(document).ready(function() {
    // Animate on scroll
    function animateOnScroll() {
        $('.animate-on-scroll').each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();

            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('animated');
            }
        });
    }

    // Trigger animation on load and scroll
    animateOnScroll();
    $(window).on('scroll', animateOnScroll);

    // Counter animation
    $('.stat-number').each(function() {
        var $this = $(this);
        var countTo = $this.text();
        var countNum = parseInt(countTo.replace(/[^\d]/g, ''));
        
        $({ countNum: 0 }).animate({
            countNum: countNum
        }, {
            duration: 2000,
            easing: 'swing',
            step: function() {
                if (countTo.includes('%')) {
                    $this.text(Math.floor(this.countNum) + '%');
                } else if (countTo.includes('+')) {
                    $this.text(Math.floor(this.countNum) + '+');
                } else if (countTo.includes('/')) {
                    $this.text(countTo);
                } else {
                    $this.text(Math.floor(this.countNum));
                }
            },
            complete: function() {
                $this.text(countTo);
            }
        });
    });
});


        $(document).ready(function() {
            // Animate on scroll
            function animateOnScroll() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();

                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }

            // Trigger animation on load and scroll
            animateOnScroll();
            $(window).on('scroll', animateOnScroll);

            // Handle form submission
            $('#contactForm').on('submit', function(e) {
                e.preventDefault();
                
                // Get form data
                var firstName = $('#firstName').val();
                var lastName = $('#lastName').val();
                var email = $('#email').val();
                var phone = $('#phone').val();
                var service = $('#service').val();
                var message = $('#message').val();
                
                // Create WhatsApp message
                var whatsappMessage = `Hello! I'm interested in your services.%0A%0A` +
                    `Name: ${firstName} ${lastName}%0A` +
                    `Email: ${email}%0A` +
                    `Phone: ${phone}%0A` +
                    `Service: ${service}%0A` +
                    `Message: ${message}`;
                
                // Open WhatsApp
                window.open(`https://wa.me/503667476?text=${whatsappMessage}`, '_blank');
                
                // Show success message
                alert('Thank you for your inquiry! We will get back to you soon.');
                
                // Reset form
                this.reset();
            });
        });


    
        $(document).ready(function() {
            function animateOnScroll() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();

                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }

            animateOnScroll();
            $(window).on('scroll', animateOnScroll);
        });
    
    
    
        $(document).ready(function() {
            // Animate on scroll
            function animateOnScroll() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();

                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }

            animateOnScroll();
            $(window).on('scroll', animateOnScroll);
        });

    
        $(document).ready(function() {
            function animateOnScroll() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();

                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }

            animateOnScroll();
            $(window).on('scroll', animateOnScroll);
        });




        $(document).ready(function() {
            function animateOnScroll() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();

                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }

            animateOnScroll();
            $(window).on('scroll', animateOnScroll);
        });
    
    
    
        $(document).ready(function() {
            function animateOnScroll() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();

                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }

            animateOnScroll();
            $(window).on('scroll', animateOnScroll);
        });

   
        $(document).ready(function() {
            // Animate on scroll
            function animateOnScroll() {
                $('.animate-on-scroll').each(function() {
                    var elementTop = $(this).offset().top;
                    var elementBottom = elementTop + $(this).outerHeight();
                    var viewportTop = $(window).scrollTop();
                    var viewportBottom = viewportTop + $(window).height();

                    if (elementBottom > viewportTop && elementTop < viewportBottom) {
                        $(this).addClass('animated');
                    }
                });
            }

            animateOnScroll();
            $(window).on('scroll', animateOnScroll);
        });
    
    