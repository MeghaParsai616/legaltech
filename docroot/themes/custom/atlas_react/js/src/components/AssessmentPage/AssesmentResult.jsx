import React from "react";
import AssessmentFilter from "./AssessmentFilter";
import FacilityCardDetails from "./FacilityCardDetails";

const AssessmentResult = () => {
  return (
    <>
      <div class="container">
        <div class="row">
          <span className="col-lg-8 assessments-results__count">20 Treatment Centers within 250 miles of San Diego, CA</span>
        </div>
        <div class="row">
          <div className="col-md-4 assessment-filter">
            <AssessmentFilter />
          </div>
          <div className="col-md-8 assessment-facilitycard--details">
            <FacilityCardDetails />
          </div>
        </div>
      </div>
    </>
  );
};

export default AssessmentResult;
