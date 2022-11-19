import React from "react";
import { BrowserRouter as Router, Routes, Route } from "react-router-dom";
import LocationDetails from "./components/LocationDetailPage/LocationDetailPage";
import AssessmentDetails from "./components/AssessmentPage/AssessmentDetails";
import Home from "./components/Home";

const App = () => {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/assessment-details" element={<AssessmentDetails />} />
        <Route path="/location-details" element={<LocationDetails />} />
      </Routes>
    </Router>
  );
};

export default App;
