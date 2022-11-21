import React from "react";
import Footer from "../common/Footer";
import { Helpline } from "../common/Helpline";
import { Facility } from "./Facility";
import FindTreatment from "./FindTreatment";
import { Header } from "./Header";

import { Map } from "./Map";
import TestimonialCarousel from "./TestimonialCarousel";

const Home = () => {
  return (
    <>
      <Helpline />
      <Header />
      <FindTreatment />
      <Facility />
      <Map />
      <TestimonialCarousel />
      <Footer />
    </>
  );
};

export default Home;
