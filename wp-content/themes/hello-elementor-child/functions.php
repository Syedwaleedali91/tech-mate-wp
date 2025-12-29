<?php
// Enqueue parent and child theme styles
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_enqueue_styles' );
function hello_elementor_child_enqueue_styles() {
    wp_enqueue_style( 'hello-elementor-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'hello-elementor-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('hello-elementor-style')
    );
}
// === ENQUEUE SLICK CSS & JS === //
function custom_slick_enqueue() {
    wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
    wp_enqueue_style('slick-theme-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css');
    wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', array('jquery'), null, true);
}
add_action('wp_enqueue_scripts', 'custom_slick_enqueue');


// === CASE STUDIES SLIDER SHORTCODE === //
function case_studies_slider_shortcode() {
    ob_start(); ?>
    <section class="case-studies-section">

        <div class="case-studies-slider">
            <div class="case-item">
                <img src="https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=800&q=80" alt="Project 1">
               <div>
				    <h4>Larry F. Burnett</h4>
                <p>CEO - BrightTech</p>
				</div>
            </div>
            <div class="case-item">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80" alt="Project 2">
            <div>
				    <h4>Susan K. Miller</h4>
                <p>Founder - SoftLogic</p>
				</div>
            </div>
            <div class="case-item">
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80" alt="Project 3">
              <div>
				    <h4>Michael Johnson</h4>
                <p>CTO - DevStudio</p>
				</div>
            </div>
            <div class="case-item">
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=800&q=80" alt="Project 4">
              <div>
				    <h4>Emma Davis</h4>
                <p>COO - CodeVerse</p>
				</div>
            </div>
        </div>
    </section>

    <script>
jQuery(document).ready(function($){
    $('.case-studies-slider').slick({
        slidesToShow: 2,
        slidesToScroll: 1,
        arrows: true,
        dots: false,
        autoplay: true,
        autoplaySpeed: 3000,
        prevArrow: '<button type="button" class="slick-prev">&#10094;</button>',
        nextArrow: '<button type="button" class="slick-next">&#10095;</button>',
        responsive: [
            {
                breakpoint: 992,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    centerMode: false,
                    arrows: true
                }
            }
        ]
    });
});

    </script>

    <style>
    .case-studies-section {
        text-align: center;
    }
    .case-studies-section .section-heading span {
        color: #0b72e7;
        font-weight: 600;
        display: block;
        margin-bottom: 8px;
    }
    .case-studies-section h2 {
        font-size: 32px;
        margin-bottom: 30px;
    }
    .case-item {
        padding: 10px;
        position: relative;
    }
    .case-item img {
        width: 100%;
        border-radius: 15px;
        height: 300px;
        object-fit: cover;
        margin-bottom: 15px;
    }
    .case-item h4 {
        font-size: 18px;
        margin-bottom: 5px;
    }
    .case-item p {
        color: #777;
        font-size: 14px;
    }
    .slick-prev, .slick-next {
        background: #0b72e7;
        border: none;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        color: #fff;
    }
    </style>
    <?php
    return ob_get_clean();
}
add_shortcode('case_studies_slider', 'case_studies_slider_shortcode');


// === TESTIMONIAL SLIDER SHORTCODE (Updated Design) === //
function testimonials_slider_shortcode() {
    ob_start(); ?>
    <section class="testimonials-section">
     

        <div class="testimonials-slider">
			
            <div class="testimonial-item">
					<div class="image-testimonial">
						  <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=200&q=80" alt="Client 1">
					</div>
                <div class="testimonial-content">
                    <div class="quote-icon left">❝</div>
                    <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed.</p>
                    <div class="quote-icon right">❞</div>
                </div>
              
                <h4>Sarah Thompson</h4>
                <span>Marketing Head</span>
            </div>

            <div class="testimonial-item">
					<div class="image-testimonial">
						  <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=200&q=80" alt="Client 1">
					</div>
                <div class="testimonial-content">
                    <div class="quote-icon left">❝</div>
                    <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed.</p>
                    <div class="quote-icon right">❞</div>
                </div>
                <h4>John Williams</h4>
                <span>CEO - PixelEdge</span>
            </div>

            <div class="testimonial-item">
					<div class="image-testimonial">
						  <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=200&q=80" alt="Client 1">
					</div>
                <div class="testimonial-content">
                    <div class="quote-icon left">❝</div>
                    <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed.</p>
                    <div class="quote-icon right">❞</div>
                </div>
                <h4>Lisa Brown</h4>
                <span>Product Manager</span>
            </div>
        </div>
    </section>

    <script>
    jQuery(document).ready(function($){
        $('.testimonials-slider').slick({
            centerMode: true,
            centerPadding: '80px',
            slidesToShow: 1,
            arrows: false,
            dots: true,
            autoplay: true,
            autoplaySpeed: 3500,
            responsive: [
                { breakpoint: 992, settings: { slidesToShow: 1, centerPadding: '0px' } },
                { breakpoint: 768, settings: { slidesToShow: 1, centerPadding: '0px' } }
            ]
        });
    });
    </script>

   
    <?php
    return ob_get_clean();
}
add_shortcode('testimonials_slider', 'testimonials_slider_shortcode');
