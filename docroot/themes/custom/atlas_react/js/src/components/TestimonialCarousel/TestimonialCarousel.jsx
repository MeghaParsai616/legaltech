import React, { useState } from "react";
import Slider from "react-slick";
import "../../../../../../../libraries/slick-carousel/slick/slick.css";
import "../../../../../../../libraries/slick-carousel/slick/slick-theme.css";
import EllipseTom from "../../../../images/EllipseTom.png";
import Playbutton from "../../../../images/icons/play.svg";
import { Modal } from "../common";

const TestimonialCarousel = () => {
  const [currentSlide, setcurrentSlide] = useState(0);
  const Testimonials = [
    {
      imageSrc: EllipseTom,
      title: "Tom's Story",
      description:
        "Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.",
      url: "https://player.vimeo.com/video/461421756?autoplay=1&loop=1&autopause=0&api=1&controls=1&muted=1?playsinline=0",
    },
    {
      imageSrc: EllipseTom,
      title: "Tom's Story",
      description:
        "Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.",
      url: "https://player.vimeo.com/video/461421756?autoplay=1&loop=1&autopause=0&api=1&controls=1&muted=1?playsinline=0",
    },
    {
      imageSrc: EllipseTom,
      title: "Tom's Story",
      description:
        "Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.",
      url: "https://player.vimeo.com/video/461421756?autoplay=1&loop=1&autopause=0&api=1&controls=1&muted=1?playsinline=0",
    },
  ];

  const testSettings = {
    backgroundColor: "#0C867D",
    outline: "0",
  };
  const handleIframeModalClose = () => setIframeShow(false);
  const iFrameUrl =
    "https://player.vimeo.com/video/461421756?autoplay=1&loop=1&autopause=0&api=1&controls=1&muted=1?playsinline=0";
  const [showIframe, setIframeShow] = useState(false);
  const [iframSrc, setIframeUrl] = useState("");

  const settings = {
    className: "center",
    dots: true,
    centerMode: true,
    centerPadding: "20.91%",
    lazyLoad: "progressive",
    arrows: false,
    dots: true,
    autoplay: false,
    speed: 1100,
    slidesToShow: 1.06,
    slidesToScroll: 1,
    dotsClass: "button__bar",
    beforeChange: (prev, next) => {
      setcurrentSlide(next);
    },
    appendDots: (dots) => {
      return (
        <div>
          <ul>
            {dots.map((item, index) => {
              return <li key={index}>{item.props.children}</li>;
            })}
          </ul>
        </div>
      );
    },
    customPaging: (index) => {
      return (
        <button style={index === currentSlide ? testSettings : null}>
          {index + 1}
        </button>
      );
    },
    responsive: [
      {
        breakpoint: 768,
        settings: {
          centerMode: false,
          slidesToShow: 1,
          slidesToScroll: 1,
        },
      },
    ],
  };
  return (
    <>
      <div className="testimonial-Carousel">
        <div className="testimonial-top">
          <h3 className="testimonial-heading">
            Millions of Americans are thriving in recovery while others continue
            to struggle.
          </h3>
          <p className="testimonial-para">
            See what they have to say about their journey.
          </p>
        </div>
        <Slider {...settings}>
          {Testimonials.map((slide, index) => {
            return (
              <div key={index} className="row testimonialcard">
                <div className="col-md-4 img">
                  <div className="video_image">
                    <div
                      className="play_button"
                      onClick={() => {
                        setIframeUrl(slide.url);
                        setIframeShow(true);
                      }}
                    >
                      <span>
                        <Playbutton />
                        Watch {slide.title}
                      </span>
                    </div>
                  </div>
                  <img className="img-fluid" src={slide.imageSrc} />
                </div>
                <div className="col-md-8 testimonialContent">
                  <h4>{slide.title}</h4>
                  <p className="testimonial_para">{slide.description}</p>
                </div>
              </div>
            );
          })}
        </Slider>
      </div>
      {showIframe && (
        <div className="i-frame-modal">
          <Modal show={showIframe} handleClose={handleIframeModalClose}>
            <div className="info_modal_body">
              <div className="iframe-div align-items-center justify-content-cente">
                <iframe
                  src={iframSrc}
                  className="iframe-auto"
                  webkitallowfullscreen="true"
                  mozallowfullscreen="true"
                  allowFullScreen={true}
                ></iframe>
              </div>
            </div>
          </Modal>
        </div>
      )}
    </>
  );
};

export default TestimonialCarousel;
