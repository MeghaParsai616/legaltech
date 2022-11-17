import React from "react";
import ReactDOM from "react-dom";
import { hot } from "react-hot-loader/root";
import FindTreatment from "./components/FindTreatment/FindTreatment";
/* Import Components */
import DrupalProjectStats from "./components/DrupalProjectStats";
import NodeListOnly from "./components/NodeListOnly";
import NodeReadWrite from "./components/NodeReadWrite";
import Assessment from "./components/Assessment/index";
import RandomImg from "./components/Facility/RandomImg";
import TestimonialCarousel from "./components/TestimonialCarousel/TestimonialCarousel"

const Main = hot(() => <>{<></>}</>);

ReactDOM.render(<FindTreatment />, document.getElementById("find-treatment"));
ReactDOM.render(<Assessment />, document.getElementById("assessment"));
ReactDOM.render(<RandomImg />, document.getElementById("random-images"));
ReactDOM.render(<TestimonialCarousel />, document.getElementById("carousel-testimonial"));
