import React from "react";
import { BrowserRouter as Router, Routes, Route } from "react-router-dom";
import LocationDetails from "./LocationDetailPage/LocationDetailPage";
import AssessmentDetails from "./AssessmentPage/AssessmentDetails";

const Assesment = () => {
  return (
    <Router>
      <Routes>
        <Route path="/assessment" element={<AssessmentDetails />} />
        <Route path="/location-details" element={<LocationDetails />} />
      </Routes>
    </Router>
  );
};

export default Assesment;
