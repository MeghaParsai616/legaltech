import React from "react";
import { BrowserRouter as Router, Routes, Route } from "react-router-dom";
import Header from "./header";
import LocationDetails from "./LocationDetailPage";

const Assesment = () => {
  return (
    <Router>
      <Routes>
        <Route path="/assessment" element={<Header />} />
        <Route path="/location-details" element={<LocationDetails />} />
      </Routes>
    </Router>
  );
};

export default Assesment;
