import React, {useState}  from "react";
import Slider from "react-slick";
import "../../../../../../../libraries/slick-carousel/slick/slick.css"
import "../../../../../../../libraries/slick-carousel/slick/slick-theme.css"
import EllipseTom from "../../../../images/EllipseTom.png";
import palybutton from "../../../../images/icons/play.svg";

 const  TestimonialCarousel = ()=>  {
    const [currentSlide, setcurrentSlide] = useState(0);
    const Testimonials = [
        {
          imageSrc: EllipseTom,
          title: 'Toms Story',
          description: 'Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.',
          url: 'USD 50/Day',
        },
        {
          imageSrc: EllipseTom,
          title: 'Ammys Story',
          description: 'Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.',
          url: 'USD 80/Day',
        },
        {
          imageSrc: EllipseTom,
          title: 'Sanskriti Story',
          description: 'Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.',
          url: 'USD 150/Day',
         
        },
      ]

    const testSettings = {
        backgroundColor: "#0C867D",
         outline: '0'
    }
    const settings = {
      className: "center",
      dots: true,
      centerMode: true,
      centerPadding: '20%',
    lazyLoad: 'progressive',
      arrows: false,
      dots: true,
      autoplay: false,
      speed: 1100,
      slidesToShow: 1,
      dotsClass: "button__bar",
      beforeChange: (prev, next) => {
        setcurrentSlide(next);
      },
      appendDots: dots => {
        return (
          <div>
            <ul>
              {dots.map((item, index) => {
                return (
                  <li key={index}>{item.props.children}</li>
                );
              })}
            </ul>
          </div>
        )
      },
      customPaging: index => {
        return (
          <button style={index === currentSlide ? testSettings : null}>
            {index + 1}
          </button>
        )
      },
      responsive: [{
          breakpoint:768,
          settings: {
        centerMode: false,
              slidesToShow: 1,
              slidesToScroll: 1
          }
        }]
    };
    return (
      <div className="testimonial-Carousel">
      <div className="testimonial-top">
       <h3 className="testimonial-heading">Millions of Americans are thriving in recovery while others continue to struggle.</h3>
       <p className="testimonial-para">See what they have to say about their journey.</p>
       <img src={palybutton} />
      </div> 
        <Slider {...settings}>
        {Testimonials.map((slide, index) => {
        return (
            <div key={index} className="row testimonialcard" >
            <div className="col-md-4 img">
            <div className="play_button"> <img src={palybutton} /> Watch {slide.title} </div>
            <img className="img-fluid"  src={slide.imageSrc} /></div>
            <div className="col-md-8 testimonialContent">
            <h4>{slide.title}</h4>
            <p className="testimonial_para">{slide.description}</p>
            </div>
           </div>
        );
      })}  
        </Slider>
      </div>
    );
  
}

export default  TestimonialCarousel;